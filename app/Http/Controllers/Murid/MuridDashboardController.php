<?php

declare(strict_types=1);

namespace App\Http\Controllers\Murid;

use App\Http\Controllers\Controller;
use App\Models\Murid;
use App\Models\RaporAkademik;
use App\Models\TagihanPaketTahunan;
use App\Services\Akademik\LayananBahanAjarMurid;
use App\Services\Keuangan\LayananRingkasanTagihanKeluarga;
use App\Services\Keuangan\LayananTagihanSemester;
use App\Services\LayananKartuPelajar;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Controller Portal Murid Kesetaraan.
 * Mengelola dashboard belajar, e-Rapor multi-semester, cetak A4 resmi, rombongan belajar, dan Kartu Pelajar Digital.
 */
class MuridDashboardController extends Controller
{
    public function __construct(
        private readonly LayananBahanAjarMurid $layananBahanAjar,
        private readonly LayananRingkasanTagihanKeluarga $layananTagihan
    ) {}

    /**
     * Tampilkan Dashboard Belajar Murid dengan data SSOT lintas peran.
     */
    public function index(): View
    {
        $murid = Murid::with(['dokumen', 'wali', 'kartuPelajar'])
            ->where('pengguna_id', Auth::id())
            ->first();

        $raporTerbaru = null;
        $rombelAktif = null;
        $totalBahanAjar = 0;
        $totalDokumen = 0;
        $statusDokumenWajib = [];
        $jumlahDokumenWajibLengkap = 0;
        $ringkasanKehadiran = [
            'hadir' => 0,
            'sakit' => 0,
            'izin' => 0,
            'alpa' => 0,
            'total_hari' => 0,
            'persentase' => 0.0,
        ];
        $ringkasanTagihan = $this->layananTagihan->ringkasanKeluarga([]);
        $rincianPaketAktif = collect();

        if ($murid) {
            $semuaRapor = RaporAkademik::with(['rombel.tahunAjaran', 'rombel.waliTutor', 'tahunAjaran'])
                ->where('murid_id', $murid->id)
                ->latest('id')
                ->get();

            $raporTerbaru = $semuaRapor->first();
            $rombelAktif = $murid->rombelAktif();

            // SSOT: Identik 100% dengan kueri halaman Bank Bahan & Modul Ajar (termasuk materi umum)
            $totalBahanAjar = $this->layananBahanAjar->queryUntukMurid($murid, $rombelAktif)->count();

            $totalDokumen = $murid->dokumen->count();
            $statusDokumenWajib = $murid->statusKelengkapanDokumenWajib();
            $jumlahDokumenWajibLengkap = count(array_filter($statusDokumenWajib, fn (array $item): bool => $item['lengkap']));

            // SSOT Kehadiran lintas semester (0.0% saat 0 hari efektif)
            $hadir = (int) $semuaRapor->sum('hadir');
            $sakit = (int) $semuaRapor->sum('sakit');
            $izin = (int) $semuaRapor->sum('izin');
            $alpa = (int) $semuaRapor->sum('alpa');
            $totalHari = $hadir + $sakit + $izin + $alpa;
            $ringkasanKehadiran = [
                'hadir' => $hadir,
                'sakit' => $sakit,
                'izin' => $izin,
                'alpa' => $alpa,
                'total_hari' => $totalHari,
                'persentase' => $totalHari > 0 ? round(($hadir / $totalHari) * 100, 1) : 0.0,
            ];

            // SSOT Ringkasan Administrasi / Tagihan Murid (Read-Only, membantu khususnya bagi murid mandiri tanpa wali)
            $ringkasanTagihan = $this->layananTagihan->ringkasanKeluarga([$murid->id]);

            $layananSem = app(LayananTagihanSemester::class);
            $rincianPaketAktif = TagihanPaketTahunan::with(['tahunAjaran', 'posTagihan'])
                ->where(function ($q) use ($murid) {
                    $q->where('murid_id', $murid->id)->orWhere('peserta_didik_id', $murid->id);
                })
                ->whereIn('tipe_paket', ['semester', 'spp'])
                ->where('status_paket', '!=', 'batal')
                ->orderByRaw("CASE WHEN tipe_paket = 'semester' THEN 0 ELSE 1 END")
                ->orderByDesc('id')
                ->get()
                ->map(fn (TagihanPaketTahunan $p): array => $layananSem->hitungRincianBergulir($p));
        }

        return view('murid.dashboard', [
            'murid' => $murid,
            'raporTerbaru' => $raporTerbaru,
            'rombelAktif' => $rombelAktif,
            'totalBahanAjar' => $totalBahanAjar,
            'totalDokumen' => $totalDokumen,
            'statusDokumenWajib' => $statusDokumenWajib,
            'jumlahDokumenWajibLengkap' => $jumlahDokumenWajibLengkap,
            'ringkasanKehadiran' => $ringkasanKehadiran,
            'ringkasanTagihan' => $ringkasanTagihan,
            'rincianPaketAktif' => $rincianPaketAktif,
        ]);
    }

