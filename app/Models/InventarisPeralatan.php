<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventarisPeralatan extends Model
{
    protected $table = 'inventaris_peralatan';

    protected $fillable = [
        'nama_alat', 'kode_alat', 'jenis', 'jumlah', 'kondisi',
        'tahun_pengadaan', 'sumber_pengadaan', 'keterangan',
    ];
}
