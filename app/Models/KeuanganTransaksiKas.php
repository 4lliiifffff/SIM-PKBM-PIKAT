<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\DapatDicari;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class KeuanganTransaksiKas extends Model
{
    use DapatDicari, HasFactory;

    protected $table = 'keuangan_transaksi_kas';

    protected $fillable = [
        'nomor_transaksi',
        'tanggal',
        'jenis',
        'kantong_kas_id',
        'nama_kantong_kas',
        'jenis_mutasi',
        'pasangan_transaksi_id',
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
        'kantong_kas_id' => 'integer',
        'pasangan_transaksi_id' => 'integer',
    ];

    /**
     * Relasi ke sumber dana / kantong kas (Kas Kecil, Kas Besar, Bank BNI, Bank BJB, dll.).
     */
    public function kantongKas(): BelongsTo
    {
        return $this->belongsTo(KeuanganKantongKas::class, 'kantong_kas_id');
    }

    /**
     * Relasi ke transaksi pasangan apabila merupakan mutasi pindah buku antar-kantong.
     */
    public function pasanganTransaksi(): BelongsTo
    {
        return $this->belongsTo(self::class, 'pasangan_transaksi_id');
    }

    /**
     * Label tampilan ramah pengguna untuk sumber dana / kantong kas.
     */
    public function getLabelKantongAttribute(): string
    {
        if ($this->relationLoaded('kantongKas') && $this->kantongKas) {
            return (string) $this->kantongKas->nama;
        }

        if (! empty($this->nama_kantong_kas)) {
            return (string) $this->nama_kantong_kas;
        }

        return $this->kantongKas?->nama ?? 'Cash - Kas Kecil';
    }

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
     * Relasi ke riwayat pembayaran cicilan tagihan murid.
     */
    public function riwayatPembayaranTagihan(): HasOne
    {
        return $this->hasOne(TagihanRiwayatPembayaran::class, 'transaksi_kas_id');
    }

    /**
     * Relasi ke slip penggajian tutor jika transaksi berasal dari pembayaran gaji.
     */
    public function penggajianTutor(): HasOne
    {
        return $this->hasOne(PenggajianTutor::class, 'nomor_transaksi_kas', 'nomor_transaksi');
    }

    /**
     * Periksa apakah transaksi kas ini terhubung ke sub-ledger (Tagihan Murid atau Penggajian Tutor).
     */
    public function sumberSubLedgerTerkait(): ?string
    {
        $riwayat = $this->riwayatPembayaranTagihan()->with('tagihan')->first();
        if ($riwayat) {
            $noTagihan = $riwayat->tagihan?->nomor_tagihan ?? '#'.$riwayat->tagihan_pembayaran_id;

            return "Pembayaran Cicilan #{$riwayat->nomor_transaksi_bayar} (Tagihan {$noTagihan}). Silakan gunakan tombol Batalkan Persetujuan pada menu Tagihan Pendidikan.";
        }

        $tagihan = $this->tagihan()->first();
        if ($tagihan) {
            return "Tagihan Pendidikan #{$tagihan->nomor_tagihan}. Silakan gunakan fitur Batalkan Pelunasan pada menu Tagihan Pendidikan.";
        }

        $payroll = $this->penggajianTutor()->with('tutor')->first();
        if ($payroll) {
            $namaTutor = $payroll->tutor?->nama ?? 'Tutor';

            return "Slip Penggajian Tutor ({$namaTutor} - {$payroll->nama_periode}). Silakan gunakan tombol Buka Kunci / Revisi pada menu Penggajian Tutor.";
        }

        return null;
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
        do {
            $random = strtoupper(bin2hex(random_bytes(2)));
            $kandidat = "{$prefix}-{$tgl}-{$random}";
        } while (static::where('nomor_transaksi', $kandidat)->exists());

        return $kandidat;
    }

    /**
     * Sinkronisasikan pencatatan transaksi kas ke Jurnal Umum Double-Entry akuntansi.
     * Memakai akun COA aset likuid milik kantong kas terpilih (Kas Kecil 1101, Kas Besar 1100,
     * Bank BNI 1102, Bank BJB 1103, dst.) sehingga Buku Besar & Laporan Keuangan selalu sinkron.
     */
    public function sinkronkanJurnal(string $sumber = 'kas_harian'): ?JurnalTransaksi
    {
        // Mutasi transfer antar-kantong dikelola tersendiri (Debit Kantong Tujuan / Kredit Kantong Asal)
        if ($this->jenis_mutasi === 'transfer_internal') {
            return null;
        }

        // Hindari pembuatan jurnal ganda jika sudah ada dengan nomor referensi yang sama
        $jurnalAda = JurnalTransaksi::where('nomor_referensi', $this->nomor_transaksi)->first();
        if ($jurnalAda) {
            return $jurnalAda;
        }

        // Resolve akun kas/bank sesuai kantong dana yang dipilih (tidak lagi hardcoded 1101)
        $kantong = $this->kantongKas;
        $kasUtama = $kantong ? $kantong->pastikanAkunCoa() : null;
        if (! $kasUtama) {
            $kasUtama = AkunKeuangan::where('kode_akun', '1101')->first();
        }

        $kategori = $this->kategoriLabel;
        $kodePemetaan = $kategori?->kode_akun_pemetaan;

        if (! $kodePemetaan) {
            $kodePemetaan = ($this->jenis === 'masuk') ? '4199' : '5199';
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
        $labelKantong = $kantong?->nama ?? $this->nama_kantong_kas ?? $kasUtama->nama_akun;
        $uraian = Str::limit((string) ($this->keterangan ?: "Transaksi Kas ({$labelKantong}): {$label}"), 250);
        $keteranganKasMasuk = Str::limit("Masuk [{$labelKantong}] ({$this->nomor_transaksi}) - {$label}", 250);
        $keteranganKasKeluar = Str::limit("Keluar [{$labelKantong}] ({$this->nomor_transaksi}) - {$label}", 250);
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
            // Debit Akun Kas/Bank Terpilih, Kredit Pendapatan
            JurnalDetail::create([
                'jurnal_transaksi_id' => $jurnal->id,
                'akun_keuangan_id' => $kasUtama->id,
                'debit' => $nominal,
                'kredit' => 0,
                'keterangan' => $keteranganKasMasuk,
            ]);
            JurnalDetail::create([
                'jurnal_transaksi_id' => $jurnal->id,
                'akun_keuangan_id' => $akunLawan->id,
                'debit' => 0,
                'kredit' => $nominal,
                'keterangan' => $uraian,
            ]);
        } else {
            // Debit Beban, Kredit Akun Kas/Bank Terpilih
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
                'keterangan' => $keteranganKasKeluar,
            ]);
        }

        return $jurnal;
    }

    /**
     * Sinkronisasi ulang jurnal terkait secara atomik saat transaksi kas diedit (kategori, kantong dana, nominal, tanggal).
     */
    public function resinkronkanJurnal(?string $sumber = null): ?JurnalTransaksi
    {
        $jurnalLama = JurnalTransaksi::where('nomor_referensi', $this->nomor_transaksi)->first();
        $sumberEfektif = $sumber ?: ($jurnalLama?->sumber_transaksi ?: 'kas_harian');

        $this->hapusJurnalTerkait();
        $this->unsetRelation('kategoriLabel');
        $this->unsetRelation('kantongKas');

        return $this->sinkronkanJurnal($sumberEfektif);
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
     * Konversi data transaksi kas ke format dokumen pencarian database.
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
