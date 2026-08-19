<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilPimpinan extends Model
{
    protected $table = 'profil_pimpinan';

    protected $fillable = [
        'nama', 'jabatan', 'pendidikan_terakhir', 'gelar_akademik',
        'institusi_pendidikan', 'tahun_lulus', 'riwayat_diklat', 'foto_url',
        'urutan', 'is_aktif',
    ];

    protected $casts = [
        'riwayat_diklat' => 'array',
        'tahun_lulus'    => 'integer',
        'is_aktif'       => 'boolean',
    ];
}
