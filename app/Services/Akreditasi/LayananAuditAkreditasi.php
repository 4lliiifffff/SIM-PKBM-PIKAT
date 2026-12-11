<?php

declare(strict_types=1);

namespace App\Services\Akreditasi;

use App\Models\AkunKeuangan;
use App\Models\BahanAjar;
use App\Models\BospBundelTahunan;
use App\Models\BospLampiranPdf;
use App\Models\DesaBinaan;
use App\Models\DokumenAkreditasi;
use App\Models\ForumMasyarakat;
use App\Models\IdentifikasiKebutuhanBelajar;
use App\Models\InventarisPeralatan;
use App\Models\JadwalKegiatan;
use App\Models\JurnalTransaksi;
use App\Models\KalenderPendidikan;
use App\Models\KeikutsertaanUjianNasional;
use App\Models\KepemilikanGedung;
use App\Models\KeuanganTransaksiKas;
use App\Models\KurikulumProgram;
use App\Models\MataPelajaran;
use App\Models\MitraKerjasama;
use App\Models\MonevInternal;
use App\Models\Murid;
use App\Models\NilaiAkademik;
use App\Models\Pengguna;
use App\Models\Penghargaan;
use App\Models\PresensiPendidik;
use App\Models\ProfilPimpinan;
use App\Models\ProgramPendidikan;
use App\Models\RaporAkademik;
use App\Models\RencanaKerja;
use App\Models\RencanaPembelajaran;
use App\Models\Rombel;
use App\Models\Ruangan;
use App\Models\Silabus;
use App\Models\StrukturOrganisasi;
use App\Models\SumberDana;
use App\Models\TahunAjaran;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

/**
 * Single Source of Truth (SSOT) kalkulasi kesiapan 8 Standar / 72 Butir Akreditasi BAN-PDM.
 * Digunakan seragam oleh Portal Administrator, Kepala Sekolah, dan Asesor Akreditasi (Read-Only)
 * agar angka kepatuhan, daftar butir belum lengkap, dan tautan bukti 100% konsisten dan objektif.
 */
class LayananAuditAkreditasi
{
    public const LABEL_STANDAR = [
        1 => 'Standar Kompetensi Lulusan',
        2 => 'Standar Isi',
        3 => 'Standar Proses',
        4 => 'Pendidik & Tenaga Kependidikan',
        5 => 'Sarana & Prasarana',
        6 => 'Standar Pengelolaan',
        7 => 'Standar Pembiayaan',
        8 => 'Standar Penilaian',
    ];

    public const BUTIR_LABEL = [
        1 => 'Rumusan SKL Program Utama',
        2 => 'Capaian Pembelajaran (CP) Kurikulum Merdeka Paket A, B, C',
        3 => 'Jenis Program Layanan',
        4 => 'Desa Binaan Lembaga',
        5 => 'Struktur Kurikulum Program',
        6 => 'Acuan Regulasi Kurikulum',
        7 => 'Peninjauan Kurikulum Berkala',
        8 => 'Alokasi Jam Belajar',
        9 => 'Proporsi Jam Teori vs Praktik',
        10 => 'Kalender Pendidikan Tahunan',
        11 => 'Silabus Mata Pelajaran',
        12 => 'Modul Ajar / RPP Per Program',
        13 => 'Penyusunan RPP oleh Tutor',
        14 => 'Pola Pengelolaan Kelas & Rombel',
        15 => 'Metode Pembelajaran Interaktif',
        16 => 'Kehadiran Rata-rata Murid',
        17 => 'Kehadiran Rata-rata Pendidik',
        18 => 'Kualifikasi Akademik Pendidik',
        19 => 'Sertifikasi & Diklat Pendidik',
        20 => 'Pengalaman Mengajar Pendidik',
        21 => 'Kualifikasi Akademik Tendik',
        22 => 'Pelatihan & Diklat Tendik',
        23 => 'Pengalaman Kerja Tendik',
        24 => 'Peralatan Pembelajaran Umum',
        25 => 'Ketersediaan Bahan Ajar & Modul',
        26 => 'Daftar Judul Buku/Modul Teks',
        27 => 'Peralatan Praktik Belajar & Lab IT Kesetaraan',
        28 => 'Jenis & Luas Ruangan Belajar/Lab',
        29 => 'Status Kepemilikan Gedung (SHM/Sewa)',
        30 => 'Latar Belakang & Profil Pimpinan',
        31 => 'Diklat Kepemimpinan Pimpinan',
        32 => 'Forum Konsultasi Masyarakat',
        33 => 'SK Pemilihan Kepengurusan Forum',
        34 => 'Rumusan Visi Lembaga',
        35 => 'Rumusan Misi Lembaga',
        36 => 'Rumusan Tujuan Lembaga',
        37 => 'Kesesuaian Desa Binaan dengan Visi-Misi',
        38 => 'Rencana Strategis (Renstra 5 Tahun)',
        39 => 'Rencana Kerja Tahunan (RKT)',
        40 => 'Rencana Pengembangan Anggaran & Dana',
        41 => 'Pelaksanaan Survei IKBM',
        42 => 'Pemanfaatan Hasil Survei IKBM',
        43 => 'Keterlibatan Masyarakat dalam Program',
        44 => 'Papan Nama & Identitas Lembaga',
        45 => 'Struktur Organisasi PKBM',
        46 => 'Uraian Tugas & Tupoksi PTK',
        47 => 'Kerjasama Kemitraan (MoU/DUDI)',
        48 => 'Jadwal Kegiatan Rutin Pembelajaran',
        49 => 'Jumlah Rombongan Belajar',
        50 => 'Kesinambungan Program & Tahun Ajaran',
        51 => 'Instrumen Monev Internal (TPMI)',
        52 => 'Laporan Hasil Monev Internal',
        53 => 'Metode & Teknis Monev',
        54 => 'Laporan Rekomendasi & Tindak Lanjut',
        55 => 'Laporan Keuangan Periodik',
        56 => 'Dokumen Bukti LPJ BOSP Kesetaraan',
        57 => 'Pengesahan Laporan oleh Dinas/Pihak Terkait',
        58 => 'Sumber Dana Pemerintah (BOSP/APBD)',
        59 => 'Sumber Dana Swadana, Iuran & CSR',
        60 => 'Rencana Alokasi Anggaran Pendidikan (RKAS)',
        61 => 'Tenaga Administrasi / Kasir Keuangan',
        62 => 'Buku Kas Umum & Rekonsiliasi Saldo',
        63 => 'Pedoman Penilaian & Standar KKM',
        64 => 'Penilaian Formatif, Tugas, UTS & UAS',
        65 => 'Keikutsertaan Ujian Nasional / UPK / ANBK',
        66 => 'Evaluasi Akhir Kelulusan Murid',
        67 => 'Rapor Hasil Belajar Murid',
        68 => 'Data Dokumentasi & Tracer Alumni/Lulusan',
        69 => 'Penghargaan / Prestasi Pendidik',
        70 => 'Penghargaan / Prestasi Murid',
        71 => 'Penghargaan / Prestasi Tendik',
        72 => 'Penghargaan / Prestasi Lembaga PKBM',
    ];

