<?php

declare(strict_types=1);

namespace App\Http\Controllers\KepalaSekolah;

use App\Http\Controllers\Admin\AkreditasiAdminController;
use App\Http\Controllers\Admin\BukuIndukAdminController;
use App\Http\Controllers\Admin\KeuanganAdminController;
use App\Http\Controllers\Controller;
use App\Models\BospBundelTahunan;
use App\Models\JurnalTransaksi;
use App\Models\KeuanganTransaksiKas;
use App\Models\LogAudit;
use App\Models\MataPelajaran;
use App\Models\Murid;
use App\Models\PendaftaranPmb;
use App\Models\PenggajianTutor;
use App\Models\Pengguna;
use App\Models\ProgramPendidikan;
use App\Models\RaporAkademik;
use App\Models\TagihanPaketTahunan;
use App\Models\TagihanPembayaran;
use App\Models\TahunAjaran;
use App\Notifications\NotifikasiSistem;
use App\Services\Akademik\LayananRingkasanAkademik;
use App\Services\BukuIndukService;
use App\Services\Keuangan\LayananRingkasanKeuangan;
use App\Services\Keuangan\LayananRingkasanTagihanKeluarga;
use App\Services\Keuangan\LayananTagihanSemester;
use App\Services\PenggajianTutorService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Controller Eksekutif Kepala Sekolah / Pimpinan PKBM Pintar Berbakat.
 * Menggunakan 100% Single Source of Truth (SSOT) yang identik dengan Admin:
 * - LayananRingkasanKeuangan (Kas & Bank likuid 1101-1104, Kas Harian, COA, Tagihan, Payroll, BOSP)
 * - LayananRingkasanAkademik (Murid, Rombel akurat, PMB, Dapodik, PTK, e-Rapor)
 * - AkreditasiAdminController::hitungStatusAkreditasi() (72 Butir: 40 Upload vs 32 Otomatis)
 */
class KepalaSekolahDashboardController extends Controller
{
    public function __construct(
        protected LayananRingkasanKeuangan $layananKeuangan,
        protected LayananRingkasanAkademik $layananAkademik,
    ) {}

    /**
     * 1. Dashboard Utama Eksekutif Kepala Sekolah.
     */
    public function index(): View
    {
        $tahunIni = (int) date('Y');
        $tahunAjaranAktif = $this->layananAkademik->tahunAjaranAktif();

        // SSOT Kesiswaan, PTK, PMB, Dapodik, & e-Rapor
        $ringkasanMurid = $this->layananAkademik->ringkasanMurid();
        $ringkasanPtk = $this->layananAkademik->ringkasanPtk();
        $ringkasanPmbDapodik = $this->layananAkademik->ringkasanPmbDanDapodik();
        $ringkasanRapor = $this->layananAkademik->ringkasanRapor($tahunAjaranAktif?->id);

        $totalMurid = $ringkasanMurid['total_murid'];
        $muridAktif = $ringkasanMurid['murid_aktif'];
        $muridLulus = $ringkasanMurid['murid_lulus'];
        $totalTutor = $ringkasanPtk['total_tutor'];
        $totalRombel = $ringkasanPtk['total_rombel'];

        // SSOT Kesiapan Akreditasi 72 Butir (Identik dengan Admin)
        $statusAkreditasi = app(AkreditasiAdminController::class)->hitungStatusAkreditasi();
        $totalButir = $statusAkreditasi['totalButir'];
        $butirTerpenuhi = $statusAkreditasi['totalTerpenuhi'];
        $persentaseAkreditasi = $totalButir > 0 ? round(($butirTerpenuhi / $totalButir) * 100, 1) : 0;
        $butirBelumLengkap = $statusAkreditasi['butirBelumLengkap'];
        $progressStandar = $statusAkreditasi['progressStandar'];

        // SSOT Keuangan (Saldo Kas & Bank Likuid 1101-1104, Identik dengan Admin)
        $ringkasanKeuangan = $this->layananKeuangan->ringkasanEksekutif($tahunIni);
        $saldoKas = (float) $ringkasanKeuangan['saldo_kas_bank'];
        $totalPenerimaan = (float) $ringkasanKeuangan['total_pendapatan'];
        $totalPengeluaran = (float) $ringkasanKeuangan['total_beban'];

        // Berkas Bundel BOSP Terbaru
        $bundelBosp = BospBundelTahunan::with(['kompilator', 'pengesahKepsek'])
            ->latest('tahun_anggaran')
            ->latest('id')
            ->take(5)
            ->get();

        // Antrean Pengesahan Eksekutif Kepala Sekolah (REC-07)
        $raporMenungguPengesahan = RaporAkademik::with(['murid', 'rombel', 'tahunAjaran'])
            ->where('is_terbit', true)
            ->where(function ($q) {
                $q->whereNull('status_pengesahan_kepsek')
                    ->orWhere('status_pengesahan_kepsek', 'menunggu');
            })
            ->latest('id')
            ->take(10)
            ->get();

        $gajiMenungguPersetujuan = PenggajianTutor::with(['tutor', 'sk'])
            ->menungguPersetujuanKepsek()
            ->latest('id')
            ->take(10)
            ->get();

        $bospMenungguPengesahan = BospBundelTahunan::with('kompilator')
            ->where(function ($q) {
                $q->whereNull('status_pengesahan_kepsek')
                    ->orWhere('status_pengesahan_kepsek', 'menunggu');
            })
            ->latest('id')
            ->take(10)
            ->get();

        $badgePersetujuan = hitung_badge_kepala_sekolah();

        return view('kepala-sekolah.dashboard', compact(
            'tahunAjaranAktif',
            'totalMurid',
            'muridAktif',
            'muridLulus',
            'totalTutor',
            'totalRombel',
            'persentaseAkreditasi',
            'butirTerpenuhi',
            'totalButir',
            'saldoKas',
            'totalPenerimaan',
            'totalPengeluaran',
            'bundelBosp',
            'butirBelumLengkap',
            'progressStandar',
            'statusAkreditasi',
            'ringkasanKeuangan',
            'ringkasanMurid',
            'ringkasanPtk',
            'ringkasanPmbDapodik',
            'ringkasanRapor',
            'badgePersetujuan',
            'raporMenungguPengesahan',
            'gajiMenungguPersetujuan',
            'bospMenungguPengesahan'
        ));
    }

