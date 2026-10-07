<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PenggajianTutor extends Model
{
    use HasFactory;

    protected $table = 'penggajian_tutor';

    protected $fillable = [
        'sk_penggajian_tutor_id',
        'tutor_id',
        'periode_bulan',
        'periode_tahun',
        'total_honor_tutorial',
        'total_honor_tambahan',
        'total_potongan',
        'grand_total_diterima',
        'status',
        'tanggal_bayar',
        'nomor_transaksi_kas',
        'catatan_admin',
        'disetujui_oleh',
    ];

    protected $casts = [
        'periode_bulan'        => 'integer',
        'periode_tahun'        => 'integer',
        'total_honor_tutorial' => 'float',
        'total_honor_tambahan' => 'float',
        'total_potongan'       => 'float',
        'grand_total_diterima' => 'float',
        'tanggal_bayar'        => 'date',
    ];

    /**
     * Relasi ke SK acuan.
     */
    public function sk(): BelongsTo
    {
        return $this->belongsTo(SkPenggajianTutor::class, 'sk_penggajian_tutor_id');
    }

    /**
     * Relasi ke akun tutor.
     */
    public function tutor(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'tutor_id');
    }

    /**
     * Relasi ke detail rincian komponen upah.
     */
    public function details(): HasMany
    {
        return $this->hasMany(PenggajianTutorDetail::class, 'penggajian_tutor_id');
    }

    /**
     * Relasi ke admin penyetuju.
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'disetujui_oleh');
    }

    /**
     * Helper nama periode (contoh: "Oktober 2026")
     */
    public function getNamaPeriodeAttribute(): string
    {
        $bulanIndo = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $namaBulan = $bulanIndo[$this->periode_bulan] ?? "Bulan {$this->periode_bulan}";
        return "{$namaBulan} {$this->periode_tahun}";
    }

    /**
     * Hitung ulang grand total dari tabel detail.
     */
    public function hitungUlangTotal(): void
    {
        $details = $this->details;
        $totalTutorial = $details->where('jenis_kegiatan', 'tutorial')->sum('subtotal');
        $totalTambahan = $details->where('tipe_nilai', 'penambah')->where('jenis_kegiatan', '!=', 'tutorial')->sum('subtotal');
        $totalPotongan = $details->where('tipe_nilai', 'pengurang')->sum('subtotal');
        $grandTotal = ($totalTutorial + $totalTambahan) - $totalPotongan;

        $this->update([
            'total_honor_tutorial' => $totalTutorial,
            'total_honor_tambahan' => $totalTambahan,
            'total_potongan'       => $totalPotongan,
            'grand_total_diterima' => max(0, $grandTotal),
        ]);
    }
}
