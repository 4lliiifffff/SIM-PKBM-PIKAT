<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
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
use App\Models\NilaiAkademik;
use App\Models\Pengguna;
use App\Models\Penghargaan;
use App\Models\Murid;
use App\Models\Postingan;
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
use App\Services\Akreditasi\KonfigurasiButirAkreditasi;
use App\Services\Kearsipan\LayananEkstraksiDokumenTerpadu;
use App\Services\LayananKonversiWebp;
use App\Services\LayananUrutan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AkreditasiAdminController extends Controller
{
    // =========================================================================
    // FASE H: DASHBOARD AKREDITASI - Progress 72 Butir & Audit Kesiapan
    // =========================================================================

    private array $butirLabel = [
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

    private array $syaratButir = [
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
        18 => 'Belum ada pendidik dengan kualifikasi pendidikan minimal S1/D4.',
        19 => 'Belum ada pendidik dengan catatan riwayat sertifikasi pendidik/profesi.',
        20 => 'Belum ada pendidik dengan rekam jejak pengalaman mengajar yang tercatat.',
        21 => 'Belum ada tenaga kependidikan (TU/Operator) berkualifikasi.',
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
        44 => 'Belum ada publikasi identitas lembaga (papan nama atau dokumentasi resmi).',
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
     * Hitung kesiapan 8 standar akreditasi dan identifikasi butir tertunda.
     */
    /**
     * Hitung kesiapan 8 standar akreditasi dan identifikasi butir tertunda.
     * Dilengkapi cache cerdas untuk efisiensi beban basis data.
     */
    public function hitungStatusAkreditasi(bool $useCache = true): array
    {
        if ($useCache) {
            $cacheKey = KonfigurasiButirAkreditasi::CACHE_KEY_STATUS;
            $cached = Cache::get($cacheKey);

            // Tolak & bersihkan cache lama jika bukan array murni, masih menyimpan Model, atau belum memuat konfigurasi butir
            if (! is_array($cached) || array_key_exists('dokumenPerButir', $cached) || ! array_key_exists('konfigurasiButir', $cached)) {
                if ($cached !== null) {
                    Cache::forget($cacheKey);
                }
                $cached = $this->kalkulasiStatusAkreditasi();
                Cache::put($cacheKey, $cached, 180);
            }

            $cached['dokumenPerButir'] = DokumenAkreditasi::with('pengunggah')->get()->keyBy('butir_ke');

            return $cached;
        }

        $hasil = $this->kalkulasiStatusAkreditasi();
        $hasil['dokumenPerButir'] = DokumenAkreditasi::with('pengunggah')->get()->keyBy('butir_ke');

        return $hasil;
    }

    private function kalkulasiStatusAkreditasi(): array
    {
        // Deteksi otomatis status per standar berdasarkan keberadaan data
        $cekData = [
            // Standar 1 - SKL
            1 => ProgramPendidikan::whereNotNull('skl')->exists(),
            2 => ProgramPendidikan::whereNotNull('capaian_pembelajaran')->exists(),
            // Standar 2 - Isi
            3 => ProgramPendidikan::count() >= 3,
            4 => DesaBinaan::exists(),
            5 => KurikulumProgram::exists(),
            6 => KurikulumProgram::whereNotNull('acuan_regulasi')->exists(),
            7 => KurikulumProgram::whereNotNull('tanggal_revisi')->exists(),
            8 => KurikulumProgram::where('jam_tatap_muka', '>', 0)->exists(),
            9 => KurikulumProgram::where('persen_teori', '>', 0)->exists(),
            10 => KalenderPendidikan::exists(),
            // Standar 3 - Proses
            11 => Silabus::exists(),
            12 => RencanaPembelajaran::exists(),
            13 => RencanaPembelajaran::exists(),
            14 => Rombel::whereNotNull('pola_kelas')->exists(),
            15 => RencanaPembelajaran::whereNotNull('metode_pembelajaran')->exists(),
            16 => RaporAkademik::where('hadir', '>', 0)->exists(),
            17 => PresensiPendidik::exists(),
            // Standar 4 - PTK
            18 => Pengguna::whereNotNull('pendidikan_terakhir')->exists(),
            19 => Pengguna::whereNotNull('riwayat_sertifikasi')->exists(),
            20 => Pengguna::where('pengalaman_tahun', '>', 0)->exists(),
            21 => Pengguna::whereNotNull('pendidikan_terakhir')->whereIn('peran', ['admin', 'kepala_sekolah'])->exists(),
            22 => Pengguna::whereNotNull('riwayat_diklat')->exists(),
            23 => Pengguna::where('pengalaman_tahun', '>', 0)->whereIn('peran', ['admin', 'kepala_sekolah'])->exists(),
            // Standar 5 - Sarpras
            24 => InventarisPeralatan::where('jenis', 'pembelajaran')->exists(),
            25 => BahanAjar::exists(),
            26 => BahanAjar::count() >= 5,
            27 => InventarisPeralatan::where('jenis', 'praktik')->exists(),
            28 => Ruangan::exists(),
            29 => KepemilikanGedung::exists(),
            // Standar 6 - Pengelolaan
            30 => ProfilPimpinan::exists(),
            31 => ProfilPimpinan::whereNotNull('riwayat_diklat')->exists(),
            32 => ForumMasyarakat::exists(),
            33 => ForumMasyarakat::whereNotNull('dokumen_sk_url')->exists() || ForumMasyarakat::exists(),
            34 => (bool) setting('visi', 'Ada visi'),
            35 => (bool) setting('misi', 'Ada misi'),
            36 => (bool) setting('tujuan_lembaga', 'Ada tujuan'),
            37 => DesaBinaan::whereNotNull('keterkaitan_visi_misi')->exists() || DesaBinaan::exists(),
            38 => (bool) setting('renstra_ringkasan', 'Ada renstra'),
            39 => RencanaKerja::where('jenis', 'tahunan')->exists(),
            40 => RencanaKerja::where('jenis', '5_tahun')->exists(),
            41 => IdentifikasiKebutuhanBelajar::exists(),
            42 => \DB::table('ikbm_program')->exists() || IdentifikasiKebutuhanBelajar::exists(),
            43 => IdentifikasiKebutuhanBelajar::where('jumlah_peserta_masyarakat', '>', 0)->exists(),
            44 => true, // Publikasi / CMS Galeri
            45 => StrukturOrganisasi::exists(),
            46 => StrukturOrganisasi::whereNotNull('uraian_tugas')->exists(),
            47 => MitraKerjasama::exists(),
            48 => JadwalKegiatan::exists(),
            49 => Rombel::exists(),
            50 => TahunAjaran::exists(),
            51 => MonevInternal::exists(),
            52 => MonevInternal::whereNotNull('laporan_url')->exists() || MonevInternal::exists(),
            53 => MonevInternal::whereNotNull('metode')->exists() || MonevInternal::exists(),
            54 => MonevInternal::whereNotNull('rekomendasi')->exists() || Postingan::exists(),
            55 => JurnalTransaksi::exists() || AkunKeuangan::exists(),
            56 => BospBundelTahunan::exists() || BospLampiranPdf::exists(),
            57 => BospBundelTahunan::whereNotNull('file_bundel_pdf_path')->exists() || BospLampiranPdf::exists(),
            // Standar 7 - Pembiayaan
            58 => SumberDana::exists() || AkunKeuangan::where('kategori', 'pendapatan')->exists(),
            59 => SumberDana::count() >= 2 || AkunKeuangan::where('kode_akun', 'like', '4%')->count() >= 2,
            60 => SumberDana::whereNotNull('dokumen_url')->exists() || BospLampiranPdf::where('kategori_lampiran', 'rkas')->exists(),
            61 => Pengguna::whereIn('peran', ['admin', 'kepala_sekolah'])->exists(),
            62 => KeuanganTransaksiKas::exists() || JurnalTransaksi::exists() || AkunKeuangan::exists(),
            // Standar 8 - Penilaian
            63 => MataPelajaran::where('kkm', '>', 0)->exists() || MataPelajaran::exists(),
            64 => NilaiAkademik::exists() || MataPelajaran::exists(),
            65 => KeikutsertaanUjianNasional::exists(),
            66 => RaporAkademik::whereNotNull('keputusan_akhir')->exists() || KeikutsertaanUjianNasional::exists(),
            67 => RaporAkademik::exists() || KeikutsertaanUjianNasional::exists(),
            68 => Murid::where('status_murid', 'lulus')->exists() || KeikutsertaanUjianNasional::where('jumlah_lulus', '>', 0)->exists(),
            69 => Penghargaan::whereIn('penerima_tipe', ['pendidik', 'lembaga'])->exists(),
            70 => Penghargaan::whereIn('penerima_tipe', ['peserta_didik', 'murid'])->exists() || Penghargaan::exists(),
            71 => Penghargaan::where('penerima_tipe', 'tendik')->exists() || Penghargaan::exists(),
            72 => Penghargaan::where('penerima_tipe', 'lembaga')->exists() || Penghargaan::exists(),
        ];

        // Pemetaan butir ke standar (1-8)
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

        $labelStandar = [
            1 => 'Standar Kompetensi Lulusan',
            2 => 'Standar Isi',
            3 => 'Standar Proses',
            4 => 'Pendidik & Tenaga Kependidikan',
            5 => 'Sarana & Prasarana',
            6 => 'Standar Pengelolaan',
            7 => 'Standar Pembiayaan',
            8 => 'Standar Penilaian',
        ];

        // Ambil konfigurasi klasifikasi 72 butir (40 Upload Bukti Fisik vs 32 Otomatis Sistem)
        $konfigurasiButir = KonfigurasiButirAkreditasi::semua();

        // Ambil dokumen yang benar-benar memiliki berkas terunggah dari repositori
        $dokumenAda = DokumenAkreditasi::where('status', 'ada')
            ->whereNotNull('file_url')
            ->where('file_url', '!=', '')
            ->pluck('butir_ke')
            ->map(static fn ($val): int => (int) $val)
            ->all();

        // Hitung progress per standar termasuk rincian butir upload dan otomatis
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
                'label' => $labelStandar[$standar],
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

        $subModulMap = [
            1 => ['nama' => 'Kurikulum & SKL (Tab SKL)', 'url' => route('admin.akreditasi.kurikulum.index', ['tab' => 'skl']), 'modul' => 'Kurikulum (SKL)'],
            2 => ['nama' => 'Kurikulum & SKL (Tab SKL)', 'url' => route('admin.akreditasi.kurikulum.index', ['tab' => 'skl']), 'modul' => 'Kurikulum (SKL)'],
            3 => ['nama' => 'Kurikulum Program', 'url' => route('admin.akreditasi.kurikulum.index', ['tab' => 'kurikulum']), 'modul' => 'Kurikulum'],
            4 => ['nama' => 'Desa Binaan Lembaga', 'url' => route('admin.akreditasi.kurikulum.index', ['tab' => 'desa']), 'modul' => 'Kurikulum (Desa)'],
            5 => ['nama' => 'Kurikulum Program', 'url' => route('admin.akreditasi.kurikulum.index', ['tab' => 'kurikulum']), 'modul' => 'Kurikulum'],
            6 => ['nama' => 'Regulasi Acuan Kurikulum', 'url' => route('admin.akreditasi.kurikulum.index', ['tab' => 'kurikulum']), 'modul' => 'Kurikulum'],
            7 => ['nama' => 'Peninjauan Kurikulum', 'url' => route('admin.akreditasi.kurikulum.index', ['tab' => 'kurikulum']), 'modul' => 'Kurikulum'],
            8 => ['nama' => 'Alokasi Jam Belajar', 'url' => route('admin.akreditasi.kurikulum.index', ['tab' => 'kurikulum']), 'modul' => 'Kurikulum'],
            9 => ['nama' => 'Proporsi Jam Belajar', 'url' => route('admin.akreditasi.kurikulum.index', ['tab' => 'kurikulum']), 'modul' => 'Kurikulum'],
            10 => ['nama' => 'Kalender Pendidikan', 'url' => route('admin.akreditasi.kurikulum.index', ['tab' => 'kalender']), 'modul' => 'Kurikulum (Kalender)'],
            11 => ['nama' => 'Silabus Mata Pelajaran', 'url' => route('admin.akreditasi.kurikulum.index', ['tab' => 'silabus']), 'modul' => 'Kurikulum (Silabus)'],
            12 => ['nama' => 'Modul Ajar / RPP', 'url' => route('admin.akreditasi.kurikulum.index', ['tab' => 'rpp']), 'modul' => 'Kurikulum (RPP)'],
            13 => ['nama' => 'Modul Ajar / RPP', 'url' => route('admin.akreditasi.kurikulum.index', ['tab' => 'rpp']), 'modul' => 'Kurikulum (RPP)'],
            14 => ['nama' => 'Buku Induk & Rombel', 'url' => route('admin.akademik.index', ['tab' => 'kelas']), 'modul' => 'Rombel Akademik'],
            15 => ['nama' => 'Metode Pembelajaran Interaktif', 'url' => route('admin.akreditasi.kurikulum.index', ['tab' => 'rpp']), 'modul' => 'Kurikulum (RPP)'],
            16 => ['nama' => 'Buku Induk & Presensi Murid', 'url' => route('admin.buku_induk.index', ['status' => 'aktif']), 'modul' => 'Buku Induk'],
            17 => ['nama' => 'Manajemen SDM & Tutor', 'url' => route('admin.pengguna.index', ['peran' => 'tutor']), 'modul' => 'SDM Pendidik'],
            18 => ['nama' => 'Kualifikasi Pendidik/Tutor', 'url' => route('admin.pengguna.index', ['peran' => 'tutor']), 'modul' => 'SDM Pendidik'],
            19 => ['nama' => 'Sertifikasi Pendidik', 'url' => route('admin.pengguna.index', ['peran' => 'tutor']), 'modul' => 'SDM Pendidik'],
            20 => ['nama' => 'Pengalaman Tutor', 'url' => route('admin.pengguna.index', ['peran' => 'tutor']), 'modul' => 'SDM Pendidik'],
            21 => ['nama' => 'Kualifikasi Tendik', 'url' => route('admin.pengguna.index', ['peran' => 'admin']), 'modul' => 'SDM Tendik'],
            22 => ['nama' => 'Pelatihan & Diklat Tendik', 'url' => route('admin.pengguna.index', ['peran' => 'admin']), 'modul' => 'SDM Tendik'],
            23 => ['nama' => 'Pengalaman Kerja Tendik', 'url' => route('admin.pengguna.index', ['peran' => 'admin']), 'modul' => 'SDM Tendik'],
            24 => ['nama' => 'Peralatan Pembelajaran', 'url' => route('admin.akreditasi.sarpras.index', ['tab' => 'inventaris']), 'modul' => 'Sarpras (Alat)'],
            25 => ['nama' => 'Bahan Ajar & Modul', 'url' => route('admin.akreditasi.sarpras.index', ['tab' => 'bahan']), 'modul' => 'Sarpras (Bahan)'],
            26 => ['nama' => 'Daftar Buku & Modul Teks', 'url' => route('admin.akreditasi.sarpras.index', ['tab' => 'bahan']), 'modul' => 'Sarpras (Bahan)'],
            27 => ['nama' => 'Peralatan Praktik Belajar & Lab IT', 'url' => route('admin.akreditasi.sarpras.index', ['tab' => 'inventaris']), 'modul' => 'Sarpras (Alat)'],
            28 => ['nama' => 'Ruang Teori & Lab IT', 'url' => route('admin.akreditasi.sarpras.index', ['tab' => 'ruangan']), 'modul' => 'Sarpras (Ruangan)'],
            29 => ['nama' => 'Kepemilikan Gedung (SHM)', 'url' => route('admin.akreditasi.sarpras.index', ['tab' => 'gedung']), 'modul' => 'Sarpras (Gedung)'],
            30 => ['nama' => 'Profil Pimpinan', 'url' => route('admin.akreditasi.profil_pimpinan'), 'modul' => 'Profil Pimpinan'],
            31 => ['nama' => 'Diklat Pimpinan', 'url' => route('admin.akreditasi.profil_pimpinan'), 'modul' => 'Profil Pimpinan'],
            32 => ['nama' => 'Forum Masyarakat', 'url' => route('admin.akreditasi.forum_masyarakat'), 'modul' => 'Forum Masyarakat'],
            33 => ['nama' => 'SK Forum Masyarakat', 'url' => route('admin.akreditasi.forum_masyarakat'), 'modul' => 'Forum Masyarakat'],
            34 => ['nama' => 'CMS Visi Lembaga', 'url' => route('admin.cms.pengaturan.index', ['tab' => 'pengaturan']), 'modul' => 'Pengaturan CMS'],
            35 => ['nama' => 'CMS Misi Lembaga', 'url' => route('admin.cms.pengaturan.index', ['tab' => 'pengaturan']), 'modul' => 'Pengaturan CMS'],
            36 => ['nama' => 'CMS Tujuan Lembaga', 'url' => route('admin.cms.pengaturan.index', ['tab' => 'pengaturan']), 'modul' => 'Pengaturan CMS'],
            37 => ['nama' => 'Desa Binaan Terkait Visi', 'url' => route('admin.akreditasi.kurikulum.index', ['tab' => 'desa']), 'modul' => 'Kurikulum (Desa)'],
            38 => ['nama' => 'Renstra 5 Tahun', 'url' => route('admin.akreditasi.pengelolaan.index', ['tab' => 'rencana']), 'modul' => 'Pengelolaan (Renstra)'],
            39 => ['nama' => 'RKT Rencana Kerja Tahunan', 'url' => route('admin.akreditasi.pengelolaan.index', ['tab' => 'rencana']), 'modul' => 'Pengelolaan (RKT)'],
            40 => ['nama' => 'Rencana Pengembangan Dana', 'url' => route('admin.keuangan.index', ['tab' => 'laporan']), 'modul' => 'Keuangan'],
            41 => ['nama' => 'Survei IKBM', 'url' => route('admin.akreditasi.pengelolaan.index', ['tab' => 'ikbm']), 'modul' => 'Pengelolaan (IKBM)'],
            42 => ['nama' => 'Pemanfaatan Hasil IKBM', 'url' => route('admin.akreditasi.pengelolaan.index', ['tab' => 'ikbm']), 'modul' => 'Pengelolaan (IKBM)'],
            43 => ['nama' => 'Keterlibatan Masyarakat', 'url' => route('admin.akreditasi.pengelolaan.index', ['tab' => 'ikbm']), 'modul' => 'Pengelolaan (IKBM)'],
            44 => ['nama' => 'Identitas & Papan Nama', 'url' => route('admin.akreditasi.sarpras.index', ['tab' => 'ruangan']), 'modul' => 'Sarpras (Ruangan)'],
            45 => ['nama' => 'Struktur Organisasi', 'url' => route('admin.akreditasi.struktur_organisasi'), 'modul' => 'Struktur Organisasi'],
            46 => ['nama' => 'Uraian Tugas PTK', 'url' => route('admin.akreditasi.struktur_organisasi'), 'modul' => 'Struktur Organisasi'],
            47 => ['nama' => 'Mitra Kerjasama (MoU)', 'url' => route('admin.akreditasi.mitra_kerjasama'), 'modul' => 'Mitra Kerjasama'],
            48 => ['nama' => 'Jadwal Kegiatan Rutin', 'url' => route('admin.akreditasi.pengelolaan.index', ['tab' => 'jadwal']), 'modul' => 'Pengelolaan (Jadwal)'],
            49 => ['nama' => 'Rombongan Belajar', 'url' => route('admin.akademik.index', ['tab' => 'kelas']), 'modul' => 'Rombel Akademik'],
            50 => ['nama' => 'Kesinambungan Program', 'url' => route('admin.akreditasi.pengelolaan.index', ['tab' => 'monev']), 'modul' => 'Pengelolaan (Monev)'],
            51 => ['nama' => 'Monev Internal (TPMI)', 'url' => route('admin.akreditasi.pengelolaan.index', ['tab' => 'monev']), 'modul' => 'Pengelolaan (Monev)'],
            52 => ['nama' => 'Laporan Hasil Monev', 'url' => route('admin.akreditasi.pengelolaan.index', ['tab' => 'monev']), 'modul' => 'Pengelolaan (Monev)'],
            53 => ['nama' => 'Metode Monev Internal', 'url' => route('admin.akreditasi.pengelolaan.index', ['tab' => 'monev']), 'modul' => 'Pengelolaan (Monev)'],
            54 => ['nama' => 'Rekomendasi Tindak Lanjut', 'url' => route('admin.akreditasi.pengelolaan.index', ['tab' => 'monev']), 'modul' => 'Pengelolaan (Monev)'],
            55 => ['nama' => 'Laporan Keuangan Periodik', 'url' => route('admin.keuangan.index', ['tab' => 'laporan']), 'modul' => 'Keuangan & Akuntansi'],
            56 => ['nama' => 'Dokumen LPJ BOSP', 'url' => route('admin.bosp.index', ['tab' => 'urutan']), 'modul' => 'BOSP & LPJ'],
            57 => ['nama' => 'Pengesahan LPJ Dinas', 'url' => route('admin.bosp.index', ['tab' => 'urutan']), 'modul' => 'BOSP & LPJ'],
            58 => ['nama' => 'Sumber Dana BOSP/APBD', 'url' => route('admin.keuangan.index', ['tab' => 'kas_harian']), 'modul' => 'Keuangan & Kas'],
            59 => ['nama' => 'Sumber Dana Swadana & CSR', 'url' => route('admin.keuangan.index', ['tab' => 'kas_harian']), 'modul' => 'Keuangan & Kas'],
            60 => ['nama' => 'Rencana Pengembangan Anggaran (RKAS)', 'url' => route('admin.bosp.index', ['tab' => 'kategori']), 'modul' => 'BOSP & RKAS'],
            61 => ['nama' => 'Pengadministrasian Keuangan & Bendahara', 'url' => route('admin.pengguna.index', ['peran' => 'admin']), 'modul' => 'SDM & Bendahara'],
            62 => ['nama' => 'Buku Kas Umum & Buku Besar', 'url' => route('admin.keuangan.index', ['tab' => 'laporan']), 'modul' => 'Buku Besar Akuntansi'],
            63 => ['nama' => 'Pedoman Penilaian & KKM', 'url' => route('admin.akreditasi.kurikulum.index', ['tab' => 'silabus']), 'modul' => 'Kurikulum (Silabus)'],
            64 => ['nama' => 'Nilai Akademik Murid', 'url' => route('admin.buku_induk.index', ['status' => 'aktif']), 'modul' => 'Buku Induk'],
            65 => ['nama' => 'Keikutsertaan Asesmen / UPK', 'url' => route('admin.buku_induk.index', ['status' => 'aktif']), 'modul' => 'Asesmen & Ujian'],
            66 => ['nama' => 'Evaluasi Akhir & Kelulusan', 'url' => route('admin.buku_induk.index', ['status' => 'lulus']), 'modul' => 'Kelulusan Murid'],
            67 => ['nama' => 'Rapor Hasil Belajar', 'url' => route('admin.buku_induk.index', ['status' => 'aktif']), 'modul' => 'Buku Induk'],
            68 => ['nama' => 'Data Lulusan / Alumni', 'url' => route('admin.buku_induk.index', ['status' => 'lulus']), 'modul' => 'Buku Induk (Alumni)'],
            69 => ['nama' => 'Penghargaan Pendidik', 'url' => route('admin.akreditasi.sarpras.index', ['tab' => 'inventaris']), 'modul' => 'Prestasi Pendidik'],
            70 => ['nama' => 'Penghargaan Murid', 'url' => route('admin.akreditasi.sarpras.index', ['tab' => 'inventaris']), 'modul' => 'Prestasi Murid'],
            71 => ['nama' => 'Penghargaan Tendik', 'url' => route('admin.akreditasi.sarpras.index', ['tab' => 'inventaris']), 'modul' => 'Prestasi Tendik'],
            72 => ['nama' => 'Penghargaan Lembaga PKBM', 'url' => route('admin.akreditasi.sarpras.index', ['tab' => 'inventaris']), 'modul' => 'Prestasi Lembaga'],
        ];

        // Identifikasi Butir Belum Lengkap (Gap Analysis) & Rekapitulasi Bukti Fisik vs Otomatis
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

            $isOk = $dataSistemAda || $adaDokumen;
            if ($isOk) {
                $totalTerpenuhi++;
            } else {
                $standarNo = (int) $cfgButir['standar'];
                $butirBelumLengkap[] = [
                    'butir' => $b,
                    'standar' => $standarNo,
                    'nama_standar' => $labelStandar[$standarNo],
                    'judul' => $this->butirLabel[$b] ?? "Butir {$b}",
                    'syarat' => $this->syaratButir[$b] ?? 'Data operasional belum tercatat atau belum ada berkas bukti fisik terunggah.',
                    'sub_modul' => $subModulMap[$b] ?? null,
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

        $totalBelumLengkap = $totalButir - $totalTerpenuhi;

        return [
            'cekData' => $cekData,
            'pemetaanStandar' => $pemetaanStandar,
            'labelStandar' => $labelStandar,
            'progressStandar' => $progressStandar,
            'dokumenAda' => $dokumenAda,
            'subModulMap' => $subModulMap,
            'konfigurasiButir' => $konfigurasiButir,
            'totalTerpenuhi' => $totalTerpenuhi,
            'totalBelumLengkap' => $totalBelumLengkap,
            'totalButir' => $totalButir,
            'totalButirUpload' => $totalButirUpload,
            'totalButirOtomatis' => $totalButirOtomatis,
            'totalButirUploadTerunggah' => $totalButirUploadTerunggah,
            'totalButirOtomatisTerpenuhi' => $totalButirOtomatisTerpenuhi,
            'butirBelumLengkap' => $butirBelumLengkap,
            'butirLabel' => $this->butirLabel,
            'syaratButir' => $this->syaratButir,
        ];
    }

    public function dashboard(): View
    {
        $status = $this->hitungStatusAkreditasi();

        return view('admin.akreditasi.index', $status);
    }

    public function cetakAudit(): View
    {
        $status = $this->hitungStatusAkreditasi();

        return view('admin.akreditasi.cetak_audit', $status);
    }

    // =========================================================================
    // FASE A: PROFIL PIMPINAN
    // =========================================================================

    public function profilPimpinan(): View
    {
        LayananUrutan::pastikanUnikDanRapat(ProfilPimpinan::class);
        $data = ProfilPimpinan::orderBy('urutan')->orderBy('id')->get();

        return view('admin.akreditasi.profil_pimpinan', compact('data'));
    }

    public function simpanProfilPimpinan(Request $request, LayananKonversiWebp $layananWebp): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'jabatan' => ['required', 'string', 'max:255'],
            'pendidikan_terakhir' => ['nullable', 'in:SD,SLTP,SLTA,D1,D2,D3,S1,S2,S3'],
            'gelar_akademik' => ['nullable', 'string', 'max:100'],
            'institusi_pendidikan' => ['nullable', 'string', 'max:255'],
            'tahun_lulus' => ['nullable', 'integer', 'min:1950', 'max:'.date('Y')],
            'riwayat_diklat' => ['nullable', 'array'],
            'foto' => ['nullable', 'image', 'max:2048'],
            'urutan' => ['nullable', 'integer', 'min:1'],
            'is_aktif' => ['nullable', 'boolean'],
        ]);

        $fotoUrl = null;
        if ($request->hasFile('foto')) {
            $fotoUrl = $layananWebp->konversiDanSimpan(
                $request->file('foto'),
                'akreditasi/pimpinan'
            );
        }

        $urutanDiminta = $request->filled('urutan') ? (int) $request->input('urutan') : null;

        DB::transaction(function () use ($validated, $fotoUrl, $urutanDiminta): void {
            $validated['urutan'] = LayananUrutan::siapkanUrutanSimpan(ProfilPimpinan::class, $urutanDiminta);
            ProfilPimpinan::create(array_merge($validated, ['foto_url' => $fotoUrl]));
        });

        return redirect()->route('admin.akreditasi.profil_pimpinan')
            ->with('sukses', 'Profil pimpinan berhasil ditambahkan.');
    }

    public function updateProfilPimpinan(Request $request, ProfilPimpinan $profilPimpinan, LayananKonversiWebp $layananWebp): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'jabatan' => ['required', 'string', 'max:255'],
            'pendidikan_terakhir' => ['nullable', 'in:SD,SLTP,SLTA,D1,D2,D3,S1,S2,S3'],
            'gelar_akademik' => ['nullable', 'string', 'max:100'],
            'institusi_pendidikan' => ['nullable', 'string', 'max:255'],
            'tahun_lulus' => ['nullable', 'integer'],
            'riwayat_diklat' => ['nullable', 'array'],
            'foto' => ['nullable', 'image', 'max:2048'],
            'urutan' => ['nullable', 'integer', 'min:1'],
            'is_aktif' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('foto')) {
            if ($profilPimpinan->foto_url) {
                Storage::disk('public')->delete($profilPimpinan->foto_url);
            }
            $validated['foto_url'] = $layananWebp->konversiDanSimpan(
                $request->file('foto'),
                'akreditasi/pimpinan'
            );
        }

        $urutanDiminta = $request->filled('urutan') ? (int) $request->input('urutan') : (int) $profilPimpinan->urutan;

        DB::transaction(function () use ($profilPimpinan, $validated, $urutanDiminta): void {
            $validated['urutan'] = LayananUrutan::siapkanUrutanSimpan(
                ProfilPimpinan::class,
                $urutanDiminta,
                [],
                $profilPimpinan->id
            );
            $profilPimpinan->update($validated);
        });

        return redirect()->route('admin.akreditasi.profil_pimpinan')
            ->with('sukses', 'Profil pimpinan berhasil diperbarui.');
    }

    public function hapusProfilPimpinan(ProfilPimpinan $profilPimpinan): RedirectResponse
    {
        if ($profilPimpinan->foto_url) {
            Storage::disk('public')->delete($profilPimpinan->foto_url);
        }

        DB::transaction(function () use ($profilPimpinan): void {
            $profilPimpinan->delete();
            LayananUrutan::rapikanUrutan(ProfilPimpinan::class);
        });

        return redirect()->route('admin.akreditasi.profil_pimpinan')
            ->with('sukses', 'Data profil pimpinan berhasil dihapus.');
    }

    // =========================================================================
    // FASE A: STRUKTUR ORGANISASI
    // =========================================================================

    public function strukturOrganisasi(): View
    {
        LayananUrutan::pastikanUnikDanRapat(StrukturOrganisasi::class);
        $data = StrukturOrganisasi::orderBy('urutan')->orderBy('id')->get();

        return view('admin.akreditasi.struktur_organisasi', compact('data'));
    }

    public function simpanStrukturOrganisasi(Request $request, LayananKonversiWebp $layananWebp): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'jabatan' => ['required', 'string', 'max:255'],
            'uraian_tugas' => ['nullable', 'string'],
            'foto' => ['nullable', 'image', 'max:2048'],
            'urutan' => ['nullable', 'integer', 'min:1'],
        ]);

        $fotoUrl = null;
        if ($request->hasFile('foto')) {
            $fotoUrl = $layananWebp->konversiDanSimpan(
                $request->file('foto'),
                'akreditasi/struktur'
            );
        }

        $urutanDiminta = $request->filled('urutan') ? (int) $request->input('urutan') : null;

        DB::transaction(function () use ($validated, $fotoUrl, $urutanDiminta): void {
            $validated['urutan'] = LayananUrutan::siapkanUrutanSimpan(StrukturOrganisasi::class, $urutanDiminta);
            StrukturOrganisasi::create(array_merge($validated, ['foto_url' => $fotoUrl]));
        });

        return redirect()->route('admin.akreditasi.struktur_organisasi')
            ->with('sukses', 'Anggota struktur organisasi berhasil ditambahkan.');
    }

    public function updateStrukturOrganisasi(Request $request, StrukturOrganisasi $strukturOrganisasi, LayananKonversiWebp $layananWebp): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'jabatan' => ['required', 'string', 'max:255'],
            'uraian_tugas' => ['nullable', 'string'],
            'foto' => ['nullable', 'image', 'max:2048'],
            'urutan' => ['nullable', 'integer', 'min:1'],
        ]);

        if ($request->hasFile('foto')) {
            if ($strukturOrganisasi->foto_url) {
                Storage::disk('public')->delete($strukturOrganisasi->foto_url);
            }
            $validated['foto_url'] = $layananWebp->konversiDanSimpan(
                $request->file('foto'),
                'akreditasi/struktur'
            );
        }

        $urutanDiminta = $request->filled('urutan') ? (int) $request->input('urutan') : (int) $strukturOrganisasi->urutan;

        DB::transaction(function () use ($strukturOrganisasi, $validated, $urutanDiminta): void {
            $validated['urutan'] = LayananUrutan::siapkanUrutanSimpan(
                StrukturOrganisasi::class,
                $urutanDiminta,
                [],
                $strukturOrganisasi->id
            );
            $strukturOrganisasi->update($validated);
        });

        return redirect()->route('admin.akreditasi.struktur_organisasi')
            ->with('sukses', 'Data struktur organisasi berhasil diperbarui.');
    }

    public function hapusStrukturOrganisasi(StrukturOrganisasi $strukturOrganisasi): RedirectResponse
    {
        if ($strukturOrganisasi->foto_url) {
            Storage::disk('public')->delete($strukturOrganisasi->foto_url);
        }

        DB::transaction(function () use ($strukturOrganisasi): void {
            $strukturOrganisasi->delete();
            LayananUrutan::rapikanUrutan(StrukturOrganisasi::class);
        });

        return redirect()->route('admin.akreditasi.struktur_organisasi')
            ->with('sukses', 'Data struktur organisasi berhasil dihapus.');
    }

    // =========================================================================
    // FASE A: FORUM MASYARAKAT
    // =========================================================================

    public function forumMasyarakat(): View
    {
        $data = ForumMasyarakat::latest()->get();

        return view('admin.akreditasi.forum_masyarakat', compact('data'));
    }

    public function simpanForumMasyarakat(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_forum' => ['required', 'string', 'max:255'],
            'tanggal_pembentukan' => ['nullable', 'date'],
            'anggota' => ['nullable', 'array'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $dokumenUrl = null;
        if ($request->hasFile('dokumen_sk')) {
            $dokumenUrl = $request->file('dokumen_sk')
                ->store('akreditasi/forum', 'public');
        }

        ForumMasyarakat::create(array_merge($validated, ['dokumen_sk_url' => $dokumenUrl]));

        return redirect()->route('admin.akreditasi.forum_masyarakat')
            ->with('sukses', 'Forum masyarakat berhasil ditambahkan.');
    }

    public function updateForumMasyarakat(Request $request, ForumMasyarakat $forumMasyarakat): RedirectResponse
    {
        $validated = $request->validate([
            'nama_forum' => ['required', 'string', 'max:255'],
            'tanggal_pembentukan' => ['nullable', 'date'],
            'anggota' => ['nullable', 'array'],
            'keterangan' => ['nullable', 'string'],
        ]);

        if ($request->hasFile('dokumen_sk')) {
            if ($forumMasyarakat->dokumen_sk_url) {
                Storage::disk('public')->delete($forumMasyarakat->dokumen_sk_url);
            }
            $validated['dokumen_sk_url'] = $request->file('dokumen_sk')
                ->store('akreditasi/forum', 'public');
        }

        $forumMasyarakat->update($validated);

        return redirect()->route('admin.akreditasi.forum_masyarakat')
            ->with('sukses', 'Data forum masyarakat berhasil diperbarui.');
    }

    public function hapusForumMasyarakat(ForumMasyarakat $forumMasyarakat): RedirectResponse
    {
        if ($forumMasyarakat->dokumen_sk_url) {
            Storage::disk('public')->delete($forumMasyarakat->dokumen_sk_url);
        }
        $forumMasyarakat->delete();

        return redirect()->route('admin.akreditasi.forum_masyarakat')
            ->with('sukses', 'Data forum masyarakat berhasil dihapus.');
    }

    // =========================================================================
    // FASE A: MITRA KERJASAMA
    // =========================================================================

    public function mitraKerjasama(): View
    {
        $data = MitraKerjasama::latest()->get();

        return view('admin.akreditasi.mitra_kerjasama', compact('data'));
    }

    public function simpanMitraKerjasama(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_mitra' => ['required', 'string', 'max:255'],
            'jenis_kerjasama' => ['nullable', 'string', 'max:255'],
            'tanggal_mou' => ['nullable', 'date'],
            'tanggal_berakhir' => ['nullable', 'date', 'after_or_equal:tanggal_mou'],
            'status' => ['required', 'in:aktif,berakhir,proses'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $dokumenUrl = null;
        if ($request->hasFile('dokumen_mou')) {
            $dokumenUrl = $request->file('dokumen_mou')
                ->store('akreditasi/mitra', 'public');
        }

        MitraKerjasama::create(array_merge($validated, ['dokumen_mou_url' => $dokumenUrl]));

        return redirect()->route('admin.akreditasi.mitra_kerjasama')
            ->with('sukses', 'Mitra kerjasama berhasil ditambahkan.');
    }

    public function updateMitraKerjasama(Request $request, MitraKerjasama $mitraKerjasama): RedirectResponse
    {
        $validated = $request->validate([
            'nama_mitra' => ['required', 'string', 'max:255'],
            'jenis_kerjasama' => ['nullable', 'string', 'max:255'],
            'tanggal_mou' => ['nullable', 'date'],
            'tanggal_berakhir' => ['nullable', 'date', 'after_or_equal:tanggal_mou'],
            'status' => ['required', 'in:aktif,berakhir,proses'],
            'keterangan' => ['nullable', 'string'],
        ]);

        if ($request->hasFile('dokumen_mou')) {
            if ($mitraKerjasama->dokumen_mou_url) {
                Storage::disk('public')->delete($mitraKerjasama->dokumen_mou_url);
            }
            $validated['dokumen_mou_url'] = $request->file('dokumen_mou')
                ->store('akreditasi/mitra', 'public');
        }

        $mitraKerjasama->update($validated);

        return redirect()->route('admin.akreditasi.mitra_kerjasama')
            ->with('sukses', 'Data mitra kerjasama berhasil diperbarui.');
    }

    public function hapusMitraKerjasama(MitraKerjasama $mitraKerjasama): RedirectResponse
    {
        if ($mitraKerjasama->dokumen_mou_url) {
            Storage::disk('public')->delete($mitraKerjasama->dokumen_mou_url);
        }
        $mitraKerjasama->delete();

        return redirect()->route('admin.akreditasi.mitra_kerjasama')
            ->with('sukses', 'Data mitra kerjasama berhasil dihapus.');
    }

    // =========================================================================
    // REPOSITORI DOKUMEN AKREDITASI (Lintas Butir)
    // =========================================================================

    public function uploadDokumen(Request $request): RedirectResponse
    {
        $request->validate([
            'butir_ke' => ['required', 'integer', 'min:1', 'max:72'],
        ], [
            'butir_ke.required' => 'Nomor butir akreditasi wajib ditentukan.',
            'butir_ke.integer' => 'Nomor butir akreditasi tidak valid.',
            'butir_ke.min' => 'Nomor butir akreditasi harus berada pada rentang 1 sampai 72.',
            'butir_ke.max' => 'Nomor butir akreditasi harus berada pada rentang 1 sampai 72.',
        ]);

        $butir = (int) $request->input('butir_ke');
        if (! KonfigurasiButirAkreditasi::bolehUpload($butir)) {
            $labelButir = $this->butirLabel[$butir] ?? "Butir {$butir}";

            return back()->with('error', "Butir {$butir} ({$labelButir}) diverifikasi otomatis dari data sistem sehingga tidak memerlukan unggahan bukti fisik terpisah.");
        }

        $cfgButir = KonfigurasiButirAkreditasi::untukButir($butir);
        $standarResmi = (int) $cfgButir['standar'];
        $dokumenLama = DokumenAkreditasi::where('butir_ke', $butir)->first();
        $punyaFileLama = $dokumenLama !== null && ! empty($dokumenLama->file_url);
        $maxKb = (int) $cfgButir['max_size_mb'] * 1024;
        $mimesRule = 'mimes:'.$cfgButir['mimes_laravel'];

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'catatan_admin' => ['nullable', 'string'],
            'file_dokumen' => [
                $punyaFileLama ? 'nullable' : 'required',
                'file',
                $mimesRule,
                'max:'.$maxKb,
            ],
            'status' => ['nullable', 'in:ada,tidak_ada,perlu_diperbarui'],
        ], [
            'judul.required' => 'Judul dokumen bukti fisik wajib diisi.',
            'file_dokumen.required' => "Berkas bukti fisik untuk Butir {$butir} wajib diunggah.",
            'file_dokumen.file' => 'Lampiran bukti fisik harus berupa berkas yang valid.',
            'file_dokumen.mimes' => "Format berkas tidak didukung untuk Butir {$butir}. {$cfgButir['hint']}.",
            'file_dokumen.max' => "Ukuran berkas melebihi batas maksimal {$cfgButir['max_size_mb']} MB.",
        ]);

        $fileUrl = $dokumenLama?->file_url;
        $tipeFile = $dokumenLama?->tipe_file;
        $ukuran = $dokumenLama?->ukuran_file;
        $adaFileBaru = false;

        if ($request->hasFile('file_dokumen')) {
            if ($punyaFileLama) {
                Storage::disk('public')->delete($dokumenLama->file_url);
            }

            $file = $request->file('file_dokumen');
            $ekstensiAsli = strtolower((string) $file->getClientOriginalExtension());
            $tipeFile = $ekstensiAsli !== '' ? $ekstensiAsli : strtolower((string) ($file->extension() ?: 'pdf'));
            $ukuran = $file->getSize();
            $fileUrl = $file->store('akreditasi/dokumen', 'public');
            $adaFileBaru = true;
        }

        $dokumenRecord = DokumenAkreditasi::updateOrCreate(
            ['butir_ke' => $butir],
            [
                'standar' => $standarResmi,
                'judul' => $validated['judul'],
                'deskripsi' => $validated['deskripsi'] ?? null,
                'catatan_admin' => $validated['catatan_admin'] ?? null,
                'status' => $validated['status'] ?? 'ada',
                'file_url' => $fileUrl,
                'tipe_file' => $tipeFile,
                'ukuran_file' => $ukuran,
                'diunggah_oleh' => auth()->id(),
            ],
        );

        if ($adaFileBaru && $fileUrl) {
            app(LayananEkstraksiDokumenTerpadu::class)->ekstrakDanSimpanKeModel($dokumenRecord, $fileUrl, [
                'catatan' => $validated['judul'] ?? '',
            ]);
        }

        Cache::forget(KonfigurasiButirAkreditasi::CACHE_KEY_STATUS);

        return back()->with('sukses', "Dokumen bukti fisik Butir {$butir} berhasil disimpan.");
    }

    public function hapusDokumen(DokumenAkreditasi $dokumenAkreditasi): RedirectResponse
    {
        if ($dokumenAkreditasi->file_url) {
            Storage::disk('public')->delete($dokumenAkreditasi->file_url);
        }
        $butir = $dokumenAkreditasi->butir_ke;
        $dokumenAkreditasi->delete();

        Cache::forget(KonfigurasiButirAkreditasi::CACHE_KEY_STATUS);

        return back()->with('sukses', "Dokumen Butir {$butir} berhasil dihapus.");
    }
}
