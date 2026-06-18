<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReportRequest;
use App\Http\Requests\UpdateReportRequest;
use App\Interfaces\ReportCategoryRepositoryInterface;
use Illuminate\Http\Request;
use App\Interfaces\ReportRepositoryInterface;
use App\Interfaces\ResidentRepositoryInterface;
use RealRashid\SweetAlert\Facades\Alert as Swal;
use Illuminate\Support\Facades\DB;
use App\Services\MCDAService;
use App\Exports\ReportExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Report;
use App\Models\ReportStatus;

class ReportController extends Controller
{
    private ReportRepositoryInterface $reportRepository;
    private ReportCategoryRepositoryInterface $reportCategoryRepository;
    private ResidentRepositoryInterface $residentRepository;

    public function __construct(
        ReportRepositoryInterface $reportRepository,
        ReportCategoryRepositoryInterface $reportCategoryRepository,
        ResidentRepositoryInterface $residentRepository
    ) {
        $this->reportRepository = $reportRepository;
        $this->reportCategoryRepository = $reportCategoryRepository;
        $this->residentRepository = $residentRepository;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Query dengan join ke report_statuses untuk mengambil status terakhir
        $query = Report::with(['resident.user', 'category']);
        
        // Subquery untuk mendapatkan status terakhir dari setiap report
        $query->addSelect([
            'latest_status' => ReportStatus::select('status')
                ->whereColumn('report_id', 'reports.id')
                ->latest()
                ->take(1)
        ]);
        
        // FILTER STATUS - menggunakan subquery
        if ($request->filled('status') && $request->status != '') {
            if ($request->status == 'late') {
                // Status terlambat: bukan completed/rejected DAN sudah lebih dari 3 hari
                $query->whereNotIn(
                    DB::raw('(SELECT status FROM report_statuses WHERE report_id = reports.id ORDER BY created_at DESC LIMIT 1)'),
                    ['completed', 'rejected']
                )->where('created_at', '<', now()->subDays(3));
            } else {
                $query->whereRaw(
                    '(SELECT status FROM report_statuses WHERE report_id = reports.id ORDER BY created_at DESC LIMIT 1) = ?',
                    [$request->status]
                );
            }
        }
        
        // FILTER TANGGAL
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $perPage = $request->get('per_page', 10);
        $reports = $query->latest('reports.created_at')->paginate($perPage)->withQueryString();
        
        $newReports = Report::whereRaw("
    (SELECT status 
     FROM report_statuses 
     WHERE report_id = reports.id 
     ORDER BY created_at DESC 
     LIMIT 1
    ) = 'pending'
")->count();

        return view('pages.admin.report.index', compact('reports', 'newReports'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $residents = $this->residentRepository->getAllResidents();
        $categories = $this->reportCategoryRepository->getAllReportCategories();

        return view('pages.admin.report.create', compact('categories', 'residents'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreReportRequest $request, MCDAService $mcdaService)
    {
        $data = $request->validated();
        $data['code'] = 'RPT-' . mt_rand(100000, 999999);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('assets/report/image', 'public');
        }

        $report = $this->reportRepository->createReport($data);
        
        // Buat status awal
        ReportStatus::create([
            'report_id' => $report->id,
            'status' => 'pending',
            'notes' => 'Laporan telah diterima'
        ]);
        
        // Jalankan MCDA Service
        $mcdaService->analyzeAndStore($report->id);

        // // KIRIM NOTIFIKASI KE ADMIN (HANYA 1 KALI)
        // NotificationService::newReportSubmitted($report);

        Swal::toast('Data Laporan Berhasil Ditambahkan', 'success')->timerProgressBar();

        return redirect()->route('admin.report.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $report = $this->reportRepository->getReportById($id);
        $report->load('statuses'); // Load semua status untuk ditampilkan

        return view('pages.admin.report.show', compact('report'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $report = $this->reportRepository->getReportById($id);
        $report->load('statuses');

        $residents = $this->residentRepository->getAllResidents();
        $categories = $this->reportCategoryRepository->getAllReportCategories();

        return view('pages.admin.report.edit', compact('report', 'categories', 'residents'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateReportRequest $request, string $id)
    {
        $data = $request->validated();

        if ($request->file('image')) {
            $data['image'] = $request->file('image')->store('assets/report-category/image', 'public');
        }

        $this->reportRepository->updateReport($id, $data);

        Swal::toast('Data Laporan Berhasil Diubah', 'success')->timerProgressBar();

        return redirect()->route('admin.report.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $this->reportRepository->deleteReport($id);

        Swal::toast('Data Laporan Berhasil Dihapus', 'success')->timerProgressBar();

        return redirect()->route('admin.report.index');
    }

    public function mapData()
    {
        return DB::table('reports')
            ->join('report_categories', 'reports.report_category_id', '=', 'report_categories.id')
            ->select(
                'reports.id',
                'reports.title',
                'reports.description',
                'reports.address',
                'reports.report_category_id',
                'report_categories.name as category_name',
                DB::raw('ST_AsGeoJSON(reports.geom) as geometry')
            )
            ->whereNotNull('reports.geom')
            ->get();
    }

    public function export(Request $request)
    {
        return Excel::download(new ReportExport($request), 'data-laporan.xlsx');
    }
}