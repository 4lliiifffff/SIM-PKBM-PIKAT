<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KepemilikanGedung extends Model
{
    protected $table = 'kepemilikan_gedung';

    protected $fillable = [
        'nama_gedung', 'alamat', 'status', 'luas_tanah_m2', 'luas_bangunan_m2',
        'tanggal_sertifikat', 'nomor_sertifikat', 'dokumen_url', 'keterangan',
    ];

    protected $casts = [
        'tanggal_sertifikat' => 'date',
        'luas_tanah_m2'      => 'float',
        'luas_bangunan_m2'   => 'float',
    ];
}
