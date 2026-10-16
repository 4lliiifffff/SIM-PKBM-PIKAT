<?php

declare(strict_types=1);

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\MataPelajaran;
use App\Models\NilaiAkademik;
use App\Models\PesertaDidik;
use App\Models\RaporAkademik;
use App\Models\Rombel;
use App\Models\TahunAjaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class WargaBelajarTutorController extends Controller
{
    /**
     * Menampilkan Direktori Warga Belajar Bimbingan Tutor.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();

        $kueri = PesertaDidik::with(['rombel.tahunAjaran', 'wali', 'dokumen', 'rapor.tahunAjaran'])
            ->where(function ($q) use ($user) {
                $q->where('tutor_id', $user->id)
                  ->orWhereHas('rombel', function ($r) use ($user) {
                      $r->where('tutor_id', $user->id);
                  })
                  ->orWhereHas('rapor.rombel', function ($r) use ($user) {
                      $r->where('tutor_id', $user->id);
                  });
            })
            ->where(function ($q) {
                $q->where('status_siswa', 'aktif')
                  ->orWhereNull('status_siswa');
            });

        // 1. Filter Tahun Ajaran
        if ($request->filled('tahun_ajaran_id')) {
            $kueri->whereHas('rapor', function ($r) use ($request) {
                $r->where('rapor_akademik.tahun_ajaran_id', $request->tahun_ajaran_id);
            });
        }

        // 2. Filter Semester (Ganjil / Genap - melalui tahun ajaran terkait)
        if ($request->filled('semester') && in_array($request->semester, ['ganjil', 'genap'], true)) {
            $kueri->whereHas('rapor.tahunAjaran', function ($ta) use ($request) {
                $ta->where('tahun_ajaran.semester', $request->semester);
            });
        }

        // 3. Filter Tingkat Kelas (1 s.d. 12)
        if ($request->filled('tingkat_kelas')) {
            $kueri->where('tingkat_kelas', (string) $request->tingkat_kelas);
        }

        // 4. Filter Kategori Masuk (Murid Baru Tingkat Awal vs Siswa Berjalan vs Pindahan)
        if ($request->filled('tipe_masuk')) {
            if ($request->tipe_masuk === 'pindahan') {
                $kueri->whereNotNull('pindahan_dari_sekolah')->where('pindahan_dari_sekolah', '!=', '');
            } elseif ($request->tipe_masuk === 'baru') {
                $kueri->where(function ($q) {
                    $q->whereNull('pindahan_dari_sekolah')->orWhere('pindahan_dari_sekolah', '');
                })->where(function ($q) {
                    $q->where(fn($sub) => $sub->where('program_pendidikan', 'like', '%Paket A%')->where('tingkat_kelas', '<=', '1'))
                      ->orWhere(fn($sub) => $sub->where('program_pendidikan', 'like', '%Paket B%')->where('tingkat_kelas', '<=', '7'))
                      ->orWhere(fn($sub) => $sub->where('program_pendidikan', 'like', '%Paket C%')->where('tingkat_kelas', '<=', '10'))
                      ->orWhereNotIn('tingkat_kelas', ['2', '3', '4', '5', '6', '8', '9', '11', '12']);
                });
            } elseif ($request->tipe_masuk === 'lanjutan') {
                $kueri->where(function ($q) {
                    $q->whereNull('pindahan_dari_sekolah')->orWhere('pindahan_dari_sekolah', '');
                })->where(function ($q) {
                    $q->where(fn($sub) => $sub->where('program_pendidikan', 'like', '%Paket A%')->where('tingkat_kelas', '>', '1'))
                      ->orWhere(fn($sub) => $sub->where('program_pendidikan', 'like', '%Paket B%')->where('tingkat_kelas', '>', '7'))
                      ->orWhere(fn($sub) => $sub->where('program_pendidikan', 'like', '%Paket C%')->where('tingkat_kelas', '>', '10'));
                });
            }
        }

        // 5. Filter Program (Paket A, B, C)
        if ($request->filled('program') && in_array($request->program, ['Paket A', 'Paket B', 'Paket C'])) {
            $kueri->where('program_pendidikan', $request->program);
        }

        // 6. Filter Status ABK / Inklusi
        if ($request->filled('status_abk')) {
            if ($request->status_abk === 'ya') {
                $kueri->where('is_abk', true);
            } elseif ($request->status_abk === 'tidak') {
                $kueri->where('is_abk', false);
            }
        }

        // 7. Pencarian Nama / NISN / Register
        if ($request->filled('q')) {
            $cari = trim((string) $request->q);
            $kueri->where(function ($q) use ($cari) {
                $q->where('nama_lengkap', 'like', "%{$cari}%")
                  ->orWhere('nomor_induk', 'like', "%{$cari}%")
                  ->orWhere('nisn', 'like', "%{$cari}%")
                  ->orWhere('nik', 'like', "%{$cari}%");
            });
        }

        $daftarMurid = $kueri->orderBy('nama_lengkap', 'asc')->paginate(15)->withQueryString();

        // Data Referensi Periode
        $daftarTahunAjaran = TahunAjaran::orderBy('is_aktif', 'desc')->latest()->get();
        $tahunAjaranAktif  = TahunAjaran::where('is_aktif', true)->first();

        // Statistik Cepat Bimbingan Tutor Ini
        $totalBimbingan = PesertaDidik::where(function ($q) use ($user) {
            $q->where('tutor_id', $user->id)
              ->orWhereHas('rombel', function ($r) use ($user) {
                  $r->where('tutor_id', $user->id);
              })
              ->orWhereHas('rapor.rombel', function ($r) use ($user) {
                  $r->where('tutor_id', $user->id);
              });
        })->where(fn($q) => $q->where('status_siswa', 'aktif')->orWhereNull('status_siswa'))->count();

        $totalAbk = PesertaDidik::where(function ($q) use ($user) {
            $q->where('tutor_id', $user->id)
              ->orWhereHas('rombel', function ($r) use ($user) {
                  $r->where('tutor_id', $user->id);
              })
              ->orWhereHas('rapor.rombel', function ($r) use ($user) {
                  $r->where('tutor_id', $user->id);
              });
        })->where(fn($q) => $q->where('status_siswa', 'aktif')->orWhereNull('status_siswa'))->where('is_abk', true)->count();

        $totalPindahan = PesertaDidik::where(function ($q) use ($user) {
            $q->where('tutor_id', $user->id)
              ->orWhereHas('rombel', function ($r) use ($user) {
                  $r->where('tutor_id', $user->id);
              })
              ->orWhereHas('rapor.rombel', function ($r) use ($user) {
                  $r->where('tutor_id', $user->id);
              });
        })->where(fn($q) => $q->where('status_siswa', 'aktif')->orWhereNull('status_siswa'))
          ->whereNotNull('pindahan_dari_sekolah')->where('pindahan_dari_sekolah', '!=', '')->count();

        return view('tutor.warga_belajar.index', compact(
            'daftarMurid',
            'daftarTahunAjaran',
            'tahunAjaranAktif',
            'totalBimbingan',
            'totalAbk',
            'totalPindahan'
        ));
    }

    /**
     * Menampilkan Detail Profil & Catatan Pembimbingan Warga Belajar.
     */
    public function show(PesertaDidik $pesertaDidik): View
    {
        $user = Auth::user();

        // Verifikasi Otorisasi
        $isAuthorized = ($pesertaDidik->tutor_id === $user->id) ||
            ($pesertaDidik->rombel && $pesertaDidik->rombel->tutor_id === $user->id) ||
            $pesertaDidik->rapor()->whereHas('rombel', fn($r) => $r->where('tutor_id', $user->id))->exists() ||
            $pesertaDidik->rapor()->whereHas('rombel.mataPelajaran', fn($m) => $m->where('rombel_mata_pelajaran.tutor_id', $user->id))->exists();

        if (!$isAuthorized) {
            abort(403, 'Anda tidak memiliki hak akses untuk data warga belajar ini.');
        }

        $pesertaDidik->load([
            'rombel.tahunAjaran',
            'wali',
            'dokumen',
            'rapor.tahunAjaran',
            'rapor.rombel',
            'rapor.nilaiAkademik.mataPelajaran',
            'rapor.nilaiAkademik.tutor',
        ]);

        // Kumpulkan rombel yang pernah diikuti murid ini
        $rombelIds = $pesertaDidik->rapor->pluck('rombel_id')->filter()->unique();
        if ($pesertaDidik->rombel) {
            $rombelIds->push($pesertaDidik->rombel->id);
        }
        $rombelIds = $rombelIds->unique()->values();

        // Ambil daftar mata pelajaran yang diampu oleh tutor login pada rombel murid ini
        $mapelDiampu = MataPelajaran::whereHas('rombel', function ($q) use ($rombelIds, $user) {
            $q->whereIn('rombel.id', $rombelIds)
              ->where('rombel_mata_pelajaran.tutor_id', $user->id);
        })->get();

        // Jika tutor bertindak sebagai wali rombel atau pembimbing utama, sediakan seluruh mapel di rombel
        $isWali = Rombel::whereIn('id', $rombelIds)->where('tutor_id', $user->id)->exists() || ($pesertaDidik->tutor_id === $user->id);
        if ($isWali && $mapelDiampu->isEmpty()) {
            $mapelDiampu = MataPelajaran::whereHas('rombel', function ($q) use ($rombelIds) {
                $q->whereIn('rombel.id', $rombelIds);
            })->get();
        }

        // Jika masih kosong, fallback ke mapel program murid
        if ($mapelDiampu->isEmpty()) {
            $mapelDiampu = MataPelajaran::where('program', $pesertaDidik->program_pendidikan)->get();
        }

        return view('tutor.warga_belajar.detail', compact('pesertaDidik', 'mapelDiampu'));
    }

    /**
     * Menyimpan nilai individual asesmen Kurikulum Merdeka langsung untuk 1 peserta didik.
     */
    public function simpanNilaiIndividual(PesertaDidik $pesertaDidik, Request $request): RedirectResponse
    {
        $user = Auth::user();

        // Verifikasi Otorisasi
        $isAuthorized = ($pesertaDidik->tutor_id === $user->id) ||
            ($pesertaDidik->rombel && $pesertaDidik->rombel->tutor_id === $user->id) ||
            $pesertaDidik->rapor()->whereHas('rombel', fn($r) => $r->where('tutor_id', $user->id))->exists() ||
            $pesertaDidik->rapor()->whereHas('rombel.mataPelajaran', fn($m) => $m->where('rombel_mata_pelajaran.tutor_id', $user->id))->exists();

        if (!$isAuthorized) {
            abort(403, 'Anda tidak memiliki hak otorisasi untuk menilai warga belajar ini.');
        }

        $validated = $request->validate([
            'rapor_akademik_id'  => 'required|exists:rapor_akademik,id',
            'mata_pelajaran_id'  => 'required|exists:mata_pelajaran,id',
            'nilai_pengetahuan'  => 'required|numeric|min:0|max:100',
            'nilai_keterampilan' => 'required|numeric|min:0|max:100',
            'nilai_sikap'        => 'required|in:A,B,C,D',
            'deskripsi_capaian'  => 'nullable|string|max:1000',
        ]);

        // Pastikan rapor_akademik_id milik peserta didik ini
        $rapor = $pesertaDidik->rapor()->where('id', $validated['rapor_akademik_id'])->firstOrFail();
        $mapel = MataPelajaran::findOrFail($validated['mata_pelajaran_id']);

        // Hitung predikat otomatis berdasarkan KKM
        $predikatPengetahuan  = NilaiAkademik::HitungPredikat((int) $validated['nilai_pengetahuan'], $mapel->kkm ?? 75);
        $predikatKeterampilan = NilaiAkademik::HitungPredikat((int) $validated['nilai_keterampilan'], $mapel->kkm ?? 75);

        NilaiAkademik::updateOrCreate(
            [
                'rapor_akademik_id' => $rapor->id,
                'mata_pelajaran_id' => $mapel->id,
            ],
            [
                'tutor_id'              => $user->id,
                'nilai_pengetahuan'     => (int) $validated['nilai_pengetahuan'],
                'predikat_pengetahuan'  => $predikatPengetahuan,
                'nilai_keterampilan'    => (int) $validated['nilai_keterampilan'],
                'predikat_keterampilan' => $predikatKeterampilan,
                'nilai_sikap'           => $validated['nilai_sikap'],
                'deskripsi_capaian'     => $validated['deskripsi_capaian'] ?? '',
            ]
        );

        return redirect()->route('tutor.warga_belajar.detail', $pesertaDidik->id)
            ->with('sukses', 'Nilai asesmen ' . $mapel->nama_mapel . ' untuk warga belajar ' . $pesertaDidik->nama_lengkap . ' berhasil disimpan.');
    }
}
