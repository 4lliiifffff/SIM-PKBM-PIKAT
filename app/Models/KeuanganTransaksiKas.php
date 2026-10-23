<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\DapatDicariMeili;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class KeuanganTransaksiKas extends Model
{
    use HasFactory, DapatDicariMeili;

    protected $table = 'keuangan_transaksi_kas';

    protected $fillable = [
        'nomor_transaksi',
        'tanggal',
        'jenis',
        'kategori_label_id',
        'label_kategori',
        'nominal',
        'keterangan',
        'nama_pihak',
        'file_bukti',
        'created_by',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'nominal' => 'float',
    ];

    /**
     * Relasi ke kategori label transaksi.
     */
    public function kategoriLabel(): BelongsTo
    {
        return $this->belongsTo(KeuanganKategoriLabel::class, 'kategori_label_id');
    }

    /**
     * Relasi ke pengguna pencatat transaksi.
     */
    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'created_by');
    }

    /**
     * Relasi ke tagihan pembayaran siswa jika transaksi berasal dari pelunasan tagihan.
     */
    public function tagihan(): HasOne
    {
        return $this->hasOne(TagihanPembayaran::class, 'transaksi_kas_id');
    }

    /**
     * Scope filter pemasukan.
     */
    public function scopePemasukan($query)
    {
        return $query->where('jenis', 'masuk');
    }

    /**
     * Scope filter pengeluaran.
     */
    public function scopePengeluaran($query)
    {
        return $query->where('jenis', 'keluar');
    }

    /**
     * Helper generate nomor transaksi otomatis: TRX-YYYYMMDD-XXXX
     */
    public static function generateNomorTransaksi(string $jenis = 'masuk'): string
    {
        $prefix = ($jenis === 'masuk') ? 'KM' : 'KK'; // Kas Masuk / Kas Keluar
        $tgl = date('Ymd');
        $random = strtoupper(bin2hex(random_bytes(2)));
        return "{$prefix}-{$tgl}-{$random}";
    }

    /**
     * Konversi data transaksi kas ke format dokumen pencarian Meilisearch.
     */
    public function keArrayPencarian(): array
    {
        return [
            'id'              => $this->id,
            'nomor_transaksi' => $this->nomor_transaksi,
            'jenis'           => $this->jenis,
            'label_kategori'  => $this->label_kategori,
            'keterangan'      => $this->keterangan,
            'nama_pihak'      => $this->nama_pihak,
            'nominal'         => (float) $this->nominal,
            'tanggal'         => $this->tanggal ? $this->tanggal->format('Y-m-d') : null,
        ];
    }
}
