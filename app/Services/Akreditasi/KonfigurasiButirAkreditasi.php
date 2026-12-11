<?php

declare(strict_types=1);

namespace App\Services\Akreditasi;

use InvalidArgumentException;

/**
 * Konfigurasi terpusat (Single Source of Truth) untuk 72 butir Akreditasi BAN-PDM SIMPIKAT.
 * Memisahkan secara tegas 40 butir yang memerlukan unggahan bukti fisik (file upload)
 * dan 32 butir yang diverifikasi otomatis dari data operasional sistem.
 */
final class KonfigurasiButirAkreditasi
{
    public const CACHE_KEY_STATUS = 'akreditasi_status_komprehensif';

    /**
     * Profil format berkas terstandarisasi untuk butir berbasis unggahan bukti fisik.
     *
     * @var array<string, array{label: string, accept: string, mimes_laravel: string, max_size_mb: int, hint: string}>
     */
    private const PROFIL_FORMAT = [
        'dokumen_legal' => [
            'label' => 'Dokumen Legal & Scan Resmi',
            'accept' => '.pdf,.jpg,.jpeg,.png,.webp,application/pdf,image/jpeg,image/png,image/webp',
            'mimes_laravel' => 'pdf,jpg,jpeg,png,webp',
            'max_size_mb' => 10,
            'hint' => 'Format: PDF, JPG, PNG, WebP (Maks. 10MB)',
        ],
        'dokumen_akademik' => [
            'label' => 'Dokumen Akademik & Perencanaan',
            'accept' => '.pdf,.doc,.docx,.xls,.xlsx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'mimes_laravel' => 'pdf,doc,docx,xls,xlsx',
            'max_size_mb' => 10,
            'hint' => 'Format: PDF, DOC, DOCX, XLS, XLSX (Maks. 10MB)',
        ],
        'dokumen_keuangan' => [
            'label' => 'Dokumen Anggaran & LPJ BOSP',
            'accept' => '.pdf,.xls,.xlsx,.doc,.docx,.jpg,.jpeg,.png,.webp,application/pdf,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,image/jpeg,image/png,image/webp',
            'mimes_laravel' => 'pdf,xls,xlsx,doc,docx,jpg,jpeg,png,webp',
            'max_size_mb' => 10,
            'hint' => 'Format: PDF, XLS, XLSX, DOC, DOCX, JPG, PNG, WebP (Maks. 10MB)',
        ],
        'foto_atau_dokumen' => [
            'label' => 'Foto Dokumentasi & Berkas Pendukung',
            'accept' => '.jpg,.jpeg,.png,.webp,.pdf,.doc,.docx,image/jpeg,image/png,image/webp,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'mimes_laravel' => 'jpg,jpeg,png,webp,pdf,doc,docx',
            'max_size_mb' => 10,
            'hint' => 'Format: JPG, PNG, WebP, PDF, DOC, DOCX (Maks. 10MB)',
        ],
    ];

    /**
     * Peta rentang nomor butir ke masing-masing 8 Standar Nasional Pendidikan (SNP).
     *
     * @var array<int, array{0: int, 1: int}>
     */
    private const RENTANG_STANDAR = [
        1 => [1, 2],
        2 => [3, 10],
        3 => [11, 17],
        4 => [18, 23],
        5 => [24, 29],
        6 => [30, 57],
        7 => [58, 62],
        8 => [63, 72],
    ];

