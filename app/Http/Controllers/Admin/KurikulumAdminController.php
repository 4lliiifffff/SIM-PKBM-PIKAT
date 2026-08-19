<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DesaBinaan;
use App\Models\KalenderPendidikan;
use App\Models\KurikulumProgram;
use App\Models\MataPelajaran;
use App\Models\ProgramPendidikan;
use App\Models\RencanaPembelajaran;
use App\Models\Rombel;
use App\Models\Silabus;
use App\Models\TahunAjaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class KurikulumAdminController extends Controller
{
    public function index(): View
    {
        $kurikulum  = KurikulumProgram::with('programPendidikan')->latest()->get();
        $program    = ProgramPendidikan::orderBy('judul')->get();
        $silabus    = Silabus::with('mataPelajaran')->latest()->paginate(10, pageName: 'halaman_silabus');
        $rpp        = RencanaPembelajaran::with(['mataPelajaran', 'tutor', 'rombel'])->latest()->paginate(10, pageName: 'halaman_rpp');
        $kalender   = KalenderPendidikan::with('tahunAjaran')->orderBy('tanggal_mulai')->get();
        $desaBinaan = DesaBinaan::latest()->get();
        $tahunAjaran = TahunAjaran::orderByDesc('tanggal_mulai')->get();
        $mataPelajaran = MataPelajaran::orderBy('nama_mapel')->get();
        $rombel     = Rombel::orderBy('nama_rombel')->get();

        return view('admin.akreditasi.kurikulum.index', compact(
            'kurikulum', 'program', 'silabus', 'rpp',
            'kalender', 'desaBinaan', 'tahunAjaran', 'mataPelajaran', 'rombel',
        ));
    }

    // ── Kurikulum Program ─────────────────────────────────────────────────────

    public function simpanKurikulum(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'program_pendidikan_id' => ['required', 'exists:program_pendidikan,id'],
            'nama_kurikulum'        => ['required', 'string', 'max:255'],
            'acuan_regulasi'        => ['nullable', 'string', 'max:255'],
            'jam_tatap_muka'        => ['nullable', 'integer', 'min:0'],
            'jam_tutorial'          => ['nullable', 'integer', 'min:0'],
            'jam_mandiri'           => ['nullable', 'integer', 'min:0'],
            'persen_teori'          => ['nullable', 'integer', 'min:0', 'max:100'],
            'persen_praktik'        => ['nullable', 'integer', 'min:0', 'max:100'],
            'tanggal_penetapan'     => ['nullable', 'date'],
            'tanggal_revisi'        => ['nullable', 'date', 'after_or_equal:tanggal_penetapan'],
            'is_aktif'              => ['nullable', 'boolean'],
        ]);

        $dokumenUrl = null;
        if ($request->hasFile('dokumen')) {
            $dokumenUrl = $request->file('dokumen')->store('akreditasi/kurikulum', 'public');
        }

        KurikulumProgram::create(array_merge($validated, ['dokumen_url' => $dokumenUrl]));

        return redirect()->route('admin.akreditasi.kurikulum.index')
            ->with('sukses', 'Kurikulum program berhasil ditambahkan.');
    }

    public function updateKurikulum(Request $request, KurikulumProgram $kurikulumProgram): RedirectResponse
    {
        $validated = $request->validate([
            'program_pendidikan_id' => ['required', 'exists:program_pendidikan,id'],
            'nama_kurikulum'        => ['required', 'string', 'max:255'],
            'acuan_regulasi'        => ['nullable', 'string', 'max:255'],
            'jam_tatap_muka'        => ['nullable', 'integer', 'min:0'],
            'jam_tutorial'          => ['nullable', 'integer', 'min:0'],
            'jam_mandiri'           => ['nullable', 'integer', 'min:0'],
            'persen_teori'          => ['nullable', 'integer', 'min:0', 'max:100'],
            'persen_praktik'        => ['nullable', 'integer', 'min:0', 'max:100'],
            'tanggal_penetapan'     => ['nullable', 'date'],
            'tanggal_revisi'        => ['nullable', 'date', 'after_or_equal:tanggal_penetapan'],
            'is_aktif'              => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('dokumen')) {
            if ($kurikulumProgram->dokumen_url) {
                Storage::disk('public')->delete($kurikulumProgram->dokumen_url);
            }
            $validated['dokumen_url'] = $request->file('dokumen')
                ->store('akreditasi/kurikulum', 'public');
        }

        $kurikulumProgram->update($validated);

        return redirect()->route('admin.akreditasi.kurikulum.index')
            ->with('sukses', 'Kurikulum berhasil diperbarui.');
    }

    public function hapusKurikulum(KurikulumProgram $kurikulumProgram): RedirectResponse
    {
        if ($kurikulumProgram->dokumen_url) {
            Storage::disk('public')->delete($kurikulumProgram->dokumen_url);
        }
        $kurikulumProgram->delete();
        return redirect()->route('admin.akreditasi.kurikulum.index')
            ->with('sukses', 'Kurikulum berhasil dihapus.');
    }

    // ── Silabus ───────────────────────────────────────────────────────────────

    public function simpanSilabus(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'mata_pelajaran_id'    => ['required', 'exists:mata_pelajaran,id'],
            'kurikulum_program_id' => ['nullable', 'exists:kurikulum_program,id'],
            'judul_silabus'        => ['required', 'string', 'max:255'],
            'kompetensi_inti'      => ['nullable', 'string'],
            'kompetensi_dasar'     => ['nullable', 'string'],
            'materi_pembelajaran'  => ['nullable', 'array'],
            'alokasi_waktu'        => ['nullable', 'integer', 'min:0'],
        ]);

        $dokumenUrl = null;
        if ($request->hasFile('dokumen')) {
            $dokumenUrl = $request->file('dokumen')->store('akreditasi/silabus', 'public');
        }

        Silabus::create(array_merge($validated, ['dokumen_url' => $dokumenUrl]));

        return redirect()->route('admin.akreditasi.kurikulum.index')
            ->with('sukses', 'Silabus berhasil ditambahkan.');
    }

    public function updateSilabus(Request $request, Silabus $silabus): RedirectResponse
    {
        $validated = $request->validate([
            'mata_pelajaran_id'    => ['required', 'exists:mata_pelajaran,id'],
            'kurikulum_program_id' => ['nullable', 'exists:kurikulum_program,id'],
            'judul_silabus'        => ['required', 'string', 'max:255'],
            'kompetensi_inti'      => ['nullable', 'string'],
            'kompetensi_dasar'     => ['nullable', 'string'],
            'materi_pembelajaran'  => ['nullable', 'array'],
            'alokasi_waktu'        => ['nullable', 'integer', 'min:0'],
        ]);

        if ($request->hasFile('dokumen')) {
            if ($silabus->dokumen_url) {
                Storage::disk('public')->delete($silabus->dokumen_url);
            }
            $validated['dokumen_url'] = $request->file('dokumen')->store('akreditasi/silabus', 'public');
        }

        $silabus->update($validated);

        return redirect()->route('admin.akreditasi.kurikulum.index')
            ->with('sukses', 'Silabus berhasil diperbarui.');
    }

    public function hapusSilabus(Silabus $silabus): RedirectResponse
    {
        if ($silabus->dokumen_url) {
            Storage::disk('public')->delete($silabus->dokumen_url);
        }
        $silabus->delete();
        return redirect()->route('admin.akreditasi.kurikulum.index')
            ->with('sukses', 'Silabus berhasil dihapus.');
    }

    // ── RPP / Rencana Pembelajaran ────────────────────────────────────────────

    public function simpanRpp(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'mata_pelajaran_id'   => ['required', 'exists:mata_pelajaran,id'],
            'tahun_ajaran_id'     => ['required', 'exists:tahun_ajaran,id'],
            'rombel_id'           => ['nullable', 'exists:rombel,id'],
            'judul_rpp'           => ['required', 'string', 'max:255'],
            'tujuan_pembelajaran' => ['nullable', 'string'],
            'materi_pokok'        => ['nullable', 'string'],
            'metode_pembelajaran' => ['nullable'],
            'alokasi_waktu'       => ['nullable', 'integer', 'min:1'],
            'langkah_pembelajaran'=> ['nullable', 'string'],
            'penilaian'           => ['nullable', 'string'],
        ]);

        if (!empty($validated['metode_pembelajaran']) && is_string($validated['metode_pembelajaran'])) {
            $validated['metode_pembelajaran'] = array_filter(array_map('trim', explode(',', $validated['metode_pembelajaran'])));
        }

        $validated['tutor_id'] = auth()->id();

        $dokumenUrl = null;
        if ($request->hasFile('dokumen')) {
            $dokumenUrl = $request->file('dokumen')->store('akreditasi/rpp', 'public');
        }

        RencanaPembelajaran::create(array_merge($validated, ['dokumen_url' => $dokumenUrl]));

        return redirect()->route('admin.akreditasi.kurikulum.index')
            ->with('sukses', 'RPP berhasil ditambahkan.');
    }

    public function updateRpp(Request $request, RencanaPembelajaran $rencanaPembelajaran): RedirectResponse
    {
        $validated = $request->validate([
            'mata_pelajaran_id'   => ['required', 'exists:mata_pelajaran,id'],
            'tahun_ajaran_id'     => ['required', 'exists:tahun_ajaran,id'],
            'rombel_id'           => ['nullable', 'exists:rombel,id'],
            'judul_rpp'           => ['required', 'string', 'max:255'],
            'tujuan_pembelajaran' => ['nullable', 'string'],
            'materi_pokok'        => ['nullable', 'string'],
            'metode_pembelajaran' => ['nullable'],
            'alokasi_waktu'       => ['nullable', 'integer', 'min:1'],
            'langkah_pembelajaran'=> ['nullable', 'string'],
            'penilaian'           => ['nullable', 'string'],
        ]);

        if (!empty($validated['metode_pembelajaran']) && is_string($validated['metode_pembelajaran'])) {
            $validated['metode_pembelajaran'] = array_filter(array_map('trim', explode(',', $validated['metode_pembelajaran'])));
        }

        if ($request->hasFile('dokumen')) {
            if ($rencanaPembelajaran->dokumen_url) {
                Storage::disk('public')->delete($rencanaPembelajaran->dokumen_url);
            }
            $validated['dokumen_url'] = $request->file('dokumen')->store('akreditasi/rpp', 'public');
        }

        $rencanaPembelajaran->update($validated);

        return redirect()->route('admin.akreditasi.kurikulum.index')
            ->with('sukses', 'RPP berhasil diperbarui.');
    }

    public function hapusRpp(RencanaPembelajaran $rencanaPembelajaran): RedirectResponse
    {
        if ($rencanaPembelajaran->dokumen_url) {
            Storage::disk('public')->delete($rencanaPembelajaran->dokumen_url);
        }
        $rencanaPembelajaran->delete();
        return redirect()->route('admin.akreditasi.kurikulum.index')
            ->with('sukses', 'RPP berhasil dihapus.');
    }

    // ── Kalender Pendidikan ───────────────────────────────────────────────────

    public function simpanKalender(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tahun_ajaran_id' => ['required', 'exists:tahun_ajaran,id'],
            'nama_kegiatan'   => ['required', 'string', 'max:255'],
            'tanggal_mulai'   => ['required', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'jenis'           => ['required', 'in:libur,ujian,kegiatan,pembelajaran,lainnya'],
            'keterangan'      => ['nullable', 'string'],
        ]);

        KalenderPendidikan::create($validated);

        return redirect()->route('admin.akreditasi.kurikulum.index')
            ->with('sukses', 'Kegiatan kalender berhasil ditambahkan.');
    }

    public function updateKalender(Request $request, KalenderPendidikan $kalenderPendidikan): RedirectResponse
    {
        $validated = $request->validate([
            'tahun_ajaran_id' => ['required', 'exists:tahun_ajaran,id'],
            'nama_kegiatan'   => ['required', 'string', 'max:255'],
            'tanggal_mulai'   => ['required', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'jenis'           => ['required', 'in:libur,ujian,kegiatan,pembelajaran,lainnya'],
            'keterangan'      => ['nullable', 'string'],
        ]);

        $kalenderPendidikan->update($validated);

        return redirect()->route('admin.akreditasi.kurikulum.index')
            ->with('sukses', 'Kegiatan kalender berhasil diperbarui.');
    }

    public function hapusKalender(KalenderPendidikan $kalenderPendidikan): RedirectResponse
    {
        $kalenderPendidikan->delete();
        return redirect()->route('admin.akreditasi.kurikulum.index')
            ->with('sukses', 'Kegiatan kalender berhasil dihapus.');
    }

    // ── Desa Binaan ───────────────────────────────────────────────────────────

    public function simpanDesaBinaan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_desa'              => ['required', 'string', 'max:255'],
            'kecamatan'              => ['nullable', 'string', 'max:255'],
            'kabupaten'              => ['nullable', 'string', 'max:255'],
            'provinsi'               => ['nullable', 'string', 'max:255'],
            'program_fokus'          => ['nullable', 'array'],
            'keterkaitan_visi_misi'  => ['nullable', 'string'],
            'is_aktif'               => ['nullable', 'boolean'],
        ]);

        DesaBinaan::create($validated);

        return redirect()->route('admin.akreditasi.kurikulum.index')
            ->with('sukses', 'Desa binaan berhasil ditambahkan.');
    }

    public function updateDesaBinaan(Request $request, DesaBinaan $desaBinaan): RedirectResponse
    {
        $validated = $request->validate([
            'nama_desa'              => ['required', 'string', 'max:255'],
            'kecamatan'              => ['nullable', 'string', 'max:255'],
            'kabupaten'              => ['nullable', 'string', 'max:255'],
            'provinsi'               => ['nullable', 'string', 'max:255'],
            'program_fokus'          => ['nullable', 'array'],
            'keterkaitan_visi_misi'  => ['nullable', 'string'],
            'is_aktif'               => ['nullable', 'boolean'],
        ]);

        $desaBinaan->update($validated);

        return redirect()->route('admin.akreditasi.kurikulum.index')
            ->with('sukses', 'Data desa binaan berhasil diperbarui.');
    }

    public function hapusDesaBinaan(DesaBinaan $desaBinaan): RedirectResponse
    {
        $desaBinaan->delete();
        return redirect()->route('admin.akreditasi.kurikulum.index')
            ->with('sukses', 'Desa binaan berhasil dihapus.');
    }

    // ── Update SKL di Program Pendidikan ─────────────────────────────────────

    public function updateSklProgram(Request $request, ProgramPendidikan $programPendidikan): RedirectResponse
    {
        $validated = $request->validate([
            'skl'                  => ['nullable', 'string'],
            'capaian_pembelajaran' => ['nullable', 'array'],
            'jenis_program'        => ['nullable', 'in:kesetaraan,kursus,keaksaraan,paud,life_skill,tbm,lainnya'],
        ]);

        $programPendidikan->update($validated);

        return back()->with('sukses', 'SKL dan capaian pembelajaran berhasil diperbarui.');
    }
}
