<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanKeuangan extends Model
{
    protected $table = 'laporan_keuangan';

    protected $fillable = [
        'judul_laporan', 'periode_mulai', 'periode_selesai',
        'total_pemasukan', 'total_pengeluaran', 'saldo_akhir',
        'penerima_laporan', 'dokumen_url', 'catatan',
    ];

    protected $casts = [
        'periode_mulai'     => 'date',
        'periode_selesai'   => 'date',
        'penerima_laporan'  => 'array',
        'total_pemasukan'   => 'integer',
        'total_pengeluaran' => 'integer',
        'saldo_akhir'       => 'integer',
    ];
}
