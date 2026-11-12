<?php

declare(strict_types=1);

namespace App\Http\Controllers\Publik;

use App\Actions\PMB\SimpanPendaftaranPmbAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\PMB\SimpanPendaftaranPmbRequest;
use App\Models\PendaftaranPmb;
use App\Models\ProgramPendidikan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PmbPendaftaranController extends Controller
{
    public function index(): View
    {
        $programs = ProgramPendidikan::where('is_aktif', true)->orderBy('urutan')->get();

        return view('publik.pmb.daftar', compact('programs'));
    }

    public function simpan(SimpanPendaftaranPmbRequest $request, SimpanPendaftaranPmbAction $action): View
    {
        $pmb = $action->execute($request, null);

        return view('publik.pmb.sukses', compact('pmb'));
    }

    /**
     * Halaman publik pengecekan status pendaftaran PMB berdasarkan Nomor Pendaftaran.
     */
    public function cekStatus(Request $request): View
    {
        $nomor = strtoupper(trim((string) $request->query('nomor_pendaftaran', '')));
        $pmb = null;

        if ($nomor !== '') {
            $pmb = PendaftaranPmb::withCount('dokumen')
                ->where('nomor_pendaftaran', $nomor)
                ->first();
        }

        return view('publik.pmb.status', [
            'nomor' => $nomor,
            'pmb' => $pmb,
        ]);
    }
}
