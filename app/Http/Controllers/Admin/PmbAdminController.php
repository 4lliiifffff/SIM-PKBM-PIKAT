<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Actions\PMB\TerimaPmbKeBukuIndukAction;
use App\Http\Controllers\Controller;
use App\Models\PendaftaranPmb;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PmbAdminController extends Controller
{
    public function index(Request $request): View
    {
        try {
            $query = PendaftaranPmb::with(['pesanMasuk', 'dokumen'])->latest();

            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            if ($request->filled('q')) {
                $q = trim((string) $request->q);
                $query->where(function ($sub) use ($q) {
                    $sub->where('nama_lengkap', 'like', "%{$q}%")
                        ->orWhere('nomor_pendaftaran', 'like', "%{$q}%")
                        ->orWhere('nomor_wa', 'like', "%{$q}%");
                });
            }

            $pendaftarPmb = $query->paginate(15);
            $jumlahStat = [
                'semua' => PendaftaranPmb::count(),
                'baru' => PendaftaranPmb::where('status', 'baru')->count(),
                'diproses' => PendaftaranPmb::where('status', 'diproses')->count(),
                'diterima' => PendaftaranPmb::where('status', 'diterima')->count(),
            ];
        } catch (\Throwable $e) {
            $pendaftarPmb = new LengthAwarePaginator([], 0, 15);
            $jumlahStat = ['semua' => 0, 'baru' => 0, 'diproses' => 0, 'diterima' => 0];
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

        return back()->with('sukses', "Status pendaftaran {$pmb->nomor_pendaftaran} berhasil diperbarui menjadi {$pmb->status}.");
    }

    public function terima(PendaftaranPmb $pmb, TerimaPmbKeBukuIndukAction $action): RedirectResponse
    {
        if ($pmb->status === 'diterima') {
            return back()->with('error', 'Calon murid ini sudah berstatus diterima di Buku Induk sebelumnya.');
        }

        $murid = $action->eksekusi($pmb);

        return redirect()->route('admin.buku_induk.tampil', $murid->id)
            ->with('sukses', "Calon murid {$murid->nama_lengkap} berhasil diterima dan didaftarkan ke Buku Induk Register dengan No. Register: {$murid->nomor_register}.");
    }

    public function hapus(PendaftaranPmb $pmb): RedirectResponse
    {
        if ($pmb->status === 'diterima') {
            return back()->with('error', 'Pendaftaran yang telah berstatus diterima tidak dapat dihapus karena sudah tercatat di Buku Induk.');
        }

        foreach ($pmb->dokumen as $dok) {
            if ($dok->path_berkas && Storage::disk('public')->exists($dok->path_berkas)) {
                Storage::disk('public')->delete($dok->path_berkas);
            }
            $dok->delete();
        }

        $nomor = $pmb->nomor_pendaftaran;
        $pmb->delete();

        return redirect()->route('admin.pmb.index')
            ->with('sukses', "Data pendaftaran {$nomor} berhasil dihapus dari sistem.");
    }
}
