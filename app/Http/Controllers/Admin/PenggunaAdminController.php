<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAudit;
use App\Models\Murid;
use App\Models\PenggajianTutor;
use App\Models\Pengguna;
use App\Models\PermintaanResetKataSandi;
use App\Models\Rombel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * Controller Manajemen Pengguna - Khusus Administrator.
 * Mengelola seluruh akun di sistem SIMPIKAT.
 */
class PenggunaAdminController extends Controller
{
    /**
     * Tampilkan daftar pengguna dengan filter dan pencarian.
     */
    public function index(Request $request): View
    {
        $query = Pengguna::query();

        // Filter Peran
        if ($request->filled('peran')) {
            $query->where('peran', $request->peran);
        }

        // Filter Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Pencarian Nama, Nama Pengguna, Email, atau Nama/Nomor Induk Anak Asuh
        if ($request->filled('q')) {
            $keyword = trim($request->q);
            $query->where(function ($q) use ($keyword) {
                $q->where('nama', 'like', "%{$keyword}%")
                    ->orWhere('nama_pengguna', 'like', "%{$keyword}%")
                    ->orWhere('email', 'like', "%{$keyword}%")
                    ->orWhereHas('anakWali', function ($sub) use ($keyword) {
                        $sub->where('nama_lengkap', 'like', "%{$keyword}%")
                            ->orWhere('nomor_induk', 'like', "%{$keyword}%")
                            ->orWhere('nomor_register', 'like', "%{$keyword}%");
                    })
                    ->orWhereHas('muridBinaan', function ($sub) use ($keyword) {
                        $sub->where('nama_lengkap', 'like', "%{$keyword}%")
                            ->orWhere('nomor_induk', 'like', "%{$keyword}%")
                            ->orWhere('nomor_register', 'like', "%{$keyword}%");
                    });
            });
        }

        $penggunaList = $query->with([
            'anakWali' => fn ($q) => $q->select('id', 'wali_id', 'nama_lengkap', 'nomor_induk'),
            'muridBinaan' => fn ($q) => $q->select('id', 'tutor_id', 'nama_lengkap', 'nomor_induk'),
        ])
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $statistik = [
            'total' => Pengguna::count(),
            'admin' => Pengguna::where('peran', 'admin')->count(),
            'kepala_sekolah' => Pengguna::where('peran', 'kepala_sekolah')->count(),
            'tutor' => Pengguna::where('peran', 'tutor')->count(),
            'murid' => Pengguna::whereIn('peran', ['murid', 'peserta_didik'])->count(),
            'orang_tua' => Pengguna::where('peran', 'orang_tua')->count(),
            'asesor' => Pengguna::where('peran', 'asesor')->count(),
            'aktif' => Pengguna::where('status', 'aktif')->count(),
            'diblokir' => Pengguna::where('status', 'diblokir')->count(),
        ];

        $tiketResetList = PermintaanResetKataSandi::with('pengguna')
            ->where('status', 'menunggu')
            ->latest()
            ->take(10)
            ->get();

        return view('admin.pengguna.index', compact('penggunaList', 'statistik', 'tiketResetList'));
    }

    /**
     * Tampilkan form pembuatan akun pengguna baru.
     */
    public function buat(): View
    {
        $daftarMurid = Murid::orderBy('nama_lengkap')->get(['id', 'nama_lengkap', 'nomor_induk', 'nomor_register', 'program_pendidikan', 'tingkat_kelas']);

        return view('admin.pengguna.form', [
            'pengguna' => new Pengguna,
            'isEdit' => false,
            'daftarMurid' => $daftarMurid,
            'anakTerpilih' => [],
            'muridBinaanTerpilih' => [],
        ]);
    }

