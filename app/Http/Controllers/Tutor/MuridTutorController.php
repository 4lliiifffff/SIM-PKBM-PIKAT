<?php

declare(strict_types=1);

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\LogAudit;
use App\Models\MataPelajaran;
use App\Models\Murid;
use App\Models\NilaiAkademik;
use App\Models\Pengguna;
use App\Models\RaporAkademik;
use App\Models\Rombel;
use App\Models\TahunAjaran;
use App\Notifications\NotifikasiSistem;
use App\Services\Akademik\LayananRuangLingkupTutor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MuridTutorController extends Controller
{
    public function __construct(
        protected LayananRuangLingkupTutor $ruangLingkup
    ) {}

    /**
     * Menampilkan Direktori Murid Bimbingan Tutor (SSOT lintas wali, pembimbing, dan pengampu mapel).
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        $baseQuery = $this->ruangLingkup->queryMuridBinaan($user, true);

        $kueri = (clone $baseQuery)->with([
            'rombel.tahunAjaran',
            'wali',
            'dokumen',
            'rapor.rombel',
            'rapor.tahunAjaran',
        ]);

        // 1. Filter Tahun Ajaran
        if ($request->filled('tahun_ajaran_id')) {
            $kueri->whereHas('rapor', function ($r) use ($request) {
                $r->where('rapor_akademik.tahun_ajaran_id', $request->input('tahun_ajaran_id'));
            });
        }

        // 2. Filter Semester (Ganjil / Genap melalui tahun ajaran rapor)
        if ($request->filled('semester')) {
            $kueri->whereHas('rapor.tahunAjaran', function ($r) use ($request) {
                $r->where('semester', $request->input('semester'));
            });
        }

        // 3. Filter Tingkat Kelas
        if ($request->filled('tingkat_kelas')) {
            $kueri->where('tingkat_kelas', $request->input('tingkat_kelas'));
        }

        // 4. Filter Kategori Masuk (Baru Tingkat Awal, Berjalan Lanjutan, Pindahan)
        $kategoriMasuk = $request->input('tipe_masuk') ?: $request->input('kategori_masuk');
        if (! empty($kategoriMasuk)) {
            if ($kategoriMasuk === 'pindahan') {
                $kueri->whereNotNull('pindahan_dari_sekolah')->where('pindahan_dari_sekolah', '!=', '');
            } elseif ($kategoriMasuk === 'baru' || $kategoriMasuk === 'pemula') {
                $kueri->where(function ($q) {
                    $q->whereNull('pindahan_dari_sekolah')->orWhere('pindahan_dari_sekolah', '');
                })->where(function ($q) {
                    $q->whereIn('tingkat_kelas', ['1', '7', '10', 1, 7, 10])
                        ->orWhereNull('tingkat_kelas')
                        ->orWhere('tingkat_kelas', '');
                });
            } elseif ($kategoriMasuk === 'lanjutan') {
                $kueri->where(function ($q) {
                    $q->whereNull('pindahan_dari_sekolah')->orWhere('pindahan_dari_sekolah', '');
                })->whereNotNull('tingkat_kelas')
                    ->where('tingkat_kelas', '!=', '')
                    ->whereNotIn('tingkat_kelas', ['1', '7', '10', 1, 7, 10]);
            }
        }

        // 5. Filter Program Pendidikan (Paket A, B, C dengan normalisasi format panjang PMB)
        if ($request->filled('program')) {
            $programInput = trim((string) $request->input('program'));
            $programDasar = Murid::normalisasiProgramDasar($programInput);
            $kueri->where(function ($q) use ($programInput, $programDasar) {
                $q->where('program_pendidikan', $programInput)
                    ->orWhere('program_pendidikan', $programDasar)
                    ->orWhere('program_pendidikan', 'like', $programDasar.'%');
            });
        }

        // 6. Filter Kebutuhan Khusus (Inklusi / ABK)
        if ($request->filled('status_abk')) {
            $statusAbk = $request->input('status_abk');
            if ($statusAbk === 'ya') {
                $kueri->where('is_abk', true);
            } elseif ($statusAbk === 'tidak') {
                $kueri->where(function ($q) {
                    $q->where('is_abk', false)->orWhereNull('is_abk');
                });
            }
        }

        // 7. Pencarian Cepat Nama / NISN / NIK / Nomor Induk / Nomor Register
        if ($request->filled('q')) {
            $keyword = '%'.trim((string) $request->input('q')).'%';
            $kueri->where(function ($q) use ($keyword) {
                $q->where('nama_lengkap', 'like', $keyword)
                    ->orWhere('nisn', 'like', $keyword)
                    ->orWhere('nik', 'like', $keyword)
                    ->orWhere('nomor_induk', 'like', $keyword)
                    ->orWhere('nomor_register', 'like', $keyword);
            });
        }

        $daftarMurid = $kueri->orderBy('nama_lengkap', 'asc')->paginate(15)->withQueryString();
        $daftarTahunAjaran = TahunAjaran::orderBy('tanggal_mulai', 'desc')->get();
        $tahunAjaranAktif = TahunAjaran::where('is_aktif', true)->first();

        // Statistik Bimbingan Tutor dari SSOT base query
        $totalBimbingan = (clone $baseQuery)->count();
        $totalAbk = (clone $baseQuery)->where('is_abk', true)->count();
        $totalPindahan = (clone $baseQuery)
            ->whereNotNull('pindahan_dari_sekolah')
            ->where('pindahan_dari_sekolah', '!=', '')
            ->count();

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
     * Menampilkan Detail Profil, Berkas Kesiswaan, Presensi Wali, dan Riwayat e-Rapor Murid.
     */
    public function show(Murid $murid): View
    {
        $user = Auth::user();

        // Verifikasi Otorisasi via SSOT (mencakup murid nonaktif/lulus di rombel binaan)
        $isAuthorized = $this->ruangLingkup->queryMuridBinaan($user, false)
            ->where('murid.id', $murid->id)
            ->exists();

        if (! $isAuthorized) {
            abort(403, 'Anda tidak memiliki hak akses untuk data murid ini.');
        }

        $murid->load([
            'rombel.tahunAjaran',
            'rombel.waliTutor',
            'wali',
            'dokumen',
            'rapor' => fn ($q) => $q->orderByDesc('tahun_ajaran_id')->orderByDesc('id'),
            'rapor.tahunAjaran',
            'rapor.rombel.waliTutor',
            'rapor.pengesahKepsek',
            'rapor.nilaiAkademik.mataPelajaran',
            'rapor.nilaiAkademik.tutor',
        ]);

        $rombelAktif = $murid->rombelAktif();
        $statusDokumenWajib = $murid->statusKelengkapanDokumenWajib();

        // Kumpulkan rombel yang pernah diikuti murid ini
        $rombelIds = $murid->rapor->pluck('rombel_id')->filter()->unique();
        if ($rombelAktif) {
            $rombelIds->push($rombelAktif->id);
        }
        $rombelIds = $rombelIds->unique()->values();

        // Ambil daftar mata pelajaran yang diampu oleh tutor login pada rombel murid ini
        $mapelDiampu = MataPelajaran::whereHas('rombel', function ($q) use ($rombelIds, $user) {
            $q->whereIn('rombel.id', $rombelIds)
                ->where('rombel_mata_pelajaran.tutor_id', $user->id);
        })->orderBy('nama_mapel')->get();

        // Jika tutor bertindak sebagai wali rombel atau pembimbing utama, sediakan seluruh mapel di rombel
        $isWali = Rombel::whereIn('id', $rombelIds)->where('tutor_id', $user->id)->exists()
            || ((int) $murid->tutor_id === (int) $user->id);

        if ($isWali && $mapelDiampu->isEmpty()) {
            $mapelDiampu = MataPelajaran::whereHas('rombel', function ($q) use ($rombelIds) {
                $q->whereIn('rombel.id', $rombelIds);
            })->orderBy('nama_mapel')->get();
        }

        // Jika masih kosong, fallback ke mapel program dasar murid
        if ($mapelDiampu->isEmpty() && ! empty($murid->program_pendidikan)) {
            $programDasar = Murid::normalisasiProgramDasar($murid->program_pendidikan);
            $mapelDiampu = MataPelajaran::where(function ($q) use ($programDasar, $murid) {
                $q->where('program', $programDasar)
                    ->orWhere('program', $murid->program_pendidikan)
                    ->orWhere('program', 'like', $programDasar.'%');
            })->orderBy('nama_mapel')->get();
        }

        // Pemetaan kewenangan Wali Kelas per lembar e-Rapor (untuk edit presensi, catatan wali, & ajukan pengesahan)
        $raporBolehKelolaWali = $murid->rapor->mapWithKeys(function (RaporAkademik $r) use ($user, $murid): array {
            return [$r->id => $this->ruangLingkup->bolehKelolaRaporWali($user, $murid, $r)];
        })->all();

        return view('tutor.murid.detail', compact(
            'murid',
            'rombelAktif',
            'statusDokumenWajib',
            'mapelDiampu',
            'raporBolehKelolaWali'
        ));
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

        $rapor = $murid->rapor()->where('id', $validated['rapor_akademik_id'])->firstOrFail();
        $mapel = MataPelajaran::findOrFail($validated['mata_pelajaran_id']);

        $isWaliKelas = $this->ruangLingkup->bolehKelolaRaporWali($user, $murid, $rapor);

        $isPengajarMapel = $murid->rapor()
            ->whereHas('rombel.mataPelajaran', fn ($m) => $m
                ->where('rombel_mata_pelajaran.tutor_id', $user->id)
                ->where('rombel_mata_pelajaran.mata_pelajaran_id', $mapel->id))
            ->exists();

        if (! $isWaliKelas && ! $isPengajarMapel) {
            abort(403, 'Anda tidak memiliki hak otorisasi untuk menilai mata pelajaran ini pada murid tersebut.');
        }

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

        LogAudit::catat(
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

    /**
     * Memperbarui presensi Butir 16, catatan akhlak/keterampilan/wali kelas, dan mengajukan pengesahan Kepala Sekolah.
     */
    public function perbaruiRaporWali(Request $request, Murid $murid, RaporAkademik $rapor): RedirectResponse
    {
        $user = Auth::user();

        if ((int) $rapor->murid_id !== (int) $murid->id) {
            abort(404, 'Lembar e-Rapor tidak sesuai dengan data murid terkait.');
        }

        if (! $this->ruangLingkup->bolehKelolaRaporWali($user, $murid, $rapor)) {
            abort(403, 'Hanya Wali Rombel atau Tutor Pembimbing yang berwenang memperbarui presensi dan catatan wali pada e-Rapor ini.');
        }

        if ($rapor->status_pengesahan_normal === 'disahkan') {
            return redirect()->route('tutor.murid.detail', $murid->id)
                ->with('error', 'e-Rapor ini sudah disahkan resmi oleh Kepala Sekolah sehingga tidak dapat diubah langsung.');
        }

        $validated = $request->validate([
            'hadir' => ['required', 'integer', 'min:0', 'max:366'],
            'sakit' => ['required', 'integer', 'min:0', 'max:366'],
            'izin' => ['required', 'integer', 'min:0', 'max:366'],
            'alpa' => ['required', 'integer', 'min:0', 'max:366'],
            'akhlak_nilai' => ['nullable', 'in:A,B,C,D'],
            'akhlak_keterangan' => ['nullable', 'string', 'max:1000'],
            'keterampilan_nilai' => ['nullable', 'in:A,B,C,D'],
            'keterampilan_keterangan' => ['nullable', 'string', 'max:1000'],
            'catatan_wali' => ['nullable', 'string', 'max:1000'],
            'ajukan_pengesahan' => ['nullable', 'boolean'],
        ]);

        $lama = $rapor->toArray();
        $dataUpdate = [
            'hadir' => (int) $validated['hadir'],
            'sakit' => (int) $validated['sakit'],
            'izin' => (int) $validated['izin'],
            'alpa' => (int) $validated['alpa'],
            'akhlak_nilai' => $validated['akhlak_nilai'] ?? $rapor->akhlak_nilai,
            'akhlak_keterangan' => isset($validated['akhlak_keterangan']) ? trim((string) $validated['akhlak_keterangan']) : $rapor->akhlak_keterangan,
            'keterampilan_nilai' => $validated['keterampilan_nilai'] ?? $rapor->keterampilan_nilai,
            'keterampilan_keterangan' => isset($validated['keterampilan_keterangan']) ? trim((string) $validated['keterampilan_keterangan']) : $rapor->keterampilan_keterangan,
            'catatan_wali' => isset($validated['catatan_wali']) ? trim((string) $validated['catatan_wali']) : $rapor->catatan_wali,
        ];

        $diajukan = $request->boolean('ajukan_pengesahan');
        if ($diajukan) {
            $dataUpdate['is_terbit'] = true;
            $dataUpdate['tanggal_terbit'] = $rapor->tanggal_terbit ?? now()->toDateString();
            $dataUpdate['status_pengesahan_kepsek'] = 'menunggu';
            $dataUpdate['catatan_kepsek'] = null;
        }

        $rapor->update($dataUpdate);

        if ($diajukan) {
            hapus_cache_badge_kepala_sekolah();
            hapus_cache_badge_tutor((int) $user->id);
            if ($murid->pengguna_id) {
                hapus_cache_badge_murid((int) $murid->pengguna_id);
            }

            try {
                $rapor->loadMissing('tahunAjaran');
                $periode = $rapor->tahunAjaran?->nama ?? 'Semester Aktif';
                $daftarKepsek = Pengguna::where('peran', 'kepala_sekolah')
                    ->where('status', 'aktif')
                    ->get();
                foreach ($daftarKepsek as $kepsek) {
                    $kepsek->notify(new NotifikasiSistem(
                        judul: "Pengajuan Pengesahan e-Rapor: {$murid->nama_lengkap}",
                        pesan: "Wali kelas {$user->nama} telah melengkapi presensi/revisi dan mengajukan pengesahan e-Rapor {$murid->nama_lengkap} ({$periode}).",
                        tautan: route('kepala_sekolah.persetujuan.index'),
                        kategori: 'akademik'
                    ));
                }
            } catch (\Throwable) {
            }
        }

        LogAudit::catat(
            tindakan: 'perbarui_rapor_wali_tutor',
            modul: 'akademik',
            targetId: $rapor->id,
            lama: $lama,
            baru: $rapor->fresh()->toArray()
        );

        $pesan = $diajukan
            ? "Presensi dan catatan wali e-Rapor {$murid->nama_lengkap} berhasil disimpan serta diajukan ke Kepala Sekolah untuk pengesahan."
            : "Presensi dan catatan wali e-Rapor {$murid->nama_lengkap} berhasil disimpan.";

        return redirect()->route('tutor.murid.detail', $murid->id)->with('sukses', $pesan);
    }
}
