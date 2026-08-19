<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Model ProgramPendidikan — program Paket A/B/C/Vokasi.
 *
 * @property int    $id
 * @property string $kode_program
 * @property string $judul
 * @property string $slug
 * @property string $deskripsi_singkat
 * @property string $deskripsi_lengkap
 * @property array|null $syarat_json
 * @property string|null $ikon_path
 * @property string|null $gambar_sampul
 * @property bool   $is_aktif
 * @property int    $urutan
 */
class ProgramPendidikan extends Model
{
    use HasFactory;

    protected $table    = 'program_pendidikan';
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
        'jenis_program',
    ];

    protected function casts(): array
    {
        return [
            'syarat_json'          => 'array',
            'capaian_pembelajaran' => 'array',
            'is_aktif'             => 'boolean',
            'urutan'               => 'integer',
        ];
    }

    public function getNamaAttribute(): string
    {
        return $this->judul ?? '';
    }

    protected static function booted(): void
    {
        static::creating(function (ProgramPendidikan $program) {
            if (empty($program->slug)) {
                $program->slug = Str::slug($program->judul);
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
            return asset('storage/' . $this->gambar_sampul);
        }
        return asset('images/placeholder-program.webp');
    }
}
