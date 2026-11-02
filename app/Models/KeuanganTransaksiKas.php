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
    use DapatDicariMeili, HasFactory;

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
     * Relasi ke tagihan pembayaran murid jika transaksi berasal dari pelunasan tagihan.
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
     * Sinkronisasikan pencatatan transaksi kas ke Jurnal Umum Double-Entry akuntansi.
     */
    public function sinkronkanJurnal(string $sumber = 'kas_harian'): ?JurnalTransaksi
    {
        // Hindari pembuatan jurnal ganda jika sudah ada dengan nomor referensi yang sama
        $jurnalAda = JurnalTransaksi::where('nomor_referensi', $this->nomor_transaksi)->first();
        if ($jurnalAda) {
            return $jurnalAda;
        }

        $kasUtama = AkunKeuangan::where('kode_akun', '1101')->first();
        $kategori = $this->kategoriLabel;
        $kodePemetaan = $kategori?->kode_akun_pemetaan;

        if (! $kodePemetaan) {
            $kodePemetaan = ($this->jenis === 'masuk') ? '4199' : '5299';
        }

        $akunLawan = AkunKeuangan::where('kode_akun', $kodePemetaan)->first();
        if (! $akunLawan) {
            $akunLawan = ($this->jenis === 'masuk')
                ? AkunKeuangan::where('kategori', 'pendapatan')->first()
                : AkunKeuangan::where('kategori', 'beban')->first();
        }

        if (! $kasUtama || ! $akunLawan) {
            return null;
        }

        $label = $kategori?->nama_label ?? $this->label_kategori;
        $uraian = $this->keterangan ?: "Transaksi Kas: {$label}";
        $tanggalTrx = $this->tanggal ? $this->tanggal->toDateString() : now()->toDateString();
        $nominal = (float) $this->nominal;

        $jurnal = JurnalTransaksi::create([
            'nomor_transaksi' => JurnalTransaksi::buatNomorTransaksi(),
            'tanggal' => $tanggalTrx,
            'nomor_referensi' => $this->nomor_transaksi,
            'sumber_transaksi' => $sumber,
            'uraian' => $uraian,
            'total_nominal' => $nominal,
            'dokumen_bukti_url' => $this->file_bukti,
            'created_by' => $this->created_by,
        ]);

        if ($this->jenis === 'masuk') {
            // Debit Kas, Kredit Pendapatan
            JurnalDetail::create([
                'jurnal_transaksi_id' => $jurnal->id,
                'akun_keuangan_id' => $kasUtama->id,
                'debit' => $nominal,
                'kredit' => 0,
                'keterangan' => "Kas Masuk ({$this->nomor_transaksi}) - {$label}",
            ]);
            JurnalDetail::create([
                'jurnal_transaksi_id' => $jurnal->id,
                'akun_keuangan_id' => $akunLawan->id,
                'debit' => 0,
                'kredit' => $nominal,
                'keterangan' => $uraian,
            ]);
        } else {
            // Debit Beban, Kredit Kas
            JurnalDetail::create([
                'jurnal_transaksi_id' => $jurnal->id,
                'akun_keuangan_id' => $akunLawan->id,
                'debit' => $nominal,
                'kredit' => 0,
                'keterangan' => $uraian,
            ]);
            JurnalDetail::create([
                'jurnal_transaksi_id' => $jurnal->id,
                'akun_keuangan_id' => $kasUtama->id,
                'debit' => 0,
                'kredit' => $nominal,
                'keterangan' => "Kas Keluar ({$this->nomor_transaksi}) - {$label}",
            ]);
        }

        return $jurnal;
    }

    /**
     * Hapus jurnal transaksi otomatis yang terhubung ke transaksi kas ini.
     */
    public function hapusJurnalTerkait(): void
    {
        $jurnalTerkait = JurnalTransaksi::where('nomor_referensi', $this->nomor_transaksi)->get();
        foreach ($jurnalTerkait as $jurnal) {
            $jurnal->delete();
        }
    }

    /**
     * Konversi data transaksi kas ke format dokumen pencarian Meilisearch.
     */
    public function keArrayPencarian(): array
    {
        return [
            'id' => $this->id,
            'nomor_transaksi' => $this->nomor_transaksi,
            'jenis' => $this->jenis,
            'label_kategori' => $this->label_kategori,
            'keterangan' => $this->keterangan,
            'nama_pihak' => $this->nama_pihak,
            'nominal' => (float) $this->nominal,
            'tanggal' => $this->tanggal ? $this->tanggal->format('Y-m-d') : null,
        ];
    }
}
