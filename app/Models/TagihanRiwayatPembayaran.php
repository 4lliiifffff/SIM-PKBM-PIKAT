<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TagihanRiwayatPembayaran extends Model
{
    use HasFactory;

    protected $table = 'tagihan_riwayat_pembayaran';

    protected $fillable = [
        'nomor_transaksi_bayar',
        'tagihan_pembayaran_id',
        'cicilan_ke',
        'nominal_bayar',
        'tanggal_bayar',
        'bank_pengirim',
        'nomor_rekening_pengirim',
        'nama_pengirim',
        'file_bukti_bayar',
        'catatan_pembayar',
        'status',
        'catatan_admin',
        'transaksi_kas_id',
        'dikonfirmasi_oleh',
        'dikonfirmasi_pada',
        'created_by',
    ];

    protected $casts = [
        'tanggal_bayar' => 'date',
        'nominal_bayar' => 'float',
        'cicilan_ke' => 'integer',
        'dikonfirmasi_pada' => 'datetime',
    ];

    /**
     * Relasi ke pos tagihan induk.
     */
    public function tagihan(): BelongsTo
    {
        return $this->belongsTo(TagihanPembayaran::class, 'tagihan_pembayaran_id');
    }

    /**
     * Relasi ke transaksi kas keuangan (jika masuk kas sekolah).
     */
    public function transaksiKas(): BelongsTo
    {
        return $this->belongsTo(KeuanganTransaksiKas::class, 'transaksi_kas_id');
    }

    /**
     * Relasi ke staf admin yang memverifikasi pembayaran.
     */
    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'dikonfirmasi_oleh');
    }

    /**
     * Relasi ke akun orang tua/wali yang mengirimkan bukti.
     */
    public function pembayar(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'created_by');
    }

    /**
     * Helper pembuat nomor tanda terima pembayaran/cicilan otomatis: BYR-YYYYMM-XXXX.
     */
    public static function generateNomorTransaksi(): string
    {
        $bulanTahun = date('Ym');
        $terakhir = static::where('nomor_transaksi_bayar', 'like', "BYR-{$bulanTahun}-%")
            ->orderByDesc('nomor_transaksi_bayar')
            ->value('nomor_transaksi_bayar');

        $urutan = $terakhir ? ((int) substr($terakhir, -4) + 1) : 1;

        return sprintf('BYR-%s-%04d', $bulanTahun, $urutan);
    }
}
