<?php

namespace App\Repositories;

use App\Models\Report;
use App\Interfaces\ReportRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class ReportRepository implements ReportRepositoryInterface
{
    public function getAllReport()
    {
        return Report::whereNull('reports.deleted_at')
            ->whereHas('resident', function ($query) {
                $query->whereNull('deleted_at')
                    ->whereHas('user', function ($query) {
                        $query->whereNull('deleted_at');
                    });
            })
            ->with([
                'resident.user', // ✅ Benar: user melalui resident
                'category',
                'statuses'
            ])
            ->latest()
            ->get();
    }

    public function getReportByCode(string $code)
    {
        return Report::whereNull('reports.deleted_at')
            ->whereHas('resident', function ($query) {
                $query->whereNull('deleted_at')
                    ->whereHas('user', function ($query) {
                        $query->whereNull('deleted_at');
                    });
            })
            ->with([
                'resident.user', // ✅ Benar
                'category',
                'statuses'
            ])
            ->where('code', $code)
            ->firstOrFail();
    }

    public function getReportByCategory(string $categoryName)
    {
        return Report::whereNull('reports.deleted_at')
            ->whereHas('resident', function ($query) {
                $query->whereNull('deleted_at')
                    ->whereHas('user', function ($query) {
                        $query->whereNull('deleted_at');
                    });
            })
            ->whereHas('category', function ($query) use ($categoryName) {
                $query->where('name', $categoryName);
            })
            ->with([
                'category',
                'statuses',
                'resident.user' // ✅ Benar
            ])
            ->latest()
            ->get();
    }

    public function getReportById(int $id)
    {
        return Report::whereNull('reports.deleted_at')
            ->whereHas('resident', function ($query) {
                $query->whereNull('deleted_at')
                    ->whereHas('user', function ($query) {
                        $query->whereNull('deleted_at');
                    });
            })
            ->with([
                'resident.user',
                'category',
                'statuses'
            ])
            ->find($id);
    }

    public function createReport(array $data)
    {
        // 1. Simpan dulu data biasa
        $report = Report::create($data);

        // 2. Update kolom geometry pakai PostGIS
        DB::statement("
    UPDATE reports
    SET geom = ST_Transform(
        ST_SetSRID(
            ST_MakePoint(?, ?),
            4326
        ),
        32749
    )
    WHERE id = ?
", [
            $data['longitude'],
            $data['latitude'],
            $report->id
        ]);
        // 3. Status awal laporan
        $report->reportStatuses()->create([
            'status' => 'pending',
            'description' => 'Laporan Berhasil Diterima'
        ]);

        return $report;
    }

    public function getLatestReports()
    {
        return Report::whereNull('reports.deleted_at')
            ->whereHas('resident', function ($query) {
                $query->whereNull('deleted_at')
                    ->whereHas('user', function ($query) {
                        $query->whereNull('deleted_at');
                    });
            })
            ->with([
                'reportStatuses',
                'resident.user', // ✅ Benar
                'category'
            ])
            ->latest()
            ->take(5)
            ->get();
    }

    public function getReportByResidentId(string $status)
    {
        // Periksa apakah user memiliki resident
        if (!Auth::user()->resident) {
            return collect();
        }

        return Report::whereNull('reports.deleted_at')
            ->whereHas('resident', function ($query) {
                $query->whereNull('deleted_at')
                    ->whereHas('user', function ($query) {
                        $query->whereNull('deleted_at');
                    });
            })
            ->where('resident_id', Auth::user()->resident->id)
            ->whereHas('reportStatuses', function (Builder $query) use ($status) {
                $query->where('status', $status)
                    ->whereIn('id', function ($subQuery) {
                        $subQuery->selectRaw('MAX(id)')
                            ->from('report_statuses')
                            ->groupBy('report_id');
                    });
            })
            ->with([
                'resident.user', // ✅ Benar
                'statuses',
                'category'
            ])
            ->latest()
            ->get();
    }

    public function updateReport(int $id, array $data)
    {
        $report = $this->getReportById($id);

        if (!$report) {
            return false;
        }

        // Update geometry jika ada longitude dan latitude baru
        if (isset($data['longitude']) && isset($data['latitude'])) {
            DB::statement("
    UPDATE reports
    SET geom = ST_Transform(
        ST_SetSRID(
            ST_MakePoint(?, ?),
            4326
        ),
        32749
    )
    WHERE id = ?
", [
                $data['longitude'],
                $data['latitude'],
                $id
            ]);
        }

        return $report->update($data);
    }

    public function deleteReport(int $id)
    {
        $report = Report::withTrashed()->find($id);

        if (!$report) {
            return false;
        }

        return $report->delete();
    }
    
   public function getReportsByDateRange($startDate, $endDate)
{
    return Report::whereBetween('created_at', [
        $startDate,
        $endDate
    ])->latest()->get();
}
    
}