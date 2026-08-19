<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class DesaBinaan extends Model
{
    protected $table = 'desa_binaan';

    protected $fillable = [
        'nama_desa', 'kecamatan', 'kabupaten', 'provinsi',
        'program_fokus', 'keterkaitan_visi_misi', 'is_aktif',
    ];

    protected $casts = [
        'program_fokus' => 'array',
        'is_aktif'      => 'boolean',
    ];
}
