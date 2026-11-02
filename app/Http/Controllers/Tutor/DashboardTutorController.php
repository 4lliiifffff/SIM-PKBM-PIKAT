<?php

declare(strict_types=1);

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\PenggajianTutor;
use App\Models\Murid;
use App\Models\RaporAkademik;
use App\Models\Rombel;
use App\Models\TahunAjaran;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardTutorController extends Controller
{
    /**
     * Menampilkan Dashboard Interaktif Portal Tutor SIMPIKAT.
     */
    public function __invoke(): View
    {
        $user = Auth::user();
        $tahunAktif = TahunAjaran::where('is_aktif', true)->first();

        // 1. Ambil daftar tugas mengajar (rombel & mapel)
        $tugasMengajar = DB::table('rombel_mata_pelajaran')
            ->join('rombel', 'rombel.id', '=', 'rombel_mata_pelajaran.rombel_id')
            ->join('mata_pelajaran', 'mata_pelajaran.id', '=', 'rombel_mata_pelajaran.mata_pelajaran_id')
            ->leftJoin('tahun_ajaran', 'tahun_ajaran.id', '=', 'rombel.tahun_ajaran_id')
            ->where(function ($q) use ($user) {
                $q->where('rombel_mata_pelajaran.tutor_id', $user->id)
                    ->orWhere('rombel.tutor_id', $user->id);
            })
            ->select(
                'rombel.id as rombel_id',
                'rombel.nama_rombel',
                'rombel.program',
                'rombel.tingkat',
                'mata_pelajaran.id as mapel_id',
                'mata_pelajaran.nama_mapel',
                'mata_pelajaran.kode_mapel',
                'mata_pelajaran.kkm'
            )
            ->distinct()
            ->get();

        $totalRombelMengajar = $tugasMengajar->pluck('rombel_id')->unique()->count();
        $totalMapelMengajar = $tugasMengajar->pluck('mapel_id')->unique()->count();

        // 2. Ambil Murid yang dibimbing langsung
        $muridBimbingan = Murid::with(['rombel', 'wali'])
            ->where(function ($q) use ($user) {
                $q->where('tutor_id', $user->id)
                    ->orWhereHas('rombel', function ($r) use ($user) {
                        $r->where('tutor_id', $user->id);
                    });
            })
            ->where(fn ($q) => $q->where('status_murid', 'aktif')->orWhere('status_siswa', 'aktif')->orWhereNull('status_murid'))
            ->orderBy('nama_lengkap', 'asc')
            ->get();

        $wargaBelajarBimbingan = $muridBimbingan;
        $totalMuridBimbingan = $muridBimbingan->count();
        $totalMuridAbk = $muridBimbingan->where('is_abk', true)->count();


        // 3. Status Evaluasi Penilaian Semester Aktif
        $rombelIds = $tugasMengajar->pluck('rombel_id')->unique();
        $totalRaporWajib = RaporAkademik::whereIn('rombel_id', $rombelIds)->count();
        $totalRaporTerisi = DB::table('nilai_akademik')
            ->where('tutor_id', $user->id)
            ->count();

        // 4. Data Honorarium Terakhir yang disetujui/dibayar
        $slipTerakhir = PenggajianTutor::with('sk')
            ->where('tutor_id', $user->id)
            ->whereIn('status', ['disetujui', 'dibayarkan'])
            ->latest('periode_tahun')
            ->latest('periode_bulan')
            ->first();

        $wargaBelajarBimbingan = $muridBimbingan;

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
            'totalRaporWajib',
            'totalRaporTerisi',
            'slipTerakhir'
        ));
    }
}