    /**
     * Definisi 40 butir yang memerlukan unggahan bukti fisik (file upload).
     *
     * @var array<int, array{profil: string, contoh_bukti: string}>
     */
    private const BUTIR_UPLOAD = [
        // Standar 1 - SKL (2 butir)
        1 => [
            'profil' => 'dokumen_legal',
            'contoh_bukti' => 'SK/Naskah Rumusan SKL Paket A, Paket B, dan Paket C yang disahkan Kepala PKBM.',
        ],
        2 => [
            'profil' => 'dokumen_akademik',
            'contoh_bukti' => 'Dokumen pemetaan Capaian Pembelajaran (CP) Kurikulum Merdeka Fase A s.d. F.',
        ],

        // Standar 2 - Isi (4 butir)
        4 => [
            'profil' => 'dokumen_legal',
            'contoh_bukti' => 'SK/Surat Keterangan Desa Binaan atau peta wilayah layanan pendidikan kesetaraan.',
        ],
        5 => [
            'profil' => 'dokumen_akademik',
            'contoh_bukti' => 'Dokumen KOSP / Struktur Kurikulum Merdeka Paket A, Paket B, dan Paket C yang disahkan.',
        ],
        7 => [
            'profil' => 'dokumen_legal',
            'contoh_bukti' => 'Berita Acara Rapat Peninjauan/Revisi Kurikulum, notulen, dan daftar hadir tim.',
        ],
        10 => [
            'profil' => 'dokumen_akademik',
            'contoh_bukti' => 'Dokumen Kalender Pendidikan Tahunan PKBM yang ditandatangani Kepala PKBM.',
        ],

        // Standar 3 - Proses (3 butir)
        11 => [
            'profil' => 'dokumen_akademik',
            'contoh_bukti' => 'Berkas Silabus / Alur Tujuan Pembelajaran (ATP) mata pelajaran kesetaraan.',
        ],
        12 => [
            'profil' => 'dokumen_akademik',
            'contoh_bukti' => 'Dokumen Modul Ajar / RPP Kurikulum Merdeka untuk Paket A, Paket B, dan Paket C.',
        ],
        13 => [
            'profil' => 'dokumen_legal',
            'contoh_bukti' => 'Lembar validasi/pengesahan Modul Ajar atau RPP oleh Kepala PKBM dan tutor penyusun.',
        ],

        // Standar 4 - PTK (4 butir)
        18 => [
            'profil' => 'dokumen_legal',
            'contoh_bukti' => 'Bundel scan Ijazah terakhir (S1/D4) para pendidik/tutor aktif PKBM.',
        ],
        19 => [
            'profil' => 'dokumen_legal',
            'contoh_bukti' => 'Scan Sertifikat Pendidik, diklat tutor kesetaraan, atau workshop peningkatan kompetensi.',
        ],
        21 => [
            'profil' => 'dokumen_legal',
            'contoh_bukti' => 'Scan Ijazah terakhir tenaga kependidikan (Admin Tata Usaha / Operator).',
        ],
        22 => [
            'profil' => 'dokumen_legal',
            'contoh_bukti' => 'Scan sertifikat pelatihan/bimtek Dapodik atau administrasi PKBM bagi tendik.',
        ],

        // Standar 5 - Sarpras (5 butir)
        24 => [
            'profil' => 'foto_atau_dokumen',
            'contoh_bukti' => 'Foto peralatan belajar umum (meja, kursi, papan tulis, proyektor) dan daftar inventaris.',
        ],
        25 => [
            'profil' => 'foto_atau_dokumen',
            'contoh_bukti' => 'Sampel modul ajar digital atau foto koleksi rak bahan ajar Paket A, B, dan C.',
        ],
        27 => [
            'profil' => 'foto_atau_dokumen',
            'contoh_bukti' => 'Foto perangkat komputer/laptop, jaringan internet, dan fasilitas praktik ANBK/Lab IT.',
        ],
        28 => [
            'profil' => 'foto_atau_dokumen',
            'contoh_bukti' => 'Denah tata ruang gedung serta foto ruang kelas, ruang tutor, TU, dan lab komputer.',
        ],
        29 => [
            'profil' => 'dokumen_legal',
            'contoh_bukti' => 'Scan Sertifikat Hak Milik (SHM), akta sewa, atau surat perjanjian pinjam pakai gedung.',
        ],

        // Standar 6 - Pengelolaan (13 butir)
        30 => [
            'profil' => 'dokumen_legal',
            'contoh_bukti' => 'CV resmi, scan Ijazah terakhir, dan SK Pengangkatan Kepala PKBM dari Yayasan.',
        ],
        31 => [
            'profil' => 'dokumen_legal',
            'contoh_bukti' => 'Scan sertifikat diklat kepemimpinan atau pelatihan manajerial pimpinan PKBM.',
        ],
        33 => [
            'profil' => 'dokumen_legal',
            'contoh_bukti' => 'Scan SK Pengurus Forum Masyarakat beserta berita acara musyawarah pemilihan.',
        ],
        38 => [
            'profil' => 'dokumen_akademik',
            'contoh_bukti' => 'Dokumen resmi Rencana Strategis (Renstra / RKJM 5 Tahun) yang telah disahkan.',
        ],
        39 => [
            'profil' => 'dokumen_akademik',
            'contoh_bukti' => 'Dokumen resmi Rencana Kerja Tahunan (RKT) tahun ajaran berjalan.',
        ],
        41 => [
            'profil' => 'foto_atau_dokumen',
            'contoh_bukti' => 'Instrumen angket survei IKBM, rekap hasil responden, dan foto kegiatan survei.',
        ],
        44 => [
            'profil' => 'foto_atau_dokumen',
            'contoh_bukti' => 'Foto fisik papan nama lembaga (memuat NPSN) dan scan SK Izin Operasional PKBM.',
        ],
        45 => [
            'profil' => 'foto_atau_dokumen',
            'contoh_bukti' => 'Bagan Struktur Organisasi resmi lembaga beserta SK penetapan pengurus PKBM.',
        ],
        47 => [
            'profil' => 'dokumen_legal',
            'contoh_bukti' => 'Scan naskah MoU atau Perjanjian Kerja Sama (PKS) aktif bersama instansi/mitra.',
        ],
        51 => [
            'profil' => 'dokumen_akademik',
            'contoh_bukti' => 'SK Tim Penjaminan Mutu Internal (TPMI) dan dokumen instrumen/rubrik Monev.',
        ],
        52 => [
            'profil' => 'dokumen_akademik',
            'contoh_bukti' => 'Dokumen Laporan Hasil Monev pembelajaran dan manajemen yang disahkan Kepala PKBM.',
        ],
        56 => [
            'profil' => 'dokumen_keuangan',
            'contoh_bukti' => 'Bundel resmi LPJ BOSP Kesetaraan beserta lampiran bukti pengeluaran sah.',
        ],
        57 => [
            'profil' => 'dokumen_legal',
            'contoh_bukti' => 'Scan lembar pengesahan atau tanda terima penyampaian LPJ BOSP dari Dinas Pendidikan.',
        ],

        // Standar 7 - Pembiayaan (2 butir)
        60 => [
            'profil' => 'dokumen_keuangan',
            'contoh_bukti' => 'Dokumen resmi RKAS / RAPB BOSP Kesetaraan yang telah disetujui dan disahkan.',
        ],
        61 => [
            'profil' => 'dokumen_legal',
            'contoh_bukti' => 'Scan SK Penetapan Bendahara / Staf Administrasi Keuangan lembaga PKBM.',
        ],

        // Standar 8 - Penilaian (7 butir)
        63 => [
            'profil' => 'dokumen_akademik',
            'contoh_bukti' => 'SK Penetapan KKM/KKTP dan dokumen Pedoman Penilaian Kurikulum Merdeka.',
        ],
        65 => [
            'profil' => 'foto_atau_dokumen',
            'contoh_bukti' => 'Berita Acara pelaksanaan ANBK/UPK, daftar hadir peserta, dan foto dokumentasi.',
        ],
        66 => [
            'profil' => 'dokumen_legal',
            'contoh_bukti' => 'Scan SK Kelulusan Murid dan Berita Acara Rapat Dewan Tutor tentang kelulusan.',
        ],
        69 => [
            'profil' => 'dokumen_legal',
            'contoh_bukti' => 'Scan piagam atau sertifikat penghargaan/prestasi pendidik/tutor.',
        ],
        70 => [
            'profil' => 'dokumen_legal',
            'contoh_bukti' => 'Scan piagam atau sertifikat prestasi murid Paket A, Paket B, atau Paket C.',
        ],
        71 => [
            'profil' => 'dokumen_legal',
            'contoh_bukti' => 'Scan piagam atau sertifikat penghargaan tenaga kependidikan (tendik).',
        ],
        72 => [
            'profil' => 'dokumen_legal',
            'contoh_bukti' => 'Scan Sertifikat Akreditasi sebelumnya atau Piagam Penghargaan Lembaga PKBM.',
        ],
    ];

