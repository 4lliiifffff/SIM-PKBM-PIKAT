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

    public const PREFIX_REVISI_KEPSEK = '[Revisi Kepala Sekolah]';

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
        'periode_bulan' => 'integer',
        'periode_tahun' => 'integer',
        'total_honor_tutorial' => 'float',
        'total_honor_tambahan' => 'float',
        'total_potongan' => 'float',
        'grand_total_diterima' => 'float',
        'tanggal_bayar' => 'date',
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
     * Relasi ke transaksi kas pengeluaran keuangan SIMPIKAT.
     */
    public function transaksiKas(): BelongsTo
    {
        return $this->belongsTo(KeuanganTransaksiKas::class, 'nomor_transaksi_kas', 'nomor_transaksi');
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
     * Nomor slip gaji terstandarisasi (contoh: SLIP-202610-0012).
     */
    public function getNomorSlipAttribute(): string
    {
        $ym = sprintf('%04d%02d', (int) $this->periode_tahun, (int) $this->periode_bulan);

        return 'SLIP-' . $ym . '-' . str_pad((string) $this->id, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Alias total diterima agar kompatibel lintas view.
     */
    public function getTotalDiterimaAttribute(): float
    {
        return (float) ($this->grand_total_diterima ?? 0);
    }

    /**
     * Accessor alias untuk total honor tutorial (sesi mengajar Poin 1 & 2).
     */
    public function getTotalHonorMengajarAttribute(): float
    {
        return (float) ($this->total_honor_tutorial ?? 0);
    }

    /**
     * Accessor alias untuk total tugas tambahan (Poin 3 s.d. 9: Asesmen, e-Rapor, Rapat, Outing, dll).
     */
    public function getTotalTugasTambahanAttribute(): float
    {
        return (float) ($this->total_honor_tambahan ?? 0);
    }

    /**
     * Accessor estimasi total menit mengajar dari komponen sesi tutorial.
     */
    public function getTotalMenitMengajarAttribute(): int
    {
        $tutorialItems = $this->relationLoaded('details')
            ? $this->details->where('jenis_kegiatan', 'tutorial')
            : $this->details()->where('jenis_kegiatan', 'tutorial')->with('skItem')->get();

        return (int) $tutorialItems->sum(function ($detail) {
            $durasi = $detail->durasi_menit ?? $detail->skItem?->durasi_menit;
            if (! $durasi) {
                if (preg_match('/(\d+)\s*Jam/i', $detail->deskripsi, $matches)) {
                    $durasi = (int) $matches[1] * 60;
                } elseif (preg_match('/(\d+)\s*Menit/i', $detail->deskripsi, $matches)) {
                    $durasi = (int) $matches[1];
                } else {
                    $durasi = 120;
                }
            }

            return $durasi * ($detail->volume ?? 1);
        });
    }

    /**
     * Scope: Slip draf yang aktif menunggu persetujuan Kepala Sekolah (bukan yang sedang diminta revisi).
     */
    public function scopeMenungguPersetujuanKepsek($query)
    {
        return $query->whereIn('status', ['draf', 'draft'])
            ->where(function ($q) {
                $q->whereNull('catatan_admin')
                    ->orWhere('catatan_admin', 'not like', self::PREFIX_REVISI_KEPSEK.'%');
            });
    }

    /**
     * Scope: Slip draf yang dikembalikan Kepala Sekolah untuk direvisi oleh Admin Keuangan.
     */
    public function scopePerluRevisiKepsek($query)
    {
        return $query->whereIn('status', ['draf', 'draft'])
            ->where('catatan_admin', 'like', self::PREFIX_REVISI_KEPSEK.'%');
    }

    /**
     * Apakah slip ini sedang berstatus diminta revisi oleh Kepala Sekolah.
     */
    public function getIsPerluRevisiKepsekAttribute(): bool
    {
        return in_array($this->status, ['draf', 'draft'], true)
            && is_string($this->catatan_admin)
            && str_starts_with(trim($this->catatan_admin), self::PREFIX_REVISI_KEPSEK);
    }

    /**
     * Teks bersih catatan revisi dari Kepala Sekolah tanpa prefix sistem.
     */
    public function getCatatanRevisiKepsekAttribute(): ?string
    {
        if (! $this->is_perlu_revisi_kepsek) {
            return null;
        }

        return trim(substr(trim((string) $this->catatan_admin), strlen(self::PREFIX_REVISI_KEPSEK)));
    }

    /**
     * Label status penggajian yang konsisten lintas Admin, Kepala Sekolah, dan Tutor.
     */
    public function getLabelStatusLengkapAttribute(): string
    {
        if ($this->is_perlu_revisi_kepsek) {
            return 'Perlu Revisi Kepsek';
        }

        return match ($this->status) {
            'disetujui' => 'Disetujui & Dibukukan',
            'dibayarkan' => 'Telah Dibayarkan',
            default => 'Menunggu Persetujuan Kepsek',
        };
    }

    /**
     * Hitung ulang grand total dari tabel detail.
     */
    public function hitungUlangTotal(): void
    {
        $this->unsetRelation('details');
        $details = $this->details()->get();
        $totalTutorial = (float) $details->where('jenis_kegiatan', 'tutorial')->sum('subtotal');
        $totalTambahan = (float) $details->where('tipe_nilai', 'penambah')->where('jenis_kegiatan', '!=', 'tutorial')->sum('subtotal');
        $totalPotongan = (float) $details->where('tipe_nilai', 'pengurang')->sum('subtotal');
        $grandTotal = ($totalTutorial + $totalTambahan) - $totalPotongan;

        $this->update([
            'total_honor_tutorial' => $totalTutorial,
            'total_honor_tambahan' => $totalTambahan,
            'total_potongan' => $totalPotongan,
            'grand_total_diterima' => max(0, $grandTotal),
        ]);

        $this->total_honor_tutorial = $totalTutorial;
        $this->total_honor_tambahan = $totalTambahan;
        $this->total_potongan = $totalPotongan;
        $this->grand_total_diterima = max(0, $grandTotal);
    }
}
