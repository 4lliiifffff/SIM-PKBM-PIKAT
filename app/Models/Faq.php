<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model Faq - Pertanyaan yang Sering Diajukan untuk halaman publik.
 *
 * @property int $id
 * @property string $pertanyaan
 * @property string $jawaban
 * @property string $kategori
 * @property int $urutan
 * @property bool $is_aktif
 */
class Faq extends Model
{
    use HasFactory;

    protected $table = 'faq';

    protected $fillable = ['pertanyaan', 'jawaban', 'kategori', 'urutan', 'is_aktif'];

    protected function casts(): array
    {
        return [
            'is_aktif' => 'boolean',
            'urutan' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saved(function () {
            try {
                \Illuminate\Support\Facades\Cache::forget('beranda_faqs');
            } catch (\Throwable) {
            }
        });
        static::deleted(function () {
            try {
                \Illuminate\Support\Facades\Cache::forget('beranda_faqs');
            } catch (\Throwable) {
            }
        });
    }

    public function scopeAktif($query)
    {
        return $query->where('is_aktif', true)->orderBy('urutan');
    }

    public function scopeKategori($query, string $kategori)
    {
        return $query->where('kategori', $kategori);
    }
}
