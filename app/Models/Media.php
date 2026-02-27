<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomor',
        'tanggal',
        'nama_media',
        'nama_redaksi',
        'nomor_hp',
        'keterangan'
    ];

    protected $casts = [
        'tanggal' => 'date'
    ];
}