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

    /**
     * Sinkronisasi otomatis satu pintu dari Rekening Entitas Tagihan ke Kantong Sumber Dana BKU + COA 11xx.
     * - Jika `masuk_kas_sekolah = false` (misal Yayasan): lepas tautan BKU tanpa membuat kantong baru.
     * - Jika `masuk_kas_sekolah = true`: gunakan pilihan eksplisit Admin, atau cocokkan rekening/bank eksisting
     *   (anti-duplikasi), atau otomatis buatkan kantong Bank baru beserta akun COA 11xx agar langsung tersedia di BKU & Laporan.
     */
    public static function sinkronkanDariEntitasTagihan(TagihanEntitasTujuan $entitas, ?int $kantongDipilihId = null): ?self
    {
        if (! $entitas->masuk_kas_sekolah) {
            if ($entitas->kantong_kas_id !== null) {
                $entitas->forceFill(['kantong_kas_id' => null])->saveQuietly();
            }

            return null;
        }

        $normalisasiNorek = static fn (?string $nilai): string => strtolower((string) preg_replace('/[^0-9a-zA-Z]/', '', trim((string) $nilai)));
        $norekEntitas = $normalisasiNorek($entitas->nomor_rekening);
        $bankEntitas = trim((string) $entitas->nama_bank);
        $namaEntitas = trim((string) $entitas->nama_entitas);
        $atasNamaEntitas = trim((string) $entitas->atas_nama);

        $kantong = null;
        $dipilihEksplisit = false;

        if ($kantongDipilihId) {
            $kantong = static::find($kantongDipilihId);
            $dipilihEksplisit = $kantong !== null;
        }

        // Jika tidak dipilih eksplisit saat update, cek apakah entitas sudah punya kantong bank tertaut
        if (! $kantong && $entitas->kantong_kas_id) {
            $kantong = static::find($entitas->kantong_kas_id);
        }

        // Pencocokan anti-duplikasi terhadap kantong Bank eksisting (nomor rekening sama, atau nama bank sama tanpa bentrok norek)
        if (! $kantong) {
            $kandidatBank = static::where('kelompok', self::KELOMPOK_BANK)->orderBy('urutan')->orderBy('id')->get();

            if ($norekEntitas !== '') {
                $kantong = $kandidatBank->first(
                    fn (self $k): bool => $normalisasiNorek($k->nomor_rekening) === $norekEntitas
                );
            }

            if (! $kantong && $bankEntitas !== '') {
                $bankLower = mb_strtolower($bankEntitas);
                $kantong = $kandidatBank->first(function (self $k) use ($bankLower, $norekEntitas, $normalisasiNorek): bool {
                    $kBank = mb_strtolower(trim((string) $k->nama_bank));
                    $kNorek = $normalisasiNorek($k->nomor_rekening);

                    return $kBank !== '' && $kBank === $bankLower && ($kNorek === '' || $norekEntitas === '' || $kNorek === $norekEntitas);
                });
            }
        }

        if ($kantong) {
            // Perbarui metadata kantong bank jika terhubung eksklusif ke entitas ini (atau kolom kantong masih kosong)
            if ($kantong->kelompok === self::KELOMPOK_BANK && ! $dipilihEksplisit) {
                $jumlahEntitasLain = TagihanEntitasTujuan::where('kantong_kas_id', $kantong->id)
                    ->where('id', '!=', $entitas->id)
                    ->count();

                $perubahanKantong = [];
                if ($jumlahEntitasLain === 0) {
                    if ($bankEntitas !== '' && $kantong->nama_bank !== $bankEntitas) {
                        $perubahanKantong['nama_bank'] = $bankEntitas;
                    }
                    if ($entitas->nomor_rekening && $kantong->nomor_rekening !== $entitas->nomor_rekening) {
                        $perubahanKantong['nomor_rekening'] = $entitas->nomor_rekening;
                    }
                    if ($atasNamaEntitas !== '' && $kantong->atas_nama !== $atasNamaEntitas) {
                        $perubahanKantong['atas_nama'] = $atasNamaEntitas;
                    }
                } else {
                    if (empty($kantong->nomor_rekening) && ! empty($entitas->nomor_rekening)) {
                        $perubahanKantong['nomor_rekening'] = $entitas->nomor_rekening;
                    }
                    if (empty($kantong->atas_nama) && $atasNamaEntitas !== '') {
                        $perubahanKantong['atas_nama'] = $atasNamaEntitas;
                    }
                }

                if (! empty($perubahanKantong)) {
                    $kantong->update($perubahanKantong);
                }
            }

            $akun = $kantong->pastikanAkunCoa();
            if ($akun && ! $akun->is_system_core && $kantong->kelompok === self::KELOMPOK_BANK) {
                $namaAkunBaru = $kantong->nama_lengkap;
                if ($akun->nama_akun !== $namaAkunBaru) {
                    $akun->update(['nama_akun' => $namaAkunBaru]);
                }
            }

            if ((int) $entitas->kantong_kas_id !== (int) $kantong->id) {
                $entitas->forceFill(['kantong_kas_id' => $kantong->id])->saveQuietly();
            }

            return $kantong;
        }

        // Belum ada kantong bank yang cocok -> buat otomatis di BKU beserta akun COA 11xx
        $labelKantong = ($bankEntitas !== '' && stripos($namaEntitas, $bankEntitas) === false)
            ? Str::limit("{$bankEntitas} - {$namaEntitas}", 120, '')
            : Str::limit($namaEntitas !== '' ? $namaEntitas : $bankEntitas, 120, '');

        $kantongBaru = static::create([
            'kode' => static::buatKodeUnik($bankEntitas !== '' ? "{$bankEntitas} {$namaEntitas}" : $namaEntitas),
            'nama' => $labelKantong,
            'kelompok' => self::KELOMPOK_BANK,
            'nama_bank' => $bankEntitas !== '' ? $bankEntitas : null,
            'nomor_rekening' => $entitas->nomor_rekening ?: null,
            'atas_nama' => $atasNamaEntitas !== '' ? $atasNamaEntitas : null,
            'saldo_awal' => 0,
            'deskripsi' => "Dibuat otomatis dari rekening tagihan {$namaEntitas}.",
            'is_default' => false,
            'is_aktif' => (bool) $entitas->is_aktif,
            'urutan' => ((int) static::max('urutan')) + 1,
        ]);

        $kantongBaru->pastikanAkunCoa();
        $entitas->forceFill(['kantong_kas_id' => $kantongBaru->id])->saveQuietly();

        return $kantongBaru;
    }
}
