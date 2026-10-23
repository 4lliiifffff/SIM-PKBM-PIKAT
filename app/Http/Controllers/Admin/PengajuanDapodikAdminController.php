<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAudit;
use App\Models\PengajuanDapodik;
use App\Models\PengaturanSitus;
use App\Models\PesertaDidik;
use App\Models\Rombel;
use App\Models\TahunAjaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PengajuanDapodikAdminController extends Controller
{
    /**
     * Menampilkan dashboard monitoring kelengkapan & status Dapodik kesiswaan PKBM.
     */
    public function index(Request $request): View
    {
        $query = PesertaDidik::with(['rombel'])->where('status_siswa', 'aktif');

        // Filter Program Pendidikan
        if ($request->filled('program')) {
            $query->where('program_pendidikan', $request->program);
        }

        // Filter Status Kelengkapan Dapodik
        if ($request->filled('status_dapodik')) {
            $status = $request->status_dapodik;
            if ($status === 'belum_nisn') {
                $query->where(function ($q) {
                    $q->whereNull('nisn')->orWhere('nisn', '');
                });
            } elseif ($status === 'sudah_nisn') {
                $query->whereNotNull('nisn')->where('nisn', '!=', '');
            } elseif ($status === 'pindahan') {
                $query->whereNotNull('pindahan_dari_sekolah')->where('pindahan_dari_sekolah', '!=', '');
            } elseif ($status === 'terkonfirmasi') {
                $query->where('status_konfirmasi_dapodik', 'terkonfirmasi');
            } elseif ($status === 'belum_konfirmasi') {
                $query->where('status_konfirmasi_dapodik', 'belum_dikonfirmasi');
            }
        }

        // Pencarian Kata Kunci
        if ($request->filled('q')) {
            $cari = trim((string)$request->q);
            $query->where(function ($q) use ($cari) {
                $q->where('nama_lengkap', 'like', "%{$cari}%")
                  ->orWhere('nomor_induk', 'like', "%{$cari}%")
                  ->orWhere('nisn', 'like', "%{$cari}%")
                  ->orWhere('nik', 'like', "%{$cari}%")
                  ->orWhere('nomor_register', 'like', "%{$cari}%")
                  ->orWhere('diterima_di_kelompok', 'like', "%{$cari}%");
            });
        }

        // Urutan: Prioritaskan siswa yang belum punya NISN atau belum dikonfirmasi agar mudah dipantau
        $daftarSiswa = $query->orderByRaw("CASE WHEN (nisn IS NULL OR nisn = '') THEN 0 ELSE 1 END")
            ->orderBy('nama_lengkap')
            ->paginate(15)
            ->withQueryString();

        // Ringkasan Statistik Riil Monitoring Dapodik
        $baseQuery = PesertaDidik::where('status_siswa', 'aktif');
        $statistik = [
            'total_siswa'     => (clone $baseQuery)->count(),
            'belum_nisn'      => (clone $baseQuery)->where(fn($q) => $q->whereNull('nisn')->orWhere('nisn', ''))->count(),
            'sudah_nisn'      => (clone $baseQuery)->whereNotNull('nisn')->where('nisn', '!=', '')->count(),
            'pindahan'        => (clone $baseQuery)->whereNotNull('pindahan_dari_sekolah')->where('pindahan_dari_sekolah', '!=', '')->count(),
            'terkonfirmasi'   => (clone $baseQuery)->where('status_konfirmasi_dapodik', 'terkonfirmasi')->count(),
            'belum_konfirmasi'=> (clone $baseQuery)->where('status_konfirmasi_dapodik', 'belum_dikonfirmasi')->count(),
        ];

        return view('admin.pengajuan_dapodik.index', [
            'daftarSiswa'       => $daftarSiswa,
            'statistik'         => $statistik,
            'kategoriList'      => PengajuanDapodik::DAFTAR_JENIS_PENGAJUAN,
            'filterProgram'     => $request->program,
            'filterStatusDapodik' => $request->status_dapodik,
            'pencarian'         => $request->q,
        ]);
    }

    /**
     * Konfirmasi sah Dapodik begitu perbaikan atau penyesuaian telah disahkan Dinas Pendidikan.
     */
    public function konfirmasiSah(Request $request, PesertaDidik $siswa): RedirectResponse
    {
        $request->validate([
            'nomor_konfirmasi_dapodik' => ['required', 'string', 'max:150'],
            'tanggal_konfirmasi_sah'   => ['required', 'date'],
            'catatan_verifikasi'       => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            DB::beginTransaction();

            $dataLama = $siswa->toArray();

            $siswa->update([
                'status_konfirmasi_dapodik'      => 'terkonfirmasi',
                'nomor_surat_konfirmasi_dapodik' => $request->nomor_konfirmasi_dapodik,
                'tanggal_konfirmasi_dapodik'     => $request->tanggal_konfirmasi_sah,
                'catatan_konfirmasi_dapodik'     => $request->catatan_verifikasi ?: 'Terkonfirmasi dan disahkan pada SP Dapodik pusat.',
            ]);

            LogAudit::catat(
                tindakan: 'konfirmasi_sah_dapodik_siswa',
                modul: 'buku_induk',
                targetId: $siswa->id,
                lama: $dataLama,
                baru: $siswa->toArray()
            );

            DB::commit();

            return redirect()->route('admin.pengajuan_dapodik.index')
                ->with('sukses', "Status Dapodik untuk warga belajar '{$siswa->nama_lengkap}' berhasil disahkan.");
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal mengonfirmasi status Dapodik: ' . $e->getMessage());
        }
    }

    /**
     * Cetak Surat Pengantar format resmi A4 PKBM Pintar Berbakat ke Disdik Kota Bandung untuk siswa terpilih.
     */
    public function cetakSuratPengantar(PesertaDidik $siswa, Request $request): View
    {
        $siswa->load(['rombel.tahunAjaran']);

        $kategoriId = (int)$request->query('kategori', (!$siswa->nisn ? 1 : ($siswa->pindahan_dari_sekolah ? 4 : 3)));
        $kategoriMap = PengajuanDapodik::DAFTAR_JENIS_PENGAJUAN;
        
        $kategoriLabel = 'Approval Peserta Didik Baru dalam Antrian SP Dapodik';
        foreach ($kategoriMap as $kKey => $kVal) {
            if (($kVal['id_kategori'] ?? 0) === $kategoriId) {
                $kategoriLabel = $kVal['label'];
                break;
            }
        }

        $pengaturan = [
            'nama_lembaga'      => PengaturanSitus::ambil('nama_sekolah', 'PKBM PINTAR BERBAKAT'),
            'npsn'              => PengaturanSitus::ambil('npsn', 'P9997451'),
            'ijin_operasional'  => PengaturanSitus::ambil('ijin_operasional', '421.9/015/DISDIK-PNFI/2020'),
            'status_akreditasi' => PengaturanSitus::ambil('status_akreditasi', 'Terakreditasi B (BAN-PDM)'),
            'alamat'            => PengaturanSitus::ambil('site_address', 'Jl. Raya Pendidikan No. 45, Kota Bandung, Jawa Barat'),
            'telepon'           => PengaturanSitus::ambil('site_phone', '0812-3456-7890'),
            'email'             => PengaturanSitus::ambil('site_email', 'pkbmpikat@gmail.com'),
            'kepala_sekolah'    => PengaturanSitus::ambil('nama_kepala_sekolah', 'H. Muhammad Ali, M.Pd.'),
            'nip_kepala'        => PengaturanSitus::ambil('nip_kepala_sekolah', '197508152000031002'),
        ];

        return view('admin.pengajuan_dapodik.cetak_surat_pengantar', [
            'siswa'          => $siswa,
            'kategoriId'     => $kategoriId,
            'kategoriLabel'  => $kategoriLabel,
            'pengaturan'     => $pengaturan,
        ]);
    }
}
