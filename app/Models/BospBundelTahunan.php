<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model BospBundelTahunan - Hasil Kompilasi 1 File PDF Bundel Lengkap LPJ BOSP.
 *
 * @property int $id
 * @property int $tahun_anggaran
 * @property string $tahap
 * @property string $nama_bundel
 * @property string|null $file_bundel_pdf_path
 * @property int $total_halaman
 * @property int $total_lampiran_digabung
 * @property int $ukuran_file_byte
 * @property string $status_kelengkapan
 * @property array|null $metadata_cover
 * @property string|null $tanggal_kompilasi
 * @property int|null $dikompilasi_oleh
 */
class BospBundelTahunan extends Model
{
    use HasFactory;

    protected $table = 'bosp_bundel_tahunan';

    protected $fillable = [
        'tahun_anggaran',
        'tahap',
        'nama_bundel',
        'file_bundel_pdf_path',
        'total_halaman',
        'total_lampiran_digabung',
        'ukuran_file_byte',
        'status_kelengkapan',
        'metadata_cover',
        'tanggal_kompilasi',
        'dikompilasi_oleh',
        'status_pengesahan_kepsek',
        'disahkan_kepsek_oleh',
        'disahkan_kepsek_pada',
        'catatan_kepsek',
    ];

    protected function casts(): array
    {
        return [
            'tahun_anggaran' => 'integer',
            'total_halaman' => 'integer',
            'total_lampiran_digabung' => 'integer',
            'ukuran_file_byte' => 'integer',
            'metadata_cover' => 'array',
            'tanggal_kompilasi' => 'datetime',
            'disahkan_kepsek_pada' => 'datetime',
        ];
    }

    public function kompilator(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'dikompilasi_oleh');
    }

    public function pengesahKepsek(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'disahkan_kepsek_oleh');
    }

    public function getUkuranFormattedAttribute(): string
    {
        $bytes = $this->ukuran_file_byte;
        if ($bytes >= 1048576) {
            return round($bytes / 1048576, 2).' MB';
        }

        return round($bytes / 1024, 1).' KB';
    }

    public function getUrlDownloadAttribute(): string
    {
        return asset('storage/'.$this->file_bundel_pdf_path);
    }

    /**
     * Normalisasi status pengesahan Kepala Sekolah untuk Bundel LPJ BOSP.
     */
    public function getStatusPengesahanNormalAttribute(): string
    {
        return match ($this->status_pengesahan_kepsek) {
            'disahkan' => 'disahkan',
            'revisi' => 'revisi',
            default => 'menunggu',
        };
    }

    /**
     * Label status pengesahan Kepala Sekolah seragam untuk Admin & Kepala Sekolah.
     */
    public function getLabelPengesahanKepsekAttribute(): string
    {
        return match ($this->status_pengesahan_normal) {
            'disahkan' => 'Disahkan Kepala Sekolah',
            'revisi' => 'Perlu Revisi Kepsek',
            default => 'Menunggu Pengesahan Kepsek',
        };
    }

    /**
     * Kelas badge Tailwind seragam untuk status pengesahan Bundel LPJ BOSP.
     */
    public function getBadgeClassPengesahanAttribute(): string
    {
        return match ($this->status_pengesahan_normal) {
            'disahkan' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
            'revisi' => 'bg-rose-50 text-rose-800 border-rose-200',
            default => 'bg-amber-50 text-amber-800 border-amber-200',
        };
    }
}
