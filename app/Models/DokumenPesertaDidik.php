<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DokumenPesertaDidik extends Model
{
    use HasFactory;

    protected $table = 'dokumen_peserta_didik';

    protected $fillable = [
        'peserta_didik_id',
        'jenis_dokumen',
        'nama_berkas',
        'path_berkas',
        'format_berkas',
    ];

    public function pesertaDidik(): BelongsTo
    {
        return $this->belongsTo(PesertaDidik::class, 'peserta_didik_id');
    }
}
