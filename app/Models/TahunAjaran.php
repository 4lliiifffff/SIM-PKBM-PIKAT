<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TahunAjaran extends Model
{
    use HasFactory;

    protected $table = 'tahun_ajaran';

    protected $fillable = [
        'kode',
        'nama',
        'semester',
        'is_aktif',
        'tanggal_mulai',
        'tanggal_selesai',
    ];

    protected $casts = [
        'is_aktif' => 'boolean',
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function scopeAktif($query)
    {
        return $query->where('is_aktif', true);
    }

    public function rombel(): HasMany
    {
        return $this->hasMany(Rombel::class, 'tahun_ajaran_id');
    }

    public function rapor(): HasMany
    {
        return $this->hasMany(RaporAkademik::class, 'tahun_ajaran_id');
    }
}
