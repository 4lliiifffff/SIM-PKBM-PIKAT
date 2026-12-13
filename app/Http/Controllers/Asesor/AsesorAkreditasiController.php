<?php

declare(strict_types=1);

namespace App\Http\Controllers\Asesor;

use App\Http\Controllers\Controller;
use App\Models\BahanAjar;
use App\Models\BospBundelTahunan;
use App\Models\BospLampiranPdf;
use App\Models\DesaBinaan;
use App\Models\DokumenAkreditasi;
use App\Models\ForumMasyarakat;
use App\Models\IdentifikasiKebutuhanBelajar;
use App\Models\InventarisPeralatan;
use App\Models\JadwalKegiatan;
use App\Models\KalenderPendidikan;
use App\Models\KeikutsertaanUjianNasional;
use App\Models\KepemilikanGedung;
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
use App\Services\Akademik\LayananRingkasanAkademik;
use App\Services\Akreditasi\LayananAuditAkreditasi;
use App\Services\Keuangan\LayananRingkasanKeuangan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller Portal Asesor Akreditasi BAN-PDM (100% Read-Only / Hanya Lihat).
 * Seluruh endpoint murni pembacaan data, pratinjau/unduh bukti akreditasi, dan cetak A4.
 */
class AsesorAkreditasiController extends Controller
{
    public function __construct(
        protected LayananAuditAkreditasi $layananAudit,
        protected LayananRingkasanAkademik $layananAkademik,
        protected LayananRingkasanKeuangan $layananKeuangan,
    ) {}

    /**
     * 1. Dashboard Ringkasan Audit Kesiapan 8 Standar & Profil Lembaga.
     */
    public function dashboard(): View
    {
        $status = $this->layananAudit->hitungStatus(true, 'asesor');
        $ringkasanMurid = $this->layananAkademik->ringkasanMurid();
        $ringkasanPtk = $this->layananAkademik->ringkasanPtk();
        $ringkasanRapor = $this->layananAkademik->ringkasanRapor();
        $tahunAjaranAktif = $this->layananAkademik->tahunAjaranAktif();
        $ringkasanKeuangan = $this->layananKeuangan->ringkasanEksekutif();

        $identitasLembaga = [
            'nama_lembaga' => setting('nama_lembaga', 'PKBM Pintar Berbakat'),
            'npsn' => setting('npsn', '-'),
            'ijin_operasional' => setting('ijin_operasional', '-'),
            'status_akreditasi' => setting('status_akreditasi', '-'),
            'tahun_berdiri' => setting('tahun_berdiri', '-'),
            'alamat_lembaga' => setting('alamat_lembaga', '-'),
            'kepala_sekolah' => nama_kepala_sekolah(),
            'nip_kepala_sekolah' => nip_kepala_sekolah(),
            'visi' => trim((string) setting('visi', '')),
            'misi' => trim((string) setting('misi', '')),
            'tujuan_lembaga' => trim((string) setting('tujuan_lembaga', '')),
            'renstra_ringkasan' => trim((string) setting('renstra_ringkasan', '')),
        ];

        return view('asesor.dashboard', array_merge($status, [
            'identitasLembaga' => $identitasLembaga,
            'ringkasanMurid' => $ringkasanMurid,
            'ringkasanPtk' => $ringkasanPtk,
            'ringkasanRapor' => $ringkasanRapor,
            'tahunAjaranAktif' => $tahunAjaranAktif,
            'ringkasanKeuangan' => $ringkasanKeuangan,
        ]));
    }

    /**
     * 2. Matriks Verifikasi 72 Butir & Repositori Dokumen Bukti Fisik.
     */
    public function butir(): View
    {
        $status = $this->layananAudit->hitungStatus(true, 'asesor');
        $dokumenList = $status['dokumenPerButir']
            ->filter(fn ($d) => ! empty($d->file_url))
            ->sortBy('butir_ke');

        return view('asesor.butir', array_merge($status, [
            'dokumenList' => $dokumenList,
        ]));
    }

