<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PenggajianTutor;
use App\Models\PenggajianTutorDetail;
use App\Models\Pengguna;
use App\Models\SkPenggajianItem;
use App\Models\SkPenggajianTutor;
use App\Services\PenggajianTutorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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

        // Auto-generate poin rapor jika belum ada
        if ($penggajian->status === 'draf' && !$penggajian->details->where('jenis_kegiatan', 'rapor')->count()) {
            $this->payrollService->autoGeneratePoinRapor($penggajian);
            $penggajian->load('details.skItem');
        }

        $skItems = $penggajian->sk->items;

        return view('admin.penggajian.detail', compact('penggajian', 'skItems'));
    }

    /**
     * Buat draf penggajian baru untuk tutor tertentu jika belum ada.
     */
    public function buatDraf(Request $request): RedirectResponse
    {
        $request->validate([
            'tutor_id' => 'required|exists:pengguna,id',
            'bulan'    => 'required|integer|min:1|max:12',
            'tahun'    => 'required|integer|min:2020|max:2035',
        ]);

        $tutor = Pengguna::findOrFail($request->tutor_id);
        $payroll = $this->payrollService->getOrCreateDrafPayroll($tutor, (int) $request->bulan, (int) $request->tahun);

        return redirect()->route('admin.penggajian.detail', $payroll->id)
            ->with('success', "Draf penggajian untuk {$tutor->nama} berhasil disiapkan.");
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
            'file_presensi' => 'required|file|mimes:csv,txt,json,xlsx,xls|max:5120',
        ]);

        $file = $request->file('file_presensi');
        $ext = strtolower($file->getClientOriginalExtension());
        $daftarSesi = [];

        try {
            if ($ext === 'json') {
                $content = file_get_contents($file->getRealPath());
                $json = json_decode((string) $content, true);
                $daftarSesi = $json['data'] ?? $json['sesi_mengajar'] ?? $json ?? [];
            } else {
                // Parsing CSV / TXT sederhana
                $handle = fopen($file->getRealPath(), 'r');
                $header = fgetcsv($handle, 1000, ',');

                while (($row = fgetcsv($handle, 1000, ',')) !== false) {
                    if (count($row) >= 2) {
                        $daftarSesi[] = [
                            'tanggal'       => $row[0] ?? now()->toDateString(),
                            'jenis'         => $row[1] ?? 'komunitas',
                            'durasi_menit'  => isset($row[2]) ? (int) $row[2] : 120,
                            'is_abk'        => isset($row[3]) && in_array(strtolower((string) $row[3]), ['1', 'true', 'ya', 'abk']),
                            'jumlah_rombel' => isset($row[4]) ? (int) $row[4] : 1,
                            'keterangan'    => $row[5] ?? null,
                        ];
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
            return back()->with('error', 'Gagal memproses file presensi: ' . $e->getMessage());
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
            'jenis_kegiatan'        => 'required|string|max:100',
            'deskripsi'             => 'required|string|max:255',
            'volume'                => 'required|integer|min:1',
            'tarif_satuan'          => 'required|numeric|min:0',
            'tipe_nilai'            => 'required|in:penambah,pengurang',
            'sk_penggajian_item_id' => 'nullable|exists:sk_penggajian_item,id',
            'tanggal_kegiatan'      => 'nullable|date',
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
        /** @var Pengguna $user */
        $user = Auth::user();

        $this->payrollService->finalisasiDanBukuKas($penggajian, $user, $catatan);

        return back()->with('success', "Penggajian untuk {$penggajian->tutor->nama} telah disetujui dan otomatis dibukukan ke Kas Keuangan.");
    }

    /**
     * Buka Kunci Penggajian: Kembalikan status ke Draf untuk koreksi atau impor ulang.
     */
    public function bukaKunci(PenggajianTutor $penggajian): RedirectResponse
    {
        $penggajian->update([
            'status' => 'draf',
            'disetujui_oleh' => null,
            'disetujui_pada' => null,
        ]);

        return back()->with('success', "Status penggajian {$penggajian->tutor->nama} dikembalikan ke Draf kerja. Anda dapat mengimpor atau mengedit komponen honorarium kembali.");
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
            'nomor_sk'      => 'required|string|max:100',
            'judul_sk'      => 'required|string|max:255',
            'berlaku_mulai' => 'required|date',
            'catatan'       => 'nullable|string',
        ]);

        SkPenggajianTutor::create([
            ...$validated,
            'is_aktif' => true,
        ]);

        return back()->with('success', 'Dokumen SK Baru berhasil ditambahkan.');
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
            'kode_item'         => 'required|string|max:50',
            'kategori'          => 'required|string|max:50',
            'nama_layanan'      => 'required|string|max:255',
            'nominal_tarif'     => 'required|numeric|min:0',
            'satuan'            => 'required|string|max:50',
            'durasi_menit'      => 'nullable|integer',
            'is_abk'            => 'nullable|boolean',
            'is_custom_nominal' => 'nullable|boolean',
        ]);

        SkPenggajianItem::create([
            'sk_penggajian_tutor_id' => $sk->id,
            'kode_item'              => strtoupper(trim($validated['kode_item'])),
            'kategori'               => $validated['kategori'],
            'nama_layanan'           => $validated['nama_layanan'],
            'nominal_tarif'          => (float) $validated['nominal_tarif'],
            'satuan'                 => $validated['satuan'],
            'durasi_menit'           => !empty($validated['durasi_menit']) ? (int) $validated['durasi_menit'] : null,
            'is_abk'                 => (bool) ($request->is_abk ?? false),
            'is_custom_nominal'      => (bool) ($request->is_custom_nominal ?? false),
            'urutan'                 => $sk->items()->count() + 1,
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
