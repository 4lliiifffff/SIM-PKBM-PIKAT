<?php

declare(strict_types=1);

namespace App\Services\Akademik;

use App\Models\Murid;
use App\Models\PendaftaranPmb;
use App\Models\Pengguna;
use App\Models\ProgramPendidikan;
use App\Models\RaporAkademik;
use App\Models\Rombel;
use App\Models\TahunAjaran;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Single Source of Truth (SSOT) statistik akademik, kesiswaan, rombel, PMB, Dapodik, dan PTK.
 * Dipakai seragam oleh Portal Admin dan Portal Eksekutif Kepala Sekolah agar seluruh angka 100% identik.
 */
class LayananRingkasanAkademik
{
    /**
     * Ringkasan statistik kesiswaan dan distribusi murid per program kesetaraan (Paket A, B, C).
     *
     * @return array<string, mixed>
     */
    public function ringkasanMurid(): array
    {
        $totalMurid = Murid::count();
        $muridAktif = Murid::where('status_murid', 'aktif')->count();
        $muridLulus = Murid::where('status_murid', 'lulus')->count();
        $muridKeluar = Murid::whereIn('status_murid', ['keluar', 'mutasi', 'drop_out'])->count();
        $muridAbk = Murid::where('status_murid', 'aktif')->where('is_abk', true)->count();
        $muridDikunci = Murid::where('is_dikunci', true)->count();

        // Hitung murid aktif yang belum masuk ke rombel mana pun (tidak memiliki rapor / penempatan rombel)
        $muridTerhubungRombelIds = RaporAkademik::whereNotNull('rombel_id')
            ->distinct()
            ->pluck('murid_id');

        $muridBelumRombel = Murid::where('status_murid', 'aktif')
            ->when($muridTerhubungRombelIds->isNotEmpty(), fn ($q) => $q->whereNotIn('id', $muridTerhubungRombelIds))
            ->count();

        // Distribusi murid per program pendidikan aktif
        $programList = ProgramPendidikan::where('is_aktif', true)->orderBy('urutan')->get();
        $countsByProgram = Murid::selectRaw('program_pendidikan, count(*) as total')
            ->groupBy('program_pendidikan')
            ->pluck('total', 'program_pendidikan');

        $distribusiProgram = [];
        foreach ($programList as $prog) {
            $jumlah = 0;
            foreach ($countsByProgram as $progName => $total) {
                $namaLower = strtolower((string) $progName);
                if (
                    ($prog->nama !== '' && str_contains($namaLower, strtolower($prog->nama)))
                    || ($prog->kode_program && str_contains($namaLower, strtolower((string) $prog->kode_program)))
                    || ($prog->nama_singkat !== '' && str_contains($namaLower, strtolower($prog->nama_singkat)))
                ) {
                    $jumlah += (int) $total;
                }
            }
            $distribusiProgram[] = [
                'kode' => $prog->kode_program,
                'nama' => $prog->nama,
                'jumlah' => $jumlah,
            ];
        }

        return [
            'total_murid' => $totalMurid,
            'murid_aktif' => $muridAktif,
            'murid_lulus' => $muridLulus,
            'murid_keluar' => $muridKeluar,
            'murid_abk' => $muridAbk,
            'murid_dikunci' => $muridDikunci,
            'murid_belum_rombel' => $muridBelumRombel,
            'distribusi_program' => $distribusiProgram,
        ];
    }

    /**
     * Daftar rombongan belajar dengan hitungan jumlah murid unik akurat (anti double-count).
     *
     * @return Collection<int, Rombel>
     */
    public function daftarRombelAkurat(?int $tahunAjaranId = null): Collection
    {
        $rombelList = Rombel::with(['tahunAjaran', 'waliTutor', 'mataPelajaran'])
            ->when($tahunAjaranId, fn ($q) => $q->where('tahun_ajaran_id', $tahunAjaranId))
            ->orderBy('program')
            ->orderByRaw('CAST(tingkat AS UNSIGNED), tingkat')
            ->orderBy('nama_rombel')
            ->get();

        $countsPerRombel = DB::table('rapor_akademik')
            ->select('rombel_id', DB::raw('COUNT(DISTINCT murid_id) as jumlah_murid_unik'))
            ->whereNotNull('rombel_id')
            ->groupBy('rombel_id')
            ->pluck('jumlah_murid_unik', 'rombel_id');

        $raporTerbitPerRombel = DB::table('rapor_akademik')
            ->select('rombel_id', DB::raw('COUNT(*) as jumlah_terbit'))
            ->whereNotNull('rombel_id')
            ->where('is_terbit', true)
            ->groupBy('rombel_id')
            ->pluck('jumlah_terbit', 'rombel_id');

        $raporSahPerRombel = DB::table('rapor_akademik')
            ->select('rombel_id', DB::raw('COUNT(*) as jumlah_sah'))
            ->whereNotNull('rombel_id')
            ->where('status_pengesahan_kepsek', 'disahkan')
            ->groupBy('rombel_id')
            ->pluck('jumlah_sah', 'rombel_id');

        foreach ($rombelList as $rombel) {
            $rombel->setAttribute('jumlah_murid_unik', (int) ($countsPerRombel[$rombel->id] ?? 0));
            $rombel->setAttribute('jumlah_rapor_terbit', (int) ($raporTerbitPerRombel[$rombel->id] ?? 0));
            $rombel->setAttribute('jumlah_rapor_disahkan', (int) ($raporSahPerRombel[$rombel->id] ?? 0));
        }

        return $rombelList;
    }