    /**
     * 2. Pusat Pengesahan & Persetujuan Digital Pimpinan (Lengkap + Riwayat).
     */
    public function persetujuan(Request $request): View
    {
        $tab = (string) $request->query('tab', 'rapor');
        if (! in_array($tab, ['rapor', 'penggajian', 'bosp', 'riwayat'], true)) {
            $tab = 'rapor';
        }

        $raporAntrean = RaporAkademik::with(['murid', 'rombel.waliTutor', 'tahunAjaran'])
            ->where('is_terbit', true)
            ->where(function ($q) {
                $q->whereNull('status_pengesahan_kepsek')
                    ->orWhere('status_pengesahan_kepsek', 'menunggu');
            })
            ->latest('id')
            ->paginate(15, ['*'], 'hal_rapor')
            ->withQueryString();

        $raporRevisi = RaporAkademik::with(['murid', 'rombel', 'tahunAjaran'])
            ->where('status_pengesahan_kepsek', 'revisi')
            ->latest('disahkan_kepsek_pada')
            ->take(10)
            ->get();

        $gajiAntrean = PenggajianTutor::with(['tutor', 'sk', 'details'])
            ->menungguPersetujuanKepsek()
            ->latest('id')
            ->paginate(15, ['*'], 'hal_gaji')
            ->withQueryString();

        $gajiRevisi = PenggajianTutor::with(['tutor', 'sk'])
            ->perluRevisiKepsek()
            ->latest('updated_at')
            ->take(10)
            ->get();

        $bospAntrean = BospBundelTahunan::with(['kompilator', 'pengesahKepsek'])
            ->where(function ($q) {
                $q->whereNull('status_pengesahan_kepsek')
                    ->orWhere('status_pengesahan_kepsek', 'menunggu');
            })
            ->latest('tahun_anggaran')
            ->paginate(10, ['*'], 'hal_bosp')
            ->withQueryString();

        $bospRevisi = BospBundelTahunan::with('kompilator')
            ->where('status_pengesahan_kepsek', 'revisi')
            ->latest('disahkan_kepsek_pada')
            ->take(10)
            ->get();

        $riwayatLog = LogAudit::with('pengguna')
            ->whereIn('tindakan', [
                'sahkan_rapor_kepsek',
                'revisi_rapor_kepsek',
                'setujui_penggajian_kepsek',
                'revisi_penggajian_kepsek',
                'sahkan_bundel_bosp_kepsek',
                'revisi_bundel_bosp_kepsek',
            ])
            ->latest('id')
            ->paginate(20, ['*'], 'hal_riwayat')
            ->withQueryString();

        $badgePersetujuan = hitung_badge_kepala_sekolah();

        return view('kepala-sekolah.persetujuan', compact(
            'tab',
            'raporAntrean',
            'raporRevisi',
            'gajiAntrean',
            'gajiRevisi',
            'bospAntrean',
            'bospRevisi',
            'riwayatLog',
            'badgePersetujuan'
        ));
    }

    /**
     * Pratinjau isi e-Rapor Murid sebelum Kepala Sekolah mengesahkan atau meminta revisi.
     */
    public function pratinjauRapor(RaporAkademik $rapor): View
    {
        $rapor->load([
            'murid',
            'rombel.waliTutor',
            'tahunAjaran',
            'nilaiAkademik.mataPelajaran',
            'nilaiAkademik.tutor',
            'pengesahKepsek',
        ]);

        return view('kepala-sekolah.rapor_pratinjau', compact('rapor'));
    }

