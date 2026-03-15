<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MCDAResult extends Model
{
    protected $table = 'mcda_results';

    protected $fillable = [
        'report_id',
        'c1_road_score',
        'c2_facility_score',
        'c3_density_score',
        'c4_crowd_score',
        'total_score',
        'priority_level',
        'analyzed_at',
    ];

    public $timestamps = false;
    
}