    /**
     * 3. Audit Standar 1, 2, 3: SKL, Isi, dan Proses (Butir 1-17).
     */
    public function kurikulum(Request $request): View
    {
        $tabAktif = (string) $request->query('tab', 'skl');
        if (! in_array($tabAktif, ['skl', 'kurikulum', 'silabus', 'rpp', 'kalender', 'desa', 'kehadiran'], true)) {
            $tabAktif = 'skl';
        }

        $program = ProgramPendidikan::orderBy('urutan')->orderBy('judul')->get();
        $kurikulum = KurikulumProgram::with('programPendidikan')->latest('id')->get();
        $silabus = Silabus::with('mataPelajaran')->latest('id')->paginate(15, ['*'], 'halaman_silabus')->withQueryString();
        $rpp = RencanaPembelajaran::with(['mataPelajaran', 'tutor:id,nama', 'rombel'])->latest('id')->paginate(15, ['*'], 'halaman_rpp')->withQueryString();
        $kalender = KalenderPendidikan::with('tahunAjaran')->orderBy('tanggal_mulai')->get();
        $desaBinaan = DesaBinaan::latest('id')->get();

        // Rekap agregat rombel & kehadiran murid Butir 14 & 16 (bebas PII individu)
        $rombelList = Rombel::with(['tahunAjaran', 'waliTutor:id,nama'])
            ->orderBy('program')
            ->orderBy('tingkat')
            ->get();

        $rekapKehadiranRombel = DB::table('rapor_akademik')
            ->select(
                'rombel_id',
                DB::raw('COUNT(DISTINCT murid_id) as jumlah_murid'),
                DB::raw('COALESCE(SUM(hadir), 0) as total_hadir'),
                DB::raw('COALESCE(SUM(sakit), 0) as total_sakit'),
                DB::raw('COALESCE(SUM(izin), 0) as total_izin'),
                DB::raw('COALESCE(SUM(alpa), 0) as total_alpa')
            )
            ->groupBy('rombel_id')
            ->get()
            ->keyBy('rombel_id');

        $presensiPendidik = PresensiPendidik::with(['tutor:id,nama', 'rombel', 'mataPelajaran'])
            ->latest('tanggal')
            ->paginate(15, ['*'], 'halaman_presensi')
            ->withQueryString();

        return view('asesor.kurikulum', compact(
            'tabAktif',
            'program',
            'kurikulum',
            'silabus',
            'rpp',
            'kalender',
            'desaBinaan',
            'rombelList',
            'rekapKehadiranRombel',
            'presensiPendidik',
        ));
    }

    /**
     * 4. Audit Standar 4 & 5: PTK dan Sarana Prasarana (Butir 18-29).
     */
    public function ptkSarpras(Request $request): View
    {
        $tabAktif = (string) $request->query('tab', 'pendidik');
        if (! in_array($tabAktif, ['pendidik', 'tendik', 'inventaris', 'bahan', 'ruangan'], true)) {
            $tabAktif = 'pendidik';
        }

        // Kolom non-sensitif PTK (mengecualikan email pribadi, kata sandi, dan akun asesor)
        $kolomPtk = [
            'id', 'nama', 'peran', 'status', 'nomor_nuptk',
            'pendidikan_terakhir', 'gelar_akademik', 'institusi_pendidikan',
            'tahun_lulus_pendidikan', 'pengalaman_tahun',
            'riwayat_sertifikasi', 'riwayat_diklat',
        ];

        $pendidik = Pengguna::where('peran', 'tutor')
            ->orderBy('nama')
            ->get($kolomPtk);

        $tendik = Pengguna::whereIn('peran', ['admin', 'kepala_sekolah'])
            ->orderBy('nama')
            ->get($kolomPtk);

        $inventaris = InventarisPeralatan::latest('id')->paginate(15, ['*'], 'halaman_inventaris')->withQueryString();
        $bahanAjar = BahanAjar::with('mataPelajaran')->latest('id')->paginate(15, ['*'], 'halaman_bahan')->withQueryString();
        $ruangan = Ruangan::orderBy('nama_ruangan')->get();
        $gedung = KepemilikanGedung::latest('id')->get();

        $statistik = [
            'total_pendidik' => $pendidik->count(),
            'pendidik_s1_plus' => $pendidik->whereIn('pendidikan_terakhir', ['D4', 'S1', 'S2', 'S3'])->count(),
            'total_tendik' => $tendik->count(),
            'total_inventaris' => InventarisPeralatan::count(),
            'total_bahan_ajar' => BahanAjar::count(),
            'total_ruangan' => $ruangan->count(),
            'total_luas_m2' => (float) $ruangan->sum('luas_m2'),
        ];

        return view('asesor.ptk_sarpras', compact(
            'tabAktif',
            'pendidik',
            'tendik',
            'inventaris',
            'bahanAjar',
            'ruangan',
            'gedung',
            'statistik',
        ));
    }

