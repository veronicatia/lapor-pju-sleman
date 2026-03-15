<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReportRequest;
use App\Interfaces\ReportCategoryRepositoryInterface;
use App\Interfaces\ReportRepositoryInterface;
use App\Models\Report;
use App\Services\MCDAService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    private ReportRepositoryInterface $reportRepository;
    private ReportCategoryRepositoryInterface $reportCategoryRepository;

    public function __construct(
        ReportRepositoryInterface $reportRepository,
        ReportCategoryRepositoryInterface $reportCategoryRepository
    ) {
        $this->reportRepository = $reportRepository;
        $this->reportCategoryRepository = $reportCategoryRepository;
    }

    public function index(Request $request)
    {

    
        if ($request->filled('category')) {
            $reports = $this->reportRepository
                ->getReportByCategory($request->category);
        } else {
            $reports = $this->reportRepository->getAllReport();
        }

        return view('pages.app.report.index', compact('reports', 'request'));
    }

    public function myReport(Request $request)
    {
        $status = $request->query('status', 'pending');

        $reports = $this->reportRepository->getReportByResidentId($status);

        return view('pages.app.report.my-report', compact('reports'));
    }


    public function show($code)
    {
        $report = $this->reportRepository->getReportByCode($code);

        return view('pages.app.report.show', compact('report'));
    }

    public function getReportsByCategoryName(string $categoryName)
    {
        return Report::whereHas('category', function ($q) use ($categoryName) {
            $q->where('name', $categoryName);
        })
            ->with(['category', 'statuses'])
            ->latest()
            ->get();
    }

    public function take()
    {
        return view('pages.app.report.take');
    }

    public function preview()
    {
        return view('pages.app.report.preview');
    }

    public function create()
    {
        $categories = $this->reportCategoryRepository->getAllReportCategories();
        return view('pages.app.report.create', compact('categories'));
    }

    public function store(StoreReportRequest $request, MCDAService $mcda)
    {
        $data = $request->validated();

        $data['code'] = 'RPT-' . mt_rand(100000, 999999);
        $data['resident_id'] = Auth::user()->resident->id;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                ->store('assets/report/image', 'public');
        }

        $report = $this->reportRepository->createReport($data);
        $mcda->analyzeAndStore($report->id);

        return redirect()->route('report.success');
    }

    public function success()
    {
        return view('pages.app.report.success');
    }

    
}