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
use App\Services\Keuangan\PelunasanTagihanService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TagihanOrangTuaController extends Controller
{
    /**
     * Halaman Utama: Dashboard Tagihan Keluarga, Kartu SPP Digital, & Riwayat Angsuran.
     */
    public function index(Request $request): View
    {
        $waliId = auth()->id();
        $daftarAnak = Murid::where('wali_id', $waliId)->get();
        $anakIds = $daftarAnak->pluck('id')->toArray();

        $anakDipilihId = $request->query('anak_id') ? (int) $request->query('anak_id') : null;
        $status = (string) $request->query('status', 'semua');

        $query = TagihanPembayaran::with(['murid', 'entitasTujuan', 'kategoriLabel', 'verifikator', 'paketTahunan', 'riwayatPembayaran'])
            ->whereIn('murid_id', $anakIds)
            ->where('status', '!=', 'tidak_aktif');

        if ($anakDipilihId && in_array($anakDipilihId, $anakIds, true)) {
            $query->where('murid_id', $anakDipilihId);
        }

        if (in_array($status, ['belum_dibayar', 'dicicil', 'menunggu_konfirmasi', 'lunas', 'ditolak'], true)) {
            $query->where('status', $status);
        }

        $daftarTagihan = $query->orderBy('tanggal_jatuh_tempo')->paginate(20)->withQueryString();

        // Statistik Finansial Keluarga (Semua Anak)
        $totalKewajibanKeluarga = (float) TagihanPembayaran::whereIn('murid_id', $anakIds)
            ->where('status', '!=', 'tidak_aktif')
            ->sum('nominal_tagihan');

        $totalTerbayarKeluarga = (float) TagihanPembayaran::whereIn('murid_id', $anakIds)
            ->where('status', '!=', 'tidak_aktif')
            ->sum('total_terbayar');

        $totalBelumDibayar = max(0.0, $totalKewajibanKeluarga - $totalTerbayarKeluarga);

        $totalMenungguVerifikasi = TagihanRiwayatPembayaran::whereHas('tagihan', function ($q) use ($anakIds) {
            $q->whereIn('murid_id', $anakIds);
        })
            ->where('status', 'menunggu_konfirmasi')
            ->count();

        $totalLunas = TagihanPembayaran::whereIn('murid_id', $anakIds)
            ->where('status', 'lunas')
            ->count();

        // Rekening Resmi PKBM Pintar Berbakat & Yayasan Mitra Sauyunan
        $rekeningResmi = TagihanEntitasTujuan::aktif()->get();

        // Paket Tahunan Seluruh Anak
        $paketTahunanAnak = TagihanPaketTahunan::with(['murid', 'tahunAjaran', 'posTagihan.entitasTujuan'])
            ->whereIn('murid_id', $anakIds)
            ->get();

        return view('orangtua.tagihan', compact(
            'daftarTagihan',
            'daftarAnak',
            'anakDipilihId',
            'status',
            'totalKewajibanKeluarga',
            'totalTerbayarKeluarga',
            'totalBelumDibayar',
            'totalMenungguVerifikasi',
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
        $waliId = auth()->id();

        // Validasi Otorisasi: Pastikan tagihan ini milik anak dari orang tua yang sedang login
        $murid = $tagihan->murid;
        if (! $murid || (int) $murid->wali_id !== (int) $waliId) {
            abort(403, 'Anda tidak memiliki hak akses terhadap tagihan ini.');
        }

        if ($tagihan->status === 'lunas') {
            return redirect()->back()->with('error', 'Tagihan ini sudah berstatus lunas.');
        }

        $validasi = $request->validated();

        // Unggah berkas bukti pembayaran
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
                ->with('success', "Bukti pembayaran untuk tagihan #{$tagihan->nomor_tagihan} ({$tagihan->judul_tagihan}) berhasil dikirim. Menunggu verifikasi staf TU.");
        } catch (Exception $e) {
            // Hapus berkas jika transaksi gagal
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
        $waliId = auth()->id();
        $murid = $tagihan->murid;

        if (! $murid || (int) $murid->wali_id !== (int) $waliId) {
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
        $waliId = auth()->id();
        $tagihan = $riwayat->tagihan;
        $murid = $tagihan?->murid;

        if (! $murid || (int) $murid->wali_id !== (int) $waliId) {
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
        $waliId = auth()->id();
        $murid = $paket->murid;

        if (! $murid || (int) $murid->wali_id !== (int) $waliId) {
            abort(403, 'Anda tidak memiliki hak akses terhadap Kartu SPP ini.');
        }

        $paket->load(['murid', 'tahunAjaran', 'posTagihan.entitasTujuan']);

        return view('admin.keuangan.tagihan.cetak_surat_tahunan', compact('paket'));
    }
}
