<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class MapController extends Controller
{
    public function data()
    {
        $rows = DB::select("
    SELECT
        r.id,
        r.title,
        r.description,
        r.address,
        rc.name AS category_name,
        ST_AsGeoJSON(ST_Transform(r.geom, 4326)) AS geom,
        ST_Y(ST_Transform(r.geom, 4326)) AS lat, 
        ST_X(ST_Transform(r.geom, 4326)) AS lng, 
        m.total_score,
        m.priority_level
    FROM reports r
    JOIN mcda_results m ON r.id = m.report_id
    JOIN report_categories rc ON r.report_category_id = rc.id
    WHERE r.geom IS NOT NULL
      AND GeometryType(r.geom) = 'POINT'
");


        $features = [];

        foreach ($rows as $row) {

            if (!$row->geom)
                continue; 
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
                ]
            ];

        }

        return response()->json([
            'type' => 'FeatureCollection',
            'features' => $features
        ]);
    }
}