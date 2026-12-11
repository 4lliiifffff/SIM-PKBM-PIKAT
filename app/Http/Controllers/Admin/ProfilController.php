<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAudit;
use App\Models\Murid;
use App\Models\PengaturanSitus;
use App\Models\ProfilPimpinan;
use App\Services\LayananKonversiWebp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $role = $user->peran;

        $viewName = match ($role) {
            'admin' => 'admin.profil',
            'kepala_sekolah' => 'admin.profil',
            'tutor' => 'tutor.profil',
            'murid', 'peserta_didik' => 'murid.profil',
            'orang_tua' => 'orangtua.profil',
            'asesor' => 'asesor.profil',
            default => 'admin.profil',
        };

        $murid = null;
        if ($user->isMurid()) {
            $murid = Murid::with(['wali', 'rapor.rombel'])
                ->where('pengguna_id', $user->id)
                ->first();
        }

        return view($viewName, compact('user', 'murid'));
    }

    public function perbaruiProfil(Request $request): RedirectResponse
    {
        $user = auth()->user();

        if ($user->isAsesor()) {
            abort(403, 'Akun Asesor Akreditasi bersifat hanya-baca (read-only) dan tidak dapat mengubah profil.');
        }

        $rules = [
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:pengguna,email,'.$user->id],
            'foto' => ['nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:2048'],
            'nomor_nuptk' => ['nullable', 'string', 'max:50'],
            'institusi_pendidikan' => ['nullable', 'string', 'max:150'],
        ];

        $isPtk = $user->isTutor() || $user->isKepalaSekolah() || $user->isAdmin();
        if ($isPtk) {
            $rules['pendidikan_terakhir'] = ['nullable', 'in:SMA/SMK,D1,D2,D3,D4,S1,S2,S3'];
            $rules['gelar_akademik'] = ['nullable', 'string', 'max:50'];
            $rules['tahun_lulus_pendidikan'] = ['nullable', 'integer', 'min:1970', 'max:'.((int) date('Y') + 1)];
            $rules['pengalaman_tahun'] = ['nullable', 'integer', 'min:0', 'max:60'];
        }

        $request->validate($rules);

        $kolomProfil = ['nama', 'email', 'nomor_nuptk', 'institusi_pendidikan'];
        if ($isPtk) {
            $kolomProfil = array_merge($kolomProfil, [
                'pendidikan_terakhir',
                'gelar_akademik',
                'tahun_lulus_pendidikan',
                'pengalaman_tahun',
            ]);
        }

        // Hanya masukkan kolom yang dikirim dari form agar form profil non-PTK tidak menimpa data yang sudah ada dengan null
        $data = [];
        $lama = [];
        foreach ($kolomProfil as $kolom) {
            if ($request->has($kolom) || in_array($kolom, ['nama', 'email'], true)) {
                $nilai = $request->input($kolom);
                if (in_array($kolom, ['tahun_lulus_pendidikan', 'pengalaman_tahun'], true)) {
                    $nilai = ($nilai === '' || $nilai === null) ? null : (int) $nilai;
                } elseif (is_string($nilai)) {
                    $nilai = trim($nilai);
                    if ($nilai === '' && ! in_array($kolom, ['nama', 'email'], true)) {
                        $nilai = null;
                    }
                }
                $data[$kolom] = $nilai;
                $lama[$kolom] = $user->{$kolom};
            }
        }

        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($user->foto && Storage::disk('public')->exists($user->foto)) {
                Storage::disk('public')->delete($user->foto);
            }

            // Simpan foto baru sebagai WebP
            $service = new LayananKonversiWebp;
            $path = $service->konversiDanSimpan($request->file('foto'), 'avatar');
            $data['foto'] = $path;
        }

        $pesanTambahan = '';
        $muridTerkait = null;
        if ($user->isMurid()) {
            $muridTerkait = Murid::where('pengguna_id', $user->id)->first();
            if ($muridTerkait && $muridTerkait->is_dikunci && trim((string) $data['nama']) !== trim((string) $muridTerkait->nama_lengkap)) {
                $data['nama'] = $muridTerkait->nama_lengkap;
                $pesanTambahan = ' Nama resmi dipertahankan sesuai Buku Induk yang telah dikunci Tata Usaha.';
            }
        }

        $user->update($data);

        // Sinkronisasi balik ke Buku Induk Murid agar identitas lintas peran 100% seragam
        if ($muridTerkait) {
            $updateMurid = ['email' => $data['email']];
            if (! $muridTerkait->is_dikunci) {
                $updateMurid['nama_lengkap'] = $data['nama'];
            }
            $muridTerkait->update($updateMurid);
        }

        // Sinkronisasi identitas resmi Kepala Sekolah ke Pengaturan Situs & Profil Pimpinan
        // agar seluruh dokumen cetak (e-Rapor, Kartu Pelajar, Audit Akreditasi, Dapodik) 100% seragam.
        if ($user->isKepalaSekolah()) {
            try {
                if (! empty($data['nama'])) {
                    PengaturanSitus::tetapkan('nama_kepala_sekolah', $data['nama']);
                    ProfilPimpinan::where('nama', $lama['nama'])
                        ->update(['nama' => $data['nama']]);
                }
                if (array_key_exists('nomor_nuptk', $data) && ! empty($data['nomor_nuptk'])) {
                    PengaturanSitus::tetapkan('nip_kepala_sekolah', $data['nomor_nuptk']);
                }
            } catch (\Throwable) {
                // Abaikan bila tabel pengaturan belum tersedia
            }
        }

        LogAudit::catat(
            tindakan: 'ubah',
            modul: 'Profil',
            targetId: $user->id,
            lama: $lama,
            baru: $data
        );

        return back()->with('pesan_sukses', 'Profil pribadi Anda berhasil diperbarui.'.$pesanTambahan);
    }

    public function gantiPassword(Request $request): RedirectResponse
    {
        $user = auth()->user();

        if ($user->isAsesor()) {
            abort(403, 'Akun Asesor Akreditasi bersifat hanya-baca (read-only) dan tidak dapat mengubah kata sandi sendiri.');
        }

        $request->validate([
            'password_lama' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        if (! Hash::check($request->password_lama, $user->kata_sandi)) {
            return back()->withErrors(['password_lama' => 'Kata sandi lama yang Anda masukkan salah.']);
        }

        $user->update([
            'kata_sandi' => Hash::make($request->password),
        ]);

        LogAudit::catat(
            tindakan: 'ubah',
            modul: 'Kata Sandi',
            targetId: $user->id
        );

        return back()->with('pesan_sukses', 'Kata sandi Anda berhasil diperbarui.');
    }
}
