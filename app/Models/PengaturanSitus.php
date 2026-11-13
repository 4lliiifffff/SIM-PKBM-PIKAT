<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model PengaturanSitus - CMS konfigurasi global website.
 *
 * @property int $id
 * @property string $kunci
 * @property string|null $nilai
 * @property string $grup
 * @property string|null $label
 * @property string $tipe
 */
class PengaturanSitus extends Model
{
    use HasFactory;

    protected $table = 'pengaturan_situs';

    protected $fillable = ['kunci', 'nilai', 'grup', 'label', 'tipe'];

    /**
     * Cache in-memory untuk satu request lifecycle.
     */
    protected static array $cache = [];

    /**
     * Ambil nilai pengaturan berdasarkan kunci.
     * Menggunakan cache aplikasi persistent (86400 detik) dan in-memory agar efisien.
     * Kunci yang belum ada di tabel akan disimpan sebagai null di memori dalam satu request
     * agar tidak memicu query database berulang (N+1).
     *
     * @param  string  $kunci  Kunci pengaturan (misal: 'wa_admin_phone')
     * @param  mixed  $bawaan  Nilai fallback jika kunci tidak ditemukan
     */
    public static function ambil(string $kunci, mixed $bawaan = null): mixed
    {
        if (empty(static::$cache)) {
            try {
                $peta = \Illuminate\Support\Facades\Cache::remember(
                    'pengaturan_situs_map',
                    86400,
                    fn () => static::pluck('nilai', 'kunci')->all()
                );
                static::$cache = is_array($peta) ? ($peta + ['__termuat__' => true]) : ['__termuat__' => true];
            } catch (\Throwable) {
                static::$cache = ['__termuat__' => true];
            }
        }

        if (! array_key_exists($kunci, static::$cache)) {
            static::$cache[$kunci] = null;
        }

        return static::$cache[$kunci] ?? $bawaan;
    }

    /**
     * Simpan atau perbarui nilai pengaturan.
     */
    public static function tetapkan(string $kunci, mixed $nilai): static
    {
        $setting = static::updateOrCreate(
            ['kunci' => $kunci],
            ['nilai' => $nilai]
        );

        // Invalidate cache
        unset(static::$cache[$kunci]);
        try {
            \Illuminate\Support\Facades\Cache::forget('pengaturan_situs_map');
        } catch (\Throwable) {
        }

        return $setting;
    }

    /**
     * Hapus cache (dipanggil setelah update batch).
     */
    public static function bersihkanCache(): void
    {
        static::$cache = [];
        try {
            \Illuminate\Support\Facades\Cache::forget('pengaturan_situs_map');
        } catch (\Throwable) {
        }
    }

    /**
     * Ambil semua pengaturan dalam satu grup.
     *
     * @return array<string, mixed>
     */
    public static function ambilGrup(string $grup): array
    {
        return static::where('grup', $grup)
            ->pluck('nilai', 'kunci')
            ->toArray();
    }
}
