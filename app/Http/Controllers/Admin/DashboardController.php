<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\ReportCategory;
use App\Models\Resident;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $totalReports = Report::count();
        $totalCategories = ReportCategory::count();
        $totalResidents = Resident::count();
        
        // Ambil data laporan per bulan menggunakan Eloquent
$monthlyData = [];
$monthLabels = [];

$start = now()->startOfMonth()->subMonths(11);
$end = now()->startOfMonth();

$period = CarbonPeriod::create($start, '1 month', $end);

foreach ($period as $date) {

    $startOfMonth = $date->copy()->startOfMonth();
    $endOfMonth = $date->copy()->endOfMonth();

    $count = Report::whereNotNull('geom')
        ->whereNull('deleted_at')
        ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
        ->whereHas('resident', function($q) {
            $q->whereNull('deleted_at')
              ->whereHas('user', function($userQuery) {
                  $userQuery->whereNull('deleted_at');
              });
        })
        ->count();

    $monthlyData[] = $count;
    $monthLabels[] = $date->format('M Y');
}
        
        return view('pages.admin.dashboard', compact(
            'totalReports', 
            'totalCategories', 
            'totalResidents',
            'monthlyData',
            'monthLabels'
        ));
    }
    
    public function mapData(Request $request)
    {
        // Gunakan query builder dengan select yang jelas
        $query = DB::table('reports')
            ->select(
                'reports.id',
                'reports.title',
                'reports.description',
                'reports.report_category_id',
                'reports.geom',
                'reports.address',
                'reports.created_at'
            )
            ->whereNotNull('reports.geom')
            ->whereNull('reports.deleted_at');
        
        // 🔥 TAMBAHKAN FILTER TANGGAL
        if ($request->filled('start_date')) {
            $query->whereDate('reports.created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('reports.created_at', '<=', $request->end_date);
        }
        
        $reports = $query->get();
        
        $features = [];
        
        foreach ($reports as $report) {
            // Parse geometry
            $geom = null;
            if ($report->geom) {
                if (is_string($report->geom)) {
                    $geom = json_decode($report->geom);
                } else {
                    $geom = $report->geom;
                }
            }
            
            if (!$geom || !isset($geom->coordinates)) {
                continue;
            }
            
            // Format created_at
            $formattedDate = null;
            if ($report->created_at) {
                try {
                    $date = \Carbon\Carbon::parse($report->created_at);
                    $formattedDate = $date->format('d-m-Y H:i:s');
                } catch (\Exception $e) {
                    $formattedDate = (string) $report->created_at;
                }
            }
            
            $features[] = [
                'id' => $report->id,
                'title' => $report->title,
                'description' => $report->description,
                'report_category_id' => $report->report_category_id,
                'geometry' => $geom,
                'address' => $report->address,
                'created_at' => $formattedDate,
            ];
        }
        
        return response()->json($features);
    }
}