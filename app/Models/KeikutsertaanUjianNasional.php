<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KeikutsertaanUjianNasional extends Model
{
    protected $table = 'keikutsertaan_ujian_nasional';

    protected $fillable = [
        'tahun_ajaran_id', 'jenis', 'program_pendidikan',
        'jumlah_peserta', 'jumlah_lulus', 'dokumen_url', 'keterangan',
    ];

    protected $casts = [
        'jumlah_peserta' => 'integer',
        'jumlah_lulus'   => 'integer',
    ];

    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }

    public function persentaseKelulusan(): float
    {
        if ($this->jumlah_peserta === 0) {
            return 0.0;
        }
        return round($this->jumlah_lulus / $this->jumlah_peserta * 100, 2);
    }
}
