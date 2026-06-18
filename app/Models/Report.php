<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Report extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'code',
        'resident_id',
        'report_category_id',
        'title',
        'description',
        'image',
        'latitude',
        'longitude',
        'address',
        'geom',
    ];
    
    protected static function booted()
    {
        static::deleted(function ($report) {
            \App\Models\MCDAResult::where('report_id', $report->id)->delete();
        });
    }

    public function resident()
    {
        return $this->belongsTo(Resident::class);
    }

    public function category()
    {
        return $this->belongsTo(ReportCategory::class, 'report_category_id');
    }

    // relasi status
    public function statuses()
    {
        return $this->hasMany(ReportStatus::class);
    }

    public function reportStatuses()
    {
        return $this->hasMany(ReportStatus::class, 'report_id');
    }

    // ambil status terakhir
    public function latestStatus()
{
    return $this->statuses()->latest()->first();
}

    // Accessor untuk mendapatkan status terakhir (sebagai string)
    public function getStatusAttribute()
    {
        $latestStatus = $this->latestStatus();
        return $latestStatus ? $latestStatus->status : 'pending';
    }

    // Accessor untuk label status yang sudah diformat
    public function getStatusLabelAttribute()
    {
        $status = $this->status;
        
        $labels = [
            'pending' => 'Terkirim',
            'in_progress' => 'Diproses',
            'completed' => 'Selesai',
            'rejected' => 'Ditolak',
            'late' => 'Terlambat'
        ];
        
        return $labels[$status] ?? ucfirst($status);
    }
    public function getLatestStatusAttribute()
{
    return $this->latestStatus();
}

    // Accessor untuk class badge berdasarkan status
    public function getStatusBadgeClassAttribute()
    {
        $status = $this->status;
        
        $classes = [
            'pending' => 'badge-secondary',
            'in_progress' => 'badge-warning',
            'completed' => 'badge-success',
            'rejected' => 'badge-danger',
            'late' => 'badge-dark'
        ];
        
        return $classes[$status] ?? 'badge-secondary';
    }
    
}