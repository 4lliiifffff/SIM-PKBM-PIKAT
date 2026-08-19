<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Silabus extends Model
{
    protected $table = 'silabus';

    protected $fillable = [
        'mata_pelajaran_id', 'kurikulum_program_id', 'judul_silabus',
        'kompetensi_inti', 'kompetensi_dasar', 'materi_pembelajaran',
        'alokasi_waktu', 'dokumen_url',
    ];

    protected $casts = [
        'materi_pembelajaran' => 'array',
        'alokasi_waktu'       => 'integer',
    ];

    public function mataPelajaran(): BelongsTo
    {
        return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
    }

    public function kurikulumProgram(): BelongsTo
    {
        return $this->belongsTo(KurikulumProgram::class, 'kurikulum_program_id');
    }
}
