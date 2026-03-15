<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Resident extends Model
{
    use SoftDeletes;    
    protected $fillable = [
        'user_id',
        'avatar',
    ];

    public function user()
    {
        // Ini menghubungkan Resident ke User melalui user_id
        return $this->belongsTo(User::class);
        // Artinya: "SETIAP RESIDENT ADALAH SEORANG USER"
    }

    // Scope untuk hanya ambil resident dengan user aktif
    public function scopeWithActiveUser($query)
    {
        return $query->whereHas('user', function($query) {
            $query->whereNull('deleted_at');
        });
    }
}
