<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Support\Facades\DB;
use App\Models\ReportCategory;


class MapDataController extends Controller
{
    /**
     * Get map data:
     * - Hanya laporan punya koordinat
     * - User & resident aktif
     * - Kategori PJU Mati (3) & Area Gelap (7)
     */
    public function data()
    {

        $reports = Report::whereNotNull('geom')
            ->whereNull('reports.deleted_at')
            ->whereHas('resident', function ($query) {
                $query->whereNull('deleted_at')
                    ->whereHas('user', function ($query) {
                        $query->whereNull('deleted_at');
                    });
            })
            ->whereIn('report_category_id', [3, 7])->with('category')->get()
            ->map(function ($report) {

                $geometry = null;
                if ($report->geom) {
                    $result = DB::selectOne(
                        "SELECT ST_AsGeoJSON(ST_Transform(?::geometry,4326)) AS geojson",
                        [$report->geom]
                    );
                    $geometry = $result->geojson ?? null;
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
                    'geometry' => $geometry,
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
