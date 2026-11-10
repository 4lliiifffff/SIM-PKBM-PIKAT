<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LupaKataSandiController extends Controller
{
    /**
     * Tampilkan halaman instruksi permohonan pemulihan kata sandi via WhatsApp Admin.
     */
    public function index(): View
    {
        $rawPhone = setting('wa_admin_phone', '6281234567890');
        $cleanPhone = preg_replace('/[^0-9]/', '', (string) $rawPhone);

        if (str_starts_with($cleanPhone, '0')) {
            $cleanPhone = '62' . substr($cleanPhone, 1);
        } elseif (str_starts_with($cleanPhone, '8')) {
            $cleanPhone = '62' . $cleanPhone;
        }

        $nomorWaAdmin = ! empty($cleanPhone) ? $cleanPhone : '6281234567890';

        $namaLembaga = setting('nama_lembaga', 'PKBM Pintar Berbakat');

        return view('auth.lupa-kata-sandi', compact('nomorWaAdmin', 'namaLembaga'));
    }

    /**
     * Alihkan percobaan pengiriman form email tradisional ke WhatsApp Admin.
     */
    public function proses(Request $request): RedirectResponse
    {
        return redirect()
            ->route('auth.lupa-kata-sandi')
            ->with('info', 'Permohonan pemulihan kata sandi dilakukan secara aman melalui verifikasi WhatsApp Admin.');
    }
}