    /**
     * Ringkasan status PMB Online dan verifikasi Dapodik murid pindahan.
     *
     * @return array<string, int>
     */
    public function ringkasanPmbDanDapodik(): array
    {
        $pmbTotal = PendaftaranPmb::count();
        $pmbMenunggu = PendaftaranPmb::whereIn('status', ['baru', 'menunggu'])->count();
        $pmbDiterima = PendaftaranPmb::where('status', 'diterima')->count();
        $pmbDitolak = PendaftaranPmb::where('status', 'ditolak')->count();

        $dapodikTotalPindahan = Murid::whereNotNull('pindahan_dari_sekolah')
            ->where('pindahan_dari_sekolah', '!=', '')
            ->count();
        $dapodikMenunggu = Murid::where('status_konfirmasi_dapodik', 'belum_dikonfirmasi')->count();
        $dapodikTerkonfirmasi = Murid::where('status_konfirmasi_dapodik', 'terkonfirmasi')->count();

        return [
            'pmb_total' => $pmbTotal,
            'pmb_menunggu' => $pmbMenunggu,
            'pmb_diterima' => $pmbDiterima,
            'pmb_ditolak' => $pmbDitolak,
            'dapodik_total_pindahan' => $dapodikTotalPindahan,
            'dapodik_menunggu' => $dapodikMenunggu,
            'dapodik_terkonfirmasi' => $dapodikTerkonfirmasi,
        ];
    }

    /**
     * Ringkasan Pendidik & Tenaga Kependidikan (PTK) untuk pengawasan Standar 4.
     *
     * @return array<string, int>
     */
    public function ringkasanPtk(): array
    {
        $totalTutor = Pengguna::where('peran', 'tutor')->count();
        $tutorAktif = Pengguna::where('peran', 'tutor')->where('status', 'aktif')->count();
        $tutorS1Keatas = Pengguna::where('peran', 'tutor')
            ->whereIn('pendidikan_terakhir', ['D4', 'S1', 'S2', 'S3'])
            ->count();
        $totalAdmin = Pengguna::where('peran', 'admin')->count();
        $totalKepsek = Pengguna::where('peran', 'kepala_sekolah')->count();
        $totalRombel = Rombel::count();

        return [
            'total_tutor' => $totalTutor,
            'tutor_aktif' => $tutorAktif,
            'tutor_s1_keatas' => $tutorS1Keatas,
            'total_admin' => $totalAdmin,
            'total_kepsek' => $totalKepsek,
            'total_rombel' => $totalRombel,
        ];
    }

    /**
     * Ringkasan e-Rapor lintas lembaga untuk monitoring pengesahan.
     *
     * @return array<string, int>
     */
    public function ringkasanRapor(?int $tahunAjaranId = null): array
    {
        $base = RaporAkademik::query()->when($tahunAjaranId, fn ($q) => $q->where('tahun_ajaran_id', $tahunAjaranId));

        $total = (clone $base)->count();
        $terbit = (clone $base)->where('is_terbit', true)->count();
        $disahkan = (clone $base)->where('status_pengesahan_kepsek', 'disahkan')->count();
        $revisi = (clone $base)->where('status_pengesahan_kepsek', 'revisi')->count();
        $menunggu = (clone $base)->where('is_terbit', true)
            ->where(function ($q) {
                $q->whereNull('status_pengesahan_kepsek')
                    ->orWhere('status_pengesahan_kepsek', 'menunggu');
            })
            ->count();

        return [
            'total' => $total,
            'terbit' => $terbit,
            'disahkan' => $disahkan,
            'revisi' => $revisi,
            'menunggu_kepsek' => $menunggu,
        ];
    }

    /**
     * Ambil Tahun Ajaran aktif saat ini.
     */
    public function tahunAjaranAktif(): ?TahunAjaran
    {
        return TahunAjaran::where('is_aktif', true)->first();
    }
}
