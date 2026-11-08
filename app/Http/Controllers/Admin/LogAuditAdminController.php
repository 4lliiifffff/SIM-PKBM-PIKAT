<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAudit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller Log Audit - Khusus Administrator.
 * Memantau dan menganalisis rekam jejak aktivitas sistem.
 */
class LogAuditAdminController extends Controller
{
    /**
     * Tampilkan daftar log audit dengan filter.
     */
    public function index(Request $request): View
    {
        $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
        ]);

        $query = LogAudit::with('pengguna')->latest('id');

        if ($request->filled('modul')) {
            $query->where('modul', $request->modul);
        }

        if ($request->filled('tindakan')) {
            $query->where('tindakan', 'like', "%{$request->tindakan}%");
        }

        if ($request->filled('pengguna_id')) {
            $query->where('pengguna_id', $request->pengguna_id);
        }

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('created_at', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('created_at', '<=', $request->tanggal_selesai);
        }

        $logs = $query->paginate(20)->withQueryString();

        $daftarModul = LogAudit::distinct()->pluck('modul')->filter();
        $totalLog = LogAudit::count();
        $totalHariIni = LogAudit::whereDate('created_at', today())->count();

        return view('admin.log_audit.index', compact('logs', 'daftarModul', 'totalLog', 'totalHariIni'));
    }

    /**
     * Bersihkan log lawas (misal lebih dari 90 hari).
     */
    public function bersihkan(Request $request): RedirectResponse
    {
        $request->validate([
            'hari' => ['required', 'integer', 'min:30', 'max:3650'],
        ], [
            'hari.required' => 'Rentang hari pembersihan log audit wajib ditentukan.',
            'hari.integer' => 'Rentang hari harus berupa bilangan bulat.',
            'hari.min' => 'Pembersihan riwayat audit log minimal untuk data yang lebih lama dari 30 hari.',
            'hari.max' => 'Rentang hari melebihi batas retensi maksimum.',
        ]);

        $hari = (int) $request->input('hari', 90);
        $batasWaktu = now()->subDays($hari);

        $jumlahDihapus = LogAudit::where('created_at', '<', $batasWaktu)->delete();

        LogAudit::catat(
            'bersihkan_log_audit',
            'sistem',
            null,
            null,
            ['jumlah_dihapus' => $jumlahDihapus, 'kriteria_hari' => $hari]
        );

        return back()->with('sukses', "Berhasil membersihkan {$jumlahDihapus} data log audit yang lebih lama dari {$hari} hari.");
    }
}
