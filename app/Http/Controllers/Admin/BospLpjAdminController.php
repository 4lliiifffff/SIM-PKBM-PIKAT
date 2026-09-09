<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BospArsipTahunan;
use App\Models\BospBerkasLegalitas;
use App\Models\BospLpj;
use App\Models\BospRkas;
use App\Models\BospTransaksi;
use App\Models\Pengguna;
use App\Models\PesertaDidik;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use ZipArchive;

class BospLpjAdminController extends Controller
{
    public function index(Request $request): View
    {
        $tahun = (int) ($request->query('tahun', date('Y')));
        $tahap = (string) ($request->query('tahap', 'tahap_1'));

        // Ambil atau buat draf LPJ aktif untuk filter tahun & tahap
        $lpj = BospLpj::firstOrCreate(
            ['tahun_anggaran' => $tahun, 'tahap' => $tahap],
            [
                'judul_laporan'          => 'Laporan Pertanggungjawaban Penggunaan BOP Kesetaraan Tahun ' . $tahun,
                'nomor_surat_pengantar'  => '421.9/' . str_pad((string) rand(10, 99), 3, '0', STR_PAD_LEFT) . '/PKBM-PB/' . date('Y'),
                'nomor_sptjm'            => 'SPTJM-BOP/' . $tahun . '/' . strtoupper(str_replace('_', '-', $tahap)),
                'tanggal_pengesahan'     => now()->toDateString(),
                'pagu_anggaran'          => 65000000,
                'total_realisasi'        => 0,
                'sisa_anggaran'          => 65000000,
                'latar_belakang'         => 'Pendidikan nonformal kesetaraan Program Paket A, Paket B, dan Paket C PKBM Pintar Berbakat diselenggarakan guna memberikan akses pendidikan bermutu dan inklusif bagi seluruh lapisan masyarakat yang belum menyelesaikan pendidikan dasar dan menengah. Bantuan Operasional Satuan Pendidikan (BOSP) Kesetaraan tahun 2026 merupakan stimulus esensial dalam pembiayaan operasional pembelajaran, peningkatan kompetensi tutor, pengadaan bahan ajar kurikulum merdeka, serta penyediaan sarana evaluasi berbasis digital.',
                'maksud_tujuan'          => "1. Menjamin kelancaran dan mutu proses belajar mengajar kesetaraan Paket A, B, dan C.\n2. Menyediakan modul pembelajaran kontekstual dan bahan ajar vokasi yang memadai.\n3. Membiayai langganan daya dan jasa internet untuk asesmen berbasis komputer.\n4. Memberikan dukungan operasional dan honorarium bagi para tutor kesetaraan.\n5. Mewujudkan akuntabilitas dan transparansi tata kelola pembiayaan BOSP.",
                'ruang_lingkup'          => "1. Pelaksanaan Kegiatan Belajar Mengajar & Evaluasi Asesmen.\n2. Pengadaan Buku Teks, Modul Kurikulum Merdeka & Bahan Praktik Vokasi.\n3. Langganan Daya, Jasa Listrik & Internet Lab Komputer.\n4. Pemeliharaan Ringan Sarana Pembelajaran & Sanitasi.\n5. Honorarium Tenaga Pendidik (Tutor Kesetaraan).",
                'kesimpulan_penutup'     => 'Demikian Laporan Pertanggungjawaban (LPJ) Penggunaan Dana BOP Kesetaraan ini disusun dengan sebenarnya sebagai wujud akuntabilitas dan transparansi pelaksanaan program. Seluruh dokumen bukti pengeluaran, pembukuan kas, serta arsip pendukung tersimpan secara aman dan tertib di satuan pendidikan.',
                'nama_kepala'            => (string) setting('nama_pimpinan', 'Drs. H. Ahmad Sudrajat, M.Pd.'),
                'nip_nik_kepala'         => (string) setting('nip_pimpinan', '19750814 200501 1 004'),
                'nama_bendahara'         => 'Siti Rahmawati, S.E.',
                'nip_nik_bendahara'      => '3171015609870003',
                'tim_pelaksana'          => [
                    ['jabatan' => 'Penanggung Jawab', 'nama' => (string) setting('nama_pimpinan', 'Drs. H. Ahmad Sudrajat, M.Pd.')],
                    ['jabatan' => 'Bendahara BOSP', 'nama' => 'Siti Rahmawati, S.E.'],
                    ['jabatan' => 'Koordinator Kurikulum & Pembelajaran', 'nama' => 'Rahmat Hidayat, S.Kom.'],
                    ['jabatan' => 'Koordinator Sarpras & IT', 'nama' => 'Budi Prasetyo, S.Pd.'],
                ],
                'status'                 => 'draf',
            ]
        );

        // Rekapitulasi Multi-Buku
        $semuaTransaksi = $lpj->transaksi()->get();
        $rkasList       = BospRkas::where('tahun_anggaran', $tahun)->where('tahap', $tahap)->get();
        $berkasLegalitas= BospBerkasLegalitas::latest()->get();

        // Data Arsip Scan Tahunan
        $arsipTahunan = BospArsipTahunan::with('pengunggah')->where('tahun_anggaran', $tahun)->latest()->get();
        $kategoriArsip = BospArsipTahunan::KATEGORI_ARSIP;
        
        $totalKategoriWajib = collect($kategoriArsip)->where('wajib', true)->count();
        $kategoriTerisiWajib = $arsipTahunan->whereIn('kategori_dokumen', array_keys(array_filter($kategoriArsip, fn ($k) => $k['wajib'])))->unique('kategori_dokumen')->count();
        $persenKelengkapanArsip = $totalKategoriWajib > 0 ? round(($kategoriTerisiWajib / $totalKategoriWajib) * 100) : 0;

        // Hitung Saldo & Rekapitulasi Realisasi
        $totalMasuk  = $semuaTransaksi->where('jenis_arus', 'masuk')->sum('nominal');
        $totalKeluar = $semuaTransaksi->where('jenis_arus', 'keluar')->sum('nominal');
        $saldoAkhir  = $totalMasuk - $totalKeluar;

        // Buku Kas Tunai & Buku Bank
        $transaksiBank  = $semuaTransaksi->where('metode_pembayaran', 'bank');
        $transaksiTunai = $semuaTransaksi->where('metode_pembayaran', 'tunai');

        // Buku Pajak
        $transaksiPajak = $semuaTransaksi->filter(fn ($t) => $t->kena_pajak || $t->nominal_pajak > 0);
        $totalPajakDipungut = $transaksiPajak->sum('nominal_pajak');
        $totalPajakDisetor  = $transaksiPajak->whereNotNull('tanggal_setor_pajak')->sum('nominal_pajak');

        // Buku Rincian Objek Belanja per Komponen BOSP
        $rekapPerKomponen = $semuaTransaksi->where('jenis_arus', 'keluar')->groupBy('komponen_bosp')->map(function ($items) {
            return [
                'total'  => $items->sum('nominal'),
                'jumlah' => $items->count(),
            ];
        });

        // Rekap Siswa & Guru
        $dataSiswa = PesertaDidik::where('status_siswa', 'aktif')
            ->whereIn('program_pendidikan', ['Paket A', 'Paket B', 'Paket C'])
            ->orderBy('program_pendidikan')
            ->orderBy('nama_lengkap')
            ->get();

        $dataGuru = Pengguna::whereIn('peran', ['tutor', 'admin'])->orderBy('nama')->get();

        return view('admin.bosp.index', compact(
            'lpj', 'semuaTransaksi', 'rkasList', 'berkasLegalitas',
            'arsipTahunan', 'kategoriArsip', 'totalKategoriWajib', 'kategoriTerisiWajib', 'persenKelengkapanArsip',
            'totalMasuk', 'totalKeluar', 'saldoAkhir',
            'transaksiBank', 'transaksiTunai', 'transaksiPajak',
            'totalPajakDipungut', 'totalPajakDisetor', 'rekapPerKomponen',
            'dataSiswa', 'dataGuru', 'tahun', 'tahap'
        ));
    }