    /**
     * 5. Audit Standar 6: Standar Pengelolaan Lembaga (Butir 30-57).
     */
    public function pengelolaan(Request $request): View
    {
        $tabAktif = (string) $request->query('tab', 'pimpinan');
        if (! in_array($tabAktif, ['pimpinan', 'struktur', 'rencana', 'forum', 'ikbm', 'mitra', 'monev'], true)) {
            $tabAktif = 'pimpinan';
        }

        $pimpinan = ProfilPimpinan::orderBy('id')->get();
        $struktur = StrukturOrganisasi::orderBy('urutan')->orderBy('id')->get();
        $rencanaKerja = RencanaKerja::orderByDesc('tahun')->get();
        $forumMasyarakat = ForumMasyarakat::latest('id')->get();
        $ikbm = IdentifikasiKebutuhanBelajar::latest('tanggal_pelaksanaan')->get();
        $mitra = MitraKerjasama::latest('id')->get();
        $jadwal = JadwalKegiatan::orderByDesc('tanggal_mulai')->get();
        $monev = MonevInternal::with('tahunAjaran')->latest('tanggal')->get();
        $tahunAjaran = TahunAjaran::orderByDesc('tanggal_mulai')->get();

        $visiMisi = [
            'visi' => trim((string) setting('visi', '')),
            'misi' => trim((string) setting('misi', '')),
            'tujuan_lembaga' => trim((string) setting('tujuan_lembaga', '')),
            'renstra_ringkasan' => trim((string) setting('renstra_ringkasan', '')),
        ];

        return view('asesor.pengelolaan', compact(
            'tabAktif',
            'pimpinan',
            'struktur',
            'rencanaKerja',
            'forumMasyarakat',
            'ikbm',
            'mitra',
            'jadwal',
            'monev',
            'tahunAjaran',
            'visiMisi',
        ));
    }

    /**
     * 6. Audit Standar 7 & 8: Pembiayaan, BOSP, Penilaian, Kelulusan, dan Prestasi (Butir 55-72).
     */
    public function pembiayaanPenilaian(Request $request): View
    {
        $tabAktif = (string) $request->query('tab', 'pembiayaan');
        if (! in_array($tabAktif, ['pembiayaan', 'penilaian', 'penghargaan'], true)) {
            $tabAktif = 'pembiayaan';
        }

        // Standar 7 - Pembiayaan (SSOT LayananRingkasanKeuangan)
        $ringkasanKeuangan = $this->layananKeuangan->ringkasanEksekutif();
        $sumberDana = SumberDana::orderByDesc('tahun')->latest('id')->get();
        $bundelBosp = BospBundelTahunan::with(['kompilator:id,nama', 'pengesahKepsek:id,nama'])
            ->orderByDesc('tahun_anggaran')
            ->latest('id')
            ->get();
        $lampiranBosp = BospLampiranPdf::with('pengunggah:id,nama')
            ->orderByDesc('tahun_anggaran')
            ->orderBy('urutan')
            ->paginate(15, ['*'], 'halaman_bosp')
            ->withQueryString();

        // Standar 8 - Penilaian & Kelulusan (Agregat bebas PII NIK/KK)
        $daftarMapel = MataPelajaran::orderBy('program')->orderBy('nama_mapel')->get();
        $ujianNasional = KeikutsertaanUjianNasional::with('tahunAjaran')->latest('id')->get();
        $penghargaan = Penghargaan::orderByDesc('tahun')->latest('id')->get();

        $statistikPenilaian = [
            'total_mapel' => $daftarMapel->count(),
            'mapel_ber_kkm' => $daftarMapel->where('kkm', '>', 0)->count(),
            'total_entri_nilai' => NilaiAkademik::where(fn ($q) => $q->where('nilai_pengetahuan', '>', 0)->orWhere('nilai_keterampilan', '>', 0))->count(),
            'total_rapor' => RaporAkademik::count(),
            'rapor_terbit' => RaporAkademik::where('is_terbit', true)->count(),
            'rapor_disahkan_kepsek' => RaporAkademik::where('status_pengesahan_kepsek', 'disahkan')->count(),
            'murid_aktif' => Murid::where('status_murid', 'aktif')->count(),
            'murid_lulus' => Murid::where('status_murid', 'lulus')->count(),
        ];

        $rekapLulusanPerProgram = DB::table('murid')
            ->select(
                'program_pendidikan',
                DB::raw("SUM(CASE WHEN status_murid = 'aktif' OR status_murid IS NULL THEN 1 ELSE 0 END) as aktif"),
                DB::raw("SUM(CASE WHEN status_murid = 'lulus' THEN 1 ELSE 0 END) as lulus")
            )
            ->groupBy('program_pendidikan')
            ->get();

        return view('asesor.pembiayaan_penilaian', compact(
            'tabAktif',
            'ringkasanKeuangan',
            'sumberDana',
            'bundelBosp',
            'lampiranBosp',
            'daftarMapel',
            'ujianNasional',
            'penghargaan',
            'statistikPenilaian',
            'rekapLulusanPerProgram',
        ));
    }