    /**
     * Pratinjau rincian resmi Slip Gaji Tutor sebelum Kepala Sekolah menyetujui.
     */
    public function pratinjauPenggajian(PenggajianTutor $penggajian): View
    {
        $penggajian->load(['tutor', 'sk.items', 'details.skItem', 'approver']);

        return view('tutor.slip_gaji.cetak', compact('penggajian'));
    }

    /**
     * 3. Pemantauan Kesiswaan: Buku Induk Murid, PMB Online, dan Monitoring Dapodik (Read-Only).
     */
    public function kesiswaan(Request $request): View
    {
        $tab = (string) $request->query('tab', 'buku_induk');
        if (! in_array($tab, ['buku_induk', 'pmb', 'dapodik'], true)) {
            $tab = 'buku_induk';
        }

        $q = trim((string) $request->query('q', ''));
        $program = (string) $request->query('program', '');
        $statusMurid = (string) $request->query('status', '');

        $muridQuery = Murid::with(['wali', 'dokumen', 'rapor.rombel'])
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('nama_lengkap', 'like', "%{$q}%")
                        ->orWhere('nisn', 'like', "%{$q}%")
                        ->orWhere('nomor_register', 'like', "%{$q}%")
                        ->orWhere('nomor_induk', 'like', "%{$q}%")
                        ->orWhere('nik', 'like', "%{$q}%");
                });
            })
            ->when($program !== '', fn ($query) => $query->where('program_pendidikan', 'like', "%{$program}%"))
            ->when($statusMurid !== '', fn ($query) => $query->where('status_murid', $statusMurid))
            ->orderBy('nama_lengkap');

        $daftarMurid = $muridQuery->paginate(15, ['*'], 'hal_murid')->withQueryString();

        $statusPmb = (string) $request->query('status_pmb', '');
        $daftarPmb = PendaftaranPmb::query()
            ->when($statusPmb !== '', fn ($query) => $query->where('status', $statusPmb))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('nama_lengkap', 'like', "%{$q}%")
                        ->orWhere('nomor_pendaftaran', 'like', "%{$q}%");
                });
            })
            ->latest('id')
            ->paginate(15, ['*'], 'hal_pmb')
            ->withQueryString();

        $daftarDapodik = Murid::query()
            ->where(function ($query) {
                $query->whereNotNull('pindahan_dari_sekolah')
                    ->where('pindahan_dari_sekolah', '!=', '')
                    ->orWhereIn('status_konfirmasi_dapodik', ['belum_dikonfirmasi', 'terkonfirmasi']);
            })
            ->orderByRaw("FIELD(status_konfirmasi_dapodik, 'belum_dikonfirmasi', 'terkonfirmasi', 'bukan_pindahan')")
            ->orderBy('nama_lengkap')
            ->paginate(15, ['*'], 'hal_dapodik')
            ->withQueryString();

        $ringkasanMurid = $this->layananAkademik->ringkasanMurid();
        $ringkasanPmbDapodik = $this->layananAkademik->ringkasanPmbDanDapodik();
        $daftarProgram = ProgramPendidikan::where('is_aktif', true)->orderBy('urutan')->get();

        return view('kepala-sekolah.kesiswaan', compact(
            'tab',
            'q',
            'program',
            'statusMurid',
            'statusPmb',
            'daftarMurid',
            'daftarPmb',
            'daftarDapodik',
            'ringkasanMurid',
            'ringkasanPmbDapodik',
            'daftarProgram'
        ));
    }

    /**
     * Detail Buku Induk Murid (Read-Only Eksekutif + Akses Dokumen & Pratinjau Rapor).
     */
    public function detailMurid(Murid $murid, BukuIndukService $bukuIndukService): View
    {
        $murid->load(['wali', 'dokumen', 'rapor.tahunAjaran', 'rapor.rombel', 'kartuPelajar']);
        $kelengkapan = $bukuIndukService->hitungKelengkapan($murid);

        $tagihanMurid = TagihanPembayaran::with('kategoriLabel')
            ->where(function ($q) use ($murid) {
                $q->where('murid_id', $murid->id)->orWhere('peserta_didik_id', $murid->id);
            })
            ->where('status', '!=', 'tidak_aktif')
            ->latest('id')
            ->get();

        return view('kepala-sekolah.murid_detail', compact('murid', 'kelengkapan', 'tagihanMurid'));
    }

    /**
     * Cetak Buku Induk Murid A4 (Reuse resmi template Admin tanpa duplikasi).
     */
    public function cetakBukuInduk(Murid $murid): View
    {
        return app(BukuIndukAdminController::class)->cetak($murid);
    }

    /**
     * 4. Pemantauan Akademik, Rombel, PTK/Tutor, dan Status e-Rapor.
     */
    public function akademik(Request $request): View
    {
        $tab = (string) $request->query('tab', 'rombel');
        if (! in_array($tab, ['rombel', 'ptk', 'rapor'], true)) {
            $tab = 'rombel';
        }

        $tahunAjaranAktif = $this->layananAkademik->tahunAjaranAktif();
        $rombelList = $this->layananAkademik->daftarRombelAkurat();
        $ringkasanMurid = $this->layananAkademik->ringkasanMurid();
        $ringkasanPtk = $this->layananAkademik->ringkasanPtk();
        $ringkasanRapor = $this->layananAkademik->ringkasanRapor();

        $totalMurid = $ringkasanMurid['total_murid'];
        $daftarMapel = MataPelajaran::orderBy('program')->orderBy('urutan')->get();

        $daftarPtk = Pengguna::withCount('rombelWali')
            ->whereIn('peran', ['tutor', 'admin', 'kepala_sekolah'])
            ->orderByRaw("FIELD(peran, 'kepala_sekolah', 'tutor', 'admin')")
            ->orderBy('nama')
            ->get();

        $daftarRapor = RaporAkademik::with(['murid', 'rombel', 'tahunAjaran', 'pengesahKepsek'])
            ->latest('id')
            ->paginate(20, ['*'], 'hal_rapor')
            ->withQueryString();

        return view('kepala-sekolah.akademik', compact(
            'tab',
            'tahunAjaranAktif',
            'rombelList',
            'totalMurid',
            'ringkasanMurid',
            'ringkasanPtk',
            'ringkasanRapor',
            'daftarMapel',
            'daftarPtk',
            'daftarRapor'
        ));
    }

    /**
     * 5. Laporan Keuangan Terpadu, Kas Harian, COA, Tagihan SPP, Penggajian & LPJ BOSP.
     */
    public function keuangan(Request $request): View
    {
        $tab = (string) $request->query('tab', 'kas_harian');
        if (! in_array($tab, ['kas_harian', 'coa_jurnal', 'tagihan', 'penggajian', 'bosp'], true)) {
            $tab = 'kas_harian';
        }

        $tahun = (int) $request->query('tahun', date('Y'));
        $bulan = $request->query('bulan') ? (int) $request->query('bulan') : null;

        $ringkasanKeuangan = $this->layananKeuangan->ringkasanEksekutif($tahun, $bulan);
        $daftarAkun = $ringkasanKeuangan['daftar_akun'];

        $kasHarianList = KeuanganTransaksiKas::with(['kategoriLabel', 'kantongKas', 'pembuat'])
            ->whereYear('tanggal', $tahun)
            ->when($bulan, fn ($q) => $q->whereMonth('tanggal', $bulan))
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(15, ['*'], 'hal_kas')
            ->withQueryString();

        $jurnalTerbaru = JurnalTransaksi::with(['detail.akun', 'pembuat'])
            ->whereYear('tanggal', $tahun)
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(15, ['*'], 'hal_jurnal')
            ->withQueryString();

        $tagihanList = TagihanPembayaran::with(['murid', 'kategoriLabel', 'paketTahunan'])
            ->whereNotIn('status', ['tidak_aktif', 'dibatalkan'])
            ->orderByRaw("FIELD(status, 'menunggu_konfirmasi', 'belum_dibayar', 'dicicil', 'lunas')")
            ->latest('id')
            ->paginate(15, ['*'], 'hal_tagihan')
            ->withQueryString();

        // Rekap Tagihan Per Murid yang rapi (memisahkan Tagihan Semester 3 Bln vs SPP 6 Bln + status akun)
        $layananSemester = app(LayananTagihanSemester::class);
        $rekapTagihanMurid = Murid::with([
            'wali',
            'paketTagihan' => fn ($q) => $q->where('status_paket', '!=', 'batal')
                ->with(['tahunAjaran', 'posTagihan'])
                ->orderByDesc('id'),
            'tagihanPembayaran' => fn ($q) => $q->whereNotIn('status', ['tidak_aktif', 'dibatalkan']),
        ])
            ->where(function ($q) {
                $q->whereHas('paketTagihan', fn ($p) => $p->where('status_paket', '!=', 'batal'))
                    ->orWhereHas('tagihanPembayaran', fn ($t) => $t->whereNotIn('status', ['tidak_aktif', 'dibatalkan']))
                    ->orWhere('is_ditangguhkan_tagihan', true);
            })
            ->orderByDesc('is_ditangguhkan_tagihan')
            ->orderBy('nama_lengkap')
            ->get()
            ->map(function (Murid $m) use ($layananSemester): array {
                $pktSem = $m->paketTagihan->first(fn (TagihanPaketTahunan $p): bool => $p->isTagihanSemester());
                $pktSpp = $m->paketTagihan->first(fn (TagihanPaketTahunan $p): bool => $p->isTagihanSpp());
                $pos = $m->tagihanPembayaran;
                $totalKew = round((float) $pos->sum('nominal_tagihan'), 2);
                $totalBay = round((float) $pos->sum('total_terbayar'), 2);
                $sisa = max(0.0, round($totalKew - $totalBay, 2));
                $tunggakan = round((float) $pos
                    ->filter(fn (TagihanPembayaran $t): bool => $t->status !== 'lunas' && $t->tanggal_jatuh_tempo && $t->tanggal_jatuh_tempo->lt(now()->startOfDay()))
                    ->sum(fn (TagihanPembayaran $t): float => LayananRingkasanTagihanKeluarga::hitungSisaEfektif($t)), 2);

                return [
                    'murid' => $m,
                    'rincian_semester' => $pktSem ? $layananSemester->hitungRincianBergulir($pktSem) : null,
                    'rincian_spp' => $pktSpp ? $layananSemester->hitungRincianBergulir($pktSpp) : null,
                    'total_kewajiban' => $totalKew,
                    'total_terbayar' => $totalBay,
                    'sisa_kewajiban' => $sisa,
                    'tunggakan' => $tunggakan,
                    'ditangguhkan' => $m->sedangDitangguhkanTagihan(),
                    'dispensasi' => $m->sedangDispensasiTagihan(),
                ];
            });

        $penggajianList = PenggajianTutor::with(['tutor', 'sk', 'approver'])
            ->where('periode_tahun', $tahun)
            ->when($bulan, fn ($q) => $q->where('periode_bulan', $bulan))
            ->orderByDesc('periode_bulan')
            ->orderByDesc('id')
            ->paginate(15, ['*'], 'hal_gaji')
            ->withQueryString();

        $bundelBosp = BospBundelTahunan::with(['kompilator', 'pengesahKepsek'])
            ->orderByDesc('tahun_anggaran')
            ->orderByDesc('id')
            ->get();

        return view('kepala-sekolah.keuangan', compact(
            'tab',
            'tahun',
            'bulan',
            'ringkasanKeuangan',
            'daftarAkun',
            'kasHarianList',
            'jurnalTerbaru',
            'tagihanList',
            'rekapTagihanMurid',
            'penggajianList',
            'bundelBosp'
        ));
    }

    /**
     * Cetak Laporan Keuangan A4 (Reuse langsung KeuanganAdminController agar 100% identik dengan Admin).
     */
    public function cetakLaporanKeuangan(Request $request): View
    {
        return app(KeuanganAdminController::class)->cetakLaporan($request);
    }

    /**
     * Ekspor Laporan Keuangan Lengkap ke Excel (.xlsx) (Reuse langsung KeuanganAdminController).
     */
    public function eksporExcelKeuangan(Request $request): BinaryFileResponse
    {
        return app(KeuanganAdminController::class)->eksporExcel($request);
    }

    /**
     * 6. Kesiapan 8 Standar Akreditasi BAN-PDM (SSOT 72 Butir: 40 Upload vs 32 Otomatis).
     */
    public function akreditasi(): View
    {
        $status = app(AkreditasiAdminController::class)->hitungStatusAkreditasi(true, 'kepala_sekolah');
        $butirTerpenuhi = $status['totalTerpenuhi'];
        $dokumenList = $status['dokumenPerButir']
            ->filter(fn ($d) => ! empty($d->file_url))
            ->sortBy('butir_ke');

        return view('kepala-sekolah.akreditasi', array_merge($status, [
            'butirTerpenuhi' => $butirTerpenuhi,
            'dokumenList' => $dokumenList,
        ]));
    }

    /**
     * Cetak Lembar Audit Kesiapan 8 Standar Akreditasi A4 khusus rute Kepala Sekolah.
     */
    public function cetakAuditAkreditasi(): View
    {
        $status = app(AkreditasiAdminController::class)->hitungStatusAkreditasi(true, 'kepala_sekolah');

        return view('admin.akreditasi.cetak_audit', $status);
    }

    /**
     * 7. Log Audit & Pengawasan Aktivitas Lembaga (Read-Only).
     */
    public function logAudit(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $modul = trim((string) $request->query('modul', ''));

        $daftarLog = LogAudit::with('pengguna')
            ->when($modul !== '', fn ($query) => $query->where('modul', $modul))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('tindakan', 'like', "%{$q}%")
                        ->orWhere('modul', 'like', "%{$q}%")
                        ->orWhereHas('pengguna', fn ($u) => $u->where('nama', 'like', "%{$q}%"));
                });
            })
            ->latest('id')
            ->paginate(25)
            ->withQueryString();

        $daftarModul = LogAudit::whereNotNull('modul')
            ->where('modul', '!=', '')
            ->distinct()
            ->orderBy('modul')
            ->pluck('modul');

        return view('kepala-sekolah.log_audit', compact('daftarLog', 'daftarModul', 'q', 'modul'));
    }

    // =========================================================================
    // AKSI PENGESAHAN & REVISI DIGITAL KEPALA SEKOLAH (NOTIFIKASI 2 ARAH)
    // =========================================================================

    /**
     * Sahkan e-Rapor Murid secara digital oleh Kepala Sekolah (REC-07).
     */
    public function sahkanRapor(Request $request, RaporAkademik $rapor): RedirectResponse
    {
        $lama = $rapor->toArray();
        $rapor->update([
            'status_pengesahan_kepsek' => 'disahkan',
            'disahkan_kepsek_oleh' => Auth::id(),
            'disahkan_kepsek_pada' => now(),
            'catatan_kepsek' => $request->input('catatan_kepsek'),
        ]);

        hapus_cache_badge_kepala_sekolah();
        if ($rapor->murid?->pengguna_id) {
            hapus_cache_badge_murid((int) $rapor->murid->pengguna_id);
        }
        if ($rapor->rombel?->tutor_id) {
            hapus_cache_badge_tutor((int) $rapor->rombel->tutor_id);
        }
        if ($rapor->murid?->tutor_id) {
            hapus_cache_badge_tutor((int) $rapor->murid->tutor_id);
        }

        $rapor->loadMissing(['murid.wali', 'murid.pengguna', 'tahunAjaran', 'rombel.waliTutor']);
        $namaMurid = $rapor->murid?->nama_lengkap ?? 'Murid';
        $tahunNama = $rapor->tahunAjaran?->nama ?? 'Semester Aktif';

        // Kirim notifikasi ke Admin, Murid, dan Orang Tua bahwa e-Rapor resmi telah disahkan
        $this->kirimNotifikasiKeAdmin(
            judul: "e-Rapor Disahkan Kepala Sekolah ({$namaMurid})",
            pesan: "e-Rapor {$namaMurid} ({$tahunNama}) telah disahkan secara digital oleh Kepala Sekolah.",
            tautan: route('admin.buku_induk.rapor.tampil', ['murid' => $rapor->murid_id, 'rapor' => $rapor->id]),
            kategori: 'akademik'
        );

        try {
            $rapor->murid?->wali?->notify(new NotifikasiSistem(
                judul: "e-Rapor {$namaMurid} Telah Disahkan",
                pesan: "Lembar e-Rapor {$namaMurid} untuk {$tahunNama} telah disahkan oleh Kepala Sekolah dan siap dicetak.",
                tautan: route('orangtua.perkembangan', ['anak_id' => $rapor->murid_id, 'rapor_id' => $rapor->id]),
                kategori: 'akademik'
            ));
            $rapor->murid?->pengguna?->notify(new NotifikasiSistem(
                judul: "e-Rapor {$tahunNama} Telah Disahkan",
                pesan: "e-Rapor hasil belajar Anda untuk {$tahunNama} telah disahkan resmi oleh Kepala Sekolah.",
                tautan: route('murid.raport', ['rapor_id' => $rapor->id]),
                kategori: 'akademik'
            ));
        } catch (\Throwable) {
        }

        LogAudit::catat(
            tindakan: 'sahkan_rapor_kepsek',
            modul: 'akademik',
            targetId: $rapor->id,
            lama: $lama,
            baru: $rapor->fresh()->toArray()
        );

        return back()->with('sukses', "e-Rapor {$namaMurid} berhasil disahkan oleh Kepala Sekolah.");
    }

    /**
     * Kembalikan e-Rapor untuk revisi oleh Wali Rombel / Admin (REC-07).
     */
    public function revisiRapor(Request $request, RaporAkademik $rapor): RedirectResponse
    {
        $validated = $request->validate([
            'catatan_kepsek' => ['required', 'string', 'max:1000'],
        ], [
            'catatan_kepsek.required' => 'Catatan alasan revisi wajib diisi agar tim akademik mengetahui bagian yang perlu diperbaiki.',
        ]);

        $lama = $rapor->toArray();
        $rapor->update([
            'status_pengesahan_kepsek' => 'revisi',
            'disahkan_kepsek_oleh' => Auth::id(),
            'disahkan_kepsek_pada' => now(),
            'catatan_kepsek' => trim($validated['catatan_kepsek']),
        ]);

        hapus_cache_badge_kepala_sekolah();
        if ($rapor->murid?->pengguna_id) {
            hapus_cache_badge_murid((int) $rapor->murid->pengguna_id);
        }
        if ($rapor->rombel?->tutor_id) {
            hapus_cache_badge_tutor((int) $rapor->rombel->tutor_id);
        }
        if ($rapor->murid?->tutor_id) {
            hapus_cache_badge_tutor((int) $rapor->murid->tutor_id);
        }

        $rapor->loadMissing(['murid', 'rombel.waliTutor', 'tahunAjaran']);
        $namaMurid = $rapor->murid?->nama_lengkap ?? 'Murid';

        // Kirim notifikasi ke Admin TU & Wali Tutor
        $this->kirimNotifikasiKeAdmin(
            judul: "Revisi e-Rapor Diminta Kepala Sekolah ({$namaMurid})",
            pesan: trim($validated['catatan_kepsek']),
            tautan: route('admin.buku_induk.rapor.tampil', ['murid' => $rapor->murid_id, 'rapor' => $rapor->id]),
            kategori: 'akademik'
        );

        try {
            $rapor->rombel?->waliTutor?->notify(new NotifikasiSistem(
                judul: "Catatan Revisi e-Rapor: {$namaMurid}",
                pesan: 'Kepala Sekolah meminta revisi e-Rapor: '.trim($validated['catatan_kepsek']),
                tautan: route('tutor.murid.detail', $rapor->murid_id),
                kategori: 'akademik'
            ));
        } catch (\Throwable) {
        }

        LogAudit::catat(
            tindakan: 'revisi_rapor_kepsek',
            modul: 'akademik',
            targetId: $rapor->id,
            lama: $lama,
            baru: $rapor->fresh()->toArray()
        );

        return back()->with('sukses', "Catatan revisi e-Rapor {$namaMurid} telah dikirim ke Admin dan Wali Kelas.");
    }

    /**
     * Setujui Slip Gaji Tutor dari Portal Kepala Sekolah (REC-07).
     */
    public function setujuiPenggajian(PenggajianTutor $penggajian, PenggajianTutorService $service): RedirectResponse
    {
        if (in_array($penggajian->status, ['disetujui', 'dibayarkan'], true)) {
            return back()->with('info', 'Slip penggajian tutor ini sudah disetujui sebelumnya.');
        }

        if ($penggajian->status !== 'draf') {
            $penggajian->update(['status' => 'draf']);
        }

        $lama = $penggajian->toArray();
        $service->setujuiDanCatatKas($penggajian, (int) Auth::id(), 'Disetujui langsung oleh Kepala Sekolah');

        hapus_cache_badge_kepala_sekolah();

        $penggajian->loadMissing('tutor');
        $namaTutor = $penggajian->tutor?->nama ?? 'Tutor';

        // Kirim notifikasi ke Tutor (slip siap dicetak) & Admin Keuangan
        try {
            $penggajian->tutor?->notify(new NotifikasiSistem(
                judul: 'Slip Honorarium '.$penggajian->nama_periode.' Disetujui',
                pesan: "Slip {$penggajian->nomor_slip} sebesar Rp ".number_format((float) $penggajian->grand_total_diterima, 0, ',', '.').' telah disetujui Kepala Sekolah dan dibukukan.',
                tautan: route('tutor.slip_gaji.index'),
                kategori: 'keuangan'
            ));
        } catch (\Throwable) {
        }

        $this->kirimNotifikasiKeAdmin(
            judul: "Slip Gaji {$namaTutor} Disetujui Kepsek",
            pesan: "Slip {$penggajian->nomor_slip} telah disetujui oleh Kepala Sekolah dan otomatis tercatat ke Buku Kas.",
            tautan: route('admin.penggajian.detail', $penggajian->id),
            kategori: 'keuangan'
        );

        LogAudit::catat(
            tindakan: 'setujui_penggajian_kepsek',
            modul: 'penggajian',
            targetId: $penggajian->id,
            lama: $lama,
            baru: $penggajian->fresh()->toArray()
        );

        return back()->with('sukses', "Slip gaji {$penggajian->nomor_slip} berhasil disetujui dan dicatat ke Buku Kas Umum.");
    }

    /**
     * Kembalikan draf Slip Gaji Tutor untuk revisi oleh Admin Keuangan (Keluar dari antrean Kepsek & notifikasi ke Admin).
     */
    public function revisiPenggajian(Request $request, PenggajianTutor $penggajian): RedirectResponse
    {
        $catatanInput = $request->input('catatan_kepsek') ?? $request->input('catatan_revisi');
        $request->merge(['catatan_kepsek' => $catatanInput]);

        $validated = $request->validate([
            'catatan_kepsek' => ['required', 'string', 'max:1000'],
        ], [
            'catatan_kepsek.required' => 'Catatan revisi wajib diisi untuk Admin Keuangan.',
        ]);

        if (in_array($penggajian->status, ['disetujui', 'dibayarkan'], true)) {
            return back()->with('error', 'Slip gaji yang sudah dicairkan tidak dapat dikembalikan langsung.');
        }

        $lama = $penggajian->toArray();
        $teksBersih = trim($validated['catatan_kepsek']);
        $catatanRevisi = PenggajianTutor::PREFIX_REVISI_KEPSEK.' '.$teksBersih;

        $penggajian->update([
            'status' => 'draf',
            'catatan_admin' => $catatanRevisi,
        ]);

        hapus_cache_badge_kepala_sekolah();

        $penggajian->loadMissing('tutor');
        $namaTutor = $penggajian->tutor?->nama ?? 'Tutor';

        // Notifikasi tepat sasaran ke seluruh Admin Keuangan (bukan ke Tutor karena masih draf internal)
        $this->kirimNotifikasiKeAdmin(
            judul: "Revisi Slip Gaji {$namaTutor} ({$penggajian->nama_periode})",
            pesan: "Kepala Sekolah meminta revisi draf {$penggajian->nomor_slip}: {$teksBersih}",
            tautan: route('admin.penggajian.detail', $penggajian->id),
            kategori: 'keuangan'
        );

        LogAudit::catat(
            tindakan: 'revisi_penggajian_kepsek',
            modul: 'penggajian',
            targetId: $penggajian->id,
            lama: $lama,
            baru: $penggajian->fresh()->toArray()
        );

        return back()->with('sukses', "Catatan revisi untuk slip gaji {$penggajian->nomor_slip} telah dikirim ke Admin Keuangan.");
    }

    /**
     * Sahkan Bundel LPJ BOSP Tahunan oleh Kepala Sekolah (REC-07).
     */
    public function sahkanBundelBosp(Request $request, BospBundelTahunan $bundel): RedirectResponse
    {
        $lama = $bundel->toArray();
        $bundel->update([
            'status_pengesahan_kepsek' => 'disahkan',
            'disahkan_kepsek_oleh' => Auth::id(),
            'disahkan_kepsek_pada' => now(),
            'catatan_kepsek' => $request->input('catatan_kepsek'),
        ]);

        hapus_cache_badge_kepala_sekolah();

        $this->kirimNotifikasiKeAdmin(
            judul: "Bundel LPJ BOSP {$bundel->tahun_anggaran} Disahkan Kepsek",
            pesan: "{$bundel->nama_bundel} telah disahkan secara digital oleh Kepala Sekolah dan siap diserahkan ke Dinas Pendidikan.",
            tautan: route('admin.bosp.index', ['tahun' => $bundel->tahun_anggaran]),
            kategori: 'keuangan'
        );

        LogAudit::catat(
            tindakan: 'sahkan_bundel_bosp_kepsek',
            modul: 'keuangan_bosp',
            targetId: $bundel->id,
            lama: $lama,
            baru: $bundel->fresh()->toArray()
        );

        return back()->with('sukses', "Bundel LPJ BOSP Tahun {$bundel->tahun_anggaran} berhasil disahkan oleh Kepala Sekolah.");
    }

    /**
     * Kembalikan Bundel LPJ BOSP Tahunan untuk revisi (REC-07).
     */
    public function revisiBundelBosp(Request $request, BospBundelTahunan $bundel): RedirectResponse
    {
        $validated = $request->validate([
            'catatan_kepsek' => ['required', 'string', 'max:1000'],
        ], [
            'catatan_kepsek.required' => 'Catatan revisi LPJ BOSP wajib diisi untuk Admin.',
        ]);

        $lama = $bundel->toArray();
        $bundel->update([
            'status_pengesahan_kepsek' => 'revisi',
            'disahkan_kepsek_oleh' => Auth::id(),
            'disahkan_kepsek_pada' => now(),
            'catatan_kepsek' => trim($validated['catatan_kepsek']),
        ]);

        hapus_cache_badge_kepala_sekolah();

        $this->kirimNotifikasiKeAdmin(
            judul: "Revisi Bundel LPJ BOSP {$bundel->tahun_anggaran}",
            pesan: 'Kepala Sekolah meminta revisi bundel LPJ BOSP: '.trim($validated['catatan_kepsek']),
            tautan: route('admin.bosp.index', ['tahun' => $bundel->tahun_anggaran]),
            kategori: 'keuangan'
        );

        LogAudit::catat(
            tindakan: 'revisi_bundel_bosp_kepsek',
            modul: 'keuangan_bosp',
            targetId: $bundel->id,
            lama: $lama,
            baru: $bundel->fresh()->toArray()
        );

        return back()->with('sukses', "Catatan revisi untuk Bundel LPJ BOSP {$bundel->tahun_anggaran} telah dikirim ke Admin Keuangan.");
    }

    /**
     * Helper internal: Kirim notifikasi sistem ke seluruh Admin aktif.
     */
    protected function kirimNotifikasiKeAdmin(string $judul, string $pesan, string $tautan, string $kategori = 'sistem'): void
    {
        try {
            $admins = Pengguna::where('peran', 'admin')->where('status', 'aktif')->get();
            foreach ($admins as $admin) {
                $admin->notify(new NotifikasiSistem(
                    judul: $judul,
                    pesan: $pesan,
                    tautan: $tautan,
                    kategori: $kategori
                ));
            }
        } catch (\Throwable) {
        }
    }
}
