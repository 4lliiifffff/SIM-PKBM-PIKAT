<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class KartuPelajarDigital extends Model
{
    use HasFactory;

    protected $table = 'kartu_pelajar_digital';

    protected $fillable = [
        'peserta_didik_id',
        'nomor_kartu',
        'token_qr',
        'tanggal_terbit',
        'tanggal_kadaluarsa',
        'status',
    ];

    protected $casts = [
        'tanggal_terbit' => 'date',
        'tanggal_kadaluarsa' => 'date',
    ];

    public function pesertaDidik(): BelongsTo
    {
        return $this->belongsTo(PesertaDidik::class, 'peserta_didik_id');
    }

    public static function buatTokenQrUnik(): string
    {
        return Str::random(32);
    }
}