    /**
     * Simpan pengguna baru ke database.
     */
    public function simpan(Request $request): RedirectResponse
    {
        $validasi = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'nama_pengguna' => ['required', 'string', 'max:100', 'unique:pengguna,nama_pengguna'],
            'email' => ['nullable', 'email', 'max:255', 'unique:pengguna,email'],
            'kata_sandi' => ['required', 'string', Password::min(6)],
            'peran' => ['required', Rule::in(['admin', 'kepala_sekolah', 'tutor', 'murid', 'orang_tua', 'asesor'])],
            'status' => ['required', Rule::in(['aktif', 'nonaktif', 'diblokir'])],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'anak_ids' => ['nullable', 'array'],
            'anak_ids.*' => ['exists:murid,id'],
            'murid_binaan_ids' => ['nullable', 'array'],
            'murid_binaan_ids.*' => ['exists:murid,id'],
        ], [
            'nama_pengguna.unique' => 'Username ini sudah digunakan.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'kata_sandi.min' => 'Kata sandi minimal 6 karakter.',
        ]);

        // Cegah pengguna non-admin membuat akun dengan peran Administrator
        if ($validasi['peran'] === 'admin' && ! auth()->user()->isAdmin()) {
            return back()->withInput()->with('error', 'Hanya Administrator yang berwenang membuat akun dengan peran Administrator.');
        }

        $data = [
            'nama' => $validasi['nama'],
            'nama_pengguna' => $validasi['nama_pengguna'],
            'email' => $validasi['email'] ?? null,
            'kata_sandi' => Hash::make($validasi['kata_sandi']),
            'peran' => $validasi['peran'],
            'status' => $validasi['status'],
        ];

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('foto_pengguna', 'public');
        }

        $pengguna = Pengguna::create($data);
        $pengguna->syncRoles([$validasi['peran']]);

        // Hubungkan anak asuh jika peran adalah orang tua
        if ($validasi['peran'] === 'orang_tua' && $request->filled('anak_ids')) {
            Murid::whereIn('id', $request->anak_ids)->update(['wali_id' => $pengguna->id]);
        }

        // Hubungkan murid binaan jika peran adalah tutor
        if ($validasi['peran'] === 'tutor' && $request->filled('murid_binaan_ids')) {
            Murid::whereIn('id', $request->murid_binaan_ids)->update(['tutor_id' => $pengguna->id]);
        }

        // Catat ke Log Audit
        LogAudit::catat(
            'tambah_pengguna',
            'manajemen_pengguna',
            $pengguna->id,
            null,
            ['nama' => $pengguna->nama, 'nama_pengguna' => $pengguna->nama_pengguna, 'peran' => $pengguna->peran]
        );

        return redirect()
            ->route('admin.pengguna.index')
            ->with('sukses', "Pengguna {$pengguna->nama} ({$pengguna->label_peran}) berhasil ditambahkan.");
    }

    /**
     * Tampilkan form edit pengguna.
     */
    public function edit(Pengguna $pengguna): View
    {
        $daftarMurid = Murid::orderBy('nama_lengkap')->get(['id', 'nama_lengkap', 'nomor_induk', 'nomor_register', 'program_pendidikan', 'tingkat_kelas']);
        $anakTerpilih = $pengguna->anakWali()->pluck('id')->toArray();
        $muridBinaanTerpilih = $pengguna->muridBinaan()->pluck('id')->toArray();

        return view('admin.pengguna.form', [
            'pengguna' => $pengguna,
            'isEdit' => true,
            'daftarMurid' => $daftarMurid,
            'anakTerpilih' => $anakTerpilih,
            'muridBinaanTerpilih' => $muridBinaanTerpilih,
        ]);
    }

    /**
     * Perbarui data pengguna.
     */
    public function update(Request $request, Pengguna $pengguna): RedirectResponse
    {
        $validasi = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'nama_pengguna' => ['required', 'string', 'max:100', Rule::unique('pengguna', 'nama_pengguna')->ignore($pengguna->id)],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('pengguna', 'email')->ignore($pengguna->id)],
            'peran' => ['required', Rule::in(['admin', 'kepala_sekolah', 'tutor', 'murid', 'orang_tua', 'asesor'])],
            'status' => ['required', Rule::in(['aktif', 'nonaktif', 'diblokir'])],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'anak_ids' => ['nullable', 'array'],
            'anak_ids.*' => ['exists:murid,id'],
            'murid_binaan_ids' => ['nullable', 'array'],
            'murid_binaan_ids.*' => ['exists:murid,id'],
        ]);

        // Cegah pengguna non-admin mengubah akun Administrator atau memberikan peran Administrator
        if (($pengguna->isAdmin() || $validasi['peran'] === 'admin') && ! auth()->user()->isAdmin()) {
            return back()->withInput()->with('error', 'Hanya Administrator yang berwenang mengelola akun atau memberikan peran Administrator.');
        }

        // Cegah downgrade peran akun sendiri jika sedang login sebagai Administrator tunggal
        if ($pengguna->id === auth()->id() && $validasi['peran'] !== 'admin') {
            $totalAdmin = Pengguna::where('peran', 'admin')->count();
            if ($totalAdmin <= 1) {
                return back()->with('error', 'Tidak dapat mengubah peran Anda sendiri karena Anda adalah satu-satunya Administrator aktif.');
            }
        }

        $dataLama = $pengguna->only(['nama', 'nama_pengguna', 'email', 'peran', 'status']);

        $data = [
            'nama' => $validasi['nama'],
            'nama_pengguna' => $validasi['nama_pengguna'],
            'email' => $validasi['email'] ?? null,
            'peran' => $validasi['peran'],
            'status' => $validasi['status'],
        ];

        if ($request->hasFile('foto')) {
            if ($pengguna->foto && Storage::disk('public')->exists($pengguna->foto)) {
                Storage::disk('public')->delete($pengguna->foto);
            }
            $data['foto'] = $request->file('foto')->store('foto_pengguna', 'public');
        }

        $pengguna->update($data);
        $pengguna->syncRoles([$validasi['peran']]);

        // Sinkronisasi anak asuh jika peran adalah orang tua
        if ($validasi['peran'] === 'orang_tua') {
            Murid::where('wali_id', $pengguna->id)->update(['wali_id' => null]);
            if ($request->filled('anak_ids')) {
                Murid::whereIn('id', $request->anak_ids)->update(['wali_id' => $pengguna->id]);
            }
        }

        // Sinkronisasi murid binaan jika peran adalah tutor
        if ($validasi['peran'] === 'tutor') {
            Murid::where('tutor_id', $pengguna->id)->update(['tutor_id' => null]);
            if ($request->filled('murid_binaan_ids')) {
                Murid::whereIn('id', $request->murid_binaan_ids)->update(['tutor_id' => $pengguna->id]);
            }
        }

        // Catat ke Log Audit
        LogAudit::catat(
            'update_pengguna',
            'manajemen_pengguna',
            $pengguna->id,
            $dataLama,
            $data
        );

        return redirect()
            ->route('admin.pengguna.index')
            ->with('sukses', "Data akun {$pengguna->nama} berhasil diperbarui.");
    }

    /**
     * Reset kata sandi pengguna secara langsung oleh Administrator / Admin.
     * Menerapkan kebijakan kredensial sementara dan rotasi wajib pada login pertama.
     */
    public function gantiPassword(Request $request, Pengguna $pengguna): RedirectResponse
    {
        if ($pengguna->isAdmin() && ! auth()->user()->isAdmin()) {
            return back()->with('error', 'Hanya Administrator Utama yang berwenang mereset kata sandi akun Administrator.');
        }

        $modeReset = $request->input('mode_reset', 'otomatis');

        if ($modeReset === 'manual' || $request->filled('kata_sandi_baru')) {
            $request->validate([
                'kata_sandi_baru' => ['required', 'string', Password::min(6)],
            ], [
                'kata_sandi_baru.required' => 'Kata sandi baru wajib diisi apabila memilih input manual.',
                'kata_sandi_baru.min' => 'Kata sandi minimal 6 karakter.',
            ]);

            $kataSandiSementara = $request->kata_sandi_baru;
        } else {
            // Pembuatan kata sandi sementara yang aman secara otomatis
            $kataSandiSementara = 'Pikat#' . Str::random(6);
        }

        $wajibGanti = ! $pengguna->isAsesor();

        $pengguna->update([
            'kata_sandi' => Hash::make($kataSandiSementara),
            'wajib_ganti_password' => $wajibGanti,
        ]);

        LogAudit::catat(
            'reset_password_pengguna',
            'manajemen_pengguna',
            $pengguna->id,
            null,
            [
                'target_id' => $pengguna->id,
                'target_nama_pengguna' => $pengguna->nama_pengguna,
                'target_nama' => $pengguna->nama,
                'target_peran' => $pengguna->peran,
                'admin_eksekutor' => auth()->user()->nama_pengguna,
                'mode_reset' => $modeReset,
                'wajib_ganti_password' => $wajibGanti,
            ]
        );

        $kredensialSementara = [
            'nama' => $pengguna->nama,
            'nama_pengguna' => $pengguna->nama_pengguna,
            'peran' => $pengguna->label_peran,
            'email' => $pengguna->email,
            'kata_sandi_sementara' => $kataSandiSementara,
            'waktu' => now()->translatedFormat('d F Y, H:i:s'),
        ];

        $pesanReset = $wajibGanti
            ? "Kata sandi untuk pengguna {$pengguna->nama_pengguna} ({$pengguna->nama}) berhasil direset. Pengguna wajib mengganti kata sandi pada login berikutnya."
            : "Kata sandi untuk akun Asesor {$pengguna->nama_pengguna} ({$pengguna->nama}) berhasil diperbarui dan siap langsung digunakan (akun read-only tidak diminta mengganti sandi mandiri).";

        return back()
            ->with('sukses', $pesanReset)
            ->with('kredensial_sementara_dibuat', $kredensialSementara);
    }

    /**
     * Toggle status aktif / blokir akun.
     */
    public function toggleStatus(Request $request, Pengguna $pengguna): RedirectResponse
    {
        if ($pengguna->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat mengubah status akun Anda sendiri.');
        }

        if ($pengguna->isAdmin() && ! auth()->user()->isAdmin()) {
            return back()->with('error', 'Hanya Administrator Utama yang berwenang mengubah status akun Administrator.');
        }

        $statusBaru = match ($pengguna->status) {
            'aktif' => 'diblokir',
            'diblokir' => 'aktif',
            default => 'aktif',
        };

        $statusLama = $pengguna->status;
        $pengguna->update(['status' => $statusBaru]);

        LogAudit::catat(
            'toggle_status_pengguna',
            'manajemen_pengguna',
            $pengguna->id,
            ['status' => $statusLama],
            ['status' => $statusBaru]
        );

        return back()->with('sukses', "Status akun {$pengguna->nama} berhasil diubah menjadi: {$statusBaru}.");
    }

    /**
     * Hapus akun pengguna.
     */
    public function hapus(Pengguna $pengguna): RedirectResponse
    {
        if ($pengguna->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if ($pengguna->isAdmin()) {
            if (! auth()->user()->isAdmin()) {
                return back()->with('error', 'Hanya Administrator Utama yang berwenang menghapus akun Administrator.');
            }

            $totalAdmin = Pengguna::whereIn('peran', ['admin'])->count();
            if ($totalAdmin <= 1) {
                return back()->with('error', 'Tidak dapat menghapus Administrator terakhir pada sistem.');
            }
        }

        // 1. Cek Keterkaitan Akun dengan Data Murid Buku Induk
        if (Murid::where('pengguna_id', $pengguna->id)->exists()) {
            return back()->with('error', 'Akun ini terhubung dengan data Buku Induk Murid. Silakan kelola penghapusan melalui menu Buku Induk.');
        }

        // 2. Cek Keterkaitan Akun sebagai Orang Tua / Wali
        if (Murid::where('wali_id', $pengguna->id)->exists()) {
            return back()->with('error', 'Akun ini terdaftar sebagai orang tua/wali dari murid aktif. Silakan tautkan wali lain terlebih dahulu sebelum menghapus akun.');
        }

        // 3. Cek Keterkaitan Akun sebagai Wali Rombel
        if (Rombel::where('tutor_id', $pengguna->id)->exists()) {
            return back()->with('error', 'Akun tutor ini masih ditugaskan sebagai wali rombongan belajar aktif. Silakan alihkan penugasan wali kelas terlebih dahulu.');
        }

        // 4. Cek Riwayat Penggajian Resmi Tutor
        if (PenggajianTutor::where('tutor_id', $pengguna->id)->exists()) {
            return back()->with('error', 'Akun tutor ini memiliki riwayat penggajian dan slip honorarium resmi. Demi integritas akuntansi, akun tidak dapat dihapus permanen. Anda dapat menonaktifkan status akun.');
        }

        $nama = $pengguna->nama;
        $peran = $pengguna->label_peran;

        try {
            if ($pengguna->foto && Storage::disk('public')->exists($pengguna->foto)) {
                Storage::disk('public')->delete($pengguna->foto);
            }

            LogAudit::catat(
                'hapus_pengguna',
                'manajemen_pengguna',
                $pengguna->id,
                ['nama' => $pengguna->nama, 'nama_pengguna' => $pengguna->nama_pengguna, 'peran' => $pengguna->peran],
                null
            );

            $pengguna->delete();

            return redirect()
                ->route('admin.pengguna.index')
                ->with('sukses', "Akun {$nama} ({$peran}) berhasil dihapus dari sistem.");
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal menghapus akun pengguna: '.$e->getMessage());
        }
    }

    /**
     * Tampilkan halaman khusus manajemen & bantuan pengajuan tiket lupa kata sandi.
     */
    public function tiketResetIndex(Request $request): View
    {
        $statusFilter = (string) $request->query('status', '');
        $cari = trim((string) $request->query('q', ''));

        $query = PermintaanResetKataSandi::with(['pengguna', 'pemroses'])->latest();

        if ($statusFilter !== '' && in_array($statusFilter, ['menunggu', 'diselesaikan', 'ditolak'], true)) {
            $query->where('status', $statusFilter);
        }

        if ($cari !== '') {
            $query->where(function ($sub) use ($cari) {
                $sub->where('identitas_input', 'like', "%{$cari}%")
                    ->orWhere('nama_pemohon', 'like', "%{$cari}%")
                    ->orWhere('nomor_wa', 'like', "%{$cari}%")
                    ->orWhereHas('pengguna', function ($u) use ($cari) {
                        $u->where('nama', 'like', "%{$cari}%")
                            ->orWhere('nama_pengguna', 'like', "%{$cari}%")
                            ->orWhere('email', 'like', "%{$cari}%");
                    });
            });
        }

        $daftarTiket = $query->paginate(15)->withQueryString();

        $statistikTiket = [
            'total' => PermintaanResetKataSandi::count(),
            'menunggu' => PermintaanResetKataSandi::where('status', 'menunggu')->count(),
            'diselesaikan' => PermintaanResetKataSandi::where('status', 'diselesaikan')->count(),
            'ditolak' => PermintaanResetKataSandi::where('status', 'ditolak')->count(),
            'tanpa_akun' => PermintaanResetKataSandi::where('status', 'menunggu')->whereNull('pengguna_id')->count(),
        ];

        $daftarPenggunaAktif = Pengguna::where('status', 'aktif')
            ->orderBy('nama')
            ->get(['id', 'nama', 'nama_pengguna', 'peran', 'email']);

        return view('admin.pengguna.tiket_reset', compact(
            'daftarTiket',
            'statistikTiket',
            'statusFilter',
            'cari',
            'daftarPenggunaAktif'
        ));
    }

    /**
     * Tautkan tiket permohonan reset kata sandi ke akun pengguna terdaftar sebelum diproses.
     */
    public function tautkanAkunTiketReset(Request $request, PermintaanResetKataSandi $tiket): RedirectResponse
    {
        $validated = $request->validate([
            'pengguna_id' => ['required', 'exists:pengguna,id'],
        ]);

        $pengguna = Pengguna::findOrFail((int) $validated['pengguna_id']);

        $tiket->update([
            'pengguna_id' => $pengguna->id,
            'nama_pemohon' => $tiket->nama_pemohon ?: $pengguna->nama,
            'peran_pemohon' => $tiket->peran_pemohon ?: $pengguna->peran,
        ]);

        return back()->with('sukses', "Tiket #RST-{$tiket->id} berhasil ditautkan ke akun {$pengguna->nama} (@{$pengguna->nama_pengguna}).");
    }

    /**
     * Selesaikan tiket permohonan reset kata sandi dan terbitkan kata sandi sementara (REC-09).
     */
    public function selesaikanTiketReset(Request $request, PermintaanResetKataSandi $tiket): RedirectResponse
    {
        if (! $tiket->pengguna && $request->filled('pengguna_id')) {
            $akunPilihan = Pengguna::find((int) $request->input('pengguna_id'));
            if ($akunPilihan) {
                $tiket->update(['pengguna_id' => $akunPilihan->id]);
                $tiket->refresh();
            }
        }

        if (! $tiket->pengguna) {
            $tiket->update([
                'status' => 'ditolak',
                'diproses_oleh' => auth()->id(),
                'diproses_pada' => now(),
                'catatan_admin' => 'Akun pengguna tidak ditemukan.',
            ]);

            return back()->with('error', 'Tiket tidak terhubung dengan akun pengguna terdaftar.');
        }

        $pengguna = $tiket->pengguna;
        $kataSandiSementara = 'Pikat#' . Str::random(6);

        $pengguna->update([
            'kata_sandi' => Hash::make($kataSandiSementara),
            'wajib_ganti_password' => true,
        ]);

        $tiket->update([
            'status' => 'diselesaikan',
            'diproses_oleh' => auth()->id(),
            'diproses_pada' => now(),
            'catatan_admin' => $request->input('catatan_admin', 'Kata sandi sementara diterbitkan oleh Admin.'),
        ]);

        hapus_cache_badge_admin();

        LogAudit::catat(
            'selesaikan_tiket_reset_password',
            'manajemen_pengguna',
            $pengguna->id,
            ['tiket_id' => $tiket->id, 'status' => 'menunggu'],
            ['tiket_id' => $tiket->id, 'status' => 'diselesaikan', 'wajib_ganti_password' => true]
        );

        return back()
            ->with('sukses', "Tiket reset kata sandi untuk {$pengguna->nama} berhasil diproses.")
            ->with('kredensial_sementara_dibuat', [
                'nama' => $pengguna->nama,
                'nama_pengguna' => $pengguna->nama_pengguna,
                'peran' => $pengguna->label_peran,
                'email' => $pengguna->email,
                'nomor_wa' => $tiket->nomor_wa,
                'tiket_id' => $tiket->id,
                'kata_sandi_sementara' => $kataSandiSementara,
                'waktu' => now()->translatedFormat('d F Y, H:i:s'),
            ]);
    }

    /**
     * Tolak tiket permohonan reset kata sandi (REC-09).
     */
    public function tolakTiketReset(Request $request, PermintaanResetKataSandi $tiket): RedirectResponse
    {
        $tiket->update([
            'status' => 'ditolak',
            'diproses_oleh' => auth()->id(),
            'diproses_pada' => now(),
            'catatan_admin' => $request->input('catatan_admin', 'Permohonan ditolak karena identitas tidak sesuai.'),
        ]);

        hapus_cache_badge_admin();

        LogAudit::catat(
            'tolak_tiket_reset_password',
            'manajemen_pengguna',
            $tiket->id,
            ['status' => 'menunggu'],
            ['status' => 'ditolak']
        );

        return back()->with('sukses', 'Tiket permohonan reset kata sandi telah ditolak.');
    }
}
