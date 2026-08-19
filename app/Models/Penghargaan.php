<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penghargaan extends Model
{
    protected $table = 'penghargaan';

    protected $fillable = [
        'penerima_tipe', 'penerima_id', 'nama_penerima', 'nama_penghargaan',
        'pemberi', 'tingkat', 'tahun', 'tanggal', 'dokumen_url', 'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'tahun'   => 'integer',
    ];
}
