<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RencanaKerja extends Model
{
    protected $table = 'rencana_kerja';

    protected $fillable = [
        'jenis', 'tahun', 'judul', 'isi_rencana', 'anggaran_total', 'dokumen_url',
    ];

    protected $casts = [
        'isi_rencana'    => 'array',
        'anggaran_total' => 'integer',
        'tahun'          => 'integer',
    ];
}
