<?php

declare(strict_types=1);

namespace App\Models;

use App\Services\LayananKartuPelajar;
use App\Traits\DapatDicari;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Murid extends Model
{

    use DapatDicari, HasFactory;

    protected $table = 'murid';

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
        'status_murid',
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
            'id' => $this->id,
            'nomor_register' => $this->nomor_register,
            'nomor_induk' => $this->nomor_induk,
            'nama_lengkap' => $this->nama_lengkap,
            'nama_panggilan' => $this->nama_panggilan,
            'nik' => $this->nik,
            'nisn' => $this->nisn,
            'tempat_lahir' => $this->tempat_lahir,
            'tanggal_lahir' => $this->tanggal_lahir ? (string) $this->tanggal_lahir : null,
            'jenis_kelamin' => $this->jenis_kelamin,
            'agama' => $this->agama,
            'alamat_lengkap' => $this->alamat_lengkap,
            'nomor_wa' => $this->nomor_wa,
            'email' => $this->email,
            'daerah_asal' => $this->daerah_asal,
            'program_pendidikan' => $this->program_pendidikan,
            'tingkat_kelas' => $this->tingkat_kelas,
            'status_murid' => $this->status_murid ?: ($this->status ?? 'aktif'),
            'status_siswa' => $this->status_murid ?: ($this->status ?? 'aktif'),
            // Data Orang Tua & Wali
            'nama_ayah' => $this->nama_ayah,
            'pekerjaan_ayah' => $this->pekerjaan_ayah,
            'telepon_ayah' => $this->telepon_ayah,
            'nama_ibu' => $this->nama_ibu,
            'pekerjaan_ibu' => $this->pekerjaan_ibu,
            'telepon_ibu' => $this->telepon_ibu,
            'nama_wali' => $this->nama_wali,
            'pekerjaan_wali' => $this->pekerjaan_wali,
            'telepon_wali' => $this->telepon_wali,
            // Riwayat Pendidikan Asal & Ijazah
            'pendidikan_sebelumnya_lulusan' => $this->pendidikan_sebelumnya_lulusan,
            'pendidikan_sebelumnya_nomor_sttb' => $this->pendidikan_sebelumnya_nomor_sttb,
            'pindahan_dari_sekolah' => $this->pindahan_dari_sekolah,
            'akhir_pendidikan_nomor_sttb' => $this->akhir_pendidikan_nomor_sttb,
            // Beasiswa & Catatan Khusus
            'beasiswa_dari_1' => $this->beasiswa_dari_1,
            'beasiswa_dari_2' => $this->beasiswa_dari_2,
            'kelainan_jasmani' => $this->kelainan_jasmani,
            'penyakit_diderita' => $this->penyakit_diderita,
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
        'status_murid',
        'status_siswa',
        'is_abk',
        'is_dikunci',
        'dikunci_pada',
        'pasfoto_url',
        'lain_lain',

        // Konfirmasi Penyetaraan Mutasi Kelas Dapodik
        'tingkat_kelas_pengajuan',
        'status_konfirmasi_dapodik',
        'nomor_surat_pernyataan',
        'berkas_surat_pernyataan_url',
        'nomor_surat_konfirmasi_dapodik',
        'tanggal_konfirmasi_dapodik',
        'catatan_konfirmasi_dapodik',

        // Penangguhan Otomatis Tagihan Semester & Dispensasi
        'is_ditangguhkan_tagihan',
        'ditangguhkan_pada',
        'alasan_penangguhan',
        'paket_penangguhan_id',
        'dispensasi_hingga',
        'dispensasi_catatan',
        'dispensasi_oleh',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'pendidikan_sebelumnya_tanggal_sttb' => 'date',
        'diterima_di_tanggal' => 'date',
        'tanggal_konfirmasi_dapodik' => 'date',
        'tanggal_lahir_ayah' => 'date',
        'tanggal_lahir_ibu' => 'date',
        'tanggal_lahir_wali' => 'date',
        'meninggalkan_sekolah_tanggal' => 'date',
        'selesai_bekerja_tanggal' => 'date',
        'dikunci_pada' => 'datetime',
        'ditangguhkan_pada' => 'datetime',
        'dispensasi_hingga' => 'date',
        'apakah_luar_negeri' => 'boolean',
        'is_abk' => 'boolean',
        'is_dikunci' => 'boolean',
        'is_ditangguhkan_tagihan' => 'boolean',
        'catatan_prestasi' => 'array',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $murid) {
            $status = $murid->attributes['status_murid'] ?? ($murid->attributes['status_siswa'] ?? 'aktif');
            $murid->attributes['status_murid'] = $status;
            $murid->attributes['status_siswa'] = $status;
        });

        static::created(function (self $murid) {
            $service = new LayananKartuPelajar;
            $service->terbitkanKartu($murid);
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
            'murid_id', // Foreign key on rapor_akademik table...
            'id',               // Foreign key on rombel table...
            'id',               // Local key on murid table...
            'rombel_id'         // Local key on rapor_akademik table...
        );
    }

    public function pendaftaranPmb(): BelongsTo
    {
        return $this->belongsTo(PendaftaranPmb::class, 'pendaftaran_pmb_id');
    }

    public function pemeriksaanBukuInduk(): HasMany
    {
        return $this->hasMany(PemeriksaanBukuInduk::class, 'murid_id');
    }

    public function dokumen(): HasMany
    {
        return $this->hasMany(DokumenMurid::class, 'murid_id');
    }

    public function paketTagihan(): HasMany
    {
        return $this->hasMany(TagihanPaketTahunan::class, 'murid_id')->orderByDesc('id');
    }

    public function tagihanPembayaran(): HasMany
    {
        return $this->hasMany(TagihanPembayaran::class, 'murid_id');
    }

    public function paketPenangguhan(): BelongsTo
    {
        return $this->belongsTo(TagihanPaketTahunan::class, 'paket_penangguhan_id');
    }

    public function pemberiDispensasi(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'dispensasi_oleh');
    }

    /**
     * Cek apakah murid sedang berada dalam masa dispensasi tagihan aktif.
     */
    public function sedangDispensasiTagihan(?\Carbon\CarbonInterface $acuan = null): bool
    {
        if (! $this->dispensasi_hingga) {
            return false;
        }

        $hariIni = ($acuan ?? now())->copy()->startOfDay();

        return $this->dispensasi_hingga->copy()->startOfDay()->greaterThanOrEqualTo($hariIni);
    }

    /**
     * Cek apakah akses portal murid sedang ditangguhkan akibat tunggakan tagihan 1 semester.
     */
    public function sedangDitangguhkanTagihan(?\Carbon\CarbonInterface $acuan = null): bool
    {
        if ($this->sedangDispensasiTagihan($acuan)) {
            return false;
        }

        return (bool) $this->is_ditangguhkan_tagihan;
    }

    /**
     * SSOT kelengkapan 4 dokumen wajib pokok (KK, Akta Kelahiran, Pasfoto, Ijazah/SKL)
     * lintas peran Admin, Murid, dan Orang Tua.
     *
     * @return array<string, array{kode: string, label: string, lengkap: bool}>
     */
    public function statusKelengkapanDokumenWajib(): array
    {
        $koleksiDokumen = $this->relationLoaded('dokumen')
            ? $this->dokumen
            : $this->dokumen()->get(['id', 'murid_id', 'jenis_dokumen']);

        $kodeTersedia = $koleksiDokumen
            ->map(fn (DokumenMurid $d): string => DokumenMurid::normalisasiKodeJenis($d->jenis_dokumen))
            ->unique()
            ->values()
            ->all();

        $hasil = [];
        foreach (DokumenMurid::DOKUMEN_WAJIB_POKOK as $kode => $label) {
            $lengkap = in_array($kode, $kodeTersedia, true);
            if ($kode === 'pasfoto' && ! $lengkap && ! empty($this->pasfoto_url)) {
                $lengkap = true;
            }
            $hasil[$kode] = [
                'kode' => $kode,
                'label' => $label,
                'lengkap' => $lengkap,
            ];
        }

        return $hasil;
    }

    public function kartuPelajar(): HasOne
    {
        return $this->hasOne(KartuPelajarDigital::class, 'murid_id');
    }

    public function rapor(): HasMany
    {
        return $this->hasMany(RaporAkademik::class, 'murid_id');
    }

    /**
     * Relasi ke seluruh tagihan pembayaran murid.
     */
    public function tagihan(): HasMany
    {
        return $this->hasMany(TagihanPembayaran::class, 'murid_id');
    }

    public function raporAkademik(): HasMany
    {
        return $this->rapor();
    }

    /**
     * Normalisasi nama program pendidikan ke format baku (Paket A, Paket B, Paket C)
     * agar data hasil PMB seperti "Paket C (Setara SMA)" tetap sinkron dengan tabel rombel & mata_pelajaran.
     */
    public static function normalisasiProgramDasar(?string $program): string
    {
        $teks = trim((string) $program);
        if ($teks === '') {
            return '';
        }

        $lower = strtolower($teks);
        if (str_contains($lower, 'paket a') || preg_match('/\bsd\b/', $lower)) {
            return 'Paket A';
        }
        if (str_contains($lower, 'paket b') || preg_match('/\bsmp\b/', $lower)) {
            return 'Paket B';
        }
        if (str_contains($lower, 'paket c') || preg_match('/\bsma\b/', $lower)) {
            return 'Paket C';
        }

        return $teks;
    }

    /**
     * Normalisasi tingkat kelas (angka Arab 1-12 atau Romawi I-XII) menjadi string angka 1-12.
     */
    public static function normalisasiTingkatAngka(mixed $tingkat): string
    {
        $raw = strtoupper(trim((string) $tingkat));
        $peta = [
            'I' => '1', 'II' => '2', 'III' => '3', 'IV' => '4', 'V' => '5', 'VI' => '6',
            'VII' => '7', 'VIII' => '8', 'IX' => '9', 'X' => '10', 'XI' => '11', 'XII' => '12',
        ];

        return $peta[$raw] ?? $raw;
    }

    /**
     * Mengambil Rombongan Belajar aktif murid saat ini secara konsisten (SSOT lintas peran).
     */
    public function rombelAktif(): ?Rombel
    {
        $rapor = $this->rapor()->with(['rombel.tahunAjaran', 'rombel.waliTutor'])->latest('id')->first();
        if ($rapor && $rapor->rombel) {
            return $rapor->rombel;
        }

        $programAsli = trim((string) $this->program_pendidikan);
        $programDasar = self::normalisasiProgramDasar($programAsli);
        $tingkatAsli = trim((string) $this->tingkat_kelas);
        $tingkatAngka = self::normalisasiTingkatAngka($tingkatAsli);

        if ($programDasar === '' && $programAsli === '') {
            return null;
        }

        $kandidatProgram = array_values(array_unique(array_filter([$programDasar, $programAsli])));
        $kandidatTingkat = array_values(array_unique(array_filter([$tingkatAngka, $tingkatAsli])));

        return Rombel::with(['tahunAjaran', 'waliTutor'])
            ->where(function ($q) use ($kandidatProgram, $programDasar) {
                $q->whereIn('program', $kandidatProgram);
                if ($programDasar !== '') {
                    $q->orWhere('program', 'like', $programDasar.'%');
                }
            })
            ->when(! empty($kandidatTingkat), fn ($q) => $q->whereIn('tingkat', $kandidatTingkat))
            ->latest('id')
            ->first();
    }

    public static function buatNomorRegisterAbadi(): string
    {
        $prefix = 'REG-'.date('Y').'-';
        $daftarNomor = self::where('nomor_register', 'like', $prefix.'%')
            ->lockForUpdate()
            ->pluck('nomor_register');

        $maxUrutan = 0;
        foreach ($daftarNomor as $nomor) {
            if (preg_match('/^REG-\d{4}-(\d+)$/', (string) $nomor, $m)) {
                $angka = (int) $m[1];
                if ($angka > $maxUrutan) {
                    $maxUrutan = $angka;
                }
            }
        }

        $urutan = $maxUrutan + 1;
        $kandidat = $prefix.str_pad((string) $urutan, 5, '0', STR_PAD_LEFT);

        while (self::where('nomor_register', $kandidat)->exists()) {
            $urutan++;
            $kandidat = $prefix.str_pad((string) $urutan, 5, '0', STR_PAD_LEFT);
        }

        return $kandidat;
    }

    /**
     * Buat Nomor Induk Murid (NIM/NIS) resmi PKBM Pikat.
     * Format 8 digit:
     * - 2 digit awal: Tahun pendaftaran (contoh: 26 untuk 2026)
     * - Digit 3 & 4 : Bulan pendaftaran (contoh: 10 untuk Oktober)
     * - 4 digit akhir: Nomor urut murid berkelanjutan (contoh: 0109, zero-padded 4 digit)
     * Contoh: 26100109
     */
    public static function buatNomorInduk(?\DateTimeInterface $tanggalPendaftaran = null): string
    {
        $tanggal = $tanggalPendaftaran ?? now();
        $prefix = $tanggal->format('ym');

        // Cari nomor urut murid tertinggi dari seluruh NIS 8 digit di database dengan row lock
        $daftarNis = self::whereNotNull('nomor_induk')
            ->lockForUpdate()
            ->pluck('nomor_induk');
        $maxUrutan = 0;
        foreach ($daftarNis as $nis) {
            if (preg_match('/^\d{8}$/', (string) $nis)) {
                $urutan = (int) substr((string) $nis, 4, 4);
                if ($urutan > $maxUrutan) {
                    $maxUrutan = $urutan;
                }
            }
        }

        $nextUrutan = $maxUrutan > 0 ? ($maxUrutan + 1) : (self::count() + 1);
        $nis = $prefix.str_pad((string) $nextUrutan, 4, '0', STR_PAD_LEFT);

        // Pencegahan duplikasi jika nomor urut sudah terpakai
        while (self::where('nomor_induk', $nis)->exists()) {
            $nextUrutan++;
            $nis = $prefix.str_pad((string) $nextUrutan, 4, '0', STR_PAD_LEFT);
        }

        return $nis;
    }

    /**
     * Mengambil kelas awal default berdasarkan program pendidikan.
     * Paket A: Kelas 1, Paket B: Kelas 7, Paket C: Kelas 10.
     */
    public static function getKelasAwalProgram(?string $program = null): string
    {
        $prog = (string) $program;
        if (str_contains($prog, 'Paket A')) {
            return '1';
        }
        if (str_contains($prog, 'Paket B')) {
            return '7';
        }
        if (str_contains($prog, 'Paket C')) {
            return '10';
        }

        return '1';
    }

    /**
     * Memeriksa apakah murid adalah murid pindahan dari sekolah lain.
     */
    public function getIsPindahanAttribute(): bool
    {
        return ! empty($this->pindahan_dari_sekolah);
    }

    /**
     * Memeriksa apakah murid pindahan belum dikonfirmasi kelasnya ke Dapodik.
     */
    public function getIsPindahanBelumDikonfirmasiAttribute(): bool
    {
        return $this->is_pindahan && ($this->status_konfirmasi_dapodik === 'belum_dikonfirmasi' || empty($this->status_konfirmasi_dapodik));
    }

    /**
     * Memeriksa apakah murid pindahan sudah terkonfirmasi kelasnya di Dapodik.
     */
    public function getIsPindahanTerkonfirmasiAttribute(): bool
    {
        return $this->is_pindahan && $this->status_konfirmasi_dapodik === 'terkonfirmasi';
    }

    /**
     * Memeriksa apakah murid berada di tingkat awal program pendidikannya.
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
     * Menghasilkan label kategori masuk yang akurat berdasarkan status riwayat pendidikan dan konfirmasi Dapodik.
     */
    public function getLabelKategoriMasukAttribute(): string
    {
        if ($this->is_pindahan) {
            $tingkat = $this->tingkat_kelas ?? ($this->tingkat_kelas_pengajuan ?? '-');
            if ($this->is_pindahan_belum_dikonfirmasi) {
                return 'Pindahan Kelas '.$tingkat.' (Belum Terverifikasi Dapodik)';
            }

            if ($this->is_pindahan_terkonfirmasi) {
                return 'Pindahan Sah Kelas '.$tingkat.' (Terkonfirmasi Dapodik)';
            }

            return 'Pindahan Kelas '.$tingkat;
        }

        if ($this->is_tingkat_awal) {
            return 'Murid Baru (Tingkat Awal)';
        }

        return 'Murid Berjalan (Kelas '.($this->tingkat_kelas ?? '-').')';
    }

    /**
     * Menghasilkan deskripsi ringkas status masuk murid dan regulasi kelas Dapodik.
     */
    public function getDeskripsiKategoriMasukAttribute(): string
    {
        if ($this->is_pindahan) {
            $tingkat = $this->tingkat_kelas ?? ($this->tingkat_kelas_pengajuan ?? '-');

            if ($this->is_pindahan_belum_dikonfirmasi) {
                return 'Pindahan dari '.$this->pindahan_dari_sekolah.' di Kelas '.$tingkat.' (Sesuai Rombel - Menunggu verifikasi berkas mutasi ke Dapodik)';
            }

            if ($this->is_pindahan_terkonfirmasi) {
                $tgl = $this->tanggal_konfirmasi_dapodik ? $this->tanggal_konfirmasi_dapodik->translatedFormat('d F Y') : 'Sah';

                return 'Pindahan dari '.$this->pindahan_dari_sekolah.' (Terkonfirmasi Dapodik di Kelas '.$tingkat.' pada '.$tgl.')';
            }

            return 'Asal Sekolah: '.$this->pindahan_dari_sekolah;
        }

        if ($this->is_tingkat_awal) {
            return 'Mulai dari Tingkat Awal';
        }

        return 'Melanjutkan / Naik Tingkat di PKBM';
    }

    /**
     * Sanitasi pasfoto_url agar tidak terjadi duplikasi awalan 'storage/' (mencegah URL 403 Forbidden).
     */
    public function getPasfotoUrlAttribute(?string $value): ?string
    {
        if (empty($value)) {
            return null;
        }

        if (str_starts_with($value, 'storage/')) {
            return substr($value, 8);
        }

        return $value;
    }

    public function setPasfotoUrlAttribute(?string $value): void
    {
        if (! empty($value) && str_starts_with($value, 'storage/')) {
            $value = substr($value, 8);
        }

        $this->attributes['pasfoto_url'] = $value;
    }

    // ============================================================
    // KOMPATIBILITAS RETROAKTIF (status_murid, status_siswa & peserta_didik_id)
    // ============================================================
    public function getStatusMuridAttribute(): ?string
    {
        return $this->attributes['status_murid'] ?? ($this->attributes['status_siswa'] ?? ($this->attributes['status'] ?? 'aktif'));
    }

    public function setStatusMuridAttribute(?string $value): void
    {
        $this->attributes['status_murid'] = $value;
        $this->attributes['status_siswa'] = $value;
    }

    public function getStatusSiswaAttribute(): ?string
    {
        return $this->attributes['status_murid'] ?? ($this->attributes['status_siswa'] ?? ($this->attributes['status'] ?? 'aktif'));
    }

    public function setStatusSiswaAttribute(?string $value): void
    {
        $this->attributes['status_murid'] = $value;
        $this->attributes['status_siswa'] = $value;
    }

    public function getPesertaDidikIdAttribute(): ?int
    {
        return $this->id;
    }

    /**
     * SSOT nama kontak Orang Tua / Wali murid untuk Portal Tutor, Admin, dan Kesiswaan.
     */
    public function getNamaKontakWaliAttribute(): string
    {
        $nama = $this->relationLoaded('wali') ? $this->wali?->nama : null;
        if (! empty($nama)) {
            return (string) $nama;
        }

        foreach ([$this->nama_wali, $this->nama_ayah, $this->nama_ibu] as $kandidat) {
            if (! empty($kandidat)) {
                return (string) $kandidat;
            }
        }

        return 'Orang Tua / Wali';
    }

    /**
     * SSOT nomor telepon/WhatsApp Orang Tua / Wali murid (membaca kolom aktual tabel murid, bukan tabel pengguna).
     */
    public function getNomorWaWaliEfektifAttribute(): ?string
    {
        foreach ([
            $this->nomor_wa_orangtua,
            $this->telepon_wali,
            $this->telepon_ayah,
            $this->telepon_ibu,
            $this->nomor_wa,
        ] as $kandidat) {
            $bersih = trim((string) ($kandidat ?? ''));
            if ($bersih !== '') {
                return $bersih;
            }
        }

        return null;
    }

    /**
     * Format nomor WhatsApp internasional (62xxx) siap dipakai pada tautan wa.me.
     */
    public function getNomorWaWaliInternasionalAttribute(): ?string
    {
        $nomor = $this->nomor_wa_wali_efektif;
        if (empty($nomor)) {
            return null;
        }

        $digit = preg_replace('/[^0-9]/', '', $nomor) ?? '';
        if ($digit === '') {
            return null;
        }

        if (str_starts_with($digit, '0')) {
            return '62'.substr($digit, 1);
        }

        if (str_starts_with($digit, '8')) {
            return '62'.$digit;
        }

        return $digit;
    }

}
