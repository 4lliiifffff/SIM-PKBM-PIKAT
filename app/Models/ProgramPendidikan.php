<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\DapatDicariMeili;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class ProgramPendidikan extends Model
{
    use DapatDicariMeili, HasFactory;

    protected $table = 'program_pendidikan';

    public array $kolomPencarianFallback = [
        'judul',
        'deskripsi_singkat',
        'deskripsi_lengkap',
        'kode_program',
        'jenis_program',
    ];

    public function keArrayPencarian(): array
    {
        return [
            'id' => $this->id,
            'kode_program' => $this->kode_program,
            'judul' => $this->judul,
            'slug' => $this->slug,
            'deskripsi_singkat' => $this->deskripsi_singkat,
            'deskripsi_lengkap' => strip_tags((string) $this->deskripsi_lengkap),
            'jenis_program' => $this->jenis_program,
            'is_aktif' => $this->is_aktif,
            'urutan' => $this->urutan,
        ];
    }

    protected $fillable = [
        'kode_program',
        'judul',
        'slug',
        'deskripsi_singkat',
        'deskripsi_lengkap',
        'syarat_json',
        'ikon_path',
        'gambar_sampul',
        'is_aktif',
        'urutan',
        'skl',
        'capaian_pembelajaran',
        'dokumen_skl_url',
        'jenis_program',
    ];

    protected function casts(): array
    {
        return [
            'syarat_json' => 'array',
            'capaian_pembelajaran' => 'array',
            'is_aktif' => 'boolean',
            'urutan' => 'integer',
        ];
    }

    public function getNamaAttribute(): string
    {
        return $this->judul ?? '';
    }

    public function getNamaSingkatAttribute(): string
    {
        if (str_contains($this->judul, '(')) {
            return trim(explode('(', $this->judul)[0]);
        }

        return $this->judul;
    }

    protected static function booted(): void
    {
        static::creating(function (ProgramPendidikan $program) {
            if (empty($program->slug)) {
                $program->slug = Str::slug($program->judul);
            }
        });

        static::saved(function () {
            try {
                \Illuminate\Support\Facades\Cache::forget('beranda_program_pendidikan');
                \Illuminate\Support\Facades\Cache::forget('footer_program_list');
            } catch (\Throwable) {
            }
        });

        static::deleted(function () {
            try {
                \Illuminate\Support\Facades\Cache::forget('beranda_program_pendidikan');
                \Illuminate\Support\Facades\Cache::forget('footer_program_list');
            } catch (\Throwable) {
            }
        });
    }

    // =========================================================
    // SCOPES
    // =========================================================

    public function scopeAktif($query)
    {
        return $query->where('is_aktif', true)->orderBy('urutan');
    }

    // =========================================================
    // ACCESSORS
    // =========================================================

    public function getGambarSampulUrlAttribute(): string
    {
        if ($this->gambar_sampul && \Storage::disk('public')->exists($this->gambar_sampul)) {
            return asset('storage/'.$this->gambar_sampul);
        }

        return asset('images/placeholder-program.webp');
    }

    // =========================================================
    // RELASI INTEGRASI SISTEM (AKREDITASI & AKADEMIK)
    // =========================================================

    public function kurikulumProgram(): HasMany
    {
        return $this->hasMany(KurikulumProgram::class, 'program_pendidikan_id');
    }

    public function kurikulumAktif(): HasOne
    {
        return $this->hasOne(KurikulumProgram::class, 'program_pendidikan_id')
            ->where('is_aktif', true)
            ->latestOfMany();
    }

    public function rombel(): HasMany
    {
        return $this->hasMany(Rombel::class, 'program', 'judul');
    }

    public function getHasSklAttribute(): bool
    {
        return !empty($this->skl) && !empty($this->capaian_pembelajaran);
    }
}
