<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RaporAkademik extends Model
{
    protected static function booted(): void
    {
        static::saving(function ($model) {
            $val = $model->attributes['murid_id'] ?? ($model->attributes['peserta_didik_id'] ?? null);
            if ($val !== null) {
                $model->attributes['murid_id'] = $val;
                $model->attributes['peserta_didik_id'] = $val;
            }
        });
    }

    use HasFactory;

    protected $table = 'rapor_akademik';

    protected $fillable = [
        'murid_id',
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
        'status_pengesahan_kepsek',
        'disahkan_kepsek_oleh',
        'disahkan_kepsek_pada',
        'catatan_kepsek',
    ];

    protected $casts = [
        'is_terbit' => 'boolean',
        'tanggal_terbit' => 'date',
        'disahkan_kepsek_pada' => 'datetime',
        'kenaikan_tanggal' => 'date',
        'ekstrakurikuler' => 'array',
        'prestasi' => 'array',
    ];

    public function pengesahKepsek(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'disahkan_kepsek_oleh');
    }

    public function murid(): BelongsTo
    {
        return $this->belongsTo(Murid::class, 'murid_id');
    }

    public function pesertaDidik(): BelongsTo
    {
        return $this->murid();
    }

    public function getPesertaDidikIdAttribute(): ?int
    {
        return $this->attributes['peserta_didik_id'] ?? ($this->attributes['murid_id'] ?? null);
    }

    public function setPesertaDidikIdAttribute(?int $val): void
    {
        $this->attributes['murid_id'] = $val;
        $this->attributes['peserta_didik_id'] = $val;
    }

    public function setMuridIdAttribute(?int $val): void
    {
        $this->attributes['murid_id'] = $val;
        $this->attributes['peserta_didik_id'] = $val;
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
     * Hitung persentase kehadiran murid untuk pemenuhan Standar Butir 16 BAN-PDM.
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

    /**
     * Memeriksa apakah rapor sudah memiliki setidaknya satu mata pelajaran
     * dengan nilai pengetahuan atau nilai keterampilan lebih besar dari 0.
     */
    public function getMemilikiNilaiValidAttribute(): bool
    {
        if ($this->relationLoaded('nilaiAkademik')) {
            return $this->nilaiAkademik->contains(function ($item) {
                return ((float) $item->nilai_pengetahuan > 0) || ((float) $item->nilai_keterampilan > 0);
            });
        }

        return $this->nilaiAkademik()
            ->where(function ($query) {
                $query->where('nilai_pengetahuan', '>', 0)
                    ->orWhere('nilai_keterampilan', '>', 0);
            })
            ->exists();
    }

    /**
     * Mengembalikan status evaluasi rapor:
     * - 'terbit': Rapor telah disahkan dan dipublikasikan resmi.
     * - 'semester_berjalan': Murid baru atau semester aktif berjalan di mana nilai UAS belum diinput.
     * - 'draf': Nilai UAS/asesmen telah diinput namun belum diterbitkan secara publik.
     */
    public function getStatusRaporAttribute(): string
    {
        if ($this->is_terbit) {
            return 'terbit';
        }

        if (! $this->memiliki_nilai_valid) {
            return 'semester_berjalan';
        }

        return 'draf';
    }

    /**
     * Label teks yang ramah pengguna untuk status rapor.
     */
    public function getLabelStatusRaporAttribute(): string
    {
        return match ($this->status_rapor) {
            'terbit' => 'Terbit Resmi',
            'semester_berjalan' => 'Semester Berjalan (Menunggu UAS)',
            default => 'Draf (Nilai Terisi)',
        };
    }
}
