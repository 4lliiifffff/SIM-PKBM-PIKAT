<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MataPelajaran extends Model
{
    use HasFactory;

    protected $table = 'mata_pelajaran';

    protected $fillable = [
        'kode_mapel',
        'nama_mapel',
        'program',
        'kkm',
        'urutan',
    ];

    public function nilaiAkademik(): HasMany
    {
        return $this->hasMany(NilaiAkademik::class, 'mata_pelajaran_id');
    }
}