    public const SYARAT_BUTIR = [
        1 => 'Belum ada rumusan SKL pada tabel Program Pendidikan (Paket A, B, atau C).',
        2 => 'Belum ada pengisian Capaian Pembelajaran (CP) Kurikulum Merdeka Fase A s.d. F.',
        3 => 'Jumlah program kesetaraan terdaftar kurang dari 3 jenjang (Paket A, B, dan C).',
        4 => 'Belum ada data desa atau komunitas binaan pada modul kurikulum.',
        5 => 'Belum ada penetapan data struktur kurikulum program kesetaraan.',
        6 => 'Belum mencantumkan nomor regulasi acuan resmi (Permendikbudristek No. 12 Tahun 2024).',
        7 => 'Belum ada pencatatan tanggal peninjauan atau revisi kurikulum berkala.',
        8 => 'Belum ada alokasi jam belajar tatap muka, tutorial, dan mandiri.',
        9 => 'Belum ada penetapan proporsi jam teori dan praktik pada kurikulum.',
        10 => 'Belum ada kalender pendidikan resmi lembaga pada tahun ajaran aktif.',
        11 => 'Belum ada data atau dokumen silabus mata pelajaran kesetaraan.',
        12 => 'Belum ada dokumen Modul Ajar / RPP Kurikulum Merdeka yang tercatat.',
        13 => 'Kesesuaian RPP dengan standar kompetensi lulusan belum diverifikasi.',
        14 => 'Belum ada pengaturan pola kelas pada rombongan belajar.',
        15 => 'Belum ada pengisian metode pembelajaran interaktif pada rencana pembelajaran.',
        16 => 'Belum ada rekapitulasi data kehadiran murid pada rapor akademik.',
        17 => 'Belum ada data presensi kehadiran pendidik atau tutor.',
        18 => 'Belum ada pendidik (tutor) dengan kualifikasi pendidikan minimal S1/D4.',
        19 => 'Belum ada pendidik (tutor) dengan catatan riwayat sertifikasi pendidik/profesi.',
        20 => 'Belum ada pendidik (tutor) dengan rekam jejak pengalaman mengajar yang tercatat.',
        21 => 'Belum ada tenaga kependidikan (Admin/Kepala Sekolah) dengan kualifikasi pendidikan tercatat.',
        22 => 'Belum ada tenaga kependidikan dengan riwayat pelatihan atau diklat.',
        23 => 'Belum ada tenaga kependidikan dengan catatan masa kerja/pengalaman.',
        24 => 'Belum ada inventaris peralatan media pembelajaran umum yang tercatat.',
        25 => 'Belum ada data modul atau bahan ajar kesetaraan di sistem.',
        26 => 'Jumlah judul modul teks / bahan ajar terdaftar masih kurang dari 5 judul.',
        27 => 'Belum ada inventaris peralatan praktik belajar atau laboratorium komputer.',
        28 => 'Belum ada pencatatan ruang belajar, ruang tutor, atau lab komputer.',
        29 => 'Belum ada dokumen bukti kepemilikan gedung (SHM, sewa, atau pinjam pakai).',
        30 => 'Belum ada biodata profil kepala atau pimpinan PKBM.',
        31 => 'Belum ada catatan riwayat diklat kepemimpinan atau manajerial pimpinan.',
        32 => 'Belum ada data kepengurusan forum atau komite masyarakat.',
        33 => 'Belum ada dokumen SK kepengurusan forum komite masyarakat.',
        34 => 'Teks visi lembaga belum diisi pada modul Pengaturan CMS.',
        35 => 'Poin misi lembaga belum diisi pada modul Pengaturan CMS.',
        36 => 'Rumusan tujuan lembaga belum diisi pada modul Pengaturan CMS.',
        37 => 'Keterkaitan program desa binaan dengan visi misi belum dirumuskan.',
        38 => 'Ringkasan Rencana Strategis (Renstra 5 tahun) belum dicatat di sistem.',
        39 => 'Belum ada Rencana Kerja Tahunan (RKT) yang diinput.',
        40 => 'Belum ada Rencana Kerja Jangka Menengah (RKJM 4-5 tahun).',
        41 => 'Belum ada data instrumen survei Identifikasi Kebutuhan Belajar Masyarakat (IKBM).',
        42 => 'Keterkaitan hasil survei IKBM dengan program layanan belum dipetakan.',
        43 => 'Belum ada pencatatan jumlah partisipasi masyarakat dalam program.',
        44 => 'Belum ada berkas bukti fisik foto papan nama lembaga (memuat NPSN) dan SK Izin Operasional.',
        45 => 'Belum ada bagan struktur organisasi lembaga PKBM.',
        46 => 'Uraian tugas pokok dan fungsi (tupoksi) personel belum dilengkapi.',
        47 => 'Belum ada naskah perjanjian kerja sama kemitraan (MoU dengan DUDI/instansi).',
        48 => 'Belum ada jadwal matriks kegiatan rutin pembelajaran lembaga.',
        49 => 'Belum ada data rombongan belajar (rombel) yang tercatat.',
        50 => 'Belum ada data tahun ajaran aktif yang ditetapkan.',
        51 => 'Belum ada instrumen monitoring dan evaluasi (Monev) internal lembaga.',
        52 => 'Belum ada laporan hasil monev pembelajaran dan manajemen.',
        53 => 'Belum ada metode atau pendekatan audit monev internal yang dicatat.',
        54 => 'Belum ada matriks rekomendasi dan tindak lanjut hasil monev.',
        55 => 'Belum ada pencatatan laporan keuangan periodik atau jurnal pembukuan.',
        56 => 'Belum ada berkas bundel laporan pertanggungjawaban dana BOSP kesetaraan.',
        57 => 'Belum ada bukti pengesahan atau tanda terima LPJ BOSP oleh dinas terkait.',
        58 => 'Belum ada pencatatan sumber dana pemerintah (BOSP atau APBD).',
        59 => 'Sumber dana penerimaan belum bervariasi (minimal 2 sumber penerimaan).',
        60 => 'Belum ada dokumen Rencana Kegiatan dan Anggaran Satuan (RKAS BOSP).',
        61 => 'Belum ada penetapan staf administrasi keuangan atau bendahara.',
        62 => 'Buku Kas Umum belum mencatat transaksi kas masuk atau kas keluar.',
        63 => 'Belum ada pedoman kriteria KKM atau KKTP mata pelajaran.',
        64 => 'Belum ada rekapitulasi nilai akademik formatif dan sumatif murid.',
        65 => 'Belum ada data keikutsertaan murid dalam Asesmen Nasional (ANBK) atau UPK.',
        66 => 'Belum ada keputusan rapat evaluasi kelulusan pada buku rapor.',
        67 => 'Belum ada penerbitan e-rapor murid.',
        68 => 'Belum ada rekam jejak lulusan atau alumni berstatus lulus.',
        69 => 'Belum ada pencatatan piagam atau prestasi pendidik/tutor.',
        70 => 'Belum ada pencatatan piagam atau prestasi murid.',
        71 => 'Belum ada rekam penghargaan dedikasi tenaga kependidikan/tendik.',
        72 => 'Belum ada piagam penghargaan atau sertifikat akreditasi lembaga PKBM.',
    ];

