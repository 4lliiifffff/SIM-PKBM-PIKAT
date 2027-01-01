<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/**
 * Master Kantong Sumber Dana Keuangan (Kas Kecil, Kas Besar, Bank BNI, Bank BJB, dll.).
 * Terhubung 1:1 ke Bagan Akun (COA) aset likuid 11xx untuk menjamin sinkronisasi otomatis
 * antara Buku Kas Harian, Tagihan Murid, Penggajian Tutor, Jurnal Umum, dan Ekspor Laporan Keuangan.
 */
class KeuanganKantongKas extends Model
{
    use HasFactory;

    public const KELOMPOK_KAS_KECIL = 'kas_kecil';

    public const KELOMPOK_KAS_BESAR = 'kas_besar';

    public const KELOMPOK_BANK = 'bank';

    protected $table = 'keuangan_kantong_kas';

    protected $fillable = [
        'kode',
        'nama',
        'kelompok',
        'nama_bank',
        'nomor_rekening',
        'atas_nama',
        'akun_keuangan_id',
        'saldo_awal',
        'deskripsi',
        'is_default',
        'is_aktif',
        'urutan',
    ];

    protected $casts = [
        'saldo_awal' => 'float',
        'is_default' => 'boolean',
        'is_aktif' => 'boolean',
        'urutan' => 'integer',
    ];

    public function akunKeuangan(): BelongsTo
    {
        return $this->belongsTo(AkunKeuangan::class, 'akun_keuangan_id');
    }

    public function transaksiKas(): HasMany
    {
        return $this->hasMany(KeuanganTransaksiKas::class, 'kantong_kas_id');
    }

    public function entitasTagihan(): HasMany
    {
        return $this->hasMany(TagihanEntitasTujuan::class, 'kantong_kas_id');
    }

    public function scopeAktif($query)
    {
        return $query->where('is_aktif', true)->orderBy('urutan')->orderBy('id');
    }

    public function getLabelKelompokAttribute(): string
    {
        return match ($this->kelompok) {
            self::KELOMPOK_KAS_KECIL => 'Kas Kecil (Cash)',
            self::KELOMPOK_KAS_BESAR => 'Kas Besar (Cash)',
            self::KELOMPOK_BANK => 'Rekening Bank',
            default => ucfirst(str_replace('_', ' ', (string) $this->kelompok)),
        };
    }

    public function getNamaLengkapAttribute(): string
    {
        if ($this->kelompok === self::KELOMPOK_BANK && ! empty($this->nomor_rekening)) {
            return "{$this->nama} ({$this->nomor_rekening})";
        }

        return (string) $this->nama;
    }

    /**
     * Ambil kantong kas default aktif (prioritas is_default, lalu urutan pertama).
     */
    public static function ambilDefault(): ?self
    {
        return static::where('is_aktif', true)
            ->orderByDesc('is_default')
            ->orderBy('urutan')
            ->orderBy('id')
            ->first();
    }

    /**
     * Buat kode unik ramah sistem dari nama kantong kas.
     */
    public static function buatKodeUnik(string $nama, ?int $kecualikanId = null): string
    {
        $dasar = Str::slug($nama, '_');
        if ($dasar === '') {
            $dasar = 'kantong_kas';
        }
        $dasar = Str::limit($dasar, 40, '');
        $kandidat = $dasar;
        $i = 2;

        while (static::where('kode', $kandidat)
            ->when($kecualikanId !== null, fn ($q) => $q->where('id', '!=', $kecualikanId))
            ->exists()) {
            $kandidat = "{$dasar}_{$i}";
            $i++;
        }

        return $kandidat;
    }

    /**
     * Pastikan kantong memiliki akun COA aset likuid 11xx terhubung agar Jurnal Umum selalu presisi.
     */
    public function pastikanAkunCoa(): ?AkunKeuangan
    {
        if ($this->akun_keuangan_id) {
            $ada = AkunKeuangan::find($this->akun_keuangan_id);
            if ($ada) {
                return $ada;
            }
        }

        // Cari kode akun 11xx yang belum terpakai
        $kodeKandidat = match ($this->kode) {
            'kas_kecil' => '1101',
            'kas_besar' => '1100',
            'bank_bni' => '1102',
            'bank_bjb' => '1103',
            default => null,
        };

        if ($kodeKandidat) {
            $akun = AkunKeuangan::where('kode_akun', $kodeKandidat)->first();
            if ($akun) {
                $this->update(['akun_keuangan_id' => $akun->id]);

                return $akun;
            }
        }

        $nomor = 1110;
        while (AkunKeuangan::where('kode_akun', (string) $nomor)->exists()) {
            $nomor++;
        }

        $akunBaru = AkunKeuangan::create([
            'kode_akun' => (string) $nomor,
            'nama_akun' => $this->nama_lengkap,
            'kategori' => 'aset',
            'saldo_normal' => 'debit',
            'saldo_awal' => (float) $this->saldo_awal,
            'is_system_core' => false,
            'deskripsi' => $this->deskripsi ?: "Akun likuid otomatis untuk sumber dana {$this->nama}",
            'is_aktif' => $this->is_aktif,
            'urutan' => 9,
        ]);

        $this->update(['akun_keuangan_id' => $akunBaru->id]);

        return $akunBaru;
    }
}
