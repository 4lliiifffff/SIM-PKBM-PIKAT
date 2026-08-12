<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PesertaDidik extends Model
{
    use HasFactory;

    protected $table = 'peserta_didik';

    protected $fillable = [
        'pengguna_id',
        'pendaftaran_pmb_id',
        'nomor_register',
        'nomor_induk',
        'nisn',
        'nik',
        'nama_lengkap',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'agama',
        'kewarganegaraan',
        'nomor_wa',
        'email',
        'alamat_lengkap',
        'daerah_asal',
        'apakah_luar_negeri',
        'negara_domisili',
        'program_pendidikan',
        'tingkat_kelas',
        'nama_ayah',
        'pekerjaan_ayah',
        'nama_ibu',
        'pekerjaan_ibu',
        'nama_wali',
        'nomor_wa_orangtua',
        'status_siswa',
        'is_dikunci',
        'dikunci_pada',
        'pasfoto_url',
        'wali_id',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'dikunci_pada' => 'datetime',
        'apakah_luar_negeri' => 'boolean',
        'is_dikunci' => 'boolean',
    ];

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'pengguna_id');
    }

    public function wali(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'wali_id');
    }

    public function pendaftaranPmb(): BelongsTo
    {
        return $this->belongsTo(PendaftaranPmb::class, 'pendaftaran_pmb_id');
    }

    public function pemeriksaanBukuInduk(): HasMany
    {
        return $this->hasMany(PemeriksaanBukuInduk::class, 'peserta_didik_id');
    }

    public function dokumen(): HasMany
    {
        return $this->hasMany(DokumenPesertaDidik::class, 'peserta_didik_id');
    }

    public function kartuPelajar(): HasOne
    {
        return $this->hasOne(KartuPelajarDigital::class, 'peserta_didik_id');
    }

    public function rapor(): HasMany
    {
        return $this->hasMany(RaporAkademik::class, 'peserta_didik_id');
    }

    public static function buatNomorRegisterAbadi(): string
    {
        $prefix = 'REG-' . date('Y') . '-';
        $terakhir = self::where('nomor_register', 'like', $prefix . '%')
            ->orderBy('id', 'desc')
            ->first();

        $urutan = $terakhir ? ((int) substr($terakhir->nomor_register, -5)) + 1 : 1;
        return $prefix . str_pad((string) $urutan, 5, '0', STR_PAD_LEFT);
    }
}