    /**
     * Bersihkan cache status kesiapan akreditasi terpadu.
     */
    public static function bersihkanCache(): void
    {
        Cache::forget(KonfigurasiButirAkreditasi::CACHE_KEY_STATUS);
    }

    /**
     * Hitung status kesiapan 8 Standar / 72 Butir Akreditasi (SSOT tunggal untuk Admin, Kepala Sekolah, dan Asesor).
     *
     * @param  'admin'|'kepala_sekolah'|'asesor'  $konteksPeran
     */
    public function hitungStatus(bool $useCache = true, string $konteksPeran = 'admin'): array
    {
        $cacheKey = KonfigurasiButirAkreditasi::CACHE_KEY_STATUS;

        if ($useCache) {
            $cached = Cache::get($cacheKey);
            if (! is_array($cached) || array_key_exists('dokumenPerButir', $cached) || ! array_key_exists('konfigurasiButir', $cached) || ($cached['versi_ssot'] ?? 0) < 2) {
                if ($cached !== null) {
                    Cache::forget($cacheKey);
                }
                $cached = $this->kalkulasiInti();
                Cache::put($cacheKey, $cached, 180);
            }
            $hasil = $cached;
        } else {
            $hasil = $this->kalkulasiInti();
        }

        $subModulMap = $this->bangunPetaSubModul($konteksPeran);
        $hasil['subModulMap'] = $subModulMap;
        $hasil['butirBelumLengkap'] = array_map(static function (array $item) use ($subModulMap): array {
            $item['sub_modul'] = $subModulMap[$item['butir']] ?? null;

            return $item;
        }, $hasil['butirBelumLengkap']);
        $hasil['dokumenPerButir'] = DokumenAkreditasi::with('pengunggah')->get()->keyBy('butir_ke');

        return $hasil;
    }

