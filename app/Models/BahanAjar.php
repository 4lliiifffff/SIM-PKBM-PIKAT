<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BahanAjar extends Model
{
    protected $table = 'bahan_ajar';

    protected $fillable = [
        'mata_pelajaran_id', 'judul', 'jenis', 'pengarang', 'penerbit',
        'tahun_terbit', 'jumlah_eksemplar', 'isbn', 'dokumen_url',
    ];

    public function mataPelajaran(): BelongsTo
    {
        return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
    }
}