    public function updateLpj(Request $request, BospLpj $lpj): RedirectResponse
    {
        $validated = $request->validate([
            'judul_laporan'         => ['required', 'string', 'max:255'],
            'nomor_surat_pengantar' => ['nullable', 'string', 'max:100'],
            'nomor_sptjm'           => ['nullable', 'string', 'max:100'],
            'tanggal_pengesahan'    => ['required', 'date'],
            'pagu_anggaran'         => ['required', 'integer', 'min:0'],
            'nama_kepala'           => ['required', 'string', 'max:255'],
            'nip_nik_kepala'        => ['nullable', 'string', 'max:100'],
            'nama_bendahara'        => ['required', 'string', 'max:255'],
            'nip_nik_bendahara'     => ['nullable', 'string', 'max:100'],
            'latar_belakang'        => ['nullable', 'string'],
            'maksud_tujuan'         => ['nullable', 'string'],
            'ruang_lingkup'         => ['nullable', 'string'],
            'kesimpulan_penutup'    => ['nullable', 'string'],
            'status'                => ['required', 'in:draf,diverifikasi,final'],
        ]);

        $lpj->update($validated);
        $lpj->hitungUlangRealisasi();

        return redirect()->route('admin.bosp.index', ['tahun' => $lpj->tahun_anggaran, 'tahap' => $lpj->tahap])
            ->with('sukses', 'Pengaturan Induk LPJ BOSP berhasil diperbarui.');
    }