    /**
     * Definisi 32 butir yang diverifikasi otomatis dari data operasional sistem SIMPIKAT.
     *
     * @var array<int, string>
     */
    private const BUTIR_OTOMATIS = [
        3 => 'Dihitung otomatis dari jumlah jenjang aktif Paket A, Paket B, dan Paket C di modul Kurikulum.',
        6 => 'Terverifikasi dari pencatatan regulasi acuan (Permendikbudristek No. 12 Tahun 2024) di modul Kurikulum.',
        8 => 'Terverifikasi dari alokasi jam tatap muka, tutorial, dan mandiri pada data Struktur Kurikulum.',
        9 => 'Dihitung otomatis dari persentase proporsi jam teori dan praktik di modul Kurikulum.',
        14 => 'Terverifikasi dari pengaturan pola kelas pada data Rombongan Belajar (Rombel).',
        15 => 'Terverifikasi dari isian metode pembelajaran interaktif pada data Modul Ajar / RPP.',
        16 => 'Dihitung otomatis dari rekap kehadiran murid pada Buku Induk dan Rapor Akademik.',
        17 => 'Dihitung otomatis dari catatan kehadiran pendidik pada modul Presensi Pendidik.',
        20 => 'Dihitung otomatis dari masa pengalaman mengajar pendidik pada modul SDM & Pengguna.',
        23 => 'Dihitung otomatis dari catatan masa kerja tenaga kependidikan pada modul SDM & Pengguna.',
        26 => 'Dihitung otomatis dari jumlah katalog buku dan modul teks (minimal 5 judul) di modul Sarpras.',
        32 => 'Terverifikasi dari data kepengurusan aktif pada modul Forum Masyarakat.',
        34 => 'Terverifikasi otomatis dari teks Visi Lembaga yang dipublikasikan di Pengaturan CMS.',
        35 => 'Terverifikasi otomatis dari poin Misi Lembaga yang dipublikasikan di Pengaturan CMS.',
        36 => 'Terverifikasi otomatis dari rumusan Tujuan Lembaga yang dipublikasikan di Pengaturan CMS.',
        37 => 'Terverifikasi dari pemetaan kesesuaian desa binaan terhadap visi-misi di modul Kurikulum.',
        40 => 'Terverifikasi dari proyeksi rencana kerja jangka menengah dan laporan modul Keuangan.',
        42 => 'Terverifikasi dari pemetaan pemanfaatan hasil survei IKBM ke program kesetaraan.',
        43 => 'Dihitung otomatis dari jumlah partisipasi warga masyarakat pada data survei IKBM.',
        46 => 'Terverifikasi dari isian uraian tugas (tupoksi) pada modul Struktur Organisasi.',
        48 => 'Terverifikasi dari matriks jadwal kegiatan rutin pembelajaran di modul Pengelolaan.',
        49 => 'Dihitung otomatis dari jumlah Rombongan Belajar (Rombel) aktif pada modul Akademik.',
        50 => 'Terverifikasi otomatis dari kesinambungan periode aktif pada data Tahun Ajaran.',
        53 => 'Terverifikasi dari pencatatan metode dan pendekatan audit di modul Monev Internal.',
        54 => 'Terverifikasi dari pencatatan rekomendasi dan tindak lanjut di modul Monev Internal.',
        55 => 'Dihasilkan otomatis dari jurnal transaksi dan laporan keuangan periodik SIMPIKAT.',
        58 => 'Terverifikasi otomatis dari pencatatan sumber dana BOSP/APBD di modul Keuangan.',
        59 => 'Dihitung otomatis dari keragaman minimal 2 sumber penerimaan dana di modul Keuangan.',
        62 => 'Dihasilkan otomatis dari Buku Kas Umum (BKU) dan rekonsiliasi saldo harian SIMPIKAT.',
        64 => 'Terverifikasi otomatis dari rekap nilai formatif dan sumatif murid di modul Penilaian.',
        67 => 'Dihasilkan otomatis dari penerbitan e-Rapor cetak A4 pada modul Rapor Akademik.',
        68 => 'Terverifikasi otomatis dari data murid berstatus lulus di Buku Induk dan tracer alumni.',
    ];

