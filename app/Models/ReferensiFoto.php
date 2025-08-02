<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReferensiFoto extends Model
{
    protected $table = 'referensi_foto';

    protected $fillable = [
        'konsultasi_id',
        'path'
    ];

    // 1 referensi foto -> 1 konsultasi id
    public function konsultasi()
    {
        return $this->belongsTo(Konsultasi::class);
    }
}
