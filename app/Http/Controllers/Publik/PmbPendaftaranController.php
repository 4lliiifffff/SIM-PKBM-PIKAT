<?php

declare(strict_types=1);

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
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

    public function simpan(Request $request)
    {
        $request->validate([
            'nama_lengkap'       => ['required', 'string', 'max:255'],
            'nomor_wa'           => ['required', 'string', 'max:50'],
            'kategori_pendaftar' => ['required', 'in:calon_siswa,orang_tua'],
            'tujuan_program'     => ['required', 'string', 'max:255'],
            'daerah_asal'        => ['required', 'string', 'max:255'],
            'domisili_saat_ini'  => ['required', 'string', 'max:255'],
            'tanggal_lahir'      => ['required', 'date'],
            'apakah_luar_negeri' => ['nullable', 'boolean'],
            'catatan_pmb'        => ['nullable', 'string'],
        ]);

        $nomorPendaftaran = PendaftaranPmb::buatNomorPendaftaranUnik();

        $pmb = PendaftaranPmb::create([
            'nomor_pendaftaran' => $nomorPendaftaran,
            'nama_lengkap'       => $request->nama_lengkap,
            'nomor_wa'           => $request->nomor_wa,
            'kategori_pendaftar' => $request->kategori_pendaftar,
            'tujuan_program'     => $request->tujuan_program,
            'daerah_asal'        => $request->daerah_asal,
            'domisili_saat_ini'  => $request->domisili_saat_ini,
            'tanggal_lahir'      => $request->tanggal_lahir,
            'apakah_luar_negeri' => $request->boolean('apakah_luar_negeri'),
            'catatan_pmb'        => $request->catatan_pmb,
            'status'             => 'baru',
            'pengguna_id'        => null,
        ]);

        return view('publik.pmb.sukses', compact('pmb'));
    }
}
