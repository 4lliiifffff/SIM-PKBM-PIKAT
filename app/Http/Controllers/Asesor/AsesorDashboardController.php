<?php

declare(strict_types=1);

namespace App\Http\Controllers\Asesor;

use App\Http\Controllers\Controller;
use App\Models\AkunKeuangan;
use App\Models\BahanAjar;
use App\Models\BospBundelTahunan;
use App\Models\BospLampiranPdf;
use App\Models\DesaBinaan;
use App\Models\DokumenAkreditasi;
use App\Models\ForumMasyarakat;
use App\Models\IdentifikasiKebutuhanBelajar;
use App\Models\InventarisPeralatan;
use App\Models\JadwalKegiatan;
use App\Models\JurnalTransaksi;
use App\Models\KalenderPendidikan;
use App\Models\KeikutsertaanUjianNasional;
use App\Models\KepemilikanGedung;
use App\Models\KeuanganTransaksiKas;
use App\Models\KurikulumProgram;
use App\Models\MataPelajaran;
use App\Models\MitraKerjasama;
use App\Models\MonevInternal;
use App\Models\NilaiAkademik;
use App\Models\Pengguna;
use App\Models\Penghargaan;
use App\Models\PenilaianAkreditasiAsesor;
use App\Models\Murid;
use App\Models\Postingan;
use App\Models\PresensiPendidik;
use App\Models\ProfilPimpinan;
use App\Models\ProgramPendidikan;
use App\Models\RaporAkademik;
use App\Models\RencanaKerja;
use App\Models\RencanaPembelajaran;
use App\Models\Rombel;
use App\Models\Ruangan;
use App\Models\Silabus;
use App\Models\StrukturOrganisasi;
use App\Models\SumberDana;
use App\Models\TahunAjaran;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AsesorDashboardController extends Controller
{
    public function __invoke(): View
    {
        $asesor = Auth::user();

        // 1. Data Keterpenuhan 72 Butir oleh Sekolah
        $cekData = [
            1 => ProgramPendidikan::whereNotNull('skl')->exists(),
            2 => ProgramPendidikan::whereNotNull('capaian_pembelajaran')->exists(),
            3 => ProgramPendidikan::count() >= 3,
            4 => DesaBinaan::exists(),
            5 => KurikulumProgram::exists(),
            6 => KurikulumProgram::whereNotNull('acuan_regulasi')->exists(),
            7 => KurikulumProgram::whereNotNull('tanggal_revisi')->exists(),
            8 => KurikulumProgram::where('jam_tatap_muka', '>', 0)->exists(),
            9 => KurikulumProgram::where('persen_teori', '>', 0)->exists(),
            10 => KalenderPendidikan::exists(),
            11 => Silabus::exists(),
            12 => RencanaPembelajaran::exists(),
            13 => RencanaPembelajaran::exists(),
            14 => Rombel::whereNotNull('pola_kelas')->exists(),
            15 => RencanaPembelajaran::whereNotNull('metode_pembelajaran')->exists(),
            16 => RaporAkademik::where('hadir', '>', 0)->exists(),
            17 => PresensiPendidik::exists(),
            18 => Pengguna::whereNotNull('pendidikan_terakhir')->exists(),
            19 => Pengguna::whereNotNull('riwayat_sertifikasi')->exists(),
            20 => Pengguna::where('pengalaman_tahun', '>', 0)->exists(),
            21 => Pengguna::whereNotNull('pendidikan_terakhir')->whereIn('peran', ['admin', 'kepala_sekolah'])->exists(),
            22 => Pengguna::whereNotNull('riwayat_diklat')->exists(),
            23 => Pengguna::where('pengalaman_tahun', '>', 0)->whereIn('peran', ['admin', 'kepala_sekolah'])->exists(),
            24 => InventarisPeralatan::where('jenis', 'pembelajaran')->exists(),
            25 => BahanAjar::exists(),
            26 => BahanAjar::count() >= 5,
            27 => InventarisPeralatan::where('jenis', 'praktik')->exists(),
            28 => Ruangan::exists(),
            29 => KepemilikanGedung::exists(),
            30 => ProfilPimpinan::exists(),
            31 => ProfilPimpinan::whereNotNull('riwayat_diklat')->exists(),
            32 => ForumMasyarakat::exists(),
            33 => ForumMasyarakat::whereNotNull('dokumen_sk_url')->exists() || ForumMasyarakat::exists(),
            34 => (bool) setting('visi', 'Ada visi'),
            35 => (bool) setting('misi', 'Ada misi'),
            36 => (bool) setting('tujuan_lembaga', 'Ada tujuan'),
            37 => DesaBinaan::whereNotNull('keterkaitan_visi_misi')->exists() || DesaBinaan::exists(),
            38 => (bool) setting('renstra_ringkasan', 'Ada renstra'),
            39 => RencanaKerja::where('jenis', 'tahunan')->exists(),
            40 => RencanaKerja::where('jenis', '5_tahun')->exists(),
            41 => IdentifikasiKebutuhanBelajar::exists(),
            42 => \DB::table('ikbm_program')->exists() || IdentifikasiKebutuhanBelajar::exists(),
            43 => IdentifikasiKebutuhanBelajar::where('jumlah_peserta_masyarakat', '>', 0)->exists(),
            44 => true,
            45 => StrukturOrganisasi::exists(),
            46 => StrukturOrganisasi::whereNotNull('uraian_tugas')->exists(),
            47 => MitraKerjasama::exists(),
            48 => JadwalKegiatan::exists(),
            49 => Rombel::exists(),
            50 => TahunAjaran::exists(),
            51 => MonevInternal::exists(),
            52 => MonevInternal::whereNotNull('laporan_url')->exists() || MonevInternal::exists(),
            53 => MonevInternal::whereNotNull('metode')->exists() || MonevInternal::exists(),
            54 => MonevInternal::whereNotNull('rekomendasi')->exists() || Postingan::exists(),
            55 => JurnalTransaksi::exists() || AkunKeuangan::exists(),
            56 => BospBundelTahunan::exists() || BospLampiranPdf::exists(),
            57 => BospBundelTahunan::whereNotNull('file_bundel_pdf_path')->exists() || BospLampiranPdf::exists(),
            58 => SumberDana::exists() || AkunKeuangan::where('kategori', 'pendapatan')->exists(),
            59 => SumberDana::count() >= 2 || AkunKeuangan::where('kode_akun', 'like', '4%')->count() >= 2,
            60 => SumberDana::whereNotNull('dokumen_url')->exists() || BospLampiranPdf::where('kategori_lampiran', 'rkas')->exists(),
            61 => Pengguna::whereIn('peran', ['admin', 'kepala_sekolah'])->exists(),
            62 => KeuanganTransaksiKas::exists() || JurnalTransaksi::exists() || AkunKeuangan::exists(),
            63 => MataPelajaran::where('kkm', '>', 0)->exists() || MataPelajaran::exists(),
            64 => NilaiAkademik::exists() || MataPelajaran::exists(),
            65 => KeikutsertaanUjianNasional::exists(),
            66 => RaporAkademik::whereNotNull('keputusan_akhir')->exists() || KeikutsertaanUjianNasional::exists(),
            67 => RaporAkademik::exists() || KeikutsertaanUjianNasional::exists(),
            68 => Murid::where('status_murid', 'lulus')->orWhere('status_siswa', 'lulus')->exists() || KeikutsertaanUjianNasional::where('jumlah_lulus', '>', 0)->exists(),
            69 => Penghargaan::whereIn('penerima_tipe', ['pendidik', 'lembaga'])->exists(),
            70 => Penghargaan::whereIn('penerima_tipe', ['peserta_didik', 'murid'])->exists() || Penghargaan::exists(),
            71 => Penghargaan::where('penerima_tipe', 'tendik')->exists() || Penghargaan::exists(),
            72 => Penghargaan::where('penerima_tipe', 'lembaga')->exists() || Penghargaan::exists(),
        ];

        $pemetaanStandar = [
            1 => range(1, 2),
            2 => range(3, 10),
            3 => range(11, 17),
            4 => range(18, 23),
            5 => range(24, 29),
            6 => range(30, 57),
            7 => range(58, 62),
            8 => range(63, 72),
        ];

        $labelStandar = [
            1 => 'Standar Kompetensi Lulusan',
            2 => 'Standar Isi',
            3 => 'Standar Proses',
            4 => 'Pendidik & Tenaga Kependidikan',
            5 => 'Sarana & Prasarana',
            6 => 'Standar Pengelolaan',
            7 => 'Standar Pembiayaan',
            8 => 'Standar Penilaian',
        ];

        $dokumenAda = DokumenAkreditasi::where('status', 'ada')->pluck('butir_ke')->toArray();

        // 2. Data Penilaian yang sudah diisi oleh Asesor ini
        $penilaianAsesor = PenilaianAkreditasiAsesor::where('asesor_id', $asesor->id)
            ->get()
            ->keyBy('butir_nomor');

        $progressStandar = [];
        $totalTerpenuhiSekolah = 0;
        $totalDinilaiAsesor = 0;
        $totalMemenuhiAsesor = 0;
        $totalSkorAsesor = 0;

        foreach ($pemetaanStandar as $standar => $butirList) {
            $terpenuhi = 0;
            $dinilai = 0;
            $memenuhi = 0;

            foreach ($butirList as $butir) {
                if (($cekData[$butir] ?? false) || in_array($butir, $dokumenAda)) {
                    $terpenuhi++;
                }

                if (isset($penilaianAsesor[$butir])) {
                    $dinilai++;
                    if ($penilaianAsesor[$butir]->status_kelayakan === 'memenuhi') {
                        $memenuhi++;
                    }
                    $totalSkorAsesor += $penilaianAsesor[$butir]->skor ?? 0;
                }
            }

            $total = count($butirList);
            $totalTerpenuhiSekolah += $terpenuhi;
            $totalDinilaiAsesor += $dinilai;
            $totalMemenuhiAsesor += $memenuhi;

            $progressStandar[$standar] = [
                'label' => $labelStandar[$standar],
                'terpenuhi' => $terpenuhi,
                'dinilai' => $dinilai,
                'memenuhi' => $memenuhi,
                'total' => $total,
                'persen' => $total > 0 ? round($terpenuhi / $total * 100) : 0,
                'butir_list' => $butirList,
            ];
        }

        $persenKesiapanSekolah = round(($totalTerpenuhiSekolah / 72) * 100);
        $persenPenilaianAsesor = round(($totalDinilaiAsesor / 72) * 100);
        $rerataSkor = $totalDinilaiAsesor > 0 ? round($totalSkorAsesor / $totalDinilaiAsesor, 1) : 0;

        return view('asesor.dashboard', compact(
            'asesor',
            'progressStandar',
            'labelStandar',
            'pemetaanStandar',
            'totalTerpenuhiSekolah',
            'totalDinilaiAsesor',
            'totalMemenuhiAsesor',
            'persenKesiapanSekolah',
            'persenPenilaianAsesor',
            'rerataSkor',
            'penilaianAsesor',
            'dokumenAda'
        ));
    }
}
