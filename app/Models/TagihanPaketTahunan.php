<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TagihanPaketTahunan extends Model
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

    protected $table = 'tagihan_paket_tahunan';

    protected $fillable = [
        'nomor_surat',
        'tipe_paket',
        'skema_angsuran',
        'semester',
        'jumlah_bulan',
        'nominal_per_bulan',
        'tahun_ajaran_id',
        'murid_id',
        'peserta_didik_id',
        'wali_id',
        'entitas_tujuan_id',
        'tanggal_surat',
        'tanggal_mulai_semester',
        'tanggal_akhir_semester',
        'program_layanan',
        'total_kewajiban',
        'total_terbayar',
        'sisa_kewajiban',
        'status_paket',
        'catatan',
        'created_by',
        'riwayat_pemicu_id',
    ];

    protected $casts = [
        'tanggal_surat' => 'date',
        'tanggal_mulai_semester' => 'date',
        'tanggal_akhir_semester' => 'date',
        'jumlah_bulan' => 'integer',
        'nominal_per_bulan' => 'float',
        'total_kewajiban' => 'float',
        'total_terbayar' => 'float',
        'sisa_kewajiban' => 'float',
        'riwayat_pemicu_id' => 'integer',
    ];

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
        return $this->attributes['peserta_didik_id'] ?? ($this->attributes['murid_id'] ?? null);
    }

    public function setPesertaDidikIdAttribute(?int $val): void
    {
        $this->attributes['murid_id'] = $val;
        $this->attributes['peserta_didik_id'] = $val;
    }

    public function setMuridIdAttribute(?int $val): void
    {
        $this->attributes['murid_id'] = $val;
        $this->attributes['peserta_didik_id'] = $val;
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
     * Relasi ke Rekening Entitas Tujuan default paket.
     */
    public function entitasTujuan(): BelongsTo
    {
        return $this->belongsTo(TagihanEntitasTujuan::class, 'entitas_tujuan_id');
    }

    /**
     * Relasi ke seluruh pos rincian tagihan dalam paket ini.
     */
    public function posTagihan(): HasMany
    {
        return $this->hasMany(TagihanPembayaran::class, 'paket_tahunan_id')->orderBy('nomor_urut');
    }

    /**
     * Relasi ke seluruh riwayat pembayaran yang mengarah pada paket ini.
     */
    public function riwayatPembayaran(): HasMany
    {
        return $this->hasMany(TagihanRiwayatPembayaran::class, 'paket_tahunan_id')->orderByDesc('id');
    }

    /**
     * Cek apakah paket ini bertipe berkala per semester (baik Tagihan Semester 3 Bulan 50/25/25 maupun Tagihan SPP 6 Bulan).
     */
    public function isPaketSemester(): bool
    {
        return in_array($this->tipe_paket ?? 'tahunan', ['semester', 'spp'], true);
    }

    /**
     * Cek apakah paket ini adalah Tagihan Semester (skema angsuran maksimal 3 bulan: 50% - 25% - 25%).
     */
    public function isTagihanSemester(): bool
    {
        if (($this->tipe_paket ?? '') !== 'semester') {
            return false;
        }

        if ($this->skema_angsuran === '50_25_25') {
            return true;
        }

        return $this->jumlah_bulan !== null && (int) $this->jumlah_bulan <= 3;
    }

    /**
     * Cek apakah paket ini adalah Tagihan SPP Bulanan (jangka waktu 6 bulan).
     */
    public function isTagihanSpp(): bool
    {
        if (($this->tipe_paket ?? '') === 'spp') {
            return true;
        }

        return ($this->tipe_paket ?? '') === 'semester' && ! $this->isTagihanSemester();
    }

    /**
     * Label singkat jenis paket untuk badge antarmuka.
     */
    public function getLabelJenisPaketAttribute(): string
    {
        if ($this->isTagihanSemester()) {
            return 'Tagihan Semester (3 Bulan: 50/25/25)';
        }

        if ($this->isTagihanSpp()) {
            return 'Tagihan SPP (6 Bulan)';
        }

        return 'Paket Tahunan';
    }

    /**
     * Label ramah antarmuka untuk periode semester.
     */
    public function getLabelSemesterAttribute(): string
    {
        if (! $this->isPaketSemester()) {
            return 'Paket Tahunan (14 Baris)';
        }

        $sem = strtolower((string) ($this->semester ?? ''));
        $labelSem = match ($sem) {
            'ganjil', '1' => 'Semester Ganjil',
            'genap', '2' => 'Semester Genap',
            default => 'Semester',
        };

        $prefix = $this->isTagihanSpp() ? 'SPP ' : 'Tagihan ';
        $ta = $this->tahunAjaran?->nama ?? ($this->tanggal_mulai_semester ? $this->tanggal_mulai_semester->format('Y') : '');

        return trim("{$prefix}{$labelSem} {$ta}");
    }

    /**
     * Scope khusus paket berkala semester (Tagihan Semester 3 Bulan & Tagihan SPP 6 Bulan).
     */
    public function scopeSemester($query)
    {
        return $query->whereIn('tipe_paket', ['semester', 'spp']);
    }

    /**
     * Scope khusus Tagihan Semester 3 Bulan (50/25/25).
     */
    public function scopeKhususTagihanSemester($query)
    {
        return $query->where('tipe_paket', 'semester');
    }

    /**
     * Scope khusus Tagihan SPP 6 Bulan.
     */
    public function scopeKhususSpp($query)
    {
        return $query->where('tipe_paket', 'spp');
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
            'total_terbayar' => $totalTerbayar,
            'sisa_kewajiban' => $sisaKewajiban,
            'status_paket' => $status,
        ]);
    }

    /**
     * Helper pembuat nomor surat resmi format PKBM:
     * - semester: SEM-YYYY-GAN-XXXX / SEM-YYYY-GEN-XXXX
     * - spp: SPP-YYYY-GAN-XXXX / SPP-YYYY-GEN-XXXX
     * - tahunan: 04.XXX/PKBMPIKAT/VII/YYYY
     */
    public static function generateNomorSurat(int $tahun, string $tipe = 'tahunan', ?string $semester = null): string
    {
        if (in_array($tipe, ['semester', 'spp'], true)) {
            $kodeTipe = $tipe === 'spp' ? 'SPP' : 'SEM';
            $kodeSem = strtolower((string) $semester) === 'genap' ? 'GEN' : 'GAN';
            $prefix = "{$kodeTipe}-{$tahun}-{$kodeSem}-";
            $daftar = static::where('nomor_surat', 'like', $prefix.'%')
                ->lockForUpdate()
                ->pluck('nomor_surat');

            $max = 0;
            foreach ($daftar as $nm) {
                if (preg_match('/-(\d+)$/', (string) $nm, $m)) {
                    $max = max($max, (int) $m[1]);
                }
            }

            $urutan = $max + 1;
            $kandidat = sprintf('%s%04d', $prefix, $urutan);
            while (static::where('nomor_surat', $kandidat)->exists()) {
                $urutan++;
                $kandidat = sprintf('%s%04d', $prefix, $urutan);
            }

            return $kandidat;
        }

        $bulanRomawi = 'VII'; // Sesuai bulan Juli tahun ajaran baru
        $terakhir = static::whereYear('tanggal_surat', $tahun)
            ->where('nomor_surat', 'like', "04.%/PKBMPIKAT/%/{$tahun}")
            ->orderByDesc('id')
            ->value('nomor_surat');

        $urutan = 1;
        if ($terakhir && preg_match('/04\.(\d+)\/PKBMPIKAT/i', $terakhir, $m)) {
            $urutan = ((int) $m[1]) + 1;
        }

        return sprintf('04.%03d/PKBMPIKAT/%s/%d', $urutan, $bulanRomawi, $tahun);
    }
}
