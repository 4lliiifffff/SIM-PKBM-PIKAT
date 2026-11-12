<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Murid;
use App\Models\Pengguna;
use App\Models\PermintaanResetKataSandi;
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
     * Tampilkan halaman bantuan dan cek status pengajuan lupa kata sandi yang sudah diajukan.
     */
    public function cekStatus(Request $request): View
    {
        $rawPhone = setting('wa_admin_phone', '6281234567890');
        $cleanPhone = preg_replace('/[^0-9]/', '', (string) $rawPhone);

        if (str_starts_with($cleanPhone, '0')) {
            $cleanPhone = '62' . substr($cleanPhone, 1);
        } elseif (str_starts_with($cleanPhone, '8')) {
            $cleanPhone = '62' . $cleanPhone;
        }

        $nomorWaAdmin = ! empty($cleanPhone) ? $cleanPhone : '6281234567890';
        $namaLembaga = (string) setting('nama_lembaga', 'PKBM Pintar Berbakat');

        $identitas = trim((string) $request->query('identitas', session('identitas_terakhir', '')));
        $daftarTiket = collect();

        if ($identitas !== '') {
            $daftarTiket = PermintaanResetKataSandi::with(['pengguna', 'pemroses'])
                ->where(function ($q) use ($identitas) {
                    $q->where('identitas_input', $identitas)
                        ->orWhere('nomor_wa', $identitas)
                        ->orWhereHas('pengguna', function ($sub) use ($identitas) {
                            $sub->where('nama_pengguna', $identitas)
                                ->orWhere('email', $identitas);
                        });
                })
                ->latest()
                ->limit(10)
                ->get();
        }

        return view('auth.status-lupa-kata-sandi', compact(
            'nomorWaAdmin',
            'namaLembaga',
            'identitas',
            'daftarTiket'
        ));
    }

    public function statusPengajuan(Request $request): View
    {
        return $this->cekStatus($request);
    }

    /**
     * Catat tiket permohonan reset kata sandi ke database agar terlacak di Dashboard Admin (REC-09).
     */
    public function proses(Request $request): RedirectResponse
    {
        if (! $request->filled('identitas_input') && ! $request->filled('identitas')) {
            return redirect()
                ->route('auth.lupa-kata-sandi')
                ->with('info', 'Permohonan pemulihan kata sandi dilakukan secara aman melalui verifikasi WhatsApp Admin.');
        }

        $request->validate([
            'identitas_input' => ['nullable', 'string', 'max:150'],
            'identitas' => ['nullable', 'string', 'max:150'],
            'nama_pemohon' => ['nullable', 'string', 'max:150'],
            'peran_pemohon' => ['nullable', 'string', 'max:50'],
            'nomor_wa' => ['nullable', 'string', 'max:50'],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ]);

        $identitas = trim((string) ($request->input('identitas_input') ?: $request->input('identitas')));

        // Cari akun pengguna yang cocok berdasarkan username, email, NISN, NIS, atau Nomor Register
        $pengguna = Pengguna::where('nama_pengguna', $identitas)
            ->orWhere('email', $identitas)
            ->first();

        if (! $pengguna) {
            $murid = Murid::where('nisn', $identitas)
                ->orWhere('nomor_induk', $identitas)
                ->orWhere('nomor_register', $identitas)
                ->orWhere('nik', $identitas)
                ->first();
            if ($murid && $murid->pengguna_id) {
                $pengguna = Pengguna::find($murid->pengguna_id);
            }
        }

        $tiket = PermintaanResetKataSandi::create([
            'pengguna_id' => $pengguna?->id,
            'identitas_input' => $identitas,
            'nama_pemohon' => $request->input('nama_pemohon') ?: $pengguna?->nama,
            'peran_pemohon' => $request->input('peran_pemohon') ?: $pengguna?->peran,
            'nomor_wa' => $request->input('nomor_wa'),
            'keterangan' => $request->input('keterangan'),
            'status' => 'menunggu',
            'ip_address' => $request->ip(),
        ]);

        hapus_cache_badge_admin();

        if (class_exists(\App\Notifications\NotifikasiSistemSimpikat::class)) {
            $paraAdmin = Pengguna::where('peran', 'admin')->where('status', 'aktif')->get();
            foreach ($paraAdmin as $admin) {
                $admin->notify(new \App\Notifications\NotifikasiSistemSimpikat(
                    judul: 'Tiket Lupa Kata Sandi Baru',
                    pesan: 'Permohonan reset kata sandi dari ' . ($tiket->nama_pemohon ?: $identitas) . ' menunggu verifikasi.',
                    tautan: route('admin.pengguna.tiket_reset.index'),
                    kategori: 'keamanan'
                ));
            }
        }

        return redirect()
            ->route('auth.lupa-kata-sandi')
            ->with('identitas_terakhir', $identitas)
            ->with('info', 'Permohonan pemulihan kata sandi Anda telah tercatat di antrean Admin. Silakan lanjutkan konfirmasi melalui WhatsApp atau pantau status pengajuan Anda.');
    }
}

