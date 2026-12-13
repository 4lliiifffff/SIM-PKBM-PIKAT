<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KalenderPendidikan extends Model
{
    protected $table = 'kalender_pendidikan';

    protected $fillable = [
        'tahun_ajaran_id', 'nama_kegiatan', 'tanggal_mulai',
        'tanggal_selesai', 'jenis', 'keterangan', 'dokumen_url',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }
}
