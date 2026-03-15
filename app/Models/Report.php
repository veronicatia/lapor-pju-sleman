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

    //  public function user()
    // {
    //     return $this->belongsTo(User::class);
    // }

    public function resident()
    {
        //satu laporan dimiliki oleh satu residen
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
        return $this->statuses()->latest()->value('status');
    }

    
}


   
