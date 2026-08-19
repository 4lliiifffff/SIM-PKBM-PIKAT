<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BukuKas;
use App\Models\KeikutsertaanUjianNasional;
use App\Models\LaporanKeuangan;
use App\Models\Penghargaan;
use App\Models\SumberDana;
use App\Models\TahunAjaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class KeuanganAdminController extends Controller
{
    public function index(): View
    {
        $sumberDana      = SumberDana::orderByDesc('tahun')->get();
        $bukuKas         = BukuKas::orderByDesc('tanggal')->paginate(20);
        $laporanKeuangan = LaporanKeuangan::orderByDesc('periode_selesai')->get();
        $penghargaan     = Penghargaan::orderByDesc('tahun')->paginate(15, pageName: 'halaman_penghargaan');
        $ujianNasional   = KeikutsertaanUjianNasional::with('tahunAjaran')->latest()->get();
        $tahunAjaran     = TahunAjaran::orderByDesc('tanggal_mulai')->get();

        // Ringkasan keuangan
        $ringkasan = [
            'total_kas_masuk'   => BukuKas::where('jenis', 'masuk')->sum('jumlah'),
            'total_kas_keluar'  => BukuKas::where('jenis', 'keluar')->sum('jumlah'),
            'saldo_terakhir'    => BukuKas::latest('tanggal')->value('saldo') ?? 0,
            'total_penghargaan' => Penghargaan::count(),
        ];

        return view('admin.akreditasi.keuangan.index', compact(
            'sumberDana', 'bukuKas', 'laporanKeuangan', 'penghargaan', 'ujianNasional',
            'tahunAjaran', 'ringkasan'
        ));
    }

    // ── Sumber Dana ───────────────────────────────────────────────────────────

    public function simpanSumberDana(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tahun'       => ['required', 'integer', 'min:2000', 'max:2100'],
            'jenis'       => ['required', 'in:pemerintah_pusat,pemerintah_daerah,csr,swadana,hibah,lainnya'],
            'nama_sumber' => ['required', 'string', 'max:255'],
            'jumlah'      => ['required', 'integer', 'min:0'],
            'keterangan'  => ['nullable', 'string'],
        ]);

        $dokumenUrl = null;
        if ($request->hasFile('dokumen')) {
            $dokumenUrl = $request->file('dokumen')->store('akreditasi/keuangan', 'public');
        }

        SumberDana::create(array_merge($validated, ['dokumen_url' => $dokumenUrl]));

        return redirect()->route('admin.akreditasi.keuangan.index')
            ->with('sukses', 'Sumber dana berhasil ditambahkan.');
    }

    public function updateSumberDana(Request $request, SumberDana $sumberDana): RedirectResponse
    {
        $validated = $request->validate([
            'tahun'       => ['required', 'integer', 'min:2000', 'max:2100'],
            'jenis'       => ['required', 'in:pemerintah_pusat,pemerintah_daerah,csr,swadana,hibah,lainnya'],
            'nama_sumber' => ['required', 'string', 'max:255'],
            'jumlah'      => ['required', 'integer', 'min:0'],
            'keterangan'  => ['nullable', 'string'],
        ]);

        if ($request->hasFile('dokumen')) {
            if ($sumberDana->dokumen_url) {
                Storage::disk('public')->delete($sumberDana->dokumen_url);
            }
            $validated['dokumen_url'] = $request->file('dokumen')->store('akreditasi/keuangan', 'public');
        }

        $sumberDana->update($validated);

        return redirect()->route('admin.akreditasi.keuangan.index')
            ->with('sukses', 'Sumber dana berhasil diperbarui.');
    }

    public function hapusSumberDana(SumberDana $sumberDana): RedirectResponse
    {
        if ($sumberDana->dokumen_url) {
            Storage::disk('public')->delete($sumberDana->dokumen_url);
        }
        $sumberDana->delete();
        return redirect()->route('admin.akreditasi.keuangan.index')
            ->with('sukses', 'Sumber dana berhasil dihapus.');
    }

    // ── Buku Kas ──────────────────────────────────────────────────────────────

    public function simpanBukuKas(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal'    => ['required', 'date'],
            'jenis'      => ['required', 'in:masuk,keluar'],
            'kode_akun'  => ['nullable', 'string', 'max:20'],
            'keterangan' => ['required', 'string'],
            'jumlah'     => ['required', 'integer', 'min:1'],
        ]);

        // Hitung saldo otomatis
        $saldoTerakhir = BukuKas::latest('tanggal')->value('saldo') ?? 0;
        $saldo = $validated['jenis'] === 'masuk'
            ? $saldoTerakhir + $validated['jumlah']
            : $saldoTerakhir - $validated['jumlah'];

        $buktiUrl = null;
        if ($request->hasFile('bukti')) {
            $buktiUrl = $request->file('bukti')->store('akreditasi/kas', 'public');
        }

        BukuKas::create(array_merge($validated, ['saldo' => $saldo, 'bukti_url' => $buktiUrl]));

        return redirect()->route('admin.akreditasi.keuangan.index')
            ->with('sukses', 'Transaksi kas berhasil dicatat.');
    }

    public function updateBukuKas(Request $request, BukuKas $bukuKas): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal'    => ['required', 'date'],
            'jenis'      => ['required', 'in:masuk,keluar'],
            'kode_akun'  => ['nullable', 'string', 'max:20'],
            'keterangan' => ['required', 'string'],
            'jumlah'     => ['required', 'integer', 'min:1'],
        ]);

        if ($request->hasFile('bukti')) {
            if ($bukuKas->bukti_url) {
                Storage::disk('public')->delete($bukuKas->bukti_url);
            }
            $validated['bukti_url'] = $request->file('bukti')->store('akreditasi/kas', 'public');
        }

        $bukuKas->update($validated);

        return redirect()->route('admin.akreditasi.keuangan.index')
            ->with('sukses', 'Transaksi kas berhasil diperbarui.');
    }

    public function hapusBukuKas(BukuKas $bukuKas): RedirectResponse
    {
        if ($bukuKas->bukti_url) {
            Storage::disk('public')->delete($bukuKas->bukti_url);
        }
        $bukuKas->delete();
        return redirect()->route('admin.akreditasi.keuangan.index')
            ->with('sukses', 'Transaksi kas berhasil dihapus.');
    }

    // ── Laporan Keuangan ──────────────────────────────────────────────────────

    public function simpanLaporan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'judul_laporan'     => ['required', 'string', 'max:255'],
            'periode_mulai'     => ['required', 'date'],
            'periode_selesai'   => ['required', 'date', 'after_or_equal:periode_mulai'],
            'total_pemasukan'   => ['nullable', 'integer', 'min:0'],
            'total_pengeluaran' => ['nullable', 'integer', 'min:0'],
            'saldo_akhir'       => ['nullable', 'integer'],
            'penerima_laporan'  => ['nullable', 'array'],
            'catatan'           => ['nullable', 'string'],
        ]);

        $dokumenUrl = null;
        if ($request->hasFile('dokumen')) {
            $dokumenUrl = $request->file('dokumen')->store('akreditasi/laporan-keuangan', 'public');
        }

        LaporanKeuangan::create(array_merge($validated, ['dokumen_url' => $dokumenUrl]));

        return redirect()->route('admin.akreditasi.keuangan.index')
            ->with('sukses', 'Laporan keuangan berhasil ditambahkan.');
    }

    public function updateLaporan(Request $request, LaporanKeuangan $laporanKeuangan): RedirectResponse
    {
        $validated = $request->validate([
            'judul_laporan'     => ['required', 'string', 'max:255'],
            'periode_mulai'     => ['required', 'date'],
            'periode_selesai'   => ['required', 'date', 'after_or_equal:periode_mulai'],
            'total_pemasukan'   => ['nullable', 'integer', 'min:0'],
            'total_pengeluaran' => ['nullable', 'integer', 'min:0'],
            'saldo_akhir'       => ['nullable', 'integer'],
            'catatan'           => ['nullable', 'string'],
        ]);

        if ($request->hasFile('dokumen')) {
            if ($laporanKeuangan->dokumen_url) {
                Storage::disk('public')->delete($laporanKeuangan->dokumen_url);
            }
            $validated['dokumen_url'] = $request->file('dokumen')->store('akreditasi/laporan-keuangan', 'public');
        }

        $laporanKeuangan->update($validated);

        return redirect()->route('admin.akreditasi.keuangan.index')
            ->with('sukses', 'Laporan keuangan berhasil diperbarui.');
    }

    public function hapusLaporan(LaporanKeuangan $laporanKeuangan): RedirectResponse
    {
        if ($laporanKeuangan->dokumen_url) {
            Storage::disk('public')->delete($laporanKeuangan->dokumen_url);
        }
        $laporanKeuangan->delete();
        return redirect()->route('admin.akreditasi.keuangan.index')
            ->with('sukses', 'Laporan keuangan berhasil dihapus.');
    }

    // ── Penghargaan (Fase G) ──────────────────────────────────────────────────

    public function simpanPenghargaan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'penerima_tipe'    => ['required', 'in:pendidik,peserta_didik,tendik,lembaga'],
            'penerima_id'      => ['nullable', 'integer'],
            'nama_penerima'    => ['nullable', 'string', 'max:255'],
            'nama_penghargaan' => ['required', 'string', 'max:255'],
            'pemberi'          => ['required', 'string', 'max:255'],
            'tingkat'          => ['required', 'in:lokal,regional,nasional,internasional'],
            'tahun'            => ['required', 'integer', 'min:1990', 'max:' . date('Y')],
            'tanggal'          => ['nullable', 'date'],
            'keterangan'       => ['nullable', 'string'],
        ]);

        $dokumenUrl = null;
        if ($request->hasFile('dokumen')) {
            $dokumenUrl = $request->file('dokumen')->store('akreditasi/penghargaan', 'public');
        }

        Penghargaan::create(array_merge($validated, ['dokumen_url' => $dokumenUrl]));

        return redirect()->route('admin.akreditasi.keuangan.index')
            ->with('sukses', 'Data penghargaan berhasil ditambahkan.');
    }

    public function updatePenghargaan(Request $request, Penghargaan $penghargaan): RedirectResponse
    {
        $validated = $request->validate([
            'penerima_tipe'    => ['required', 'in:pendidik,peserta_didik,tendik,lembaga'],
            'nama_penerima'    => ['nullable', 'string', 'max:255'],
            'nama_penghargaan' => ['required', 'string', 'max:255'],
            'pemberi'          => ['required', 'string', 'max:255'],
            'tingkat'          => ['required', 'in:lokal,regional,nasional,internasional'],
            'tahun'            => ['required', 'integer', 'min:1990', 'max:' . date('Y')],
            'tanggal'          => ['nullable', 'date'],
            'keterangan'       => ['nullable', 'string'],
        ]);

        if ($request->hasFile('dokumen')) {
            if ($penghargaan->dokumen_url) {
                Storage::disk('public')->delete($penghargaan->dokumen_url);
            }
            $validated['dokumen_url'] = $request->file('dokumen')->store('akreditasi/penghargaan', 'public');
        }

        $penghargaan->update($validated);

        return redirect()->route('admin.akreditasi.keuangan.index')
            ->with('sukses', 'Data penghargaan berhasil diperbarui.');
    }

    public function hapusPenghargaan(Penghargaan $penghargaan): RedirectResponse
    {
        if ($penghargaan->dokumen_url) {
            Storage::disk('public')->delete($penghargaan->dokumen_url);
        }
        $penghargaan->delete();
        return redirect()->route('admin.akreditasi.keuangan.index')
            ->with('sukses', 'Data penghargaan berhasil dihapus.');
    }

    // ── Ujian Nasional (Fase G) ───────────────────────────────────────────────

    public function simpanUjianNasional(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tahun_ajaran_id'   => ['required', 'exists:tahun_ajaran,id'],
            'jenis'             => ['required', 'in:UN,UNPK,Asesmen_Nasional,Evaluasi_Akhir'],
            'program_pendidikan'=> ['nullable', 'string', 'max:255'],
            'jumlah_peserta'    => ['required', 'integer', 'min:0'],
            'jumlah_lulus'      => ['required', 'integer', 'min:0', 'lte:jumlah_peserta'],
            'keterangan'        => ['nullable', 'string'],
        ]);

        $dokumenUrl = null;
        if ($request->hasFile('dokumen')) {
            $dokumenUrl = $request->file('dokumen')->store('akreditasi/ujian-nasional', 'public');
        }

        KeikutsertaanUjianNasional::create(array_merge($validated, ['dokumen_url' => $dokumenUrl]));

        return redirect()->route('admin.akreditasi.keuangan.index')
            ->with('sukses', 'Data keikutsertaan ujian nasional berhasil ditambahkan.');
    }

    public function updateUjianNasional(Request $request, KeikutsertaanUjianNasional $keikutsertaanUjianNasional): RedirectResponse
    {
        $validated = $request->validate([
            'tahun_ajaran_id'   => ['required', 'exists:tahun_ajaran,id'],
            'jenis'             => ['required', 'in:UN,UNPK,Asesmen_Nasional,Evaluasi_Akhir'],
            'program_pendidikan'=> ['nullable', 'string', 'max:255'],
            'jumlah_peserta'    => ['required', 'integer', 'min:0'],
            'jumlah_lulus'      => ['required', 'integer', 'min:0', 'lte:jumlah_peserta'],
            'keterangan'        => ['nullable', 'string'],
        ]);

        if ($request->hasFile('dokumen')) {
            if ($keikutsertaanUjianNasional->dokumen_url) {
                Storage::disk('public')->delete($keikutsertaanUjianNasional->dokumen_url);
            }
            $validated['dokumen_url'] = $request->file('dokumen')->store('akreditasi/ujian-nasional', 'public');
        }

        $keikutsertaanUjianNasional->update($validated);

        return redirect()->route('admin.akreditasi.keuangan.index')
            ->with('sukses', 'Data keikutsertaan ujian nasional berhasil diperbarui.');
    }

    public function hapusUjianNasional(KeikutsertaanUjianNasional $keikutsertaanUjianNasional): RedirectResponse
    {
        if ($keikutsertaanUjianNasional->dokumen_url) {
            Storage::disk('public')->delete($keikutsertaanUjianNasional->dokumen_url);
        }
        $keikutsertaanUjianNasional->delete();
        return redirect()->route('admin.akreditasi.keuangan.index')
            ->with('sukses', 'Data ujian nasional berhasil dihapus.');
    }
}
