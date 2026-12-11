<?php

declare(strict_types=1);

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\PenggajianTutor;
use App\Models\TahunAjaran;
use App\Services\Akademik\LayananRuangLingkupTutor;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardTutorController extends Controller
{
    /**
     * Menampilkan Dashboard Interaktif Portal Tutor SIMPIKAT.
     */
    public function __invoke(LayananRuangLingkupTutor $ruangLingkup): View
    {
        $user = Auth::user();
        $tahunAktif = TahunAjaran::where('is_aktif', true)->first();

        // 1. Daftar tugas mengajar (rombel wali + rombel pengampu mapel) dari SSOT
        $tugasMengajar = $ruangLingkup->tugasMengajar($user);
        $totalRombelMengajar = $tugasMengajar->pluck('rombel_id')->unique()->count();
        $totalMapelMengajar = $tugasMengajar->pluck('mapel_id')->unique()->count();

        // 2. Murid binaan (Wali Rombel + Pembimbing Langsung + Pengampu Mapel) dari SSOT
        $muridBimbingan = $ruangLingkup->queryMuridBinaan($user, true)
            ->with(['rombel.tahunAjaran', 'wali', 'rapor.rombel', 'rapor.tahunAjaran'])
            ->orderBy('nama_lengkap', 'asc')
            ->get();

        $wargaBelajarBimbingan = $muridBimbingan;
        $totalMuridBimbingan = $muridBimbingan->count();
        $totalMuridAbk = $muridBimbingan->where('is_abk', true)->count();

        // 3. Progres pengisian nilai akurat berbasis pasangan (Rombel x Mapel x Murid)
        $progressPenilaian = $ruangLingkup->hitungProgressPenilaian($user, $tugasMengajar);
        $totalRaporWajib = $progressPenilaian['target_entri'];
        $totalRaporTerisi = $progressPenilaian['terisi_entri'];

        // 4. Daftar e-Rapor perwalian yang dikembalikan Kepala Sekolah untuk revisi
        $raporPerluRevisi = $ruangLingkup->raporPerluRevisi($user);

        // 5. Data Honorarium Terakhir yang disetujui atau dibayarkan
        $slipTerakhir = PenggajianTutor::with('sk')
            ->where('tutor_id', $user->id)
            ->whereIn('status', ['disetujui', 'dibayarkan'])
            ->latest('periode_tahun')
            ->latest('periode_bulan')
            ->first();

        return view('tutor.dashboard', compact(
            'user',
            'tahunAktif',
            'tugasMengajar',
            'totalRombelMengajar',
            'totalMapelMengajar',
            'muridBimbingan',
            'wargaBelajarBimbingan',
            'totalMuridBimbingan',
            'totalMuridAbk',
            'progressPenilaian',
            'totalRaporWajib',
            'totalRaporTerisi',
            'raporPerluRevisi',
            'slipTerakhir'
        ));
    }
}
