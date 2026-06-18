<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Support\Facades\DB;
use App\Models\ReportCategory;
use Carbon\Carbon;
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\Storage;

class MapDataController extends Controller
{
    /**
     * Get map data:
     * - Hanya laporan punya koordinat
     * - User & resident aktif
     * - Kategori PJU Mati (3) & Area Gelap (7)
     * - Dengan filter tanggal
     */
    public function data(Request $request) // 🔥 TAMBAHKAN REQUEST PARAMETER
    {
        $query = Report::whereNotNull('geom')
            ->whereNull('reports.deleted_at')
            ->whereHas('resident', function ($query) {
                $query->whereNull('deleted_at')
                    ->whereHas('user', function ($query) {
                        $query->whereNull('deleted_at');
                    });
            })
            ->whereIn('report_category_id', [3, 7])
            ->with('category');
        
        // 🔥 TAMBAHKAN FILTER TANGGAL
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        
        $reports = $query->get()
            ->map(function ($report) {
                $geometry = null;
                if ($report->geom) {
                    $result = DB::selectOne(
                        "SELECT ST_AsGeoJSON(ST_Transform(?::geometry,4326)) AS geojson",
                        [$report->geom]
                    );
                    $geometry = $result->geojson ?? null;
                }

                // Format created_at
                $formattedDate = null;
                if ($report->created_at) {
                    try {
                        if ($report->created_at instanceof Carbon) {
                            $formattedDate = $report->created_at->format('d-m-Y H:i:s');
                        } else {
                            $formattedDate = Carbon::parse($report->created_at)->format('d-m-Y H:i:s');
                        }
                    } catch (\Exception $e) {
                        $formattedDate = (string) $report->created_at;
                    }
                }

               return [
    'id' => $report->id,
    'title' => $report->title,
    'description' => $report->description,
    'address' => $report->address,
    'report_category_id' => $report->report_category_id,
    'category_name' => optional($report->category)->name,
    'category_icon' => $report->category && $report->category->image
        ? asset('storage/' . $report->category->image)
        : null,

    // TAMBAHKAN INI
    'image' => $report->image
        ? asset('storage/' . $report->image)
        : null,

    'geometry' => $geometry,
    'created_at' => $formattedDate,
];
            })
            ->filter()
            ->values();

        return response()->json($reports);
    }

    /**
     * Show map page
     */
    public function index()
    {
        $categories = ReportCategory::all();
        return view('pages.app.map.index', compact('categories'));
    }
}