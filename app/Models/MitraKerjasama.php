<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\DapatDicariMeili;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MitraKerjasama extends Model
{
    use HasFactory, DapatDicariMeili;

    protected $table = 'mitra_kerjasama';

    public array $kolomPencarianFallback = [
        'nama_mitra',
        'nomor_mou',
        'jenis_kerjasama',
        'keterangan',
        'isi_teks_dokumen',
    ];

    public function keArrayPencarian(): array
    {
        return [
            'id'               => $this->id,
            'nama_mitra'       => $this->nama_mitra,
            'nomor_mou'        => $this->nomor_mou,
            'jenis_kerjasama'  => $this->jenis_kerjasama,
            'status'           => $this->status,
            'keterangan'       => $this->keterangan,
            'isi_teks_dokumen' => $this->isi_teks_dokumen,
            'tanggal_mou'      => $this->tanggal_mou ? $this->tanggal_mou->format('Y-m-d') : null,
            'tanggal_berakhir' => $this->tanggal_berakhir ? $this->tanggal_berakhir->format('Y-m-d') : null,
            'dokumen_mou_url'  => $this->dokumen_mou_url,
        ];
    }

    protected $fillable = [
        'nama_mitra', 'nomor_mou', 'jenis_kerjasama', 'tanggal_mou', 'tanggal_berakhir',
        'dokumen_mou_url', 'isi_teks_dokumen', 'status', 'keterangan',
    ];

    protected $casts = [
        'tanggal_mou'     => 'date',
        'tanggal_berakhir' => 'date',
    ];
}
