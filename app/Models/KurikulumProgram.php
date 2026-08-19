<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KurikulumProgram extends Model
{
    protected $table = 'kurikulum_program';

    protected $fillable = [
        'program_pendidikan_id', 'nama_kurikulum', 'acuan_regulasi',
        'jam_tatap_muka', 'jam_tutorial', 'jam_mandiri',
        'persen_teori', 'persen_praktik',
        'tanggal_penetapan', 'tanggal_revisi', 'dokumen_url', 'is_aktif',
    ];

    protected $casts = [
        'tanggal_penetapan' => 'date',
        'tanggal_revisi'    => 'date',
        'is_aktif'          => 'boolean',
    ];

    public function programPendidikan(): BelongsTo
    {
        return $this->belongsTo(ProgramPendidikan::class, 'program_pendidikan_id');
    }

    public function silabus(): HasMany
    {
        return $this->hasMany(Silabus::class, 'kurikulum_program_id');
    }

    public function totalJamBelajar(): int
    {
        return $this->jam_tatap_muka + $this->jam_tutorial + $this->jam_mandiri;
    }
}
