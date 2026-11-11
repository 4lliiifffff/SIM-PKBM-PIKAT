<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PermintaanResetKataSandi extends Model
{
    use HasFactory;

    protected $table = 'permintaan_reset_kata_sandi';

    protected $fillable = [
        'pengguna_id',
        'identitas_input',
        'nama_pemohon',
        'peran_pemohon',
        'nomor_wa',
        'keterangan',
        'status',
        'diproses_oleh',
        'diproses_pada',
        'catatan_admin',
        'ip_address',
    ];

    protected function casts(): array
    {
        return [
            'diproses_pada' => 'datetime',
        ];
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'pengguna_id');
    }

    public function pemroses(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'diproses_oleh');
    }
}
