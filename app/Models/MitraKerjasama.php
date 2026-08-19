<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MitraKerjasama extends Model
{
    protected $table = 'mitra_kerjasama';

    protected $fillable = [
        'nama_mitra', 'jenis_kerjasama', 'tanggal_mou', 'tanggal_berakhir',
        'dokumen_mou_url', 'status', 'keterangan',
    ];

    protected $casts = [
        'tanggal_mou'     => 'date',
        'tanggal_berakhir' => 'date',
    ];
}
