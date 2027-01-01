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
use App\Models\TagihanPaketTahunan;
use App\Models\TagihanPembayaran;
use App\Models\TagihanRiwayatPembayaran;
use App\Models\TahunAjaran;
use App\Notifications\NotifikasiSistem;
use App\Services\Akademik\LayananRuangLingkupTutor;
use App\Services\Keuangan\LayananRingkasanTagihanKeluarga;
use App\Services\Keuangan\LayananTagihanSemester;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MuridTutorController extends Controller
{
    public function __construct(
        protected LayananRuangLingkupTutor $ruangLingkup,
        protected LayananTagihanSemester $layananSemester,
        protected LayananRingkasanTagihanKeluarga $layananRingkasanTagihan,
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
            'tagihanPembayaran' => fn ($q) => $q->whereNotIn('status', ['tidak_aktif', 'dibatalkan']),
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

        // Peta ringkas status tagihan tiap murid di halaman saat ini (100% Read-Only)
        $statusTagihanPerMurid = [];
        foreach ($daftarMurid as $m) {
            $posAktif = $m->tagihanPembayaran;
            $totalKew = (float) $posAktif->sum('nominal_tagihan');
            $totalBay = (float) $posAktif->sum('total_terbayar');
            $sisa = max(0.0, round($totalKew - $totalBay, 2));
            $tunggakan = (float) $posAktif
                ->filter(fn (TagihanPembayaran $t): bool => $t->status !== 'lunas' && $t->tanggal_jatuh_tempo && $t->tanggal_jatuh_tempo->lt(now()->startOfDay()))
                ->sum(fn (TagihanPembayaran $t): float => LayananRingkasanTagihanKeluarga::hitungSisaEfektif($t));

            if ($m->sedangDitangguhkanTagihan()) {
                $statusTag = 'ditangguhkan';
            } elseif ($totalKew <= 0) {
                $statusTag = 'belum_ada';
            } elseif ($tunggakan > 0) {
                $statusTag = 'menunggak';
            } elseif ($sisa <= 0) {
                $statusTag = 'lunas';
            } elseif ($totalBay > 0) {
                $statusTag = 'dicicil';
            } else {
                $statusTag = 'belum_dibayar';
            }

            $statusTagihanPerMurid[$m->id] = [
                'status' => $statusTag,
                'sisa' => $sisa,
                'tunggakan' => $tunggakan,
            ];
        }

        return view('tutor.murid.index', compact(
            'daftarMurid',
            'daftarTahunAjaran',
            'tahunAjaranAktif',
            'totalBimbingan',
            'totalAbk',
            'totalPindahan',
            'statusTagihanPerMurid'
        ));
    }

    /**
     * Halaman Ringkasan Tagihan Seluruh Murid Binaan Tutor (100% Read-Only).
     * Diisolasi secara ketat melalui LayananRuangLingkupTutor::queryMuridBinaan().
     */
    public function tagihanIndex(Request $request): View
    {
        $user = Auth::user();
        $cari = trim((string) $request->query('q', ''));
        $statusFilter = (string) $request->query('status_tagihan', 'semua');

        $kueri = $this->ruangLingkup->queryMuridBinaan($user, true)
            ->with([
                'wali',
                'rombel',
                'paketTagihan' => fn ($q) => $q->where('status_paket', '!=', 'batal')
                    ->with(['tahunAjaran', 'posTagihan'])
                    ->orderByDesc('id'),
                'tagihanPembayaran' => fn ($q) => $q->whereNotIn('status', ['tidak_aktif', 'dibatalkan']),
            ]);

        if ($cari !== '') {
            $keyword = '%'.$cari.'%';
            $kueri->where(function ($q) use ($keyword) {
                $q->where('nama_lengkap', 'like', $keyword)
                    ->orWhere('nisn', 'like', $keyword)
                    ->orWhere('nomor_induk', 'like', $keyword);
            });
        }

        $semuaBinaan = $kueri->orderByDesc('is_ditangguhkan_tagihan')->orderBy('nama_lengkap')->get();

        $rekapTagihan = $semuaBinaan->map(function (Murid $murid): array {
            $pktSemester = $murid->paketTagihan->first(fn (TagihanPaketTahunan $p): bool => $p->isTagihanSemester());
            $pktSpp = $murid->paketTagihan->first(fn (TagihanPaketTahunan $p): bool => $p->isTagihanSpp());

            $rincianSem = $pktSemester ? $this->layananSemester->hitungRincianBergulir($pktSemester) : null;
            $rincianSpp = $pktSpp ? $this->layananSemester->hitungRincianBergulir($pktSpp) : null;

            $posAktif = $murid->tagihanPembayaran;
            $totalKewajiban = round((float) $posAktif->sum('nominal_tagihan'), 2);
            $totalTerbayar = round((float) $posAktif->sum('total_terbayar'), 2);
            $sisaKewajiban = max(0.0, round($totalKewajiban - $totalTerbayar, 2));
            $tunggakanBerjalan = round((float) $posAktif
                ->filter(fn (TagihanPembayaran $t): bool => $t->status !== 'lunas' && $t->tanggal_jatuh_tempo && $t->tanggal_jatuh_tempo->lt(now()->startOfDay()))
                ->sum(fn (TagihanPembayaran $t): float => LayananRingkasanTagihanKeluarga::hitungSisaEfektif($t)), 2);

            $ditangguhkan = $murid->sedangDitangguhkanTagihan();
            $dispensasi = $murid->sedangDispensasiTagihan();

            if ($ditangguhkan) {
                $statusRingkas = 'ditangguhkan';
            } elseif ($totalKewajiban <= 0) {
                $statusRingkas = 'belum_ada';
            } elseif ($tunggakanBerjalan > 0) {
                $statusRingkas = 'menunggak';
            } elseif ($sisaKewajiban <= 0) {
                $statusRingkas = 'lunas';
            } elseif ($totalTerbayar > 0) {
                $statusRingkas = 'dicicil';
            } else {
                $statusRingkas = 'belum_dibayar';
            }

            return [
                'murid' => $murid,
                'rincian_semester' => $rincianSem,
                'rincian_spp' => $rincianSpp,
                'total_kewajiban' => $totalKewajiban,
                'total_terbayar' => $totalTerbayar,
                'sisa_kewajiban' => $sisaKewajiban,
                'tunggakan_berjalan' => $tunggakanBerjalan,
                'ditangguhkan' => $ditangguhkan,
                'dispensasi' => $dispensasi,
                'status_ringkas' => $statusRingkas,
            ];
        });

        $ringkasanStat = [
            'total_murid' => $rekapTagihan->count(),
            'lunas' => $rekapTagihan->where('status_ringkas', 'lunas')->count(),
            'menunggak' => $rekapTagihan->filter(fn (array $r): bool => $r['tunggakan_berjalan'] > 0 || $r['ditangguhkan'])->count(),
            'ditangguhkan' => $rekapTagihan->where('ditangguhkan', true)->count(),
            'total_tunggakan' => (float) $rekapTagihan->sum('tunggakan_berjalan'),
        ];

        if (in_array($statusFilter, ['ditangguhkan', 'menunggak', 'dicicil', 'belum_dibayar', 'lunas', 'belum_ada'], true)) {
            $rekapTagihan = $rekapTagihan->filter(function (array $row) use ($statusFilter): bool {
                if ($statusFilter === 'menunggak') {
                    return $row['tunggakan_berjalan'] > 0 || $row['ditangguhkan'];
                }

                return $row['status_ringkas'] === $statusFilter;
            })->values();
        }

        return view('tutor.murid.tagihan', compact(
            'rekapTagihan',
            'ringkasanStat',
            'cari',
            'statusFilter'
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

        // Detail Tagihan Murid (100% Read-Only, tanpa ekspos berkas foto bukti / nomor rekening pribadi orang tua)
        $semuaPaketMurid = TagihanPaketTahunan::with([
            'tahunAjaran',
            'entitasTujuan',
            'posTagihan.entitasTujuan',
            'posTagihan.alokasiPembayaran.riwayatPembayaran',
        ])
            ->where(function ($q) use ($murid) {
                $q->where('murid_id', $murid->id)->orWhere('peserta_didik_id', $murid->id);
            })
            ->where('status_paket', '!=', 'batal')
            ->orderByDesc('id')
            ->get();

        $daftarPaketSemester3Bln = $semuaPaketMurid
            ->filter(fn (TagihanPaketTahunan $p): bool => $p->isTagihanSemester())
            ->map(fn (TagihanPaketTahunan $p): array => $this->layananSemester->hitungRincianBergulir($p))
            ->values();

        $daftarPaketSpp6Bln = $semuaPaketMurid
            ->filter(fn (TagihanPaketTahunan $p): bool => $p->isTagihanSpp())
            ->map(fn (TagihanPaketTahunan $p): array => $this->layananSemester->hitungRincianBergulir($p))
            ->values();

        $tagihanMandiri = TagihanPembayaran::where(function ($q) use ($murid) {
            $q->where('murid_id', $murid->id)->orWhere('peserta_didik_id', $murid->id);
        })
            ->whereNull('paket_tahunan_id')
            ->whereNotIn('status', ['tidak_aktif', 'dibatalkan'])
            ->orderBy('tanggal_jatuh_tempo')
            ->get();

        // Riwayat pembayaran sah ter-sanitasi (Opsi 3A: hanya tanggal, nominal, status, & alokasi bulan; tanpa URL file bukti/rekening pribadi)
        $riwayatPembayaranSah = TagihanRiwayatPembayaran::with(['tagihan', 'alokasiPembayaran.tagihan'])
            ->whereHas('tagihan', function ($q) use ($murid) {
                $q->where('murid_id', $murid->id)->orWhere('peserta_didik_id', $murid->id);
            })
            ->whereIn('status', ['diterima', 'menunggu_konfirmasi'])
            ->orderByDesc('tanggal_bayar')
            ->orderByDesc('id')
            ->limit(25)
            ->get()
            ->map(fn (TagihanRiwayatPembayaran $rw): array => [
                'nomor_transaksi' => (string) $rw->nomor_transaksi_bayar,
                'tanggal_bayar' => $rw->tanggal_bayar,
                'nominal_bayar' => (float) $rw->nominal_bayar,
                'status' => (string) $rw->status,
                'judul_tagihan' => (string) ($rw->tagihan?->judul_tagihan ?? 'Tagihan Pendidikan'),
                'alokasi' => $rw->alokasiPembayaran->map(fn ($al): array => [
                    'judul' => (string) ($al->tagihan?->judul_tagihan ?? '-'),
                    'nominal' => (float) $al->nominal_dialokasikan,
                ])->values()->all(),
            ]);

        $ringkasanTagihanMurid = $this->layananRingkasanTagihan->ringkasanKeluarga([$murid->id]);
        $tabAktif = (string) request()->query('tab', 'profil');
        if (! in_array($tabAktif, ['profil', 'rapor', 'tagihan'], true)) {
            $tabAktif = 'profil';
        }

        return view('tutor.murid.detail', compact(
            'murid',
            'rombelAktif',
            'statusDokumenWajib',
            'mapelDiampu',
            'raporBolehKelolaWali',
            'daftarPaketSemester3Bln',
            'daftarPaketSpp6Bln',
            'tagihanMandiri',
            'riwayatPembayaranSah',
            'ringkasanTagihanMurid',
            'tabAktif'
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
