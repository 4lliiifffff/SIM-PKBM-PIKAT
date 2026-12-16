<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TagihanRiwayatPembayaran extends Model
{
    use HasFactory;

    protected $table = 'tagihan_riwayat_pembayaran';

    protected $fillable = [
        'nomor_transaksi_bayar',
        'tagihan_pembayaran_id',
        'paket_tahunan_id',
        'cicilan_ke',
        'nominal_bayar',
        'nominal_diajukan',
        'tanggal_bayar',
        'bank_pengirim',
        'nomor_rekening_pengirim',
        'nama_pengirim',
        'file_bukti_bayar',
        'catatan_pembayar',
        'status',
        'is_lintas_bulan',
        'mode_kelebihan',
        'nominal_kelebihan_refund',
        'status_refund',
        'refund_pada',
        'refund_oleh',
        'refund_transaksi_kas_id',
        'refund_catatan',
        'catatan_admin',
        'transaksi_kas_id',
        'dikonfirmasi_oleh',
        'dikonfirmasi_pada',
        'created_by',
    ];

    protected $casts = [
        'tanggal_bayar' => 'date',
        'nominal_bayar' => 'float',
        'nominal_diajukan' => 'float',
        'nominal_kelebihan_refund' => 'float',
        'cicilan_ke' => 'integer',
        'is_lintas_bulan' => 'boolean',
        'dikonfirmasi_pada' => 'datetime',
        'refund_pada' => 'datetime',
    ];

    /**
     * Relasi ke paket tagihan semester / tahunan induk.
     */
    public function paketTahunan(): BelongsTo
    {
        return $this->belongsTo(TagihanPaketTahunan::class, 'paket_tahunan_id');
    }

    /**
     * Relasi ke rincian alokasi FIFO per bulan yang menerima dana dari transfer ini.
     */
    public function alokasiPembayaran(): HasMany
    {
        return $this->hasMany(TagihanAlokasiPembayaran::class, 'riwayat_pembayaran_id')->orderBy('urutan_alokasi');
    }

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
     * Relasi ke staf admin yang menyelesaikan pengembalian dana (refund).
     */
    public function pemrosesRefund(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'refund_oleh');
    }

    /**
     * Relasi ke transaksi kas keluar BKU untuk pengembalian kelebihan dana (refund).
     */
    public function transaksiKasRefund(): BelongsTo
    {
        return $this->belongsTo(KeuanganTransaksiKas::class, 'refund_transaksi_kas_id');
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
        $prefix = "BYR-{$bulanTahun}-";
        $daftarNomor = static::where('nomor_transaksi_bayar', 'like', $prefix.'%')
            ->lockForUpdate()
            ->pluck('nomor_transaksi_bayar');

        $maxUrutan = 0;
        foreach ($daftarNomor as $nomor) {
            if (preg_match('/^BYR-\d{6}-(\d+)$/', (string) $nomor, $m)) {
                $angka = (int) $m[1];
                if ($angka > $maxUrutan) {
                    $maxUrutan = $angka;
                }
            }
        }

        $urutan = $maxUrutan + 1;
        $kandidat = sprintf('BYR-%s-%04d', $bulanTahun, $urutan);

        while (static::where('nomor_transaksi_bayar', $kandidat)->exists()) {
            $urutan++;
            $kandidat = sprintf('BYR-%s-%04d', $bulanTahun, $urutan);
        }

        return $kandidat;
    }
}
