<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Konsultasi extends Model
{
    protected $table = 'konsultasi';

    protected $fillable = [
        'user_id',
        'nama_project',
        'tipe_acara',
        'budget',
        'deskripsi',
        'tanggal_acara',
        'ukuran_venue',
        'tipe_konsultasi',
        'status'
    ];

    // get username dari table user 
    public function getUsernameAttribute()
    {
        return $this->user->username ?? null;
    }

    protected $casts = [
        'tanggal_acara' => 'date',
    ];

    // 1 konsultasi -> 1 user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 1 konsultasi -> banyak referensi foto
    public function referensiFoto()
    {
        return $this->hasMany(ReferensiFoto::class);
    }
}