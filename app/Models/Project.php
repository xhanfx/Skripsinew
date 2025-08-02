<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'nama_project',
        'tipe_acara',
        'deskripsi',
        'tanggal_acara',
        'status',
    ];

    protected $casts = [
        'tanggal_acara' => 'date',
    ];

    public function images()
    {
        return $this->hasMany(ProjectImage::class);
    }
}
