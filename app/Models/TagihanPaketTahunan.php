<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TagihanPaketTahunan extends Model
{
    use HasFactory;

    protected $table = 'tagihan_paket_tahunan';

    protected $fillable = [
        'nomor_surat',
        'tahun_ajaran_id',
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
        'tanggal_surat'   => 'date',
        'total_kewajiban' => 'float',
        'total_terbayar'  => 'float',
        'sisa_kewajiban'  => 'float',
    ];

    /**
     * Relasi ke data Peserta Didik (Buku Induk Warga Belajar).
     */
    public function pesertaDidik(): BelongsTo
    {
        return $this->belongsTo(PesertaDidik::class, 'peserta_didik_id');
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
            'total_terbayar'  => $totalTerbayar,
            'sisa_kewajiban'  => $sisaKewajiban,
            'status_paket'    => $status,
        ]);
    }

    /**
     * Helper pembuat nomor surat resmi format PKBM: 04.XXX/PKBMPIKAT/VII/YYYY.
     */
    public static function generateNomorSurat(int $tahun): string
    {
        $bulanRomawi = 'VII'; // Sesuai bulan Juli tahun ajaran baru
        $jumlahAda = static::whereYear('tanggal_surat', $tahun)->count() + 1;
        return sprintf('04.%03d/PKBMPIKAT/%s/%d', $jumlahAda, $bulanRomawi, $tahun);
    }
}