    /**
     * Kembalikan peta lengkap seluruh 72 butir (1..72) beserta konfigurasi upload/otomatis.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function semua(): array
    {
        $hasil = [];

        for ($butir = 1; $butir <= 72; $butir++) {
            $hasil[$butir] = self::untukButir($butir);
        }

        return $hasil;
    }

    /**
     * Kembalikan konfigurasi spesifik untuk satu nomor butir (1..72).
     *
     * @return array<string, mixed>
     */
    public static function untukButir(int $butir): array
    {
        if ($butir < 1 || $butir > 72) {
            throw new InvalidArgumentException("Nomor butir akreditasi tidak valid: {$butir}. Rentang valid adalah 1 sampai 72.");
        }

        $standar = self::standarUntukButir($butir);

        if (isset(self::BUTIR_UPLOAD[$butir])) {
            $def = self::BUTIR_UPLOAD[$butir];
            $profil = self::PROFIL_FORMAT[$def['profil']];

            return [
                'butir' => $butir,
                'standar' => $standar,
                'perlu_upload' => true,
                'profil_format' => $def['profil'],
                'label_profil' => $profil['label'],
                'contoh_bukti' => $def['contoh_bukti'],
                'sumber_otomatis' => null,
                'accept' => $profil['accept'],
                'hint' => $profil['hint'],
                'mimes_laravel' => $profil['mimes_laravel'],
                'max_size_mb' => $profil['max_size_mb'],
            ];
        }

        return [
            'butir' => $butir,
            'standar' => $standar,
            'perlu_upload' => false,
            'profil_format' => null,
            'label_profil' => null,
            'contoh_bukti' => null,
            'sumber_otomatis' => self::BUTIR_OTOMATIS[$butir] ?? 'Diverifikasi otomatis dari basis data operasional SIMPIKAT.',
            'accept' => null,
            'hint' => null,
            'mimes_laravel' => null,
            'max_size_mb' => 0,
        ];
    }

