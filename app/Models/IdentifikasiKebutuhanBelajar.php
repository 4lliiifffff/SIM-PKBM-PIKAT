<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class IdentifikasiKebutuhanBelajar extends Model
{
    protected $table = 'identifikasi_kebutuhan_belajar';

    protected $fillable = [
        'tanggal_pelaksanaan', 'wilayah', 'metode', 'hasil_identifikasi',
        'program_ditetapkan', 'jumlah_peserta_masyarakat', 'dokumen_url', 'keterangan',
    ];

    protected $casts = [
        'tanggal_pelaksanaan'     => 'date',
        'program_ditetapkan'      => 'array',
        'jumlah_peserta_masyarakat' => 'integer',
    ];

    public function programPendidikan(): BelongsToMany
    {
        return $this->belongsToMany(ProgramPendidikan::class, 'ikbm_program', 'ikbm_id', 'program_pendidikan_id');
    }
}
