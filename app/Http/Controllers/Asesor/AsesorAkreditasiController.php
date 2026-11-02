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
use App\Models\KurikulumProgram;
use App\Models\MataPelajaran;
use App\Models\MitraKerjasama;
use App\Models\MonevInternal;
use App\Models\Pengguna;
use App\Models\Penghargaan;
use App\Models\PenilaianAkreditasiAsesor;
use App\Models\Murid;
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
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AsesorAkreditasiController extends Controller
{
    private array $labelStandar = [
        1 => 'Standar Kompetensi Lulusan (SKL)',
        2 => 'Standar Isi',
        3 => 'Standar Proses',
        4 => 'Standar Pendidik & Tenaga Kependidikan',
        5 => 'Standar Sarana & Prasarana',
        6 => 'Standar Pengelolaan',
        7 => 'Standar Pembiayaan',
        8 => 'Standar Penilaian Pendidikan',
    ];

    private array $pemetaanStandar = [
        1 => [1, 2],
        2 => [3, 4, 5, 6, 7, 8, 9, 10],
        3 => [11, 12, 13, 14, 15, 16, 17],
        4 => [18, 19, 20, 21, 22, 23],
        5 => [24, 25, 26, 27, 28, 29],
        6 => [30, 31, 32, 33, 34, 35, 36, 37, 38, 39, 40, 41, 42, 43, 44, 45, 46, 47, 48, 49, 50, 51, 52, 53, 54, 55, 56, 57],
        7 => [58, 59, 60, 61, 62],
        8 => [63, 64, 65, 66, 67, 68, 69, 70, 71, 72],
    ];

    private array $judulButir = [
        1 => 'Standar Kompetensi Lulusan (SKL)',
        2 => 'Capaian Pembelajaran (CP) Kurikulum Merdeka Fase A s.d. F',
        3 => 'Jenis & Ragam Program Layanan Pendidikan',
        4 => 'Program Desa / Komunitas Binaan',
        5 => 'Struktur Kurikulum Program',
        6 => 'Acuan Regulasi & Kurikulum Operasional',
        7 => 'Peninjauan & Revisi Kurikulum Berkala',
        8 => 'Beban Belajar (Tatap Muka, Tutorial, Mandiri)',
        9 => 'Proporsi Pembelajaran Teori & Praktik',
        10 => 'Kalender Pendidikan Resmi Lembaga',
        11 => 'Silabus Pembelajaran Setiap Mata Pelajaran',
        12 => 'Rencana Pelaksanaan Pembelajaran (RPP / Modul Ajar)',
        13 => 'Kesesuaian RPP dengan Standar Kompetensi',
        14 => 'Rasio & Pola Rombongan Belajar (Rombel)',
        15 => 'Metode Pembelajaran Interaktif & Kolaboratif',
        16 => 'Rekapitulasi Kehadiran Murid',
        17 => 'Presensi & Kehadiran Pendidik / Tutor',
        18 => 'Kualifikasi Akademik Pendidik (Tutor)',
        19 => 'Sertifikasi Kompetensi & Profesi Tutor',
        20 => 'Pengalaman Mengajar & Rekam Jejak Tutor',
        21 => 'Kualifikasi Tenaga Kependidikan (TU & Operator)',
        22 => 'Riwayat Pelatihan & Diklat Tenaga Kependidikan',
        23 => 'Masa Kerja & Dedikasi Tenaga Kependidikan',
        24 => 'Inventaris Peralatan Media Pembelajaran',
        25 => 'Ketersediaan Modul & Bahan Ajar',
        26 => 'Kecukupan Rasio Bahan Ajar per Murid',
        27 => 'Ketersediaan Peralatan Praktik Belajar, Komputer & Multimedia Kesetaraan',
        28 => 'Ketersediaan & Kondisi Ruangan Belajar',
        29 => 'Status Legalitas & Kepemilikan Lahan / Gedung',
        30 => 'Kualifikasi & Profil Kepala / Pimpinan PKBM',
        31 => 'Riwayat Pelatihan Manajerial Pimpinan',
        32 => 'Pembentukan Forum / Komite Masyarakat',
        33 => 'SK & Notula Rapat Forum Komite',
        34 => 'Perumusan Visi Lembaga',
        35 => 'Perumusan Misi Lembaga',
        36 => 'Perumusan Tujuan Lembaga',
        37 => 'Keselarasan Program Desa Binaan dengan Visi-Misi',
        38 => 'Rencana Strategis (Renstra) Lembaga',
        39 => 'Rencana Kerja Tahunan (RKT)',
        40 => 'Rencana Kerja Jangka Menengah (RKJM 4-5 Tahun)',
        41 => 'Dokumen Identifikasi Kebutuhan Belajar Masyarakat (IKBM)',
        42 => 'Keterkaitan Hasil IKBM dengan Program Layanan',
        43 => 'Partisipasi Masyarakat dalam Penyusunan Program',
        44 => 'Publikasi & Akuntabilitas Informasi Lembaga',
        45 => 'Struktur Organisasi & Tata Kerja Lembaga',
        46 => 'Uraian Tugas Pokok & Fungsi (Tupoksi) Personel',
        47 => 'Dokumen Kemitraan & MoU dengan DUDI / Instansi',
        48 => 'Jadwal & Matriks Pelaksanaan Kegiatan Lembaga',
        49 => 'Pengelompokan Rombel & Pembagian Jadwal Belajar',
        50 => 'Pengaturan Kalender Tahun Ajaran Aktif',
        51 => 'Sistem Monitoring & Evaluasi (MONEV) Internal',
        52 => 'Laporan Hasil MONEV Pembelajaran & Manajemen',
        53 => 'Instrumen & Metodologi MONEV',
        54 => 'Tindak Lanjut & Rekomendasi Hasil MONEV',
        55 => 'Laporan Pertanggungjawaban Keuangan Lembaga',
        56 => 'Kesesuaian Format Laporan Keuangan Standar PNF',
        57 => 'Penyampaian Laporan Keuangan ke Dinas / Yayasan',
        58 => 'Diversifikasi & Legalitas Sumber Dana Lembaga',
        59 => 'Rasio Kemandirian Finansial Lembaga',
        60 => 'Bukti Penerimaan & Pencairan Dana BOSP / Hibah',
        61 => 'Penetapan & Rekam Jejak Bendahara Lembaga',
        62 => 'Buku Kas Umum (BKU), Pembantu Kas & Bank',
        63 => 'Kriteria Ketuntasan Minimal (KKM) Mata Pelajaran',
        64 => 'Pelaksanaan Penilaian Formatif & Sumatif',
        65 => 'Keikutsertaan Murid dalam Asesmen Nasional / UN',
        66 => 'Hasil Kelulusan & Nilai Ujian Nasional / Asesmen',
        67 => 'Penerbitan e-Rapor & Buku Laporan Hasil Belajar',
        68 => 'Dokumen Legalisasi Ijazah & Rekam Jejak Alumni',
        69 => 'Prestasi & Penghargaan Pendidik / Tutor',
        70 => 'Prestasi & Penghargaan Murid',
        71 => 'Prestasi & Penghargaan Tenaga Administrasi',
        72 => 'Penghargaan / Akreditasi Lembaga Tingkat Kota/Nasional',
    ];

    /**
     * Tampilkan daftar butir pada standar tertentu.
     */
    public function standar($standar): View
    {
        $standar = (int) $standar;
        if (! isset($this->pemetaanStandar[$standar])) {
            abort(404, 'Standar tidak ditemukan.');
        }

        $asesor = Auth::user();
        $namaStandar = $this->labelStandar[$standar];
        $butirList = $this->pemetaanStandar[$standar];

        $dokumenRepo = DokumenAkreditasi::where('standar', $standar)
            ->get()
            ->keyBy('butir_ke');

        $penilaianAsesor = PenilaianAkreditasiAsesor::where('asesor_id', $asesor->id)
            ->whereIn('butir_nomor', $butirList)
            ->get()
            ->keyBy('butir_nomor');

        return view('asesor.standar', [
            'standar' => $standar,
            'namaStandar' => $namaStandar,
            'butirList' => $butirList,
            'dokumenRepo' => $dokumenRepo,
            'penilaianAsesor' => $penilaianAsesor,
            'judulButir' => $this->judulButir,
        ]);
    }

    /**
     * Tampilkan lembar verifikasi detail butir spesifik.
     */
    public function tampilButir($butir): View
    {
        $butir = (int) $butir;
        if ($butir < 1 || $butir > 72) {
            abort(404, 'Nomor butir tidak valid.');
        }

        $asesor = Auth::user();

        // Cari standar butir ini
        $nomorStandar = 1;
        foreach ($this->pemetaanStandar as $std => $range) {
            if (in_array($butir, $range)) {
                $nomorStandar = $std;
                break;
            }
        }

        $namaStandar = $this->labelStandar[$nomorStandar];
        $judul = $this->judulButir[$butir] ?? "Butir {$butir}";

        // Dokumen bukti fisik yang diunggah sekolah
        $dokumen = DokumenAkreditasi::where('butir_ke', $butir)->first();

        // Penilaian asesor saat ini
        $penilaian = PenilaianAkreditasiAsesor::where('asesor_id', $asesor->id)
            ->where('butir_nomor', $butir)
            ->first();

        // Data riil sistem terkait butir untuk referensi verifikasi
        $dataTerkait = $this->getDataTerkaitButir($butir);

        return view('asesor.butir', compact(
            'butir',
            'nomorStandar',
            'namaStandar',
            'judul',
            'dokumen',
            'penilaian',
            'dataTerkait'
        ));
    }

    /**
     * Simpan / Perbarui penilaian & catatan verifikasi asesor.
     */
    public function simpanNilai(Request $request, $butir): RedirectResponse
    {
        $butir = (int) $butir;
        $validated = $request->validate([
            'status_kelayakan' => ['required', 'in:memenuhi,belum_memenuhi,perlu_perbaikan'],
            'skor' => ['nullable', 'integer', 'min:0', 'max:100'],
            'catatan_rekomendasi' => ['nullable', 'string'],
        ]);

        $asesor = Auth::user();

        PenilaianAkreditasiAsesor::updateOrCreate(
            ['asesor_id' => $asesor->id, 'butir_nomor' => $butir],
            $validated
        );

        return back()->with('sukses', "Penilaian Butir {$butir} berhasil disimpan.");
    }

    /**
     * Halaman Ringkasan Laporan & Berita Acara Asesmen.
     */
    public function laporan(): View
    {
        $asesor = Auth::user();
        $penilaian = PenilaianAkreditasiAsesor::where('asesor_id', $asesor->id)
            ->get()
            ->keyBy('butir_nomor');

        $dokumenRepo = DokumenAkreditasi::get()->keyBy('butir_ke');

        $ringkasan = [];
        $totalSkor = 0;
        $totalDinilai = $penilaian->count();

        foreach ($this->pemetaanStandar as $std => $butirList) {
            $memenuhi = 0;
            $belum = 0;
            $perlu = 0;
            $skorStd = 0;
            $countStd = 0;

            foreach ($butirList as $b) {
                if (isset($penilaian[$b])) {
                    $status = $penilaian[$b]->status_kelayakan;
                    if ($status === 'memenuhi') {
                        $memenuhi++;
                    } elseif ($status === 'belum_memenuhi') {
                        $belum++;
                    } elseif ($status === 'perlu_perbaikan') {
                        $perlu++;
                    }

                    if ($penilaian[$b]->skor !== null) {
                        $skorStd += $penilaian[$b]->skor;
                        $totalSkor += $penilaian[$b]->skor;
                        $countStd++;
                    }
                }
            }

            $ringkasan[$std] = [
                'nama' => $this->labelStandar[$std],
                'total' => count($butirList),
                'dinilai' => $memenuhi + $belum + $perlu,
                'memenuhi' => $memenuhi,
                'belum' => $belum,
                'perlu' => $perlu,
                'rerata' => $countStd > 0 ? round($skorStd / $countStd, 1) : 0,
            ];
        }

        $rerataTotal = $totalDinilai > 0 ? round($totalSkor / $totalDinilai, 1) : 0;

        return view('asesor.laporan', compact(
            'asesor',
            'ringkasan',
            'penilaian',
            'dokumenRepo',
            'rerataTotal',
            'totalDinilai'
        ) + [
            'pemetaanStandar' => $this->pemetaanStandar,
            'judulButir' => $this->judulButir,
            'labelStandar' => $this->labelStandar,
        ]);
    }

    /**
     * Cetak Berita Acara & Lembar Hasil Asesmen A4.
     */
    public function cetakLaporan(): View
    {
        $asesor = Auth::user();
        $penilaian = PenilaianAkreditasiAsesor::where('asesor_id', $asesor->id)
            ->get()
            ->keyBy('butir_nomor');

        $dokumenRepo = DokumenAkreditasi::get()->keyBy('butir_ke');

        return view('asesor.cetak_laporan', compact(
            'asesor',
            'penilaian',
            'dokumenRepo'
        ) + [
            'pemetaanStandar' => $this->pemetaanStandar,
            'judulButir' => $this->judulButir,
            'labelStandar' => $this->labelStandar,
        ]);
    }

    /**
     * Ambil ringkasan data riil sistem yang relevan untuk butir tertentu.
     */
    private function getDataTerkaitButir(int $butir): array
    {
        return match ($butir) {
            1, 2 => ['program' => ProgramPendidikan::all()],
            3 => ['program_count' => ProgramPendidikan::count(), 'program' => ProgramPendidikan::all()],
            4 => ['desa_binaan' => DesaBinaan::all()],
            5, 6, 7, 8, 9 => ['kurikulum' => KurikulumProgram::with('program')->get()],
            10 => ['kalender' => KalenderPendidikan::with('tahunAjaran')->get()],
            11 => ['silabus_count' => Silabus::count(), 'silabus' => Silabus::with('mataPelajaran')->take(10)->get()],
            12, 13, 15 => ['rpp_count' => RencanaPembelajaran::count(), 'rpp' => RencanaPembelajaran::with(['mataPelajaran', 'tutor'])->take(10)->get()],
            14, 49 => ['rombel' => Rombel::with('tutor')->get()],
            16 => [
                'total_rapor_terdata' => RaporAkademik::count(),
                'rapor_dengan_presensi_terisi' => RaporAkademik::where('hadir', '>', 0)->count(),
                'rata_rata_kehadiran_murid' => ($rata = RaporAkademik::whereRaw('(hadir + sakit + izin + alpa) > 0')->selectRaw('AVG(hadir * 100.0 / (hadir + sakit + izin + alpa)) as avg_hadir')->value('avg_hadir')) ? round((float) $rata, 1).'%' : '0%',
                'status_standar_ban_pdm' => (($rata ?? 0) >= 85) ? 'Memenuhi Standar Unggul (>= 85%)' : ((($rata ?? 0) >= 70) ? 'Memenuhi Standar Baik (70% - 84%)' : 'Perlu Peningkatan (< 70%)'),
            ],
            17 => ['presensi_tutor_count' => PresensiPendidik::count()],
            18, 19, 20 => ['tutor' => Pengguna::where('peran', 'tutor')->get()],
            21, 22, 23 => ['tendik' => Pengguna::whereIn('peran', ['admin', 'kepala_sekolah'])->get()],
            24, 27 => ['alat' => InventarisPeralatan::all()],
            25, 26 => ['bahan_ajar' => BahanAjar::all()],
            28, 29 => ['ruangan' => Ruangan::all()],
            30, 31 => ['pimpinan' => ProfilPimpinan::first()],
            32, 33 => ['forum' => ForumMasyarakat::all()],
            34, 35, 36 => [
                'visi' => setting('visi'),
                'misi' => setting('misi'),
                'tujuan' => setting('tujuan_lembaga'),
            ],
            38, 39, 40 => ['rencana_kerja' => RencanaKerja::all()],
            41, 42, 43 => ['ikbm' => IdentifikasiKebutuhanBelajar::all()],
            45, 46 => ['struktur' => StrukturOrganisasi::all()],
            47 => ['mitra' => MitraKerjasama::all()],
            48 => ['jadwal' => JadwalKegiatan::all()],
            50 => ['tahun_ajaran' => TahunAjaran::all()],
            51, 52, 53, 54 => ['monev' => MonevInternal::all()],
            55, 56, 57 => [
                'laporan_keuangan' => AkunKeuangan::whereIn('kategori', ['pendapatan', 'beban'])->get(),
                'bosp_bundel' => BospBundelTahunan::all(),
            ],
            58, 59, 60 => [
                'sumber_dana' => SumberDana::all(),
                'akun_pendapatan' => AkunKeuangan::where('kategori', 'pendapatan')->get(),
                'lampiran_rkas' => BospLampiranPdf::where('kategori_lampiran', 'rkas')->get(),
            ],
            61 => ['bendahara' => Pengguna::whereIn('peran', ['admin', 'kepala_sekolah'])->get()],
            62 => [
                'kas_utama' => AkunKeuangan::where('kode_akun', '1101')->first() ?? AkunKeuangan::where('kategori', 'aset')->first(),
                'jurnal_terbaru' => JurnalTransaksi::with('detail.akun')->latest('tanggal')->latest('id')->take(10)->get(),
            ],
            63, 64 => ['mapel' => MataPelajaran::all()],
            65, 66 => ['ujian_nasional' => KeikutsertaanUjianNasional::all()],
            67 => ['rapor_count' => RaporAkademik::count()],
            68 => ['lulusan_count' => Murid::where(fn ($q) => $q->where('status_murid', 'lulus')->orWhere('status_siswa', 'lulus'))->count()],
            69, 70, 71, 72 => ['penghargaan' => Penghargaan::all()],
            default => []
        };
    }
}
