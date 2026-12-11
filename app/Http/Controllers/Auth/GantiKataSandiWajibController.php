<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\LogAudit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class GantiKataSandiWajibController extends Controller
{
    /**
     * Tampilkan formulir wajib ganti kata sandi sementara.
     */
    public function index(): View|RedirectResponse
    {
        $user = Auth::user();

        // Jika akun tidak dalam status wajib ganti kata sandi, kembalikan ke dashboard
        if (! $user || ! $user->wajib_ganti_password) {
            return $this->redirectSesuaiPeran($user);
        }

        return view('auth.ganti-kata-sandi-wajib', compact('user'));
    }

    /**
     * Proses pembaruan kata sandi dari kata sandi sementara ke kata sandi baru.
     */
    public function proses(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if (! $user || ! $user->wajib_ganti_password) {
            return $this->redirectSesuaiPeran($user);
        }

        // Izinkan alias kata_sandi_sekarang atau kata_sandi_saat_ini
        if (! $request->has('kata_sandi_sekarang') && $request->has('kata_sandi_saat_ini')) {
            $request->merge(['kata_sandi_sekarang' => $request->kata_sandi_saat_ini]);
        }

        $request->validate([
            'kata_sandi_sekarang' => ['required', 'string'],
            'kata_sandi_baru' => [
                'required',
                'string',
                Password::min(8)->letters()->numbers(),
                'different:kata_sandi_sekarang',
                'confirmed',
            ],
            'kata_sandi_baru_confirmation' => ['required', 'string'],
        ], [
            'kata_sandi_sekarang.required' => 'Kata sandi sementara wajib diisi.',
            'kata_sandi_baru.required' => 'Kata sandi baru wajib diisi.',
            'kata_sandi_baru.min' => 'Kata sandi baru minimal 8 karakter.',
            'kata_sandi_baru.different' => 'Kata sandi baru tidak boleh sama dengan kata sandi sementara.',
            'kata_sandi_baru.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
            'kata_sandi_baru_confirmation.required' => 'Konfirmasi kata sandi baru wajib diisi.',
        ]);

        // Verifikasi kata sandi sementara
        if (! Hash::check($request->kata_sandi_sekarang, $user->kata_sandi)) {
            throw ValidationException::withMessages([
                'kata_sandi_sekarang' => 'Kata sandi sementara yang Anda masukkan salah.',
            ]);
        }

        // Perbarui kata sandi baru dan matikan penanda wajib_ganti_password
        $user->update([
            'kata_sandi' => Hash::make($request->kata_sandi_baru),
            'wajib_ganti_password' => false,
        ]);

        // Catat ke audit log
        LogAudit::catat(
            'ganti_kata_sandi_wajib',
            'keamanan_akun',
            $user->id,
            ['wajib_ganti_password' => true],
            [
                'wajib_ganti_password' => false,
                'metode' => 'perbaruan_mandiri_pasca_reset',
                'ip' => $request->ip(),
            ]
        );

        $request->session()->regenerate();

        return $this->redirectSesuaiPeran($user)
            ->with('sukses', 'Kata sandi akun Anda berhasil diperbarui. Selamat datang di SIMPIKAT.');
    }

    /**
     * Pengalihan rute dashboard sesuai peran akun pengguna.
     */
    private function redirectSesuaiPeran($user): RedirectResponse
    {
        if (! $user) {
            return redirect()->route('auth.masuk');
        }

        $url = match (true) {
            $user->isAdmin() => route('admin.dashboard'),
            $user->isKepalaSekolah() => route('kepala_sekolah.dashboard'),
            $user->isTutor() => route('tutor.dashboard'),
            $user->isMurid() => route('murid.dashboard'),
            $user->isOrangTua() => route('orangtua.dashboard'),
            $user->isAsesor() => route('asesor.dashboard'),
            default => route('beranda'),
        };

        return redirect()->to($url);
    }
}