    /**
     * Kalkulasi objektif status 72 butir dari data aktual basis data (bebas false-positive).
     */
    private function kalkulasiInti(): array
    {
        $visi = trim((string) setting('visi', ''));
        $misi = trim((string) setting('misi', ''));
        $tujuan = trim((string) setting('tujuan_lembaga', ''));
        $renstra = trim((string) setting('renstra_ringkasan', ''));

        $cekData = [
            // Standar 1 - SKL (Butir 1-2)
            1 => ProgramPendidikan::whereNotNull('skl')->where('skl', '!=', '')->exists(),
            2 => ProgramPendidikan::whereNotNull('capaian_pembelajaran')->where('capaian_pembelajaran', '!=', '')->exists(),

            // Standar 2 - Isi (Butir 3-10)
            3 => ProgramPendidikan::count() >= 3,
            4 => DesaBinaan::exists(),
            5 => KurikulumProgram::exists(),
            6 => KurikulumProgram::whereNotNull('acuan_regulasi')->where('acuan_regulasi', '!=', '')->exists(),
            7 => KurikulumProgram::whereNotNull('tanggal_revisi')->exists(),
            8 => KurikulumProgram::where('jam_tatap_muka', '>', 0)->exists(),
            9 => KurikulumProgram::where('persen_teori', '>', 0)->exists(),
            10 => KalenderPendidikan::exists(),

            // Standar 3 - Proses (Butir 11-17)
            11 => Silabus::exists(),
            12 => RencanaPembelajaran::exists(),
            13 => RencanaPembelajaran::whereNotNull('dokumen_url')->where('dokumen_url', '!=', '')->exists(),
            14 => Rombel::whereNotNull('pola_kelas')->where('pola_kelas', '!=', '')->exists(),
            15 => RencanaPembelajaran::whereNotNull('metode_pembelajaran')->exists(),
            16 => RaporAkademik::where('hadir', '>', 0)->exists(),
            17 => PresensiPendidik::exists(),

            // Standar 4 - PTK (Butir 18-23; mengecualikan akun Asesor)
            18 => Pengguna::where('peran', 'tutor')->whereIn('pendidikan_terakhir', ['D4', 'S1', 'S2', 'S3'])->exists(),
            19 => Pengguna::where('peran', 'tutor')->whereNotNull('riwayat_sertifikasi')->exists(),
            20 => Pengguna::where('peran', 'tutor')->where('pengalaman_tahun', '>', 0)->exists(),
            21 => Pengguna::whereIn('peran', ['admin', 'kepala_sekolah'])->whereNotNull('pendidikan_terakhir')->where('pendidikan_terakhir', '!=', '')->exists(),
            22 => Pengguna::whereIn('peran', ['admin', 'kepala_sekolah'])->whereNotNull('riwayat_diklat')->exists(),
            23 => Pengguna::whereIn('peran', ['admin', 'kepala_sekolah'])->where('pengalaman_tahun', '>', 0)->exists(),

            // Standar 5 - Sarpras (Butir 24-29)
            24 => InventarisPeralatan::where('jenis', 'pembelajaran')->exists(),
            25 => BahanAjar::exists(),
            26 => BahanAjar::count() >= 5,
            27 => InventarisPeralatan::where('jenis', 'praktik')->exists(),
            28 => Ruangan::exists(),
            29 => KepemilikanGedung::exists(),

            // Standar 6 - Pengelolaan (Butir 30-57)
            30 => ProfilPimpinan::exists(),
            31 => ProfilPimpinan::whereNotNull('riwayat_diklat')->exists(),
            32 => ForumMasyarakat::exists(),
            33 => ForumMasyarakat::whereNotNull('dokumen_sk_url')->where('dokumen_sk_url', '!=', '')->exists(),
            34 => $visi !== '',
            35 => $misi !== '',
            36 => $tujuan !== '',
            37 => DesaBinaan::whereNotNull('keterkaitan_visi_misi')->where('keterkaitan_visi_misi', '!=', '')->exists(),
            38 => $renstra !== '' || RencanaKerja::where('jenis', '5_tahun')->exists(),
            39 => RencanaKerja::where('jenis', 'tahunan')->exists(),
            40 => RencanaKerja::where('jenis', '5_tahun')->exists(),
            41 => IdentifikasiKebutuhanBelajar::exists(),
            42 => DB::table('ikbm_program')->exists() || IdentifikasiKebutuhanBelajar::whereNotNull('program_ditetapkan')->exists(),
            43 => IdentifikasiKebutuhanBelajar::where('jumlah_peserta_masyarakat', '>', 0)->exists(),
            44 => false, // Terpenuhi objektif saat bukti fisik foto papan nama & SK izin operasional diunggah di Butir 44
            45 => StrukturOrganisasi::exists(),
            46 => StrukturOrganisasi::whereNotNull('uraian_tugas')->where('uraian_tugas', '!=', '')->exists(),
            47 => MitraKerjasama::exists(),
            48 => JadwalKegiatan::exists(),
            49 => Rombel::exists(),
            50 => TahunAjaran::where('is_aktif', true)->exists() || TahunAjaran::exists(),
            51 => MonevInternal::exists(),
            52 => MonevInternal::whereNotNull('laporan_url')->where('laporan_url', '!=', '')->exists(),
            53 => MonevInternal::whereNotNull('metode')->where('metode', '!=', '')->exists(),
            54 => MonevInternal::whereNotNull('rekomendasi')->where('rekomendasi', '!=', '')->exists(),
            55 => JurnalTransaksi::exists() || KeuanganTransaksiKas::exists(),
            56 => BospBundelTahunan::exists() || BospLampiranPdf::exists(),
            57 => BospBundelTahunan::whereNotNull('file_bundel_pdf_path')->where('file_bundel_pdf_path', '!=', '')->exists(),

            // Standar 7 - Pembiayaan (Butir 58-62)
            58 => SumberDana::exists() || AkunKeuangan::where('kategori', 'pendapatan')->exists(),
            59 => SumberDana::count() >= 2 || AkunKeuangan::where('kode_akun', 'like', '4%')->count() >= 2,
            60 => SumberDana::whereNotNull('dokumen_url')->where('dokumen_url', '!=', '')->exists() || BospLampiranPdf::where('kategori_lampiran', 'rkas')->exists(),
            61 => Pengguna::whereIn('peran', ['admin', 'kepala_sekolah'])->where('status', 'aktif')->exists(),
            62 => KeuanganTransaksiKas::exists() || JurnalTransaksi::exists(),

            // Standar 8 - Penilaian (Butir 63-72)
            63 => MataPelajaran::where('kkm', '>', 0)->exists(),
            64 => NilaiAkademik::where(fn ($q) => $q->where('nilai_pengetahuan', '>', 0)->orWhere('nilai_keterampilan', '>', 0))->exists(),
            65 => KeikutsertaanUjianNasional::exists(),
            66 => RaporAkademik::whereNotNull('keputusan_akhir')->where('keputusan_akhir', '!=', '')->exists() || KeikutsertaanUjianNasional::exists(),
            67 => RaporAkademik::exists(),
            68 => Murid::where('status_murid', 'lulus')->exists() || KeikutsertaanUjianNasional::where('jumlah_lulus', '>', 0)->exists(),
            69 => Penghargaan::whereIn('penerima_tipe', ['pendidik', 'tutor'])->exists(),
            70 => Penghargaan::whereIn('penerima_tipe', ['peserta_didik', 'murid'])->exists(),
            71 => Penghargaan::where('penerima_tipe', 'tendik')->exists(),
            72 => Penghargaan::where('penerima_tipe', 'lembaga')->exists(),
        ];

        $pemetaanStandar = [
            1 => range(1, 2),
            2 => range(3, 10),
            3 => range(11, 17),
            4 => range(18, 23),
            5 => range(24, 29),
            6 => range(30, 57),
            7 => range(58, 62),
            8 => range(63, 72),
        ];

        $konfigurasiButir = KonfigurasiButirAkreditasi::semua();

        $dokumenAda = DokumenAkreditasi::where('status', 'ada')
            ->whereNotNull('file_url')
            ->where('file_url', '!=', '')
            ->pluck('butir_ke')
            ->map(static fn ($val): int => (int) $val)
            ->all();

        $progressStandar = [];
        foreach ($pemetaanStandar as $standar => $butirList) {
            $terpenuhi = 0;
            $jumlahUpload = 0;
            $jumlahOtomatis = 0;
            $uploadTerunggah = 0;
            $otomatisTerpenuhi = 0;

            foreach ($butirList as $butir) {
                $perluUpload = (bool) ($konfigurasiButir[$butir]['perlu_upload'] ?? false);
                $adaDokumen = in_array($butir, $dokumenAda, true);
                $dataSistemAda = (bool) ($cekData[$butir] ?? false);

                if ($perluUpload) {
                    $jumlahUpload++;
                    if ($adaDokumen) {
                        $uploadTerunggah++;
                    }
                } else {
                    $jumlahOtomatis++;
                    if ($dataSistemAda) {
                        $otomatisTerpenuhi++;
                    }
                }

                if ($dataSistemAda || $adaDokumen) {
                    $terpenuhi++;
                }
            }

            $total = count($butirList);
            $progressStandar[$standar] = [
                'label' => self::LABEL_STANDAR[$standar],
                'terpenuhi' => $terpenuhi,
                'total' => $total,
                'persen' => $total > 0 ? round($terpenuhi / $total * 100) : 0,
                'butir_list' => $butirList,
                'jumlah_upload' => $jumlahUpload,
                'jumlah_otomatis' => $jumlahOtomatis,
                'upload_terunggah' => $uploadTerunggah,
                'otomatis_terpenuhi' => $otomatisTerpenuhi,
            ];
        }

        $totalTerpenuhi = 0;
        $totalButirUpload = count(KonfigurasiButirAkreditasi::daftarButirUpload());
        $totalButirOtomatis = count(KonfigurasiButirAkreditasi::daftarButirOtomatis());
        $totalButirUploadTerunggah = 0;
        $totalButirOtomatisTerpenuhi = 0;
        $butirBelumLengkap = [];
        $totalButir = count($cekData);

        for ($b = 1; $b <= $totalButir; $b++) {
            $cfgButir = $konfigurasiButir[$b];
            $adaDokumen = in_array($b, $dokumenAda, true);
            $dataSistemAda = (bool) ($cekData[$b] ?? false);

            if ($cfgButir['perlu_upload'] && $adaDokumen) {
                $totalButirUploadTerunggah++;
            }
            if (! $cfgButir['perlu_upload'] && $dataSistemAda) {
                $totalButirOtomatisTerpenuhi++;
            }

            if ($dataSistemAda || $adaDokumen) {
                $totalTerpenuhi++;
            } else {
                $standarNo = (int) $cfgButir['standar'];
                $butirBelumLengkap[] = [
                    'butir' => $b,
                    'standar' => $standarNo,
                    'nama_standar' => self::LABEL_STANDAR[$standarNo],
                    'judul' => self::BUTIR_LABEL[$b] ?? "Butir {$b}",
                    'syarat' => self::SYARAT_BUTIR[$b] ?? 'Data operasional belum tercatat atau belum ada berkas bukti fisik terunggah.',
                    'sub_modul' => null,
                    'perlu_upload' => (bool) $cfgButir['perlu_upload'],
                    'label_profil' => $cfgButir['label_profil'],
                    'contoh_bukti' => $cfgButir['contoh_bukti'],
                    'sumber_otomatis' => $cfgButir['sumber_otomatis'],
                    'accept' => $cfgButir['accept'],
                    'hint' => $cfgButir['hint'],
                    'max_size_mb' => $cfgButir['max_size_mb'],
                ];
            }
        }

        return [
            'versi_ssot' => 2,
            'cekData' => $cekData,
            'pemetaanStandar' => $pemetaanStandar,
            'labelStandar' => self::LABEL_STANDAR,
            'progressStandar' => $progressStandar,
            'dokumenAda' => $dokumenAda,
            'konfigurasiButir' => $konfigurasiButir,
            'totalTerpenuhi' => $totalTerpenuhi,
            'totalBelumLengkap' => $totalButir - $totalTerpenuhi,
            'totalButir' => $totalButir,
            'totalButirUpload' => $totalButirUpload,
            'totalButirOtomatis' => $totalButirOtomatis,
            'totalButirUploadTerunggah' => $totalButirUploadTerunggah,
            'totalButirOtomatisTerpenuhi' => $totalButirOtomatisTerpenuhi,
            'butirBelumLengkap' => $butirBelumLengkap,
            'butirLabel' => self::BUTIR_LABEL,
            'syaratButir' => self::SYARAT_BUTIR,
        ];
    }

