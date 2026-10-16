<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\DapatDicariMeili;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DokumenAkreditasi extends Model
{
    use DapatDicariMeili;

    protected $table = 'dokumen_akreditasi';

    public array $kolomPencarianFallback = [
        'judul',
        'deskripsi',
        'catatan_admin',
        'isi_teks_dokumen',
    ];

    public function keArrayPencarian(): array
    {
        return [
            'id'               => $this->id,
            'standar'          => $this->standar,
            'butir_ke'         => $this->butir_ke,
            'judul'            => $this->judul,
            'deskripsi'        => $this->deskripsi,
            'isi_teks_dokumen' => $this->isi_teks_dokumen,
            'catatan_admin'    => $this->catatan_admin,
            'status'           => $this->status,
        ];
    }

    protected $fillable = [
        'standar', 'butir_ke', 'judul', 'deskripsi', 'isi_teks_dokumen', 'file_url',
        'tipe_file', 'ukuran_file', 'catatan_admin', 'status', 'diunggah_oleh',
    ];

    protected $casts = [
        'standar'      => 'integer',
        'butir_ke'     => 'integer',
        'ukuran_file'  => 'integer',
    ];

    public function pengunggah(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'diunggah_oleh');
    }

    /**
     * Ambil semua dokumen, dikelompokkan per butir.
     */
    public static function perButir(): array
    {
        return static::all()->keyBy('butir_ke')->toArray();
    }
}
