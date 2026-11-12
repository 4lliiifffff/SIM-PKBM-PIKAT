<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\DapatDicariMeili;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PendaftaranPmb extends Model
{
    use DapatDicariMeili, HasFactory;

    protected $table = 'pendaftaran_pmb';

    public array $kolomPencarianFallback = [
        'nomor_pendaftaran',
        'nama_lengkap',
        'nik',
        'nisn',
        'nomor_wa',
        'tujuan_program',
        'kategori_pendaftar',
        'daerah_asal',
        'domisili_saat_ini',
        'catatan_pmb',
        'status',
    ];

    public function keArrayPencarian(): array
    {
        return [
            'id' => $this->id,
            'nomor_pendaftaran' => $this->nomor_pendaftaran,
            'nama_lengkap' => $this->nama_lengkap,
            'nik' => $this->nik,
            'nisn' => $this->nisn,
            'jenis_kelamin' => $this->jenis_kelamin,
            'tempat_lahir' => $this->tempat_lahir,
            'nomor_wa' => $this->nomor_wa,
            'tujuan_program' => $this->tujuan_program,
            'kategori_pendaftar' => $this->kategori_pendaftar,
            'daerah_asal' => $this->daerah_asal,
            'domisili_saat_ini' => $this->domisili_saat_ini,
            'catatan_pmb' => $this->catatan_pmb,
            'status' => $this->status,
        ];
    }

    protected $fillable = [
        'pesan_masuk_id',
        'nomor_pendaftaran',
        'nama_lengkap',
        'nik',
        'nisn',
        'jenis_kelamin',
        'tempat_lahir',
        'nomor_wa',
        'kategori_pendaftar',
        'tujuan_program',
        'daerah_asal',
        'domisili_saat_ini',
        'nama_ayah',
        'nama_ibu',
        'nama_wali',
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

    public function murid(): HasOne
    {
        return $this->hasOne(Murid::class, 'pendaftaran_pmb_id');
    }

    public function pesertaDidik(): HasOne
    {
        return $this->murid();
    }

    public function dokumen(): HasMany
    {
        return $this->hasMany(DokumenMurid::class, 'pendaftaran_pmb_id');
    }

    public static function buatNomorPendaftaranUnik(): string
    {
        $prefix = 'PMB-'.date('Ym').'-';
        $terakhir = self::where('nomor_pendaftaran', 'like', $prefix.'%')
            ->orderBy('id', 'desc')
            ->first();

        $urutan = $terakhir ? ((int) substr($terakhir->nomor_pendaftaran, -4)) + 1 : 1;

        return $prefix.str_pad((string) $urutan, 4, '0', STR_PAD_LEFT);
    }
}
