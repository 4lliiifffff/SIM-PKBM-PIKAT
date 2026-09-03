<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BospRkas extends Model
{
    use HasFactory;

    protected $table = 'bosp_rkas';

    protected $fillable = [
        'tahun_anggaran',
        'tahap',
        'kode_kegiatan',
        'nama_kegiatan',
        'komponen_bosp',
        'uraian_belanja',
        'volume',
        'satuan',
        'tarif_harga',
        'total_anggaran',
    ];

    protected $casts = [
        'tahun_anggaran' => 'integer',
        'volume'         => 'integer',
        'tarif_harga'    => 'integer',
        'total_anggaran' => 'integer',
    ];

    public function transaksi(): HasMany
    {
        return $this->hasMany(BospTransaksi::class, 'rkas_id');
    }
}
