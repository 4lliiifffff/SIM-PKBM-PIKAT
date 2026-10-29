<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/**
 * Model BospKategori - Master Kategori Lampiran LPJ BOSP Dinamis.
 *
 * @property int $id
 * @property string $kode
 * @property string $label
 * @property string|null $deskripsi
 * @property bool $wajib
 * @property int $urutan
 * @property string $icon
 * @property bool $is_bawaan
 * @property bool $is_aktif
 */
class BospKategori extends Model
{
    use HasFactory;

    protected $table = 'bosp_kategori';

    protected $fillable = [
        'kode',
        'label',
        'deskripsi',
        'wajib',
        'urutan',
        'icon',
        'is_bawaan',
        'is_aktif',
    ];

    protected function casts(): array
    {
        return [
            'wajib' => 'boolean',
            'urutan' => 'integer',
            'is_bawaan' => 'boolean',
            'is_aktif' => 'boolean',
        ];
    }

    /**
     * Relasi ke seluruh lampiran yang menggunakan kategori ini.
     */
    public function lampiran(): HasMany
    {
        return $this->hasMany(BospLampiranPdf::class, 'kategori_lampiran', 'kode');
    }

    /**
     * Ambil seluruh daftar kategori aktif dalam bentuk array terasosiasi kode.
     * Dilengkapi fallback otomatis ke konfigurasi bawaan jika tabel belum terisi.
     *
     * @return array<string, array{id: int, label: string, deskripsi: string, wajib: bool, urutan: int, icon: string, is_bawaan: bool}>
     */
    public static function ambilDaftar(): array
    {
        try {
            $kategoriDb = static::where('is_aktif', true)
                ->orderBy('urutan')
                ->orderBy('id')
                ->get();

            if ($kategoriDb->isNotEmpty()) {
                $hasil = [];
                foreach ($kategoriDb as $item) {
                    $hasil[$item->kode] = [
                        'id' => $item->id,
                        'label' => $item->label,
                        'deskripsi' => $item->deskripsi ?? '',
                        'wajib' => (bool) $item->wajib,
                        'urutan' => (int) $item->urutan,
                        'icon' => $item->icon ?: 'folder',
                        'is_bawaan' => (bool) $item->is_bawaan,
                    ];
                }

                return $hasil;
            }
        } catch (\Throwable) {
            // Abaikan kesalahan koneksi atau tabel sementara
        }

        return BospLampiranPdf::KATEGORI_DAFTAR;
    }

    /**
     * Normalisasi kode slug kategori agar aman untuk URL, file system, dan basis data.
     */
    public static function buatSlugKode(string $teks): string
    {
        $slug = Str::slug($teks, '_');

        return trim($slug, '_');
    }
}
