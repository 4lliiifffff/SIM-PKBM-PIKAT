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
use App\Services\Keuangan\LayananRingkasanTagihanKeluarga;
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
    ) {}

    /**
     * Halaman Utama: Dashboard Tagihan Keluarga, Kartu SPP Digital, & Riwayat Angsuran.
     */
    public function index(Request $request): View
    {
        $waliId = (int) auth()->id();
        $daftarAnak = Murid::where('wali_id', $waliId)->orderBy('nama_lengkap')->get();
        $anakIds = $daftarAnak->pluck('id')->all();

        $anakDipilihId = $request->query('anak_id') ? (int) $request->query('anak_id') : null;
        $status = (string) $request->query('status', 'semua');

        $daftarTagihan = collect();
        if (! empty($anakIds)) {
            $query = $this->layananTagihan->queryTagihanAktifAnak($anakIds)
                ->with([
                    'murid',
                    'entitasTujuan',
                    'kategoriLabel',
                    'verifikator',
                    'paketTahunan',
                    'riwayatPembayaran.verifikator',
                ]);

            if ($anakDipilihId && in_array($anakDipilihId, $anakIds, true)) {
                $query->where(function ($sub) use ($anakDipilihId) {
                    $sub->where('murid_id', $anakDipilihId)->orWhere('peserta_didik_id', $anakDipilihId);
                });
            }

            if ($status === 'ditolak') {
                $query->where(function ($sub) {
                    $sub->where('status', 'ditolak')
                        ->orWhereHas('riwayatPembayaran', fn ($r) => $r->where('status', 'ditolak'));
                });
            } elseif (in_array($status, ['belum_dibayar', 'dicicil', 'menunggu_konfirmasi', 'lunas'], true)) {
                $query->where('status', $status);
            }

            $daftarTagihan = $query->orderBy('tanggal_jatuh_tempo')->paginate(20)->withQueryString();
        } else {
            $daftarTagihan = TagihanPembayaran::whereRaw('1 = 0')->paginate(20);
        }

        // Statistik Finansial Keluarga (100% SSOT dengan Dashboard & Admin)
        $ringkasan = $this->layananTagihan->ringkasanKeluarga($anakIds);
        $totalKewajibanKeluarga = $ringkasan['total_kewajiban'];
        $totalTerbayarKeluarga = $ringkasan['total_terbayar'];
        $totalBelumDibayar = $ringkasan['total_belum_dibayar'];
        $totalMenungguVerifikasi = $ringkasan['menunggu_konfirmasi'];
        $totalDitolak = $ringkasan['total_ditolak'];
        $totalLunas = $ringkasan['total_lunas'];

        // Rekening Resmi PKBM Pintar Berbakat & Yayasan Mitra Sauyunan
        $rekeningResmi = TagihanEntitasTujuan::aktif()->get();

        // Paket Tahunan Seluruh Anak
        $paketTahunanAnak = ! empty($anakIds)
            ? TagihanPaketTahunan::with(['murid', 'tahunAjaran', 'posTagihan.entitasTujuan'])
                ->whereIn('murid_id', $anakIds)
                ->orderByDesc('id')
                ->get()
            : collect();

        return view('orangtua.tagihan', compact(
            'daftarTagihan',
            'daftarAnak',
            'anakDipilihId',
            'status',
            'totalKewajibanKeluarga',
            'totalTerbayarKeluarga',
            'totalBelumDibayar',
            'totalMenungguVerifikasi',
            'totalDitolak',
            'totalLunas',
            'rekeningResmi',
            'paketTahunanAnak'
        ));
    }

    /**
     * Kirim bukti transfer dan ajukan pembayaran / cicilan ke admin.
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
        $path = $fileBukti->storeAs('bukti_tagihan', $namaBerkas, 'public');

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

            $service->ajukanCicilan($tagihan, $payload, auth()->user());

            return redirect()->route('orangtua.tagihan.index')
                ->with('sukses', "Bukti pembayaran untuk tagihan #{$tagihan->nomor_tagihan} ({$tagihan->judul_tagihan}) berhasil dikirim. Menunggu verifikasi staf TU.");
        } catch (Exception $e) {
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }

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
     * Cetak kuitansi tanda terima angsuran / cicilan ke-X.
     */
    public function kuitansiCicilan(TagihanRiwayatPembayaran $riwayat): View
    {
        $waliId = (int) auth()->id();
        $riwayat->load(['tagihan.murid.wali', 'tagihan.entitasTujuan', 'verifikator']);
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
     * Cetak Kartu SPP Digital 1 Tahun Ajaran Penuh.
     */
    public function cetakKartuSpp(TagihanPaketTahunan $paket): View
    {
        $waliId = (int) auth()->id();
        $murid = $paket->murid;

        if (! $murid || (int) $murid->wali_id !== $waliId) {
            abort(403, 'Anda tidak memiliki hak akses terhadap Kartu SPP ini.');
        }

        $paket->load(['murid', 'tahunAjaran', 'posTagihan.entitasTujuan']);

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
