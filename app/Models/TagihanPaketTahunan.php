<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TagihanPaketTahunan extends Model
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

    protected $table = 'tagihan_paket_tahunan';

    protected $fillable = [
        'nomor_surat',
        'tahun_ajaran_id',
        'murid_id',
        'peserta_didik_id',
        'wali_id',
        'tanggal_surat',
        'program_layanan',
        'total_kewajiban',
        'total_terbayar',
        'sisa_kewajiban',
        'status_paket',
        'catatan',
        'created_by',
    ];

    protected $casts = [
        'tanggal_surat' => 'date',
        'total_kewajiban' => 'float',
        'total_terbayar' => 'float',
        'sisa_kewajiban' => 'float',
    ];

    /**
     * Relasi ke data Murid (Buku Induk Register Abadi Murid).
     */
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
    /**
     * Relasi ke data Orang Tua / Wali.
     */
    public function wali(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'wali_id');
    }

    /**
     * Relasi ke Tahun Ajaran akademik.
     */
    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }

    /**
     * Relasi ke seluruh pos rincian tagihan dalam paket ini.
     */
    public function posTagihan(): HasMany
    {
        return $this->hasMany(TagihanPembayaran::class, 'paket_tahunan_id')->orderBy('nomor_urut');
    }

    /**
     * Relasi ke pembuat paket tagihan (Admin).
     */
    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'created_by');
    }

    /**
     * Hitung ulang total terbayar dan sisa kewajiban paket tahunan ini.
     */
    public function rekalkulasiTotal(): void
    {
        $totalKewajiban = (float) $this->posTagihan()
            ->where('status', '!=', 'tidak_aktif')
            ->sum('nominal_tagihan');

        $totalTerbayar = (float) $this->posTagihan()
            ->where('status', '!=', 'tidak_aktif')
            ->sum('total_terbayar');

        $sisaKewajiban = max(0.0, $totalKewajiban - $totalTerbayar);
        $status = ($sisaKewajiban <= 0.0 && $totalKewajiban > 0.0) ? 'lunas' : 'aktif';

        $this->update([
            'total_kewajiban' => $totalKewajiban,
            'total_terbayar' => $totalTerbayar,
            'sisa_kewajiban' => $sisaKewajiban,
            'status_paket' => $status,
        ]);
    }

    /**
     * Helper pembuat nomor surat resmi format PKBM: 04.XXX/PKBMPIKAT/VII/YYYY.
     */
    public static function generateNomorSurat(int $tahun): string
    {
        $bulanRomawi = 'VII'; // Sesuai bulan Juli tahun ajaran baru
        $terakhir = static::whereYear('tanggal_surat', $tahun)
            ->where('nomor_surat', 'like', "04.%/PKBMPIKAT/%/{$tahun}")
            ->orderByDesc('id')
            ->value('nomor_surat');

        $urutan = 1;
        if ($terakhir && preg_match('/04\.(\d+)\/PKBMPIKAT/i', $terakhir, $m)) {
            $urutan = ((int) $m[1]) + 1;
        }

        return sprintf('04.%03d/PKBMPIKAT/%s/%d', $urutan, $bulanRomawi, $tahun);
    }
}
