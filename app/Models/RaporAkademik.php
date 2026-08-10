<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RaporAkademik extends Model
{
    use HasFactory;

    protected $table = 'rapor_akademik';

    protected $fillable = [
        'peserta_didik_id',
        'tahun_ajaran_id',
        'rombel_id',
        'hadir',
        'izin',
        'sakit',
        'alpa',
        'catatan_wali',
        'keputusan_akhir',
        'is_terbit',
        'tanggal_terbit',
    ];

    protected $casts = [
        'is_terbit' => 'boolean',
        'tanggal_terbit' => 'date',
    ];

    public function pesertaDidik(): BelongsTo
    {
        return $this->belongsTo(PesertaDidik::class, 'peserta_didik_id');
    }

    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }

    public function rombel(): BelongsTo
    {
        return $this->belongsTo(Rombel::class, 'rombel_id');
    }

    public function nilaiAkademik(): HasMany
    {
        return $this->hasMany(NilaiAkademik::class, 'rapor_akademik_id');
    }
}
