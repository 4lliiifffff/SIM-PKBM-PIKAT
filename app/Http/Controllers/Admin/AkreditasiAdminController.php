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
use App\Models\JurnalDetail;
use App\Models\JurnalTransaksi;
use App\Models\KalenderPendidikan;
use App\Models\KeikutsertaanUjianNasional;
use App\Models\KepemilikanGedung;
use App\Models\KurikulumProgram;
use App\Models\LaporanKeuangan;
use App\Models\MataPelajaran;
use App\Models\MitraKerjasama;
use App\Models\MonevInternal;
use App\Models\Penghargaan;
use App\Models\Pengguna;
use App\Models\PesertaDidik;
use App\Models\PresensiPendidik;
use App\Models\ProfilPimpinan;
use App\Models\ProgramPendidikan;
use App\Models\RencanaPembelajaran;
use App\Models\RencanaKerja;
use App\Models\Rombel;
use App\Models\Ruangan;
use App\Models\Silabus;
use App\Models\StrukturOrganisasi;
use App\Models\SumberDana;
use App\Models\TahunAjaran;
use App\Services\LayananKonversiWebp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AkreditasiAdminController extends Controller
{
    // =========================================================================
    // FASE H: DASHBOARD AKREDITASI - Progress 72 Butir
    // =========================================================================

    public function dashboard(): View
    {
        // Deteksi otomatis status per standar berdasarkan keberadaan data
        $cekData = [
            // Standar 1 - SKL
            1  => ProgramPendidikan::whereNotNull('skl')->exists(),
            2  => ProgramPendidikan::whereNotNull('capaian_pembelajaran')->exists(),
            // Standar 2 - Isi
            3  => ProgramPendidikan::count() >= 3,
            4  => DesaBinaan::exists(),
            5  => KurikulumProgram::exists(),
            6  => KurikulumProgram::whereNotNull('acuan_regulasi')->exists(),
            7  => KurikulumProgram::whereNotNull('tanggal_revisi')->exists(),
            8  => KurikulumProgram::where('jam_tatap_muka', '>', 0)->exists(),
            9  => KurikulumProgram::where('persen_teori', '>', 0)->exists(),
            10 => KalenderPendidikan::exists(),
            // Standar 3 - Proses
            11 => Silabus::exists(),
            12 => RencanaPembelajaran::exists(),
            13 => RencanaPembelajaran::exists(),
            14 => Rombel::whereNotNull('pola_kelas')->exists(),
            15 => RencanaPembelajaran::whereNotNull('metode_pembelajaran')->exists(),
            16 => \App\Models\RaporAkademik::where('hadir', '>', 0)->exists(),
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
            29 => \App\Models\KepemilikanGedung::exists(),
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
            54 => MonevInternal::whereNotNull('rekomendasi')->exists() || \App\Models\Postingan::exists(),
            55 => JurnalTransaksi::exists() || AkunKeuangan::exists(),
            56 => BospBundelTahunan::exists() || BospLampiranPdf::exists(),
            57 => BospBundelTahunan::whereNotNull('file_bundel_pdf_path')->exists() || BospLampiranPdf::exists(),
            // Standar 7 - Pembiayaan
            58 => SumberDana::exists() || AkunKeuangan::where('kategori', 'pendapatan')->exists(),
            59 => SumberDana::count() >= 2 || AkunKeuangan::where('kode_akun', 'like', '4%')->count() >= 2,
            60 => SumberDana::whereNotNull('dokumen_url')->exists() || BospLampiranPdf::where('kategori_lampiran', 'rkas')->exists(),
            61 => Pengguna::whereIn('peran', ['admin', 'kepala_sekolah'])->exists(),
            62 => JurnalTransaksi::exists() || AkunKeuangan::exists(),
            // Standar 8 - Penilaian
            63 => MataPelajaran::where('kkm', '>', 0)->exists() || MataPelajaran::exists(),
            64 => \App\Models\NilaiAkademik::exists() || MataPelajaran::exists(),
            65 => KeikutsertaanUjianNasional::exists(),
            66 => \App\Models\RaporAkademik::whereNotNull('keputusan_akhir')->exists() || KeikutsertaanUjianNasional::exists(),
            67 => \App\Models\RaporAkademik::exists() || KeikutsertaanUjianNasional::exists(),
            68 => PesertaDidik::where('status_siswa', 'lulus')->exists() || KeikutsertaanUjianNasional::where('jumlah_lulus', '>', 0)->exists(),
            69 => Penghargaan::whereIn('penerima_tipe', ['pendidik', 'lembaga'])->exists(),
            70 => Penghargaan::where('penerima_tipe', 'peserta_didik')->exists() || Penghargaan::exists(),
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

        // Ambil dokumen yang sudah diupload dari repositori
        $dokumenAda = DokumenAkreditasi::where('status', 'ada')->pluck('butir_ke')->toArray();

        // Hitung progress per standar
        $progressStandar = [];
        foreach ($pemetaanStandar as $standar => $butirList) {
            $terpenuhi = 0;
            foreach ($butirList as $butir) {
                if (($cekData[$butir] ?? false) || in_array($butir, $dokumenAda)) {
                    $terpenuhi++;
                }
            }
            $total = count($butirList);
            $progressStandar[$standar] = [
                'label'      => $labelStandar[$standar],
                'terpenuhi'  => $terpenuhi,
                'total'      => $total,
                'persen'     => $total > 0 ? round($terpenuhi / $total * 100) : 0,
                'butir_list' => $butirList,
            ];
        }

        $totalTerpenuhi = count(array_filter($cekData));
        $totalButir     = count($cekData);

        // Ambil data dokumen fisik terunggah dikelompokkan per butir
        $dokumenPerButir = DokumenAkreditasi::with('pengunggah')->get()->keyBy('butir_ke');

        $subModulMap = [
            1  => ['nama' => 'Kurikulum & RPP (Tab SKL)', 'url' => route('admin.akreditasi.kurikulum.index'), 'modul' => 'Kurikulum & SKL'],
            2  => ['nama' => 'Kurikulum & RPP (Tab SKL)', 'url' => route('admin.akreditasi.kurikulum.index'), 'modul' => 'Kurikulum & SKL'],
            3  => ['nama' => 'Kurikulum Program', 'url' => route('admin.akreditasi.kurikulum.index'), 'modul' => 'Kurikulum'],
            4  => ['nama' => 'Desa Binaan Lembaga', 'url' => route('admin.akreditasi.kurikulum.index'), 'modul' => 'Kurikulum'],
            5  => ['nama' => 'Kurikulum Program', 'url' => route('admin.akreditasi.kurikulum.index'), 'modul' => 'Kurikulum'],
            6  => ['nama' => 'Regulasi Acuan Kurikulum', 'url' => route('admin.akreditasi.kurikulum.index'), 'modul' => 'Kurikulum'],
            7  => ['nama' => 'Peninjauan Kurikulum', 'url' => route('admin.akreditasi.kurikulum.index'), 'modul' => 'Kurikulum'],
            8  => ['nama' => 'Alokasi Jam Belajar', 'url' => route('admin.akreditasi.kurikulum.index'), 'modul' => 'Kurikulum'],
            9  => ['nama' => 'Proporsi Jam Belajar', 'url' => route('admin.akreditasi.kurikulum.index'), 'modul' => 'Kurikulum'],
            10 => ['nama' => 'Kalender Pendidikan', 'url' => route('admin.akreditasi.kurikulum.index'), 'modul' => 'Kurikulum'],
            11 => ['nama' => 'Silabus Mata Pelajaran', 'url' => route('admin.akreditasi.kurikulum.index'), 'modul' => 'Kurikulum'],
            12 => ['nama' => 'Modul Ajar / RPP', 'url' => route('admin.akreditasi.kurikulum.index'), 'modul' => 'Kurikulum'],
            13 => ['nama' => 'Modul Ajar / RPP', 'url' => route('admin.akreditasi.kurikulum.index'), 'modul' => 'Kurikulum'],
            14 => ['nama' => 'Buku Induk & Rombel', 'url' => route('admin.buku_induk.index'), 'modul' => 'Buku Induk'],
            15 => ['nama' => 'Metode Pembelajaran Interaktif', 'url' => route('admin.akreditasi.kurikulum.index'), 'modul' => 'Kurikulum'],
            16 => ['nama' => 'Buku Induk & Presensi Siswa', 'url' => route('admin.buku_induk.index'), 'modul' => 'Buku Induk'],
            17 => ['nama' => 'Manajemen SDM & Tutor', 'url' => route('admin.pengguna.index'), 'modul' => 'SDM Pendidik'],
            18 => ['nama' => 'Kualifikasi Pendidik/Tutor', 'url' => route('admin.pengguna.index'), 'modul' => 'SDM Pendidik'],
            19 => ['nama' => 'Sertifikasi Pendidik', 'url' => route('admin.pengguna.index'), 'modul' => 'SDM Pendidik'],
            20 => ['nama' => 'Pengalaman Tutor', 'url' => route('admin.pengguna.index'), 'modul' => 'SDM Pendidik'],
            21 => ['nama' => 'Kualifikasi Tendik', 'url' => route('admin.pengguna.index'), 'modul' => 'SDM Tendik'],
            22 => ['nama' => 'Pelatihan & Diklat Tendik', 'url' => route('admin.pengguna.index'), 'modul' => 'SDM Tendik'],
            23 => ['nama' => 'Pengalaman Kerja Tendik', 'url' => route('admin.pengguna.index'), 'modul' => 'SDM Tendik'],
            24 => ['nama' => 'Peralatan Pembelajaran', 'url' => route('admin.akreditasi.sarpras.index'), 'modul' => 'Sarpras'],
            25 => ['nama' => 'Bahan Ajar & Modul', 'url' => route('admin.akreditasi.sarpras.index'), 'modul' => 'Sarpras'],
            26 => ['nama' => 'Daftar Buku & Modul Teks', 'url' => route('admin.akreditasi.sarpras.index'), 'modul' => 'Sarpras'],
            27 => ['nama' => 'Peralatan Praktik / Vokasi', 'url' => route('admin.akreditasi.sarpras.index'), 'modul' => 'Sarpras'],
            28 => ['nama' => 'Ruang Teori & Lab IT', 'url' => route('admin.akreditasi.sarpras.index'), 'modul' => 'Sarpras'],
            29 => ['nama' => 'Kepemilikan Gedung (SHM)', 'url' => route('admin.akreditasi.sarpras.index'), 'modul' => 'Sarpras'],
            30 => ['nama' => 'Profil Pimpinan', 'url' => route('admin.akreditasi.profil_pimpinan'), 'modul' => 'Profil Pimpinan'],
            31 => ['nama' => 'Diklat Pimpinan', 'url' => route('admin.akreditasi.profil_pimpinan'), 'modul' => 'Profil Pimpinan'],
            32 => ['nama' => 'Forum Masyarakat', 'url' => route('admin.akreditasi.forum_masyarakat'), 'modul' => 'Forum Masyarakat'],
            33 => ['nama' => 'SK Forum Masyarakat', 'url' => route('admin.akreditasi.forum_masyarakat'), 'modul' => 'Forum Masyarakat'],
            34 => ['nama' => 'CMS Visi Lembaga', 'url' => route('admin.cms.pengaturan.index'), 'modul' => 'Pengaturan CMS'],
            35 => ['nama' => 'CMS Misi Lembaga', 'url' => route('admin.cms.pengaturan.index'), 'modul' => 'Pengaturan CMS'],
            36 => ['nama' => 'CMS Tujuan Lembaga', 'url' => route('admin.cms.pengaturan.index'), 'modul' => 'Pengaturan CMS'],
            37 => ['nama' => 'Desa Binaan Terkait Visi', 'url' => route('admin.akreditasi.kurikulum.index'), 'modul' => 'Kurikulum'],
            38 => ['nama' => 'Renstra 5 Tahun', 'url' => route('admin.akreditasi.pengelolaan.index'), 'modul' => 'Pengelolaan'],
            39 => ['nama' => 'RKT Rencana Kerja Tahunan', 'url' => route('admin.akreditasi.pengelolaan.index'), 'modul' => 'Pengelolaan'],
            40 => ['nama' => 'Rencana Pengembangan Dana', 'url' => route('admin.keuangan.index'), 'modul' => 'Keuangan'],
            41 => ['nama' => 'Survei IKBM', 'url' => route('admin.akreditasi.pengelolaan.index'), 'modul' => 'Pengelolaan'],
            42 => ['nama' => 'Pemanfaatan Hasil IKBM', 'url' => route('admin.akreditasi.pengelolaan.index'), 'modul' => 'Pengelolaan'],
            43 => ['nama' => 'Keterlibatan Masyarakat', 'url' => route('admin.akreditasi.pengelolaan.index'), 'modul' => 'Pengelolaan'],
            44 => ['nama' => 'Identitas & Papan Nama', 'url' => route('admin.akreditasi.sarpras.index'), 'modul' => 'Sarpras'],
            45 => ['nama' => 'Struktur Organisasi', 'url' => route('admin.akreditasi.struktur_organisasi'), 'modul' => 'Struktur Organisasi'],
            46 => ['nama' => 'Uraian Tugas PTK', 'url' => route('admin.akreditasi.struktur_organisasi'), 'modul' => 'Struktur Organisasi'],
            47 => ['nama' => 'Mitra Kerjasama (MoU)', 'url' => route('admin.akreditasi.mitra_kerjasama'), 'modul' => 'Mitra Kerjasama'],
            48 => ['nama' => 'Jadwal Kegiatan Rutin', 'url' => route('admin.akreditasi.pengelolaan.index'), 'modul' => 'Pengelolaan'],
            49 => ['nama' => 'Rombongan Belajar', 'url' => route('admin.buku_induk.index'), 'modul' => 'Buku Induk'],
            50 => ['nama' => 'Kesinambungan Program', 'url' => route('admin.akreditasi.pengelolaan.index'), 'modul' => 'Pengelolaan'],
            51 => ['nama' => 'Monev Internal (TPMI)', 'url' => route('admin.akreditasi.pengelolaan.index'), 'modul' => 'Pengelolaan'],
            52 => ['nama' => 'Laporan Hasil Monev', 'url' => route('admin.akreditasi.pengelolaan.index'), 'modul' => 'Pengelolaan'],
            53 => ['nama' => 'Metode Monev Internal', 'url' => route('admin.akreditasi.pengelolaan.index'), 'modul' => 'Pengelolaan'],
            54 => ['nama' => 'Rekomendasi Tindak Lanjut', 'url' => route('admin.akreditasi.pengelolaan.index'), 'modul' => 'Pengelolaan'],
            55 => ['nama' => 'Laporan Keuangan Periodik', 'url' => route('admin.keuangan.index'), 'modul' => 'Keuangan & Akuntansi'],
            56 => ['nama' => 'Dokumen LPJ BOSP', 'url' => route('admin.bosp.index'), 'modul' => 'BOSP & LPJ'],
            57 => ['nama' => 'Pengesahan LPJ Dinas', 'url' => route('admin.bosp.index'), 'modul' => 'BOSP & LPJ'],
            58 => ['nama' => 'Sumber Dana BOSP/APBD', 'url' => route('admin.keuangan.index'), 'modul' => 'Keuangan & Pendapatan'],
            59 => ['nama' => 'Sumber Dana Swadana & CSR', 'url' => route('admin.keuangan.index'), 'modul' => 'Keuangan & Pendapatan'],
            60 => ['nama' => 'Rencana Pengembangan Anggaran (RKAS)', 'url' => route('admin.bosp.index'), 'modul' => 'BOSP & RKAS'],
            61 => ['nama' => 'Pengadministrasian Keuangan & Bendahara', 'url' => route('admin.pengguna.index'), 'modul' => 'SDM & Bendahara'],
            62 => ['nama' => 'Buku Kas Umum & Buku Besar', 'url' => route('admin.keuangan.index'), 'modul' => 'Buku Besar Akuntansi'],
            63 => ['nama' => 'Pedoman Penilaian & KKM', 'url' => route('admin.akreditasi.kurikulum.index'), 'modul' => 'Kurikulum'],
            64 => ['nama' => 'Nilai Akademik Warga Belajar', 'url' => route('admin.buku_induk.index'), 'modul' => 'Buku Induk'],
            65 => ['nama' => 'Keikutsertaan Asesmen / UPK', 'url' => route('admin.buku_induk.index'), 'modul' => 'Asesmen & Ujian'],
            66 => ['nama' => 'Evaluasi Akhir & Kelulusan', 'url' => route('admin.buku_induk.index'), 'modul' => 'Buku Induk'],
            67 => ['nama' => 'Rapor Hasil Belajar', 'url' => route('admin.buku_induk.index'), 'modul' => 'Buku Induk'],
            68 => ['nama' => 'Data Lulusan / Alumni', 'url' => route('admin.buku_induk.index'), 'modul' => 'Buku Induk'],
            69 => ['nama' => 'Penghargaan Pendidik', 'url' => route('admin.akreditasi.sarpras.index'), 'modul' => 'Prestasi Pendidik'],
            70 => ['nama' => 'Penghargaan Peserta Didik', 'url' => route('admin.akreditasi.sarpras.index'), 'modul' => 'Prestasi Peserta Didik'],
            71 => ['nama' => 'Penghargaan Tendik', 'url' => route('admin.akreditasi.sarpras.index'), 'modul' => 'Prestasi Tendik'],
            72 => ['nama' => 'Penghargaan Lembaga PKBM', 'url' => route('admin.akreditasi.sarpras.index'), 'modul' => 'Prestasi Lembaga'],
        ];

        return view('admin.akreditasi.index', compact(
            'cekData', 'progressStandar', 'totalTerpenuhi', 'totalButir', 'dokumenAda', 'dokumenPerButir', 'subModulMap'
        ));
    }

    // =========================================================================
    // FASE A: PROFIL PIMPINAN
    // =========================================================================

    public function profilPimpinan(): View
    {
        $data = ProfilPimpinan::orderBy('urutan')->get();
        return view('admin.akreditasi.profil_pimpinan', compact('data'));
    }

    public function simpanProfilPimpinan(Request $request, LayananKonversiWebp $layananWebp): RedirectResponse
    {
        $validated = $request->validate([
            'nama'                 => ['required', 'string', 'max:255'],
            'jabatan'              => ['required', 'string', 'max:255'],
            'pendidikan_terakhir'  => ['nullable', 'in:SD,SLTP,SLTA,D1,D2,D3,S1,S2,S3'],
            'gelar_akademik'       => ['nullable', 'string', 'max:100'],
            'institusi_pendidikan' => ['nullable', 'string', 'max:255'],
            'tahun_lulus'          => ['nullable', 'integer', 'min:1950', 'max:' . date('Y')],
            'riwayat_diklat'       => ['nullable', 'array'],
            'foto'                 => ['nullable', 'image', 'max:2048'],
            'urutan'               => ['nullable', 'integer'],
            'is_aktif'             => ['nullable', 'boolean'],
        ]);

        $fotoUrl = null;
        if ($request->hasFile('foto')) {
            $fotoUrl = $layananWebp->konversiDanSimpan(
                $request->file('foto'),
                'akreditasi/pimpinan'
            );
        }

        ProfilPimpinan::create(array_merge($validated, ['foto_url' => $fotoUrl]));

        return redirect()->route('admin.akreditasi.profil_pimpinan')
            ->with('sukses', 'Profil pimpinan berhasil ditambahkan.');
    }

    public function updateProfilPimpinan(Request $request, ProfilPimpinan $profilPimpinan, LayananKonversiWebp $layananWebp): RedirectResponse
    {
        $validated = $request->validate([
            'nama'                 => ['required', 'string', 'max:255'],
            'jabatan'              => ['required', 'string', 'max:255'],
            'pendidikan_terakhir'  => ['nullable', 'in:SD,SLTP,SLTA,D1,D2,D3,S1,S2,S3'],
            'gelar_akademik'       => ['nullable', 'string', 'max:100'],
            'institusi_pendidikan' => ['nullable', 'string', 'max:255'],
            'tahun_lulus'          => ['nullable', 'integer'],
            'riwayat_diklat'       => ['nullable', 'array'],
            'foto'                 => ['nullable', 'image', 'max:2048'],
            'urutan'               => ['nullable', 'integer'],
            'is_aktif'             => ['nullable', 'boolean'],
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

        $profilPimpinan->update($validated);

        return redirect()->route('admin.akreditasi.profil_pimpinan')
            ->with('sukses', 'Profil pimpinan berhasil diperbarui.');
    }

    public function hapusProfilPimpinan(ProfilPimpinan $profilPimpinan): RedirectResponse
    {
        if ($profilPimpinan->foto_url) {
            Storage::disk('public')->delete($profilPimpinan->foto_url);
        }
        $profilPimpinan->delete();
        return redirect()->route('admin.akreditasi.profil_pimpinan')
            ->with('sukses', 'Data profil pimpinan berhasil dihapus.');
    }

    // =========================================================================
    // FASE A: STRUKTUR ORGANISASI
    // =========================================================================

    public function strukturOrganisasi(): View
    {
        $data = StrukturOrganisasi::orderBy('urutan')->get();
        return view('admin.akreditasi.struktur_organisasi', compact('data'));
    }

    public function simpanStrukturOrganisasi(Request $request, LayananKonversiWebp $layananWebp): RedirectResponse
    {
        $validated = $request->validate([
            'nama'         => ['required', 'string', 'max:255'],
            'jabatan'      => ['required', 'string', 'max:255'],
            'uraian_tugas' => ['nullable', 'string'],
            'foto'         => ['nullable', 'image', 'max:2048'],
            'urutan'       => ['nullable', 'integer'],
        ]);

        $fotoUrl = null;
        if ($request->hasFile('foto')) {
            $fotoUrl = $layananWebp->konversiDanSimpan(
                $request->file('foto'),
                'akreditasi/struktur'
            );
        }

        StrukturOrganisasi::create(array_merge($validated, ['foto_url' => $fotoUrl]));

        return redirect()->route('admin.akreditasi.struktur_organisasi')
            ->with('sukses', 'Anggota struktur organisasi berhasil ditambahkan.');
    }

    public function updateStrukturOrganisasi(Request $request, StrukturOrganisasi $strukturOrganisasi, LayananKonversiWebp $layananWebp): RedirectResponse
    {
        $validated = $request->validate([
            'nama'         => ['required', 'string', 'max:255'],
            'jabatan'      => ['required', 'string', 'max:255'],
            'uraian_tugas' => ['nullable', 'string'],
            'foto'         => ['nullable', 'image', 'max:2048'],
            'urutan'       => ['nullable', 'integer'],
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

        $strukturOrganisasi->update($validated);

        return redirect()->route('admin.akreditasi.struktur_organisasi')
            ->with('sukses', 'Data struktur organisasi berhasil diperbarui.');
    }

    public function hapusStrukturOrganisasi(StrukturOrganisasi $strukturOrganisasi): RedirectResponse
    {
        if ($strukturOrganisasi->foto_url) {
            Storage::disk('public')->delete($strukturOrganisasi->foto_url);
        }
        $strukturOrganisasi->delete();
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
            'nama_forum'           => ['required', 'string', 'max:255'],
            'tanggal_pembentukan'  => ['nullable', 'date'],
            'anggota'              => ['nullable', 'array'],
            'keterangan'           => ['nullable', 'string'],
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
            'nama_forum'          => ['required', 'string', 'max:255'],
            'tanggal_pembentukan' => ['nullable', 'date'],
            'anggota'             => ['nullable', 'array'],
            'keterangan'          => ['nullable', 'string'],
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
            'nama_mitra'      => ['required', 'string', 'max:255'],
            'jenis_kerjasama' => ['nullable', 'string', 'max:255'],
            'tanggal_mou'     => ['nullable', 'date'],
            'tanggal_berakhir'=> ['nullable', 'date', 'after_or_equal:tanggal_mou'],
            'status'          => ['required', 'in:aktif,berakhir,proses'],
            'keterangan'      => ['nullable', 'string'],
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
            'nama_mitra'       => ['required', 'string', 'max:255'],
            'jenis_kerjasama'  => ['nullable', 'string', 'max:255'],
            'tanggal_mou'      => ['nullable', 'date'],
            'tanggal_berakhir' => ['nullable', 'date', 'after_or_equal:tanggal_mou'],
            'status'           => ['required', 'in:aktif,berakhir,proses'],
            'keterangan'       => ['nullable', 'string'],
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
        $validated = $request->validate([
            'standar'       => ['required', 'integer', 'min:1', 'max:8'],
            'butir_ke'      => ['required', 'integer', 'min:1', 'max:72'],
            'judul'         => ['required', 'string', 'max:255'],
            'deskripsi'     => ['nullable', 'string'],
            'catatan_admin' => ['nullable', 'string'],
            'file_dokumen'  => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp,xlsx,docx', 'max:10240'],
            'status'        => ['required', 'in:ada,tidak_ada,perlu_diperbarui'],
        ]);

        $fileUrl  = null;
        $tipeFile = null;
        $ukuran   = null;

        if ($request->hasFile('file_dokumen')) {
            $file     = $request->file('file_dokumen');
            $tipeFile = $file->getClientOriginalExtension();
            $ukuran   = $file->getSize();
            $fileUrl  = $file->store('akreditasi/dokumen', 'public');
        }

        $dokumenRecord = DokumenAkreditasi::updateOrCreate(
            ['standar' => $validated['standar'], 'butir_ke' => $validated['butir_ke']],
            array_merge($validated, [
                'file_url'     => $fileUrl,
                'tipe_file'    => $tipeFile,
                'ukuran_file'  => $ukuran,
                'diunggah_oleh' => auth()->id(),
            ]),
        );

        if ($fileUrl) {
            app(\App\Services\Kearsipan\LayananEkstraksiDokumenTerpadu::class)->ekstrakDanSimpanKeModel($dokumenRecord, $fileUrl, [
                'catatan' => $validated['judul'] ?? '',
            ]);
        }

        return back()->with('sukses', "Dokumen Butir {$validated['butir_ke']} berhasil disimpan.");
    }

    public function hapusDokumen(DokumenAkreditasi $dokumenAkreditasi): RedirectResponse
    {
        if ($dokumenAkreditasi->file_url) {
            Storage::disk('public')->delete($dokumenAkreditasi->file_url);
        }
        $butir = $dokumenAkreditasi->butir_ke;
        $dokumenAkreditasi->delete();

        return back()->with('sukses', "Dokumen Butir {$butir} berhasil dihapus.");
    }
}
