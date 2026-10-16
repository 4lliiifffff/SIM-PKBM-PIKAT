<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\DapatDicariMeili;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventarisPeralatan extends Model
{
    use HasFactory, DapatDicariMeili;

    protected $table = 'inventaris_peralatan';

    public array $kolomPencarianFallback = [
        'nama_alat',
        'kode_alat',
        'jenis',
        'kondisi',
        'sumber_pengadaan',
        'keterangan',
    ];

    public function keArrayPencarian(): array
    {
        return [
            'id'               => $this->id,
            'nama_alat'        => $this->nama_alat,
            'kode_alat'        => $this->kode_alat,
            'jenis'            => $this->jenis,
            'jumlah'           => $this->jumlah,
            'kondisi'          => $this->kondisi,
            'tahun_pengadaan'  => $this->tahun_pengadaan,
            'sumber_pengadaan' => $this->sumber_pengadaan,
            'keterangan'       => $this->keterangan,
        ];
    }

    protected $fillable = [
        'nama_alat', 'kode_alat', 'jenis', 'jumlah', 'kondisi',
        'tahun_pengadaan', 'sumber_pengadaan', 'keterangan',
    ];
}
