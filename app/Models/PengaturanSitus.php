<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model PengaturanSitus - CMS konfigurasi global website.
 *
 * @property int    $id
 * @property string $kunci
 * @property string|null $nilai
 * @property string $grup
 * @property string|null $label
 * @property string $tipe
 */
class PengaturanSitus extends Model
{
    use HasFactory;

    protected $table    = 'pengaturan_situs';
    protected $fillable = ['kunci', 'nilai', 'grup', 'label', 'tipe'];

    /**
     * Cache in-memory untuk satu request lifecycle.
     */
    protected static array $cache = [];

    /**
     * Ambil nilai pengaturan berdasarkan kunci.
     * Menggunakan cache in-memory agar tidak query berulang.
     *
     * @param string $kunci    Kunci pengaturan (misal: 'wa_admin_phone')
     * @param mixed  $bawaan   Nilai fallback jika kunci tidak ditemukan
     */
    public static function ambil(string $kunci, mixed $bawaan = null): mixed
    {
        if (!isset(static::$cache[$kunci])) {
            $setting = static::where('kunci', $kunci)->first();
            static::$cache[$kunci] = $setting?->nilai ?? $bawaan;
        }

        return static::$cache[$kunci] ?? $bawaan;
    }

    /**
     * Simpan atau perbarui nilai pengaturan.
     *
     * @param string $kunci
     * @param mixed  $nilai
     */
    public static function tetapkan(string $kunci, mixed $nilai): static
    {
        $setting = static::updateOrCreate(
            ['kunci' => $kunci],
            ['nilai' => $nilai]
        );

        // Invalidate cache
        unset(static::$cache[$kunci]);

        return $setting;
    }

    /**
     * Hapus cache (dipanggil setelah update batch).
     */
    public static function bersihkanCache(): void
    {
        static::$cache = [];
    }

    /**
     * Ambil semua pengaturan dalam satu grup.
     *
     * @param string $grup
     * @return array<string, mixed>
     */
    public static function ambilGrup(string $grup): array
    {
        return static::where('grup', $grup)
            ->pluck('nilai', 'kunci')
            ->toArray();
    }
}
