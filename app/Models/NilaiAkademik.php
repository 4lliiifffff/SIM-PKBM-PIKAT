<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NilaiAkademik extends Model
{
    use HasFactory;

    protected $table = 'nilai_akademik';

    protected $fillable = [
        'rapor_akademik_id',
        'mata_pelajaran_id',
        'tutor_id',
        'nilai_pengetahuan',
        'predikat_pengetahuan',
        'nilai_keterampilan',
        'predikat_keterampilan',
        'nilai_sikap',
        'sikap_dalam_mapel',
        'sikap_antar_mapel',
        'deskripsi_capaian',
    ];

    /**
     * Sinkronisasi otomatis 3 kolom sikap (nilai_sikap, sikap_dalam_mapel, sikap_antar_mapel)
     * agar nilai sikap yang diinput Tutor maupun Admin tampil 100% seragam di Portal Murid dan Orang Tua.
     */
    protected static function booted(): void
    {
        static::saving(function (self $nilai): void {
            $sikapUtama = $nilai->attributes['nilai_sikap'] ?? null;
            $sikapDalam = $nilai->attributes['sikap_dalam_mapel'] ?? null;
            $sikapAntar = $nilai->attributes['sikap_antar_mapel'] ?? null;

            $nilaiRujukan = $sikapDalam ?: ($sikapUtama ?: $sikapAntar);

            if ($nilaiRujukan !== null && $nilaiRujukan !== '') {
                if (empty($sikapUtama)) {
                    $nilai->attributes['nilai_sikap'] = $nilaiRujukan;
                }
                if (empty($sikapDalam)) {
                    $nilai->attributes['sikap_dalam_mapel'] = $nilaiRujukan;
                }
                if (empty($sikapAntar)) {
                    $nilai->attributes['sikap_antar_mapel'] = $nilaiRujukan;
                }
            }
        });
    }

    public function getSikapDalamMapelEfektifAttribute(): string
    {
        return (string) ($this->sikap_dalam_mapel ?: ($this->nilai_sikap ?: 'B'));
    }

    public function getSikapAntarMapelEfektifAttribute(): string
    {
        return (string) ($this->sikap_antar_mapel ?: ($this->sikap_dalam_mapel ?: ($this->nilai_sikap ?: 'B')));
    }

    public function raporAkademik(): BelongsTo
    {
        return $this->belongsTo(RaporAkademik::class, 'rapor_akademik_id');
    }

    public function mataPelajaran(): BelongsTo
    {
        return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
    }

    public function tutor(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'tutor_id');
    }

    public static function HitungPredikat(int $nilai, int $kkm = 75): string
    {
        if ($nilai >= 90) {
            return 'A';
        }
        if ($nilai >= $kkm) {
            return 'B';
        }
        if ($nilai >= 60) {
            return 'C';
        }

        return 'D';
    }
}