    public function simpanRkas(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tahun_anggaran' => ['required', 'integer'],
            'tahap'          => ['required', 'in:tahap_1,tahap_2,tahunan'],
            'kode_kegiatan'  => ['required', 'string', 'max:50'],
            'nama_kegiatan'  => ['required', 'string', 'max:255'],
            'komponen_bosp'  => ['required', 'string', 'max:255'],
            'uraian_belanja' => ['required', 'string', 'max:255'],
            'volume'         => ['required', 'integer', 'min:1'],
            'satuan'         => ['required', 'string', 'max:50'],
            'tarif_harga'    => ['required', 'integer', 'min:0'],
        ]);

        $validated['total_anggaran'] = $validated['volume'] * $validated['tarif_harga'];

        BospRkas::create($validated);

        return redirect()->route('admin.bosp.index', ['tahun' => $validated['tahun_anggaran'], 'tahap' => $validated['tahap']])
            ->with('sukses', 'Item RKAS berhasil ditambahkan.');
    }

    public function updateRkas(Request $request, BospRkas $rkas): RedirectResponse
    {
        $validated = $request->validate([
            'kode_kegiatan'  => ['required', 'string', 'max:50'],
            'nama_kegiatan'  => ['required', 'string', 'max:255'],
            'komponen_bosp'  => ['required', 'string', 'max:255'],
            'uraian_belanja' => ['required', 'string', 'max:255'],
            'volume'         => ['required', 'integer', 'min:1'],
            'satuan'         => ['required', 'string', 'max:50'],
            'tarif_harga'    => ['required', 'integer', 'min:0'],
        ]);

        $validated['total_anggaran'] = $validated['volume'] * $validated['tarif_harga'];

        $rkas->update($validated);

        return redirect()->route('admin.bosp.index', ['tahun' => $rkas->tahun_anggaran, 'tahap' => $rkas->tahap])
            ->with('sukses', 'Item RKAS berhasil diperbarui.');
    }

    public function hapusRkas(BospRkas $rkas): RedirectResponse
    {
        $tahun = $rkas->tahun_anggaran;
        $tahap = $rkas->tahap;
        $rkas->delete();

        return redirect()->route('admin.bosp.index', ['tahun' => $tahun, 'tahap' => $tahap])
            ->with('sukses', 'Item RKAS berhasil dihapus.');
    }

    public function simpanTransaksi(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'bosp_lpj_id'       => ['required', 'exists:bosp_lpj,id'],
            'rkas_id'           => ['nullable', 'exists:bosp_rkas,id'],
            'tanggal'           => ['required', 'date'],
            'nomor_bukti'       => ['required', 'string', 'max:100'],
            'jenis_arus'        => ['required', 'in:masuk,keluar'],
            'metode_pembayaran' => ['required', 'in:tunai,bank'],
            'uraian'            => ['required', 'string'],
            'penerima_pembayar' => ['nullable', 'string', 'max:255'],
            'nominal'           => ['required', 'integer', 'min:1'],
            'kena_pajak'        => ['nullable', 'boolean'],
            'jenis_pajak'       => ['nullable', 'string', 'max:50'],
            'nominal_pajak'     => ['nullable', 'integer', 'min:0'],
            'ntpn_billing'      => ['nullable', 'string', 'max:100'],
            'tanggal_setor_pajak' => ['nullable', 'date'],
            'komponen_bosp'     => ['nullable', 'string', 'max:255'],
            'kategori_belanja'  => ['nullable', 'string', 'max:255'],
        ]);

        $validated['kena_pajak'] = $request->has('kena_pajak');
        $validated['nominal_pajak'] = $validated['kena_pajak'] ? ((int) ($request->input('nominal_pajak', 0))) : 0;

        // Upload berkas SPJ
        if ($request->hasFile('file_kuitansi')) {
            $validated['file_kuitansi_url'] = $request->file('file_kuitansi')->store('bosp/kuitansi', 'public');
        }
        if ($request->hasFile('file_faktur')) {
            $validated['file_faktur_nota_url'] = $request->file('file_faktur')->store('bosp/faktur', 'public');
        }
        if ($request->hasFile('file_foto')) {
            $validated['file_foto_barang_url'] = $request->file('file_foto')->store('bosp/dokumentasi', 'public');
        }

        $transaksi = BospTransaksi::create($validated);
        $lpj = BospLpj::findOrFail($validated['bosp_lpj_id']);
        $this->hitungUlangRunningSaldo($lpj);

        return redirect()->route('admin.bosp.index', ['tahun' => $lpj->tahun_anggaran, 'tahap' => $lpj->tahap])
            ->with('sukses', 'Transaksi pembukuan BOSP berhasil dicatat.');
    }

    public function updateTransaksi(Request $request, BospTransaksi $transaksi): RedirectResponse
    {
        $validated = $request->validate([
            'rkas_id'           => ['nullable', 'exists:bosp_rkas,id'],
            'tanggal'           => ['required', 'date'],
            'nomor_bukti'       => ['required', 'string', 'max:100'],
            'jenis_arus'        => ['required', 'in:masuk,keluar'],
            'metode_pembayaran' => ['required', 'in:tunai,bank'],
            'uraian'            => ['required', 'string'],
            'penerima_pembayar' => ['nullable', 'string', 'max:255'],
            'nominal'           => ['required', 'integer', 'min:1'],
            'kena_pajak'        => ['nullable', 'boolean'],
            'jenis_pajak'       => ['nullable', 'string', 'max:50'],
            'nominal_pajak'     => ['nullable', 'integer', 'min:0'],
            'ntpn_billing'      => ['nullable', 'string', 'max:100'],
            'tanggal_setor_pajak' => ['nullable', 'date'],
            'komponen_bosp'     => ['nullable', 'string', 'max:255'],
            'kategori_belanja'  => ['nullable', 'string', 'max:255'],
        ]);

        $validated['kena_pajak'] = $request->has('kena_pajak');
        $validated['nominal_pajak'] = $validated['kena_pajak'] ? ((int) ($request->input('nominal_pajak', 0))) : 0;

        if ($request->hasFile('file_kuitansi')) {
            if ($transaksi->file_kuitansi_url) {
                Storage::disk('public')->delete($transaksi->file_kuitansi_url);
            }
            $validated['file_kuitansi_url'] = $request->file('file_kuitansi')->store('bosp/kuitansi', 'public');
        }
        if ($request->hasFile('file_faktur')) {
            if ($transaksi->file_faktur_nota_url) {
                Storage::disk('public')->delete($transaksi->file_faktur_nota_url);
            }
            $validated['file_faktur_nota_url'] = $request->file('file_faktur')->store('bosp/faktur', 'public');
        }
        if ($request->hasFile('file_foto')) {
            if ($transaksi->file_foto_barang_url) {
                Storage::disk('public')->delete($transaksi->file_foto_barang_url);
            }
            $validated['file_foto_barang_url'] = $request->file('file_foto')->store('bosp/dokumentasi', 'public');
        }

        $transaksi->update($validated);
        $lpj = $transaksi->lpj;
        $this->hitungUlangRunningSaldo($lpj);

        return redirect()->route('admin.bosp.index', ['tahun' => $lpj->tahun_anggaran, 'tahap' => $lpj->tahap])
            ->with('sukses', 'Transaksi pembukuan BOSP berhasil diperbarui.');
    }

    public function hapusTransaksi(BospTransaksi $transaksi): RedirectResponse
    {
        $lpj = $transaksi->lpj;

        if ($transaksi->file_kuitansi_url) {
            Storage::disk('public')->delete($transaksi->file_kuitansi_url);
        }
        if ($transaksi->file_faktur_nota_url) {
            Storage::disk('public')->delete($transaksi->file_faktur_nota_url);
        }
        if ($transaksi->file_foto_barang_url) {
            Storage::disk('public')->delete($transaksi->file_foto_barang_url);
        }

        $transaksi->delete();
        $this->hitungUlangRunningSaldo($lpj);

        return redirect()->route('admin.bosp.index', ['tahun' => $lpj->tahun_anggaran, 'tahap' => $lpj->tahap])
            ->with('sukses', 'Transaksi pembukuan berhasil dihapus.');
    }

    public function simpanBerkasLegalitas(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'jenis_dokumen' => ['required', 'in:ktp_kepala,npwp_lembaga,rekening_bank,akta_pendirian,izin_operasional,surat_domisili,sk_kemenkumham'],
            'nomor_dokumen' => ['nullable', 'string', 'max:100'],
            'nama_file'     => ['required', 'string', 'max:255'],
            'berkas'        => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'keterangan'    => ['nullable', 'string'],
        ]);

        $fileUrl = $request->file('berkas')->store('bosp/legalitas', 'public');

        BospBerkasLegalitas::create([
            'jenis_dokumen' => $validated['jenis_dokumen'],
            'nomor_dokumen' => $validated['nomor_dokumen'],
            'nama_file'     => $validated['nama_file'],
            'file_url'      => $fileUrl,
            'keterangan'    => $validated['keterangan'],
        ]);

        return redirect()->back()->with('sukses', 'Berkas legalitas lembaga berhasil diunggah.');
    }

    public function hapusBerkasLegalitas(BospBerkasLegalitas $berkas): RedirectResponse
    {
        if ($berkas->file_url) {
            Storage::disk('public')->delete($berkas->file_url);
        }
        $berkas->delete();

        return redirect()->back()->with('sukses', 'Berkas legalitas berhasil dihapus.');
    }

    public function cetakLpj(BospLpj $lpj): View
    {
        $transaksiList = $lpj->transaksi()->get();
        $rkasList      = BospRkas::where('tahun_anggaran', $lpj->tahun_anggaran)->where('tahap', $lpj->tahap)->get();
        $berkasList    = BospBerkasLegalitas::all()->keyBy('jenis_dokumen');

        // Multi-Buku
        $bukuBank  = $transaksiList->where('metode_pembayaran', 'bank');
        $bukuKas   = $transaksiList->where('metode_pembayaran', 'tunai');
        $bukuPajak = $transaksiList->filter(fn ($t) => $t->kena_pajak || $t->nominal_pajak > 0);

        // Pengelompokan Kategori Belanja & Komponen BOSP
        $rekapKomponen = $transaksiList->where('jenis_arus', 'keluar')->groupBy('komponen_bosp');
        $rekapKategori = $transaksiList->where('jenis_arus', 'keluar')->groupBy('kategori_belanja');

        // Data Siswa & Data Guru
        $dataSiswa = PesertaDidik::where('status_siswa', 'aktif')
            ->whereIn('program_pendidikan', ['Paket A', 'Paket B', 'Paket C'])
            ->orderBy('program_pendidikan')
            ->orderBy('nama_lengkap')
            ->get();

        $dataGuru = Pengguna::whereIn('peran', ['tutor', 'admin'])->orderBy('nama')->get();

        return view('admin.bosp.cetak_lpj', compact(
            'lpj', 'transaksiList', 'rkasList', 'berkasList',
            'bukuBank', 'bukuKas', 'bukuPajak', 'rekapKomponen', 'rekapKategori',
            'dataSiswa', 'dataGuru'
        ));
    }

    public function cetakKuitansi(BospTransaksi $transaksi): View
    {
        return view('admin.bosp.kuitansi', compact('transaksi'));
    }

    public function simpanArsip(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tahun_anggaran'    => 'required|integer',
            'tahap'             => 'required|in:tahap_1,tahap_2,tahunan,semua',
            'kategori_dokumen'  => 'required|string|max:50',
            'judul_dokumen'     => 'required|string|max:255',
            'nomor_dokumen'     => 'nullable|string|max:100',
            'tanggal_dokumen'   => 'nullable|date',
            'berkas'            => 'required|file|mimes:pdf,jpg,jpeg,png,webp|max:25600', // max 25MB
            'keterangan'        => 'nullable|string|max:1000',
        ]);

        $file = $request->file('berkas');
        $tahun = (int) $validated['tahun_anggaran'];
        $fileUrl = $file->store("bosp/arsip/{$tahun}", 'public');

        BospArsipTahunan::create([
            'tahun_anggaran'    => $tahun,
            'tahap'             => $validated['tahap'],
            'kategori_dokumen'  => $validated['kategori_dokumen'],
            'judul_dokumen'     => $validated['judul_dokumen'],
            'nomor_dokumen'     => $validated['nomor_dokumen'],
            'tanggal_dokumen'   => $validated['tanggal_dokumen'],
            'file_url'          => $fileUrl,
            'ukuran_file'       => $file->getSize(),
            'tipe_mime'         => $file->getClientMimeType(),
            'keterangan'        => $validated['keterangan'],
            'diunggah_oleh'     => auth()->id(),
            'status_verifikasi' => 'tersimpan',
        ]);

        return redirect()->route('admin.bosp.index', ['tahun' => $tahun, 'tab' => 'arsip_tahunan'])
            ->with('sukses', 'Dokumen scan arsip BOSP tahun ' . $tahun . ' berhasil diunggah dan disimpan.');
    }

    public function hapusArsip(BospArsipTahunan $arsip): RedirectResponse
    {
        $tahun = $arsip->tahun_anggaran;
        if ($arsip->file_url) {
            Storage::disk('public')->delete($arsip->file_url);
        }
        $arsip->delete();

        return redirect()->route('admin.bosp.index', ['tahun' => $tahun, 'tab' => 'arsip_tahunan'])
            ->with('sukses', 'Dokumen scan arsip BOSP berhasil dihapus.');
    }

    public function downloadZipArsip(int $tahun): BinaryFileResponse|RedirectResponse
    {
        $arsipList = BospArsipTahunan::where('tahun_anggaran', $tahun)->get();

        if ($arsipList->isEmpty()) {
            return redirect()->back()->with('error', "Tidak ada berkas scan arsip BOSP untuk tahun {$tahun}.");
        }

        $zipFileName = "Bundel_Arsip_BOSP_PKBM_Pintar_Berbakat_{$tahun}.zip";
        $zipDirectory = storage_path('app/temp');
        if (!is_dir($zipDirectory)) {
            mkdir($zipDirectory, 0755, true);
        }
        $zipPath = $zipDirectory . DIRECTORY_SEPARATOR . $zipFileName;

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            return redirect()->back()->with('error', 'Gagal membuat file ZIP arsip.');
        }

        foreach ($arsipList as $arsip) {
            $fullPath = Storage::disk('public')->path($arsip->file_url);
            if (file_exists($fullPath)) {
                $ext = pathinfo($fullPath, PATHINFO_EXTENSION);
                $cleanName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $arsip->judul_dokumen);
                $zipEntryName = "{$arsip->kategori_dokumen}_{$cleanName}.{$ext}";
                $zip->addFile($fullPath, $zipEntryName);
            }
        }

        $zip->close();

        return response()->download($zipPath, $zipFileName)->deleteFileAfterSend(true);
    }

    private function hitungUlangRunningSaldo(BospLpj $lpj): void
    {
        $transaksiList = $lpj->transaksi()->get();
        $runningSaldo = 0;

        foreach ($transaksiList as $item) {
            if ($item->jenis_arus === 'masuk') {
                $runningSaldo += $item->nominal;
            } else {
                $runningSaldo -= $item->nominal;
            }
            $item->saldo_berjalan = $runningSaldo;
            $item->saveQuietly();
        }

        $lpj->hitungUlangRealisasi();
    }
}