    /**
     * 7. Lembar Cetak Audit Kesiapan 8 Standar Akreditasi A4.
     */
    public function cetakAudit(): View
    {
        $status = $this->layananAudit->hitungStatus(true, 'asesor');

        return view('admin.akreditasi.cetak_audit', $status);
    }

    /**
     * 8. Pratinjau inline berkas bukti fisik pada tabel dokumen_akreditasi.
     */
    public function bukaDokumen(DokumenAkreditasi $dokumenAkreditasi): Response|RedirectResponse
    {
        return $this->kirimBerkasAman(
            $dokumenAkreditasi->file_url,
            'Butir_'.$dokumenAkreditasi->butir_ke.'_'.($dokumenAkreditasi->judul ?: 'Bukti_Akreditasi'),
            inline: true
        );
    }

    /**
     * 9. Unduh berkas bukti fisik pada tabel dokumen_akreditasi.
     */
    public function unduhDokumen(DokumenAkreditasi $dokumenAkreditasi): Response|RedirectResponse
    {
        return $this->kirimBerkasAman(
            $dokumenAkreditasi->file_url,
            'Butir_'.$dokumenAkreditasi->butir_ke.'_'.($dokumenAkreditasi->judul ?: 'Bukti_Akreditasi'),
            inline: false
        );
    }

    /**
     * 10. Pratinjau/unduh aman untuk berkas lampiran sub-modul akreditasi (whitelist ketat).
     */
    public function bukaBerkasSubModul(string $modul, int $id): Response|RedirectResponse
    {
        $rekaman = match ($modul) {
            'skl' => ($m = ProgramPendidikan::find($id)) ? ['path' => $m->dokumen_skl_url, 'nama' => 'SKL_'.$m->judul] : null,
            'kurikulum' => ($m = KurikulumProgram::find($id)) ? ['path' => $m->dokumen_url, 'nama' => $m->nama_kurikulum] : null,
            'silabus' => ($m = Silabus::find($id)) ? ['path' => $m->dokumen_url, 'nama' => $m->judul_silabus] : null,
            'rpp' => ($m = RencanaPembelajaran::find($id)) ? ['path' => $m->dokumen_url, 'nama' => $m->judul_rpp] : null,
            'kalender' => ($m = KalenderPendidikan::find($id)) ? ['path' => $m->dokumen_url, 'nama' => 'Kalender_'.$m->nama_kegiatan] : null,
            'desa-binaan' => ($m = DesaBinaan::find($id)) ? ['path' => $m->dokumen_url, 'nama' => 'Desa_Binaan_'.$m->nama_desa] : null,
            'inventaris' => ($m = InventarisPeralatan::find($id)) ? ['path' => $m->dokumen_url, 'nama' => 'Inventaris_'.$m->nama_alat] : null,
            'bahan-ajar' => ($m = BahanAjar::find($id)) ? ['path' => $m->dokumen_url, 'nama' => $m->judul] : null,
            'ruangan' => ($m = Ruangan::find($id)) ? ['path' => $m->dokumen_url, 'nama' => 'Ruangan_'.$m->nama_ruangan] : null,
            'gedung' => ($m = KepemilikanGedung::find($id)) ? ['path' => $m->dokumen_url, 'nama' => $m->nama_gedung] : null,
            'forum' => ($m = ForumMasyarakat::find($id)) ? ['path' => $m->dokumen_sk_url, 'nama' => $m->nama_forum] : null,
            'mitra' => ($m = MitraKerjasama::find($id)) ? ['path' => $m->dokumen_mou_url, 'nama' => $m->nama_mitra] : null,
            'rencana-kerja' => ($m = RencanaKerja::find($id)) ? ['path' => $m->dokumen_url, 'nama' => $m->judul] : null,
            'ikbm' => ($m = IdentifikasiKebutuhanBelajar::find($id)) ? ['path' => $m->dokumen_url, 'nama' => 'IKBM_'.$m->wilayah] : null,
            'jadwal' => ($m = JadwalKegiatan::find($id)) ? ['path' => $m->dokumentasi_url, 'nama' => $m->nama_kegiatan] : null,
            'monev' => ($m = MonevInternal::find($id)) ? [
                'path' => $m->laporan_url,
                'nama' => 'Monev_'.(is_array($m->aspek_dinilai) ? implode('_', array_slice($m->aspek_dinilai, 0, 2)) : (string) ($m->aspek_dinilai ?: $m->id)),
            ] : null,
            'sumber-dana' => ($m = SumberDana::find($id)) ? ['path' => $m->dokumen_url, 'nama' => $m->nama_sumber] : null,
            'bosp-bundel' => ($m = BospBundelTahunan::find($id)) ? ['path' => $m->file_bundel_pdf_path, 'nama' => $m->nama_bundel ?: ('Bundel_BOSP_'.$m->tahun_anggaran)] : null,
            'bosp-lampiran' => ($m = BospLampiranPdf::find($id)) ? ['path' => $m->file_pdf_path, 'nama' => $m->judul_dokumen] : null,
            'ujian' => ($m = KeikutsertaanUjianNasional::find($id)) ? ['path' => $m->dokumen_url, 'nama' => 'Ujian_'.$m->program_pendidikan] : null,
            'penghargaan' => ($m = Penghargaan::find($id)) ? ['path' => $m->dokumen_url, 'nama' => $m->nama_penghargaan] : null,
            default => abort(404, 'Modul berkas akreditasi tidak dikenali.'),
        };

        if (! $rekaman || empty($rekaman['path'])) {
            abort(404, 'Berkas lampiran tidak ditemukan pada rekaman ini.');
        }

        return $this->kirimBerkasAman($rekaman['path'], $rekaman['nama'] ?: 'Lampiran_Akreditasi', inline: true);
    }

