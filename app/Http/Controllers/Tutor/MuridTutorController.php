<?php

declare(strict_types=1);

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\MataPelajaran;
use App\Models\NilaiAkademik;
use App\Models\Murid;
use App\Models\Rombel;
use App\Models\TahunAjaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MuridTutorController extends Controller
{
    /**
     * Menampilkan Direktori Murid Bimbingan Tutor.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();

        $kueri = Murid::with(['rombel.tahunAjaran', 'wali', 'dokumen', 'rapor.tahunAjaran'])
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
                $q->where('status_murid', 'aktif')
                    
                    ->orWhereNull('status_murid');
            });

        // 1. Filter Tahun Ajaran
        if ($request->filled('tahun_ajaran_id')) {
            $kueri->whereHas('rapor', function ($r) use ($request) {
                $r->where('rapor_akademik.tahun_ajaran_id', $request->tahun_ajaran_id);
            });
        }

        // 2. Filter Semester (Ganjil / Genap - melalui tahun ajaran terkait)
        if ($request->filled('semester')) {
            $kueri->whereHas('rapor.tahunAjaran', function ($r) use ($request) {
                $r->where('semester', $request->semester);
            });
        }

        // 3. Filter Tingkat Kelas
        if ($request->filled('tingkat_kelas')) {
            $kueri->where('tingkat_kelas', $request->tingkat_kelas);
        }

        // 4. Filter Kategori Masuk (Pindahan vs Pemula / Baru)
        $kategoriMasuk = $request->input('kategori_masuk') ?: $request->input('tipe_masuk');
        if (! empty($kategoriMasuk)) {
            if ($kategoriMasuk === 'pindahan') {
                $kueri->whereNotNull('pindahan_dari_sekolah')->where('pindahan_dari_sekolah', '!=', '');
            } elseif ($kategoriMasuk === 'pemula' || $kategoriMasuk === 'baru') {
                $kueri->where(function ($q) {
                    $q->whereNull('pindahan_dari_sekolah')->orWhere('pindahan_dari_sekolah', '');
                });
            }
        }

        // 5. Filter Program Pendidikan (Paket A, B, C)
        if ($request->filled('program')) {
            $kueri->where('program_pendidikan', $request->program);
        }

        // 6. Pencarian Cepat Nama / NISN / No Induk
        if ($request->filled('q')) {
            $keyword = '%'.$request->q.'%';
            $kueri->where(function ($q) use ($keyword) {
                $q->where('nama_lengkap', 'like', $keyword)
                    ->orWhere('nisn', 'like', $keyword)
                    ->orWhere('nomor_induk', 'like', $keyword);
            });
        }

        $daftarMurid = $kueri->orderBy('nama_lengkap', 'asc')->paginate(15)->withQueryString();
        $daftarTahunAjaran = TahunAjaran::orderBy('tanggal_mulai', 'desc')->get();
        $tahunAjaranAktif = TahunAjaran::where('is_aktif', true)->first();

        // Statistik Bimbingan Tutor
        $totalBimbingan = Murid::where(function ($q) use ($user) {
            $q->where('tutor_id', $user->id)
                ->orWhereHas('rombel', function ($r) use ($user) {
                    $r->where('tutor_id', $user->id);
                })
                ->orWhereHas('rapor.rombel', function ($r) use ($user) {
                    $r->where('tutor_id', $user->id);
                });
        })->where(fn ($q) => $q->where('status_murid', 'aktif')->orWhereNull('status_murid'))->count();

        $totalAbk = Murid::where(function ($q) use ($user) {
            $q->where('tutor_id', $user->id)
                ->orWhereHas('rombel', function ($r) use ($user) {
                    $r->where('tutor_id', $user->id);
                })
                ->orWhereHas('rapor.rombel', function ($r) use ($user) {
                    $r->where('tutor_id', $user->id);
                });
        })->where(fn ($q) => $q->where('status_murid', 'aktif')->orWhereNull('status_murid'))->where('is_abk', true)->count();

        $totalPindahan = Murid::where(function ($q) use ($user) {
            $q->where('tutor_id', $user->id)
                ->orWhereHas('rombel', function ($r) use ($user) {
                    $r->where('tutor_id', $user->id);
                })
                ->orWhereHas('rapor.rombel', function ($r) use ($user) {
                    $r->where('tutor_id', $user->id);
                });
        })->where(fn ($q) => $q->where('status_murid', 'aktif')->orWhereNull('status_murid'))
            ->whereNotNull('pindahan_dari_sekolah')->where('pindahan_dari_sekolah', '!=', '')->count();

        return view('tutor.murid.index', compact(
            'daftarMurid',
            'daftarTahunAjaran',
            'tahunAjaranAktif',
            'totalBimbingan',
            'totalAbk',
            'totalPindahan'
        ));
    }

    /**
     * Menampilkan Detail Profil & Catatan Pembimbingan Murid.
     */
    public function show(Murid $murid): View
    {
        $user = Auth::user();

        // Verifikasi Otorisasi
        $isAuthorized = ($murid->tutor_id === $user->id) ||
            ($murid->rombel && $murid->rombel->tutor_id === $user->id) ||
            $murid->rapor()->whereHas('rombel', fn ($r) => $r->where('tutor_id', $user->id))->exists() ||
            $murid->rapor()->whereHas('rombel.mataPelajaran', fn ($m) => $m->where('rombel_mata_pelajaran.tutor_id', $user->id))->exists();

        if (! $isAuthorized) {
            abort(403, 'Anda tidak memiliki hak akses untuk data murid ini.');
        }

        $murid->load([
            'rombel.tahunAjaran',
            'wali',
            'dokumen',
            'rapor.tahunAjaran',
            'rapor.rombel',
            'rapor.nilaiAkademik.mataPelajaran',
            'rapor.nilaiAkademik.tutor',
        ]);

        // Kumpulkan rombel yang pernah diikuti murid ini
        $rombelIds = $murid->rapor->pluck('rombel_id')->filter()->unique();
        if ($murid->rombel) {
            $rombelIds->push($murid->rombel->id);
        }
        $rombelIds = $rombelIds->unique()->values();

        // Ambil daftar mata pelajaran yang diampu oleh tutor login pada rombel murid ini
        $mapelDiampu = MataPelajaran::whereHas('rombel', function ($q) use ($rombelIds, $user) {
            $q->whereIn('rombel.id', $rombelIds)
                ->where('rombel_mata_pelajaran.tutor_id', $user->id);
        })->get();

        // Jika tutor bertindak sebagai wali rombel atau pembimbing utama, sediakan seluruh mapel di rombel
        $isWali = Rombel::whereIn('id', $rombelIds)->where('tutor_id', $user->id)->exists() || ($murid->tutor_id === $user->id);
        if ($isWali && $mapelDiampu->isEmpty()) {
            $mapelDiampu = MataPelajaran::whereHas('rombel', function ($q) use ($rombelIds) {
                $q->whereIn('rombel.id', $rombelIds);
            })->get();
        }

        // Jika masih kosong, fallback ke mapel program dasar murid (mendukung format PMB panjang)
        if ($mapelDiampu->isEmpty() && ! empty($murid->program_pendidikan)) {
            $programDasar = Murid::normalisasiProgramDasar($murid->program_pendidikan);
            $mapelDiampu = MataPelajaran::where(function ($q) use ($programDasar, $murid) {
                $q->where('program', $programDasar)
                    ->orWhere('program', $murid->program_pendidikan)
                    ->orWhere('program', 'like', $programDasar.'%');
            })->get();
        }

        return view('tutor.murid.detail', compact('murid', 'mapelDiampu'));
    }

    /**
     * Menyimpan nilai individual asesmen Kurikulum Merdeka langsung untuk 1 murid.
     */
    public function simpanNilaiIndividual(Murid $murid, Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'rapor_akademik_id' => 'required|exists:rapor_akademik,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'nilai_pengetahuan' => 'required|numeric|min:0|max:100',
            'nilai_keterampilan' => 'required|numeric|min:0|max:100',
            'nilai_sikap' => 'required|in:A,B,C,D',
            'deskripsi_capaian' => 'nullable|string|max:1000',
        ]);

        // Pastikan rapor_akademik_id milik murid ini
        $rapor = $murid->rapor()->where('id', $validated['rapor_akademik_id'])->firstOrFail();
        $mapel = MataPelajaran::findOrFail($validated['mata_pelajaran_id']);

        // Verifikasi Otorisasi: wali kelas, atau tutor pengampu mata pelajaran terkait pada rombel rapor
        $isWaliKelas = ($murid->tutor_id === $user->id) ||
            ($murid->rombel && $murid->rombel->tutor_id === $user->id) ||
            ($rapor->rombel && $rapor->rombel->tutor_id === $user->id);

        $isPengajarMapel = $murid->rapor()
            ->whereHas('rombel.mataPelajaran', fn ($m) => $m
                ->where('rombel_mata_pelajaran.tutor_id', $user->id)
                ->where('rombel_mata_pelajaran.mata_pelajaran_id', $mapel->id))
            ->exists();

        if (! $isWaliKelas && ! $isPengajarMapel) {
            abort(403, 'Anda tidak memiliki hak otorisasi untuk menilai mata pelajaran ini pada murid tersebut.');
        }

        // Hitung predikat otomatis berdasarkan KKM
        $predikatPengetahuan = NilaiAkademik::HitungPredikat((int) $validated['nilai_pengetahuan'], $mapel->kkm ?? 75);
        $predikatKeterampilan = NilaiAkademik::HitungPredikat((int) $validated['nilai_keterampilan'], $mapel->kkm ?? 75);

        NilaiAkademik::updateOrCreate(
            [
                'rapor_akademik_id' => $rapor->id,
                'mata_pelajaran_id' => $mapel->id,
            ],
            [
                'tutor_id' => $user->id,
                'nilai_pengetahuan' => (int) $validated['nilai_pengetahuan'],
                'predikat_pengetahuan' => $predikatPengetahuan,
                'nilai_keterampilan' => (int) $validated['nilai_keterampilan'],
                'predikat_keterampilan' => $predikatKeterampilan,
                'nilai_sikap' => $validated['nilai_sikap'],
                'sikap_dalam_mapel' => $validated['nilai_sikap'],
                'sikap_antar_mapel' => $validated['nilai_sikap'],
                'deskripsi_capaian' => $validated['deskripsi_capaian'] ?? '',
            ]
        );

        \App\Models\LogAudit::catat(
            tindakan: 'simpan_nilai_individual_tutor',
            modul: 'akademik',
            targetId: $rapor->id,
            baru: [
                'murid_id' => $murid->id,
                'mata_pelajaran_id' => $mapel->id,
                'nilai_pengetahuan' => (int) $validated['nilai_pengetahuan'],
                'nilai_keterampilan' => (int) $validated['nilai_keterampilan'],
                'nilai_sikap' => $validated['nilai_sikap'],
            ]
        );

        return redirect()->route('tutor.murid.detail', $murid->id)
            ->with('sukses', 'Nilai asesmen '.$mapel->nama_mapel.' untuk murid '.$murid->nama_lengkap.' berhasil disimpan.');
    }
}
