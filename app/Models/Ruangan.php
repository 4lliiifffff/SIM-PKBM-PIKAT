<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ruangan extends Model
{
    protected $table = 'ruangan';

    protected $fillable = [
        'nama_ruangan', 'jenis', 'luas_m2', 'kapasitas', 'kondisi', 'keterangan', 'dokumen_url',
    ];

    protected $casts = [
        'luas_m2' => 'float',
        'kapasitas' => 'integer',
    ];
}