    /**
     * Bangun peta tautan sub-modul per butir secara role-aware agar tidak pernah memicu HTTP 403.
     *
     * @return array<int, array{nama: string, url: string, modul: string}>
     */
    public function bangunPetaSubModul(string $konteksPeran = 'admin'): array
    {
        if ($konteksPeran === 'asesor') {
            return $this->petaSubModulAsesor();
        }

        if ($konteksPeran === 'kepala_sekolah') {
            return $this->petaSubModulKepalaSekolah();
        }

        return $this->petaSubModulAdmin();
    }

    private function ruteAman(string $nama, array $params = []): string
    {
        return Route::has($nama) ? route($nama, $params) : '#';
    }

    private function petaSubModulAsesor(): array
    {
        $peta = [];
        for ($b = 1; $b <= 72; $b++) {
            $peta[$b] = match (true) {
                $b <= 2 => ['nama' => 'SKL & Capaian Pembelajaran', 'url' => $this->ruteAman('asesor.kurikulum', ['tab' => 'skl']), 'modul' => 'Standar 1 (SKL)'],
                $b === 4 || $b === 37 => ['nama' => 'Desa Binaan Lembaga', 'url' => $this->ruteAman('asesor.kurikulum', ['tab' => 'desa']), 'modul' => 'Kurikulum (Desa)'],
                $b <= 9 => ['nama' => 'Kurikulum & Regulasi', 'url' => $this->ruteAman('asesor.kurikulum', ['tab' => 'kurikulum']), 'modul' => 'Standar 2 (Isi)'],
                $b === 10 => ['nama' => 'Kalender Pendidikan', 'url' => $this->ruteAman('asesor.kurikulum', ['tab' => 'kalender']), 'modul' => 'Kurikulum (Kalender)'],
                $b === 11 => ['nama' => 'Silabus Mata Pelajaran', 'url' => $this->ruteAman('asesor.kurikulum', ['tab' => 'silabus']), 'modul' => 'Standar 3 (Silabus)'],
                $b === 12 || $b === 13 || $b === 15 => ['nama' => 'Modul Ajar & RPP', 'url' => $this->ruteAman('asesor.kurikulum', ['tab' => 'rpp']), 'modul' => 'Standar 3 (RPP)'],
                $b === 14 || $b === 16 || $b === 17 => ['nama' => 'Rombel & Rekap Kehadiran', 'url' => $this->ruteAman('asesor.kurikulum', ['tab' => 'kehadiran']), 'modul' => 'Standar 3 (Proses)'],
                $b >= 18 && $b <= 20 => ['nama' => 'Kualifikasi Pendidik (Tutor)', 'url' => $this->ruteAman('asesor.ptk_sarpras', ['tab' => 'pendidik']), 'modul' => 'Standar 4 (Pendidik)'],
                $b >= 21 && $b <= 23 => ['nama' => 'Kualifikasi Tendik', 'url' => $this->ruteAman('asesor.ptk_sarpras', ['tab' => 'tendik']), 'modul' => 'Standar 4 (Tendik)'],
                $b === 24 || $b === 27 => ['nama' => 'Inventaris & Lab IT', 'url' => $this->ruteAman('asesor.ptk_sarpras', ['tab' => 'inventaris']), 'modul' => 'Standar 5 (Alat)'],
                $b === 25 || $b === 26 => ['nama' => 'Katalog Bahan Ajar', 'url' => $this->ruteAman('asesor.ptk_sarpras', ['tab' => 'bahan']), 'modul' => 'Standar 5 (Bahan Ajar)'],
                $b === 28 || $b === 29 || $b === 44 => ['nama' => 'Ruangan & Legalitas Gedung', 'url' => $this->ruteAman('asesor.ptk_sarpras', ['tab' => 'ruangan']), 'modul' => 'Standar 5 (Gedung)'],
                $b === 30 || $b === 31 => ['nama' => 'Profil & Diklat Pimpinan', 'url' => $this->ruteAman('asesor.pengelolaan', ['tab' => 'pimpinan']), 'modul' => 'Standar 6 (Pimpinan)'],
                $b === 32 || $b === 33 => ['nama' => 'Forum Masyarakat', 'url' => $this->ruteAman('asesor.pengelolaan', ['tab' => 'forum']), 'modul' => 'Standar 6 (Forum)'],
                $b >= 34 && $b <= 40 => ['nama' => 'Visi, Misi, Renstra & RKT', 'url' => $this->ruteAman('asesor.pengelolaan', ['tab' => 'rencana']), 'modul' => 'Standar 6 (Perencanaan)'],
                $b >= 41 && $b <= 43 => ['nama' => 'Survei IKBM', 'url' => $this->ruteAman('asesor.pengelolaan', ['tab' => 'ikbm']), 'modul' => 'Standar 6 (IKBM)'],
                $b === 45 || $b === 46 => ['nama' => 'Struktur Organisasi & Tupoksi', 'url' => $this->ruteAman('asesor.pengelolaan', ['tab' => 'struktur']), 'modul' => 'Standar 6 (Organisasi)'],
                $b === 47 => ['nama' => 'Mitra Kerjasama (MoU)', 'url' => $this->ruteAman('asesor.pengelolaan', ['tab' => 'mitra']), 'modul' => 'Standar 6 (MoU)'],
                $b >= 48 && $b <= 54 => ['nama' => 'Jadwal & Monev Internal', 'url' => $this->ruteAman('asesor.pengelolaan', ['tab' => 'monev']), 'modul' => 'Standar 6 (Monev)'],
                $b >= 55 && $b <= 62 => ['nama' => 'Pembiayaan, Kas & LPJ BOSP', 'url' => $this->ruteAman('asesor.pembiayaan_penilaian', ['tab' => 'pembiayaan']), 'modul' => 'Standar 7 (Pembiayaan)'],
                $b >= 63 && $b <= 68 => ['nama' => 'Penilaian, KKM, ANBK & e-Rapor', 'url' => $this->ruteAman('asesor.pembiayaan_penilaian', ['tab' => 'penilaian']), 'modul' => 'Standar 8 (Penilaian)'],
                default => ['nama' => 'Penghargaan & Prestasi', 'url' => $this->ruteAman('asesor.pembiayaan_penilaian', ['tab' => 'penghargaan']), 'modul' => 'Standar 8 (Prestasi)'],
            };
        }

        return $peta;
    }

