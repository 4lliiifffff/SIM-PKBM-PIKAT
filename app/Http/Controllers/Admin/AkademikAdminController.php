<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MataPelajaran;
use App\Models\Pengguna;
use App\Models\Murid;
use App\Models\ProgramPendidikan;
use App\Models\RaporAkademik;
use App\Models\Rombel;
use App\Models\TahunAjaran;
use App\Services\LayananUrutan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AkademikAdminController extends Controller
{
    public function index(): View
    {
        try {
            $tahunAjaran = TahunAjaran::orderBy('is_aktif', 'desc')->latest()->get();
            $rombel = Rombel::with('tahunAjaran', 'waliTutor', 'mataPelajaran')->latest()->get();
            $mataPelajaran = MataPelajaran::orderBy('urutan')->get();
            $tutors = Pengguna::where('peran', 'tutor')->where('status', 'aktif')->orderBy('nama')->get();
            $paketList = ProgramPendidikan::orderBy('urutan')->get();
        } catch (\Throwable $e) {
            $tahunAjaran = collect();
            $rombel = collect();
            $mataPelajaran = collect();
            $tutors = collect();
            $paketList = collect();
        }

        return view('admin.akademik.index', [
            'tahunAjaran' => $tahunAjaran,
            'rombel' => $rombel,
            'mataPelajaran' => $mataPelajaran,
            'tutors' => $tutors,
            'paketList' => $paketList,
        ]);
    }

    public function manageMapel(Rombel $rombel): View
    {
        $tutors = Pengguna::where('peran', 'tutor')->where('status', 'aktif')->orderBy('nama')->get();

        // Ambil mapel yang sesuai dengan program rombel ini
        $mataPelajaran = MataPelajaran::where('program', $rombel->program)
            ->orderBy('urutan')
            ->get();

        // Jika tidak ada mapel dengan program yang sama, tampilkan semua mapel
        if ($mataPelajaran->isEmpty()) {
            $mataPelajaran = MataPelajaran::orderBy('urutan')->get();
        }

        // Ambil ID mapel yang sudah terhubung dengan rombel saat ini beserta tutor_id-nya
        $mappedMapel = $rombel->mataPelajaran->pluck('pivot.tutor_id', 'id')->toArray();

        return view('admin.akademik.rombel_mapel', [
            'rombel' => $rombel,
            'mataPelajaran' => $mataPelajaran,
            'tutors' => $tutors,
            'mappedMapel' => $mappedMapel,
        ]);
    }

    public function saveMapel(Rombel $rombel, Request $request): RedirectResponse
    {
        $request->validate([
            'mapel' => ['nullable', 'array'],
            'mapel.*' => ['exists:mata_pelajaran,id'],
        ]);

        $syncData = [];
        if ($request->has('mapel')) {
            foreach ($request->input('mapel') as $mapelId) {
                $tutorId = $request->input("tutor_{$mapelId}");
                $syncData[$mapelId] = ['tutor_id' => $tutorId ?: null];
            }
        }

        // Simpan pemetaan mata pelajaran ke database
        $rombel->mataPelajaran()->sync($syncData);

        // Auto-Enroll Murid yang sesuai dengan program & tingkat rombel ini
        // Kita mencocokkan program_pendidikan murid dengan program Rombel.
        $students = Murid::where('program_pendidikan', $rombel->program)
            ->where('status_murid', 'aktif')
            ->get();

        foreach ($students as $student) {
            RaporAkademik::firstOrCreate([
                'murid_id' => $student->id,
                'peserta_didik_id' => $student->id,
                'tahun_ajaran_id' => $rombel->tahun_ajaran_id,
                'rombel_id' => $rombel->id,
            ]);
        }

        return redirect()->route('admin.akademik.index')
            ->with('sukses', 'Mata pelajaran untuk rombel '.$rombel->nama_rombel.' berhasil diperbarui dan murid berhasil di-enroll.');
    }

    public function tambahRombel(Request $request): RedirectResponse
    {
        $request->validate([
            'nama_rombel' => ['required', 'string', 'max:255'],
            'program' => ['required', 'string', 'max:255'],
            'tingkat' => ['required', 'string', 'max:50'],
            'tahun_ajaran_id' => ['required', 'exists:tahun_ajaran,id'],
            'tutor_id' => ['nullable', 'exists:pengguna,id'],
        ]);

        Rombel::create([
            'nama_rombel' => $request->nama_rombel,
            'program' => $request->program,
            'tingkat' => $request->tingkat,
            'tahun_ajaran_id' => $request->tahun_ajaran_id,
            'tutor_id' => $request->tutor_id,
        ]);

        return redirect()->route('admin.akademik.index')
            ->with('sukses', 'Rombongan Belajar baru berhasil ditambahkan.');
    }

    public function updateRombel(Request $request, Rombel $rombel): RedirectResponse
    {
        $request->validate([
            'nama_rombel' => ['required', 'string', 'max:255'],
            'program' => ['required', 'string', 'max:255'],
            'tingkat' => ['required', 'string', 'max:50'],
            'tahun_ajaran_id' => ['required', 'exists:tahun_ajaran,id'],
            'tutor_id' => ['nullable', 'exists:pengguna,id'],
        ]);

        $rombel->update([
            'nama_rombel' => $request->nama_rombel,
            'program' => $request->program,
            'tingkat' => $request->tingkat,
            'tahun_ajaran_id' => $request->tahun_ajaran_id,
            'tutor_id' => $request->tutor_id,
        ]);

        return redirect()->route('admin.akademik.index')
            ->with('sukses', 'Rombongan Belajar berhasil diperbarui.');
    }

    public function hapusRombel(Rombel $rombel): RedirectResponse
    {
        if ($rombel->rapor()->exists()) {
            return redirect()->route('admin.akademik.index')
                ->with('error', 'Tidak dapat menghapus Rombongan Belajar karena sudah memiliki data riwayat rapor dan penilaian murid terdaftar.');
        }

        $rombel->delete();

        return redirect()->route('admin.akademik.index')
            ->with('sukses', 'Rombongan Belajar berhasil dihapus.');
    }

    public function tambahMapel(Request $request): RedirectResponse
    {
        $request->validate([
            'kode_mapel' => ['required', 'string', 'max:255', 'unique:mata_pelajaran,kode_mapel'],
            'nama_mapel' => ['required', 'string', 'max:255'],
            'program' => ['required', 'string', 'max:255'],
            'kkm' => ['required', 'integer', 'min:0', 'max:100'],
            'urutan' => ['nullable', 'integer', 'min:1'],
        ]);

        $urutanDiminta = $request->filled('urutan') ? (int) $request->input('urutan') : null;

        DB::transaction(function () use ($request, $urutanDiminta): void {
            $urutanFinal = LayananUrutan::siapkanUrutanSimpan(
                MataPelajaran::class,
                $urutanDiminta,
                ['program' => $request->program]
            );

            MataPelajaran::create([
                'kode_mapel' => $request->kode_mapel,
                'nama_mapel' => $request->nama_mapel,
                'program' => $request->program,
                'kkm' => $request->kkm,
                'urutan' => $urutanFinal,
            ]);
        });

        return redirect()->route('admin.akademik.index')
            ->with('sukses', 'Mata Pelajaran baru berhasil ditambahkan.');
    }

    public function updateMapel(Request $request, MataPelajaran $mapel): RedirectResponse
    {
        $request->validate([
            'kode_mapel' => ['required', 'string', 'max:255', 'unique:mata_pelajaran,kode_mapel,'.$mapel->id],
            'nama_mapel' => ['required', 'string', 'max:255'],
            'program' => ['required', 'string', 'max:255'],
            'kkm' => ['required', 'integer', 'min:0', 'max:100'],
            'urutan' => ['nullable', 'integer', 'min:1'],
        ]);

        $programLama = $mapel->program;
        $programBaru = $request->program;
        $urutanDiminta = $request->filled('urutan') ? (int) $request->input('urutan') : (int) $mapel->urutan;

        DB::transaction(function () use ($request, $mapel, $programLama, $programBaru, $urutanDiminta): void {
            $urutanFinal = LayananUrutan::siapkanUrutanSimpan(
                MataPelajaran::class,
                $urutanDiminta,
                ['program' => $programBaru],
                $mapel->id
            );

            $mapel->update([
                'kode_mapel' => $request->kode_mapel,
                'nama_mapel' => $request->nama_mapel,
                'program' => $programBaru,
                'kkm' => $request->kkm,
                'urutan' => $urutanFinal,
            ]);

            if ($programLama !== $programBaru) {
                LayananUrutan::rapikanUrutan(MataPelajaran::class, ['program' => $programLama]);
            }
        });

        return redirect()->route('admin.akademik.index')
            ->with('sukses', 'Mata Pelajaran berhasil diperbarui.');
    }

    public function hapusMapel(MataPelajaran $mapel): RedirectResponse
    {
        if ($mapel->nilaiAkademik()->exists()) {
            return redirect()->route('admin.akademik.index')
                ->with('error', 'Tidak dapat menghapus mata pelajaran karena sudah memiliki riwayat penilaian rapor murid.');
        }

        $program = $mapel->program;

        DB::transaction(function () use ($mapel, $program): void {
            $mapel->delete();
            LayananUrutan::rapikanUrutan(MataPelajaran::class, ['program' => $program]);
        });

        return redirect()->route('admin.akademik.index')
            ->with('sukses', 'Mata Pelajaran berhasil dihapus.');
    }

    public function tambahPaket(Request $request): RedirectResponse
    {
        $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi_singkat' => ['required', 'string'],
        ]);

        DB::transaction(function () use ($request): void {
            $urutanFinal = LayananUrutan::siapkanUrutanSimpan(ProgramPendidikan::class, null);

            ProgramPendidikan::create([
                'kode_program' => Str::slug($request->judul, '_'),
                'judul' => $request->judul,
                'slug' => Str::slug($request->judul),
                'deskripsi_singkat' => $request->deskripsi_singkat,
                'deskripsi_lengkap' => $request->deskripsi_singkat,
                'is_aktif' => true,
                'urutan' => $urutanFinal,
            ]);
        });

        return redirect()->route('admin.akademik.index')
            ->with('sukses', 'Paket Program Pendidikan baru berhasil ditambahkan.');
    }

    public function updatePaket(Request $request, ProgramPendidikan $paket): RedirectResponse
    {
        $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi_singkat' => ['required', 'string'],
        ]);

        $paket->update([
            'judul' => $request->judul,
            'deskripsi_singkat' => $request->deskripsi_singkat,
        ]);

        return redirect()->route('admin.akademik.index')
            ->with('sukses', 'Paket Program Pendidikan berhasil diperbarui.');
    }

    public function hapusPaket(ProgramPendidikan $paket): RedirectResponse
    {
        $paket->delete();

        return redirect()->route('admin.akademik.index')
            ->with('sukses', 'Paket Program Pendidikan berhasil dihapus.');
    }

    public function tambahTahunAjaran(Request $request): RedirectResponse
    {
        $request->validate([
            'kode' => ['required', 'string', 'max:255', 'unique:tahun_ajaran,kode'],
            'nama' => ['required', 'string', 'max:255'],
            'semester' => ['required', 'in:ganjil,genap'],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
        ]);

        TahunAjaran::create([
            'kode' => $request->kode,
            'nama' => $request->nama,
            'semester' => $request->semester,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'is_aktif' => false,
        ]);

        return redirect()->route('admin.akademik.index')
            ->with('sukses', 'Tahun Ajaran baru berhasil ditambahkan.');
    }

    public function updateTahunAjaran(Request $request, TahunAjaran $tahunAjaran): RedirectResponse
    {
        $request->validate([
            'kode' => ['required', 'string', 'max:255', 'unique:tahun_ajaran,kode,'.$tahunAjaran->id],
            'nama' => ['required', 'string', 'max:255'],
            'semester' => ['required', 'in:ganjil,genap'],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
        ]);

        $tahunAjaran->update([
            'kode' => $request->kode,
            'nama' => $request->nama,
            'semester' => $request->semester,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
        ]);

        return redirect()->route('admin.akademik.index')
            ->with('sukses', 'Tahun Ajaran berhasil diperbarui.');
    }

    public function hapusTahunAjaran(TahunAjaran $tahunAjaran): RedirectResponse
    {
        if ($tahunAjaran->is_aktif) {
            return redirect()->route('admin.akademik.index')
                ->with('error', 'Tidak dapat menghapus Tahun Ajaran yang sedang berstatus aktif.');
        }

        if ($tahunAjaran->rombel()->exists() || $tahunAjaran->rapor()->exists()) {
            return redirect()->route('admin.akademik.index')
                ->with('error', 'Tidak dapat menghapus Tahun Ajaran karena sudah memiliki data rombel atau riwayat rapor terkait.');
        }

        $tahunAjaran->delete();

        return redirect()->route('admin.akademik.index')
            ->with('sukses', 'Tahun Ajaran berhasil dihapus.');
    }

    public function aktifkanTahunAjaran(TahunAjaran $tahunAjaran): RedirectResponse
    {
        DB::transaction(function () use ($tahunAjaran) {
            // Nonaktifkan semua Tahun Ajaran lainnya
            TahunAjaran::where('id', '!=', $tahunAjaran->id)->update(['is_aktif' => false]);

            // Aktifkan Tahun Ajaran terpilih
            $tahunAjaran->update(['is_aktif' => true]);
        });

        return redirect()->route('admin.akademik.index')
            ->with('sukses', 'Tahun Ajaran '.$tahunAjaran->kode.' berhasil diaktifkan secara global.');
    }
}
