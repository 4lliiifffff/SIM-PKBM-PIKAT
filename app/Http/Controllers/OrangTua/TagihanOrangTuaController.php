<?php

declare(strict_types=1);

namespace App\Http\Controllers\OrangTua;

use App\Http\Controllers\Controller;
use App\Http\Requests\OrangTua\KirimBuktiPembayaranRequest;
use App\Models\Murid;
use App\Models\TagihanEntitasTujuan;
use App\Models\TagihanPaketTahunan;
use App\Models\TagihanPembayaran;
use App\Models\TagihanRiwayatPembayaran;
use App\Services\Keamanan\LayananOtorisasiBerkas;
use App\Services\Keuangan\LayananRingkasanTagihanKeluarga;
use App\Services\Keuangan\LayananTagihanSemester;
use App\Services\Keuangan\PelunasanTagihanService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TagihanOrangTuaController extends Controller
{
    public function __construct(
        protected LayananRingkasanTagihanKeluarga $layananTagihan,
        protected LayananTagihanSemester $layananSemester,
    ) {}

    /**
     * Halaman Utama: Dashboard Tagihan Semester Per Bulan, Carry-Over Tunggakan, Simulator FIFO, & Riwayat Angsuran.
     */
    public function index(Request $request): View
    {
        $waliId = (int) auth()->id();
        $daftarAnak = Murid::with(['paketPenangguhan', 'rombel'])
            ->where('wali_id', $waliId)
            ->orderBy('nama_lengkap')
            ->get();
        $anakIds = $daftarAnak->pluck('id')->all();

        $anakDipilihId = $request->query('anak_id') ? (int) $request->query('anak_id') : null;
        if ($anakDipilihId && ! in_array($anakDipilihId, $anakIds, true)) {
            $anakDipilihId = null;
        }
        $status = (string) $request->query('status', 'semua');

        $targetAnakIds = $anakDipilihId ? [$anakDipilihId] : $anakIds;

        $daftarTagihan = collect();
        if (! empty($targetAnakIds)) {
            $query = $this->layananTagihan->queryTagihanAktifAnak($targetAnakIds)
                ->with([
                    'murid',
                    'entitasTujuan',
                    'kategoriLabel',
                    'verifikator',
                    'paketTahunan',
                    'alokasiPembayaran.riwayatPembayaran',
                    'riwayatPembayaran.verifikator',
                    'riwayatPembayaran.alokasiPembayaran.tagihan',
                ]);

            if ($status === 'ditolak') {
                $query->where(function ($sub) {
                    $sub->where('status', 'ditolak')
                        ->orWhereHas('riwayatPembayaran', fn ($r) => $r->where('status', 'ditolak'));
                });
            } elseif (in_array($status, ['belum_dibayar', 'dicicil', 'menunggu_konfirmasi', 'lunas'], true)) {
                $query->where('status', $status);
            }

            $daftarTagihan = $query->orderBy('tanggal_jatuh_tempo')->orderBy('id')->paginate(20)->withQueryString();
        } else {
            $daftarTagihan = TagihanPembayaran::whereRaw('1 = 0')->paginate(20);
        }

        // Statistik Finansial Keluarga (100% SSOT dengan Dashboard & Admin)
        $ringkasan = $this->layananTagihan->ringkasanKeluarga($anakIds);
        $totalKewajibanKeluarga = $ringkasan['total_kewajiban'];
        $totalTerbayarKeluarga = $ringkasan['total_terbayar'];
        $totalBelumDibayar = $ringkasan['total_belum_dibayar'];
        $totalTunggakanBerjalan = $ringkasan['total_tunggakan_berjalan'];
        $totalMenungguVerifikasi = $ringkasan['menunggu_konfirmasi'];
        $totalDitolak = $ringkasan['total_ditolak'];
        $totalLunas = $ringkasan['total_lunas'];
        $daftarAnakDitangguhkan = $ringkasan['daftar_anak_ditangguhkan'];

        // Rekening Resmi PKBM Pintar Berbakat & Yayasan Mitra Sauyunan
        $rekeningResmi = TagihanEntitasTujuan::aktif()->get();

        // Paket Tagihan Semester & Tahunan Seluruh Anak (sesuai filter anak jika dipilih)
        $semuaPaketAnak = ! empty($targetAnakIds)
            ? TagihanPaketTahunan::with([
                'murid',
                'tahunAjaran',
                'entitasTujuan',
                'posTagihan.entitasTujuan',
                'posTagihan.alokasiPembayaran.riwayatPembayaran',
                'posTagihan.riwayatPembayaran.verifikator',
            ])
                ->where(function ($q) use ($targetAnakIds) {
                    $q->whereIn('murid_id', $targetAnakIds)->orWhereIn('peserta_didik_id', $targetAnakIds);
                })
                ->where('status_paket', '!=', 'batal')
                ->orderByDesc('id')
                ->get()
            : collect();

        $paketSemesterAnak = $semuaPaketAnak
            ->filter(fn (TagihanPaketTahunan $p): bool => $p->isPaketSemester())
            ->map(function (TagihanPaketTahunan $paket): array {
                $rincian = $this->layananSemester->hitungRincianBergulir($paket);

                // Cari pos pertama yang masih belum lunas sebagai pemicu bayar utama untuk paket ini
                $posTerbukaPertama = collect($rincian['daftar_bulan'])
                    ->first(fn (array $b): bool => $b['aktif'] && $b['sisa_bulan_ini'] > 0);
                $tagihanPemicu = $posTerbukaPertama['tagihan'] ?? null;

                $batasInfo = $tagihanPemicu
                    ? $this->layananSemester->hitungBatasMaksimalBayar($tagihanPemicu)
                    : ['total_sisa_fifo' => 0.0, 'total_menunggu_konfirmasi' => 0.0, 'batas_maksimal' => 0.0];

                $kandidatFifo = $tagihanPemicu
                    ? $this->layananSemester->ambilKandidatPosFifo($tagihanPemicu)->map(function (TagihanPembayaran $t): array {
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

                $rincian['tagihan_pemicu'] = $tagihanPemicu;
                $rincian['batas_maksimal'] = $batasInfo['batas_maksimal'];
                $rincian['menunggu_konfirmasi_nominal'] = $batasInfo['total_menunggu_konfirmasi'];
                $rincian['kandidat_fifo'] = $kandidatFifo;

                return $rincian;
            })
            ->values();

        $paketTahunanAnak = $semuaPaketAnak
            ->filter(fn (TagihanPaketTahunan $p): bool => ! $p->isPaketSemester())
            ->values();

        // Pisahkan secara jelas antara Tagihan Semester (3 Bulan: 50%/25%/25%) dan Tagihan SPP (6 Bulan)
        $paketSemesterTigaBulan = $paketSemesterAnak
            ->filter(fn (array $r): bool => $r['paket']->isTagihanSemester())
            ->values();

        $paketSppEnamBulan = $paketSemesterAnak
            ->filter(fn (array $r): bool => $r['paket']->isTagihanSpp())
            ->values();

        $tab = (string) $request->query('tab', '');
        if (! in_array($tab, ['semester', 'spp', 'riwayat'], true)) {
            if ($paketSemesterTigaBulan->isNotEmpty()) {
                $tab = 'semester';
            } elseif ($paketSppEnamBulan->isNotEmpty()) {
                $tab = 'spp';
            } else {
                $tab = 'riwayat';
            }
        }

        // Tentukan 1 aksi pembayaran prioritas tertinggi untuk Hero Card (Action-First UX)
        $aksiMendesak = null;
        $kandidatHero = $paketSemesterTigaBulan->concat($paketSppEnamBulan)
            ->first(fn (array $r): bool => ! empty($r['tagihan_pemicu']) && ($r['batas_maksimal'] ?? 0) > 0);
        if ($kandidatHero) {
            /** @var TagihanPembayaran $tHero */
            $tHero = $kandidatHero['tagihan_pemicu'];
            $bulanHero = collect($kandidatHero['daftar_bulan'])
                ->first(fn (array $b): bool => ($b['tagihan']->id ?? null) === $tHero->id);
            $aksiMendesak = [
                'paket' => $kandidatHero['paket'],
                'tagihan' => $tHero,
                'nama_murid' => $kandidatHero['paket']->murid?->nama_lengkap ?? 'Ananda',
                'jenis_label' => $kandidatHero['paket']->label_jenis_paket,
                'judul' => $tHero->judul_tagihan,
                'nominal_wajib_sekarang' => (float) ($bulanHero['total_harus_dibayar'] ?? $tHero->sisa_tagihan),
                'sisa_paket' => (float) $kandidatHero['sisa_semester'],
                'batas_maksimal' => (float) $kandidatHero['batas_maksimal'],
                'kandidat_fifo' => $kandidatHero['kandidat_fifo'],
                'jatuh_tempo' => $tHero->tanggal_jatuh_tempo,
                'is_terlambat' => $tHero->tanggal_jatuh_tempo && $tHero->tanggal_jatuh_tempo->lt(now()->startOfDay()),
            ];
        }

        // Peta metadata FIFO untuk setiap item di $daftarTagihan (untuk tombol Bayar di daftar pos rincian)
        $metaBayarPos = [];
        foreach ($daftarTagihan as $tPos) {
            if ($tPos->status === 'lunas') {
                continue;
            }
            $batas = $this->layananSemester->hitungBatasMaksimalBayar($tPos);
            $kandidat = $this->layananSemester->ambilKandidatPosFifo($tPos)->map(function (TagihanPembayaran $t): array {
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
            })->values()->all();

            $metaBayarPos[$tPos->id] = [
                'batas_maksimal' => $batas['batas_maksimal'],
                'total_sisa_fifo' => $batas['total_sisa_fifo'],
                'menunggu_nominal' => $batas['total_menunggu_konfirmasi'],
                'kandidat_fifo' => $kandidat,
            ];
        }

        // Riwayat pengajuan & pembayaran keluarga terbaru
        $riwayatPembayaranKeluarga = ! empty($targetAnakIds)
            ? TagihanRiwayatPembayaran::with(['tagihan.murid', 'tagihan.entitasTujuan', 'alokasiPembayaran.tagihan', 'verifikator'])
                ->whereHas('tagihan', function ($q) use ($targetAnakIds) {
                    $q->where(function ($sub) use ($targetAnakIds) {
                        $sub->whereIn('murid_id', $targetAnakIds)->orWhereIn('peserta_didik_id', $targetAnakIds);
                    });
                })
                ->orderByDesc('id')
                ->limit(15)
                ->get()
            : collect();

        return view('orangtua.tagihan', compact(
            'tab',
            'daftarTagihan',
            'daftarAnak',
            'anakDipilihId',
            'status',
            'totalKewajibanKeluarga',
            'totalTerbayarKeluarga',
            'totalBelumDibayar',
            'totalTunggakanBerjalan',
            'totalMenungguVerifikasi',
            'totalDitolak',
            'totalLunas',
            'daftarAnakDitangguhkan',
            'rekeningResmi',
            'paketSemesterAnak',
            'paketSemesterTigaBulan',
            'paketSppEnamBulan',
            'paketTahunanAnak',
            'aksiMendesak',
            'metaBayarPos',
            'riwayatPembayaranKeluarga'
        ));
    }

    /**
     * Kirim bukti transfer dan ajukan pembayaran / cicilan (mendukung kelebihan bayar otomatis potong bulan berikutnya).
     */
    public function kirimBukti(KirimBuktiPembayaranRequest $request, TagihanPembayaran $tagihan, PelunasanTagihanService $service): RedirectResponse
    {
        $waliId = (int) auth()->id();

        $murid = $tagihan->murid;
        if (! $murid || (int) $murid->wali_id !== $waliId) {
            abort(403, 'Anda tidak memiliki hak akses terhadap tagihan ini.');
        }

        if ($tagihan->status === 'lunas') {
            return redirect()->back()->with('error', 'Tagihan ini sudah berstatus lunas.');
        }

        $validasi = $request->validated();

        $fileBukti = $request->file('file_bukti_bayar');
        $ekstensiAman = $fileBukti->extension() ?: 'jpg';
        $namaBerkas = 'bukti_bayar_'.$tagihan->nomor_tagihan.'_'.time().'_'.Str::random(8).'.'.$ekstensiAman;
        $path = $fileBukti->storeAs('bukti_tagihan', $namaBerkas, 'local');

        try {
            $payload = [
                'nominal_dibayar' => $validasi['nominal_dibayar'],
                'tanggal_bayar' => $validasi['tanggal_bayar'],
                'bank_pengirim' => $validasi['bank_pengirim'],
                'nomor_rekening_pengirim' => $validasi['nomor_rekening_pengirim'] ?? null,
                'nama_pengirim' => auth()->user()->nama,
                'file_bukti_bayar' => $path,
                'catatan_pembayar' => $validasi['catatan_pembayar'] ?? null,
            ];

            $riwayat = $service->ajukanCicilan($tagihan, $payload, auth()->user());
            $pesanLintas = $riwayat->is_lintas_bulan
                ? ' Kelebihan nominal akan otomatis memotong tagihan bulan berikutnya saat diverifikasi.'
                : '';

            return redirect()->route('orangtua.tagihan.index', ['anak_id' => $murid->id])
                ->with('sukses', "Bukti pembayaran sebesar Rp ".number_format((float) $riwayat->nominal_bayar, 0, ',', '.')." berhasil dikirim dan menunggu konfirmasi staf TU.{$pesanLintas}");
        } catch (Exception $e) {
            LayananOtorisasiBerkas::hapusBerkas($path);

            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Cetak kuitansi resmi pelunasan total.
     */
    public function kuitansi(TagihanPembayaran $tagihan): View
    {
        $waliId = (int) auth()->id();
        $tagihan->load(['murid.wali', 'entitasTujuan', 'kategoriLabel', 'verifikator', 'transaksiKas']);
        $murid = $tagihan->murid;

        if (! $murid || (int) $murid->wali_id !== $waliId) {
            abort(403, 'Anda tidak memiliki hak akses terhadap kuitansi ini.');
        }

        if ($tagihan->status !== 'lunas') {
            abort(404, 'Kuitansi pelunasan hanya dapat diterbitkan untuk tagihan yang sudah berstatus lunas.');
        }

        return view('orangtua.kuitansi', compact('tagihan', 'murid'));
    }

    /**
     * Cetak kuitansi tanda terima angsuran / cicilan ke-X (termasuk rincian alokasi lintas bulan).
     */
    public function kuitansiCicilan(TagihanRiwayatPembayaran $riwayat): View
    {
        $waliId = (int) auth()->id();
        $riwayat->load(['tagihan.murid.wali', 'tagihan.entitasTujuan', 'alokasiPembayaran.tagihan', 'verifikator']);
        $tagihan = $riwayat->tagihan;
        $murid = $tagihan?->murid;

        if (! $murid || (int) $murid->wali_id !== $waliId) {
            abort(403, 'Anda tidak memiliki hak akses terhadap kuitansi angsuran ini.');
        }

        if ($riwayat->status !== 'diterima') {
            abort(404, 'Kuitansi angsuran hanya dapat dicetak setelah diverifikasi sah oleh admin.');
        }

        return view('orangtua.kuitansi_cicilan', compact('riwayat'));
    }

    /**
     * Cetak Kartu Tagihan Semester / Tahunan Digital.
     */
    public function cetakKartuSpp(TagihanPaketTahunan $paket): View
    {
        $waliId = (int) auth()->id();
        $murid = $paket->murid;

        if (! $murid || (int) $murid->wali_id !== $waliId) {
            abort(403, 'Anda tidak memiliki hak akses terhadap Kartu Tagihan ini.');
        }

        $paket->load(['murid.wali', 'tahunAjaran', 'entitasTujuan', 'posTagihan.entitasTujuan', 'posTagihan.alokasiPembayaran.riwayatPembayaran']);

        if ($paket->isPaketSemester()) {
            $rincian = $this->layananSemester->hitungRincianBergulir($paket);

            return view('admin.keuangan.tagihan.cetak_kartu_semester', compact('paket', 'rincian'));
        }

        return view('admin.keuangan.tagihan.cetak_surat_tahunan', compact('paket'));
    }

    /**
     * Cetak Lembar Rekapitulasi Kewajiban Tagihan Keluarga (Family Billing Statement) milik Orang Tua login.
     */
    public function cetakRekapKeluarga(): View
    {
        $wali = auth()->user();
        $daftarAnak = Murid::where('wali_id', $wali->id)
            ->orderBy('nama_lengkap')
            ->get();

        $anakIds = $daftarAnak->pluck('id')->all();

        $tagihanSemua = ! empty($anakIds)
            ? $this->layananTagihan->queryTagihanAktifAnak($anakIds)
                ->with(['entitasTujuan', 'murid'])
                ->orderBy('tanggal_jatuh_tempo')
                ->get()
            : collect();

        return view('admin.keuangan.tagihan.cetak_rekap_keluarga', compact('wali', 'daftarAnak', 'tagihanSemua'));
    }
}