    private function petaSubModulKepalaSekolah(): array
    {
        $peta = [];
        for ($b = 1; $b <= 72; $b++) {
            $peta[$b] = match (true) {
                $b <= 17 => ['nama' => 'Akademik & Rombel', 'url' => $this->ruteAman('kepala_sekolah.akademik'), 'modul' => 'Akademik'],
                $b >= 18 && $b <= 23 => ['nama' => 'Kualifikasi PTK', 'url' => $this->ruteAman('kepala_sekolah.akademik', ['tab' => 'ptk']), 'modul' => 'SDM / PTK'],
                $b >= 55 && $b <= 62 => ['nama' => 'Keuangan & BOSP', 'url' => $this->ruteAman('kepala_sekolah.keuangan'), 'modul' => 'Keuangan & BOSP'],
                $b >= 63 && $b <= 68 => ['nama' => 'Kesiswaan & Penilaian', 'url' => $this->ruteAman('kepala_sekolah.kesiswaan.index'), 'modul' => 'Kesiswaan'],
                default => ['nama' => 'Kesiapan 8 Standar', 'url' => $this->ruteAman('kepala_sekolah.akreditasi'), 'modul' => 'Akreditasi'],
            };
        }

        return $peta;
    }

    private function petaSubModulAdmin(): array
    {
        return [
            1 => ['nama' => 'Kurikulum & SKL (Tab SKL)', 'url' => $this->ruteAman('admin.akreditasi.kurikulum.index', ['tab' => 'skl']), 'modul' => 'Kurikulum (SKL)'],
            2 => ['nama' => 'Kurikulum & SKL (Tab SKL)', 'url' => $this->ruteAman('admin.akreditasi.kurikulum.index', ['tab' => 'skl']), 'modul' => 'Kurikulum (SKL)'],
            3 => ['nama' => 'Kurikulum Program', 'url' => $this->ruteAman('admin.akreditasi.kurikulum.index', ['tab' => 'kurikulum']), 'modul' => 'Kurikulum'],
            4 => ['nama' => 'Desa Binaan Lembaga', 'url' => $this->ruteAman('admin.akreditasi.kurikulum.index', ['tab' => 'desa']), 'modul' => 'Kurikulum (Desa)'],
            5 => ['nama' => 'Kurikulum Program', 'url' => $this->ruteAman('admin.akreditasi.kurikulum.index', ['tab' => 'kurikulum']), 'modul' => 'Kurikulum'],
            6 => ['nama' => 'Regulasi Acuan Kurikulum', 'url' => $this->ruteAman('admin.akreditasi.kurikulum.index', ['tab' => 'kurikulum']), 'modul' => 'Kurikulum'],
            7 => ['nama' => 'Peninjauan Kurikulum', 'url' => $this->ruteAman('admin.akreditasi.kurikulum.index', ['tab' => 'kurikulum']), 'modul' => 'Kurikulum'],
            8 => ['nama' => 'Alokasi Jam Belajar', 'url' => $this->ruteAman('admin.akreditasi.kurikulum.index', ['tab' => 'kurikulum']), 'modul' => 'Kurikulum'],
            9 => ['nama' => 'Proporsi Jam Belajar', 'url' => $this->ruteAman('admin.akreditasi.kurikulum.index', ['tab' => 'kurikulum']), 'modul' => 'Kurikulum'],
            10 => ['nama' => 'Kalender Pendidikan', 'url' => $this->ruteAman('admin.akreditasi.kurikulum.index', ['tab' => 'kalender']), 'modul' => 'Kurikulum (Kalender)'],
            11 => ['nama' => 'Silabus Mata Pelajaran', 'url' => $this->ruteAman('admin.akreditasi.kurikulum.index', ['tab' => 'silabus']), 'modul' => 'Kurikulum (Silabus)'],
            12 => ['nama' => 'Modul Ajar / RPP', 'url' => $this->ruteAman('admin.akreditasi.kurikulum.index', ['tab' => 'rpp']), 'modul' => 'Kurikulum (RPP)'],
            13 => ['nama' => 'Modul Ajar / RPP', 'url' => $this->ruteAman('admin.akreditasi.kurikulum.index', ['tab' => 'rpp']), 'modul' => 'Kurikulum (RPP)'],
            14 => ['nama' => 'Buku Induk & Rombel', 'url' => $this->ruteAman('admin.akademik.index', ['tab' => 'kelas']), 'modul' => 'Rombel Akademik'],
            15 => ['nama' => 'Metode Pembelajaran Interaktif', 'url' => $this->ruteAman('admin.akreditasi.kurikulum.index', ['tab' => 'rpp']), 'modul' => 'Kurikulum (RPP)'],
            16 => ['nama' => 'Buku Induk & Presensi Murid', 'url' => $this->ruteAman('admin.buku_induk.index', ['status' => 'aktif']), 'modul' => 'Buku Induk'],
            17 => ['nama' => 'Manajemen SDM & Tutor', 'url' => $this->ruteAman('admin.pengguna.index', ['peran' => 'tutor']), 'modul' => 'SDM Pendidik'],
            18 => ['nama' => 'Kualifikasi Pendidik/Tutor', 'url' => $this->ruteAman('admin.pengguna.index', ['peran' => 'tutor']), 'modul' => 'SDM Pendidik'],
            19 => ['nama' => 'Sertifikasi Pendidik', 'url' => $this->ruteAman('admin.pengguna.index', ['peran' => 'tutor']), 'modul' => 'SDM Pendidik'],
            20 => ['nama' => 'Pengalaman Tutor', 'url' => $this->ruteAman('admin.pengguna.index', ['peran' => 'tutor']), 'modul' => 'SDM Pendidik'],
            21 => ['nama' => 'Kualifikasi Tendik', 'url' => $this->ruteAman('admin.pengguna.index', ['peran' => 'admin']), 'modul' => 'SDM Tendik'],
            22 => ['nama' => 'Pelatihan & Diklat Tendik', 'url' => $this->ruteAman('admin.pengguna.index', ['peran' => 'admin']), 'modul' => 'SDM Tendik'],
            23 => ['nama' => 'Pengalaman Kerja Tendik', 'url' => $this->ruteAman('admin.pengguna.index', ['peran' => 'admin']), 'modul' => 'SDM Tendik'],
            24 => ['nama' => 'Peralatan Pembelajaran', 'url' => $this->ruteAman('admin.akreditasi.sarpras.index', ['tab' => 'inventaris']), 'modul' => 'Sarpras (Alat)'],
            25 => ['nama' => 'Bahan Ajar & Modul', 'url' => $this->ruteAman('admin.akreditasi.sarpras.index', ['tab' => 'bahan']), 'modul' => 'Sarpras (Bahan)'],
            26 => ['nama' => 'Daftar Buku & Modul Teks', 'url' => $this->ruteAman('admin.akreditasi.sarpras.index', ['tab' => 'bahan']), 'modul' => 'Sarpras (Bahan)'],
            27 => ['nama' => 'Peralatan Praktik Belajar & Lab IT', 'url' => $this->ruteAman('admin.akreditasi.sarpras.index', ['tab' => 'inventaris']), 'modul' => 'Sarpras (Alat)'],
            28 => ['nama' => 'Ruang Teori & Lab IT', 'url' => $this->ruteAman('admin.akreditasi.sarpras.index', ['tab' => 'ruangan']), 'modul' => 'Sarpras (Ruangan)'],
            29 => ['nama' => 'Kepemilikan Gedung (SHM)', 'url' => $this->ruteAman('admin.akreditasi.sarpras.index', ['tab' => 'gedung']), 'modul' => 'Sarpras (Gedung)'],
            30 => ['nama' => 'Profil Pimpinan', 'url' => $this->ruteAman('admin.akreditasi.profil_pimpinan'), 'modul' => 'Profil Pimpinan'],
            31 => ['nama' => 'Diklat Pimpinan', 'url' => $this->ruteAman('admin.akreditasi.profil_pimpinan'), 'modul' => 'Profil Pimpinan'],
            32 => ['nama' => 'Forum Masyarakat', 'url' => $this->ruteAman('admin.akreditasi.forum_masyarakat'), 'modul' => 'Forum Masyarakat'],
            33 => ['nama' => 'SK Forum Masyarakat', 'url' => $this->ruteAman('admin.akreditasi.forum_masyarakat'), 'modul' => 'Forum Masyarakat'],
            34 => ['nama' => 'CMS Visi Lembaga', 'url' => $this->ruteAman('admin.cms.pengaturan.index', ['tab' => 'pengaturan']), 'modul' => 'Pengaturan CMS'],
            35 => ['nama' => 'CMS Misi Lembaga', 'url' => $this->ruteAman('admin.cms.pengaturan.index', ['tab' => 'pengaturan']), 'modul' => 'Pengaturan CMS'],
            36 => ['nama' => 'CMS Tujuan Lembaga', 'url' => $this->ruteAman('admin.cms.pengaturan.index', ['tab' => 'pengaturan']), 'modul' => 'Pengaturan CMS'],
            37 => ['nama' => 'Desa Binaan Terkait Visi', 'url' => $this->ruteAman('admin.akreditasi.kurikulum.index', ['tab' => 'desa']), 'modul' => 'Kurikulum (Desa)'],
            38 => ['nama' => 'Renstra 5 Tahun', 'url' => $this->ruteAman('admin.akreditasi.pengelolaan.index', ['tab' => 'rencana']), 'modul' => 'Pengelolaan (Renstra)'],
            39 => ['nama' => 'RKT Rencana Kerja Tahunan', 'url' => $this->ruteAman('admin.akreditasi.pengelolaan.index', ['tab' => 'rencana']), 'modul' => 'Pengelolaan (RKT)'],
            40 => ['nama' => 'Rencana Pengembangan Dana', 'url' => $this->ruteAman('admin.keuangan.index', ['tab' => 'laporan']), 'modul' => 'Keuangan'],
            41 => ['nama' => 'Survei IKBM', 'url' => $this->ruteAman('admin.akreditasi.pengelolaan.index', ['tab' => 'ikbm']), 'modul' => 'Pengelolaan (IKBM)'],
            42 => ['nama' => 'Pemanfaatan Hasil IKBM', 'url' => $this->ruteAman('admin.akreditasi.pengelolaan.index', ['tab' => 'ikbm']), 'modul' => 'Pengelolaan (IKBM)'],
            43 => ['nama' => 'Keterlibatan Masyarakat', 'url' => $this->ruteAman('admin.akreditasi.pengelolaan.index', ['tab' => 'ikbm']), 'modul' => 'Pengelolaan (IKBM)'],
            44 => ['nama' => 'Identitas & Papan Nama', 'url' => $this->ruteAman('admin.akreditasi.sarpras.index', ['tab' => 'ruangan']), 'modul' => 'Sarpras (Ruangan)'],
            45 => ['nama' => 'Struktur Organisasi', 'url' => $this->ruteAman('admin.akreditasi.struktur_organisasi'), 'modul' => 'Struktur Organisasi'],
            46 => ['nama' => 'Uraian Tugas PTK', 'url' => $this->ruteAman('admin.akreditasi.struktur_organisasi'), 'modul' => 'Struktur Organisasi'],
            47 => ['nama' => 'Mitra Kerjasama (MoU)', 'url' => $this->ruteAman('admin.akreditasi.mitra_kerjasama'), 'modul' => 'Mitra Kerjasama'],
            48 => ['nama' => 'Jadwal Kegiatan Rutin', 'url' => $this->ruteAman('admin.akreditasi.pengelolaan.index', ['tab' => 'jadwal']), 'modul' => 'Pengelolaan (Jadwal)'],
            49 => ['nama' => 'Rombongan Belajar', 'url' => $this->ruteAman('admin.akademik.index', ['tab' => 'kelas']), 'modul' => 'Rombel Akademik'],
            50 => ['nama' => 'Kesinambungan Program', 'url' => $this->ruteAman('admin.akreditasi.pengelolaan.index', ['tab' => 'monev']), 'modul' => 'Pengelolaan (Monev)'],
            51 => ['nama' => 'Monev Internal (TPMI)', 'url' => $this->ruteAman('admin.akreditasi.pengelolaan.index', ['tab' => 'monev']), 'modul' => 'Pengelolaan (Monev)'],
            52 => ['nama' => 'Laporan Hasil Monev', 'url' => $this->ruteAman('admin.akreditasi.pengelolaan.index', ['tab' => 'monev']), 'modul' => 'Pengelolaan (Monev)'],
            53 => ['nama' => 'Metode Monev Internal', 'url' => $this->ruteAman('admin.akreditasi.pengelolaan.index', ['tab' => 'monev']), 'modul' => 'Pengelolaan (Monev)'],
            54 => ['nama' => 'Rekomendasi Tindak Lanjut', 'url' => $this->ruteAman('admin.akreditasi.pengelolaan.index', ['tab' => 'monev']), 'modul' => 'Pengelolaan (Monev)'],
            55 => ['nama' => 'Laporan Keuangan Periodik', 'url' => $this->ruteAman('admin.keuangan.index', ['tab' => 'laporan']), 'modul' => 'Keuangan & Akuntansi'],
            56 => ['nama' => 'Dokumen LPJ BOSP', 'url' => $this->ruteAman('admin.bosp.index', ['tab' => 'urutan']), 'modul' => 'BOSP & LPJ'],
            57 => ['nama' => 'Pengesahan LPJ Dinas', 'url' => $this->ruteAman('admin.bosp.index', ['tab' => 'urutan']), 'modul' => 'BOSP & LPJ'],
            58 => ['nama' => 'Sumber Dana BOSP/APBD', 'url' => $this->ruteAman('admin.keuangan.index', ['tab' => 'kas_harian']), 'modul' => 'Keuangan & Kas'],
            59 => ['nama' => 'Sumber Dana Swadana & CSR', 'url' => $this->ruteAman('admin.keuangan.index', ['tab' => 'kas_harian']), 'modul' => 'Keuangan & Kas'],
            60 => ['nama' => 'Rencana Pengembangan Anggaran (RKAS)', 'url' => $this->ruteAman('admin.bosp.index', ['tab' => 'kategori']), 'modul' => 'BOSP & RKAS'],
            61 => ['nama' => 'Pengadministrasian Keuangan & Bendahara', 'url' => $this->ruteAman('admin.pengguna.index', ['peran' => 'admin']), 'modul' => 'SDM & Bendahara'],
            62 => ['nama' => 'Buku Kas Umum & Buku Besar', 'url' => $this->ruteAman('admin.keuangan.index', ['tab' => 'laporan']), 'modul' => 'Buku Besar Akuntansi'],
            63 => ['nama' => 'Pedoman Penilaian & KKM', 'url' => $this->ruteAman('admin.akreditasi.kurikulum.index', ['tab' => 'silabus']), 'modul' => 'Kurikulum (Silabus)'],
            64 => ['nama' => 'Nilai Akademik Murid', 'url' => $this->ruteAman('admin.buku_induk.index', ['status' => 'aktif']), 'modul' => 'Buku Induk'],
            65 => ['nama' => 'Keikutsertaan Asesmen / UPK', 'url' => $this->ruteAman('admin.buku_induk.index', ['status' => 'aktif']), 'modul' => 'Asesmen & Ujian'],
            66 => ['nama' => 'Evaluasi Akhir & Kelulusan', 'url' => $this->ruteAman('admin.buku_induk.index', ['status' => 'lulus']), 'modul' => 'Kelulusan Murid'],
            67 => ['nama' => 'Rapor Hasil Belajar', 'url' => $this->ruteAman('admin.buku_induk.index', ['status' => 'aktif']), 'modul' => 'Buku Induk'],
            68 => ['nama' => 'Data Lulusan / Alumni', 'url' => $this->ruteAman('admin.buku_induk.index', ['status' => 'lulus']), 'modul' => 'Buku Induk (Alumni)'],
            69 => ['nama' => 'Penghargaan Pendidik', 'url' => $this->ruteAman('admin.akreditasi.sarpras.index', ['tab' => 'inventaris']), 'modul' => 'Prestasi Pendidik'],
            70 => ['nama' => 'Penghargaan Murid', 'url' => $this->ruteAman('admin.akreditasi.sarpras.index', ['tab' => 'inventaris']), 'modul' => 'Prestasi Murid'],
            71 => ['nama' => 'Penghargaan Tendik', 'url' => $this->ruteAman('admin.akreditasi.sarpras.index', ['tab' => 'inventaris']), 'modul' => 'Prestasi Tendik'],
            72 => ['nama' => 'Penghargaan Lembaga PKBM', 'url' => $this->ruteAman('admin.akreditasi.sarpras.index', ['tab' => 'inventaris']), 'modul' => 'Prestasi Lembaga'],
        ];
    }
}
