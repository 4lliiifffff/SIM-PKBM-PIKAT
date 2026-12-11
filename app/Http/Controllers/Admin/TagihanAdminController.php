<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SimpanTagihanRequest;
use App\Models\Pengguna;
use App\Models\Murid;
use App\Models\TagihanEntitasTujuan;
use App\Models\TagihanPaketTahunan;
use App\Models\TagihanPembayaran;
use App\Models\TagihanRiwayatPembayaran;
use App\Models\TahunAjaran;
use App\Services\Keuangan\PelunasanTagihanService;
use App\Services\Keuangan\WhatsAppTagihanService;
use App\Services\LayananUrutan;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TagihanAdminController extends Controller
{
    /**
     * Halaman Utama: Daftar Tagihan Murid, Paket Tahunan, & Antrean Verifikasi Pembayaran.
     */
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', 'semua');
        $cari = (string) $request->query('q', '');
        $tahun = $request->query('tahun') ? (int) $request->query('tahun') : (int) date('Y');
        $bulan = $request->query('bulan') ? (int) $request->query('bulan') : null;
        $entitasFilter = $request->query('entitas');

        $query = TagihanPembayaran::with(['murid.wali', 'entitasTujuan', 'kategoriLabel', 'verifikator', 'transaksiKas', 'paketTahunan'])
            ->whereYear('tanggal_tagihan', $tahun);

        if ($bulan) {
            $query->whereMonth('tanggal_tagihan', $bulan);
        }

        if ($entitasFilter) {
            $query->where('entitas_tujuan_id', $entitasFilter);
        }

        if (in_array($status, ['belum_dibayar', 'dicicil', 'menunggu_konfirmasi', 'lunas', 'ditolak', 'dibatalkan', 'tidak_aktif'], true)) {
            $query->where('status', $status);
        }

        if (! empty($cari)) {
            $query->where(function ($q) use ($cari) {
                $q->where('nomor_tagihan', 'like', "%{$cari}%")
                    ->orWhere('judul_tagihan', 'like', "%{$cari}%")
                    ->orWhereHas('murid', function ($sq) use ($cari) {
                        $sq->where('nama_lengkap', 'like', "%{$cari}%")
                            ->orWhere('nisn', 'like', "%{$cari}%")
                            ->orWhere('nomor_induk', 'like', "%{$cari}%");
                    });
            });
        }

        $daftarTagihan = $query->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        // Statistik Cepat Terkonsolidasi untuk Bento Card (1 Query Efisien)
        $statTahunan = TagihanPembayaran::whereYear('tanggal_tagihan', $tahun)
            ->selectRaw("
                COUNT(*) as total_diterbitkan,
                SUM(CASE WHEN status = 'lunas' THEN 1 ELSE 0 END) as total_lunas,
                SUM(CASE WHEN status IN ('belum_dibayar', 'dicicil', 'menunggu_konfirmasi', 'ditolak') THEN nominal_tagihan ELSE 0 END) as nominal_tertunggak,
                SUM(total_terbayar) as nominal_terbayar
            ")->first();

        $totalDiterbitkan = (int) ($statTahunan->total_diterbitkan ?? 0);
        $totalLunas = (int) ($statTahunan->total_lunas ?? 0);
        $nominalTertunggak = (float) ($statTahunan->nominal_tertunggak ?? 0);
        $nominalTerbayar = (float) ($statTahunan->nominal_terbayar ?? 0);
        $totalMenungguVerifikasi = TagihanPembayaran::where('status', 'menunggu_konfirmasi')->count();

        // Referensi untuk Modal Form Pembuatan Tagihan
        $daftarMurid = Murid::with('wali')
            ->where('status_murid', 'aktif')
            ->orderBy('nama_lengkap')
            ->get(['id', 'nama_lengkap', 'nisn', 'program_pendidikan', 'tingkat_kelas', 'wali_id']);
        $daftarSiswa = $daftarMurid;

        // Daftar Orang Tua yang memiliki anak aktif
        $daftarWali = Pengguna::whereHas('anakWali', function ($q) {
            $q->where('status_murid', 'aktif');
        })
            ->with(['anakWali' => function ($q) {
                $q->where('status_murid', 'aktif');
            }])
            ->orderBy('nama')
            ->get();

        $daftarEntitas = TagihanEntitasTujuan::aktif()->get();
        $semuaEntitas = TagihanEntitasTujuan::orderBy('urutan')->orderBy('nama_entitas')->get();
        $tahunAjaranAktif = TahunAjaran::where('is_aktif', true)->first() ?? TahunAjaran::latest()->first();

        // Daftar Paket Tahunan Terakhir
        $daftarPaket = TagihanPaketTahunan::with(['murid', 'wali', 'tahunAjaran'])
            ->orderByDesc('id')
            ->limit(10)
            ->get();

        // Antrean Riwayat Cicilan yang Menunggu Verifikasi
        $antreanCicilan = TagihanRiwayatPembayaran::with(['tagihan.murid', 'tagihan.entitasTujuan', 'pembayar'])
            ->where('status', 'menunggu_konfirmasi')
            ->orderBy('tanggal_bayar')
            ->get();

        $tagihanJatuhTempo = TagihanPembayaran::with(['murid.wali', 'entitasTujuan'])
            ->whereIn('status', ['belum_dibayar', 'dicicil'])
            ->where('tanggal_jatuh_tempo', '<=', now()->addDays(7))
            ->orderBy('tanggal_jatuh_tempo')
            ->limit(10)
            ->get();

        return view('admin.keuangan.tagihan.index', compact(
            'daftarTagihan',
            'status',
            'cari',
            'tahun',
            'bulan',
            'entitasFilter',
            'totalDiterbitkan',
            'totalMenungguVerifikasi',
            'totalLunas',
            'nominalTertunggak',
            'nominalTerbayar',
            'daftarMurid',
            'daftarSiswa',
            'daftarWali',
            'daftarEntitas',
            'semuaEntitas',
            'tahunAjaranAktif',
            'daftarPaket',
            'antreanCicilan',
            'tagihanJatuhTempo'
        ));
    }

    /**
     * Simpan tagihan personal single murid.
     */
    public function store(SimpanTagihanRequest $request): RedirectResponse
    {
        $validasi = $request->validated();
        $muridId = (int) ($validasi['murid_id'] ?? $validasi['peserta_didik_id']);
        $nomorTagihan = TagihanPembayaran::generateNomorTagihan();

        $nominal = (float) $validasi['nominal_tagihan'];
        $entitasId = $request->input('entitas_tujuan_id');

        // Jika tidak ditentukan entitasnya, default ke Sekolah (BNI PKBM)
        if (! $entitasId) {
            $entitasDefault = TagihanEntitasTujuan::where('kode', 'sekolah')->first();
            $entitasId = $entitasDefault?->id;
        }

        $tagihanBaru = TagihanPembayaran::create([
            'nomor_tagihan' => $nomorTagihan,
            'murid_id' => $muridId,
            'peserta_didik_id' => $muridId,
            'kategori_label_id' => $validasi['kategori_label_id'] ?? null,
            'entitas_tujuan_id' => $entitasId,
            'judul_tagihan' => $validasi['judul_tagihan'],
            'uraian' => $request->input('uraian'),
            'periode_bulan' => $validasi['periode_bulan'] ?? null,
            'periode_tahun' => $validasi['periode_tahun'] ?? null,
            'nominal_tagihan' => $nominal,
            'total_terbayar' => 0,
            'sisa_tagihan' => $nominal,
            'tanggal_tagihan' => $validasi['tanggal_tagihan'],
            'tanggal_jatuh_tempo' => $validasi['tanggal_jatuh_tempo'],
            'status' => 'belum_dibayar',
            'catatan_admin' => $validasi['catatan_admin'] ?? null,
            'created_by' => auth()->id(),
        ]);

        try {
            $muridTarget = Murid::with('wali')->find($muridId);
            if ($muridTarget?->wali) {
                hapus_cache_badge_orang_tua((int) $muridTarget->wali_id);
                $muridTarget->wali->notify(new \App\Notifications\NotifikasiSistem(
                    judul: 'Tagihan Pendidikan Baru: '.$tagihanBaru->judul_tagihan,
                    pesan: "Tagihan {$tagihanBaru->judul_tagihan} untuk Ananda {$muridTarget->nama_lengkap} sebesar Rp ".number_format($nominal, 0, ',', '.').' telah diterbitkan.',
                    tautan: route('orangtua.tagihan.index', ['anak_id' => $muridId]),
                    kategori: 'keuangan'
                ));
            }
        } catch (\Throwable) {
        }

        return redirect()->route('admin.keuangan.tagihan.index')
            ->with('success', "Tagihan personal {$nomorTagihan} berhasil diterbitkan.");
    }

    /**
     * Terbitkan Paket Tagihan Tahunan (Format 14 Baris Resmi PKBM Pintar Berbakat).
     * Mendukung Single Murid atau Terpadu Berbasis Wali Murid (Multi-Anak).
     */
    public function storePaketTahunan(Request $request): RedirectResponse
    {
        if (! $request->filled('peserta_didik_id') && $request->filled('murid_id')) {
            $request->merge(['peserta_didik_id' => $request->input('murid_id')]);
        }

        $request->validate([
            'mode_paket' => ['required', 'in:murid,siswa,keluarga'],
            'murid_id' => ['nullable', 'exists:murid,id'],
            'peserta_didik_id' => ['required_if:mode_paket,murid', 'required_if:mode_paket,siswa', 'nullable', 'exists:murid,id'],
            'wali_id' => ['required_if:mode_paket,keluarga', 'nullable', 'exists:pengguna,id'],
            'tahun_ajaran_id' => ['nullable', 'exists:tahun_ajaran,id'],
            'tanggal_surat' => ['required', 'date'],
            'program_layanan' => ['nullable', 'string', 'max:100'],
        ]);

        $mode = $request->input('mode_paket');
        $tahun = (int) date('Y', strtotime($request->input('tanggal_surat')));

        $sekolahEntitas = TagihanEntitasTujuan::where('kode', 'sekolah')->first();
        $yayasanEntitas = TagihanEntitasTujuan::where('kode', 'yayasan')->first();

        $muridList = [];

        if ($mode === 'murid' || $mode === 'siswa') {
            $targetMuridId = (int) ($request->input('murid_id') ?: $request->input('peserta_didik_id'));
            $murid = Murid::findOrFail($targetMuridId);
            $muridList[] = $murid;
        } else {
            $wali = Pengguna::findOrFail((int) $request->input('wali_id'));
            $muridList = Murid::where('wali_id', $wali->id)
                ->where(fn ($q) => $q->where('status_murid', 'aktif')->orWhere('status_siswa', 'aktif'))
                ->get();

            if ($muridList->isEmpty()) {
                return redirect()->back()->with('error', 'Orang tua / wali ini belum memiliki data anak aktif di sistem.');
            }
        }

        $paketDibuat = [];

        DB::transaction(function () use ($muridList, $request, $tahun, $sekolahEntitas, $yayasanEntitas, &$paketDibuat) {
            foreach ($muridList as $murid) {
                $nomorSurat = TagihanPaketTahunan::generateNomorSurat($tahun);

                $program = $request->input('program_layanan') ?: ($murid->program_pendidikan ?? 'Intensif - Distance Learning');
                $isKelasAkhir = in_array($murid->tingkat_kelas, ['XII', '12', 'IX', '9', 'VI', '6'], true);

                $paket = TagihanPaketTahunan::create([
                    'nomor_surat' => $nomorSurat,
                    'tahun_ajaran_id' => $request->input('tahun_ajaran_id'),
                    'murid_id' => $murid->id,
                    'peserta_didik_id' => $murid->id,
                    'wali_id' => $murid->wali_id ?? $request->input('wali_id'),
                    'tanggal_surat' => $request->input('tanggal_surat'),
                    'program_layanan' => $program,
                    'total_kewajiban' => 0,
                    'total_terbayar' => 0,
                    'sisa_kewajiban' => 0,
                    'status_paket' => 'aktif',
                    'catatan' => $request->input('catatan'),
                    'created_by' => auth()->id(),
                ]);

                // Template 14 Baris Resmi PKBM Pintar Berbakat
                $template14 = [
                    ['no' => 1,  'judul' => 'Semester Ganjil', 'uraian' => null,                      'nominal' => 3000000, 'entitas' => $yayasanEntitas?->id, 'tenggat' => "{$tahun}-08-10", 'aktif' => true],
                    ['no' => 2,  'judul' => 'SPP Juli',       'uraian' => '9 Pertemuan @Rp120.000',    'nominal' => 1080000, 'entitas' => $sekolahEntitas?->id, 'tenggat' => "{$tahun}-07-24", 'aktif' => true],
                    ['no' => 3,  'judul' => 'SPP Agustus',    'uraian' => '10 Pertemuan @Rp120.000',   'nominal' => 1200000, 'entitas' => $sekolahEntitas?->id, 'tenggat' => "{$tahun}-08-10", 'aktif' => true],
                    ['no' => 4,  'judul' => 'SPP September',  'uraian' => '10 Pertemuan @Rp120.000',   'nominal' => 1200000, 'entitas' => $sekolahEntitas?->id, 'tenggat' => "{$tahun}-09-10", 'aktif' => true],
                    ['no' => 5,  'judul' => 'SPP Oktober',    'uraian' => '10 Pertemuan @Rp120.000',   'nominal' => 1200000, 'entitas' => $sekolahEntitas?->id, 'tenggat' => "{$tahun}-10-10", 'aktif' => true],
                    ['no' => 6,  'judul' => 'SPP November',   'uraian' => '10 Pertemuan @Rp120.000',   'nominal' => 1200000, 'entitas' => $sekolahEntitas?->id, 'tenggat' => "{$tahun}-11-10", 'aktif' => true],
                    ['no' => 7,  'judul' => 'SPP Desember',   'uraian' => '10 Pertemuan @Rp120.000',   'nominal' => 1200000, 'entitas' => $sekolahEntitas?->id, 'tenggat' => "{$tahun}-12-10", 'aktif' => true],
                    ['no' => 8,  'judul' => 'Semester Genap',  'uraian' => null,                      'nominal' => 3000000, 'entitas' => $yayasanEntitas?->id, 'tenggat' => ($tahun + 1).'-02-10', 'aktif' => true],
                    ['no' => 9,  'judul' => 'SPP Januari',    'uraian' => '9 Pertemuan @Rp120.000',    'nominal' => 1080000, 'entitas' => $sekolahEntitas?->id, 'tenggat' => ($tahun + 1).'-01-10', 'aktif' => true],
                    ['no' => 10, 'judul' => 'SPP Februari',   'uraian' => '10 Pertemuan @Rp120.000',   'nominal' => 1200000, 'entitas' => $sekolahEntitas?->id, 'tenggat' => ($tahun + 1).'-02-10', 'aktif' => true],
                    ['no' => 11, 'judul' => 'SPP Maret',      'uraian' => '9 Pertemuan @Rp120.000',    'nominal' => 1080000, 'entitas' => $sekolahEntitas?->id, 'tenggat' => ($tahun + 1).'-03-10', 'aktif' => true],
                    ['no' => 12, 'judul' => 'SPP April',      'uraian' => '8 Pertemuan @Rp120.000',    'nominal' => 960000,  'entitas' => $sekolahEntitas?->id, 'tenggat' => ($tahun + 1).'-04-10', 'aktif' => true],
                    ['no' => 13, 'judul' => 'SPP Mei',        'uraian' => null,                      'nominal' => 0,       'entitas' => $sekolahEntitas?->id, 'tenggat' => ($tahun + 1).'-05-10', 'aktif' => ! $isKelasAkhir],
                    ['no' => 14, 'judul' => 'SPP Juni',       'uraian' => null,                      'nominal' => 0,       'entitas' => $sekolahEntitas?->id, 'tenggat' => ($tahun + 1).'-06-10', 'aktif' => ! $isKelasAkhir],
                ];

                $totalPaket = 0;

                foreach ($template14 as $item) {
                    $nomorTagihan = TagihanPembayaran::generateNomorTagihan();

                    $nominal = (float) $item['nominal'];
                    $status = $item['aktif'] ? 'belum_dibayar' : 'tidak_aktif';

                    TagihanPembayaran::create([
                        'nomor_tagihan' => $nomorTagihan,
                        'paket_tahunan_id' => $paket->id,
                        'murid_id' => $murid->id,
                        'peserta_didik_id' => $murid->id,
                        'entitas_tujuan_id' => $item['entitas'],
                        'nomor_urut' => $item['no'],
                        'judul_tagihan' => $item['judul'],
                        'uraian' => $item['uraian'],
                        'nominal_tagihan' => $nominal,
                        'total_terbayar' => 0,
                        'sisa_tagihan' => $nominal,
                        'tanggal_tagihan' => $request->input('tanggal_surat'),
                        'tanggal_jatuh_tempo' => $item['tenggat'],
                        'status' => $status,
                        'created_by' => auth()->id(),
                    ]);

                    if ($item['aktif']) {
                        $totalPaket += $nominal;
                    }
                }

                $paket->update([
                    'total_kewajiban' => $totalPaket,
                    'sisa_kewajiban' => $totalPaket,
                ]);

                $paketDibuat[] = $paket;
            }
        });

        $jumlah = count($paketDibuat);
        $pertama = $paketDibuat[0] ?? null;

        // Kirim notifikasi ke Orang Tua untuk setiap paket tahunan yang baru diterbitkan
        try {
            foreach ($paketDibuat as $pkt) {
                $waliIdPkt = $pkt->wali_id ?: $pkt->murid?->wali_id;
                if ($waliIdPkt) {
                    hapus_cache_badge_orang_tua((int) $waliIdPkt);
                    $waliUser = Pengguna::find($waliIdPkt);
                    $waliUser?->notify(new \App\Notifications\NotifikasiSistem(
                        judul: 'Kartu SPP & Paket Tagihan Tahunan Terbit',
                        pesan: "Surat Rincian Kewajiban Tahunan (#{$pkt->nomor_surat}) untuk Ananda ".($pkt->murid?->nama_lengkap ?? 'Murid').' senilai Rp '.number_format((float) $pkt->total_kewajiban, 0, ',', '.').' telah tersedia.',
                        tautan: route('orangtua.tagihan.index', ['anak_id' => $pkt->murid_id]),
                        kategori: 'keuangan'
                    ));
                }
            }
        } catch (\Throwable) {
        }

        if ($jumlah === 1 && $pertama) {
            return redirect()->route('admin.keuangan.tagihan.paket_tahunan.cetak_surat', $pertama)
                ->with('success', "Surat Rincian Kewajiban Tahunan (#{$pertama->nomor_surat}) berhasil diterbitkan dan siap dicetak.");
        }

        return redirect()->route('admin.keuangan.tagihan.index')
            ->with('success', "Berhasil menerbitkan {$jumlah} paket tagihan tahunan untuk seluruh ananda dalam keluarga.");
    }

    /**
     * Cetak Surat Resmi Pemberitahuan Rincian Kewajiban Administrasi Pendidikan (Format A4 Fisik PKBM).
     */
    public function cetakSuratTahunan(TagihanPaketTahunan $paket): View
    {
        $paket->load(['murid', 'tahunAjaran', 'posTagihan.entitasTujuan']);

        return view('admin.keuangan.tagihan.cetak_surat_tahunan', compact('paket'));
    }

    /**
     * Cetak Lembar Rekapitulasi Kewajiban Tagihan Keluarga (Family Billing Statement).
     */
    public function cetakRekapKeluarga(Pengguna $wali): View
    {
        $daftarAnak = Murid::where('wali_id', $wali->id)
            ->where(fn ($q) => $q->where('status_murid', 'aktif')->orWhere('status_siswa', 'aktif'))
            ->get();

        $anakIds = $daftarAnak->pluck('id')->toArray();

        $tagihanSemua = TagihanPembayaran::with(['entitasTujuan', 'murid'])
            ->where(function ($q) use ($anakIds) {
                $q->whereIn('murid_id', $anakIds)->orWhereIn('peserta_didik_id', $anakIds);
            })
            ->orderBy('tanggal_jatuh_tempo')
            ->get();

        return view('admin.keuangan.tagihan.cetak_rekap_keluarga', compact('wali', 'daftarAnak', 'tagihanSemua'));
    }

    /**
     * Konfirmasi pembayaran cicilan oleh Admin.
     */
    public function konfirmasiCicilan(Request $request, TagihanRiwayatPembayaran $riwayat, PelunasanTagihanService $service): RedirectResponse
    {
        try {
            $service->verifikasiCicilan($riwayat, auth()->user(), $request->input('catatan_admin'));

            return redirect()->back()->with('success', "Pembayaran angsuran #{$riwayat->nomor_transaksi_bayar} berhasil diverifikasi sah.");
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal memverifikasi: '.$e->getMessage());
        }
    }

    /**
     * Tolak pembayaran cicilan oleh Admin.
     */
    public function tolakCicilan(Request $request, TagihanRiwayatPembayaran $riwayat, PelunasanTagihanService $service): RedirectResponse
    {
        $request->validate(['alasan_penolakan' => 'required|string|max:500']);

        try {
            $service->tolakCicilan($riwayat, auth()->user(), $request->input('alasan_penolakan'));

            return redirect()->back()->with('success', "Bukti angsuran #{$riwayat->nomor_transaksi_bayar} berhasil ditolak.");
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal menolak: '.$e->getMessage());
        }
    }

    /**
     * Batalkan persetujuan pembayaran cicilan oleh Admin (Rollback kas jika ada).
     */
    public function batalkanCicilan(Request $request, TagihanRiwayatPembayaran $riwayat, PelunasanTagihanService $service): RedirectResponse
    {
        try {
            $service->batalkanCicilan($riwayat, auth()->user(), $request->input('alasan_pembatalan'));

            return redirect()->back()->with('success', "Persetujuan angsuran #{$riwayat->nomor_transaksi_bayar} berhasil dibatalkan.");
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal membatalkan: '.$e->getMessage());
        }
    }

    /**
     * Buka WhatsApp pengingat pos tagihan tertentu.
     */
    public function waPengingatPos(TagihanPembayaran $tagihan, WhatsAppTagihanService $waService): RedirectResponse
    {
        $url = $waService->generateLinkPengingatPos($tagihan);

        if (! $url) {
            return redirect()->back()->with('error', 'Nomor WhatsApp orang tua / murid tidak ditemukan atau tidak valid.');
        }

        $tagihan->update([
            'terakhir_diingatkan_wa_pada' => now(),
            'jumlah_pengingat_wa' => (int) ($tagihan->jumlah_pengingat_wa ?? 0) + 1,
            'diingatkan_wa_oleh' => auth()->id(),
        ]);

        return redirect()->away($url);
    }

    /**
     * Buka WhatsApp pengingat rekapitulasi keluarga.
     */
    public function waPengingatKeluarga(Pengguna $wali, WhatsAppTagihanService $waService): RedirectResponse
    {
        $url = $waService->generateLinkPengingatKeluarga($wali);

        if (! $url) {
            return redirect()->back()->with('error', 'Nomor WhatsApp wali tidak ditemukan atau tidak ada tagihan tertunggak.');
        }

        return redirect()->away($url);
    }

    /**
     * Perbarui tagihan yang belum lunas.
     */
    public function update(SimpanTagihanRequest $request, TagihanPembayaran $tagihan): RedirectResponse
    {
        if ($tagihan->status === 'lunas') {
            return redirect()->back()->with('error', 'Tagihan yang sudah berstatus lunas tidak dapat diubah rinciannya.');
        }

        $validasi = $request->validated();
        $nominal = (float) $validasi['nominal_tagihan'];
        $sisa = max(0, $nominal - (float) $tagihan->total_terbayar);

        $muridTargetId = (int) ($validasi['murid_id'] ?? $validasi['peserta_didik_id'] ?? $tagihan->murid_id ?? $tagihan->peserta_didik_id);

        $tagihan->update([
            'murid_id' => $muridTargetId,
            'peserta_didik_id' => $muridTargetId,
            'kategori_label_id' => $validasi['kategori_label_id'] ?? null,
            'entitas_tujuan_id' => $request->input('entitas_tujuan_id', $tagihan->entitas_tujuan_id),
            'judul_tagihan' => $validasi['judul_tagihan'],
            'uraian' => $request->input('uraian', $tagihan->uraian),
            'periode_bulan' => $validasi['periode_bulan'] ?? null,
            'periode_tahun' => $validasi['periode_tahun'] ?? null,
            'nominal_tagihan' => $nominal,
            'sisa_tagihan' => $sisa,
            'tanggal_tagihan' => $validasi['tanggal_tagihan'],
            'tanggal_jatuh_tempo' => $validasi['tanggal_jatuh_tempo'],
            'catatan_admin' => $validasi['catatan_admin'] ?? null,
        ]);

        return redirect()->route('admin.keuangan.tagihan.index')
            ->with('success', "Rincian tagihan {$tagihan->nomor_tagihan} berhasil diperbarui.");
    }

    /**
     * Hapus tagihan yang belum lunas.
     */
    public function destroy(TagihanPembayaran $tagihan): RedirectResponse
    {
        if ($tagihan->status === 'lunas') {
            return redirect()->back()
                ->with('error', 'Tagihan berstatus lunas tidak dapat dihapus langsung demi integritas kas. Batalkan pelunasan terlebih dahulu.');
        }

        $nomor = $tagihan->nomor_tagihan;
        $tagihan->delete();

        return redirect()->route('admin.keuangan.tagihan.index')
            ->with('success', "Tagihan {$nomor} berhasil dihapus.");
    }

    /**
     * Konfirmasi pelunasan tagihan langsung.
     */
    public function konfirmasi(Request $request, TagihanPembayaran $tagihan, PelunasanTagihanService $service): RedirectResponse
    {
        try {
            $tagihanLunas = $service->konfirmasiPelunasan($tagihan, auth()->user(), $request->input('catatan_admin'));
            $kas = $tagihanLunas->transaksiKas;
            $infoKas = $kas ? " dan dibukukan ke Kas Masuk (#{$kas->nomor_transaksi})" : '';

            return redirect()->route('admin.keuangan.tagihan.index')
                ->with('success', "Tagihan {$tagihan->nomor_tagihan} berhasil dinyatakan LUNAS{$infoKas}.");
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal memproses pelunasan: '.$e->getMessage());
        }
    }

    /**
     * Tolak bukti pembayaran tagihan oleh Admin dengan alasan spesifik.
     */
    public function tolak(Request $request, TagihanPembayaran $tagihan, PelunasanTagihanService $service): RedirectResponse
    {
        $request->validate(['alasan_penolakan' => ['required', 'string', 'max:500']]);

        try {
            $service->tolakPembayaran($tagihan, auth()->user(), $request->input('alasan_penolakan'));

            return redirect()->route('admin.keuangan.tagihan.index')
                ->with('success', "Konfirmasi bukti tagihan {$tagihan->nomor_tagihan} ditolak.");
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal memproses penolakan: '.$e->getMessage());
        }
    }

    /**
     * Batalkan status pelunasan (Rollback kas masuk).
     */
    public function batalkanPelunasan(Request $request, TagihanPembayaran $tagihan, PelunasanTagihanService $service): RedirectResponse
    {
        try {
            $service->batalkanPelunasan($tagihan, auth()->user(), $request->input('alasan_pembatalan'));

            return redirect()->route('admin.keuangan.tagihan.index')
                ->with('success', "Pelunasan tagihan {$tagihan->nomor_tagihan} berhasil dibatalkan.");
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal membatalkan pelunasan: '.$e->getMessage());
        }
    }

    /**
     * Simpan entitas rekening tujuan baru.
     */
    public function storeEntitasTujuan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_entitas' => ['required', 'string', 'max:100'],
            'kode' => ['nullable', 'string', 'max:50', 'unique:tagihan_entitas_tujuan,kode'],
            'nama_bank' => ['required', 'string', 'max:100'],
            'nomor_rekening' => ['required', 'string', 'max:100'],
            'atas_nama' => ['required', 'string', 'max:150'],
            'instruksi_pembayaran' => ['nullable', 'string', 'max:1000'],
            'masuk_kas_sekolah' => ['nullable', 'boolean'],
            'is_aktif' => ['nullable', 'boolean'],
            'urutan' => ['nullable', 'integer', 'min:1'],
        ]);

        if (empty($validated['kode'])) {
            $validated['kode'] = Str::slug($validated['nama_entitas'].'-'.uniqid());
        }

        $validated['masuk_kas_sekolah'] = $request->boolean('masuk_kas_sekolah');
        $validated['is_aktif'] = $request->boolean('is_aktif', true);
        $urutanDiminta = $request->filled('urutan') ? (int) $request->input('urutan') : null;

        DB::transaction(function () use ($validated, $urutanDiminta): void {
            $validated['urutan'] = LayananUrutan::siapkanUrutanSimpan(TagihanEntitasTujuan::class, $urutanDiminta);
            TagihanEntitasTujuan::create($validated);
        });

        return redirect()->route('admin.keuangan.tagihan.index')
            ->with('success', "Rekening entitas {$validated['nama_entitas']} berhasil ditambahkan.");
    }

    /**
     * Perbarui data entitas rekening tujuan.
     */
    public function updateEntitasTujuan(Request $request, TagihanEntitasTujuan $entitas): RedirectResponse
    {
        $validated = $request->validate([
            'nama_entitas' => ['required', 'string', 'max:100'],
            'kode' => ['nullable', 'string', 'max:50', 'unique:tagihan_entitas_tujuan,kode,'.$entitas->id],
            'nama_bank' => ['required', 'string', 'max:100'],
            'nomor_rekening' => ['required', 'string', 'max:100'],
            'atas_nama' => ['required', 'string', 'max:150'],
            'instruksi_pembayaran' => ['nullable', 'string', 'max:1000'],
            'masuk_kas_sekolah' => ['nullable', 'boolean'],
            'is_aktif' => ['nullable', 'boolean'],
            'urutan' => ['nullable', 'integer', 'min:1'],
        ]);

        if (empty($validated['kode'])) {
            $validated['kode'] = $entitas->kode ?: Str::slug($validated['nama_entitas']);
        }

        $validated['masuk_kas_sekolah'] = $request->boolean('masuk_kas_sekolah');
        $validated['is_aktif'] = $request->boolean('is_aktif');
        $urutanDiminta = $request->filled('urutan') ? (int) $request->input('urutan') : (int) $entitas->urutan;

        DB::transaction(function () use ($entitas, $validated, $urutanDiminta): void {
            $validated['urutan'] = LayananUrutan::siapkanUrutanSimpan(
                TagihanEntitasTujuan::class,
                $urutanDiminta,
                [],
                $entitas->id
            );
            $entitas->update($validated);
        });

        return redirect()->route('admin.keuangan.tagihan.index')
            ->with('success', "Rekening entitas {$entitas->nama_entitas} berhasil diperbarui.");
    }

    /**
     * Hapus atau nonaktifkan entitas rekening tujuan.
     */
    public function destroyEntitasTujuan(TagihanEntitasTujuan $entitas): RedirectResponse
    {
        if ($entitas->tagihan()->exists()) {
            $entitas->update(['is_aktif' => false]);

            return redirect()->route('admin.keuangan.tagihan.index')
                ->with('info', "Rekening {$entitas->nama_entitas} telah memiliki riwayat tagihan terbit, sehingga statusnya dinonaktifkan (bukan dihapus permanen) demi menjaga integritas data.");
        }

        $nama = $entitas->nama_entitas;
        DB::transaction(function () use ($entitas): void {
            $entitas->delete();
            LayananUrutan::rapikanUrutan(TagihanEntitasTujuan::class);
        });

        return redirect()->route('admin.keuangan.tagihan.index')
            ->with('success', "Rekening entitas {$nama} berhasil dihapus permanen.");
    }
}
