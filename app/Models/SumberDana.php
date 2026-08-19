<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SumberDana extends Model
{
    protected $table = 'sumber_dana';

    protected $fillable = [
        'tahun', 'jenis', 'nama_sumber', 'jumlah', 'dokumen_url', 'keterangan',
    ];

    protected $casts = [
        'jumlah' => 'integer',
        'tahun'  => 'integer',
    ];
}
