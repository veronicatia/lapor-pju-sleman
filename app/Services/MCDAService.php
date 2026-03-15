<?php

namespace App\Services;

use App\Models\MCDAResult;
use Illuminate\Support\Facades\DB;
use App\Models\Report;

class MCDAService
{

  public function analyzeAndStore(int $reportId): void
  {
    // Ambil laporan
    $report = Report::find($reportId);

    // JIKA BUKAN AREA GELAP → STOP

    if ($report->report_category_id !== 7) {
      return;
    }

    /* =====================
     * C1 — Jalan terdekat
     * ===================== */
    //<->: Operasi KNN (Nearest Neighbor) di PostGIS

    $c1Row = DB::selectOne("
        SELECT skor
        FROM road
        ORDER BY (
          SELECT geom FROM reports WHERE id = ?
        ) <-> road.geom 
        LIMIT 1
    ", [$reportId]);

    $c1 = $c1Row->skor ?? 1;

    /* =====================
     * C2 — Jarak fasum
     * ===================== */
    //ST_Distance: menghitung jarak antara dua geometri
    //ST_DWithin: mengecek apakah suatu geometri berada di dalam geometri lain
    
    $distRow = DB::selectOne("
        SELECT MIN(
          ST_Distance(
            r.geom,
            f.geom
          )
        ) AS d
        FROM reports r
        JOIN fasum f
          ON ST_DWithin(
            r.geom,
            f.geom,
            1000
          )
        WHERE r.id = ?
    ", [$reportId]);

    $dist = $distRow->d ?? null;
    $c2 = match (true) {
      $dist !== null && $dist <= 200 => 3,
      $dist !== null && $dist <= 500 => 2,
      default => 1,
    };

    /* =====================
     * C3 — Kepadatan penduduk
     * ===================== */
    //ST_DWithin: mengecek apakah suatu geometri berada di dalam geometri lain
    
    $c3Row = DB::selectOne("
        SELECT k.skor
        FROM kpdt_pdd k
        JOIN reports r
          ON ST_Within(r.geom, k.geom)
        WHERE r.id = ?
        LIMIT 1
    ", [$reportId]);

    $c3 = $c3Row->skor ?? 1;

    /* =====================
     * C4 — Konsensus masyarakat
     * ===================== */
    //ST_DWithin: mengecek apakah suatu geometri berada di dalam geometri lain
    //Menghitung berapa pelapor berbeda (DISTINCT resident_id)

    $crowdRow = DB::selectOne("
        SELECT COUNT(DISTINCT r2.resident_id) AS pelapor
        FROM reports r1
        JOIN reports r2
          ON ST_DWithin(
               r1.geom,
               r2.geom,
               100
             )
        WHERE r1.id = ?
          AND r2.id <> r1.id
    ", [$reportId]);

    $pelapor = $crowdRow->pelapor ?? 0;
    
    $c4 = match (true) {
      $pelapor >= 2 => 3,
      $pelapor === 1 => 2,
      default => 1,
    };

    /* =====================
     * TOTAL MCDA
     * ===================== */
    $total = $c1 + $c2 + $c3 + $c4;

    $priority = match (true) {
      $total >= 9 => 'tinggi',
      $total >= 5 => 'sedang',
      default => 'rendah',
    };

    MCDAResult::create([
      'report_id' => $reportId,
      'c1_road_score' => $c1,
      'c2_facility_score' => $c2,
      'c3_density_score' => $c3,
      'c4_crowd_score' => $c4,
      'total_score' => $total,
      'priority_level' => $priority,
      'analyzed_at' => now(),
    ]);
  }
}