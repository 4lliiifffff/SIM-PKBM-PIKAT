<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model GaleriMedia - Mengelola Slider Hero & Galeri Foto Publik.
 *
 * @property int $id
 * @property string $judul
 * @property string $tipe ('hero_slide', 'foto_galeri')
 * @property string $gambar_url
 * @property string|null $deskripsi
 * @property string|null $link_url
 * @property string|null $kategori
 * @property int $urutan
 * @property bool $is_aktif
 */
class GaleriMedia extends Model
{
    use HasFactory;

    protected $table = 'galeri_media';

    protected $fillable = [
        'judul',
        'tipe',
        'gambar_url',
        'deskripsi',
        'link_url',
        'kategori',
        'urutan',
        'is_aktif',
    ];

    protected $casts = [
        'urutan' => 'integer',
        'is_aktif' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saved(function () {
            try {
                \Illuminate\Support\Facades\Cache::forget('beranda_hero_slides');
                \Illuminate\Support\Facades\Cache::forget('beranda_foto_galeri');
            } catch (\Throwable) {
            }
        });
        static::deleted(function () {
            try {
                \Illuminate\Support\Facades\Cache::forget('beranda_hero_slides');
                \Illuminate\Support\Facades\Cache::forget('beranda_foto_galeri');
            } catch (\Throwable) {
            }
        });
    }

    /**
     * Scope item aktif.
     */
    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('is_aktif', true);
    }

    /**
     * Scope khusus hero slide beranda.
     */
    public function scopeHeroSlide(Builder $query): Builder
    {
        return $query->where('tipe', 'hero_slide')->orderBy('urutan');
    }

    /**
     * Scope khusus foto galeri kegiatan.
     */
    public function scopeFotoGaleri(Builder $query): Builder
    {
        return $query->where('tipe', 'foto_galeri')->orderBy('urutan');
    }
}
