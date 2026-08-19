<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rombel extends Model
{
    use HasFactory;

    protected $table = 'rombel';

    protected $fillable = [
        'tahun_ajaran_id',
        'tutor_id',
        'nama_rombel',
        'program',
        'tingkat',
        'pola_kelas',
    ];

    public function getNamaAttribute(): string
    {
        return $this->nama_rombel ?? '';
    }

    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }

    public function waliTutor(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'tutor_id');
    }

    public function rapor(): HasMany
    {
        return $this->hasMany(RaporAkademik::class, 'rombel_id');
    }

    public function mataPelajaran()
    {
        return $this->belongsToMany(MataPelajaran::class, 'rombel_mata_pelajaran', 'rombel_id', 'mata_pelajaran_id')
                    ->withPivot('tutor_id')
                    ->withTimestamps();
    }
}