    /**
     * Halaman khusus bagi murid yang akunnya ditangguhkan akibat belum membayar tagihan 1 semester penuh.
     * Jika status penangguhan sudah dicabut (atau dalam dispensasi), otomatis kembali ke dashboard.
     */
    public function ditangguhkan(): View|RedirectResponse
    {
        $murid = Murid::with(['wali', 'paketPenangguhan.tahunAjaran', 'paketPenangguhan.posTagihan'])
            ->where('pengguna_id', Auth::id())
            ->first();

        if (! $murid || ! $murid->sedangDitangguhkanTagihan()) {
            return redirect()->route('murid.dashboard');
        }

        $ringkasanTagihan = $this->layananTagihan->ringkasanKeluarga([$murid->id]);

        return view('murid.ditangguhkan', [
            'murid' => $murid,
            'paketPemicu' => $murid->paketPenangguhan,
            'ringkasanTagihan' => $ringkasanTagihan,
        ]);
    }

    /**
     * Tampilkan Lembar e-Rapor Digital Murid dengan dukungan Multi-Semester.
     */
    public function raport(Request $request): View
    {
        $murid = Murid::where('pengguna_id', Auth::id())->first();

        $daftarRapor = collect();
        $rapor = null;

        if ($murid) {
            $daftarRapor = RaporAkademik::with(['rombel', 'tahunAjaran'])
                ->where('murid_id', $murid->id)
                ->orderByDesc('id')
                ->get();

            $relasiDetail = [
                'rombel.waliTutor',
                'tahunAjaran',
                'nilaiAkademik.mataPelajaran',
                'nilaiAkademik.tutor',
                'pengesahKepsek',
            ];

            if ($request->filled('rapor_id')) {
                $raporId = (int) $request->rapor_id;
                $rapor = RaporAkademik::with($relasiDetail)
                    ->where('murid_id', $murid->id)
                    ->where('id', $raporId)
                    ->first();
            }

            if (! $rapor && $daftarRapor->isNotEmpty()) {
                $rapor = RaporAkademik::with($relasiDetail)
                    ->where('murid_id', $murid->id)
                    ->latest('id')
                    ->first();
            }
        }

        return view('murid.raport', [
            'murid' => $murid,
            'rapor' => $rapor,
            'daftarRapor' => $daftarRapor,
        ]);
    }

