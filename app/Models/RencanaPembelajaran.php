<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RencanaPembelajaran extends Model
{
    protected $table = 'rencana_pembelajaran';

    protected $fillable = [
        'mata_pelajaran_id', 'tutor_id', 'tahun_ajaran_id', 'rombel_id',
        'judul_rpp', 'tujuan_pembelajaran', 'materi_pokok',
        'metode_pembelajaran', 'alokasi_waktu',
        'langkah_pembelajaran', 'penilaian', 'dokumen_url',
    ];

    protected $casts = [
        'metode_pembelajaran' => 'array',
        'alokasi_waktu'       => 'integer',
    ];

    public function mataPelajaran(): BelongsTo
    {
        return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
    }

    public function tutor(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'tutor_id');
    }

    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }

    public function rombel(): BelongsTo
    {
        return $this->belongsTo(Rombel::class, 'rombel_id');
    }
}
