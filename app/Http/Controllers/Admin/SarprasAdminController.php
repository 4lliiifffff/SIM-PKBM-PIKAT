<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BahanAjar;
use App\Models\InventarisPeralatan;
use App\Models\KepemilikanGedung;
use App\Models\MataPelajaran;
use App\Models\Ruangan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SarprasAdminController extends Controller
{
    public function index(): View
    {
        $inventaris      = InventarisPeralatan::latest()->paginate(15, pageName: 'halaman_inventaris');
        $bahanAjar       = BahanAjar::with('mataPelajaran')->latest()->paginate(15, pageName: 'halaman_bahan');
        $ruangan         = Ruangan::latest()->get();
        $gedung          = KepemilikanGedung::latest()->get();
        $mataPelajaran   = MataPelajaran::orderBy('nama_mapel')->get();

        // Ringkasan statistik
        $statistik = [
            'total_peralatan'     => InventarisPeralatan::count(),
            'kondisi_baik'        => InventarisPeralatan::where('kondisi', 'baik')->count(),
            'total_bahan_ajar'    => BahanAjar::count(),
            'total_ruangan'       => Ruangan::count(),
            'total_luas_m2'       => Ruangan::sum('luas_m2'),
        ];

        return view('admin.akreditasi.sarpras', compact(
            'inventaris', 'bahanAjar', 'ruangan', 'gedung', 'mataPelajaran', 'statistik',
        ));
    }

    // ── Inventaris Peralatan ──────────────────────────────────────────────────

    public function simpanInventaris(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_alat'         => ['required', 'string', 'max:255'],
            'kode_alat'         => ['nullable', 'string', 'max:50'],
            'jenis'             => ['required', 'in:pembelajaran,praktik,kantor,lainnya'],
            'jumlah'            => ['required', 'integer', 'min:1'],
            'kondisi'           => ['required', 'in:baik,rusak_ringan,rusak_berat'],
            'tahun_pengadaan'   => ['nullable', 'integer', 'min:1900', 'max:' . (date('Y') + 1)],
            'sumber_pengadaan'  => ['nullable', 'string', 'max:255'],
            'keterangan'        => ['nullable', 'string'],
        ]);

        InventarisPeralatan::create($validated);

        return redirect()->route('admin.akreditasi.sarpras.index')
            ->with('sukses', 'Inventaris peralatan berhasil ditambahkan.');
    }

    public function updateInventaris(Request $request, InventarisPeralatan $inventarisPeralatan): RedirectResponse
    {
        $validated = $request->validate([
            'nama_alat'         => ['required', 'string', 'max:255'],
            'kode_alat'         => ['nullable', 'string', 'max:50'],
            'jenis'             => ['required', 'in:pembelajaran,praktik,kantor,lainnya'],
            'jumlah'            => ['required', 'integer', 'min:1'],
            'kondisi'           => ['required', 'in:baik,rusak_ringan,rusak_berat'],
            'tahun_pengadaan'   => ['nullable', 'integer', 'min:1900', 'max:' . (date('Y') + 1)],
            'sumber_pengadaan'  => ['nullable', 'string', 'max:255'],
            'keterangan'        => ['nullable', 'string'],
        ]);

        $inventarisPeralatan->update($validated);

        return redirect()->route('admin.akreditasi.sarpras.index')
            ->with('sukses', 'Data inventaris berhasil diperbarui.');
    }

    public function hapusInventaris(InventarisPeralatan $inventarisPeralatan): RedirectResponse
    {
        $inventarisPeralatan->delete();
        return redirect()->route('admin.akreditasi.sarpras.index')
            ->with('sukses', 'Data inventaris berhasil dihapus.');
    }

    // ── Bahan Ajar ────────────────────────────────────────────────────────────

    public function simpanBahanAjar(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'mata_pelajaran_id' => ['nullable', 'exists:mata_pelajaran,id'],
            'judul'             => ['required', 'string', 'max:255'],
            'jenis'             => ['required', 'in:buku,modul,lks,digital,lainnya'],
            'pengarang'         => ['nullable', 'string', 'max:255'],
            'penerbit'          => ['nullable', 'string', 'max:255'],
            'tahun_terbit'      => ['nullable', 'integer', 'min:1900', 'max:' . date('Y')],
            'jumlah_eksemplar'  => ['nullable', 'integer', 'min:1'],
            'isbn'              => ['nullable', 'string', 'max:30'],
        ]);

        $dokumenUrl = null;
        if ($request->hasFile('file_dokumen')) {
            $dokumenUrl = $request->file('file_dokumen')
                ->store('akreditasi/bahan-ajar', 'public');
        }

        BahanAjar::create(array_merge($validated, ['dokumen_url' => $dokumenUrl]));

        return redirect()->route('admin.akreditasi.sarpras.index')
            ->with('sukses', 'Bahan ajar berhasil ditambahkan.');
    }

    public function updateBahanAjar(Request $request, BahanAjar $bahanAjar): RedirectResponse
    {
        $validated = $request->validate([
            'mata_pelajaran_id' => ['nullable', 'exists:mata_pelajaran,id'],
            'judul'             => ['required', 'string', 'max:255'],
            'jenis'             => ['required', 'in:buku,modul,lks,digital,lainnya'],
            'pengarang'         => ['nullable', 'string', 'max:255'],
            'penerbit'          => ['nullable', 'string', 'max:255'],
            'tahun_terbit'      => ['nullable', 'integer', 'min:1900', 'max:' . date('Y')],
            'jumlah_eksemplar'  => ['nullable', 'integer', 'min:1'],
            'isbn'              => ['nullable', 'string', 'max:30'],
        ]);

        if ($request->hasFile('file_dokumen')) {
            if ($bahanAjar->dokumen_url) {
                Storage::disk('public')->delete($bahanAjar->dokumen_url);
            }
            $validated['dokumen_url'] = $request->file('file_dokumen')
                ->store('akreditasi/bahan-ajar', 'public');
        }

        $bahanAjar->update($validated);

        return redirect()->route('admin.akreditasi.sarpras.index')
            ->with('sukses', 'Bahan ajar berhasil diperbarui.');
    }

    public function hapusBahanAjar(BahanAjar $bahanAjar): RedirectResponse
    {
        if ($bahanAjar->dokumen_url) {
            Storage::disk('public')->delete($bahanAjar->dokumen_url);
        }
        $bahanAjar->delete();
        return redirect()->route('admin.akreditasi.sarpras.index')
            ->with('sukses', 'Bahan ajar berhasil dihapus.');
    }

    // ── Ruangan ───────────────────────────────────────────────────────────────

    public function simpanRuangan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_ruangan' => ['required', 'string', 'max:255'],
            'jenis'        => ['required', 'in:kantor,belajar,praktik,perpustakaan,toilet,gudang,lainnya'],
            'luas_m2'      => ['nullable', 'numeric', 'min:0'],
            'kapasitas'    => ['nullable', 'integer', 'min:0'],
            'kondisi'      => ['required', 'in:baik,cukup,kurang'],
            'keterangan'   => ['nullable', 'string'],
        ]);

        Ruangan::create($validated);

        return redirect()->route('admin.akreditasi.sarpras.index')
            ->with('sukses', 'Data ruangan berhasil ditambahkan.');
    }

    public function updateRuangan(Request $request, Ruangan $ruangan): RedirectResponse
    {
        $validated = $request->validate([
            'nama_ruangan' => ['required', 'string', 'max:255'],
            'jenis'        => ['required', 'in:kantor,belajar,praktik,perpustakaan,toilet,gudang,lainnya'],
            'luas_m2'      => ['nullable', 'numeric', 'min:0'],
            'kapasitas'    => ['nullable', 'integer', 'min:0'],
            'kondisi'      => ['required', 'in:baik,cukup,kurang'],
            'keterangan'   => ['nullable', 'string'],
        ]);

        $ruangan->update($validated);

        return redirect()->route('admin.akreditasi.sarpras.index')
            ->with('sukses', 'Data ruangan berhasil diperbarui.');
    }

    public function hapusRuangan(Ruangan $ruangan): RedirectResponse
    {
        $ruangan->delete();
        return redirect()->route('admin.akreditasi.sarpras.index')
            ->with('sukses', 'Data ruangan berhasil dihapus.');
    }

    // ── Kepemilikan Gedung ────────────────────────────────────────────────────

    public function simpanGedung(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_gedung'         => ['required', 'string', 'max:255'],
            'alamat'              => ['nullable', 'string'],
            'status'              => ['required', 'in:milik_sendiri,pemerintah,sewa,pinjam,wakaf'],
            'luas_tanah_m2'       => ['nullable', 'numeric', 'min:0'],
            'luas_bangunan_m2'    => ['nullable', 'numeric', 'min:0'],
            'tanggal_sertifikat'  => ['nullable', 'date'],
            'nomor_sertifikat'    => ['nullable', 'string', 'max:100'],
            'keterangan'          => ['nullable', 'string'],
        ]);

        $dokumenUrl = null;
        if ($request->hasFile('dokumen')) {
            $dokumenUrl = $request->file('dokumen')
                ->store('akreditasi/gedung', 'public');
        }

        KepemilikanGedung::create(array_merge($validated, ['dokumen_url' => $dokumenUrl]));

        return redirect()->route('admin.akreditasi.sarpras.index')
            ->with('sukses', 'Data kepemilikan gedung berhasil ditambahkan.');
    }

    public function updateGedung(Request $request, KepemilikanGedung $kepemilikanGedung): RedirectResponse
    {
        $validated = $request->validate([
            'nama_gedung'         => ['required', 'string', 'max:255'],
            'alamat'              => ['nullable', 'string'],
            'status'              => ['required', 'in:milik_sendiri,pemerintah,sewa,pinjam,wakaf'],
            'luas_tanah_m2'       => ['nullable', 'numeric', 'min:0'],
            'luas_bangunan_m2'    => ['nullable', 'numeric', 'min:0'],
            'tanggal_sertifikat'  => ['nullable', 'date'],
            'nomor_sertifikat'    => ['nullable', 'string', 'max:100'],
            'keterangan'          => ['nullable', 'string'],
        ]);

        if ($request->hasFile('dokumen')) {
            if ($kepemilikanGedung->dokumen_url) {
                Storage::disk('public')->delete($kepemilikanGedung->dokumen_url);
            }
            $validated['dokumen_url'] = $request->file('dokumen')
                ->store('akreditasi/gedung', 'public');
        }

        $kepemilikanGedung->update($validated);

        return redirect()->route('admin.akreditasi.sarpras.index')
            ->with('sukses', 'Data kepemilikan gedung berhasil diperbarui.');
    }

    public function hapusGedung(KepemilikanGedung $kepemilikanGedung): RedirectResponse
    {
        if ($kepemilikanGedung->dokumen_url) {
            Storage::disk('public')->delete($kepemilikanGedung->dokumen_url);
        }
        $kepemilikanGedung->delete();
        return redirect()->route('admin.akreditasi.sarpras.index')
            ->with('sukses', 'Data gedung berhasil dihapus.');
    }
}
