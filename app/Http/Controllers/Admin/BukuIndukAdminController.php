<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SimpanBukuIndukRequest;
use App\Http\Requests\Admin\UpdateBukuIndukRequest;
use App\Models\DokumenMurid;
use App\Models\LogAudit;
use App\Models\MataPelajaran;
use App\Models\NilaiAkademik;
use App\Models\PemeriksaanBukuInduk;
use App\Models\PengaturanSitus;
use App\Models\Pengguna;
use App\Models\Murid;
use App\Models\ProgramPendidikan;
use App\Models\RaporAkademik;
use App\Models\Rombel;
use App\Models\TahunAjaran;
use App\Services\BukuIndukService;
use App\Services\LayananKonversiWebp;
use App\Services\Meilisearch\LayananMeilisearch;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BukuIndukAdminController extends Controller
{
    public function index(Request $request): View
    {
        try {
            $query = Murid::with('pengguna')->latest();

            if ($request->filled('program')) {
                $query->where('program_pendidikan', $request->program);
            }

            if ($request->filled('status')) {
                $statusVal = $request->status;
                $query->where('status_murid', $statusVal);
            }

            if ($request->filled('status_kunci')) {
                if ($request->status_kunci === 'dikunci') {
                    $query->where('is_dikunci', true);
                } elseif ($request->status_kunci === 'draf') {
                    $query->where(function ($sub) {
                        $sub->where('is_dikunci', false)->orWhereNull('is_dikunci');
                    });
                }
            }

            if ($request->filled('kelengkapan')) {
                switch ($request->kelengkapan) {
                    case 'lengkap':
                        $query->whereNotNull('nik')->where('nik', '!=', '')
                            ->whereNotNull('nisn')->where('nisn', '!=', '')
                            ->whereNotNull('nomor_induk')->where('nomor_induk', '!=', '')
                            ->whereNotNull('pasfoto_url')->where('pasfoto_url', '!=', '');
                        break;
                    case 'belum_lengkap':
                        $query->where(function ($sub) {
                            $sub->whereNull('nik')->orWhere('nik', '')
                                ->orWhereNull('nisn')->orWhere('nisn', '')
                                ->orWhereNull('nomor_induk')->orWhere('nomor_induk', '')
                                ->orWhereNull('pasfoto_url')->orWhere('pasfoto_url', '');
                        });
                        break;
                    case 'tanpa_nik':
                        $query->where(function ($sub) {
                            $sub->whereNull('nik')->orWhere('nik', '');
                        });
                        break;
                    case 'tanpa_nisn':
                        $query->where(function ($sub) {
                            $sub->whereNull('nisn')->orWhere('nisn', '');
                        });
                        break;
                    case 'tanpa_nis':
                        $query->where(function ($sub) {
                            $sub->whereNull('nomor_induk')->orWhere('nomor_induk', '');
                        });
                        break;
                    case 'tanpa_pasfoto':
                        $query->where(function ($sub) {
                            $sub->whereNull('pasfoto_url')->orWhere('pasfoto_url', '');
                        });
                        break;
                    case 'tanpa_ortu':
                        $query->where(function ($sub) {
                            $sub->whereNull('nama_ayah')->orWhere('nama_ayah', '')
                                ->orWhereNull('nama_ibu')->orWhere('nama_ibu', '');
                        });
                        break;
                }
            }

            if ($request->filled('q')) {
                $q = trim((string) $request->q);
                $service = app(LayananMeilisearch::class);
                $hasilMeili = $service->cari('murid', $q, ['nama_lengkap', 'nomor_register', 'nomor_induk', 'nisn', 'nik', 'alamat_lengkap'], 100);

                if ($hasilMeili !== null && ! empty($hasilMeili['ids'])) {
                    $query->whereIn('id', $hasilMeili['ids']);
                } else {
                    $query->where(function ($sub) use ($q) {
                        $sub->where('nama_lengkap', 'like', "%{$q}%")
                            ->orWhere('nomor_register', 'like', "%{$q}%")
                            ->orWhere('nomor_induk', 'like', "%{$q}%")
                            ->orWhere('nisn', 'like', "%{$q}%")
                            ->orWhere('nik', 'like', "%{$q}%");
                    });
                }
            }

            $daftarMurid = $query->paginate(15)->withQueryString();
            $statMurid = Murid::selectRaw("
                COUNT(*) as total,
                SUM(CASE WHEN status_murid = 'aktif' THEN 1 ELSE 0 END) as aktif,
                SUM(CASE WHEN status_murid = 'lulus' THEN 1 ELSE 0 END) as lulus,
                SUM(CASE WHEN is_dikunci = 1 THEN 1 ELSE 0 END) as dikunci,
                SUM(CASE WHEN is_dikunci = 0 OR is_dikunci IS NULL THEN 1 ELSE 0 END) as draf,
                SUM(CASE WHEN nik IS NOT NULL AND nik != '' THEN 1 ELSE 0 END) as ada_nik,
                SUM(CASE WHEN nisn IS NOT NULL AND nisn != '' THEN 1 ELSE 0 END) as ada_nisn,
                SUM(CASE WHEN nomor_induk IS NOT NULL AND nomor_induk != '' THEN 1 ELSE 0 END) as ada_nis,
                SUM(CASE WHEN pasfoto_url IS NOT NULL AND pasfoto_url != '' THEN 1 ELSE 0 END) as ada_pasfoto,
                SUM(CASE WHEN nama_ayah IS NOT NULL AND nama_ayah != '' AND nama_ibu IS NOT NULL AND nama_ibu != '' THEN 1 ELSE 0 END) as ada_ortu,
                SUM(CASE WHEN nik IS NOT NULL AND nik != '' AND nisn IS NOT NULL AND nisn != '' AND nomor_induk IS NOT NULL AND nomor_induk != '' AND pasfoto_url IS NOT NULL AND pasfoto_url != '' THEN 1 ELSE 0 END) as identitas_lengkap
            ")->first();

            $totalMurid = (int) ($statMurid->total ?? 0);
            $identitasLengkap = (int) ($statMurid->identitas_lengkap ?? 0);

            $jumlahStat = [
                'total' => $totalMurid,
                'aktif' => (int) ($statMurid->aktif ?? 0),
                'lulus' => (int) ($statMurid->lulus ?? 0),
                'dikunci' => (int) ($statMurid->dikunci ?? 0),
                'draf' => (int) ($statMurid->draf ?? 0),
                'ada_nik' => (int) ($statMurid->ada_nik ?? 0),
                'tanpa_nik' => max(0, $totalMurid - (int) ($statMurid->ada_nik ?? 0)),
                'ada_nisn' => (int) ($statMurid->ada_nisn ?? 0),
                'tanpa_nisn' => max(0, $totalMurid - (int) ($statMurid->ada_nisn ?? 0)),
                'ada_nis' => (int) ($statMurid->ada_nis ?? 0),
                'tanpa_nis' => max(0, $totalMurid - (int) ($statMurid->ada_nis ?? 0)),
                'ada_pasfoto' => (int) ($statMurid->ada_pasfoto ?? 0),
                'tanpa_pasfoto' => max(0, $totalMurid - (int) ($statMurid->ada_pasfoto ?? 0)),
                'ada_ortu' => (int) ($statMurid->ada_ortu ?? 0),
                'tanpa_ortu' => max(0, $totalMurid - (int) ($statMurid->ada_ortu ?? 0)),
                'identitas_lengkap' => $identitasLengkap,
                'identitas_belum_lengkap' => max(0, $totalMurid - $identitasLengkap),
                'persen_lengkap' => $totalMurid > 0 ? round(($identitasLengkap / $totalMurid) * 100, 1) : 0,
                'persen_dikunci' => $totalMurid > 0 ? round(((int) ($statMurid->dikunci ?? 0) / $totalMurid) * 100, 1) : 0,
            ];

            $distribusiProgram = Murid::selectRaw('program_pendidikan, COUNT(*) as jumlah')
                ->whereNotNull('program_pendidikan')
                ->where('program_pendidikan', '!=', '')
                ->groupBy('program_pendidikan')
                ->orderByDesc('jumlah')
                ->pluck('jumlah', 'program_pendidikan')
                ->toArray();

            $programList = ProgramPendidikan::orderBy('urutan')->get();
        } catch (\Throwable $e) {
            $daftarMurid = new LengthAwarePaginator([], 0, 15);
            $jumlahStat = [
                'total' => 0,
                'aktif' => 0,
                'lulus' => 0,
                'dikunci' => 0,
                'draf' => 0,
                'ada_nik' => 0,
                'tanpa_nik' => 0,
                'ada_nisn' => 0,
                'tanpa_nisn' => 0,
                'ada_nis' => 0,
                'tanpa_nis' => 0,
                'ada_pasfoto' => 0,
                'tanpa_pasfoto' => 0,
                'ada_ortu' => 0,
                'tanpa_ortu' => 0,
                'identitas_lengkap' => 0,
                'identitas_belum_lengkap' => 0,
                'persen_lengkap' => 0,
                'persen_dikunci' => 0,
            ];
            $distribusiProgram = [];
            $programList = collect();
        }

        return view('admin.buku_induk.index', [
            'daftarMurid' => $daftarMurid,
            'murid' => $daftarMurid,
            'jumlahStat' => $jumlahStat,
            'distribusiProgram' => $distribusiProgram,
            'programList' => $programList,
        ]);
    }

    public function buat(): View
    {
        $paketList = ProgramPendidikan::orderBy('urutan')->get();
        $daftarWali = Pengguna::role('orang_tua')->orderBy('nama')->get();
        $daftarTutor = Pengguna::role('tutor')->orderBy('nama')->get(['id', 'nama', 'nama_pengguna']);

        return view('admin.buku_induk.buat', [
            'paketList' => $paketList,
            'daftarWali' => $daftarWali,
            'daftarTutor' => $daftarTutor,
        ]);
    }

    public function simpan(SimpanBukuIndukRequest $request, BukuIndukService $bukuIndukService): RedirectResponse
    {
        try {
            $hasil = $bukuIndukService->buatMuridBaru($request);
            $murid = $hasil['murid'];

            session()->flash('kredensial_dibuat', $hasil['kredensial']);

            return redirect()->route('admin.buku_induk.tampil', $murid->id)
                ->with('sukses', "Murid {$murid->nama_lengkap} berhasil ditambahkan ke Buku Induk dengan Nomor Register: {$murid->nomor_register}.");
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'Gagal menambahkan murid: '.$e->getMessage());
        }
    }

    public function tampil(Murid $murid, BukuIndukService $bukuIndukService): View
    {
        $murid->load(['pemeriksaanBukuInduk.pemeriksa', 'dokumen', 'kartuPelajar', 'rapor.tahunAjaran', 'rapor.rombel', 'wali', 'tutorPembimbing']);
        $kelengkapan = $bukuIndukService->hitungKelengkapan($murid);

        return view('admin.buku_induk.tampil', [
            'murid' => $murid,
            'kelengkapan' => $kelengkapan,
        ]);
    }

    public function cetak(Murid $murid): View
    {
        $murid->load([
            'pengguna',
            'wali',
            'rapor.tahunAjaran',
            'rapor.rombel.waliTutor',
            'rapor.nilaiAkademik.mataPelajaran',
            'rapor.nilaiAkademik.tutor',
            'pemeriksaanBukuInduk.pemeriksa',
        ]);

        $pengaturan = [
            'nama_lembaga' => PengaturanSitus::ambil('nama_sekolah', 'PKBM PINTAR BERBAKAT'),
            'npsn' => PengaturanSitus::ambil('npsn', 'P9997451'),
            'ijin_operasional' => PengaturanSitus::ambil('ijin_operasional', '421.9/015/DISDIK-PNFI/2020'),
            'akreditasi' => PengaturanSitus::ambil('status_akreditasi', 'Terakreditasi B (BAN-PDM)'),
            'alamat' => PengaturanSitus::ambil('site_address', 'Jl. Raya Pendidikan No. 45, Kecamatan Sukamaju, Kota'),
            'telepon' => PengaturanSitus::ambil('site_phone', '0812-3456-7890'),
            'email' => PengaturanSitus::ambil('site_email', 'pkbmpikat@gmail.com'),
            'website' => PengaturanSitus::ambil('site_url', url('/')),
            'kepala_sekolah' => nama_kepala_sekolah(),
            'nip_kepala' => nip_kepala_sekolah(),
            'nuptk_kepala' => (string) (PengaturanSitus::ambil('nuptk_kepala_sekolah') ?: '-'),
        ];

        return view('admin.buku_induk.cetak', [
            'murid' => $murid,
            'pengaturan' => $pengaturan,
        ]);
    }

    public function edit(Murid $murid, BukuIndukService $bukuIndukService): View
    {
        $murid->load('wali');
        $paketList = ProgramPendidikan::orderBy('urutan')->get();
        $daftarWali = Pengguna::role('orang_tua')->orderBy('nama')->get();
        $daftarTutor = Pengguna::role('tutor')->orderBy('nama')->get(['id', 'nama', 'nama_pengguna']);
        $kelengkapan = $bukuIndukService->hitungKelengkapan($murid);

        return view('admin.buku_induk.edit', [
            'murid' => $murid,
            'paketList' => $paketList,
            'daftarWali' => $daftarWali,
            'daftarTutor' => $daftarTutor,
            'kelengkapan' => $kelengkapan,
        ]);
    }

    public function update(UpdateBukuIndukRequest $request, Murid $murid, BukuIndukService $bukuIndukService): RedirectResponse
    {
        try {
            $bukuIndukService->perbaruiMurid($request, $murid);

            if ($request->filled('bagian_parsial')) {
                return redirect()->route('admin.buku_induk.edit', ['murid' => $murid->id, 'bagian' => $request->input('bagian_parsial')])
                    ->with('sukses', 'Bagian '.$request->input('bagian_parsial').' Buku Induk berhasil disimpan.');
            }

            return redirect()->route('admin.buku_induk.tampil', $murid->id)
                ->with('sukses', 'Data Buku Induk register berhasil diperbarui.');
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'Gagal memperbarui data: '.$e->getMessage());
        }
    }

    public function hapus(Murid $murid): RedirectResponse
    {
        $murid = $murid;
        try {
            DB::beginTransaction();

            $dataLama = $murid->toArray();

            // Hapus berkas fisik pasfoto dan dokumen kesiswaan dari penyimpanan
            if ($murid->pasfoto_url && \Illuminate\Support\Facades\Storage::disk('public')->exists($murid->pasfoto_url)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($murid->pasfoto_url);
            }

            foreach ($murid->dokumen as $dokumen) {
                if ($dokumen->path_berkas && \Illuminate\Support\Facades\Storage::disk('public')->exists($dokumen->path_berkas)) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($dokumen->path_berkas);
                }
            }

            // Hapus pengguna jika terhubung
            if ($murid->pengguna) {
                $murid->pengguna->delete();
            }

            $murid->delete();

            LogAudit::catat(
                tindakan: 'hapus_buku_induk',
                modul: 'buku_induk',
                targetId: $murid->id,
                lama: $dataLama
            );

            DB::commit();

            return redirect()->route('admin.buku_induk.index')
                ->with('sukses', 'Data Buku Induk beserta akun pengguna terkait berhasil dihapus.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->with('error', 'Gagal menghapus data: '.$e->getMessage());
        }
    }

    public function toggleKunci(Murid $murid): RedirectResponse
    {
        $statusBaru = ! $murid->is_dikunci;
        $murid->update([
            'is_dikunci' => $statusBaru,
            'dikunci_pada' => $statusBaru ? now() : null,
        ]);

        LogAudit::catat(
            tindakan: $statusBaru ? 'kunci_buku_induk' : 'buka_kunci_buku_induk',
            modul: 'buku_induk',
            targetId: $murid->id
        );

        hapus_cache_badge_murid($murid->pengguna_id ? (int) $murid->pengguna_id : null);

        try {
            $judulNotif = $statusBaru ? 'Berkas Buku Induk Disahkan & Dikunci' : 'Kunci Berkas Buku Induk Dibuka Kembali';
            $pesanMurid = $statusBaru
                ? 'Seluruh berkas kesiswaan Anda telah diverifikasi dan disahkan secara resmi oleh Bagian Tata Usaha.'
                : 'Kunci berkas kesiswaan Anda dibuka kembali oleh Tata Usaha sehingga Anda dapat memperbarui dokumen yang diperlukan.';
            $pesanWali = $statusBaru
                ? "Berkas kesiswaan atas nama {$murid->nama_lengkap} telah diverifikasi dan disahkan resmi oleh Bagian Tata Usaha."
                : "Kunci berkas kesiswaan atas nama {$murid->nama_lengkap} dibuka kembali oleh Tata Usaha untuk pembaruan dokumen.";

            $murid->pengguna?->notify(new \App\Notifications\NotifikasiSistem(
                judul: $judulNotif,
                pesan: $pesanMurid,
                tautan: route('murid.dokumen.index'),
                kategori: 'kesiswaan'
            ));

            $murid->wali?->notify(new \App\Notifications\NotifikasiSistem(
                judul: $judulNotif,
                pesan: $pesanWali,
                tautan: route('orangtua.dashboard'),
                kategori: 'kesiswaan'
            ));
        } catch (\Throwable) {
        }

        $status = $statusBaru ? 'dikunci & sah' : 'dibuka kembali (draft)';

        return back()->with('sukses', "Status berkas murid berhasil diubah menjadi {$status}.");
    }

    public function inspek(Request $request, Murid $murid): RedirectResponse
    {
        $murid = $murid;
        $request->validate([
            'jabatan_pemeriksa' => ['required', 'string'],
            'catatan_pemeriksaan' => ['required', 'string'],
        ]);

        PemeriksaanBukuInduk::create([
            'murid_id' => $murid->id,
            'pemeriksa_id' => auth()->id(),
            'jabatan_pemeriksa' => $request->jabatan_pemeriksa,
            'tanggal_pemeriksaan' => now()->toDateString(),
            'catatan_pemeriksaan' => $request->catatan_pemeriksaan,
        ]);

        LogAudit::catat('pemeriksaan_buku_induk', 'buku_induk', $murid->id);

        return back()->with('sukses', 'Log pemeriksaan Buku Induk berhasil dicatat.');
    }

    // =========================================================
    // MANAJEMEN RAPOR / DATA NILAI MURID
    // =========================================================

    public function indexRapor(Murid $murid): View
    {
        $murid->load(['rapor.tahunAjaran', 'rapor.rombel']);

        return view('admin.buku_induk.tampil', [
            'murid' => $murid,
            'tab' => 'rapor',
        ]);
    }

    public function buatRapor(Murid $murid): View
    {
        $tahunAjaran = TahunAjaran::orderBy('is_aktif', 'desc')->latest()->get();
        $rombel = Rombel::where('program', $murid->program_pendidikan)->latest()->get();

        if ($rombel->isEmpty()) {
            $rombel = Rombel::latest()->get();
        }

        return view('admin.buku_induk.rapor_buat', [
            'murid' => $murid,
            'tahunAjaran' => $tahunAjaran,
            'rombel' => $rombel,
        ]);
    }

    public function simpanRapor(Request $request, Murid $murid): RedirectResponse
    {
        $murid = $murid;
        $request->validate([
            'tahun_ajaran_id' => ['required', 'exists:tahun_ajaran,id'],
            'rombel_id' => ['required', 'exists:rombel,id'],
        ]);

        try {
            DB::beginTransaction();

            $rapor = RaporAkademik::firstOrCreate([
                'murid_id' => $murid->id,
                'tahun_ajaran_id' => $request->tahun_ajaran_id,
                'rombel_id' => $request->rombel_id,
            ]);

            // Auto-enroll mata pelajaran rombel ini ke Rapor Murid
            $rombel = Rombel::with('mataPelajaran')->find($request->rombel_id);
            foreach ($rombel->mataPelajaran as $mapel) {
                NilaiAkademik::firstOrCreate([
                    'rapor_akademik_id' => $rapor->id,
                    'mata_pelajaran_id' => $mapel->id,
                ], [
                    'tutor_id' => $mapel->pivot->tutor_id ?? null,
                    'nilai_pengetahuan' => 0,
                    'predikat_pengetahuan' => 'D',
                    'nilai_keterampilan' => 0,
                    'predikat_keterampilan' => 'D',
                    'nilai_sikap' => 'B',
                    'sikap_dalam_mapel' => 'B',
                    'sikap_antar_mapel' => 'B',
                    'deskripsi_capaian' => 'Kompetensi cukup.',
                ]);
            }

            LogAudit::catat(
                tindakan: 'buat_rapor_akademik',
                modul: 'akademik',
                targetId: $rapor->id
            );

            DB::commit();

            return redirect()->route('admin.buku_induk.rapor.edit', [$murid->id, $rapor->id])
                ->with('sukses', 'Lembar Rapor baru berhasil dibuat. Silakan isi nilai rapor.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->with('error', 'Gagal membuat Rapor: '.$e->getMessage());
        }
    }

    public function tampilRapor(Murid $murid, mixed $rapor): View
    {
        $rapor = $rapor instanceof RaporAkademik ? $rapor : RaporAkademik::findOrFail($rapor);
        $murid->load([
            'pengguna',
            'wali',
            'rombel.tahunAjaran',
            'rombel.mataPelajaran',
            'rapor.tahunAjaran',
            'rapor.rombel.waliTutor',
            'rapor.nilaiAkademik.mataPelajaran',
            'rapor.nilaiAkademik.tutor',
        ]);
        $rapor->load(['tahunAjaran', 'rombel.waliTutor', 'nilaiAkademik.mataPelajaran', 'nilaiAkademik.tutor']);

        $pengaturan = [
            'nama_lembaga' => PengaturanSitus::ambil('nama_sekolah', 'PKBM PINTAR BERBAKAT'),
            'npsn' => PengaturanSitus::ambil('npsn', 'P9997451'),
            'kepala_sekolah' => nama_kepala_sekolah(),
            'nip_kepala' => nip_kepala_sekolah(),
        ];

        return view('admin.buku_induk.rapor_tampil', [
            'murid' => $murid,
            'rapor' => $rapor,
            'pengaturan' => $pengaturan,
        ]);
    }

    public function cetakRapor(Murid $murid, mixed $rapor): View
    {
        $rapor = $rapor instanceof RaporAkademik ? $rapor : RaporAkademik::findOrFail($rapor);
        $murid->load([
            'pengguna',
            'wali',
            'rombel.tahunAjaran',
            'rombel.mataPelajaran',
            'rapor.tahunAjaran',
            'rapor.rombel.waliTutor',
            'rapor.nilaiAkademik.mataPelajaran',
            'rapor.nilaiAkademik.tutor',
        ]);
        $rapor->load(['tahunAjaran', 'rombel.waliTutor', 'nilaiAkademik.mataPelajaran', 'nilaiAkademik.tutor']);

        $pengaturan = [
            'nama_lembaga' => PengaturanSitus::ambil('nama_sekolah', 'PKBM PINTAR BERBAKAT'),
            'npsn' => PengaturanSitus::ambil('npsn', 'P9997451'),
            'kepala_sekolah' => nama_kepala_sekolah(),
            'nip_kepala' => nip_kepala_sekolah(),
        ];

        return view('admin.buku_induk.rapor_cetak', [
            'murid' => $murid,
            'rapor' => $rapor,
            'pengaturan' => $pengaturan,
        ]);
    }

    public function editRapor(Murid $murid, mixed $rapor): View
    {
        $rapor = $rapor instanceof RaporAkademik ? $rapor : RaporAkademik::findOrFail($rapor);
        $murid = $murid;
        $rapor->load(['tahunAjaran', 'rombel.mataPelajaran', 'nilaiAkademik.mataPelajaran']);

        // Auto-enroll fallback jika rombel belum memiliki mapel terhubung
        if ($rapor->rombel && $rapor->rombel->mataPelajaran->isEmpty()) {
            $mapelToEnroll = MataPelajaran::where('program', $rapor->rombel->program)->get();
            if ($mapelToEnroll->isEmpty()) {
                $mapelToEnroll = MataPelajaran::orderBy('urutan')->get();
            }
            if ($mapelToEnroll->isNotEmpty()) {
                $syncData = [];
                $tutorDefault = Pengguna::where('peran', 'tutor')->where('status', 'aktif')->first();
                foreach ($mapelToEnroll as $m) {
                    $syncData[$m->id] = ['tutor_id' => $rapor->rombel->tutor_id ?? $tutorDefault?->id];
                }
                $rapor->rombel->mataPelajaran()->sync($syncData);
                $rapor->load('rombel.mataPelajaran');
            }
        }

        $tutors = Pengguna::where('peran', 'tutor')->where('status', 'aktif')->orderBy('nama')->get();

        return view('admin.buku_induk.rapor_edit', [
            'murid' => $murid,
            'rapor' => $rapor,
            'tutors' => $tutors,
        ]);
    }

    public function updateRapor(Request $request, Murid $murid, mixed $rapor, BukuIndukService $bukuIndukService): RedirectResponse
    {
        $rapor = $rapor instanceof RaporAkademik ? $rapor : RaporAkademik::findOrFail($rapor);
        $request->validate([
            'hadir' => ['required', 'integer', 'min:0'],
            'izin' => ['required', 'integer', 'min:0'],
            'sakit' => ['required', 'integer', 'min:0'],
            'alpa' => ['required', 'integer', 'min:0'],
        ]);

        // Pengaman penerbitan rapor (Publishing Guardrail):
        // Mencegah rapor murid baru diterbitkan jika belum mengikuti UAS / belum memiliki nilai asesmen
        if ($request->boolean('is_terbit')) {
            $adaNilai = false;
            if ($request->has('nilai') && is_array($request->nilai)) {
                foreach ($request->nilai as $item) {
                    if (((float) ($item['pengetahuan'] ?? 0)) > 0 || ((float) ($item['keterampilan'] ?? 0)) > 0) {
                        $adaNilai = true;
                        break;
                    }
                }
            }
            if (! $adaNilai) {
                $adaNilai = $rapor->nilaiAkademik()
                    ->where(function ($query) {
                        $query->where('nilai_pengetahuan', '>', 0)
                            ->orWhere('nilai_keterampilan', '>', 0);
                    })->exists();
            }

            if (! $adaNilai) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Rapor tidak dapat diterbitkan karena murid belum memiliki nilai Ujian Akhir Semester / Asesmen Sumatif (seluruh nilai masih 0). Rapor murid baru harus tetap berstatus semester berjalan hingga proses evaluasi pembelajaran selesai.');
            }
        }

        $bukuIndukService->perbaruiRaporMurid($request, $rapor);

        return redirect()->route('admin.buku_induk.rapor.tampil', ['murid' => $murid->id, 'rapor' => $rapor->id])
            ->with('sukses', 'Data Nilai Rapor murid berhasil disimpan.');
    }

    public function hapusRapor(Murid $murid, mixed $rapor): RedirectResponse
    {
        $rapor = $rapor instanceof RaporAkademik ? $rapor : RaporAkademik::findOrFail($rapor);
        $murid = $murid;
        try {
            DB::beginTransaction();

            $dataLama = $rapor->toArray();
            $rapor->delete();

            LogAudit::catat(
                tindakan: 'hapus_rapor_akademik',
                modul: 'akademik',
                targetId: $rapor->id,
                lama: $dataLama
            );

            DB::commit();

            return redirect()->route('admin.buku_induk.tampil', $murid->id)
                ->with('sukses', 'Lembar Rapor dan nilai akademiknya berhasil dihapus.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->with('error', 'Gagal menghapus lembar rapor: '.$e->getMessage());
        }
    }

    /**
     * Unggah berkas dokumen pendukung Buku Induk oleh Admin TU.
     */
    public function unggahDokumen(Request $request, Murid $murid): RedirectResponse
    {
        $murid = $murid;
        $validJenis = implode(',', array_keys(DokumenMurid::DAFTAR_JENIS_DOKUMEN));

        $request->validate([
            'jenis_dokumen' => ['required', 'string', 'in:'.$validJenis],
            'berkas' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf,docx', 'max:5120'],
        ]);

        $file = $request->file('berkas');
        $namaBerkas = $file->getClientOriginalName();
        $format = $file->getClientOriginalExtension();
        $disk = ($request->jenis_dokumen === 'pasfoto') ? 'public' : 'local';
        $path = $file->store('dokumen_murid', $disk);

        $dokumen = DokumenMurid::create([
            'murid_id' => $murid->id,
            'jenis_dokumen' => $request->jenis_dokumen,
            'nama_berkas' => $namaBerkas,
            'path_berkas' => $path,
            'format_berkas' => $format,
        ]);

        LogAudit::catat(
            tindakan: 'unggah_dokumen_buku_induk',
            modul: 'buku_induk',
            targetId: $murid->id,
            baru: $dokumen->toArray()
        );

        return redirect()->route('admin.buku_induk.tampil', ['murid' => $murid->id, 'tab' => 'inspeksi'])
            ->with('sukses', 'Dokumen '.$dokumen->label_jenis_dokumen.' berhasil diunggah.');
    }

    /**
     * Hapus berkas dokumen pendukung Buku Induk oleh Admin TU.
     */
    public function hapusDokumen(Murid $murid, DokumenMurid $dokumen): RedirectResponse
    {
        $murid = $murid;
        if ($dokumen->murid_id !== $murid->id && $dokumen->peserta_didik_id !== $murid->id) {
            abort(403, 'Akses tidak sah.');
        }

        $dataLama = $dokumen->toArray();
        if ($dokumen->path_berkas) {
            if (Storage::disk('local')->exists($dokumen->path_berkas)) {
                Storage::disk('local')->delete($dokumen->path_berkas);
            } elseif (Storage::disk('public')->exists($dokumen->path_berkas)) {
                Storage::disk('public')->delete($dokumen->path_berkas);
            }
        }
        $dokumen->delete();

        LogAudit::catat(
            tindakan: 'hapus_dokumen_buku_induk',
            modul: 'buku_induk',
            targetId: $murid->id,
            lama: $dataLama
        );

        return redirect()->route('admin.buku_induk.tampil', ['murid' => $murid->id, 'tab' => 'inspeksi'])
            ->with('sukses', 'Dokumen pendukung berhasil dihapus.');
    }

    /**
     * Konfirmasi kesesuaian kelas Dapodik untuk murid pindahan dari sekolah lain.
     * Mengesahkan mutasi kelas dari kelas awal ke kelas pengajuan berdasarkan bukti surat & rapor.
     */
    public function konfirmasiDapodik(Request $request, Murid $murid): RedirectResponse
    {
        $murid = $murid;
        $request->validate([
            'nomor_surat_konfirmasi_dapodik' => ['required', 'string', 'max:150'],
            'tanggal_konfirmasi_dapodik' => ['required', 'date'],
            'tingkat_kelas_tujuan' => ['nullable', 'string', 'max:20'],
            'nomor_surat_pernyataan' => ['nullable', 'string', 'max:150'],
            'catatan_konfirmasi_dapodik' => ['nullable', 'string', 'max:1000'],
            'berkas_surat_pernyataan' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
        ]);

        try {
            DB::beginTransaction();

            $dataLama = $murid->toArray();
            $berkasUrl = $murid->berkas_surat_pernyataan_url;

            if ($request->hasFile('berkas_surat_pernyataan')) {
                $file = $request->file('berkas_surat_pernyataan');
                $namaBerkas = $file->getClientOriginalName();
                $format = $file->getClientOriginalExtension();
                $path = $file->store('dokumen_murid', 'public');
                $berkasUrl = Storage::url($path);

                DokumenMurid::create([
                    'murid_id' => $murid->id,
                    'jenis_dokumen' => 'surat_mutasi',
                    'nama_berkas' => 'Surat Pernyataan Mutasi & Rapor - '.$namaBerkas,
                    'path_berkas' => $path,
                    'format_berkas' => $format,
                ]);
            }

            // Tentukan kelas tujuan resmi (dari input atau dari kelas pengajuan sebelumnya)
            $tingkatTujuan = $request->tingkat_kelas_tujuan ?: ($murid->tingkat_kelas_pengajuan ?: $murid->tingkat_kelas);

            $murid->update([
                'status_konfirmasi_dapodik' => 'terkonfirmasi',
                'tingkat_kelas' => (string) $tingkatTujuan,
                'tingkat_kelas_pengajuan' => (string) $tingkatTujuan,
                'diterima_di_tingkat' => (string) $tingkatTujuan,
                'nomor_surat_konfirmasi_dapodik' => $request->nomor_surat_konfirmasi_dapodik,
                'tanggal_konfirmasi_dapodik' => $request->tanggal_konfirmasi_dapodik,
                'catatan_konfirmasi_dapodik' => $request->catatan_konfirmasi_dapodik,
                'nomor_surat_pernyataan' => $request->nomor_surat_pernyataan ?: $murid->nomor_surat_pernyataan,
                'berkas_surat_pernyataan_url' => $berkasUrl,
            ]);

            LogAudit::catat(
                tindakan: 'konfirmasi_dapodik_murid',
                modul: 'buku_induk',
                targetId: $murid->id,
                lama: $dataLama,
                baru: $murid->toArray()
            );

            DB::commit();

            return redirect()->route('admin.buku_induk.tampil', ['murid' => $murid->id, 'tab' => 'dapodik'])
                ->with('sukses', "Kesesuaian Dapodik berhasil dikonfirmasi. Murid resmi tercatat di Kelas {$murid->tingkat_kelas}.");
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->withInput()->with('error', 'Gagal memproses konfirmasi Dapodik: '.$e->getMessage());
        }
    }

    /**
     * Membatalkan konfirmasi Dapodik dan mengembalikan murid ke kelas awal program.
     */
    public function batalkanKonfirmasiDapodik(Murid $murid): RedirectResponse
    {
        try {
            DB::beginTransaction();

            $dataLama = $murid->toArray();
            $tingkatTetap = $murid->tingkat_kelas_pengajuan ?: $murid->tingkat_kelas;

            $murid->update([
                'status_konfirmasi_dapodik' => 'belum_dikonfirmasi',
                'tingkat_kelas' => $tingkatTetap,
                'diterima_di_tingkat' => $tingkatTetap,
                'catatan_konfirmasi_dapodik' => ($murid->catatan_konfirmasi_dapodik ? $murid->catatan_konfirmasi_dapodik."\n" : '').'[Status verifikasi Dapodik dikembalikan ke Belum Terverifikasi pada '.now()->translatedFormat('d F Y H:i').']',
            ]);

            LogAudit::catat(
                tindakan: 'batalkan_konfirmasi_dapodik_murid',
                modul: 'buku_induk',
                targetId: $murid->id,
                lama: $dataLama,
                baru: $murid->toArray()
            );

            DB::commit();

            return redirect()->route('admin.buku_induk.tampil', ['murid' => $murid->id, 'tab' => 'dapodik'])
                ->with('sukses', "Status verifikasi Dapodik dikembalikan ke status belum terverifikasi (Murid tetap tercatat di Kelas {$tingkatTetap}).");
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->with('error', 'Gagal membatalkan konfirmasi Dapodik: '.$e->getMessage());
        }
    }

    /**
     * Terbitkan akun login orang tua baru dan tautkan ke murid (1-klik dari panel admin).
     */
    public function terbitkanAkunWali(Murid $murid, BukuIndukService $bukuIndukService): RedirectResponse
    {
        try {
            DB::beginTransaction();

            $hasil = $bukuIndukService->buatDanTautkanAkunWali($murid);
            $penggunaWali = $hasil['pengguna'];
            $usernameWali = $penggunaWali->nama_pengguna;
            $passwordWali = $hasil['password'];

            LogAudit::catat(
                tindakan: 'terbitkan_akun_wali',
                modul: 'buku_induk',
                targetId: $murid->id,
                baru: ['wali_id' => $penggunaWali->id, 'nama_pengguna' => $usernameWali]
            );

            session()->flash('kredensial_dibuat', [
                'murid' => [
                    'nama' => $murid->nama_lengkap,
                    'username' => $murid->pengguna?->nama_pengguna ?? '-',
                    'password' => 'Tetap / Tidak Berubah',
                ],
                'wali' => [
                    'nama' => $penggunaWali->nama,
                    'username' => $usernameWali,
                    'password' => $passwordWali,
                    'tipe' => 'Akun Orang Tua Baru Diterbitkan',
                ],
            ]);

            DB::commit();

            return back()->with('sukses', "Akun orang tua ({$usernameWali}) berhasil diterbitkan dan ditautkan ke {$murid->nama_lengkap}.");
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->with('error', 'Gagal menerbitkan akun orang tua: ' . $e->getMessage());
        }
    }

    /**
     * Reset kata sandi akun orang tua menjadi password default (1-klik dari panel admin).
     */
    public function resetPasswordWali(Murid $murid): RedirectResponse
    {
        $wali = $murid->wali;
        if (! $wali) {
            return back()->with('error', 'Murid ini belum memiliki akun orang tua yang tertaut.');
        }

        try {
            $passwordBaru = 'Pikat#' . strtoupper(Str::random(6));
            $wali->update([
                'kata_sandi' => Hash::make($passwordBaru),
                'status' => 'aktif',
                'wajib_ganti_password' => true,
            ]);

            \App\Models\LogAudit::catat(
                'reset_password_wali',
                'buku_induk',
                $wali->id,
                null,
                [
                    'target_wali_id' => $wali->id,
                    'target_username' => $wali->nama_pengguna,
                    'murid_id' => $murid->id,
                    'murid_nama' => $murid->nama_lengkap,
                    'admin_id' => auth()->id(),
                    'wajib_ganti_password' => true,
                    'metode' => 'permohonan_whatsapp_admin',
                ]
            );

            session()->flash('kredensial_dibuat', [
                'murid' => [
                    'nama' => $murid->nama_lengkap,
                    'username' => $murid->pengguna?->nama_pengguna ?? '-',
                    'password' => 'Tetap / Tidak Berubah',
                ],
                'wali' => [
                    'nama' => $wali->nama,
                    'username' => $wali->nama_pengguna,
                    'password' => $passwordBaru,
                    'tipe' => 'Kata Sandi Sementara Diterbitkan',
                ],
            ]);

            return back()->with('sukses', "Kata sandi sementara akun orang tua ({$wali->nama_pengguna}) berhasil dibuat: {$passwordBaru}. Pengguna wajib mengganti kata sandi saat pertama kali masuk.");
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal mereset kata sandi: ' . $e->getMessage());
        }
    }

}
