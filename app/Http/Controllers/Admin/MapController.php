<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MapController extends Controller
{
    /**
     * Method umum untuk ambil data berdasarkan kategori
     */
    private function getDataByCategory(Request $request, int $categoryId)
    {
        $sql = "
            SELECT
                r.id,
                r.title,
                r.description,
                r.address,
                r.image,
                rc.name AS category_name,
                ST_AsGeoJSON(ST_Transform(r.geom, 4326)) AS geom,
                ST_Y(ST_Transform(r.geom, 4326)) AS lat, 
                ST_X(ST_Transform(r.geom, 4326)) AS lng, 
                m.total_score,
                m.priority_level,
                r.created_at
            FROM reports r
            JOIN mcda_results m ON r.id = m.report_id
            JOIN report_categories rc ON r.report_category_id = rc.id
            WHERE r.geom IS NOT NULL
              AND GeometryType(r.geom) = 'POINT'
              AND r.report_category_id = ?
        ";

        $bindings = [$categoryId];

        // Filter tanggal
        if ($request->filled('start_date')) {
            $sql .= " AND DATE(r.created_at) >= ?";
            $bindings[] = $request->start_date;
        }

        if ($request->filled('end_date')) {
            $sql .= " AND DATE(r.created_at) <= ?";
            $bindings[] = $request->end_date;
        }

        $rows = DB::select($sql, $bindings);

        $features = [];

        foreach ($rows as $row) {

            if (!$row->geom) {
                continue;
            }

            $features[] = [
                'type' => 'Feature',
                'geometry' => json_decode($row->geom),
                'properties' => [
                    'id' => $row->id,
                    'title' => $row->title,
                    'description' => $row->description,
                    'category' => $row->category_name,
                    'priority' => $row->priority_level,
                    'total_score' => $row->total_score,
                    'address' => $row->address,
                    'lat' => $row->lat,
                    'lng' => $row->lng,
                    'created_at' => $row->created_at,
                    'image' => $row->image
                        ? asset('storage/' . $row->image)
                        : null,
                ]
            ];
        }

        return response()->json([
            'type' => 'FeatureCollection',
            'features' => $features
        ]);
    }

    /**
     * Peta Area Gelap
     */
    public function dataAreaGelap(Request $request)
    {
        return $this->getDataByCategory($request, 7);
    }

    /**
     * Peta Gangguan PJU
     */
    public function dataGangguanPJU(Request $request)
    {
        return $this->getDataByCategory($request, 3);
    }
}