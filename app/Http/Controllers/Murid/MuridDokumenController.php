<?php

declare(strict_types=1);

namespace App\Http\Controllers\Murid;

use App\Http\Controllers\Controller;
use App\Models\DokumenMurid;
use App\Models\LogAudit;
use App\Models\Murid;
use App\Models\Pengguna;
use App\Notifications\NotifikasiSistem;
use App\Services\LayananKonversiWebp;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Controller Manajemen Berkas & Dokumen Persyaratan Kesiswaan Murid.
 * Memfasilitasi transparansi kelengkapan dokumen, pengunggahan mandiri, pratinjau/unduh, dan penghapusan aman.
 */
class MuridDokumenController extends Controller
{
    /**
     * Tampilkan Direktori Berkas & Dokumen Kesiswaan Murid.
     */
    public function index(): View
    {
        $murid = Murid::with('dokumen')->where('pengguna_id', Auth::id())->first();
        $daftarDokumen = $murid ? $murid->dokumen()->latest('id')->get() : collect();
        $statusKelengkapan = $murid ? $murid->statusKelengkapanDokumenWajib() : [];

        return view('murid.dokumen.index', [
            'murid' => $murid,
            'daftarDokumen' => $daftarDokumen,
            'dokumenWajib' => DokumenMurid::DOKUMEN_WAJIB_POKOK,
            'statusKelengkapan' => $statusKelengkapan,
            'jenisDokumen' => DokumenMurid::DAFTAR_JENIS_DOKUMEN,
        ]);
    }

    /**
     * Unggah Berkas Dokumen Persyaratan Baru oleh Murid.
     */
    public function unggah(Request $request): RedirectResponse
    {
        $murid = Murid::where('pengguna_id', Auth::id())->first();

        if (! $murid) {
            abort(404, 'Data kesiswaan tidak ditemukan.');
        }

        // Integrity Locking: Jika berkas sudah dikunci oleh Tata Usaha, dilarang modifikasi berkas
        if ($murid->is_dikunci) {
            return back()->with('error', 'Berkas kesiswaan Anda telah dikunci dan disahkan oleh Bagian Tata Usaha. Silakan hubungi admin sekolah jika ada dokumen yang perlu diperbarui.');
        }

        $validJenis = implode(',', array_keys(DokumenMurid::DAFTAR_JENIS_DOKUMEN));
        $jenisKode = DokumenMurid::normalisasiKodeJenis((string) $request->input('jenis_dokumen'));
        $adalahPasfoto = $jenisKode === 'pasfoto';

        $aturanBerkas = $adalahPasfoto
            ? ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048']
            : ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf,docx', 'max:5120'];

        $validated = $request->validate([
            'jenis_dokumen' => ['required', 'string', 'in:'.$validJenis],
            'berkas' => $aturanBerkas,
        ], [
            'jenis_dokumen.required' => 'Pilih jenis dokumen persyaratan.',
            'jenis_dokumen.in' => 'Jenis dokumen tidak valid.',
            'berkas.required' => 'Pilih berkas dokumen yang akan diunggah.',
            'berkas.image' => 'Pasfoto resmi wajib berupa berkas gambar (JPG, PNG, atau WebP).',
            'berkas.mimes' => $adalahPasfoto
                ? 'Format pasfoto resmi hanya menerima gambar JPG, PNG, atau WebP.'
                : 'Format berkas harus berupa JPG, PNG, WebP, PDF, atau DOCX.',
            'berkas.max' => $adalahPasfoto
                ? 'Ukuran pasfoto resmi maksimal 2 MB.'
                : 'Ukuran berkas maksimal 5 MB.',
        ]);

        $file = $request->file('berkas');
        $namaAsli = $file->getClientOriginalName();
        $format = $file->getClientOriginalExtension();

        if ($adalahPasfoto) {
            $webpService = new LayananKonversiWebp;
            $path = $webpService->konversiDanSimpan($file, 'pasfoto');
            $format = 'webp';
            if ($murid->pasfoto_url && Storage::disk('public')->exists($murid->pasfoto_url)) {
                Storage::disk('public')->delete($murid->pasfoto_url);
            }
            $murid->update(['pasfoto_url' => $path]);
        } else {
            $path = $file->store('dokumen_siswa', 'local');
        }

        $dokumen = DokumenMurid::create([
            'murid_id' => $murid->id,
            'jenis_dokumen' => $jenisKode,
            'nama_berkas' => $namaAsli,
            'path_berkas' => $path,
            'format_berkas' => $format,
        ]);

        LogAudit::catat(
            tindakan: 'unggah_dokumen_murid',
            modul: 'buku_induk',
            targetId: $murid->id,
            baru: ['dokumen_id' => $dokumen->id, 'jenis_dokumen' => $dokumen->jenis_dokumen, 'nama_berkas' => $namaAsli]
        );

        hapus_cache_badge_murid((int) Auth::id());

        try {
            $admins = Pengguna::where('peran', 'admin')->where('status', 'aktif')->get();
            foreach ($admins as $adminUser) {
                $adminUser->notify(new NotifikasiSistem(
                    judul: 'Berkas Kesiswaan Baru Diunggah Murid',
                    pesan: $murid->nama_lengkap.' mengunggah '.$dokumen->label_jenis_dokumen.'.',
                    tautan: route('admin.buku_induk.tampil', $murid->id),
                    kategori: 'buku_induk'
                ));
            }
        } catch (\Throwable) {
        }

        return back()->with('sukses', 'Dokumen '.$dokumen->label_jenis_dokumen.' berhasil diunggah.');
    }

    /**
     * Unduh Berkas Dokumen Persyaratan Murid.
     */
    public function unduh(DokumenMurid $dokumen): BinaryFileResponse|RedirectResponse
    {
        $murid = Murid::where('pengguna_id', Auth::id())->first();

        if (! $murid || (int) $dokumen->murid_id !== (int) $murid->id) {
            abort(403, 'Akses tidak sah ke berkas ini.');
        }

        return redirect()->route('dokumen_kesiswaan.unduh', $dokumen->id);
    }

    /**
     * Hapus Dokumen Persyaratan Murid.
     */
    public function hapus(DokumenMurid $dokumen): RedirectResponse
    {
        $murid = Murid::where('pengguna_id', Auth::id())->first();

        if (! $murid || (int) $dokumen->murid_id !== (int) $murid->id) {
            abort(403, 'Akses tidak sah.');
        }

        // Integrity Locking
        if ($murid->is_dikunci) {
            return back()->with('error', 'Berkas kesiswaan Anda telah dikunci dan disahkan oleh Tata Usaha. Dokumen tidak dapat dihapus.');
        }

        $pathLama = $dokumen->path_berkas;
        if ($pathLama) {
            if (Storage::disk('local')->exists($pathLama)) {
                Storage::disk('local')->delete($pathLama);
            } elseif (Storage::disk('public')->exists($pathLama)) {
                Storage::disk('public')->delete($pathLama);
            }

            if ($murid->pasfoto_url === $pathLama) {
                $murid->update(['pasfoto_url' => null]);
            }
        }

        $label = $dokumen->label_jenis_dokumen;
        $dokId = $dokumen->id;
        $dokumen->delete();

        LogAudit::catat(
            tindakan: 'hapus_dokumen_murid',
            modul: 'buku_induk',
            targetId: $murid->id,
            lama: ['dokumen_id' => $dokId, 'jenis_dokumen' => $label]
        );

        hapus_cache_badge_murid((int) Auth::id());

        return back()->with('sukses', 'Dokumen '.$label.' berhasil dihapus.');
    }
}
