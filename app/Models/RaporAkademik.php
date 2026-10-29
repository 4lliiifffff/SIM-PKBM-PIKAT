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
        'ekstrakurikuler',
        'prestasi',
        'akhlak_nilai',
        'akhlak_keterangan',
        'keterampilan_nilai',
        'keterampilan_keterangan',
        'catatan_wali',
        'keputusan_akhir',
        'kenaikan_keputusan',
        'kenaikan_kelas_tujuan',
        'kenaikan_tanggal',
        'is_terbit',
        'tanggal_terbit',
    ];

    protected $casts = [
        'is_terbit' => 'boolean',
        'tanggal_terbit' => 'date',
        'kenaikan_tanggal' => 'date',
        'ekstrakurikuler' => 'array',
        'prestasi' => 'array',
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

    public function nilai(): HasMany
    {
        return $this->nilaiAkademik();
    }

    /**
     * Hitung total hari efektif belajar pada semester ini (Hadir + Sakit + Izin + Alpa).
     */
    public function getTotalHariEfektifAttribute(): int
    {
        return (int) $this->hadir + (int) $this->sakit + (int) $this->izin + (int) $this->alpa;
    }

    /**
     * Hitung persentase kehadiran peserta didik untuk pemenuhan Standar Butir 16 BAN-PDM.
     */
    public function getPersentaseKehadiranAttribute(): float
    {
        $total = $this->total_hari_efektif;

        return $total > 0 ? round(((int) $this->hadir / $total) * 100, 1) : 0.0;
    }

    /**
     * Predikat tingkat kehadiran sesuai rubrik evaluasi akreditasi BAN-PDM:
     * - >= 85%: Sangat Baik (A) - Standar Unggul
     * - 70% - 84%: Baik (B) - Standar Memenuhi
     * - 60% - 69%: Cukup (C)
     * - < 60%: Kurang (D)
     */
    public function getPredikatKehadiranAttribute(): string
    {
        $persen = $this->persentase_kehadiran;
        if ($persen >= 85) {
            return 'Sangat Baik (A)';
        }
        if ($persen >= 70) {
            return 'Baik (B)';
        }
        if ($persen >= 60) {
            return 'Cukup (C)';
        }

        return 'Kurang (D)';
    }
}
