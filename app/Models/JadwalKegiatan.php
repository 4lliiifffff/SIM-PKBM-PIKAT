<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalKegiatan extends Model
{
    protected $table = 'jadwal_kegiatan';

    protected $fillable = [
        'nama_kegiatan', 'jenis_kegiatan', 'tanggal_mulai', 'tanggal_selesai',
        'penanggung_jawab', 'lokasi', 'dokumentasi_url', 'keterangan',
    ];

    protected $casts = [
        'tanggal_mulai'   => 'date',
        'tanggal_selesai' => 'date',
    ];
}
