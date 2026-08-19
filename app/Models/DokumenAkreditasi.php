<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DokumenAkreditasi extends Model
{
    protected $table = 'dokumen_akreditasi';

    protected $fillable = [
        'standar', 'butir_ke', 'judul', 'deskripsi', 'file_url',
        'tipe_file', 'ukuran_file', 'catatan_admin', 'status', 'diunggah_oleh',
    ];

    protected $casts = [
        'standar'      => 'integer',
        'butir_ke'     => 'integer',
        'ukuran_file'  => 'integer',
    ];

    public function pengunggah(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'diunggah_oleh');
    }

    /**
     * Ambil semua dokumen, dikelompokkan per butir.
     */
    public static function perButir(): array
    {
        return static::all()->keyBy('butir_ke')->toArray();
    }
}