    /**
     * Periksa apakah nomor butir termasuk kategori yang memerlukan unggahan bukti fisik.
     */
    public static function bolehUpload(int $butir): bool
    {
        return isset(self::BUTIR_UPLOAD[$butir]);
    }

    /**
     * Tentukan nomor Standar Nasional Pendidikan (1..8) untuk suatu nomor butir (1..72).
     */
    public static function standarUntukButir(int $butir): int
    {
        foreach (self::RENTANG_STANDAR as $standar => [$awal, $akhir]) {
            if ($butir >= $awal && $butir <= $akhir) {
                return $standar;
            }
        }

        throw new InvalidArgumentException("Nomor butir akreditasi di luar rentang 1..72: {$butir}");
    }

    /**
     * Daftar 40 nomor butir yang memerlukan unggahan file bukti fisik.
     *
     * @return list<int>
     */
    public static function daftarButirUpload(): array
    {
        $daftar = array_keys(self::BUTIR_UPLOAD);
        sort($daftar);

        return $daftar;
    }

    /**
     * Daftar 32 nomor butir yang diverifikasi otomatis dari data sistem.
     *
     * @return list<int>
     */
    public static function daftarButirOtomatis(): array
    {
        $daftar = array_keys(self::BUTIR_OTOMATIS);
        sort($daftar);

        return $daftar;
    }

    /**
     * Ringkasan jumlah butir per standar (total, upload, otomatis).
     *
     * @return array<int, array{total: int, upload: int, otomatis: int}>
     */
    public static function ringkasanPerStandar(): array
    {
        $ringkasan = [];

        foreach (self::RENTANG_STANDAR as $standar => [$awal, $akhir]) {
            $upload = 0;
            $otomatis = 0;
            for ($b = $awal; $b <= $akhir; $b++) {
                if (self::bolehUpload($b)) {
                    $upload++;
                } else {
                    $otomatis++;
                }
            }
            $ringkasan[$standar] = [
                'total' => $akhir - $awal + 1,
                'upload' => $upload,
                'otomatis' => $otomatis,
            ];
        }

        return $ringkasan;
    }
}
