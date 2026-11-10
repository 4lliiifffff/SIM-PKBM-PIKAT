<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\DapatDicariMeili;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Postingan extends Model
{
    use DapatDicariMeili, HasFactory;

    protected $table = 'postingan';

    public array $kolomPencarianFallback = [
        'judul',
        'ringkasan',
        'konten',
        'kategori',
    ];

    public function keArrayPencarian(): array
    {
        return [
            'id' => $this->id,
            'judul' => $this->judul,
            'slug' => $this->slug,
            'kategori' => $this->kategori,
            'ringkasan' => $this->ringkasan,
            'konten' => strip_tags((string) $this->konten),
            'status' => $this->status,
            'dipublikasikan_pada' => $this->dipublikasikan_pada ? (string) $this->dipublikasikan_pada : null,
        ];
    }

    protected $fillable = [
        'penulis_id',
        'judul',
        'slug',
        'kategori',
        'ringkasan',
        'konten',
        'gambar_utama',
        'status',
        'dipublikasikan_pada',
        'jumlah_tayang',
    ];

    protected function casts(): array
    {
        return [
            'dipublikasikan_pada' => 'datetime',
            'jumlah_tayang' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Postingan $postingan) {
            if (empty($postingan->slug)) {
                $postingan->slug = Str::slug($postingan->judul);
            }
        });

        static::saved(function () {
            try {
                \Illuminate\Support\Facades\Cache::forget('beranda_berita_terbaru');
            } catch (\Throwable) {
            }
        });

        static::deleted(function () {
            try {
                \Illuminate\Support\Facades\Cache::forget('beranda_berita_terbaru');
            } catch (\Throwable) {
            }
        });
    }

    // =========================================================
    // SCOPES
    // =========================================================

    public function scopeTerbit($query)
    {
        return $query->where('status', 'terbit')
            ->whereNotNull('dipublikasikan_pada')
            ->where('dipublikasikan_pada', '<=', now());
    }

    public function scopeKategori($query, string $kategori)
    {
        return $query->where('kategori', $kategori);
    }

    // =========================================================
    // RELASI
    // =========================================================

    public function penulis(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'penulis_id');
    }

    // =========================================================
    // ACCESSORS
    // =========================================================

    /**
     * URL gambar utama atau placeholder.
     */
    public function getGambarUrlAttribute(): string
    {
        if ($this->gambar_utama && \Storage::disk('public')->exists($this->gambar_utama)) {
            return asset('storage/'.$this->gambar_utama);
        }

        return asset('images/placeholder-berita.webp');
    }

    /**
     * Label kategori dalam Bahasa Indonesia.
     */
    public function getLabelKategoriAttribute(): string
    {
        return match ($this->kategori) {
            'berita' => 'Berita',
            'pengumuman' => 'Pengumuman',
            'artikel' => 'Artikel',
            default => ucfirst($this->kategori),
        };
    }

    /**
     * Ringkasan otomatis dari konten jika ringkasan kosong.
     */
    public function getRingkasanOtomatisAttribute(): string
    {
        if ($this->ringkasan) {
            return $this->ringkasan;
        }

        return Str::limit(strip_tags($this->konten), 150);
    }
}
