<?php

namespace App\Exports;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ReportExport implements FromCollection, WithHeadings
{
    protected $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function collection()
    {
        $query = Report::query();

        if ($this->request->start_date && $this->request->end_date) {
            $query->whereBetween('created_at', [
                $this->request->start_date,
                $this->request->end_date
            ]);
        }

        $reports = $query->with(['resident.user','category'])->get();

        return $reports->map(function ($report) {

            $lat = null;
            $lng = null;

            if ($report->geom) {

                $coord = DB::selectOne("
                    SELECT 
                        ST_Y(ST_Transform(geom,4326)) as lat,
                        ST_X(ST_Transform(geom,4326)) as lng
                    FROM reports
                    WHERE id = ?
                ", [$report->id]);

                if ($coord) {
                    $lat = $coord->lat;
                    $lng = $coord->lng;
                }
            }

            return [
                'Kode Laporan' => $report->code,
                'Pelapor' => $report->resident?->user?->name,
                'Kategori' => $report->category?->name,
                'Judul' => $report->title,
                'Alamat' => $report->address,
                'Latitude' => $lat,
                'Longitude' => $lng,
                'Tanggal' => $report->created_at->format('d-m-Y')
            ];
        });

    }

    public function headings(): array
    {
        return [
            'Kode Laporan',
            'Pelapor',
            'Kategori',
            'Judul',
            'Alamat',
            'Latitude',
            'Longitude',
            'Tanggal'
        ];
    }
}
