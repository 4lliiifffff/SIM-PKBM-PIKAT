<?php

declare(strict_types=1);

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\PenggajianTutor;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SlipGajiTutorController extends Controller
{
    /**
     * Menampilkan Riwayat Penggajian & Rekap Slip Gaji Akun Tutor.
     */
    public function index(): View
    {
        $user = Auth::user();

        $daftarSlip = PenggajianTutor::with(['sk', 'details', 'approver'])
            ->where('tutor_id', $user->id)
            ->whereIn('status', ['disetujui', 'dibayarkan'])
            ->orderBy('periode_tahun', 'desc')
            ->orderBy('periode_bulan', 'desc')
            ->paginate(12);

        $totalAkumulasiHonor = PenggajianTutor::where('tutor_id', $user->id)
            ->whereIn('status', ['disetujui', 'dibayarkan'])
            ->sum('grand_total_diterima');

        return view('tutor.slip_gaji.index', compact('daftarSlip', 'totalAkumulasiHonor'));
    }

    /**
     * Menampilkan Lembar Cetak Slip Gaji Resmi Format A4.
     */
    public function cetak(PenggajianTutor $penggajian): View
    {
        $user = Auth::user();

        // Verifikasi kepemilikan slip gaji (Pemilik Tutor, Admin, atau Kepala Sekolah)
        $isOtoritasLembaga = $user->isAdmin() || $user->isKepalaSekolah();
        if ($penggajian->tutor_id !== $user->id && ! $isOtoritasLembaga) {
            abort(403, 'Anda tidak memiliki hak akses untuk lembar slip gaji ini.');
        }

        // Pastikan Tutor hanya dapat mencetak slip yang sudah disetujui atau dibayarkan
        if (! $isOtoritasLembaga && ! in_array($penggajian->status, ['disetujui', 'dibayarkan'], true)) {
            abort(403, 'Slip gaji belum disetujui sehingga belum dapat dicetak.');
        }

        $penggajian->load(['tutor', 'sk.items', 'details.skItem', 'approver']);

        return view('tutor.slip_gaji.cetak', compact('penggajian'));
    }
}
