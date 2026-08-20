<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PenilaianAkreditasiAsesor extends Model
{
    use HasFactory;

    protected $table = 'penilaian_akreditasi_asesor';

    protected $fillable = [
        'asesor_id',
        'butir_nomor',
        'status_kelayakan',
        'skor',
        'catatan_rekomendasi',
    ];

    protected $casts = [
        'butir_nomor' => 'integer',
        'skor'        => 'integer',
    ];

    public function asesor(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'asesor_id');
    }
}
