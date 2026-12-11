<?php

declare(strict_types=1);

namespace App\Http\Controllers\Kesiswaan;

use App\Http\Controllers\Controller;
use App\Models\DokumenMurid;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

class BerkasKesiswaanController extends Controller
{
    /**
     * Tampilkan atau streaming berkas dokumen kesiswaan secara privat dan terotorisasi.
     */
    public function buka(Request $request, DokumenMurid $dokumen): Response|BinaryFileResponse
    {
        $this->otorisasiAksesDokumen($dokumen);

        $disk = $this->tentukanDiskPenyimpanan($dokumen->path_berkas);

        $namaBerkas = $dokumen->nama_berkas ?: 'dokumen';
        $mimeType = Storage::disk($disk)->mimeType($dokumen->path_berkas) ?: 'application/octet-stream';

        return Storage::disk($disk)->response($dokumen->path_berkas, $namaBerkas, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="'.addslashes($namaBerkas).'"',
            'Cache-Control' => 'private, no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    /**
     * Unduh berkas dokumen kesiswaan secara privat dan terotorisasi.
     */
    public function unduh(Request $request, DokumenMurid $dokumen): Response|BinaryFileResponse
    {
        $this->otorisasiAksesDokumen($dokumen);

        $disk = $this->tentukanDiskPenyimpanan($dokumen->path_berkas);

        $cleanLabel = preg_replace('/[^a-zA-Z0-9_-]/', '_', (string) $dokumen->label_jenis_dokumen);
        $cleanNama = preg_replace('/[^a-zA-Z0-9._-]/', '_', (string) ($dokumen->nama_berkas ?: 'dokumen'));
        $namaUnduh = $cleanLabel.'_'.$cleanNama;

        return Storage::disk($disk)->download($dokumen->path_berkas, $namaUnduh);
    }

    /**
     * Validasi hak akses pengguna terhadap dokumen kesiswaan berdasarkan RBAC.
     */
    protected function otorisasiAksesDokumen(DokumenMurid $dokumen): void
    {
        $user = Auth::user();
        if (! $user) {
            abort(401, 'Silakan masuk terlebih dahulu untuk mengakses berkas kesiswaan.');
        }

        // 1. Super Admin, Admin TU, dan Kepala Sekolah memiliki hak akses penuh
        $peranUser = $user->peran ?? null;
        $isStafOtoritas = in_array($peranUser, ['admin', 'super_admin', 'kepala_sekolah'], true)
            || (method_exists($user, 'hasAnyRole') && $user->hasAnyRole(['admin', 'super_admin', 'kepala_sekolah']));

        if ($isStafOtoritas) {
            return;
        }

        // 2. Akses Murid: Murid yang bersangkutan
        if ($dokumen->murid && (int) $dokumen->murid->pengguna_id === (int) $user->id) {
            return;
        }

        // 3. Akses Orang Tua / Wali: Wali dari murid yang bersangkutan
        if ($dokumen->murid && (int) $dokumen->murid->wali_id === (int) $user->id) {
            return;
        }

        // 4. Akses Tutor: Pembimbing langsung, Wali Rombel, atau Pengajar rombel murid (via SSOT)
        if ($dokumen->murid && ($peranUser === 'tutor' || (method_exists($user, 'hasRole') && $user->hasRole('tutor')))) {
            if ((int) $dokumen->murid->tutor_id === (int) $user->id) {
                return;
            }

            $rombelAktif = $dokumen->murid->rombelAktif();
            if ($rombelAktif) {
                if ((int) $rombelAktif->tutor_id === (int) $user->id) {
                    return;
                }

                if ($rombelAktif->mataPelajaran()->wherePivot('tutor_id', $user->id)->exists()) {
                    return;
                }
            }

            if (app(\App\Services\Akademik\LayananRuangLingkupTutor::class)
                ->queryMuridBinaan($user, false)
                ->where('murid.id', $dokumen->murid->id)
                ->exists()) {
                return;
            }
        }

        // 5. Akses Calon Murid / Pendaftar PMB: Pemilik akun pendaftar PMB jika belum dikonversi ke Buku Induk
        if ($dokumen->pendaftaran_pmb_id) {
            $pmb = $dokumen->pendaftaranPmb;
            if ($pmb && $pmb->pengguna_id && (int) $pmb->pengguna_id === (int) $user->id) {
                return;
            }
        }

        abort(403, 'Akses ditolak: Anda tidak memiliki wewenang untuk mengakses berkas kesiswaan ini.');
    }

    /**
     * Tentukan disk penyimpanan berkas (prioritas disk privat 'local', cadangan disk 'public' untuk data lama).
     */
    protected function tentukanDiskPenyimpanan(?string $pathBerkas): string
    {
        if (empty($pathBerkas)) {
            abort(404, 'Path berkas kesiswaan tidak valid.');
        }

        if (Storage::disk('local')->exists($pathBerkas)) {
            return 'local';
        }

        if (Storage::disk('public')->exists($pathBerkas)) {
            return 'public';
        }

        abort(404, 'Berkas fisik kesiswaan tidak ditemukan di penyimpanan server.');
    }
}
