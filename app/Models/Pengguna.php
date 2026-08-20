<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

/**
 * Model Pengguna — menggantikan model User bawaan Laravel.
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
    use HasFactory, Notifiable, HasRoles;

    /**
     * Nama tabel database (Bahasa Indonesia).
     */
    protected $table = 'pengguna';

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

    // =========================================================
    // HELPER METHODS
    // =========================================================

    /**
     * Cek apakah pengguna adalah Super Admin.
     */
    public function isSuperAdmin(): bool
    {
        return $this->peran === 'super_admin' || $this->hasRole('super_admin');
    }

    /**
     * Cek apakah pengguna adalah Admin (menggunakan Spatie role atau kolom peran).
     * Super Admin juga memiliki hak akses Admin.
     */
    public function isAdmin(): bool
    {
        return $this->isSuperAdmin() || $this->peran === 'admin' || $this->hasRole('admin');
    }

    /**
     * Cek apakah pengguna adalah Tutor.
     */
    public function isTutor(): bool
    {
        return $this->peran === 'tutor' || $this->hasRole('tutor');
    }

    /**
     * Cek apakah pengguna adalah Peserta Didik.
     */
    public function isPesertaDidik(): bool
    {
        return $this->peran === 'peserta_didik' || $this->hasRole('peserta_didik');
    }

    /**
     * Cek apakah pengguna adalah Orang Tua / Wali.
     */
    public function isOrangTua(): bool
    {
        return $this->peran === 'orang_tua' || $this->hasRole('orang_tua');
    }

    /**
     * Cek apakah pengguna adalah Asesor / Auditor Akreditasi.
     */
    public function isAsesor(): bool
    {
        return $this->peran === 'asesor' || $this->hasRole('asesor');
    }

    /**
     * Penilaian akreditasi yang dilakukan oleh pengguna ini sebagai Asesor.
     */
    public function penilaianAsesor(): HasMany
    {
        return $this->hasMany(PenilaianAkreditasiAsesor::class, 'asesor_id');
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
     * Label peran dalam Bahasa Indonesia.
     */
    public function getLabelPeranAttribute(): string
    {
        return match ($this->peran) {
            'super_admin'   => 'Super Administrator',
            'admin'         => 'Administrator',
            'tutor'         => 'Tutor / Pengajar',
            'peserta_didik' => 'Peserta Didik',
            'orang_tua'     => 'Orang Tua / Wali',
            default         => ucfirst($this->peran),
        };
    }
}
