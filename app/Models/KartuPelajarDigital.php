<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class KartuPelajarDigital extends Model
{
    protected static function booted(): void
    {
        static::saving(function ($model) {
            $val = $model->attributes['murid_id'] ?? ($model->attributes['peserta_didik_id'] ?? null);
            if ($val !== null) {
                $model->attributes['murid_id'] = $val;
                $model->attributes['peserta_didik_id'] = $val;
            }
        });
    }

    use HasFactory;

    protected $table = 'kartu_pelajar_digital';

    protected $fillable = [
        'murid_id',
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

    public function murid(): BelongsTo
    {
        return $this->belongsTo(Murid::class, 'murid_id');
    }

    public function pesertaDidik(): BelongsTo
    {
        return $this->murid();
    }

    public function getPesertaDidikIdAttribute(): ?int
    {
        return $this->attributes['peserta_didik_id'] ?? ($this->attributes['murid_id'] ?? null);
    }

    public function setPesertaDidikIdAttribute(?int $val): void
    {
        $this->attributes['murid_id'] = $val;
        $this->attributes['peserta_didik_id'] = $val;
    }

    public function setMuridIdAttribute(?int $val): void
    {
        $this->attributes['murid_id'] = $val;
        $this->attributes['peserta_didik_id'] = $val;
    }

    public static function buatTokenUnik(): string
    {
        return Str::random(32);
    }

    public static function buatTokenQrUnik(): string
    {
        return self::buatTokenUnik();
    }
}
