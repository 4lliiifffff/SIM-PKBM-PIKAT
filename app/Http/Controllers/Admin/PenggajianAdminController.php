<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KeuanganKantongKas;
use App\Models\KeuanganTransaksiKas;
use App\Models\PenggajianTutor;
use App\Models\PenggajianTutorDetail;
use App\Models\Pengguna;
use App\Models\SkPenggajianItem;
use App\Models\SkPenggajianTutor;
use App\Services\PenggajianTutorService;
use Database\Seeders\SkPenggajianTutorSeeder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PenggajianAdminController extends Controller
{
    public function __construct(
        protected PenggajianTutorService $payrollService
    ) {}

    /**
     * Halaman Utama Rekapitulasi Penggajian Tutor Bulanan.
     */
    public function index(Request $request): View
    {
        $bulan = (int) $request->query('bulan', date('n'));
        $tahun = (int) $request->query('tahun', date('Y'));

        $skAktif = SkPenggajianTutor::getSkAktif() ?? SkPenggajianTutor::latest('id')->first();

        // Ambil daftar seluruh pengguna dengan peran tutor
        $daftarTutor = Pengguna::where('peran', 'tutor')->orderBy('nama')->get();

        // Ambil data payroll yang sudah dibuat untuk periode ini
        $daftarPayroll = PenggajianTutor::with(['tutor', 'sk', 'approver'])
            ->where('periode_bulan', $bulan)
            ->where('periode_tahun', $tahun)
            ->get()
            ->keyBy('tutor_id');

        $totalHonorBulanIni = $daftarPayroll->sum('grand_total_diterima');
        $totalTutorDibayar = $daftarPayroll->whereIn('status', ['disetujui', 'dibayarkan'])->count();

        return view('admin.penggajian.index', compact(
            'bulan',
            'tahun',
            'skAktif',
            'daftarTutor',
            'daftarPayroll',
            'totalHonorBulanIni',
            'totalTutorDibayar'
        ));
    }

    /**
     * Halaman Detail Rincian Komponen Honorarium per Tutor.
     */
    public function detail(PenggajianTutor $penggajian): View
    {
        $penggajian->load(['tutor', 'sk.items', 'details.skItem', 'approver']);

        // Sinkronisasi kalkulasi grand total jika status masih draf kerja
        if ($penggajian->status === 'draf') {
            $penggajian->hitungUlangTotal();
            $penggajian->refresh();
            $penggajian->load(['tutor', 'sk.items', 'details.skItem', 'approver']);
        }

        $skItems = $penggajian->sk->items;
        $daftarKantongKas = KeuanganKantongKas::aktif()->get();

        return view('admin.penggajian.detail', compact('penggajian', 'skItems', 'daftarKantongKas'));
    }

    /**
     * Sinkronisasi data poin e-Rapor resmi (hanya yang sudah terbit) dari modul akademik.
     */
    public function syncRapor(PenggajianTutor $penggajian): RedirectResponse
    {
        if ($penggajian->status !== 'draf') {
            return back()->with('error', 'Penggajian yang sudah disetujui tidak dapat diubah.');
        }

        $this->payrollService->autoGeneratePoinRapor($penggajian);

        return back()->with('success', 'Data penyusunan e-Rapor resmi berhasil disinkronkan.');
    }

    /**
     * Buat draf penggajian baru untuk tutor tertentu jika belum ada.
     */
    public function buatDraf(Request $request): RedirectResponse
    {
        $request->validate([
            'tutor_id' => 'required|exists:pengguna,id',
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer|min:2020|max:2035',
        ]);

        try {
            $tutor = Pengguna::findOrFail($request->tutor_id);
            $payroll = $this->payrollService->getOrCreateDrafPayroll($tutor, (int) $request->bulan, (int) $request->tahun);
            hapus_cache_badge_kepala_sekolah();

            return redirect()->route('admin.penggajian.detail', $payroll->id)
                ->with('success', "Draf penggajian untuk {$tutor->nama} berhasil disiapkan.");
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal membuat draf penggajian: '.$e->getMessage());
        }
    }

    /**
     * Impor file rekonsiliasi presensi mengajar (khusus Poin 1 & 2 dari presensi-pikat-v2).
     */
    public function importPresensi(Request $request, PenggajianTutor $penggajian): RedirectResponse
    {
        if ($penggajian->status !== 'draf') {
            return back()->with('error', 'Penggajian yang sudah disetujui/dibayarkan tidak dapat diubah.');
        }

        $request->validate([
            'file_presensi' => 'required|file|mimes:csv,txt,json|max:5120',
        ]);

        $file = $request->file('file_presensi');
        $ext = strtolower($file->getClientOriginalExtension());
        $daftarSesi = [];

        try {
            if ($ext === 'json') {
                $content = file_get_contents($file->getRealPath());
                $json = json_decode((string) $content, true);
                if (! is_array($json)) {
                    return back()->with('error', 'Format berkas JSON presensi tidak valid.');
                }

                if (($json['jenis_pengeluaran'] ?? null) === 'honor_pegawai') {
                    return back()->with('error', 'Berkas ini adalah rekap kas pegawai. Silakan impor melalui menu Keuangan > Impor Kas Pegawai Presensi.');
                }

                // Validasi kecocokan periode bulan & tahun jika tersedia dalam payload JSON
                if (! empty($json['periode']['bulan']) && ! empty($json['periode']['tahun'])) {
                    $fileBulan = (int) $json['periode']['bulan'];
                    $fileTahun = (int) $json['periode']['tahun'];
                    if ($fileBulan !== (int) $penggajian->periode_bulan || $fileTahun !== (int) $penggajian->periode_tahun) {
                        return back()->with('error', "Periode berkas presensi ({$fileBulan}/{$fileTahun}) tidak sesuai dengan periode draf penggajian ({$penggajian->periode_bulan}/{$penggajian->periode_tahun}).");
                    }
                }

                // Validasi kecocokan identitas tutor jika email tersedia pada kedua sisi
                $penggajian->loadMissing('tutor');
                $fileEmail = strtolower(trim((string) ($json['tutor']['email'] ?? '')));
                $tutorEmail = strtolower(trim((string) ($penggajian->tutor?->email ?? '')));
                if ($fileEmail !== '' && $tutorEmail !== '' && $fileEmail !== $tutorEmail) {
                    $fileNama = (string) ($json['tutor']['nama'] ?? $fileEmail);
                    $tutorNama = (string) ($penggajian->tutor?->nama ?? $tutorEmail);

                    return back()->with('error', "Berkas presensi milik '{$fileNama}' tidak sesuai dengan tutor pada slip gaji ini ('{$tutorNama}').");
                }

                $daftarSesi = $json['data'] ?? $json['sesi_mengajar'] ?? $json ?? [];
            } else {
                // Parsing CSV / TXT sederhana
                $handle = fopen($file->getRealPath(), 'r');
                $header = fgetcsv($handle, 1000, ',');
                $headerMap = [];
                $hasNamedHeader = false;

                if ($header) {
                    foreach ($header as $colIdx => $colName) {
                        $cleanCol = strtolower(trim((string) $colName));
                        $headerMap[$cleanCol] = $colIdx;
                        if (in_array($cleanCol, ['tanggal', 'jenis', 'durasi_menit', 'nominal_honor'], true)) {
                            $hasNamedHeader = true;
                        }
                    }
                }

                // Jika header ternyata baris data pertama (tanpa nama kolom)
                if (! $hasNamedHeader && $header && count($header) >= 2) {
                    $daftarSesi[] = [
                        'tanggal' => $header[0] ?? now()->toDateString(),
                        'jenis' => $header[1] ?? 'komunitas',
                        'durasi_menit' => isset($header[2]) ? (int) $header[2] : 120,
                        'is_abk' => isset($header[3]) && in_array(strtolower((string) $header[3]), ['1', 'true', 'ya', 'abk'], true),
                        'jumlah_rombel' => isset($header[4]) ? (int) $header[4] : 1,
                        'keterangan' => $header[5] ?? null,
                        'nominal_honor' => (isset($header[6]) && is_numeric(trim((string) $header[6]))) ? (float) trim((string) $header[6]) : null,
                        'kategori_nama' => $header[7] ?? null,
                    ];
                }

                while (($row = fgetcsv($handle, 1000, ',')) !== false) {
                    if (count($row) >= 2) {
                        if ($hasNamedHeader) {
                            $tanggalIdx = $headerMap['tanggal'] ?? 0;
                            $jenisIdx = $headerMap['jenis'] ?? 1;
                            $durasiIdx = $headerMap['durasi_menit'] ?? 2;
                            $isAbkIdx = $headerMap['is_abk'] ?? 3;
                            $rombelIdx = $headerMap['jumlah_rombel'] ?? 4;
                            $ketIdx = $headerMap['keterangan'] ?? 5;
                            $honorIdx = $headerMap['nominal_honor'] ?? 6;
                            $katIdx = $headerMap['kategori_nama'] ?? 7;

                            $daftarSesi[] = [
                                'tanggal' => $row[$tanggalIdx] ?? now()->toDateString(),
                                'jenis' => $row[$jenisIdx] ?? 'komunitas',
                                'durasi_menit' => isset($row[$durasiIdx]) ? (int) $row[$durasiIdx] : 120,
                                'is_abk' => isset($row[$isAbkIdx]) && in_array(strtolower((string) $row[$isAbkIdx]), ['1', 'true', 'ya', 'abk'], true),
                                'jumlah_rombel' => isset($row[$rombelIdx]) ? (int) $row[$rombelIdx] : 1,
                                'keterangan' => $row[$ketIdx] ?? null,
                                'nominal_honor' => (isset($row[$honorIdx]) && is_numeric(trim((string) $row[$honorIdx]))) ? (float) trim((string) $row[$honorIdx]) : null,
                                'kategori_nama' => $row[$katIdx] ?? null,
                            ];
                        } else {
                            $daftarSesi[] = [
                                'tanggal' => $row[0] ?? now()->toDateString(),
                                'jenis' => $row[1] ?? 'komunitas',
                                'durasi_menit' => isset($row[2]) ? (int) $row[2] : 120,
                                'is_abk' => isset($row[3]) && in_array(strtolower((string) $row[3]), ['1', 'true', 'ya', 'abk'], true),
                                'jumlah_rombel' => isset($row[4]) ? (int) $row[4] : 1,
                                'keterangan' => $row[5] ?? null,
                                'nominal_honor' => (isset($row[6]) && is_numeric(trim((string) $row[6]))) ? (float) trim((string) $row[6]) : null,
                                'kategori_nama' => $row[7] ?? null,
                            ];
                        }
                    }
                }
                fclose($handle);
            }

            if (empty($daftarSesi)) {
                return back()->with('error', 'Format data dalam file presensi tidak ditemukan atau kosong.');
            }

            $this->payrollService->importDurasiMengajarPresensi($penggajian, $daftarSesi);

            return back()->with('success', 'Data durasi mengajar presensi berhasil diimpor dan dikalkulasikan dengan tarif SK.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal memproses file presensi: '.$e->getMessage());
        }
    }

    /**
     * Tambahkan komponen upah fleksibel / manual (Poin 3-9, Tunjangan, atau Potongan).
     */
    public function tambahItem(Request $request, PenggajianTutor $penggajian): RedirectResponse
    {
        if ($penggajian->status !== 'draf') {
            return back()->with('error', 'Penggajian sudah terkunci.');
        }

        $validated = $request->validate([
            'jenis_kegiatan' => 'required|string|max:100',
            'deskripsi' => 'required|string|max:255',
            'volume' => 'required|integer|min:1',
            'tarif_satuan' => 'required|numeric|min:0',
            'tipe_nilai' => 'required|in:penambah,pengurang',
            'sk_penggajian_item_id' => 'nullable|exists:sk_penggajian_item,id',
            'tanggal_kegiatan' => 'nullable|date',
        ]);

        $this->payrollService->tambahItemManual(
            $penggajian,
            $validated['jenis_kegiatan'],
            $validated['deskripsi'],
            (int) $validated['volume'],
            (float) $validated['tarif_satuan'],
            $validated['tipe_nilai'],
            $validated['sk_penggajian_item_id'] ? (int) $validated['sk_penggajian_item_id'] : null,
            $validated['tanggal_kegiatan'] ?? null
        );

        return back()->with('success', 'Komponen upah berhasil ditambahkan.');
    }

    /**
     * Hapus baris rincian komponen penggajian.
     */
    public function hapusItem(PenggajianTutorDetail $detail): RedirectResponse
    {
        $payroll = $detail->penggajian;
        if ($payroll->status !== 'draf') {
            return back()->with('error', 'Penggajian sudah terkunci.');
        }

        $detail->delete();
        $payroll->hitungUlangTotal();

        return back()->with('success', 'Baris rincian berhasil dihapus.');
    }

    /**
     * Finalisasi & Setujui Payroll: Kunci data dan otomatis buat pengeluaran kas di SIMPIKAT.
     */
    public function setujui(Request $request, PenggajianTutor $penggajian): RedirectResponse
    {
        if ($penggajian->status !== 'draf') {
            return back()->with('error', 'Penggajian sudah disetujui sebelumnya.');
        }

        $catatan = $request->input('catatan_admin');
        $kantongKasId = $request->filled('kantong_kas_id') ? (int) $request->input('kantong_kas_id') : null;
        /** @var Pengguna $user */
        $user = Auth::user();

        $this->payrollService->finalisasiDanBukuKas($penggajian, $user, $catatan, $kantongKasId);
        hapus_cache_badge_kepala_sekolah();

        try {
            $penggajian->tutor?->notify(new \App\Notifications\NotifikasiSistem(
                judul: 'Slip Honorarium '.$penggajian->nama_periode.' Disetujui',
                pesan: "Slip gaji {$penggajian->nomor_slip} sebesar Rp ".number_format((float) $penggajian->grand_total_diterima, 0, ',', '.').' telah disetujui dan dicatat di Buku Kas.',
                tautan: route('tutor.slip_gaji.index'),
                kategori: 'keuangan'
            ));
        } catch (\Throwable) {
        }

        return back()->with('success', "Penggajian untuk {$penggajian->tutor->nama} telah disetujui dan otomatis dibukukan ke Kas Keuangan.");
    }

    /**
     * Ajukan ulang draf penggajian yang telah direvisi ke antrean persetujuan Kepala Sekolah.
     */
    public function ajukanUlangKepsek(PenggajianTutor $penggajian): RedirectResponse
    {
        if (! in_array($penggajian->status, ['draf', 'draft'], true)) {
            return back()->with('error', 'Hanya slip berstatus draf yang dapat diajukan ulang ke Kepala Sekolah.');
        }

        $penggajian->hitungUlangTotal();
        $penggajian->update([
            'status' => 'draf',
            'catatan_admin' => 'Telah direvisi oleh Admin Keuangan pada '.now()->format('d/m/Y H:i'),
        ]);

        hapus_cache_badge_kepala_sekolah();

        try {
            $penggajian->loadMissing('tutor');
            $daftarKepsek = Pengguna::where('peran', 'kepala_sekolah')->where('status', 'aktif')->get();
            foreach ($daftarKepsek as $kepsek) {
                $kepsek->notify(new \App\Notifications\NotifikasiSistem(
                    judul: 'Revisi Slip Gaji Siap Ditinjau Ulang',
                    pesan: "Draf slip {$penggajian->nomor_slip} atas nama ".($penggajian->tutor?->nama ?? 'Tutor').' sebesar Rp '.number_format((float) $penggajian->grand_total_diterima, 0, ',', '.').' telah diperbaiki dan diajukan ulang untuk persetujuan.',
                    tautan: route('kepala_sekolah.persetujuan.index', ['tab' => 'penggajian']),
                    kategori: 'keuangan'
                ));
            }
        } catch (\Throwable) {
        }

        return back()->with('success', "Draf slip {$penggajian->nomor_slip} berhasil diajukan ulang ke antrean persetujuan Kepala Sekolah.");
    }

    /**
     * Buka Kunci Penggajian: Kembalikan status ke Draf untuk koreksi atau impor ulang.
     */
    public function bukaKunci(PenggajianTutor $penggajian): RedirectResponse
    {
        try {
            DB::beginTransaction();

            $penggajian = PenggajianTutor::where('id', $penggajian->id)->lockForUpdate()->firstOrFail();

            if ($penggajian->nomor_transaksi_kas) {
                $kas = KeuanganTransaksiKas::where('nomor_transaksi', $penggajian->nomor_transaksi_kas)->first();
                if ($kas) {
                    $kas->hapusJurnalTerkait();
                    $kas->delete();
                }
            }

            $penggajian->update([
                'status' => 'draf',
                'nomor_transaksi_kas' => null,
                'tanggal_bayar' => null,
                'disetujui_oleh' => null,
            ]);

            DB::commit();
            hapus_cache_badge_kepala_sekolah();

            return back()->with('success', "Status penggajian {$penggajian->tutor->nama} dikembalikan ke Draf kerja. Anda dapat mengimpor atau mengedit komponen honorarium kembali.");
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->with('error', 'Gagal membuka kunci penggajian: '.$e->getMessage());
        }
    }

    /**
     * Cetak Slip Gaji Resmi Format A4.
     */
    public function cetakSlip(PenggajianTutor $penggajian): View
    {
        $penggajian->load(['tutor', 'sk.items', 'details.skItem', 'approver']);

        return view('admin.penggajian.slip_gaji_cetak', compact('penggajian'));
    }

    /**
     * Master SK Penggajian Kepala Sekolah: Daftar SK.
     */
    public function skIndex(): View
    {
        $daftarSk = SkPenggajianTutor::withCount('items')->orderByDesc('berlaku_mulai')->get();

        return view('admin.penggajian.sk_index', compact('daftarSk'));
    }

    /**
     * Master SK Penggajian: Simpan SK Baru.
     */
    public function skSimpan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nomor_sk' => 'required|string|max:100',
            'judul_sk' => 'required|string|max:255',
            'berlaku_mulai' => 'required|date',
            'catatan' => 'nullable|string',
        ]);

        SkPenggajianTutor::create([
            ...$validated,
            'is_aktif' => true,
        ]);

        return back()->with('success', 'Dokumen SK Baru berhasil ditambahkan.');
    }

    /**
     * Inisialisasi SK Standar Kepala Sekolah (1 Juli 2024) beserta 16 butir tarifnya.
     */
    public function skInisialisasiDefault(): RedirectResponse
    {
        try {
            (new SkPenggajianTutorSeeder)->run();

            return back()->with('success', 'SK Standar Upah Tutor (1 Juli 2024) beserta 16 butir tarif berhasil diinisialisasi.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal menginisialisasi SK Standar: '.$e->getMessage());
        }
    }

    /**
     * Master SK Penggajian: Detail & Kelola Butir Tarif SK.
     */
    public function skDetail(SkPenggajianTutor $sk): View
    {
        $sk->load('items');

        return view('admin.penggajian.sk_detail', compact('sk'));
    }

    /**
     * Master SK Penggajian: Tambah Butir Tarif Item SK.
     */
    public function skItemSimpan(Request $request, SkPenggajianTutor $sk): RedirectResponse
    {
        $validated = $request->validate([
            'kode_item' => 'required|string|max:50',
            'kategori' => 'required|string|max:50',
            'nama_layanan' => 'required|string|max:255',
            'nominal_tarif' => 'required|numeric|min:0',
            'satuan' => 'required|string|max:50',
            'durasi_menit' => 'nullable|integer',
            'is_abk' => 'nullable|boolean',
            'is_custom_nominal' => 'nullable|boolean',
        ]);

        SkPenggajianItem::create([
            'sk_penggajian_tutor_id' => $sk->id,
            'kode_item' => strtoupper(trim($validated['kode_item'])),
            'kategori' => $validated['kategori'],
            'nama_layanan' => $validated['nama_layanan'],
            'nominal_tarif' => (float) $validated['nominal_tarif'],
            'satuan' => $validated['satuan'],
            'durasi_menit' => ! empty($validated['durasi_menit']) ? (int) $validated['durasi_menit'] : null,
            'is_abk' => (bool) ($request->is_abk ?? false),
            'is_custom_nominal' => (bool) ($request->is_custom_nominal ?? false),
            'urutan' => $sk->items()->count() + 1,
        ]);

        return back()->with('success', 'Butir tarif SK berhasil ditambahkan.');
    }

    /**
     * Master SK Penggajian: Hapus Butir Tarif Item SK.
     */
    public function skItemHapus(SkPenggajianItem $item): RedirectResponse
    {
        $item->delete();

        return back()->with('success', 'Butir tarif SK berhasil dihapus.');
    }
}
