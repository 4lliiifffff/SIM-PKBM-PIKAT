<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\DapatDicariMeili;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BahanAjar extends Model
{
    use HasFactory, DapatDicariMeili;

    protected $table = 'bahan_ajar';

    public array $kolomPencarianFallback = [
        'judul',
        'jenis',
        'pengarang',
        'penerbit',
        'isbn',
        'isi_teks_dokumen',
    ];

    public function keArrayPencarian(): array
    {
        return [
            'id'                => $this->id,
            'mata_pelajaran'    => $this->mataPelajaran ? $this->mataPelajaran->nama_mapel : null,
            'judul'             => $this->judul,
            'jenis'             => $this->jenis,
            'pengarang'         => $this->pengarang,
            'penerbit'          => $this->penerbit,
            'tahun_terbit'      => $this->tahun_terbit,
            'isbn'              => $this->isbn,
            'isi_teks_dokumen'  => $this->isi_teks_dokumen,
            'dokumen_url'       => $this->dokumen_url,
        ];
    }

    protected $fillable = [
        'mata_pelajaran_id', 'judul', 'jenis', 'pengarang', 'penerbit',
        'tahun_terbit', 'jumlah_eksemplar', 'isbn', 'dokumen_url', 'isi_teks_dokumen',
    ];

    public function mataPelajaran(): BelongsTo
    {
        return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
    }
}
