<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PendaftaranPmb extends Model
{
    use HasFactory;

    protected $table = 'pendaftaran_pmb';

    protected $fillable = [
        'pesan_masuk_id',
        'nomor_pendaftaran',
        'nama_lengkap',
        'nomor_wa',
        'kategori_pendaftar',
        'tujuan_program',
        'daerah_asal',
        'domisili_saat_ini',
        'tanggal_lahir',
        'apakah_luar_negeri',
        'catatan_pmb',
        'status',
        'pengguna_id',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'apakah_luar_negeri' => 'boolean',
    ];

    public function pesanMasuk(): BelongsTo
    {
        return $this->belongsTo(PesanMasuk::class, 'pesan_masuk_id');
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'pengguna_id');
    }

    public function pesertaDidik(): HasOne
    {
        return $this->hasOne(PesertaDidik::class, 'pendaftaran_pmb_id');
    }

    public function dokumen(): HasMany
    {
        return $this->hasMany(DokumenPesertaDidik::class, 'pendaftaran_pmb_id');
    }


    public static function buatNomorPendaftaranUnik(): string
    {
        $prefix = 'PMB-' . date('Ym') . '-';
        $terakhir = self::where('nomor_pendaftaran', 'like', $prefix . '%')
            ->orderBy('id', 'desc')
            ->first();

        $urutan = $terakhir ? ((int) substr($terakhir->nomor_pendaftaran, -4)) + 1 : 1;
        return $prefix . str_pad((string) $urutan, 4, '0', STR_PAD_LEFT);
    }
}
