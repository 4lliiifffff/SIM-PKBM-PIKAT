<?php

declare(strict_types=1);

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\KartuPelajarDigital;
use Illuminate\View\View;

class VerifikasiKartuController extends Controller
{
    /**
     * Halaman Publik QR Validator tanpa autentikasi login (`/verifikasi/kartu/{token_qr}`).
     */
    public function verifikasi(string $token_qr): View
    {
        $kartu = KartuPelajarDigital::with('pesertaDidik')
            ->where('token_qr', $token_qr)
            ->first();

        return view('publik.verifikasi_kartu', [
            'kartu' => $kartu,
            'tokenQr' => $token_qr,
        ]);
    }
}
