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
use App\Services\Akreditasi\LayananAuditAkreditasi;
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
     * Mendelegasikan ke LayananAuditAkreditasi (SSOT tunggal Admin, Kepala Sekolah, dan Asesor).
     */
    public function hitungStatusAkreditasi(bool $useCache = true, string $konteksPeran = 'admin'): array
    {
        return app(LayananAuditAkreditasi::class)->hitungStatus($useCache, $konteksPeran);
    }

    public function dashboard(): View
    {
        $status = $this->hitungStatusAkreditasi(true, 'admin');

        return view('admin.akreditasi.index', $status);
    }

    public function cetakAudit(): View
    {
        $status = $this->hitungStatusAkreditasi(true, 'admin');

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
            $labelButir = LayananAuditAkreditasi::BUTIR_LABEL[$butir] ?? "Butir {$butir}";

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
