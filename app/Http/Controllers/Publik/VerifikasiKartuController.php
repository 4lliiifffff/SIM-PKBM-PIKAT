<?php

declare(strict_types=1);

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\KartuPelajarDigital;
use Illuminate\View\View;

class VerifikasiKartuController extends Controller
{
    /**
     * Halaman publik verifikasi keabsahan kartu pelajar digital tanpa autentikasi login.
     */
    public function verifikasi(string $token): View
    {
        $kartu = KartuPelajarDigital::with('murid')
            ->where('token_qr', $token)
            ->first();

        return view('publik.verifikasi_kartu', [
            'kartu' => $kartu,
            'token' => $token,
        ]);
    }
}
