<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\DapatDicariMeili;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

/**
 * Model Pengguna - menggantikan model User bawaan Laravel.
 * Terhubung ke tabel 'pengguna' dengan Spatie Permission & kolom Bahasa Indonesia.
 *
 * @property int    $id
 * @property string $nama
 * @property string $nama_pengguna
 * @property string|null $email
 * @property string $kata_sandi
 * @property string $peran          admin|tutor|peserta_didik|orang_tua
 * @property string $status         aktif|nonaktif|diblokir
 * @property string|null $foto
 */
class Pengguna extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles, DapatDicariMeili;

    /**
     * Nama tabel database (Bahasa Indonesia).
     */
    protected $table = 'pengguna';

    public array $kolomPencarianFallback = [
        'nama',
        'nama_pengguna',
        'email',
        'nomor_nuptk',
        'gelar_akademik',
        'pendidikan_terakhir',
        'institusi_pendidikan',
        'peran',
    ];

    public function keArrayPencarian(): array
    {
        return [
            'id'                   => $this->id,
            'nama'                 => $this->nama,
            'nama_pengguna'        => $this->nama_pengguna,
            'email'                => $this->email,
            'nomor_nuptk'          => $this->nomor_nuptk,
            'gelar_akademik'       => $this->gelar_akademik,
            'pendidikan_terakhir'  => $this->pendidikan_terakhir,
            'institusi_pendidikan' => $this->institusi_pendidikan,
            'peran'                => $this->peran,
            'status'               => $this->status,
        ];
    }

    /**
     * Kolom yang boleh diisi massal.
     */
    protected $fillable = [
        'nama',
        'nama_pengguna',
        'email',
        'kata_sandi',
        'peran',
        'status',
        'foto',
        'pendidikan_terakhir',
        'gelar_akademik',
        'institusi_pendidikan',
        'tahun_lulus_pendidikan',
        'nomor_nuptk',
        'pengalaman_tahun',
        'riwayat_sertifikasi',
        'riwayat_diklat',
    ];

    /**
     * Kolom yang disembunyikan dari serialisasi (JSON/Array).
     */
    protected $hidden = [
        'kata_sandi',
        'remember_token',
    ];

    /**
     * Casting tipe atribut.
     */
    protected function casts(): array
    {
        return [
            'email_terverifikasi_pada' => 'datetime',
            'riwayat_sertifikasi'      => 'array',
            'riwayat_diklat'           => 'array',
            'pengalaman_tahun'         => 'integer',
            'tahun_lulus_pendidikan'   => 'integer',
        ];
    }

    /**
     * Override: Kolom kata sandi untuk otentikasi Laravel.
     */
    public function getAuthPassword(): string
    {
        return $this->kata_sandi;
    }

    /**
     * Override: Nama kolom kata sandi.
     */
    public function getAuthPasswordName(): string
    {
        return 'kata_sandi';
    }

    /**
     * Override: Nama kolom identifier utama (primary key ID).
     */
    public function getAuthIdentifierName(): string
    {
        return 'id';
    }

    // =========================================================
    // RELASI
    // =========================================================

    /**
     * Postingan yang ditulis oleh pengguna ini.
     */
    public function postingan(): HasMany
    {
        return $this->hasMany(Postingan::class, 'penulis_id');
    }

    /**
     * Profil Peserta Didik (jika pengguna adalah Murid/Peserta Didik).
     */
    public function pesertaDidik(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(PesertaDidik::class, 'pengguna_id');
    }

    /**
     * Rombongan Belajar yang diwalikan oleh pengguna ini (jika pengguna adalah Tutor).
     */
    public function rombelWali(): HasMany
    {
        return $this->hasMany(Rombel::class, 'tutor_id');
    }

    // =========================================================
    // HELPER METHODS (6 ROLE RESMI)
    // =========================================================

    /**
     * Cek apakah pengguna adalah Administrator (Akses Penuh Sistem).
     */
    public function isAdmin(): bool
    {
        return $this->peran === 'admin' || $this->hasRole('admin');
    }


    /**
     * Cek apakah pengguna adalah Kepala Sekolah / Pimpinan PKBM.
     * Administrator juga memiliki otoritas Kepala Sekolah.
     */
    public function isKepalaSekolah(): bool
    {
        return $this->isAdmin() || $this->peran === 'kepala_sekolah' || $this->hasRole('kepala_sekolah');
    }

    /**
     * Cek apakah pengguna adalah Asesor Akreditasi.
     */
    public function isAsesor(): bool
    {
        return $this->peran === 'asesor' || $this->hasRole('asesor');
    }

    /**
     * Cek apakah pengguna adalah Tutor / Pendidik.
     */
    public function isTutor(): bool
    {
        return $this->peran === 'tutor' || $this->hasRole('tutor');
    }

    /**
     * Cek apakah pengguna adalah Murid / Warga Belajar.
     */
    public function isMurid(): bool
    {
        return $this->peran === 'murid' || $this->peran === 'peserta_didik' || $this->hasRole('murid') || $this->hasRole('peserta_didik');
    }

    /**
     * Alias kompatibilitas untuk isMurid().
     */
    public function isPesertaDidik(): bool
    {
        return $this->isMurid();
    }

    /**
     * Cek apakah pengguna adalah Orang Tua / Wali Murid.
     */
    public function isOrangTua(): bool
    {
        return $this->peran === 'orang_tua' || $this->hasRole('orang_tua');
    }

    /**
     * Warga belajar / peserta didik yang dibina langsung oleh pengguna ini sebagai Tutor Pembimbing.
     */
    public function muridBinaan(): HasMany
    {
        return $this->hasMany(PesertaDidik::class, 'tutor_id');
    }

    /**
     * Penilaian akreditasi yang dilakukan oleh pengguna ini sebagai Asesor.
     */
    public function penilaianAsesor(): HasMany
    {
        return $this->hasMany(PenilaianAkreditasiAsesor::class, 'asesor_id');
    }

    /**
     * Relasi ke seluruh peserta didik yang berada di bawah perwalian akun ini.
     */
    public function anakWali(): HasMany
    {
        return $this->hasMany(PesertaDidik::class, 'wali_id');
    }

    /**
     * Cek apakah akun aktif.
     */
    public function isAktif(): bool
    {
        return $this->status === 'aktif';
    }

    /**
     * Ambil URL foto profil atau placeholder.
     */
    public function getFotoUrlAttribute(): string
    {
        if ($this->foto && \Storage::disk('public')->exists($this->foto)) {
            return asset('storage/' . $this->foto);
        }
        // Inisial sebagai placeholder
        $inisial = urlencode(mb_substr($this->nama, 0, 2, 'UTF-8'));
        return "https://ui-avatars.com/api/?name={$inisial}&background=3B82F6&color=fff&size=128";
    }

    /**
     * Label 6 peran resmi dalam Bahasa Indonesia.
     */
    public function getLabelPeranAttribute(): string
    {
        return match ($this->peran) {
            'admin'                => 'Administrator',
            'kepala_sekolah'       => 'Kepala Sekolah',
            'asesor'               => 'Asesor',
            'tutor'                => 'Tutor',
            'murid', 'peserta_didik' => 'Murid',
            'orang_tua'            => 'Orang Tua',
            default                => ucfirst($this->peran),
        };
    }
}
