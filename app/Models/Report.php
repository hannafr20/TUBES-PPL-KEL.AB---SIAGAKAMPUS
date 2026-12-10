<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Report extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'nama',
        'nim',
        'jurusan',
        'lokasi',
        'location_type',
        'latitude',
        'longitude',
        'photo_path',
        'pengaduan',
        'water_depth_cm',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}