<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\ReportCategory;
use App\Models\Resident;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalReports = Report::count();
        $totalCategories = ReportCategory::count();
        $totalResidents = Resident::count();
        
        // Ambil data laporan per bulan menggunakan Eloquent
        $monthlyData = [];
        $monthLabels = [];
        
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $startOfMonth = $date->copy()->startOfMonth();
            $endOfMonth = $date->copy()->endOfMonth();
            
            // Hitung laporan valid pada bulan tersebut
            $count = Report::whereNotNull('geom')
                ->whereNull('deleted_at')
                ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
                ->whereHas('resident', function($q) {
                    $q->whereNull('deleted_at')
                      ->whereHas('user', fn($q) => $q->whereNull('deleted_at'));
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
    
    public function mapData()
    {
        $reports = Report::with(['resident.user', 'category'])
            ->whereNotNull('geom')
            ->whereHas('resident', function($q) {
                $q->whereNull('deleted_at')
                  ->whereHas('user', fn($q) => $q->whereNull('deleted_at'));
            })
            ->get()
            ->map(function($report) {
                $geom = json_decode($report->geom);
                
                return [
                    'id' => $report->id,
                    'title' => $report->title,
                    'description' => $report->description,
                    'report_category_id' => $report->report_category_id,
                    'geometry' => $geom,
                    'properties' => [
                        'priority' => $report->priority ?? 'rendah',
                        'address' => $report->address
                    ]
                ];
            });

        return response()->json([
            'type' => 'FeatureCollection',
            'features' => $reports->map(function($item) {
                return [
                    'type' => 'Feature',
                    'geometry' => $item['geometry'],
                    'properties' => [
                        'id' => $item['id'],
                        'title' => $item['title'],
                        'priority' => $item['properties']['priority'],
                        'address' => $item['properties']['address']
                    ]
                ];
            })
        ]);
    }
}