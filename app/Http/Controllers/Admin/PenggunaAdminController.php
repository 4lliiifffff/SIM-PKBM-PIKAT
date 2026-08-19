<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAudit;
use App\Models\Pengguna;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * Controller Manajemen Pengguna — Khusus Super Admin.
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

        // Pencarian Nama, Nama Pengguna, Email
        if ($request->filled('q')) {
            $keyword = trim($request->q);
            $query->where(function ($q) use ($keyword) {
                $q->where('nama', 'like', "%{$keyword}%")
                  ->orWhere('nama_pengguna', 'like', "%{$keyword}%")
                  ->orWhere('email', 'like', "%{$keyword}%");
            });
        }

        $penggunaList = $query->latest('id')->paginate(15)->withQueryString();

        $statistik = [
            'total'         => Pengguna::count(),
            'super_admin'   => Pengguna::where('peran', 'super_admin')->count(),
            'admin'         => Pengguna::where('peran', 'admin')->count(),
            'tutor'         => Pengguna::where('peran', 'tutor')->count(),
            'peserta_didik' => Pengguna::where('peran', 'peserta_didik')->count(),
            'orang_tua'     => Pengguna::where('peran', 'orang_tua')->count(),
            'aktif'         => Pengguna::where('status', 'aktif')->count(),
            'diblokir'      => Pengguna::where('status', 'diblokir')->count(),
        ];

        return view('admin.pengguna.index', compact('penggunaList', 'statistik'));
    }

    /**
     * Tampilkan form pembuatan akun pengguna baru.
     */
    public function buat(): View
    {
        return view('admin.pengguna.form', [
            'pengguna' => new Pengguna(),
            'isEdit'   => false,
        ]);
    }

    /**
     * Simpan pengguna baru ke database.
     */
    public function simpan(Request $request): RedirectResponse
    {
        $validasi = $request->validate([
            'nama'          => ['required', 'string', 'max:255'],
            'nama_pengguna' => ['required', 'string', 'max:100', 'unique:pengguna,nama_pengguna'],
            'email'         => ['nullable', 'email', 'max:255', 'unique:pengguna,email'],
            'kata_sandi'    => ['required', 'string', Password::min(6)],
            'peran'         => ['required', Rule::in(['super_admin', 'admin', 'tutor', 'peserta_didik', 'orang_tua'])],
            'status'        => ['required', Rule::in(['aktif', 'nonaktif', 'diblokir'])],
            'foto'          => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'nama_pengguna.unique' => 'Username ini sudah digunakan.',
            'email.unique'         => 'Email ini sudah terdaftar.',
            'kata_sandi.min'       => 'Kata sandi minimal 6 karakter.',
        ]);

        // Cegah admin biasa membuat akun dengan peran Super Admin
        if ($validasi['peran'] === 'super_admin' && !auth()->user()->isSuperAdmin()) {
            return back()->withInput()->with('error', 'Hanya Super Admin yang berwenang membuat akun dengan peran Super Administrator.');
        }

        $data = [
            'nama'          => $validasi['nama'],
            'nama_pengguna' => $validasi['nama_pengguna'],
            'email'         => $validasi['email'] ?? null,
            'kata_sandi'    => Hash::make($validasi['kata_sandi']),
            'peran'         => $validasi['peran'],
            'status'        => $validasi['status'],
        ];

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('foto_pengguna', 'public');
        }

        $pengguna = Pengguna::create($data);
        $pengguna->syncRoles([$validasi['peran']]);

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
        return view('admin.pengguna.form', [
            'pengguna' => $pengguna,
            'isEdit'   => true,
        ]);
    }

    /**
     * Perbarui data pengguna.
     */
    public function update(Request $request, Pengguna $pengguna): RedirectResponse
    {
        $validasi = $request->validate([
            'nama'          => ['required', 'string', 'max:255'],
            'nama_pengguna' => ['required', 'string', 'max:100', Rule::unique('pengguna', 'nama_pengguna')->ignore($pengguna->id)],
            'email'         => ['nullable', 'email', 'max:255', Rule::unique('pengguna', 'email')->ignore($pengguna->id)],
            'peran'         => ['required', Rule::in(['super_admin', 'admin', 'tutor', 'peserta_didik', 'orang_tua'])],
            'status'        => ['required', Rule::in(['aktif', 'nonaktif', 'diblokir'])],
            'foto'          => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        // Cegah admin biasa mengubah akun Super Admin atau memberikan peran Super Admin
        if (($pengguna->isSuperAdmin() || $validasi['peran'] === 'super_admin') && !auth()->user()->isSuperAdmin()) {
            return back()->withInput()->with('error', 'Hanya Super Admin yang berwenang mengelola akun atau memberikan peran Super Administrator.');
        }

        // Cegah downgrade peran akun sendiri jika sedang login sebagai Super Admin tunggal
        if ($pengguna->id === auth()->id() && $validasi['peran'] !== 'super_admin') {
            $totalSuperAdmin = Pengguna::where('peran', 'super_admin')->count();
            if ($totalSuperAdmin <= 1) {
                return back()->with('error', 'Tidak dapat mengubah peran Anda sendiri karena Anda adalah satu-satunya Super Admin aktif.');
            }
        }

        $dataLama = $pengguna->only(['nama', 'nama_pengguna', 'email', 'peran', 'status']);

        $data = [
            'nama'          => $validasi['nama'],
            'nama_pengguna' => $validasi['nama_pengguna'],
            'email'         => $validasi['email'] ?? null,
            'peran'         => $validasi['peran'],
            'status'        => $validasi['status'],
        ];

        if ($request->hasFile('foto')) {
            if ($pengguna->foto && Storage::disk('public')->exists($pengguna->foto)) {
                Storage::disk('public')->delete($pengguna->foto);
            }
            $data['foto'] = $request->file('foto')->store('foto_pengguna', 'public');
        }

        $pengguna->update($data);
        $pengguna->syncRoles([$validasi['peran']]);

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
     * Reset kata sandi pengguna secara langsung oleh Super Admin / Admin.
     */
    public function gantiPassword(Request $request, Pengguna $pengguna): RedirectResponse
    {
        if ($pengguna->isSuperAdmin() && !auth()->user()->isSuperAdmin()) {
            return back()->with('error', 'Hanya Super Admin yang berwenang mereset kata sandi akun Super Administrator.');
        }

        $request->validate([
            'kata_sandi_baru' => ['required', 'string', Password::min(6)],
        ], [
            'kata_sandi_baru.required' => 'Kata sandi baru wajib diisi.',
            'kata_sandi_baru.min'      => 'Kata sandi minimal 6 karakter.',
        ]);

        $pengguna->update([
            'kata_sandi' => Hash::make($request->kata_sandi_baru),
        ]);

        LogAudit::catat(
            'reset_password_pengguna',
            'manajemen_pengguna',
            $pengguna->id,
            null,
            ['target' => $pengguna->nama_pengguna]
        );

        return back()->with('sukses', "Kata sandi untuk pengguna {$pengguna->nama_pengguna} ({$pengguna->nama}) berhasil direset.");
    }

    /**
     * Toggle status aktif / blokir akun.
     */
    public function toggleStatus(Request $request, Pengguna $pengguna): RedirectResponse
    {
        if ($pengguna->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat mengubah status akun Anda sendiri.');
        }

        if ($pengguna->isSuperAdmin() && !auth()->user()->isSuperAdmin()) {
            return back()->with('error', 'Hanya Super Admin yang berwenang mengubah status akun Super Administrator.');
        }

        $statusBaru = match ($pengguna->status) {
            'aktif'    => 'diblokir',
            'diblokir' => 'aktif',
            default    => 'aktif',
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

        if ($pengguna->isSuperAdmin()) {
            if (!auth()->user()->isSuperAdmin()) {
                return back()->with('error', 'Hanya Super Admin yang berwenang menghapus akun Super Administrator.');
            }

            $totalSuperAdmin = Pengguna::where('peran', 'super_admin')->count();
            if ($totalSuperAdmin <= 1) {
                return back()->with('error', 'Tidak dapat menghapus Super Admin terakhir pada sistem.');
            }
        }

        $nama = $pengguna->nama;
        $peran = $pengguna->label_peran;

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
    }
}
