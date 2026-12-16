<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Jejak alokasi pembayaran FIFO per pos bulan.
 * Mencatat secara atomik bagaimana 1 bukti transfer orang tua (TagihanRiwayatPembayaran)
 * melunasi tunggakan bulan sebelumnya, bulan berjalan, atau memotong bulan berikutnya.
 */
class TagihanAlokasiPembayaran extends Model
{
    protected $table = 'tagihan_alokasi_pembayaran';

    protected $fillable = [
        'riwayat_pembayaran_id',
        'tagihan_pembayaran_id',
        'nominal_dialokasikan',
        'jenis_alokasi',
        'urutan_alokasi',
    ];

    protected $casts = [
        'nominal_dialokasikan' => 'float',
        'urutan_alokasi' => 'integer',
    ];

    /**
     * Relasi ke bukti riwayat pembayaran induk.
     */
    public function riwayatPembayaran(): BelongsTo
    {
        return $this->belongsTo(TagihanRiwayatPembayaran::class, 'riwayat_pembayaran_id');
    }

    /**
     * Relasi ke pos tagihan bulanan yang menerima alokasi dana.
     */
    public function tagihan(): BelongsTo
    {
        return $this->belongsTo(TagihanPembayaran::class, 'tagihan_pembayaran_id');
    }

    /**
     * Label ramah antarmuka untuk jenis alokasi.
     */
    public function getLabelJenisAttribute(): string
    {
        return match ($this->jenis_alokasi) {
            'tunggakan_lalu' => 'Pelunasan Tunggakan',
            'potong_bulan_depan' => 'Potong Bulan Berikutnya',
            default => 'Pembayaran Bulan Berjalan',
        };
    }
}
