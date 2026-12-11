<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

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
use App\Models\JurnalDetail;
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
use App\Models\PendaftaranPmb;
use App\Models\Pengguna;
use App\Models\Penghargaan;
use App\Models\PesanMasuk;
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
use App\Services\Keuangan\LayananRingkasanKeuangan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class DashboardAdminController extends Controller
{
    public function __invoke(): View
    {
        try {
            $tahunIni = (int) date('Y');

            // ── 1. STATISTIK KUNCI ───────────────────────────────────────────
            $totalMurid = Murid::count();
            $totalTutor = Pengguna::where('peran', 'tutor')->count();
            $totalProgram = ProgramPendidikan::where('is_aktif', true)->count();
            $pesanBelumDibaca = PesanMasuk::where('status', 'belum_dibalas')->count();
            $pmbBaru = PendaftaranPmb::whereIn('status', ['baru', 'menunggu'])->count();
            $totalPenghargaan = Penghargaan::count();
            $totalRuangan = Ruangan::count();
            $totalAlat = InventarisPeralatan::sum('jumlah');

            // ── 1B. KEUANGAN TERPADU (SSOT Kas & Bank 1101-1104 + Tren Bulanan) ──
            $ringkasanKeuangan = app(LayananRingkasanKeuangan::class)->ringkasanEksekutif($tahunIni);
            $kasMasukTahunIni = (int) round((float) $ringkasanKeuangan['kas_masuk_tahun_ini']);
            $kasKeluarTahunIni = (int) round((float) $ringkasanKeuangan['kas_keluar_tahun_ini']);
            $saldoKas = (int) round((float) $ringkasanKeuangan['saldo_kas_bank']);

            // ── 2. KALKULASI KEPATUHAN 8 STANDAR NASIONAL PENDIDIKAN (SSOT) ────
            // Langsung menggunakan hasil terpusat dari AkreditasiAdminController agar 100% identik
            // dengan halaman Akreditasi Admin dan Portal Eksekutif Kepala Sekolah.
            $akreditasiCtrl = app(\App\Http\Controllers\Admin\AkreditasiAdminController::class);
            $statusAkreditasi = $akreditasiCtrl->hitungStatusAkreditasi();
            $progressStandar = $statusAkreditasi['progressStandar'];

            $standarMeta = [
                1 => [
                    'kode' => 'SKL',
                    'nama' => '1. Kompetensi Lulusan (SKL)',
                    'deskripsi' => 'Capaian profil lulusan, kompetensi terapan, & standar kelulusan program',
                    'url' => route('admin.akreditasi.kurikulum.index', ['tab' => 'skl']),
                ],
                2 => [
                    'kode' => 'Isi',
                    'nama' => '2. Isi & Kurikulum',
                    'deskripsi' => 'Struktur kurikulum nasional, regulasi acuan, jam belajar, & desa binaan',
                    'url' => route('admin.akreditasi.kurikulum.index', ['tab' => 'kurikulum']),
                ],
                3 => [
                    'kode' => 'Proses',
                    'nama' => '3. Proses Pembelajaran',
                    'deskripsi' => 'Silabus terstruktur, modul ajar/RPP, kalender akademik, & presensi belajar',
                    'url' => route('admin.akreditasi.kurikulum.index', ['tab' => 'rpp']),
                ],
                4 => [
                    'kode' => 'PTK',
                    'nama' => '4. Pendidik & Tenaga Kependidikan',
                    'deskripsi' => 'Kualifikasi akademik tutor S1/S2, sertifikat pendidik, & riwayat diklat',
                    'url' => route('admin.akreditasi.profil_pimpinan'),
                ],
                5 => [
                    'kode' => 'Sarpras',
                    'nama' => '5. Sarana & Prasarana',
                    'deskripsi' => 'Ruang teori, lab komputer, peralatan praktik belajar, TBM, & legalitas gedung (SHM)',
                    'url' => route('admin.akreditasi.sarpras.index'),
                ],
                6 => [
                    'kode' => 'Pengelolaan',
                    'nama' => '6. Pengelolaan Lembaga',
                    'deskripsi' => 'Struktur organisasi, RKT & Renstra, forum masyarakat, MoU mitra, monev, & LPJ BOSP',
                    'url' => route('admin.akreditasi.pengelolaan.index'),
                ],
                7 => [
                    'kode' => 'Pembiayaan',
                    'nama' => '7. Pembiayaan & Keuangan',
                    'deskripsi' => 'Sumber dana (BOSP/APBD/Swadana), RKAS, bendahara, & buku kas umum terintegrasi',
                    'url' => route('admin.keuangan.index'),
                ],
                8 => [
                    'kode' => 'Penilaian',
                    'nama' => '8. Penilaian & Penjaminan Mutu',
                    'deskripsi' => 'Penilaian formatif/sumatif, e-Rapor, prestasi lembaga/murid, & kelulusan UPK/ANBK',
                    'url' => route('admin.buku_induk.index'),
                ],
            ];

            $standarLabels = [];
            $standarValues = [];
            $standarBreakdown = [];

            foreach ($standarMeta as $nomorStandar => $meta) {
                $stData = $progressStandar[$nomorStandar] ?? ['terpenuhi' => 0, 'total' => 1, 'persen' => 0];
                $terpenuhi = (int) $stData['terpenuhi'];
                $totalIndikator = (int) $stData['total'];
                $persen = (int) round((float) $stData['persen']);

                $standarLabels[] = $meta['kode'];
                $standarValues[] = $persen;

                $standarBreakdown[] = [
                    'kode' => $meta['kode'],
                    'nama' => $meta['nama'],
                    'deskripsi' => $meta['deskripsi'],
                    'persen' => $persen,
                    'terpenuhi' => $terpenuhi,
                    'total' => $totalIndikator,
                    'status' => $persen >= 90 ? 'Unggul (A)' : ($persen >= 75 ? 'Baik (B)' : 'Perlu Kelengkapan'),
                    'badgeClass' => $persen >= 90 ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($persen >= 75 ? 'bg-blue-50 text-blue-700 border-blue-200' : 'bg-amber-50 text-amber-700 border-amber-200'),
                    'url' => $meta['url'],
                ];
            }

            $totalTerpenuhi = (int) $statusAkreditasi['totalTerpenuhi'];
            $totalButirAkreditasi = max(1, (int) $statusAkreditasi['totalButir']);
            $persentaseAkreditasiTotal = round(($totalTerpenuhi / $totalButirAkreditasi) * 100, 1);

            // ── 3. DATA CHART DISTRIBUSI MURID PER PROGRAM ───────────────────
            $programList = ProgramPendidikan::where('is_aktif', true)->orderBy('urutan')->get();
            $semuaMuridCounts = Murid::selectRaw('program_pendidikan, count(*) as total')
                ->groupBy('program_pendidikan')
                ->pluck('total', 'program_pendidikan');
            $chartProgramLabels = [];
            $chartProgramData = [];
            foreach ($programList as $prog) {
                $chartProgramLabels[] = $prog->nama;
                $count = 0;
                foreach ($semuaMuridCounts as $progName => $total) {
                    if (str_contains(strtolower((string) $progName), strtolower($prog->nama)) ||
                        ($prog->kode_program && str_contains(strtolower((string) $progName), strtolower($prog->kode_program)))) {
                        $count += (int) $total;
                    }
                }

                $chartProgramData[] = (int) $count;
            }

            // ── 4. DATA CHART TREN KEUANGAN BULANAN (12 BULAN DARI SSOT) ─────
            $kasMasukBulanan = $ringkasanKeuangan['kas_masuk_bulanan'];
            $kasKeluarBulanan = $ringkasanKeuangan['kas_keluar_bulanan'];

            // ── 5. REKOMENDASI PENGAMBILAN KEPUTUSAN (EXECUTIVE ACTION MATRIX) ──
            $rekomendasiKeputusan = [];

            if ($pmbBaru > 0) {
                $rekomendasiKeputusan[] = [
                    'kategori' => 'Penerimaan Murid (PMB)',
                    'prioritas' => 'Tinggi',
                    'badge' => 'bg-rose-50 text-rose-700 border-rose-200',
                    'judul' => "{$pmbBaru} Berkas Pendaftaran Murid Baru Menunggu Verifikasi",
                    'rekomendasi' => 'Segera lakukan validasi berkas identitas (KK/KTP) dan penempatan rombel belajar agar calon murid dapat langsung diproses ke Dapodikmas.',
                    'url' => route('admin.pmb.index'),
                    'cta' => 'Verifikasi Sekarang →',
                ];
            }

            if ($persentaseAkreditasiTotal >= 90) {
                $rekomendasiKeputusan[] = [
                    'kategori' => 'Kesiapan Akreditasi SNP',
                    'prioritas' => 'Strategis',
                    'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                    'judul' => "Kesiapan Akreditasi Mencapai {$persentaseAkreditasiTotal}% (Predikat Unggul)",
                    'rekomendasi' => 'Seluruh 8 Standar Nasional Pendidikan berada dalam kesiapan prima. Lembaga siap mengajukan reakreditasi BAN-PDM secara mandiri.',
                    'url' => route('admin.akreditasi.dashboard'),
                    'cta' => 'Lihat Audit 8 Standar →',
                ];
            } else {
                $rekomendasiKeputusan[] = [
                    'kategori' => 'Kesiapan Akreditasi SNP',
                    'prioritas' => 'Penting',
                    'badge' => 'bg-amber-50 text-amber-700 border-amber-200',
                    'judul' => 'Penyempurnaan Bukti Fisik Akreditasi Diperlukan',
                    'rekomendasi' => 'Lengkapi unggahan SK pimpinan, laporan monev, dan modul ajar untuk mencapai skor kelayakan akreditasi 100%.',
                    'url' => route('admin.akreditasi.dashboard'),
                    'cta' => 'Lengkapi Dokumen →',
                ];
            }

            $rekomendasiKeputusan[] = [
                'kategori' => 'Tata Kelola Keuangan & BOP',
                'prioritas' => 'Rutin',
                'badge' => 'bg-blue-50 text-blue-700 border-blue-200',
                'judul' => 'Pemantauan Arus Kas & Saldo Operasional',
                'rekomendasi' => 'Saldo kas lembaga tercatat Rp '.number_format($saldoKas, 0, ',', '.').'. Pastikan pencatatan belanja honorarium dan pengadaan sarpras tercatat tertib untuk penyusunan LPJ.',
                'url' => route('admin.keuangan.index'),
                'cta' => 'Buka Buku Besar →',
            ];

            // ── 6. DAFTAR FEED / AKTIVITAS TERBARU ───────────────────────────
            $pesanTerbaru = PesanMasuk::latest()->take(5)->get();

            $agendaMendatang = KalenderPendidikan::where('tanggal_selesai', '>=', now()->toDateString())
                ->orWhere('tanggal_mulai', '>=', now()->toDateString())
                ->orderBy('tanggal_mulai')
                ->take(5)
                ->get();

            if ($agendaMendatang->isEmpty()) {
                $agendaMendatang = KalenderPendidikan::orderBy('tanggal_mulai', 'desc')
                    ->take(5)
                    ->get();
            }

            $transaksiTerbaru = JurnalTransaksi::with(['detail.akun', 'pembuat'])
                ->latest('tanggal')
                ->latest('id')
                ->take(5)
                ->get();

            $statistik = [
                'total_murid' => $totalMurid,
                'total_siswa' => $totalMurid,
                'total_tutor' => $totalTutor,
                'total_program' => $totalProgram,
                'pesan_belum_dibaca' => $pesanBelumDibaca,
                'pmb_baru' => $pmbBaru,
                'total_penghargaan' => $totalPenghargaan,
                'total_ruangan' => $totalRuangan,
                'total_alat' => $totalAlat,
                'kas_masuk' => $kasMasukTahunIni,
                'kas_keluar' => $kasKeluarTahunIni,
                'saldo_kas' => $saldoKas,
                'akreditasi_persen' => $persentaseAkreditasiTotal,
                'butir_terpenuhi' => $totalTerpenuhi,
                'predikat_akreditasi' => $persentaseAkreditasiTotal >= 90 ? 'Unggul (A)' : ($persentaseAkreditasiTotal >= 75 ? 'Baik (B)' : 'Cukup'),
            ];

            return view('admin.dashboard', compact(
                'statistik',
                'standarLabels',
                'standarValues',
                'standarBreakdown',
                'rekomendasiKeputusan',
                'chartProgramLabels',
                'chartProgramData',
                'kasMasukBulanan',
                'kasKeluarBulanan',
                'pesanTerbaru',
                'agendaMendatang',
                'transaksiTerbaru'
            ));
        } catch (\Throwable $e) {
            Log::error('DashboardAdminController error: '.$e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            $statistik = [
                'total_murid' => 0,
                'total_siswa' => 0,
                'total_tutor' => 0,
                'total_program' => 0,
                'pesan_belum_dibaca' => 0,
                'pmb_baru' => 0,
                'total_penghargaan' => 0,
                'total_ruangan' => 0,
                'total_alat' => 0,
                'kas_masuk' => 0,
                'kas_keluar' => 0,
                'saldo_kas' => 0,
                'akreditasi_persen' => 0,
                'butir_terpenuhi' => 0,
                'predikat_akreditasi' => 'Dalam Proses',
            ];

            return view('admin.dashboard', [
                'statistik' => $statistik,
                'standarLabels' => ['SKL', 'Isi', 'Proses', 'PTK', 'Sarpras', 'Pengelolaan', 'Pembiayaan', 'Penilaian'],
                'standarValues' => [0, 0, 0, 0, 0, 0, 0, 0],
                'standarBreakdown' => [],
                'rekomendasiKeputusan' => [],
                'chartProgramLabels' => ['Paket A (Setara SD)', 'Paket B (Setara SMP)', 'Paket C (Setara SMA)'],
                'chartProgramData' => [0, 0, 0],
                'kasMasukBulanan' => array_fill(1, 12, 0),
                'kasKeluarBulanan' => array_fill(1, 12, 0),
                'pesanTerbaru' => collect(),
                'agendaMendatang' => collect(),
                'transaksiTerbaru' => collect(),
            ]);
        }
    }
}
