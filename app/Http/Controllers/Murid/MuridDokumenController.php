<?php

declare(strict_types=1);

namespace App\Http\Controllers\Murid;

use App\Http\Controllers\Controller;
use App\Models\DokumenPesertaDidik;
use App\Models\PesertaDidik;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Controller Manajemen Berkas & Dokumen Persyaratan Kesiswaan Murid.
 * Memfasilitasi transparansi kelengkapan dokumen, pengunggahan mandiri, dan pengunduhan berkas kesiswaan.
 */
class MuridDokumenController extends Controller
{
    /**
     * Tampilkan Direktori Berkas & Dokumen Kesiswaan Murid.
     */
    public function index(): View
    {
        $murid = PesertaDidik::where('pengguna_id', Auth::id())->first();
        $daftarDokumen = $murid ? $murid->dokumen()->latest('id')->get() : collect();

        // Dokumen esensial yang wajib dilengkapi
        $dokumenWajib = [
            'kk'              => 'Kartu Keluarga (KK)',
            'akta'            => 'Akta Kelahiran',
            'ijazah_terakhir' => 'Ijazah Terakhir / SKL',
            'pasfoto'         => 'Pasfoto Resmi',
        ];

        return view('murid.dokumen.index', [
            'murid'         => $murid,
            'siswa'         => $murid,
            'daftarDokumen' => $daftarDokumen,
            'dokumenWajib'  => $dokumenWajib,
            'jenisDokumen'  => DokumenPesertaDidik::DAFTAR_JENIS_DOKUMEN,
        ]);
    }

    /**
     * Unggah Berkas Dokumen Persyaratan Baru oleh Murid.
     */
    public function unggah(Request $request): RedirectResponse
    {
        $murid = PesertaDidik::where('pengguna_id', Auth::id())->first();

        if (!$murid) {
            abort(404, 'Data kesiswaan tidak ditemukan.');
        }

        // Integrity Locking: Jika berkas sudah dikunci oleh Tata Usaha, dilarang modifikasi berkas
        if ($murid->is_dikunci) {
            return back()->with('error', 'Berkas kesiswaan Anda telah dikunci dan disahkan oleh Bagian Tata Usaha. Silakan hubungi admin sekolah jika ada dokumen yang perlu diperbarui.');
        }

        $validJenis = implode(',', array_keys(DokumenPesertaDidik::DAFTAR_JENIS_DOKUMEN));

        $validated = $request->validate([
            'jenis_dokumen' => ['required', 'string', 'in:' . $validJenis],
            'berkas'        => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf,docx', 'max:5120'], // Maks 5 MB
        ], [
            'jenis_dokumen.required' => 'Pilih jenis dokumen persyaratan.',
            'jenis_dokumen.in'       => 'Jenis dokumen tidak valid.',
            'berkas.required'        => 'Pilih berkas dokumen yang akan diunggah.',
            'berkas.mimes'           => 'Format berkas harus berupa JPG, PNG, WEBP, PDF, atau DOCX.',
            'berkas.max'             => 'Ukuran berkas maksimal 5 MB.',
        ]);

        $file = $request->file('berkas');
        $namaAsli = $file->getClientOriginalName();
        $format = $file->getClientOriginalExtension();

        $path = $file->store('dokumen_siswa', 'public');

        $dokumen = DokumenPesertaDidik::create([
            'peserta_didik_id' => $murid->id,
            'jenis_dokumen'    => $validated['jenis_dokumen'],
            'nama_berkas'      => $namaAsli,
            'path_berkas'      => $path,
            'format_berkas'    => $format,
        ]);

        return back()->with('sukses', 'Dokumen ' . $dokumen->label_jenis_dokumen . ' berhasil diunggah.');
    }

    /**
     * Unduh Berkas Dokumen Persyaratan Murid.
     */
    public function unduh(DokumenPesertaDidik $dokumen): BinaryFileResponse|RedirectResponse
    {
        $murid = PesertaDidik::where('pengguna_id', Auth::id())->first();

        if (!$murid || $dokumen->peserta_didik_id !== $murid->id) {
            abort(403, 'Akses tidak sah ke berkas ini.');
        }

        if (!$dokumen->path_berkas || !Storage::disk('public')->exists($dokumen->path_berkas)) {
            return back()->with('error', 'Berkas fisik tidak ditemukan di penyimpanan server.');
        }

        $namaUnduh = preg_replace('/[^a-zA-Z0-9_-]/', '_', $dokumen->label_jenis_dokumen) . '_' . ($dokumen->nama_berkas ?: 'dokumen');

        return Storage::disk('public')->download($dokumen->path_berkas, $namaUnduh);
    }

    /**
     * Hapus Dokumen Persyaratan Murid.
     */
    public function hapus(DokumenPesertaDidik $dokumen): RedirectResponse
    {
        $murid = PesertaDidik::where('pengguna_id', Auth::id())->first();

        if (!$murid || $dokumen->peserta_didik_id !== $murid->id) {
            abort(403, 'Akses tidak sah.');
        }

        // Integrity Locking
        if ($murid->is_dikunci) {
            return back()->with('error', 'Berkas kesiswaan Anda telah dikunci dan disahkan oleh Tata Usaha. Dokumen tidak dapat dihapus.');
        }

        if ($dokumen->path_berkas && Storage::disk('public')->exists($dokumen->path_berkas)) {
            Storage::disk('public')->delete($dokumen->path_berkas);
        }

        $label = $dokumen->label_jenis_dokumen;
        $dokumen->delete();

        return back()->with('sukses', 'Dokumen ' . $label . ' berhasil dihapus.');
    }
}
