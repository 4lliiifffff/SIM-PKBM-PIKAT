<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\DapatDicariMeili;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PesertaDidik extends Model
{
    use HasFactory, DapatDicariMeili;

    protected $table = 'peserta_didik';

    public array $kolomPencarianFallback = [
        'nomor_register',
        'nomor_induk',
        'nama_lengkap',
        'nama_panggilan',
        'nik',
        'nisn',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'agama',
        'nomor_wa',
        'email',
        'alamat_lengkap',
        'daerah_asal',
        'program_pendidikan',
        'tingkat_kelas',
        'status_siswa',
        'nama_ayah',
        'pekerjaan_ayah',
        'telepon_ayah',
        'nama_ibu',
        'pekerjaan_ibu',
        'telepon_ibu',
        'nama_wali',
        'pekerjaan_wali',
        'telepon_wali',
        'pendidikan_sebelumnya_lulusan',
        'pindahan_dari_sekolah',
        'pendidikan_sebelumnya_nomor_sttb',
        'akhir_pendidikan_nomor_sttb',
        'beasiswa_dari_1',
        'beasiswa_dari_2',
        'kelainan_jasmani',
        'penyakit_diderita',
    ];

    public function keArrayPencarian(): array
    {
        return [
            'id'                               => $this->id,
            'nomor_register'                   => $this->nomor_register,
            'nomor_induk'                      => $this->nomor_induk,
            'nama_lengkap'                     => $this->nama_lengkap,
            'nama_panggilan'                   => $this->nama_panggilan,
            'nik'                              => $this->nik,
            'nisn'                             => $this->nisn,
            'tempat_lahir'                     => $this->tempat_lahir,
            'tanggal_lahir'                    => $this->tanggal_lahir ? (string)$this->tanggal_lahir : null,
            'jenis_kelamin'                    => $this->jenis_kelamin,
            'agama'                            => $this->agama,
            'alamat_lengkap'                   => $this->alamat_lengkap,
            'nomor_wa'                         => $this->nomor_wa,
            'email'                            => $this->email,
            'daerah_asal'                      => $this->daerah_asal,
            'program_pendidikan'               => $this->program_pendidikan,
            'tingkat_kelas'                    => $this->tingkat_kelas,
            'status_siswa'                     => $this->status_siswa ?: $this->status,
            // Data Orang Tua & Wali
            'nama_ayah'                        => $this->nama_ayah,
            'pekerjaan_ayah'                   => $this->pekerjaan_ayah,
            'telepon_ayah'                     => $this->telepon_ayah,
            'nama_ibu'                         => $this->nama_ibu,
            'pekerjaan_ibu'                    => $this->pekerjaan_ibu,
            'telepon_ibu'                      => $this->telepon_ibu,
            'nama_wali'                        => $this->nama_wali,
            'pekerjaan_wali'                   => $this->pekerjaan_wali,
            'telepon_wali'                     => $this->telepon_wali,
            // Riwayat Pendidikan Asal & Ijazah
            'pendidikan_sebelumnya_lulusan'    => $this->pendidikan_sebelumnya_lulusan,
            'pendidikan_sebelumnya_nomor_sttb' => $this->pendidikan_sebelumnya_nomor_sttb,
            'pindahan_dari_sekolah'            => $this->pindahan_dari_sekolah,
            'akhir_pendidikan_nomor_sttb'      => $this->akhir_pendidikan_nomor_sttb,
            // Beasiswa & Catatan Khusus
            'beasiswa_dari_1'                  => $this->beasiswa_dari_1,
            'beasiswa_dari_2'                  => $this->beasiswa_dari_2,
            'kelainan_jasmani'                 => $this->kelainan_jasmani,
            'penyakit_diderita'                => $this->penyakit_diderita,
        ];
    }

    protected $fillable = [
        'pengguna_id',
        'tutor_id',
        'wali_id',
        'pendaftaran_pmb_id',
        'nomor_register',
        'nomor_induk',
        'nisn',
        'nik',
        'nama_lengkap',
        'nama_panggilan',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'agama',
        'kewarganegaraan',
        'anak_keberapa',
        'jumlah_saudara_kandung',
        'jumlah_saudara_tiri',
        'jumlah_saudara_angkat',
        'status_yatim',
        'bahasa_harian',
        'nomor_wa',
        'email',
        'alamat_lengkap',
        'tinggal_dengan',
        'jarak_sekolah',
        'daerah_asal',
        'apakah_luar_negeri',
        'negara_domisili',
        'program_pendidikan',
        'tingkat_kelas',

        // Kesehatan
        'golongan_darah',
        'penyakit_diderita',
        'kelainan_jasmani',
        'tinggi_badan',
        'berat_badan',

        // Pendidikan Sebelumnya
        'pendidikan_sebelumnya_lulusan',
        'pendidikan_sebelumnya_tanggal_sttb',
        'pendidikan_sebelumnya_nomor_sttb',
        'pendidikan_sebelumnya_lama_belajar',
        'pindahan_dari_sekolah',
        'pindahan_alasan',
        'diterima_di_tingkat',
        'diterima_di_kelompok',
        'diterima_di_jurusan',
        'diterima_di_tanggal',

        // Ayah
        'nama_ayah',
        'tempat_lahir_ayah',
        'tanggal_lahir_ayah',
        'agama_ayah',
        'kewarganegaraan_ayah',
        'pendidikan_ayah',
        'pekerjaan_ayah',
        'penghasilan_ayah',
        'alamat_ayah',
        'telepon_ayah',
        'status_hidup_ayah',

        // Ibu
        'nama_ibu',
        'tempat_lahir_ibu',
        'tanggal_lahir_ibu',
        'agama_ibu',
        'kewarganegaraan_ibu',
        'pendidikan_ibu',
        'pekerjaan_ibu',
        'penghasilan_ibu',
        'alamat_ibu',
        'telepon_ibu',
        'status_hidup_ibu',

        // Wali
        'nama_wali',
        'tempat_lahir_wali',
        'tanggal_lahir_wali',
        'agama_wali',
        'kewarganegaraan_wali',
        'pendidikan_wali',
        'pekerjaan_wali',
        'penghasilan_wali',
        'alamat_wali',
        'telepon_wali',
        'nomor_wa_orangtua',
        'wali_id',

        // Hobi
        'hobi_kesenian',
        'hobi_olahraga',
        'hobi_organisasi',
        'hobi_lainnya',

        // Perkembangan & Akhir Pendidikan
        'perkembangan_beasiswa',
        'meninggalkan_sekolah_tanggal',
        'meninggalkan_sekolah_alasan',
        'akhir_pendidikan_tamat',
        'akhir_pendidikan_nomor_sttb',

        // Selesai Pendidikan
        'selesai_melanjutkan_di',
        'selesai_bekerja_tanggal',
        'selesai_bekerja_perusahaan',
        'selesai_bekerja_penghasilan',

        // Prestasi & Lain-lain
        'catatan_prestasi',
        'status_siswa',
        'is_abk',
        'is_dikunci',
        'dikunci_pada',
        'pasfoto_url',
        'lain_lain',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'pendidikan_sebelumnya_tanggal_sttb' => 'date',
        'diterima_di_tanggal' => 'date',
        'tanggal_lahir_ayah' => 'date',
        'tanggal_lahir_ibu' => 'date',
        'tanggal_lahir_wali' => 'date',
        'meninggalkan_sekolah_tanggal' => 'date',
        'selesai_bekerja_tanggal' => 'date',
        'dikunci_pada' => 'datetime',
        'apakah_luar_negeri' => 'boolean',
        'is_abk' => 'boolean',
        'is_dikunci' => 'boolean',
        'catatan_prestasi' => 'array',
    ];

    protected static function booted(): void
    {
        static::created(function (self $siswa) {
            $service = new \App\Services\LayananTokenQr();
            $service->terbitkanKartu($siswa);
        });
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'pengguna_id');
    }

    public function wali(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'wali_id');
    }

    public function tutorPembimbing(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'tutor_id');
    }

    public function rombel()
    {
        return $this->hasOneThrough(
            Rombel::class,
            RaporAkademik::class,
            'peserta_didik_id', // Foreign key on rapor_akademik table...
            'id',               // Foreign key on rombel table...
            'id',               // Local key on peserta_didik table...
            'rombel_id'         // Local key on rapor_akademik table...
        );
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

    public function raporAkademik(): HasMany
    {
        return $this->rapor();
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

    /**
     * Memeriksa apakah peserta didik berada di tingkat awal program pendidikannya.
     * Paket A: Kelas 1, Paket B: Kelas 7, Paket C: Kelas 10.
     */
    public function getIsTingkatAwalAttribute(): bool
    {
        $tingkat = (int) ($this->tingkat_kelas ?? 0);
        $program = $this->program_pendidikan ?? '';

        if (str_contains($program, 'Paket A')) {
            return $tingkat <= 1;
        }
        if (str_contains($program, 'Paket B')) {
            return $tingkat <= 7;
        }
        if (str_contains($program, 'Paket C')) {
            return $tingkat <= 10;
        }

        return $tingkat <= 1;
    }

    /**
     * Menghasilkan label kategori masuk yang akurat berdasarkan status riwayat pendidikan.
     */
    public function getLabelKategoriMasukAttribute(): string
    {
        if (!empty($this->pindahan_dari_sekolah)) {
            return 'Pindahan / Lanjutan';
        }

        if ($this->is_tingkat_awal) {
            return 'Murid Baru (Tingkat Awal)';
        }

        return 'Siswa Berjalan (Kelas ' . ($this->tingkat_kelas ?? '-') . ')';
    }

    /**
     * Menghasilkan deskripsi ringkas status masuk peserta didik.
     */
    public function getDeskripsiKategoriMasukAttribute(): string
    {
        if (!empty($this->pindahan_dari_sekolah)) {
            return 'Asal: ' . $this->pindahan_dari_sekolah;
        }

        if ($this->is_tingkat_awal) {
            return 'Mulai dari Tingkat Awal';
        }

        return 'Melanjutkan / Naik Tingkat di PKBM';
    }
}
