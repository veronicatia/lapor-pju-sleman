<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ReportStatus extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'report_id',
        'image',
        'status',
        'description',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function report()
    {
        return $this->belongsTo(Report::class);
    }

    public function getStatusLabelAttribute()
{
    return match ($this->status) {
        'pending'     => 'Diterima',
        'in_progress' => 'Diproses',
        'completed'   => 'Selesai',
        'rejected'    => 'Ditolak',
        default       => 'Diterima',
    };
}

}