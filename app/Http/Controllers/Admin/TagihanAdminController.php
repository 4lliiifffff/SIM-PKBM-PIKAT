<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SimpanTagihanRequest;
use App\Http\Requests\Admin\TerbitkanTagihanSemesterRequest;
use App\Models\KeuanganKantongKas;
use App\Models\Murid;
use App\Models\Pengguna;
use App\Models\RaporAkademik;
use App\Models\Rombel;
use App\Models\TagihanEntitasTujuan;
use App\Models\TagihanPaketTahunan;
use App\Models\TagihanPembayaran;
use App\Models\TagihanRiwayatPembayaran;
use App\Models\TahunAjaran;
use App\Services\Keuangan\LayananPenangguhanMurid;
use App\Services\Keuangan\LayananRingkasanTagihanKeluarga;
use App\Services\Keuangan\LayananTagihanSemester;
use App\Services\Keuangan\PelunasanTagihanService;
use App\Services\Keuangan\WhatsAppTagihanService;
use App\Services\LayananUrutan;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TagihanAdminController extends Controller
{
    public function __construct(
        protected LayananTagihanSemester $layananSemester,
        protected LayananPenangguhanMurid $layananPenangguhan,
        protected LayananRingkasanTagihanKeluarga $layananRingkasanKeluarga,
    ) {}

    /**
     * Halaman Utama Manajemen Tagihan Murid:
     * - 6 Bento KPI (Murid Tertagih, Total Tagihan, Total Terbayar, Tunggakan Berjalan, Antrean Konfirmasi, Murid Ditangguhkan)
     * - Tab 1: Rekap Per Murid (Matriks 6 Bulan Semester + Status Akun Murid)
     * - Tab 2: Antrean Konfirmasi Nominal & Bukti Transfer Orang Tua
     * - Tab 3: Rincian Pos Tagihan & Riwayat Ledger
     */
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', 'semua');
        $cari = trim((string) $request->query('q', ''));
        $tahun = $request->query('tahun') ? (int) $request->query('tahun') : null;
        $bulan = $request->query('bulan') ? (int) $request->query('bulan') : null;
        $entitasFilter = $request->query('entitas') ? (int) $request->query('entitas') : null;
        $tahunAjaranId = $request->query('tahun_ajaran_id') ? (int) $request->query('tahun_ajaran_id') : null;
        $semesterFilter = (string) $request->query('semester', 'semua');
        $jenisPaketFilter = (string) $request->query('jenis_paket', 'semua');
        $rombelId = $request->query('rombel_id') ? (int) $request->query('rombel_id') : null;

        $tab = (string) $request->query('tab', '');
        if (! in_array($tab, ['rekap_murid', 'antrean', 'rincian'], true)) {
            $tab = $status === 'menunggu_konfirmasi' ? 'antrean' : 'rekap_murid';
        }

        $hariIni = now()->toDateString();

        // 1. 6 Bento KPI Konsolidasi (SSOT tanpa double-counting)
        $statGlobal = TagihanPembayaran::whereNotIn('status', ['tidak_aktif', 'dibatalkan'])
            ->when($tahunAjaranId, fn ($q) => $q->whereHas('paketTahunan', fn ($p) => $p->where('tahun_ajaran_id', $tahunAjaranId)))
            ->when(in_array($semesterFilter, ['ganjil', 'genap'], true), fn ($q) => $q->whereHas('paketTahunan', fn ($p) => $p->where('semester', $semesterFilter)))
            ->when($entitasFilter, fn ($q) => $q->where('entitas_tujuan_id', $entitasFilter))
            ->selectRaw("
                COUNT(*) as total_diterbitkan,
                COUNT(DISTINCT COALESCE(murid_id, peserta_didik_id)) as total_murid_tertagih,
                SUM(CASE WHEN status = 'lunas' THEN 1 ELSE 0 END) as total_lunas,
                COALESCE(SUM(nominal_tagihan), 0) as total_kewajiban,
                COALESCE(SUM(total_terbayar), 0) as nominal_terbayar,
                COALESCE(SUM(CASE WHEN status NOT IN ('lunas', 'tidak_aktif', 'dibatalkan') AND nominal_tagihan > total_terbayar THEN nominal_tagihan - total_terbayar ELSE 0 END), 0) as nominal_tertunggak,
                COALESCE(SUM(CASE WHEN status NOT IN ('lunas', 'tidak_aktif', 'dibatalkan') AND tanggal_jatuh_tempo < ? AND nominal_tagihan > total_terbayar THEN nominal_tagihan - total_terbayar ELSE 0 END), 0) as total_tunggakan_berjalan
            ", [$hariIni])
            ->first();

        $totalDiterbitkan = (int) ($statGlobal->total_diterbitkan ?? 0);
        $totalMuridTertagih = (int) ($statGlobal->total_murid_tertagih ?? 0);
        $totalLunas = (int) ($statGlobal->total_lunas ?? 0);
        $totalTagihanSemester = (float) ($statGlobal->total_kewajiban ?? 0);
        $nominalTerbayar = (float) ($statGlobal->nominal_terbayar ?? 0);
        $nominalTertunggak = (float) ($statGlobal->nominal_tertunggak ?? 0);
        $totalTunggakanBerjalan = (float) ($statGlobal->total_tunggakan_berjalan ?? 0);

        $totalMenungguVerifikasi = TagihanRiwayatPembayaran::where('status', 'menunggu_konfirmasi')->count();
        $totalMuridDitangguhkan = Murid::where('is_ditangguhkan_tagihan', true)
            ->where(function ($q) use ($hariIni) {
                $q->whereNull('dispensasi_hingga')->orWhereDate('dispensasi_hingga', '<', $hariIni);
            })
            ->count();

        // 2. TAB 1: Rekap Per Murid (Matriks 6 Bulan Semester + Status Akun & Tunggakan)
        $rombelMuridIds = null;
        if ($rombelId) {
            $rombelMuridIds = RaporAkademik::where('rombel_id', $rombelId)
                ->pluck('murid_id')
                ->unique()
                ->all();
        }

        $muridQuery = Murid::with([
            'wali',
            'rombel',
            'paketPenangguhan',
            'paketTagihan' => function ($q) use ($tahunAjaranId, $semesterFilter, $entitasFilter) {
                $q->where('status_paket', '!=', 'batal')
                    ->when($tahunAjaranId, fn ($sub) => $sub->where('tahun_ajaran_id', $tahunAjaranId))
                    ->when(in_array($semesterFilter, ['ganjil', 'genap'], true), fn ($sub) => $sub->where('semester', $semesterFilter))
                    ->when($entitasFilter, fn ($sub) => $sub->where('entitas_tujuan_id', $entitasFilter))
                    ->with(['tahunAjaran', 'entitasTujuan', 'posTagihan.entitasTujuan', 'posTagihan.alokasiPembayaran.riwayatPembayaran'])
                    ->orderByRaw("CASE WHEN tipe_paket = 'semester' THEN 0 ELSE 1 END")
                    ->orderByDesc('id');
            },
            'tagihanPembayaran' => function ($q) use ($entitasFilter) {
                $q->whereNotIn('status', ['tidak_aktif', 'dibatalkan'])
                    ->when($entitasFilter, fn ($sub) => $sub->where('entitas_tujuan_id', $entitasFilter));
            },
        ])
            ->where(function ($q) {
                $q->whereHas('paketTagihan', fn ($p) => $p->where('status_paket', '!=', 'batal'))
                    ->orWhereHas('tagihanPembayaran', fn ($t) => $t->whereNotIn('status', ['tidak_aktif', 'dibatalkan']))
                    ->orWhere('is_ditangguhkan_tagihan', true);
            });

        if ($rombelId) {
            if (! empty($rombelMuridIds)) {
                $muridQuery->whereIn('id', $rombelMuridIds);
            } else {
                $muridQuery->whereRaw('1 = 0');
            }
        }

        if ($cari !== '') {
            $muridQuery->where(function ($q) use ($cari) {
                $q->where('nama_lengkap', 'like', "%{$cari}%")
                    ->orWhere('nisn', 'like', "%{$cari}%")
                    ->orWhere('nomor_induk', 'like', "%{$cari}%")
                    ->orWhereHas('wali', fn ($w) => $w->where('nama', 'like', "%{$cari}%"));
            });
        }

        if ($tahunAjaranId || in_array($semesterFilter, ['ganjil', 'genap'], true)) {
            $muridQuery->whereHas('paketTagihan', function ($p) use ($tahunAjaranId, $semesterFilter) {
                $p->where('status_paket', '!=', 'batal')
                    ->when($tahunAjaranId, fn ($sub) => $sub->where('tahun_ajaran_id', $tahunAjaranId))
                    ->when(in_array($semesterFilter, ['ganjil', 'genap'], true), fn ($sub) => $sub->where('semester', $semesterFilter));
            });
        }

        if ($entitasFilter) {
            $muridQuery->whereHas('tagihanPembayaran', fn ($t) => $t->where('entitas_tujuan_id', $entitasFilter)->whereNotIn('status', ['tidak_aktif', 'dibatalkan']));
        }

        if ($status === 'ditangguhkan') {
            $muridQuery->where('is_ditangguhkan_tagihan', true);
        }

        $semuaMuridTertagih = $muridQuery
            ->orderByDesc('is_ditangguhkan_tagihan')
            ->orderBy('nama_lengkap')
            ->get();

        $rekapMuridCollection = $semuaMuridTertagih->map(function (Murid $murid): array {
            $paketSemester3Bln = $murid->paketTagihan->first(fn (TagihanPaketTahunan $p): bool => $p->isTagihanSemester());
            $paketSpp6Bln = $murid->paketTagihan->first(fn (TagihanPaketTahunan $p): bool => $p->isTagihanSpp());

            $rincianSemester3Bln = $paketSemester3Bln
                ? $this->layananSemester->hitungRincianBergulir($paketSemester3Bln)
                : null;
            $rincianSpp6Bln = $paketSpp6Bln
                ? $this->layananSemester->hitungRincianBergulir($paketSpp6Bln)
                : null;

            $paketUtama = $paketSemester3Bln ?? $paketSpp6Bln ?? $murid->paketTagihan->first();
            $rincianSemester = $rincianSemester3Bln ?? $rincianSpp6Bln;

            $posAktif = $murid->tagihanPembayaran;
            $totalKewajiban = round((float) $posAktif->sum('nominal_tagihan'), 2);
            $totalTerbayar = round((float) $posAktif->sum('total_terbayar'), 2);
            $sisaKewajiban = max(0.0, round($totalKewajiban - $totalTerbayar, 2));

            $tunggakanBerjalan = round((float) $posAktif
                ->filter(fn (TagihanPembayaran $t): bool => $t->status !== 'lunas' && $t->tanggal_jatuh_tempo && $t->tanggal_jatuh_tempo->lt(now()->startOfDay()))
                ->sum(fn (TagihanPembayaran $t): float => LayananRingkasanTagihanKeluarga::hitungSisaEfektif($t)), 2);

            $menungguCount = $posAktif->where('status', 'menunggu_konfirmasi')->count();
            $sedangDitangguhkan = $murid->sedangDitangguhkanTagihan();
            $sedangDispensasi = $murid->sedangDispensasiTagihan();

            if ($sedangDitangguhkan) {
                $statusRingkas = 'ditangguhkan';
            } elseif ($menungguCount > 0) {
                $statusRingkas = 'menunggu_konfirmasi';
            } elseif ($tunggakanBerjalan > 0) {
                $statusRingkas = 'menunggak';
            } elseif ($totalKewajiban > 0 && $sisaKewajiban <= 0) {
                $statusRingkas = 'lunas';
            } elseif ($totalTerbayar > 0) {
                $statusRingkas = 'dicicil';
            } else {
                $statusRingkas = 'belum_dibayar';
            }

            return [
                'murid' => $murid,
                'paket_utama' => $paketUtama,
                'paket_semester_3bln' => $paketSemester3Bln,
                'paket_spp_6bln' => $paketSpp6Bln,
                'rincian_semester' => $rincianSemester,
                'rincian_semester_3bln' => $rincianSemester3Bln,
                'rincian_spp_6bln' => $rincianSpp6Bln,
                'total_kewajiban' => $totalKewajiban,
                'total_terbayar' => $totalTerbayar,
                'sisa_kewajiban' => $sisaKewajiban,
                'tunggakan_berjalan' => $tunggakanBerjalan,
                'menunggu_count' => $menungguCount,
                'sedang_ditangguhkan' => $sedangDitangguhkan,
                'sedang_dispensasi' => $sedangDispensasi,
                'status_ringkas' => $statusRingkas,
                'jumlah_pos' => $posAktif->count(),
            ];
        });

        // Filter jenis paket (Tagihan Semester 3 Bulan vs Tagihan SPP 6 Bulan)
        if ($jenisPaketFilter === 'semester') {
            $rekapMuridCollection = $rekapMuridCollection->filter(fn (array $row): bool => $row['paket_semester_3bln'] !== null)->values();
        } elseif ($jenisPaketFilter === 'spp') {
            $rekapMuridCollection = $rekapMuridCollection->filter(fn (array $row): bool => $row['paket_spp_6bln'] !== null)->values();
        }

        // Filter status pada koleksi rekap murid (untuk menunggak, lunas, dicicil, belum_dibayar, menunggu_konfirmasi)
        if (in_array($status, ['belum_dibayar', 'dicicil', 'menunggu_konfirmasi', 'menunggak', 'lunas', 'ditangguhkan'], true)) {
            $rekapMuridCollection = $rekapMuridCollection->filter(function (array $row) use ($status): bool {
                if ($status === 'menunggak') {
                    return $row['tunggakan_berjalan'] > 0 || $row['sedang_ditangguhkan'];
                }

                return $row['status_ringkas'] === $status;
            })->values();
        }

        // Paginasi manual koleksi rekap per murid (15 per halaman)
        $halamanRekap = max(1, (int) $request->query('page_rekap', 1));
        $perHalamanRekap = 15;
        $rekapMurid = new LengthAwarePaginator(
            $rekapMuridCollection->forPage($halamanRekap, $perHalamanRekap)->values(),
            $rekapMuridCollection->count(),
            $perHalamanRekap,
            $halamanRekap,
            [
                'path' => $request->url(),
                'pageName' => 'page_rekap',
                'query' => $request->query(),
            ]
        );

        // 3. TAB 2: Antrean Konfirmasi Nominal & Bukti Orang Tua (dilengkapi kandidat FIFO JSON untuk preview live)
        $antreanCicilanRaw = TagihanRiwayatPembayaran::with([
            'tagihan.murid.wali',
            'tagihan.entitasTujuan',
            'tagihan.paketTahunan.tahunAjaran',
            'pembayar',
        ])
            ->where('status', 'menunggu_konfirmasi')
            ->when($cari !== '', function ($q) use ($cari) {
                $q->where(function ($sub) use ($cari) {
                    $sub->where('nomor_transaksi_bayar', 'like', "%{$cari}%")
                        ->orWhere('nama_pengirim', 'like', "%{$cari}%")
                        ->orWhereHas('tagihan.murid', fn ($m) => $m->where('nama_lengkap', 'like', "%{$cari}%"));
                });
            })
            ->orderBy('tanggal_bayar')
            ->orderBy('id')
            ->get();

        $antreanCicilan = $antreanCicilanRaw->map(function (TagihanRiwayatPembayaran $item): TagihanRiwayatPembayaran {
            $tagihan = $item->tagihan;
            $batas = $tagihan
                ? $this->layananSemester->hitungBatasMaksimalBayar($tagihan, $item->id)
                : ['total_sisa_fifo' => 0.0, 'total_menunggu_konfirmasi' => 0.0, 'batas_maksimal' => 0.0];

            $kandidat = $tagihan
                ? $this->layananSemester->ambilKandidatPosFifo($tagihan)->map(function (TagihanPembayaran $t): array {
                    $bulanAngka = (int) ($t->periode_bulan ?: ($t->tanggal_jatuh_tempo ? (int) $t->tanggal_jatuh_tempo->format('m') : 0));
                    $tahunAngka = (int) ($t->periode_tahun ?: ($t->tanggal_jatuh_tempo ? (int) $t->tanggal_jatuh_tempo->format('Y') : date('Y')));

                    return [
                        'id' => (int) $t->id,
                        'judul' => (string) $t->judul_tagihan,
                        'periode' => isset(LayananTagihanSemester::NAMA_BULAN[$bulanAngka])
                            ? LayananTagihanSemester::NAMA_BULAN[$bulanAngka].' '.$tahunAngka
                            : (string) $t->judul_tagihan,
                        'sisa' => LayananRingkasanTagihanKeluarga::hitungSisaEfektif($t),
                    ];
                })->values()->all()
                : [];

            $simulasiAwal = $tagihan
                ? $this->layananSemester->simulasiAlokasiFifo($tagihan, (float) $item->nominal_bayar, $item->tanggal_bayar)
                : ['alokasi' => [], 'total_teralokasi' => 0.0, 'sisa_tidak_teralokasi' => 0.0, 'jumlah_bulan_terdampak' => 0];

            $proyeksiBerikutnya = $tagihan
                ? $this->layananSemester->hitungInfoProyeksiBerikutnya($tagihan)
                : null;

            $pathBukti = (string) ($item->file_bukti_bayar ?? '');
            $item->setAttribute('batas_maksimal_fifo', $batas['total_sisa_fifo']);
            $item->setAttribute('kandidat_fifo_json', $kandidat);
            $item->setAttribute('proyeksi_berikutnya', $proyeksiBerikutnya);
            $item->setAttribute('simulasi_awal_alokasi', $simulasiAwal['alokasi']);
            $item->setAttribute('is_bukti_pdf', str_ends_with(strtolower($pathBukti), '.pdf'));
            $item->setAttribute('bukti_url', $pathBukti !== '' ? asset('storage/'.$pathBukti) : null);

            return $item;
        });

        // 4. TAB 3: Rincian Pos Tagihan & Riwayat Ledger
        $queryPos = TagihanPembayaran::with([
            'murid.wali',
            'entitasTujuan',
            'kategoriLabel',
            'verifikator',
            'transaksiKas',
            'paketTahunan.tahunAjaran',
            'alokasiPembayaran.riwayatPembayaran',
        ]);

        if ($tahun) {
            $queryPos->whereYear('tanggal_tagihan', $tahun);
        }
        if ($bulan) {
            $queryPos->whereMonth('tanggal_tagihan', $bulan);
        }
        if ($entitasFilter) {
            $queryPos->where('entitas_tujuan_id', $entitasFilter);
        }
        if ($tahunAjaranId) {
            $queryPos->whereHas('paketTahunan', fn ($p) => $p->where('tahun_ajaran_id', $tahunAjaranId));
        }
        if (in_array($semesterFilter, ['ganjil', 'genap'], true)) {
            $queryPos->whereHas('paketTahunan', fn ($p) => $p->where('semester', $semesterFilter));
        }
        if (in_array($jenisPaketFilter, ['semester', 'spp'], true)) {
            $queryPos->whereHas('paketTahunan', fn ($p) => $p->where('tipe_paket', $jenisPaketFilter));
        }
        if ($rombelId) {
            if (! empty($rombelMuridIds)) {
                $queryPos->where(function ($q) use ($rombelMuridIds) {
                    $q->whereIn('murid_id', $rombelMuridIds)->orWhereIn('peserta_didik_id', $rombelMuridIds);
                });
            } else {
                $queryPos->whereRaw('1 = 0');
            }
        }
        if ($status === 'menunggak') {
            $queryPos->whereNotIn('status', ['lunas', 'tidak_aktif', 'dibatalkan'])
                ->whereDate('tanggal_jatuh_tempo', '<', $hariIni);
        } elseif ($status === 'ditangguhkan') {
            $queryPos->whereHas('murid', fn ($m) => $m->where('is_ditangguhkan_tagihan', true));
        } elseif (in_array($status, ['belum_dibayar', 'dicicil', 'menunggu_konfirmasi', 'lunas', 'ditolak', 'dibatalkan', 'tidak_aktif'], true)) {
            $queryPos->where('status', $status);
        }

        if ($cari !== '') {
            $queryPos->where(function ($q) use ($cari) {
                $q->where('nomor_tagihan', 'like', "%{$cari}%")
                    ->orWhere('judul_tagihan', 'like', "%{$cari}%")
                    ->orWhereHas('murid', function ($sq) use ($cari) {
                        $sq->where('nama_lengkap', 'like', "%{$cari}%")
                            ->orWhere('nisn', 'like', "%{$cari}%")
                            ->orWhere('nomor_induk', 'like', "%{$cari}%");
                    });
            });
        }

        $daftarTagihan = $queryPos->orderByDesc('id')->paginate(20)->withQueryString();

        // 5. Referensi Dropdown & Modal
        $daftarMurid = Murid::with('wali')
            ->where(fn ($q) => $q->where('status_murid', 'aktif')->orWhere('status_siswa', 'aktif'))
            ->orderBy('nama_lengkap')
            ->get(['id', 'nama_lengkap', 'nisn', 'nomor_induk', 'program_pendidikan', 'tingkat_kelas', 'wali_id', 'is_ditangguhkan_tagihan']);
        $daftarSiswa = $daftarMurid;

        $daftarWali = Pengguna::whereHas('anakWali', function ($q) {
            $q->where('status_murid', 'aktif')->orWhere('status_siswa', 'aktif');
        })
            ->with(['anakWali' => function ($q) {
                $q->where('status_murid', 'aktif')->orWhere('status_siswa', 'aktif');
            }])
            ->orderBy('nama')
            ->get();

        $daftarRombel = Rombel::with('tahunAjaran')
            ->orderBy('program')
            ->orderBy('tingkat')
            ->orderBy('nama_rombel')
            ->get();

        $daftarTahunAjaran = TahunAjaran::orderByDesc('is_aktif')->orderByDesc('id')->get();
        $tahunAjaranAktif = $daftarTahunAjaran->firstWhere('is_aktif', true) ?? $daftarTahunAjaran->first();

        $daftarEntitas = TagihanEntitasTujuan::with('kantongKas')->aktif()->get();
        $semuaEntitas = TagihanEntitasTujuan::with('kantongKas')->orderBy('urutan')->orderBy('nama_entitas')->get();
        $daftarKantongKas = KeuanganKantongKas::aktif()->get();

        $daftarPaket = TagihanPaketTahunan::with(['murid', 'wali', 'tahunAjaran', 'entitasTujuan'])
            ->where('status_paket', '!=', 'batal')
            ->orderByDesc('id')
            ->limit(15)
            ->get();

        $antreanRefund = TagihanRiwayatPembayaran::with([
            'tagihan.murid.wali',
            'tagihan.entitasTujuan',
            'verifikator',
        ])
            ->where('status', 'diterima')
            ->where('status_refund', 'perlu_dikembalikan')
            ->where('nominal_kelebihan_refund', '>', 0)
            ->orderByDesc('dikonfirmasi_pada')
            ->get();

        $totalRefundMenunggu = $antreanRefund->count();
        $nominalRefundMenunggu = (float) $antreanRefund->sum('nominal_kelebihan_refund');

        $tagihanJatuhTempo = TagihanPembayaran::with(['murid.wali', 'entitasTujuan'])
            ->whereIn('status', ['belum_dibayar', 'dicicil'])
            ->where('tanggal_jatuh_tempo', '<=', now()->addDays(7))
            ->orderBy('tanggal_jatuh_tempo')
            ->limit(10)
            ->get();

        return view('admin.keuangan.tagihan.index', compact(
            'tab',
            'daftarTagihan',
            'rekapMurid',
            'status',
            'cari',
            'tahun',
            'bulan',
            'entitasFilter',
            'tahunAjaranId',
            'semesterFilter',
            'jenisPaketFilter',
            'rombelId',
            'totalDiterbitkan',
            'totalMuridTertagih',
            'totalTagihanSemester',
            'totalTunggakanBerjalan',
            'totalMenungguVerifikasi',
            'totalMuridDitangguhkan',
            'totalLunas',
            'nominalTertunggak',
            'nominalTerbayar',
            'daftarMurid',
            'daftarSiswa',
            'daftarWali',
            'daftarRombel',
            'daftarTahunAjaran',
            'daftarEntitas',
            'semuaEntitas',
            'daftarKantongKas',
            'tahunAjaranAktif',
            'daftarPaket',
            'antreanCicilan',
            'antreanRefund',
            'totalRefundMenunggu',
            'nominalRefundMenunggu',
            'tagihanJatuhTempo'
        ));
    }

    /**
     * Terbitkan Tagihan Semester (3 Bulan: 50% / 25% / 25%) atau Tagihan SPP (6 Bulan) dengan nominal ditentukan Admin.
     */
    public function storePaketSemester(TerbitkanTagihanSemesterRequest $request): RedirectResponse
    {
        try {
            $validated = $request->validated();
            $hasil = $this->layananSemester->terbitkanPaketSemester($validated, auth()->user());
            $jumlahDibuat = count($hasil['dibuat']);
            $jumlahDilewati = count($hasil['dilewati']);
            $labelJenis = ($validated['tipe_paket'] ?? 'spp') === 'semester'
                ? 'Tagihan Semester (3 bulan: 50% / 25% / 25%)'
                : 'Tagihan SPP (6 bulan)';

            if ($jumlahDibuat === 0 && $jumlahDilewati > 0) {
                return redirect()->route('admin.keuangan.tagihan.index', ['tab' => 'rekap_murid'])
                    ->with('info', "Seluruh {$jumlahDilewati} murid sasaran sudah memiliki paket {$labelJenis} pada semester dan tahun ajaran yang sama sehingga dilewati untuk mencegah duplikasi.");
            }

            $pesan = "Berhasil menerbitkan {$jumlahDibuat} paket {$labelJenis}.";
            if ($jumlahDilewati > 0) {
                $pesan .= " {$jumlahDilewati} murid dilewati karena sudah memiliki paket serupa pada semester tersebut.";
            }

            return redirect()->route('admin.keuangan.tagihan.index', ['tab' => 'rekap_murid'])
                ->with('success', $pesan);
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menerbitkan paket tagihan: '.$e->getMessage());
        }
    }

    /**
     * Halaman Detail Tagihan Per Murid (Buku Tagihan 6 Bulan Carry-Over, Riwayat Alokasi FIFO, Bayar Langsung TU, & Dispensasi).
     */
    public function detailMurid(Murid $murid): View
    {
        $murid->load(['wali', 'rombel.tahunAjaran', 'paketPenangguhan.tahunAjaran', 'pemberiDispensasi']);

        $semuaPaket = TagihanPaketTahunan::with([
            'tahunAjaran',
            'entitasTujuan',
            'posTagihan.entitasTujuan',
            'posTagihan.alokasiPembayaran.riwayatPembayaran',
            'posTagihan.riwayatPembayaran.verifikator',
        ])
            ->where(function ($q) use ($murid) {
                $q->where('murid_id', $murid->id)->orWhere('peserta_didik_id', $murid->id);
            })
            ->where('status_paket', '!=', 'batal')
            ->orderByDesc('id')
            ->get();

        $daftarPaketSemester = $semuaPaket
            ->filter(fn (TagihanPaketTahunan $p): bool => $p->isPaketSemester())
            ->map(fn (TagihanPaketTahunan $p): array => $this->layananSemester->hitungRincianBergulir($p))
            ->values();

        $daftarPaketSemester3Bln = $daftarPaketSemester
            ->filter(fn (array $r): bool => $r['paket']->isTagihanSemester())
            ->values();

        $daftarPaketSpp6Bln = $daftarPaketSemester
            ->filter(fn (array $r): bool => $r['paket']->isTagihanSpp())
            ->values();

        $daftarPaketTahunan = $semuaPaket
            ->filter(fn (TagihanPaketTahunan $p): bool => ! $p->isPaketSemester())
            ->values();

        $tagihanMandiri = TagihanPembayaran::with(['entitasTujuan', 'riwayatPembayaran.verifikator'])
            ->where(function ($q) use ($murid) {
                $q->where('murid_id', $murid->id)->orWhere('peserta_didik_id', $murid->id);
            })
            ->whereNull('paket_tahunan_id')
            ->whereNotIn('status', ['tidak_aktif', 'dibatalkan'])
            ->orderBy('tanggal_jatuh_tempo')
            ->get();

        $riwayatPembayaran = TagihanRiwayatPembayaran::with([
            'tagihan.entitasTujuan',
            'alokasiPembayaran.tagihan',
            'verifikator',
            'pemrosesRefund',
            'transaksiKas',
            'transaksiKasRefund',
        ])
            ->whereHas('tagihan', function ($q) use ($murid) {
                $q->where('murid_id', $murid->id)->orWhere('peserta_didik_id', $murid->id);
            })
            ->orderByDesc('id')
            ->get();

        $posTerbuka = TagihanPembayaran::with(['entitasTujuan', 'murid', 'paketTahunan'])
            ->where(function ($q) use ($murid) {
                $q->where('murid_id', $murid->id)->orWhere('peserta_didik_id', $murid->id);
            })
            ->whereNotIn('status', ['lunas', 'tidak_aktif', 'dibatalkan'])
            ->orderBy('periode_tahun')
            ->orderBy('periode_bulan')
            ->orderBy('tanggal_jatuh_tempo')
            ->get()
            ->map(function (TagihanPembayaran $t): array {
                $batas = $this->layananSemester->hitungBatasMaksimalBayar($t);

                return [
                    'tagihan' => $t,
                    'sisa_pos' => LayananRingkasanTagihanKeluarga::hitungSisaEfektif($t),
                    'total_sisa_fifo' => $batas['total_sisa_fifo'],
                    'proyeksi_berikutnya' => $this->layananSemester->hitungInfoProyeksiBerikutnya($t),
                ];
            });

        $ringkasanMurid = $this->layananRingkasanKeluarga->ringkasanKeluarga([$murid->id]);
        $daftarEntitas = TagihanEntitasTujuan::with('kantongKas')->aktif()->get();
        $daftarKantongKas = KeuanganKantongKas::aktif()->get();
        $daftarTahunAjaran = TahunAjaran::orderByDesc('is_aktif')->orderByDesc('id')->get();
        $tahunAjaranAktif = $daftarTahunAjaran->firstWhere('is_aktif', true) ?? $daftarTahunAjaran->first();

        return view('admin.keuangan.tagihan.detail_murid', compact(
            'murid',
            'daftarPaketSemester',
            'daftarPaketSemester3Bln',
            'daftarPaketSpp6Bln',
            'daftarPaketTahunan',
            'tagihanMandiri',
            'riwayatPembayaran',
            'posTerbuka',
            'ringkasanMurid',
            'daftarEntitas',
            'daftarKantongKas',
            'daftarTahunAjaran',
            'tahunAjaranAktif'
        ));
    }

    /**
     * Cetak Kartu Tagihan Semester A4 (Rincian 6 Bulan + Status Carry-Over & Alokasi).
     */
    public function cetakKartuSemester(TagihanPaketTahunan $paket): View
    {
        $paket->load([
            'murid.wali',
            'tahunAjaran',
            'entitasTujuan',
            'posTagihan.entitasTujuan',
            'posTagihan.alokasiPembayaran.riwayatPembayaran',
        ]);
        $rincian = $this->layananSemester->hitungRincianBergulir($paket);

        return view('admin.keuangan.tagihan.cetak_kartu_semester', compact('paket', 'rincian'));
    }

    /**
     * Jalankan sinkronisasi/evaluasi penangguhan murid secara manual oleh Admin.
     */
    public function sinkronkanPenangguhan(): RedirectResponse
    {
        $hasil = $this->layananPenangguhan->evaluasiSemuaMuridAktif(now(), auth()->user());

        return redirect()->route('admin.keuangan.tagihan.index', ['tab' => 'rekap_murid'])
            ->with(
                'success',
                "Evaluasi penangguhan selesai ({$hasil['dievaluasi']} murid diperiksa: {$hasil['baru_ditangguhkan']} baru ditangguhkan, {$hasil['dipulihkan']} dipulihkan aktif, total ditangguhkan saat ini {$hasil['total_ditangguhkan']} murid)."
            );
    }

    /**
     * Berikan dispensasi kelonggaran sementara pada murid tertangguhkan.
     */
    public function berikanDispensasi(Request $request, Murid $murid): RedirectResponse
    {
        $validated = $request->validate([
            'dispensasi_hingga' => ['required', 'date', 'after_or_equal:today'],
            'dispensasi_catatan' => ['required', 'string', 'max:500'],
        ], [
            'dispensasi_hingga.required' => 'Tanggal batas akhir dispensasi wajib diisi.',
            'dispensasi_hingga.after_or_equal' => 'Tanggal batas dispensasi tidak boleh kurang dari hari ini.',
            'dispensasi_catatan.required' => 'Catatan alasan pemberian dispensasi wajib diisi.',
        ]);

        $hingga = Carbon::parse($validated['dispensasi_hingga']);
        $this->layananPenangguhan->berikanDispensasi($murid, $hingga, $validated['dispensasi_catatan'], auth()->user());

        return redirect()->back()->with(
            'success',
            "Dispensasi akses belajar bagi {$murid->nama_lengkap} aktif hingga {$hingga->translatedFormat('d F Y')}."
        );
    }

    /**
     * Cabut dispensasi dan evaluasi ulang status penangguhan murid.
     */
    public function cabutDispensasi(Murid $murid): RedirectResponse
    {
        $hasil = $this->layananPenangguhan->cabutDispensasi($murid, auth()->user());
        $info = $hasil['ditangguhkan']
            ? 'Status murid kembali ditangguhkan karena masih terdapat tunggakan 1 semester.'
            : 'Status murid tetap aktif.';

        return redirect()->back()->with('success', "Dispensasi untuk {$murid->nama_lengkap} berhasil dicabut. {$info}");
    }

    /**
     * Catat pembayaran langsung oleh Admin (Tunai/Transfer Langsung di TU) dan langsung alokasi FIFO.
     */
    public function catatBayarManual(Request $request, TagihanPembayaran $tagihan, PelunasanTagihanService $service): RedirectResponse
    {
        $nominalRaw = $request->input('nominal_dibayar');
        if ($nominalRaw !== null && ! is_numeric($nominalRaw)) {
            $angka = preg_replace('/[^0-9]/', '', (string) $nominalRaw);
            $request->merge(['nominal_dibayar' => $angka === '' ? null : (float) $angka]);
        }

        $validated = $request->validate([
            'nominal_dibayar' => ['required', 'numeric', 'min:1000'],
            'tanggal_bayar' => ['required', 'date', 'before_or_equal:today'],
            'kantong_kas_id' => ['nullable', 'exists:keuangan_kantong_kas,id'],
            'bank_pengirim' => ['nullable', 'string', 'max:80'],
            'catatan_admin' => ['nullable', 'string', 'max:500'],
            'mode_kelebihan' => ['nullable', 'in:perpanjang_periode,refund'],
            'konfirmasi_kelebihan' => ['nullable'],
            'catatan_refund' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $opsiMitigasi = [
                'mode_kelebihan' => (string) ($validated['mode_kelebihan'] ?? 'perpanjang_periode'),
                'wajib_konfirmasi_ganda' => true,
                'konfirmasi_kelebihan' => $request->boolean('konfirmasi_kelebihan'),
                'catatan_refund' => $validated['catatan_refund'] ?? null,
                'kantong_kas_id' => ! empty($validated['kantong_kas_id']) ? (int) $validated['kantong_kas_id'] : null,
            ];

            $riwayat = $service->catatPembayaranLangsungAdmin($tagihan, $validated, auth()->user(), $opsiMitigasi);
            $jmlBulan = $riwayat->alokasiPembayaran()->count();
            $infoAlokasi = $jmlBulan > 1 ? " dan otomatis memotong {$jmlBulan} bulan secara berurutan" : '';
            $infoRefund = ((float) ($riwayat->nominal_kelebihan_refund ?? 0)) > 0
                ? ' Kelebihan sebesar Rp '.number_format((float) $riwayat->nominal_kelebihan_refund, 0, ',', '.').' tercatat untuk dikembalikan (Refund).'
                : '';

            return redirect()->back()->with(
                'success',
                "Pembayaran langsung #{$riwayat->nomor_transaksi_bayar} sebesar Rp ".number_format((float) $riwayat->nominal_bayar, 0, ',', '.')." berhasil dicatat{$infoAlokasi}.{$infoRefund}"
            );
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal mencatat pembayaran langsung: '.$e->getMessage());
        }
    }

    /**
     * Simpan tagihan personal single murid.
     */
    public function store(SimpanTagihanRequest $request): RedirectResponse
    {
        $validasi = $request->validated();
        $muridId = (int) ($validasi['murid_id'] ?? $validasi['peserta_didik_id']);
        $nomorTagihan = TagihanPembayaran::generateNomorTagihan();

        $nominal = (float) $validasi['nominal_tagihan'];
        $entitasId = $request->input('entitas_tujuan_id');

        if (! $entitasId) {
            $entitasDefault = TagihanEntitasTujuan::where('kode', 'sekolah')->first();
            $entitasId = $entitasDefault?->id;
        }

        $tagihanBaru = TagihanPembayaran::create([
            'nomor_tagihan' => $nomorTagihan,
            'murid_id' => $muridId,
            'peserta_didik_id' => $muridId,
            'kategori_label_id' => $validasi['kategori_label_id'] ?? null,
            'entitas_tujuan_id' => $entitasId,
            'judul_tagihan' => $validasi['judul_tagihan'],
            'uraian' => $request->input('uraian'),
            'periode_bulan' => $validasi['periode_bulan'] ?? null,
            'periode_tahun' => $validasi['periode_tahun'] ?? null,
            'nominal_tagihan' => $nominal,
            'total_terbayar' => 0,
            'sisa_tagihan' => $nominal,
            'tanggal_tagihan' => $validasi['tanggal_tagihan'],
            'tanggal_jatuh_tempo' => $validasi['tanggal_jatuh_tempo'],
            'status' => 'belum_dibayar',
            'catatan_admin' => $validasi['catatan_admin'] ?? null,
            'created_by' => auth()->id(),
        ]);

        try {
            $muridTarget = Murid::with('wali')->find($muridId);
            if ($muridTarget?->wali) {
                hapus_cache_badge_orang_tua((int) $muridTarget->wali_id);
                $muridTarget->wali->notify(new \App\Notifications\NotifikasiSistem(
                    judul: 'Tagihan Pendidikan Baru: '.$tagihanBaru->judul_tagihan,
                    pesan: "Tagihan {$tagihanBaru->judul_tagihan} untuk Ananda {$muridTarget->nama_lengkap} sebesar Rp ".number_format($nominal, 0, ',', '.').' telah diterbitkan.',
                    tautan: route('orangtua.tagihan.index', ['anak_id' => $muridId]),
                    kategori: 'keuangan'
                ));
            }
        } catch (\Throwable) {
        }

        return redirect()->route('admin.keuangan.tagihan.index', ['tab' => 'rincian'])
            ->with('success', "Tagihan personal {$nomorTagihan} berhasil diterbitkan.");
    }

    /**
     * Terbitkan Paket Tagihan Tahunan (Format 14 Baris Resmi PKBM Pintar Berbakat - Dipertahankan untuk kompatibilitas).
     */
    public function storePaketTahunan(Request $request): RedirectResponse
    {
        if (! $request->filled('peserta_didik_id') && $request->filled('murid_id')) {
            $request->merge(['peserta_didik_id' => $request->input('murid_id')]);
        }

        $request->validate([
            'mode_paket' => ['required', 'in:murid,siswa,keluarga'],
            'murid_id' => ['nullable', 'exists:murid,id'],
            'peserta_didik_id' => ['required_if:mode_paket,murid', 'required_if:mode_paket,siswa', 'nullable', 'exists:murid,id'],
            'wali_id' => ['required_if:mode_paket,keluarga', 'nullable', 'exists:pengguna,id'],
            'tahun_ajaran_id' => ['nullable', 'exists:tahun_ajaran,id'],
            'tanggal_surat' => ['required', 'date'],
            'program_layanan' => ['nullable', 'string', 'max:100'],
        ]);

        $mode = $request->input('mode_paket');
        $tahun = (int) date('Y', strtotime($request->input('tanggal_surat')));

        $sekolahEntitas = TagihanEntitasTujuan::where('kode', 'sekolah')->first();
        $yayasanEntitas = TagihanEntitasTujuan::where('kode', 'yayasan')->first();

        $muridList = [];

        if ($mode === 'murid' || $mode === 'siswa') {
            $targetMuridId = (int) ($request->input('murid_id') ?: $request->input('peserta_didik_id'));
            $murid = Murid::findOrFail($targetMuridId);
            $muridList[] = $murid;
        } else {
            $wali = Pengguna::findOrFail((int) $request->input('wali_id'));
            $muridList = Murid::where('wali_id', $wali->id)
                ->where(fn ($q) => $q->where('status_murid', 'aktif')->orWhere('status_siswa', 'aktif'))
                ->get();

            if ($muridList->isEmpty()) {
                return redirect()->back()->with('error', 'Orang tua / wali ini belum memiliki data anak aktif di sistem.');
            }
        }

        $paketDibuat = [];

        DB::transaction(function () use ($muridList, $request, $tahun, $sekolahEntitas, $yayasanEntitas, &$paketDibuat) {
            foreach ($muridList as $murid) {
                $nomorSurat = TagihanPaketTahunan::generateNomorSurat($tahun);

                $program = $request->input('program_layanan') ?: ($murid->program_pendidikan ?? 'Intensif - Distance Learning');
                $isKelasAkhir = in_array($murid->tingkat_kelas, ['XII', '12', 'IX', '9', 'VI', '6'], true);

                $paket = TagihanPaketTahunan::create([
                    'nomor_surat' => $nomorSurat,
                    'tipe_paket' => 'tahunan',
                    'tahun_ajaran_id' => $request->input('tahun_ajaran_id'),
                    'murid_id' => $murid->id,
                    'peserta_didik_id' => $murid->id,
                    'wali_id' => $murid->wali_id ?? $request->input('wali_id'),
                    'tanggal_surat' => $request->input('tanggal_surat'),
                    'program_layanan' => $program,
                    'total_kewajiban' => 0,
                    'total_terbayar' => 0,
                    'sisa_kewajiban' => 0,
                    'status_paket' => 'aktif',
                    'catatan' => $request->input('catatan'),
                    'created_by' => auth()->id(),
                ]);

                $template14 = [
                    ['no' => 1,  'judul' => 'Semester Ganjil', 'uraian' => null,                      'nominal' => 3000000, 'entitas' => $yayasanEntitas?->id, 'tenggat' => "{$tahun}-08-10", 'aktif' => true],
                    ['no' => 2,  'judul' => 'SPP Juli',       'uraian' => '9 Pertemuan @Rp 120.000',    'nominal' => 1080000, 'entitas' => $sekolahEntitas?->id, 'tenggat' => "{$tahun}-07-24", 'aktif' => true],
                    ['no' => 3,  'judul' => 'SPP Agustus',    'uraian' => '10 Pertemuan @Rp 120.000',   'nominal' => 1200000, 'entitas' => $sekolahEntitas?->id, 'tenggat' => "{$tahun}-08-10", 'aktif' => true],
                    ['no' => 4,  'judul' => 'SPP September',  'uraian' => '10 Pertemuan @Rp 120.000',   'nominal' => 1200000, 'entitas' => $sekolahEntitas?->id, 'tenggat' => "{$tahun}-09-10", 'aktif' => true],
                    ['no' => 5,  'judul' => 'SPP Oktober',    'uraian' => '10 Pertemuan @Rp 120.000',   'nominal' => 1200000, 'entitas' => $sekolahEntitas?->id, 'tenggat' => "{$tahun}-10-10", 'aktif' => true],
                    ['no' => 6,  'judul' => 'SPP November',   'uraian' => '10 Pertemuan @Rp 120.000',   'nominal' => 1200000, 'entitas' => $sekolahEntitas?->id, 'tenggat' => "{$tahun}-11-10", 'aktif' => true],
                    ['no' => 7,  'judul' => 'SPP Desember',   'uraian' => '10 Pertemuan @Rp 120.000',   'nominal' => 1200000, 'entitas' => $sekolahEntitas?->id, 'tenggat' => "{$tahun}-12-10", 'aktif' => true],
                    ['no' => 8,  'judul' => 'Semester Genap',  'uraian' => null,                       'nominal' => 3000000, 'entitas' => $yayasanEntitas?->id, 'tenggat' => ($tahun + 1).'-02-10', 'aktif' => true],
                    ['no' => 9,  'judul' => 'SPP Januari',    'uraian' => '9 Pertemuan @Rp 120.000',    'nominal' => 1080000, 'entitas' => $sekolahEntitas?->id, 'tenggat' => ($tahun + 1).'-01-10', 'aktif' => true],
                    ['no' => 10, 'judul' => 'SPP Februari',   'uraian' => '10 Pertemuan @Rp 120.000',   'nominal' => 1200000, 'entitas' => $sekolahEntitas?->id, 'tenggat' => ($tahun + 1).'-02-10', 'aktif' => true],
                    ['no' => 11, 'judul' => 'SPP Maret',      'uraian' => '9 Pertemuan @Rp 120.000',    'nominal' => 1080000, 'entitas' => $sekolahEntitas?->id, 'tenggat' => ($tahun + 1).'-03-10', 'aktif' => true],
                    ['no' => 12, 'judul' => 'SPP April',      'uraian' => '8 Pertemuan @Rp 120.000',    'nominal' => 960000,  'entitas' => $sekolahEntitas?->id, 'tenggat' => ($tahun + 1).'-04-10', 'aktif' => true],
                    ['no' => 13, 'judul' => 'SPP Mei',        'uraian' => null,                      'nominal' => 0,       'entitas' => $sekolahEntitas?->id, 'tenggat' => ($tahun + 1).'-05-10', 'aktif' => ! $isKelasAkhir],
                    ['no' => 14, 'judul' => 'SPP Juni',       'uraian' => null,                      'nominal' => 0,       'entitas' => $sekolahEntitas?->id, 'tenggat' => ($tahun + 1).'-06-10', 'aktif' => ! $isKelasAkhir],
                ];

                $totalPaket = 0;

                foreach ($template14 as $item) {
                    $nomorTagihan = TagihanPembayaran::generateNomorTagihan();
                    $nominal = (float) $item['nominal'];
                    $statusPos = $item['aktif'] ? 'belum_dibayar' : 'tidak_aktif';

                    TagihanPembayaran::create([
                        'nomor_tagihan' => $nomorTagihan,
                        'paket_tahunan_id' => $paket->id,
                        'murid_id' => $murid->id,
                        'peserta_didik_id' => $murid->id,
                        'entitas_tujuan_id' => $item['entitas'],
                        'nomor_urut' => $item['no'],
                        'judul_tagihan' => $item['judul'],
                        'uraian' => $item['uraian'],
                        'nominal_tagihan' => $nominal,
                        'total_terbayar' => 0,
                        'sisa_tagihan' => $nominal,
                        'tanggal_tagihan' => $request->input('tanggal_surat'),
                        'tanggal_jatuh_tempo' => $item['tenggat'],
                        'status' => $statusPos,
                        'created_by' => auth()->id(),
                    ]);

                    if ($item['aktif']) {
                        $totalPaket += $nominal;
                    }
                }

                $paket->update([
                    'total_kewajiban' => $totalPaket,
                    'sisa_kewajiban' => $totalPaket,
                ]);

                $paketDibuat[] = $paket;
            }
        });

        $jumlah = count($paketDibuat);
        $pertama = $paketDibuat[0] ?? null;

        try {
            foreach ($paketDibuat as $pkt) {
                $waliIdPkt = $pkt->wali_id ?: $pkt->murid?->wali_id;
                if ($waliIdPkt) {
                    hapus_cache_badge_orang_tua((int) $waliIdPkt);
                    $waliUser = Pengguna::find($waliIdPkt);
                    $waliUser?->notify(new \App\Notifications\NotifikasiSistem(
                        judul: 'Kartu SPP & Paket Tagihan Tahunan Terbit',
                        pesan: "Surat Rincian Kewajiban Tahunan (#{$pkt->nomor_surat}) untuk Ananda ".($pkt->murid?->nama_lengkap ?? 'Murid').' senilai Rp '.number_format((float) $pkt->total_kewajiban, 0, ',', '.').' telah tersedia.',
                        tautan: route('orangtua.tagihan.index', ['anak_id' => $pkt->murid_id]),
                        kategori: 'keuangan'
                    ));
                }
            }
        } catch (\Throwable) {
        }

        if ($jumlah === 1 && $pertama) {
            return redirect()->route('admin.keuangan.tagihan.paket_tahunan.cetak_surat', $pertama)
                ->with('success', "Surat Rincian Kewajiban Tahunan (#{$pertama->nomor_surat}) berhasil diterbitkan dan siap dicetak.");
        }

        return redirect()->route('admin.keuangan.tagihan.index')
            ->with('success', "Berhasil menerbitkan {$jumlah} paket tagihan tahunan untuk seluruh ananda dalam keluarga.");
    }

    /**
     * Cetak Surat Resmi Pemberitahuan Rincian Kewajiban Administrasi Pendidikan (Format A4 Fisik PKBM).
     */
    public function cetakSuratTahunan(TagihanPaketTahunan $paket): View
    {
        $paket->load(['murid', 'tahunAjaran', 'posTagihan.entitasTujuan']);

        return view('admin.keuangan.tagihan.cetak_surat_tahunan', compact('paket'));
    }

    /**
     * Cetak Lembar Rekapitulasi Kewajiban Tagihan Keluarga (Family Billing Statement).
     */
    public function cetakRekapKeluarga(Pengguna $wali): View
    {
        $daftarAnak = Murid::where('wali_id', $wali->id)
            ->where(fn ($q) => $q->where('status_murid', 'aktif')->orWhere('status_siswa', 'aktif'))
            ->get();

        $anakIds = $daftarAnak->pluck('id')->toArray();

        $tagihanSemua = TagihanPembayaran::with(['entitasTujuan', 'murid'])
            ->where(function ($q) use ($anakIds) {
                $q->whereIn('murid_id', $anakIds)->orWhereIn('peserta_didik_id', $anakIds);
            })
            ->orderBy('tanggal_jatuh_tempo')
            ->get();

        return view('admin.keuangan.tagihan.cetak_rekap_keluarga', compact('wali', 'daftarAnak', 'tagihanSemua'));
    }

    /**
     * Konfirmasi pembayaran cicilan oleh Admin (mendukung penyesuaian nominal riil & alokasi otomatis FIFO).
     */
    public function konfirmasiCicilan(Request $request, TagihanRiwayatPembayaran $riwayat, PelunasanTagihanService $service): RedirectResponse
    {
        $nominalRaw = $request->input('nominal_dikonfirmasi');
        $nominalDikonfirmasi = null;

        if ($nominalRaw !== null && $nominalRaw !== '') {
            if (is_numeric($nominalRaw)) {
                $nominalDikonfirmasi = (float) $nominalRaw;
            } else {
                $hanyaDigit = preg_replace('/[^0-9]/', '', (string) $nominalRaw);
                $nominalDikonfirmasi = $hanyaDigit !== '' ? (float) $hanyaDigit : null;
            }
        }

        $modeKelebihan = (string) $request->input('mode_kelebihan', 'perpanjang_periode');
        if (! in_array($modeKelebihan, ['perpanjang_periode', 'refund'], true)) {
            $modeKelebihan = 'perpanjang_periode';
        }

        try {
            $hasil = $service->verifikasiCicilan(
                $riwayat,
                auth()->user(),
                $request->input('catatan_admin'),
                $nominalDikonfirmasi,
                [
                    'mode_kelebihan' => $modeKelebihan,
                    'wajib_konfirmasi_ganda' => true,
                    'konfirmasi_kelebihan' => $request->boolean('konfirmasi_kelebihan'),
                    'catatan_refund' => $request->input('catatan_refund'),
                    'kantong_kas_id' => $request->filled('kantong_kas_id') ? (int) $request->input('kantong_kas_id') : null,
                ]
            );

            $jmlBulan = $hasil->alokasiPembayaran()->count();
            $infoAlokasi = $jmlBulan > 1
                ? " dan dialokasikan otomatis ke {$jmlBulan} bulan secara berurutan"
                : '';
            $infoRefund = ((float) ($hasil->nominal_kelebihan_refund ?? 0)) > 0
                ? ' Kelebihan sebesar Rp '.number_format((float) $hasil->nominal_kelebihan_refund, 0, ',', '.').' tercatat sebagai Refund (Perlu Dikembalikan).'
                : '';

            return redirect()->back()->with(
                'success',
                "Pembayaran #{$hasil->nomor_transaksi_bayar} sebesar Rp ".number_format((float) $hasil->nominal_bayar, 0, ',', '.')." berhasil diverifikasi sah{$infoAlokasi}.{$infoRefund}"
            );
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal memverifikasi: '.$e->getMessage());
        }
    }

    /**
     * Tandai pengembalian kelebihan dana (Refund) kepada orang tua telah selesai dan catat kas keluar BKU.
     */
    public function selesaikanRefund(Request $request, TagihanRiwayatPembayaran $riwayat, PelunasanTagihanService $service): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal_refund' => ['nullable', 'date', 'before_or_equal:today'],
            'catatan_refund' => ['nullable', 'string', 'max:500'],
            'kantong_kas_id' => ['nullable', 'exists:keuangan_kantong_kas,id'],
        ]);

        try {
            $hasil = $service->selesaikanRefund(
                $riwayat,
                auth()->user(),
                $validated['catatan_refund'] ?? null,
                $validated['tanggal_refund'] ?? null,
                ! empty($validated['kantong_kas_id']) ? (int) $validated['kantong_kas_id'] : null
            );

            return redirect()->back()->with(
                'success',
                'Pengembalian kelebihan dana (Refund) sebesar Rp '.number_format((float) $hasil->nominal_kelebihan_refund, 0, ',', '.')." untuk transaksi #{$hasil->nomor_transaksi_bayar} berhasil diselesaikan dan dibukukan ke kas keluar BKU."
            );
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal menyelesaikan refund: '.$e->getMessage());
        }
    }

    /**
     * Tolak pembayaran cicilan oleh Admin.
     */
    public function tolakCicilan(Request $request, TagihanRiwayatPembayaran $riwayat, PelunasanTagihanService $service): RedirectResponse
    {
        $request->validate(['alasan_penolakan' => 'required|string|max:500']);

        try {
            $service->tolakCicilan($riwayat, auth()->user(), (string) $request->input('alasan_penolakan'));

            return redirect()->back()->with('success', "Bukti pembayaran #{$riwayat->nomor_transaksi_bayar} berhasil ditolak.");
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal menolak: '.$e->getMessage());
        }
    }

    /**
     * Batalkan persetujuan pembayaran cicilan oleh Admin (Rollback alokasi FIFO & jurnal kas).
     */
    public function batalkanCicilan(Request $request, TagihanRiwayatPembayaran $riwayat, PelunasanTagihanService $service): RedirectResponse
    {
        try {
            $service->batalkanCicilan($riwayat, auth()->user(), $request->input('alasan_pembatalan'));

            return redirect()->back()->with('success', "Persetujuan pembayaran #{$riwayat->nomor_transaksi_bayar} beserta seluruh alokasi bulannya berhasil dibatalkan.");
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal membatalkan: '.$e->getMessage());
        }
    }

    /**
     * Buka WhatsApp pengingat pos tagihan tertentu.
     */
    public function waPengingatPos(TagihanPembayaran $tagihan, WhatsAppTagihanService $waService): RedirectResponse
    {
        $url = $waService->generateLinkPengingatPos($tagihan);

        if (! $url) {
            return redirect()->back()->with('error', 'Nomor WhatsApp orang tua / murid tidak ditemukan atau tidak valid.');
        }

        $tagihan->update([
            'terakhir_diingatkan_wa_pada' => now(),
            'jumlah_pengingat_wa' => (int) ($tagihan->jumlah_pengingat_wa ?? 0) + 1,
            'diingatkan_wa_oleh' => auth()->id(),
        ]);

        return redirect()->away($url);
    }

    /**
     * Buka WhatsApp pengingat rekapitulasi keluarga.
     */
    public function waPengingatKeluarga(Pengguna $wali, WhatsAppTagihanService $waService): RedirectResponse
    {
        $url = $waService->generateLinkPengingatKeluarga($wali);

        if (! $url) {
            return redirect()->back()->with('error', 'Nomor WhatsApp wali tidak ditemukan atau tidak ada tagihan tertunggak.');
        }

        return redirect()->away($url);
    }

    /**
     * Perbarui tagihan yang belum lunas.
     */
    public function update(SimpanTagihanRequest $request, TagihanPembayaran $tagihan): RedirectResponse
    {
        if ($tagihan->status === 'lunas') {
            return redirect()->back()->with('error', 'Tagihan yang sudah berstatus lunas tidak dapat diubah rinciannya.');
        }

        $validasi = $request->validated();
        $nominal = (float) $validasi['nominal_tagihan'];
        $sisa = max(0, $nominal - (float) $tagihan->total_terbayar);

        $muridTargetId = (int) ($validasi['murid_id'] ?? $validasi['peserta_didik_id'] ?? $tagihan->murid_id ?? $tagihan->peserta_didik_id);

        $tagihan->update([
            'murid_id' => $muridTargetId,
            'peserta_didik_id' => $muridTargetId,
            'kategori_label_id' => $validasi['kategori_label_id'] ?? null,
            'entitas_tujuan_id' => $request->input('entitas_tujuan_id', $tagihan->entitas_tujuan_id),
            'judul_tagihan' => $validasi['judul_tagihan'],
            'uraian' => $request->input('uraian', $tagihan->uraian),
            'periode_bulan' => $validasi['periode_bulan'] ?? null,
            'periode_tahun' => $validasi['periode_tahun'] ?? null,
            'nominal_tagihan' => $nominal,
            'sisa_tagihan' => $sisa,
            'tanggal_tagihan' => $validasi['tanggal_tagihan'],
            'tanggal_jatuh_tempo' => $validasi['tanggal_jatuh_tempo'],
            'catatan_admin' => $validasi['catatan_admin'] ?? null,
        ]);

        if ($tagihan->paketTahunan) {
            $tagihan->paketTahunan->rekalkulasiTotal();
        }

        return redirect()->back()
            ->with('success', "Rincian tagihan {$tagihan->nomor_tagihan} berhasil diperbarui.");
    }

    /**
     * Hapus tagihan yang belum lunas.
     */
    public function destroy(TagihanPembayaran $tagihan): RedirectResponse
    {
        if ($tagihan->status === 'lunas') {
            return redirect()->back()
                ->with('error', 'Tagihan berstatus lunas tidak dapat dihapus langsung demi integritas kas. Batalkan pelunasan terlebih dahulu.');
        }

        $nomor = $tagihan->nomor_tagihan;
        $paket = $tagihan->paketTahunan;
        $tagihan->delete();
        $paket?->rekalkulasiTotal();

        return redirect()->back()
            ->with('success', "Tagihan {$nomor} berhasil dihapus.");
    }

    /**
     * Konfirmasi pelunasan tagihan langsung.
     */
    public function konfirmasi(Request $request, TagihanPembayaran $tagihan, PelunasanTagihanService $service): RedirectResponse
    {
        try {
            $tagihanLunas = $service->konfirmasiPelunasan($tagihan, auth()->user(), $request->input('catatan_admin'));
            $kas = $tagihanLunas->transaksiKas;
            $infoKas = $kas ? " dan dibukukan ke Kas Masuk (#{$kas->nomor_transaksi})" : '';

            return redirect()->back()
                ->with('success', "Tagihan {$tagihan->nomor_tagihan} berhasil dinyatakan LUNAS{$infoKas}.");
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal memproses pelunasan: '.$e->getMessage());
        }
    }

    /**
     * Tolak bukti pembayaran tagihan oleh Admin dengan alasan spesifik.
     */
    public function tolak(Request $request, TagihanPembayaran $tagihan, PelunasanTagihanService $service): RedirectResponse
    {
        $request->validate(['alasan_penolakan' => ['required', 'string', 'max:500']]);

        try {
            $service->tolakPembayaran($tagihan, auth()->user(), (string) $request->input('alasan_penolakan'));

            return redirect()->back()
                ->with('success', "Konfirmasi bukti tagihan {$tagihan->nomor_tagihan} ditolak.");
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal memproses penolakan: '.$e->getMessage());
        }
    }

    /**
     * Batalkan status pelunasan (Rollback kas masuk & alokasi FIFO).
     */
    public function batalkanPelunasan(Request $request, TagihanPembayaran $tagihan, PelunasanTagihanService $service): RedirectResponse
    {
        try {
            $service->batalkanPelunasan($tagihan, auth()->user(), $request->input('alasan_pembatalan'));

            return redirect()->back()
                ->with('success', "Pelunasan tagihan {$tagihan->nomor_tagihan} berhasil dibatalkan.");
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal membatalkan pelunasan: '.$e->getMessage());
        }
    }

    /**
     * Simpan entitas rekening tujuan baru.
     */
    public function storeEntitasTujuan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_entitas' => ['required', 'string', 'max:100'],
            'kode' => ['nullable', 'string', 'max:50', 'unique:tagihan_entitas_tujuan,kode'],
            'nama_bank' => ['required', 'string', 'max:100'],
            'nomor_rekening' => ['required', 'string', 'max:100'],
            'atas_nama' => ['required', 'string', 'max:150'],
            'kantong_kas_id' => ['nullable', 'exists:keuangan_kantong_kas,id'],
            'instruksi_pembayaran' => ['nullable', 'string', 'max:1000'],
            'masuk_kas_sekolah' => ['nullable', 'boolean'],
            'is_aktif' => ['nullable', 'boolean'],
            'urutan' => ['nullable', 'integer', 'min:1'],
        ]);

        if (empty($validated['kode'])) {
            $validated['kode'] = Str::slug($validated['nama_entitas'].'-'.uniqid());
        }

        $validated['masuk_kas_sekolah'] = $request->boolean('masuk_kas_sekolah');
        $validated['is_aktif'] = $request->boolean('is_aktif', true);
        $urutanDiminta = $request->filled('urutan') ? (int) $request->input('urutan') : null;

        $kantongDipilihId = $request->filled('kantong_kas_id') ? (int) $request->input('kantong_kas_id') : null;
        $kantongTersinkron = null;

        DB::transaction(function () use ($validated, $urutanDiminta, $kantongDipilihId, &$kantongTersinkron): void {
            $validated['urutan'] = LayananUrutan::siapkanUrutanSimpan(TagihanEntitasTujuan::class, $urutanDiminta);
            $entitasBaru = TagihanEntitasTujuan::create($validated);
            $kantongTersinkron = KeuanganKantongKas::sinkronkanDariEntitasTagihan($entitasBaru, $kantongDipilihId);
        });

        $infoBku = $kantongTersinkron
            ? " dan otomatis tersinkron ke Sumber Dana BKU ({$kantongTersinkron->nama})."
            : '.';

        return redirect()->route('admin.keuangan.tagihan.index')
            ->with('success', "Rekening entitas {$validated['nama_entitas']} berhasil ditambahkan{$infoBku}");
    }

    /**
     * Perbarui data entitas rekening tujuan.
     */
    public function updateEntitasTujuan(Request $request, TagihanEntitasTujuan $entitas): RedirectResponse
    {
        $validated = $request->validate([
            'nama_entitas' => ['required', 'string', 'max:100'],
            'kode' => ['nullable', 'string', 'max:50', 'unique:tagihan_entitas_tujuan,kode,'.$entitas->id],
            'nama_bank' => ['required', 'string', 'max:100'],
            'nomor_rekening' => ['required', 'string', 'max:100'],
            'atas_nama' => ['required', 'string', 'max:150'],
            'kantong_kas_id' => ['nullable', 'exists:keuangan_kantong_kas,id'],
            'instruksi_pembayaran' => ['nullable', 'string', 'max:1000'],
            'masuk_kas_sekolah' => ['nullable', 'boolean'],
            'is_aktif' => ['nullable', 'boolean'],
            'urutan' => ['nullable', 'integer', 'min:1'],
        ]);

        if (empty($validated['kode'])) {
            $validated['kode'] = $entitas->kode ?: Str::slug($validated['nama_entitas']);
        }

        $validated['masuk_kas_sekolah'] = $request->boolean('masuk_kas_sekolah');
        $validated['is_aktif'] = $request->boolean('is_aktif');
        $urutanDiminta = $request->filled('urutan') ? (int) $request->input('urutan') : (int) $entitas->urutan;

        $kantongDipilihId = $request->filled('kantong_kas_id') ? (int) $request->input('kantong_kas_id') : null;
        $kantongTersinkron = null;

        DB::transaction(function () use ($entitas, $validated, $urutanDiminta, $kantongDipilihId, &$kantongTersinkron): void {
            $validated['urutan'] = LayananUrutan::siapkanUrutanSimpan(
                TagihanEntitasTujuan::class,
                $urutanDiminta,
                [],
                $entitas->id
            );
            $entitas->update($validated);
            $kantongTersinkron = KeuanganKantongKas::sinkronkanDariEntitasTagihan($entitas->fresh(), $kantongDipilihId);
        });

        $infoBku = $kantongTersinkron
            ? " (tersinkron ke Sumber Dana BKU: {$kantongTersinkron->nama})."
            : '.';

        return redirect()->route('admin.keuangan.tagihan.index')
            ->with('success', "Rekening entitas {$entitas->nama_entitas} berhasil diperbarui{$infoBku}");
    }

    /**
     * Hapus atau nonaktifkan entitas rekening tujuan.
     */
    public function destroyEntitasTujuan(TagihanEntitasTujuan $entitas): RedirectResponse
    {
        if ($entitas->tagihan()->exists()) {
            $entitas->update(['is_aktif' => false]);

            return redirect()->route('admin.keuangan.tagihan.index')
                ->with('info', "Rekening {$entitas->nama_entitas} telah memiliki riwayat tagihan terbit, sehingga statusnya dinonaktifkan (bukan dihapus permanen) demi menjaga integritas data.");
        }

        $nama = $entitas->nama_entitas;
        DB::transaction(function () use ($entitas): void {
            $entitas->delete();
            LayananUrutan::rapikanUrutan(TagihanEntitasTujuan::class);
        });

        return redirect()->route('admin.keuangan.tagihan.index')
            ->with('success', "Rekening entitas {$nama} berhasil dihapus permanen.");
    }
}
