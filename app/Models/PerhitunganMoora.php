<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerhitunganMoora extends Model
{
    protected $table = 'perhitungan_moora';
    protected $fillable = [
        'judul',
        'start_date',
        'end_date',
        'kriteria_snapshot',
        'hasil_snapshot',
    ];

    protected $casts = [
        'kriteria_snapshot' => 'array',
        'hasil_snapshot' => 'array',
    ];
}
