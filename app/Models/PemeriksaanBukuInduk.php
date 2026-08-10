<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PemeriksaanBukuInduk extends Model
{
    use HasFactory;

    protected $table = 'pemeriksaan_buku_induk';

    protected $fillable = [
        'peserta_didik_id',
        'pemeriksa_id',
        'jabatan_pemeriksa',
        'tanggal_pemeriksaan',
        'catatan_pemeriksaan',
    ];

    protected $casts = [
        'tanggal_pemeriksaan' => 'date',
    ];

    public function pesertaDidik(): BelongsTo
    {
        return $this->belongsTo(PesertaDidik::class, 'peserta_didik_id');
    }

    public function pemeriksa(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'pemeriksa_id');
    }
}
