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
use App\Services\Akreditasi\LayananAuditAkreditasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class KurikulumAdminController extends Controller
{
    public function index(): View
    {
        $kurikulum = KurikulumProgram::with('programPendidikan')->latest()->get();
        $program = ProgramPendidikan::orderBy('judul')->get();
        $silabus = Silabus::with('mataPelajaran')->latest()->paginate(10, pageName: 'halaman_silabus');
        $rpp = RencanaPembelajaran::with(['mataPelajaran', 'tutor', 'rombel'])->latest()->paginate(10, pageName: 'halaman_rpp');
        $kalender = KalenderPendidikan::with('tahunAjaran')->orderBy('tanggal_mulai')->get();
        $desaBinaan = DesaBinaan::latest()->get();
        $tahunAjaran = TahunAjaran::orderByDesc('tanggal_mulai')->get();
        $mataPelajaran = MataPelajaran::orderBy('nama_mapel')->get();
        $rombel = Rombel::orderBy('nama_rombel')->get();

        return view('admin.akreditasi.kurikulum', compact(
            'kurikulum', 'program', 'silabus', 'rpp',
            'kalender', 'desaBinaan', 'tahunAjaran', 'mataPelajaran', 'rombel',
        ));
    }

    // ── Kurikulum Program ─────────────────────────────────────────────────────

    public function simpanKurikulum(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'program_pendidikan_id' => ['required', 'exists:program_pendidikan,id'],
            'nama_kurikulum' => ['required', 'string', 'max:255'],
            'acuan_regulasi' => ['nullable', 'string', 'max:255'],
            'jam_tatap_muka' => ['nullable', 'integer', 'min:0'],
            'jam_tutorial' => ['nullable', 'integer', 'min:0'],
            'jam_mandiri' => ['nullable', 'integer', 'min:0'],
            'persen_teori' => ['nullable', 'integer', 'min:0', 'max:100'],
            'persen_praktik' => ['nullable', 'integer', 'min:0', 'max:100'],
            'tanggal_penetapan' => ['nullable', 'date'],
            'tanggal_revisi' => ['nullable', 'date', 'after_or_equal:tanggal_penetapan'],
            'is_aktif' => ['nullable', 'boolean'],
            'dokumen' => ['nullable', 'file', 'mimes:pdf,doc,docx,odt', 'max:20480'],
        ]);

        $dokumenUrl = null;
        if ($request->hasFile('dokumen')) {
            $dokumenUrl = $request->file('dokumen')->store('akreditasi/kurikulum', 'public');
        }

        unset($validated['dokumen']);
        KurikulumProgram::create(array_merge($validated, ['dokumen_url' => $dokumenUrl]));
        LayananAuditAkreditasi::bersihkanCache();

        return redirect()->route('admin.akreditasi.kurikulum.index', ['tab' => 'kurikulum'])
            ->with('sukses', 'Kurikulum program berhasil ditambahkan.');
    }

    public function updateKurikulum(Request $request, KurikulumProgram $kurikulumProgram): RedirectResponse
    {
        $validated = $request->validate([
            'program_pendidikan_id' => ['required', 'exists:program_pendidikan,id'],
            'nama_kurikulum' => ['required', 'string', 'max:255'],
            'acuan_regulasi' => ['nullable', 'string', 'max:255'],
            'jam_tatap_muka' => ['nullable', 'integer', 'min:0'],
            'jam_tutorial' => ['nullable', 'integer', 'min:0'],
            'jam_mandiri' => ['nullable', 'integer', 'min:0'],
            'persen_teori' => ['nullable', 'integer', 'min:0', 'max:100'],
            'persen_praktik' => ['nullable', 'integer', 'min:0', 'max:100'],
            'tanggal_penetapan' => ['nullable', 'date'],
            'tanggal_revisi' => ['nullable', 'date', 'after_or_equal:tanggal_penetapan'],
            'is_aktif' => ['nullable', 'boolean'],
            'dokumen' => ['nullable', 'file', 'mimes:pdf,doc,docx,odt', 'max:20480'],
        ]);

        unset($validated['dokumen']);
        if ($request->hasFile('dokumen')) {
            if ($kurikulumProgram->dokumen_url) {
                Storage::disk('public')->delete($kurikulumProgram->dokumen_url);
            }
            $validated['dokumen_url'] = $request->file('dokumen')
                ->store('akreditasi/kurikulum', 'public');
        }

        $kurikulumProgram->update($validated);
        LayananAuditAkreditasi::bersihkanCache();

        return redirect()->route('admin.akreditasi.kurikulum.index', ['tab' => 'kurikulum'])
            ->with('sukses', 'Kurikulum berhasil diperbarui.');
    }

    public function hapusKurikulum(KurikulumProgram $kurikulumProgram): RedirectResponse
    {
        if ($kurikulumProgram->dokumen_url) {
            Storage::disk('public')->delete($kurikulumProgram->dokumen_url);
        }
        $kurikulumProgram->delete();
        LayananAuditAkreditasi::bersihkanCache();

        return redirect()->route('admin.akreditasi.kurikulum.index', ['tab' => 'kurikulum'])
            ->with('sukses', 'Kurikulum berhasil dihapus.');
    }

    // ── Silabus ───────────────────────────────────────────────────────────────

    public function simpanSilabus(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'mata_pelajaran_id' => ['required', 'exists:mata_pelajaran,id'],
            'kurikulum_program_id' => ['nullable', 'exists:kurikulum_program,id'],
            'judul_silabus' => ['required', 'string', 'max:255'],
            'kompetensi_inti' => ['nullable', 'string'],
            'kompetensi_dasar' => ['nullable', 'string'],
            'materi_pembelajaran' => ['nullable', 'array'],
            'alokasi_waktu' => ['nullable', 'integer', 'min:0'],
            'dokumen' => ['nullable', 'file', 'mimes:pdf,doc,docx,odt', 'max:20480'],
        ]);

        $dokumenUrl = null;
        if ($request->hasFile('dokumen')) {
            $dokumenUrl = $request->file('dokumen')->store('akreditasi/silabus', 'public');
        }

        unset($validated['dokumen']);
        Silabus::create(array_merge($validated, ['dokumen_url' => $dokumenUrl]));
        LayananAuditAkreditasi::bersihkanCache();

        return redirect()->route('admin.akreditasi.kurikulum.index', ['tab' => 'silabus'])
            ->with('sukses', 'Silabus berhasil ditambahkan.');
    }

    public function updateSilabus(Request $request, Silabus $silabus): RedirectResponse
    {
        $validated = $request->validate([
            'mata_pelajaran_id' => ['required', 'exists:mata_pelajaran,id'],
            'kurikulum_program_id' => ['nullable', 'exists:kurikulum_program,id'],
            'judul_silabus' => ['required', 'string', 'max:255'],
            'kompetensi_inti' => ['nullable', 'string'],
            'kompetensi_dasar' => ['nullable', 'string'],
            'materi_pembelajaran' => ['nullable', 'array'],
            'alokasi_waktu' => ['nullable', 'integer', 'min:0'],
            'dokumen' => ['nullable', 'file', 'mimes:pdf,doc,docx,odt', 'max:20480'],
        ]);

        unset($validated['dokumen']);
        if ($request->hasFile('dokumen')) {
            if ($silabus->dokumen_url) {
                Storage::disk('public')->delete($silabus->dokumen_url);
            }
            $validated['dokumen_url'] = $request->file('dokumen')->store('akreditasi/silabus', 'public');
        }

        $silabus->update($validated);
        LayananAuditAkreditasi::bersihkanCache();

        return redirect()->route('admin.akreditasi.kurikulum.index', ['tab' => 'silabus'])
            ->with('sukses', 'Silabus berhasil diperbarui.');
    }

    public function hapusSilabus(Silabus $silabus): RedirectResponse
    {
        if ($silabus->dokumen_url) {
            Storage::disk('public')->delete($silabus->dokumen_url);
        }
        $silabus->delete();
        LayananAuditAkreditasi::bersihkanCache();

        return redirect()->route('admin.akreditasi.kurikulum.index', ['tab' => 'silabus'])
            ->with('sukses', 'Silabus berhasil dihapus.');
    }

    // ── RPP / Rencana Pembelajaran ────────────────────────────────────────────

    public function simpanRpp(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'mata_pelajaran_id' => ['required', 'exists:mata_pelajaran,id'],
            'tahun_ajaran_id' => ['required', 'exists:tahun_ajaran,id'],
            'rombel_id' => ['nullable', 'exists:rombel,id'],
            'judul_rpp' => ['required', 'string', 'max:255'],
            'tujuan_pembelajaran' => ['nullable', 'string'],
            'materi_pokok' => ['nullable', 'string'],
            'metode_pembelajaran' => ['nullable'],
            'alokasi_waktu' => ['nullable', 'integer', 'min:1'],
            'langkah_pembelajaran' => ['nullable', 'string'],
            'penilaian' => ['nullable', 'string'],
            'dokumen' => ['nullable', 'file', 'mimes:pdf,doc,docx,odt', 'max:20480'],
        ]);

        if (! empty($validated['metode_pembelajaran']) && is_string($validated['metode_pembelajaran'])) {
            $validated['metode_pembelajaran'] = array_filter(array_map('trim', explode(',', $validated['metode_pembelajaran'])));
        }

        $validated['tutor_id'] = auth()->id();

        $dokumenUrl = null;
        if ($request->hasFile('dokumen')) {
            $dokumenUrl = $request->file('dokumen')->store('akreditasi/rpp', 'public');
        }

        unset($validated['dokumen']);
        RencanaPembelajaran::create(array_merge($validated, ['dokumen_url' => $dokumenUrl]));
        LayananAuditAkreditasi::bersihkanCache();

        return redirect()->route('admin.akreditasi.kurikulum.index', ['tab' => 'rpp'])
            ->with('sukses', 'RPP berhasil ditambahkan.');
    }

    public function updateRpp(Request $request, RencanaPembelajaran $rencanaPembelajaran): RedirectResponse
    {
        $validated = $request->validate([
            'mata_pelajaran_id' => ['required', 'exists:mata_pelajaran,id'],
            'tahun_ajaran_id' => ['required', 'exists:tahun_ajaran,id'],
            'rombel_id' => ['nullable', 'exists:rombel,id'],
            'judul_rpp' => ['required', 'string', 'max:255'],
            'tujuan_pembelajaran' => ['nullable', 'string'],
            'materi_pokok' => ['nullable', 'string'],
            'metode_pembelajaran' => ['nullable'],
            'alokasi_waktu' => ['nullable', 'integer', 'min:1'],
            'langkah_pembelajaran' => ['nullable', 'string'],
            'penilaian' => ['nullable', 'string'],
            'dokumen' => ['nullable', 'file', 'mimes:pdf,doc,docx,odt', 'max:20480'],
        ]);

        if (! empty($validated['metode_pembelajaran']) && is_string($validated['metode_pembelajaran'])) {
            $validated['metode_pembelajaran'] = array_filter(array_map('trim', explode(',', $validated['metode_pembelajaran'])));
        }

        unset($validated['dokumen']);
        if ($request->hasFile('dokumen')) {
            if ($rencanaPembelajaran->dokumen_url) {
                Storage::disk('public')->delete($rencanaPembelajaran->dokumen_url);
            }
            $validated['dokumen_url'] = $request->file('dokumen')->store('akreditasi/rpp', 'public');
        }

        $rencanaPembelajaran->update($validated);
        LayananAuditAkreditasi::bersihkanCache();

        return redirect()->route('admin.akreditasi.kurikulum.index', ['tab' => 'rpp'])
            ->with('sukses', 'RPP berhasil diperbarui.');
    }

    public function hapusRpp(RencanaPembelajaran $rencanaPembelajaran): RedirectResponse
    {
        if ($rencanaPembelajaran->dokumen_url) {
            Storage::disk('public')->delete($rencanaPembelajaran->dokumen_url);
        }
        $rencanaPembelajaran->delete();
        LayananAuditAkreditasi::bersihkanCache();

        return redirect()->route('admin.akreditasi.kurikulum.index', ['tab' => 'rpp'])
            ->with('sukses', 'RPP berhasil dihapus.');
    }

    // ── Kalender Pendidikan ───────────────────────────────────────────────────

    public function simpanKalender(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tahun_ajaran_id' => ['required', 'exists:tahun_ajaran,id'],
            'nama_kegiatan' => ['required', 'string', 'max:255'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'jenis' => ['required', 'in:libur,ujian,kegiatan,pembelajaran,lainnya'],
            'keterangan' => ['nullable', 'string'],
            'dokumen' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png,webp', 'max:10240'],
        ]);

        unset($validated['dokumen']);
        $dokumenUrl = null;
        if ($request->hasFile('dokumen')) {
            $dokumenUrl = $request->file('dokumen')->store('akreditasi/kalender', 'public');
        }

        KalenderPendidikan::create(array_merge($validated, ['dokumen_url' => $dokumenUrl]));
        LayananAuditAkreditasi::bersihkanCache();

        return redirect()->route('admin.akreditasi.kurikulum.index', ['tab' => 'kalender'])
            ->with('sukses', 'Kegiatan kalender berhasil ditambahkan.');
    }

    public function updateKalender(Request $request, KalenderPendidikan $kalenderPendidikan): RedirectResponse
    {
        $validated = $request->validate([
            'tahun_ajaran_id' => ['required', 'exists:tahun_ajaran,id'],
            'nama_kegiatan' => ['required', 'string', 'max:255'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'jenis' => ['required', 'in:libur,ujian,kegiatan,pembelajaran,lainnya'],
            'keterangan' => ['nullable', 'string'],
            'dokumen' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png,webp', 'max:10240'],
        ]);

        unset($validated['dokumen']);
        if ($request->hasFile('dokumen')) {
            if ($kalenderPendidikan->dokumen_url) {
                Storage::disk('public')->delete($kalenderPendidikan->dokumen_url);
            }
            $validated['dokumen_url'] = $request->file('dokumen')->store('akreditasi/kalender', 'public');
        }

        $kalenderPendidikan->update($validated);
        LayananAuditAkreditasi::bersihkanCache();

        return redirect()->route('admin.akreditasi.kurikulum.index', ['tab' => 'kalender'])
            ->with('sukses', 'Kegiatan kalender berhasil diperbarui.');
    }

    public function hapusKalender(KalenderPendidikan $kalenderPendidikan): RedirectResponse
    {
        if ($kalenderPendidikan->dokumen_url) {
            Storage::disk('public')->delete($kalenderPendidikan->dokumen_url);
        }
        $kalenderPendidikan->delete();
        LayananAuditAkreditasi::bersihkanCache();

        return redirect()->route('admin.akreditasi.kurikulum.index', ['tab' => 'kalender'])
            ->with('sukses', 'Kegiatan kalender berhasil dihapus.');
    }

    // ── Desa Binaan ───────────────────────────────────────────────────────────

    public function simpanDesaBinaan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_desa' => ['required', 'string', 'max:255'],
            'kecamatan' => ['nullable', 'string', 'max:255'],
            'kabupaten' => ['nullable', 'string', 'max:255'],
            'provinsi' => ['nullable', 'string', 'max:255'],
            'program_fokus' => ['nullable', 'array'],
            'keterkaitan_visi_misi' => ['nullable', 'string'],
            'is_aktif' => ['nullable', 'boolean'],
            'dokumen' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png,webp', 'max:10240'],
        ]);

        unset($validated['dokumen']);
        $dokumenUrl = null;
        if ($request->hasFile('dokumen')) {
            $dokumenUrl = $request->file('dokumen')->store('akreditasi/desa-binaan', 'public');
        }

        DesaBinaan::create(array_merge($validated, ['dokumen_url' => $dokumenUrl]));
        LayananAuditAkreditasi::bersihkanCache();

        return redirect()->route('admin.akreditasi.kurikulum.index', ['tab' => 'desa'])
            ->with('sukses', 'Desa binaan berhasil ditambahkan.');
    }

    public function updateDesaBinaan(Request $request, DesaBinaan $desaBinaan): RedirectResponse
    {
        $validated = $request->validate([
            'nama_desa' => ['required', 'string', 'max:255'],
            'kecamatan' => ['nullable', 'string', 'max:255'],
            'kabupaten' => ['nullable', 'string', 'max:255'],
            'provinsi' => ['nullable', 'string', 'max:255'],
            'program_fokus' => ['nullable', 'array'],
            'keterkaitan_visi_misi' => ['nullable', 'string'],
            'is_aktif' => ['nullable', 'boolean'],
            'dokumen' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png,webp', 'max:10240'],
        ]);

        unset($validated['dokumen']);
        if ($request->hasFile('dokumen')) {
            if ($desaBinaan->dokumen_url) {
                Storage::disk('public')->delete($desaBinaan->dokumen_url);
            }
            $validated['dokumen_url'] = $request->file('dokumen')->store('akreditasi/desa-binaan', 'public');
        }

        $desaBinaan->update($validated);
        LayananAuditAkreditasi::bersihkanCache();

        return redirect()->route('admin.akreditasi.kurikulum.index', ['tab' => 'desa'])
            ->with('sukses', 'Data desa binaan berhasil diperbarui.');
    }

    public function hapusDesaBinaan(DesaBinaan $desaBinaan): RedirectResponse
    {
        if ($desaBinaan->dokumen_url) {
            Storage::disk('public')->delete($desaBinaan->dokumen_url);
        }
        $desaBinaan->delete();
        LayananAuditAkreditasi::bersihkanCache();

        return redirect()->route('admin.akreditasi.kurikulum.index', ['tab' => 'desa'])
            ->with('sukses', 'Desa binaan berhasil dihapus.');
    }

    // ── Update SKL di Program Pendidikan ─────────────────────────────────────

    public function updateSklProgram(Request $request, ProgramPendidikan $programPendidikan): RedirectResponse
    {
        $validated = $request->validate([
            'skl' => ['nullable', 'string'],
            'capaian_pembelajaran' => ['nullable', 'array'],
            'jenis_program' => ['nullable', 'in:kesetaraan,kursus,keaksaraan,paud,life_skill,tbm,lainnya'],
            'dokumen_skl' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png,webp', 'max:10240'],
        ]);

        unset($validated['dokumen_skl']);
        if ($request->hasFile('dokumen_skl')) {
            if ($programPendidikan->dokumen_skl_url) {
                Storage::disk('public')->delete($programPendidikan->dokumen_skl_url);
            }
            $validated['dokumen_skl_url'] = $request->file('dokumen_skl')->store('akreditasi/skl', 'public');
        }

        $programPendidikan->update($validated);
        LayananAuditAkreditasi::bersihkanCache();

        return redirect()->route('admin.akreditasi.kurikulum.index', ['tab' => 'skl'])
            ->with('sukses', 'SKL dan dokumen capaian pembelajaran berhasil diperbarui.');
    }
}
