<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\IdentifikasiKebutuhanBelajar;
use App\Models\JadwalKegiatan;
use App\Models\MonevInternal;
use App\Models\ProgramPendidikan;
use App\Models\RencanaKerja;
use App\Models\TahunAjaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PengelolaanAdminController extends Controller
{
    public function index(): View
    {
        $rencanaKerja = RencanaKerja::orderByDesc('tahun')->get();
        $ikbm = IdentifikasiKebutuhanBelajar::latest('tanggal_pelaksanaan')->paginate(10, pageName: 'halaman_ikbm');
        $jadwal = JadwalKegiatan::orderBy('tanggal_mulai')->paginate(15, pageName: 'halaman_jadwal');
        $monev = MonevInternal::with('tahunAjaran')->latest('tanggal')->paginate(10, pageName: 'halaman_monev');
        $program = ProgramPendidikan::orderBy('judul')->get();
        $tahunAjaran = TahunAjaran::orderByDesc('tanggal_mulai')->get();

        return view('admin.akreditasi.pengelolaan', compact(
            'rencanaKerja', 'ikbm', 'jadwal', 'monev', 'program', 'tahunAjaran',
        ));
    }

    // ── Rencana Kerja ─────────────────────────────────────────────────────────

    public function simpanRencanaKerja(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'jenis' => ['required', 'in:tahunan,5_tahun'],
            'tahun' => ['required', 'integer', 'min:2000', 'max:2100'],
            'judul' => ['required', 'string', 'max:255'],
            'isi_rencana' => ['nullable', 'array'],
            'anggaran_total' => ['nullable', 'integer', 'min:0'],
            'dokumen' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,odt', 'max:20480'],
        ]);

        $dokumenUrl = null;
        if ($request->hasFile('dokumen')) {
            $dokumenUrl = $request->file('dokumen')->store('akreditasi/rencana-kerja', 'public');
        }

        RencanaKerja::create(array_merge($validated, ['dokumen_url' => $dokumenUrl]));

        return redirect()->route('admin.akreditasi.pengelolaan.index')
            ->with('sukses', 'Rencana kerja berhasil ditambahkan.');
    }

    public function updateRencanaKerja(Request $request, RencanaKerja $rencanaKerja): RedirectResponse
    {
        $validated = $request->validate([
            'jenis' => ['required', 'in:tahunan,5_tahun'],
            'tahun' => ['required', 'integer', 'min:2000', 'max:2100'],
            'judul' => ['required', 'string', 'max:255'],
            'isi_rencana' => ['nullable', 'array'],
            'anggaran_total' => ['nullable', 'integer', 'min:0'],
            'dokumen' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,odt', 'max:20480'],
        ]);

        if ($request->hasFile('dokumen')) {
            if ($rencanaKerja->dokumen_url) {
                Storage::disk('public')->delete($rencanaKerja->dokumen_url);
            }
            $validated['dokumen_url'] = $request->file('dokumen')->store('akreditasi/rencana-kerja', 'public');
        }

        $rencanaKerja->update($validated);

        return redirect()->route('admin.akreditasi.pengelolaan.index')
            ->with('sukses', 'Rencana kerja berhasil diperbarui.');
    }

    public function hapusRencanaKerja(RencanaKerja $rencanaKerja): RedirectResponse
    {
        if ($rencanaKerja->dokumen_url) {
            Storage::disk('public')->delete($rencanaKerja->dokumen_url);
        }
        $rencanaKerja->delete();

        return redirect()->route('admin.akreditasi.pengelolaan.index')
            ->with('sukses', 'Rencana kerja berhasil dihapus.');
    }

    // ── IKBM ─────────────────────────────────────────────────────────────────

    public function simpanIkbm(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal_pelaksanaan' => ['required', 'date'],
            'wilayah' => ['nullable', 'string', 'max:255'],
            'metode' => ['required', 'in:survei,wawancara,fgd,observasi,lainnya'],
            'hasil_identifikasi' => ['nullable', 'string'],
            'program_ditetapkan' => ['nullable', 'array'],
            'jumlah_peserta_masyarakat' => ['nullable', 'integer', 'min:0'],
            'keterangan' => ['nullable', 'string'],
            'dokumen' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,odt,jpg,jpeg,png,webp', 'max:20480'],
            'program_ids' => ['nullable', 'array'],
            'program_ids.*' => ['exists:program_pendidikan,id'],
        ]);

        $dokumenUrl = null;
        if ($request->hasFile('dokumen')) {
            $dokumenUrl = $request->file('dokumen')->store('akreditasi/ikbm', 'public');
        }

        $programIds = $validated['program_ids'] ?? [];
        unset($validated['program_ids']);

        $ikbm = IdentifikasiKebutuhanBelajar::create(array_merge($validated, ['dokumen_url' => $dokumenUrl]));

        if ($programIds) {
            $ikbm->programPendidikan()->sync($programIds);
        }

        return redirect()->route('admin.akreditasi.pengelolaan.index')
            ->with('sukses', 'Data IKBM berhasil ditambahkan.');
    }

    public function updateIkbm(Request $request, IdentifikasiKebutuhanBelajar $identifikasiKebutuhanBelajar): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal_pelaksanaan' => ['required', 'date'],
            'wilayah' => ['nullable', 'string', 'max:255'],
            'metode' => ['required', 'in:survei,wawancara,fgd,observasi,lainnya'],
            'hasil_identifikasi' => ['nullable', 'string'],
            'program_ditetapkan' => ['nullable', 'array'],
            'jumlah_peserta_masyarakat' => ['nullable', 'integer', 'min:0'],
            'keterangan' => ['nullable', 'string'],
            'dokumen' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,odt,jpg,jpeg,png,webp', 'max:20480'],
        ]);

        if ($request->hasFile('dokumen')) {
            if ($identifikasiKebutuhanBelajar->dokumen_url) {
                Storage::disk('public')->delete($identifikasiKebutuhanBelajar->dokumen_url);
            }
            $validated['dokumen_url'] = $request->file('dokumen')->store('akreditasi/ikbm', 'public');
        }

        $identifikasiKebutuhanBelajar->update($validated);

        return redirect()->route('admin.akreditasi.pengelolaan.index')
            ->with('sukses', 'Data IKBM berhasil diperbarui.');
    }

    public function hapusIkbm(IdentifikasiKebutuhanBelajar $identifikasiKebutuhanBelajar): RedirectResponse
    {
        $identifikasiKebutuhanBelajar->programPendidikan()->detach();
        if ($identifikasiKebutuhanBelajar->dokumen_url) {
            Storage::disk('public')->delete($identifikasiKebutuhanBelajar->dokumen_url);
        }
        $identifikasiKebutuhanBelajar->delete();

        return redirect()->route('admin.akreditasi.pengelolaan.index')
            ->with('sukses', 'Data IKBM berhasil dihapus.');
    }

    // ── Jadwal Kegiatan ───────────────────────────────────────────────────────

    public function simpanJadwal(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kegiatan' => ['required', 'string', 'max:255'],
            'jenis_kegiatan' => ['nullable', 'string', 'max:255'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'penanggung_jawab' => ['nullable', 'string', 'max:255'],
            'lokasi' => ['nullable', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
            'dokumentasi' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
        ]);

        $dokumentasiUrl = null;
        if ($request->hasFile('dokumentasi')) {
            $dokumentasiUrl = $request->file('dokumentasi')->store('akreditasi/jadwal', 'public');
        }

        JadwalKegiatan::create(array_merge($validated, ['dokumentasi_url' => $dokumentasiUrl]));

        return redirect()->route('admin.akreditasi.pengelolaan.index')
            ->with('sukses', 'Jadwal kegiatan berhasil ditambahkan.');
    }

    public function updateJadwal(Request $request, JadwalKegiatan $jadwalKegiatan): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kegiatan' => ['required', 'string', 'max:255'],
            'jenis_kegiatan' => ['nullable', 'string', 'max:255'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'penanggung_jawab' => ['nullable', 'string', 'max:255'],
            'lokasi' => ['nullable', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
            'dokumentasi' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
        ]);

        if ($request->hasFile('dokumentasi')) {
            if ($jadwalKegiatan->dokumentasi_url) {
                Storage::disk('public')->delete($jadwalKegiatan->dokumentasi_url);
            }
            $validated['dokumentasi_url'] = $request->file('dokumentasi')->store('akreditasi/jadwal', 'public');
        }

        $jadwalKegiatan->update($validated);

        return redirect()->route('admin.akreditasi.pengelolaan.index')
            ->with('sukses', 'Jadwal kegiatan berhasil diperbarui.');
    }

    public function hapusJadwal(JadwalKegiatan $jadwalKegiatan): RedirectResponse
    {
        if ($jadwalKegiatan->dokumentasi_url) {
            Storage::disk('public')->delete($jadwalKegiatan->dokumentasi_url);
        }
        $jadwalKegiatan->delete();

        return redirect()->route('admin.akreditasi.pengelolaan.index')
            ->with('sukses', 'Jadwal kegiatan berhasil dihapus.');
    }

    // ── Monev Internal ────────────────────────────────────────────────────────

    public function simpanMonev(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tahun_ajaran_id' => ['nullable', 'exists:tahun_ajaran,id'],
            'tanggal' => ['required', 'date'],
            'aspek_dinilai' => ['nullable', 'array'],
            'metode' => ['required', 'in:kunjungan,laporan,diskusi,angket,lainnya'],
            'petugas_monev' => ['nullable', 'string', 'max:255'],
            'temuan' => ['nullable', 'string'],
            'rekomendasi' => ['nullable', 'string'],
            'laporan' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,odt', 'max:20480'],
        ]);

        $laporanUrl = null;
        if ($request->hasFile('laporan')) {
            $laporanUrl = $request->file('laporan')->store('akreditasi/monev', 'public');
        }

        MonevInternal::create(array_merge($validated, ['laporan_url' => $laporanUrl]));

        return redirect()->route('admin.akreditasi.pengelolaan.index')
            ->with('sukses', 'Data monev berhasil ditambahkan.');
    }

    public function updateMonev(Request $request, MonevInternal $monevInternal): RedirectResponse
    {
        $validated = $request->validate([
            'tahun_ajaran_id' => ['nullable', 'exists:tahun_ajaran,id'],
            'tanggal' => ['required', 'date'],
            'aspek_dinilai' => ['nullable', 'array'],
            'metode' => ['required', 'in:kunjungan,laporan,diskusi,angket,lainnya'],
            'petugas_monev' => ['nullable', 'string', 'max:255'],
            'temuan' => ['nullable', 'string'],
            'rekomendasi' => ['nullable', 'string'],
            'laporan' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,odt', 'max:20480'],
        ]);

        if ($request->hasFile('laporan')) {
            if ($monevInternal->laporan_url) {
                Storage::disk('public')->delete($monevInternal->laporan_url);
            }
            $validated['laporan_url'] = $request->file('laporan')->store('akreditasi/monev', 'public');
        }

        $monevInternal->update($validated);

        return redirect()->route('admin.akreditasi.pengelolaan.index')
            ->with('sukses', 'Data monev berhasil diperbarui.');
    }

    public function hapusMonev(MonevInternal $monevInternal): RedirectResponse
    {
        if ($monevInternal->laporan_url) {
            Storage::disk('public')->delete($monevInternal->laporan_url);
        }
        $monevInternal->delete();

        return redirect()->route('admin.akreditasi.pengelolaan.index')
            ->with('sukses', 'Data monev berhasil dihapus.');
    }
}
