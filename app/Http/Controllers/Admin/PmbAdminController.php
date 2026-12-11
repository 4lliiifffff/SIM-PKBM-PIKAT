<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Actions\PMB\TerimaPmbKeBukuIndukAction;
use App\Http\Controllers\Controller;
use App\Models\DokumenMurid;
use App\Models\PendaftaranPmb;
use App\Services\LayananEkstraksiDokumen;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PmbAdminController extends Controller
{
    public function index(Request $request): View
    {
        try {
            $query = PendaftaranPmb::with(['pesanMasuk', 'dokumen', 'murid'])->latest();

            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            if ($request->filled('q')) {
                $q = trim((string) $request->q);
                $query->where(function ($sub) use ($q) {
                    $sub->where('nama_lengkap', 'like', "%{$q}%")
                        ->orWhere('nomor_pendaftaran', 'like', "%{$q}%")
                        ->orWhere('nik', 'like', "%{$q}%")
                        ->orWhere('nisn', 'like', "%{$q}%")
                        ->orWhere('nomor_wa', 'like', "%{$q}%");
                });
            }

            $pendaftarPmb = $query->paginate(15)->withQueryString();
            $jumlahStat = [
                'semua' => PendaftaranPmb::count(),
                'baru' => PendaftaranPmb::where('status', 'baru')->count(),
                'diproses' => PendaftaranPmb::where('status', 'diproses')->count(),
                'diterima' => PendaftaranPmb::where('status', 'diterima')->count(),
                'ditolak' => PendaftaranPmb::where('status', 'ditolak')->count(),
            ];
        } catch (\Throwable $e) {
            $pendaftarPmb = new LengthAwarePaginator([], 0, 15);
            $jumlahStat = ['semua' => 0, 'baru' => 0, 'diproses' => 0, 'diterima' => 0, 'ditolak' => 0];
        }

        return view('admin.pmb.index', [
            'pendaftarPmb' => $pendaftarPmb,
            'jumlahStat' => $jumlahStat,
        ]);
    }

    public function tampil(PendaftaranPmb $pmb): View
    {
        $pmb->load(['pesanMasuk', 'pengguna', 'murid', 'dokumen']);

        return view('admin.pmb.tampil', [
            'pmb' => $pmb,
        ]);
    }

    public function updateStatus(Request $request, PendaftaranPmb $pmb): RedirectResponse
    {
        $request->validate([
            'status' => ['required', 'in:baru,diproses,ditolak'],
            'catatan_admin' => ['nullable', 'string', 'max:500'],
        ]);

        if ($pmb->status === 'diterima') {
            return back()->with('error', 'Status pendaftar yang sudah diterima di Buku Induk tidak dapat diubah kembali secara langsung.');
        }

        $pmb->status = $request->status;
        if ($request->filled('catatan_admin')) {
            $catatanTambahan = "\n[Catatan Admin ".now()->format('d/m/Y H:i').']: '.$request->catatan_admin;
            $pmb->catatan_pmb = ($pmb->catatan_pmb ? $pmb->catatan_pmb : '').$catatanTambahan;
        }
        $pmb->save();
        hapus_cache_badge_admin();

        try {
            if ($pmb->pengguna_id && in_array($pmb->status, ['diproses', 'ditolak'], true)) {
                $pendaftarUser = $pmb->pengguna;
                $labelSt = $pmb->status === 'diproses' ? 'Sedang Diproses / Verifikasi' : 'Ditolak';
                $catatanTeks = $request->filled('catatan_admin') ? ' Catatan: '.trim((string) $request->catatan_admin) : '';
                $pendaftarUser?->notify(new \App\Notifications\NotifikasiSistem(
                    judul: "Pembaruan Status PMB ({$pmb->nama_lengkap}): {$labelSt}",
                    pesan: "Pendaftaran nomor {$pmb->nomor_pendaftaran} kini berstatus {$labelSt}.{$catatanTeks}",
                    tautan: route('orangtua.pendaftaran'),
                    kategori: 'pmb'
                ));
            }
        } catch (\Throwable) {
        }

        return back()->with('sukses', "Status pendaftaran {$pmb->nomor_pendaftaran} berhasil diperbarui menjadi {$pmb->status}.");
    }

    /**
     * Memindai dokumen terunggah milik pendaftar PMB (KK, Akta, KTP, Ijazah) dengan Vision AI
     * sambil menyertakan konteks target nama/NIK/tanggal lahir pendaftar.
     */
    public function ekstrakDokumenPmb(
        Request $request,
        PendaftaranPmb $pmb,
        DokumenMurid $dokumen,
        LayananEkstraksiDokumen $layananEkstraksi
    ): JsonResponse {
        if ((int) $dokumen->pendaftaran_pmb_id !== (int) $pmb->id) {
            return response()->json([
                'sukses' => false,
                'pesan' => 'Dokumen tersebut tidak termasuk dalam berkas pendaftaran PMB ini.',
            ], 404);
        }

        $validated = $request->validate([
            'target_nama' => ['nullable', 'string', 'max:255'],
            'target_nik' => ['nullable', 'string', 'max:32'],
            'target_tanggal_lahir' => ['nullable', 'string', 'max:20'],
        ]);

        $konteksTarget = [
            'nama_lengkap' => $validated['target_nama'] ?? $pmb->nama_lengkap,
            'nik' => $validated['target_nik'] ?? $pmb->nik,
            'tanggal_lahir' => $validated['target_tanggal_lahir'] ?? ($pmb->tanggal_lahir ? $pmb->tanggal_lahir->format('Y-m-d') : null),
        ];

        $hasil = $layananEkstraksi->ekstrakDariDokumenMurid($dokumen, $konteksTarget);

        if (! ($hasil['sukses'] ?? false)) {
            return response()->json($hasil, 422);
        }

        return response()->json($hasil);
    }

    public function terima(Request $request, PendaftaranPmb $pmb, TerimaPmbKeBukuIndukAction $action): RedirectResponse
    {
        if ($pmb->status === 'diterima') {
            return back()->with('error', 'Calon murid ini sudah berstatus diterima di Buku Induk sebelumnya.');
        }

        $validated = $request->validate([
            'nama_lengkap' => ['nullable', 'string', 'max:255'],
            'nik' => ['nullable', 'digits:16', Rule::unique('murid', 'nik')],
            'nisn' => ['nullable', 'digits:10', Rule::unique('murid', 'nisn')],
            'jenis_kelamin' => ['nullable', 'in:L,P'],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date', 'before:today'],
            'agama' => ['nullable', 'string', 'max:50'],
            'alamat_lengkap' => ['nullable', 'string', 'max:1000'],
            'nama_ayah' => ['nullable', 'string', 'max:150'],
            'nama_ibu' => ['nullable', 'string', 'max:150'],
            'nama_wali' => ['nullable', 'string', 'max:150'],
            'buat_akun_wali' => ['nullable', 'boolean'],
        ], [
            'nik.digits' => 'NIK calon murid harus terdiri dari tepat 16 digit angka.',
            'nik.unique' => 'NIK tersebut sudah terdaftar di Buku Induk murid lain.',
            'nisn.digits' => 'NISN harus terdiri dari tepat 10 digit angka.',
            'nisn.unique' => 'NISN tersebut sudah terdaftar di Buku Induk murid lain.',
            'jenis_kelamin.in' => 'Jenis kelamin harus bernilai L (Laki-laki) atau P (Perempuan).',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini.',
        ]);

        if ($request->boolean('form_verifikasi')) {
            $validated['buat_akun_wali'] = $request->boolean('buat_akun_wali');
        }

        $murid = $action->eksekusi($pmb, $validated);

        return redirect()->route('admin.buku_induk.tampil', $murid->id)
            ->with('sukses', "Calon murid {$murid->nama_lengkap} berhasil diterima dan didaftarkan ke Buku Induk Register dengan No. Register: {$murid->nomor_register}.");
    }

    public function hapus(PendaftaranPmb $pmb): RedirectResponse
    {
        if ($pmb->status === 'diterima') {
            return back()->with('error', 'Pendaftaran yang telah berstatus diterima tidak dapat dihapus karena sudah tercatat di Buku Induk.');
        }

        foreach ($pmb->dokumen as $dok) {
            if ($dok->path_berkas) {
                if (Storage::disk('local')->exists($dok->path_berkas)) {
                    Storage::disk('local')->delete($dok->path_berkas);
                }
                if (Storage::disk('public')->exists($dok->path_berkas)) {
                    Storage::disk('public')->delete($dok->path_berkas);
                }
            }
            $dok->delete();
        }

        $nomor = $pmb->nomor_pendaftaran;
        $pmb->delete();
        hapus_cache_badge_admin();

        return redirect()->route('admin.pmb.index')
            ->with('sukses', "Data pendaftaran {$nomor} berhasil dihapus dari sistem.");
    }
}
