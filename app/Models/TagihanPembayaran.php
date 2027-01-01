<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TagihanPembayaran extends Model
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

    protected $table = 'tagihan_pembayaran';

    protected $fillable = [
        'nomor_tagihan',
        'paket_tahunan_id',
        'murid_id',
        'peserta_didik_id',
        'kategori_label_id',
        'entitas_tujuan_id',
        'nomor_urut',
        'persentase_angsuran',
        'judul_tagihan',
        'uraian',
        'periode_bulan',
        'periode_tahun',
        'nominal_tagihan',
        'total_terbayar',
        'sisa_tagihan',
        'tanggal_tagihan',
        'tanggal_jatuh_tempo',
        'status',
        'catatan_admin',
        'nominal_dibayar',
        'tanggal_bayar',
        'bank_pengirim',
        'nomor_rekening_pengirim',
        'file_bukti_bayar',
        'catatan_pembayar',
        'dikonfirmasi_oleh',
        'dikonfirmasi_pada',
        'terakhir_diingatkan_wa_pada',
        'jumlah_pengingat_wa',
        'diingatkan_wa_oleh',
        'transaksi_kas_id',
        'created_by',
        'riwayat_pemicu_id',
    ];

    protected $casts = [
        'tanggal_tagihan' => 'date',
        'tanggal_jatuh_tempo' => 'date',
        'tanggal_bayar' => 'date',
        'nominal_tagihan' => 'float',
        'total_terbayar' => 'float',
        'sisa_tagihan' => 'float',
        'nominal_dibayar' => 'float',
        'dikonfirmasi_pada' => 'datetime',
        'terakhir_diingatkan_wa_pada' => 'datetime',
        'jumlah_pengingat_wa' => 'integer',
        'periode_bulan' => 'integer',
        'periode_tahun' => 'integer',
        'nomor_urut' => 'integer',
        'persentase_angsuran' => 'float',
        'riwayat_pemicu_id' => 'integer',
    ];

    /**
     * Relasi ke paket tahunan induk (Surat Acuan Tahunan).
     */
    public function paketTahunan(): BelongsTo
    {
        return $this->belongsTo(TagihanPaketTahunan::class, 'paket_tahunan_id');
    }

    /**
     * Relasi ke data Murid (Buku Induk Murid Lengkap).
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
        return $this->murid_id;
    }

    public function setPesertaDidikIdAttribute(?int $val): void
    {
        $this->attributes['murid_id'] = $val;
    }

    /**
     * Relasi ke kategori label transaksi kas keuangan.
     */
    public function kategoriLabel(): BelongsTo
    {
        return $this->belongsTo(KeuanganKategoriLabel::class, 'kategori_label_id');
    }

    /**
     * Relasi ke entitas tujuan (Sekolah BNI atau Yayasan Mandiri).
     */
    public function entitasTujuan(): BelongsTo
    {
        return $this->belongsTo(TagihanEntitasTujuan::class, 'entitas_tujuan_id');
    }

    /**
     * Relasi ke seluruh riwayat pembayaran angsuran / cicilan.
     */
    public function riwayatPembayaran()
    {
        return $this->hasMany(TagihanRiwayatPembayaran::class, 'tagihan_pembayaran_id')->orderBy('cicilan_ke');
    }

    /**
     * Relasi ke rincian alokasi dana FIFO yang masuk ke pos tagihan ini (termasuk dari kelebihan bayar bulan lain).
     */
    public function alokasiPembayaran()
    {
        return $this->hasMany(TagihanAlokasiPembayaran::class, 'tagihan_pembayaran_id')->orderBy('id');
    }

    /**
     * Relasi ke transaksi kas saat tagihan dinyatakan lunas.
     */
    public function transaksiKas(): BelongsTo
    {
        return $this->belongsTo(KeuanganTransaksiKas::class, 'transaksi_kas_id');
    }

    /**
     * Relasi ke admin pemverifikasi konfirmasi pembayaran.
     */
    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'dikonfirmasi_oleh');
    }

    /**
     * Relasi ke pembuat tagihan (Admin).
     */
    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'created_by');
    }

    /**
     * Hitung ulang status dan sisa tagihan dari alokasi FIFO sah maupun riwayat cicilan langsung (backwards-compatible).
     */
    public function rekalkulasiCicilan(bool $rekalkulasiPaket = true): void
    {
        // 1. Nominal sah yang masuk lewat tabel alokasi FIFO (bisa berasal dari transfer bulan ini maupun kelebihan bulan lain)
        $dariAlokasi = (float) TagihanAlokasiPembayaran::where('tagihan_pembayaran_id', $this->id)
            ->whereHas('riwayatPembayaran', fn ($q) => $q->where('status', 'diterima'))
            ->sum('nominal_dialokasikan');

        // 2. Nominal sah dari riwayat cicilan lama yang belum memiliki baris alokasi (zero double-counting)
        $dariRiwayatLama = (float) $this->riwayatPembayaran()
            ->where('status', 'diterima')
            ->whereDoesntHave('alokasiPembayaran')
            ->sum('nominal_bayar');

        $totalTerbayar = round($dariAlokasi + $dariRiwayatLama, 2);
        $nominalTagihan = (float) $this->nominal_tagihan;
        $sisa = max(0.0, round($nominalTagihan - $totalTerbayar, 2));

        $adaMenunggu = $this->riwayatPembayaran()
            ->where('status', 'menunggu_konfirmasi')
            ->exists();

        $status = $this->status;
        if ($this->status !== 'tidak_aktif' && $this->status !== 'dibatalkan') {
            if ($sisa <= 0.0 && $nominalTagihan > 0.0) {
                $status = 'lunas';
            } elseif ($adaMenunggu) {
                $status = 'menunggu_konfirmasi';
            } elseif ($totalTerbayar > 0.0) {
                $status = 'dicicil';
            } else {
                $status = 'belum_dibayar';
            }
        }

        $this->update([
            'total_terbayar' => $totalTerbayar,
            'sisa_tagihan' => $sisa,
            'nominal_dibayar' => $totalTerbayar,
            'status' => $status,
        ]);

        if ($rekalkulasiPaket && $this->paketTahunan) {
            $this->paketTahunan->rekalkulasiTotal();
        }
    }

    /**
     * Scope tagihan yang butuh verifikasi admin.
     */
    public function scopeMenungguKonfirmasi($query)
    {
        return $query->where('status', 'menunggu_konfirmasi');
    }

    /**
     * Scope tagihan aktif yang belum lunas.
     */
    public function scopeBelumLunas($query)
    {
        return $query->whereIn('status', ['belum_dibayar', 'dicicil', 'menunggu_konfirmasi', 'ditolak']);
    }

    /**
     * Scope tagihan lunas.
     */
    public function scopeLunas($query)
    {
        return $query->where('status', 'lunas');
    }

    /**
     * Sisa tagihan efektif yang selalu akurat (0.0 bila sudah lunas / dibatalkan / tidak aktif).
     */
    public function getSisaEfektifAttribute(): float
    {
        return \App\Services\Keuangan\LayananRingkasanTagihanKeluarga::hitungSisaEfektif($this);
    }

    /**
     * Label teks status ramah antarmuka.
     */
    public function getLabelStatusAttribute(): string
    {
        return match ($this->status) {
            'belum_dibayar' => 'Belum Dibayar',
            'dicicil' => 'Sedang Dicicil',
            'menunggu_konfirmasi' => 'Menunggu Verifikasi',
            'lunas' => 'Lunas',
            'ditolak' => 'Bukti Ditolak',
            'dibatalkan' => 'Dibatalkan',
            'tidak_aktif' => 'Tidak Ditagihkan',
            default => ucfirst($this->status),
        };
    }

    /**
     * Warna badge status sesuai standar tema SIMPIKAT.
     */
    public function getWarnaBadgeAttribute(): string
    {
        return match ($this->status) {
            'belum_dibayar' => 'warning',
            'dicicil' => 'info',
            'menunggu_konfirmasi' => 'warning',
            'lunas' => 'success',
            'ditolak' => 'danger',
            'dibatalkan', 'tidak_aktif' => 'neutral',
            default => 'neutral',
        };
    }

    /**
     * Helper pembuat nomor tagihan otomatis (TAG-YYYYMM-XXXX) secara atomik dan bebas duplikasi.
     */
    public static function generateNomorTagihan(): string
    {
        $bulanTahun = date('Ym');
        $prefix = "TAG-{$bulanTahun}-";
        $daftarNomor = static::where('nomor_tagihan', 'like', $prefix.'%')
            ->lockForUpdate()
            ->pluck('nomor_tagihan');

        $maxUrutan = 0;
        foreach ($daftarNomor as $nomor) {
            if (preg_match('/^TAG-\d{6}-(\d+)$/', (string) $nomor, $m)) {
                $angka = (int) $m[1];
                if ($angka > $maxUrutan) {
                    $maxUrutan = $angka;
                }
            }
        }

        $urutan = $maxUrutan + 1;
        $kandidat = sprintf('TAG-%s-%04d', $bulanTahun, $urutan);

        while (static::where('nomor_tagihan', $kandidat)->exists()) {
            $urutan++;
            $kandidat = sprintf('TAG-%s-%04d', $bulanTahun, $urutan);
        }

        return $kandidat;
    }
}
