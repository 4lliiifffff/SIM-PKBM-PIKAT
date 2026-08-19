<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PresensiPendidik extends Model
{
    protected $table = 'presensi_pendidik';

    protected $fillable = [
        'tutor_id', 'rombel_id', 'mata_pelajaran_id', 'tanggal', 'status', 'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function tutor(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'tutor_id');
    }

    public function rombel(): BelongsTo
    {
        return $this->belongsTo(Rombel::class, 'rombel_id');
    }

    public function mataPelajaran(): BelongsTo
    {
        return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
    }
}
