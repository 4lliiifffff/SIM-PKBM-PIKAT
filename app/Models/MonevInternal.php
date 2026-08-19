<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MonevInternal extends Model
{
    protected $table = 'monev_internal';

    protected $fillable = [
        'tahun_ajaran_id', 'tanggal', 'aspek_dinilai', 'metode',
        'petugas_monev', 'temuan', 'rekomendasi', 'laporan_url',
    ];

    protected $casts = [
        'tanggal'       => 'date',
        'aspek_dinilai' => 'array',
    ];

    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }
}