    /**
     * Cetak Lembar e-Rapor A4 Resmi untuk Murid (hanya tersedia setelah diterbitkan dan disahkan Kepala Sekolah).
     */
    public function cetakRapor(RaporAkademik $rapor): View|RedirectResponse
    {
        $murid = Murid::where('pengguna_id', Auth::id())->first();

        if (! $murid || (int) $rapor->murid_id !== (int) $murid->id) {
            abort(403, 'Anda tidak memiliki hak akses terhadap e-Rapor ini.');
        }

        if (! $rapor->boleh_cetak_resmi) {
            return redirect()
                ->route('murid.raport', ['rapor_id' => $rapor->id])
                ->with('peringatan', 'e-Rapor resmi hanya dapat dicetak setelah diterbitkan dan disahkan oleh Kepala Sekolah.');
        }

        $rapor->load([
            'tahunAjaran',
            'rombel.waliTutor',
            'nilaiAkademik.mataPelajaran',
            'nilaiAkademik.tutor',
            'pengesahKepsek',
        ]);

        $urlKembali = route('murid.raport', ['rapor_id' => $rapor->id]);

        return view('admin.buku_induk.rapor_cetak', compact('murid', 'rapor', 'urlKembali'));
    }

    /**
     * Tampilkan Informasi Rombongan Belajar, Tutor Pengampu, KKM Aktual, dan Rekan Sekelas.
     */
    public function rombel(): View
    {
        $murid = Murid::where('pengguna_id', Auth::id())->first();
        $rombel = $murid ? $murid->rombelAktif() : null;

        $daftarMataPelajaran = collect();
        $temanSekelas = collect();
        $standarKkmLabel = '-';
        $faseKurikulum = '-';

        if ($rombel) {
            $faseKurikulum = fase_kurikulum_merdeka($rombel->tingkat);

            $daftarMataPelajaran = DB::table('rombel_mata_pelajaran')
                ->join('mata_pelajaran', 'rombel_mata_pelajaran.mata_pelajaran_id', '=', 'mata_pelajaran.id')
                ->leftJoin('pengguna', 'rombel_mata_pelajaran.tutor_id', '=', 'pengguna.id')
                ->where('rombel_mata_pelajaran.rombel_id', $rombel->id)
                ->select(
                    'mata_pelajaran.id as mapel_id',
                    'mata_pelajaran.kode_mapel',
                    'mata_pelajaran.nama_mapel',
                    'mata_pelajaran.kkm',
                    'pengguna.nama as nama_tutor',
                    'pengguna.email as email_tutor'
                )
                ->orderBy('mata_pelajaran.nama_mapel')
                ->get();

            if ($daftarMataPelajaran->isNotEmpty()) {
                $kkmMin = (int) $daftarMataPelajaran->min('kkm');
                $kkmMax = (int) $daftarMataPelajaran->max('kkm');
                $standarKkmLabel = $kkmMin === $kkmMax
                    ? "{$kkmMin} / 100"
                    : "{$kkmMin} - {$kkmMax} / 100";
            }

            // Ambil rekan sekelas di rombel yang sama via rapor_akademik (serta sertakan murid sendiri bila terpetakan via fallback)
            $pesertaIds = RaporAkademik::where('rombel_id', $rombel->id)
                ->pluck('murid_id')
                ->push($murid?->id)
                ->filter()
                ->unique()
                ->values();

            if ($pesertaIds->isNotEmpty()) {
                $temanSekelas = Murid::whereIn('id', $pesertaIds)
                    ->orderBy('nama_lengkap')
                    ->get();
            }
        }

        return view('murid.rombel', [
            'murid' => $murid,
            'rombel' => $rombel,
            'daftarMataPelajaran' => $daftarMataPelajaran,
            'temanSekelas' => $temanSekelas,
            'standarKkmLabel' => $standarKkmLabel,
            'faseKurikulum' => $faseKurikulum,
        ]);
    }

    /**
     * Tampilkan Kartu Pelajar Digital Murid (tanpa kode QR).
     */
    public function kartu(LayananKartuPelajar $layananKartuPelajar): View
    {
        $murid = Murid::with('kartuPelajar')->where('pengguna_id', Auth::id())->first();
        $kartu = null;

        if ($murid) {
            $kartu = $murid->kartuPelajar ?? $layananKartuPelajar->terbitkanKartu($murid);
        }

        return view('murid.kartu', [
            'murid' => $murid,
            'kartu' => $kartu,
        ]);
    }
}