    /**
     * 11. Informasi Akun Asesor (100% Read-Only).
     */
    public function profil(): View
    {
        $user = Auth::user();

        return view('asesor.profil', compact('user'));
    }

    /**
     * Helper streaming/unduh berkas aman (anti path traversal dan open redirect).
     */
    private function kirimBerkasAman(?string $rawUrl, string $namaDasar, bool $inline = true): Response|RedirectResponse
    {
        $raw = trim((string) ($rawUrl ?? ''));
        if ($raw === '') {
            abort(404, 'Berkas dokumen tidak tersedia.');
        }

        // Jika URL penuh eksternal yang valid (hanya http/https)
        if (preg_match('/^https?:\/\//i', $raw) && filter_var($raw, FILTER_VALIDATE_URL)) {
            $hostUrl = parse_url($raw, PHP_URL_HOST);
            $hostApp = parse_url((string) config('app.url'), PHP_URL_HOST);
            $pathUrl = (string) parse_url($raw, PHP_URL_PATH);

            if ($hostUrl && $hostApp && strtolower($hostUrl) === strtolower($hostApp) && str_contains($pathUrl, '/storage/')) {
                $raw = ltrim((string) preg_replace('#^.*/storage/#', '', $pathUrl), '/');
            } else {
                return redirect()->away($raw);
            }
        }

        $relativePath = ltrim(str_replace(['/storage/', 'storage/'], '', $raw), '/');
        if ($relativePath === '' || str_contains($relativePath, '..')) {
            abort(404, 'Jalur berkas tidak valid.');
        }

        $disk = null;
        if (Storage::disk('public')->exists($relativePath)) {
            $disk = 'public';
        } elseif (Storage::disk('local')->exists($relativePath)) {
            $disk = 'local';
        }

        if ($disk === null) {
            abort(404, 'Berkas fisik tidak ditemukan di penyimpanan server.');
        }

        $ext = pathinfo($relativePath, PATHINFO_EXTENSION) ?: 'pdf';
        $namaAman = preg_replace('/[^a-zA-Z0-9._-]/', '_', $namaDasar);
        if (! str_ends_with(strtolower((string) $namaAman), '.'.strtolower($ext))) {
            $namaAman .= '.'.$ext;
        }

        if (! $inline) {
            return Storage::disk($disk)->download($relativePath, (string) $namaAman);
        }

        $mime = Storage::disk($disk)->mimeType($relativePath) ?: 'application/octet-stream';

        return Storage::disk($disk)->response($relativePath, (string) $namaAman, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="'.addslashes((string) $namaAman).'"',
            'Cache-Control' => 'private, no-cache, no-store, must-revalidate',
        ]);
    }
}
