<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAudit;
use App\Models\PemeriksaanBukuInduk;
use App\Models\PesertaDidik;
use App\Models\Pengguna;
use App\Models\RaporAkademik;
use App\Models\NilaiAkademik;
use App\Models\TahunAjaran;
use App\Models\Rombel;
use App\Models\MataPelajaran;
use App\Models\ProgramPendidikan;

use App\Http\Requests\Admin\SimpanBukuIndukRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BukuIndukAdminController extends Controller
{
    public function index(Request $request): View
    {
        try {
            $query = PesertaDidik::with('pengguna')->latest();

            if ($request->has('program') && $request->program !== '') {
                $query->where('program_pendidikan', $request->program);
            }

            if ($request->has('q') && $request->q !== '') {
                $q = $request->q;
                $service = app(\App\Services\Meilisearch\LayananMeilisearch::class);
                $hasilMeili = $service->cari('peserta_didik', $q, ['nama_lengkap', 'nomor_register', 'nomor_induk', 'nisn', 'nik', 'alamat_lengkap'], 100);

                if ($hasilMeili !== null && !empty($hasilMeili['ids'])) {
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

            $pesertaDidik = $query->paginate(15);
            $jumlahStat = [
                'total'  => PesertaDidik::count(),
                'aktif'  => PesertaDidik::where('status_siswa', 'aktif')->count(),
                'lulus'  => PesertaDidik::where('status_siswa', 'lulus')->count(),
            ];
            $programList = ProgramPendidikan::orderBy('urutan')->get();
        } catch (\Throwable $e) {
            $pesertaDidik = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 15);
            $jumlahStat = ['total' => 0, 'aktif' => 0, 'lulus' => 0];
            $programList = collect();
        }

        return view('admin.buku_induk.index', [
            'pesertaDidik' => $pesertaDidik,
            'jumlahStat'   => $jumlahStat,
            'programList'  => $programList,
        ]);
    }

    public function buat(): View
    {
        $paketList = ProgramPendidikan::orderBy('urutan')->get();
        return view('admin.buku_induk.buat', [
            'paketList' => $paketList,
        ]);
    }

    public function simpan(SimpanBukuIndukRequest $request): RedirectResponse
    {
        try {
            DB::beginTransaction();

            $nomorRegister = PesertaDidik::buatNomorRegisterAbadi();

            // Buat akun pengguna
            $pengguna = Pengguna::create([
                'nama'          => $request->nama_lengkap,
                'nama_pengguna' => $request->nama_pengguna,
                'email'         => $request->email,
                'kata_sandi'    => Hash::make($request->kata_sandi ?? 'password123'),
                'peran'         => 'murid',
                'status'        => 'aktif',
            ]);
            $pengguna->syncRoles(['murid']);

            // Handle pasfoto upload
            $pasfotoUrl = null;
            if ($request->hasFile('pasfoto')) {
                $service = new \App\Services\LayananKonversiWebp();
                $pasfotoUrl = $service->konversiDanSimpan($request->file('pasfoto'), 'pasfoto');
            }

            // Penanganan Kelas Murid Pindahan Sesuai Regulasi Dapodik
            $tingkatPengajuan = $request->tingkat_kelas_pengajuan ?: ($request->diterima_di_tingkat ?: $request->tingkat_kelas);
            $statusDapodik = $request->status_konfirmasi_dapodik;

            if ($request->filled('pindahan_dari_sekolah')) {
                if (empty($statusDapodik)) {
                    $statusDapodik = 'belum_dikonfirmasi';
                }
                // Tingkat kelas langsung sesuai rombel/kelas yang dituju, dengan status berlabel belum diverifikasi
                $tingkatEfektif = $tingkatPengajuan ?: $request->tingkat_kelas;
            } else {
                $statusDapodik = 'bukan_pindahan';
                $tingkatPengajuan = null;
                $tingkatEfektif = $request->tingkat_kelas;
            }

            // Buat data Buku Induk
            $siswa = PesertaDidik::create([
                'pengguna_id'               => $pengguna->id,
                'nomor_register'            => $nomorRegister,
                'nomor_induk'               => $request->filled('nomor_induk') ? $request->nomor_induk : ('PIKAT-' . date('Y') . '-' . str_pad((string)(PesertaDidik::count() + 1), 3, '0', STR_PAD_LEFT)),
                'nisn'                      => $request->nisn,
                'nik'                       => $request->nik,
                'nama_lengkap'              => $request->nama_lengkap,
                'nama_panggilan'            => $request->nama_panggilan,
                'jenis_kelamin'             => $request->jenis_kelamin,
                'tempat_lahir'              => $request->tempat_lahir,
                'tanggal_lahir'             => $request->tanggal_lahir,
                'agama'                     => $request->agama ?? 'Islam',
                'kewarganegaraan'           => $request->kewarganegaraan ?? 'WNI',
                'anak_keberapa'             => $request->anak_keberapa ? (int) $request->anak_keberapa : null,
                'jumlah_saudara_kandung'    => $request->jumlah_saudara_kandung ? (int) $request->jumlah_saudara_kandung : 0,
                'jumlah_saudara_tiri'       => $request->jumlah_saudara_tiri ? (int) $request->jumlah_saudara_tiri : 0,
                'jumlah_saudara_angkat'     => $request->jumlah_saudara_angkat ? (int) $request->jumlah_saudara_angkat : 0,
                'status_yatim'              => $request->status_yatim,
                'bahasa_harian'             => $request->bahasa_harian,
                'nomor_wa'                  => $request->nomor_wa,
                'email'                     => $request->email,
                'alamat_lengkap'            => $request->alamat_lengkap ?? 'Alamat Belum Diisi',
                'tinggal_dengan'            => $request->tinggal_dengan,
                'jarak_sekolah'             => $request->jarak_sekolah,
                'program_pendidikan'        => $request->program_pendidikan,
                'tingkat_kelas'             => $tingkatEfektif,
                'tingkat_kelas_pengajuan'   => $tingkatPengajuan,
                'status_konfirmasi_dapodik' => $statusDapodik,
                'nomor_surat_pernyataan'    => $request->nomor_surat_pernyataan,
                'pindahan_dari_sekolah'     => $request->pindahan_dari_sekolah,
                'pindahan_alasan'           => $request->pindahan_alasan,
                'diterima_di_tingkat'       => $request->diterima_di_tingkat,
                'status_siswa'              => 'aktif',
                'is_dikunci'                => false,
                'pasfoto_url'               => $pasfotoUrl,
            ]);

            LogAudit::catat(
                tindakan: 'buat_buku_induk',
                modul: 'buku_induk',
                targetId: $siswa->id,
                baru: $siswa->toArray()
            );

            session()->flash('kredensial_dibuat', [
                'siswa' => [
                    'nama'     => $siswa->nama_lengkap,
                    'username' => $pengguna->nama_pengguna,
                    'password' => $request->kata_sandi ?: 'password123',
                ],
                'wali' => null,
            ]);

            DB::commit();

            return redirect()->route('admin.buku_induk.tampil', $siswa->id)
                ->with('sukses', "Peserta didik {$siswa->nama_lengkap} berhasil ditambahkan ke Buku Induk dengan Nomor Register: {$siswa->nomor_register}.");
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal menambahkan peserta didik: ' . $e->getMessage());
        }
    }

    public function tampil(PesertaDidik $siswa): View
    {
        $siswa->load(['pemeriksaanBukuInduk.pemeriksa', 'dokumen', 'kartuPelajar', 'rapor.tahunAjaran', 'rapor.rombel']);

        return view('admin.buku_induk.tampil', [
            'siswa' => $siswa,
        ]);
    }

    public function cetak(PesertaDidik $siswa): View
    {
        $siswa->load([
            'pengguna',
            'wali',
            'rapor.tahunAjaran',
            'rapor.rombel.waliTutor',
            'rapor.nilaiAkademik.mataPelajaran',
            'rapor.nilaiAkademik.tutor',
            'pemeriksaanBukuInduk.pemeriksa',
        ]);

        $pengaturan = [
            'nama_lembaga'   => \App\Models\PengaturanSitus::ambil('nama_sekolah', 'PKBM PINTAR BERBAKAT'),
            'npsn'           => \App\Models\PengaturanSitus::ambil('npsn', 'P9997451'),
            'ijin_operasional' => \App\Models\PengaturanSitus::ambil('ijin_operasional', '421.9/015/DISDIK-PNFI/2020'),
            'akreditasi'     => \App\Models\PengaturanSitus::ambil('status_akreditasi', 'Terakreditasi B (BAN-PDM)'),
            'alamat'         => \App\Models\PengaturanSitus::ambil('site_address', 'Jl. Raya Pendidikan No. 45, Kecamatan Sukamaju, Kota'),
            'telepon'        => \App\Models\PengaturanSitus::ambil('site_phone', '0812-3456-7890'),
            'email'          => \App\Models\PengaturanSitus::ambil('site_email', 'pkbmpikat@gmail.com'),
            'website'        => \App\Models\PengaturanSitus::ambil('site_url', url('/')),
            'kepala_sekolah' => \App\Models\PengaturanSitus::ambil('nama_kepala_sekolah', 'H. Muhammad Ali, M.Pd.'),
            'nip_kepala'     => \App\Models\PengaturanSitus::ambil('nip_kepala_sekolah', '197508152000031002'),
            'nuptk_kepala'   => \App\Models\PengaturanSitus::ambil('nuptk_kepala_sekolah', '4837753655200012'),
        ];

        return view('admin.buku_induk.cetak', [
            'siswa'      => $siswa,
            'pengaturan' => $pengaturan,
        ]);
    }

    public function edit(PesertaDidik $siswa): View
    {
        $paketList = ProgramPendidikan::orderBy('urutan')->get();
        return view('admin.buku_induk.edit', [
            'siswa'     => $siswa,
            'paketList' => $paketList,
        ]);
    }

    public function update(Request $request, PesertaDidik $siswa): RedirectResponse
    {
        $request->validate([
            'nama_lengkap'           => ['required', 'string', 'max:255'],
            'jenis_kelamin'          => ['required', 'in:L,P'],
            'tempat_lahir'           => ['required', 'string', 'max:255'],
            'tanggal_lahir'          => ['required', 'date'],
            'nomor_wa'               => ['required', 'string', 'max:50'],
            'program_pendidikan'     => ['required', 'string'],
            'tingkat_kelas'          => ['required', 'string'],
            'pasfoto'                => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:2048'],
            'anak_keberapa'          => ['nullable', 'integer', 'min:1'],
            'jumlah_saudara_kandung' => ['nullable', 'integer', 'min:0'],
            'jumlah_saudara_tiri'    => ['nullable', 'integer', 'min:0'],
            'jumlah_saudara_angkat'  => ['nullable', 'integer', 'min:0'],
            'tinggi_badan'           => ['nullable', 'integer', 'min:0', 'max:300'],
            'berat_badan'            => ['nullable', 'integer', 'min:0', 'max:500'],
        ]);

        try {
            DB::beginTransaction();

            $dataLama = $siswa->toArray();

            // Handle pasfoto upload
            $pasfotoUrl = $siswa->pasfoto_url;
            if ($request->hasFile('pasfoto')) {
                if ($siswa->pasfoto_url && \Illuminate\Support\Facades\Storage::disk('public')->exists($siswa->pasfoto_url)) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($siswa->pasfoto_url);
                }
                $service = new \App\Services\LayananKonversiWebp();
                $pasfotoUrl = $service->konversiDanSimpan($request->file('pasfoto'), 'pasfoto');
            }

            // Kumpulkan data prestasi jika ada
            $prestasiList = [];
            if ($request->has('prestasi_nama')) {
                foreach ($request->prestasi_nama as $idx => $nama) {
                    if (trim((string)$nama) !== '') {
                        $prestasiList[] = [
                            'nama'       => $nama,
                            'tahun'      => $request->prestasi_tahun[$idx] ?? '',
                            'keterangan' => $request->prestasi_keterangan[$idx] ?? '',
                        ];
                    }
                }
            }

            // Penanganan Kelas Murid Pindahan Sesuai Regulasi Dapodik
            $tingkatPengajuan = $request->tingkat_kelas_pengajuan ?: ($request->diterima_di_tingkat ?: $request->tingkat_kelas);
            $statusDapodik = $request->status_konfirmasi_dapodik ?: ($siswa->status_konfirmasi_dapodik ?: 'belum_dikonfirmasi');

            if ($request->filled('pindahan_dari_sekolah')) {
                if ($statusDapodik === 'bukan_pindahan') {
                    $statusDapodik = 'belum_dikonfirmasi';
                }
                if ($statusDapodik === 'belum_dikonfirmasi') {
                    $tingkatEfektif = PesertaDidik::getKelasAwalProgram($request->program_pendidikan);
                } else {
                    $tingkatEfektif = $tingkatPengajuan;
                }
            } else {
                $statusDapodik = 'bukan_pindahan';
                $tingkatPengajuan = null;
                $tingkatEfektif = $request->tingkat_kelas;
            }

            $siswa->update([
                'nomor_induk'        => $request->nomor_induk,
                'nisn'               => $request->nisn,
                'nik'                => $request->nik,
                'nama_lengkap'       => $request->nama_lengkap,
                'nama_panggilan'     => $request->nama_panggilan,
                'jenis_kelamin'      => $request->jenis_kelamin,
                'tempat_lahir'       => $request->tempat_lahir,
                'tanggal_lahir'      => $request->tanggal_lahir,
                'agama'              => $request->agama,
                'kewarganegaraan'    => $request->kewarganegaraan,
                'anak_keberapa'      => $request->anak_keberapa ? (int)$request->anak_keberapa : null,
                'jumlah_saudara_kandung' => $request->jumlah_saudara_kandung ? (int)$request->jumlah_saudara_kandung : 0,
                'jumlah_saudara_tiri'    => $request->jumlah_saudara_tiri ? (int)$request->jumlah_saudara_tiri : 0,
                'jumlah_saudara_angkat'  => $request->jumlah_saudara_angkat ? (int)$request->jumlah_saudara_angkat : 0,
                'status_yatim'       => $request->status_yatim,
                'bahasa_harian'      => $request->bahasa_harian,
                'nomor_wa'           => $request->nomor_wa,
                'email'              => $request->email,
                'alamat_lengkap'     => $request->alamat_lengkap,
                'tinggal_dengan'     => $request->tinggal_dengan,
                'jarak_sekolah'      => $request->jarak_sekolah,
                'program_pendidikan' => $request->program_pendidikan,
                'tingkat_kelas'      => $tingkatEfektif,
                'tingkat_kelas_pengajuan'        => $tingkatPengajuan,
                'status_konfirmasi_dapodik'      => $statusDapodik,
                'nomor_surat_pernyataan'         => $request->nomor_surat_pernyataan,
                'nomor_surat_konfirmasi_dapodik' => $request->nomor_surat_konfirmasi_dapodik,
                'tanggal_konfirmasi_dapodik'     => $request->tanggal_konfirmasi_dapodik,
                'catatan_konfirmasi_dapodik'     => $request->catatan_konfirmasi_dapodik,

                // Kesehatan
                'golongan_darah'     => $request->golongan_darah,
                'penyakit_diderita'  => $request->penyakit_diderita,
                'kelainan_jasmani'   => $request->kelainan_jasmani,
                'tinggi_badan'       => $request->tinggi_badan ? (int)$request->tinggi_badan : null,
                'berat_badan'        => $request->berat_badan ? (int)$request->berat_badan : null,

                // Pendidikan Sebelumnya
                'pendidikan_sebelumnya_lulusan'     => $request->pendidikan_sebelumnya_lulusan,
                'pendidikan_sebelumnya_tanggal_sttb'=> $request->pendidikan_sebelumnya_tanggal_sttb,
                'pendidikan_sebelumnya_nomor_sttb'  => $request->pendidikan_sebelumnya_nomor_sttb,
                'pendidikan_sebelumnya_lama_belajar'=> $request->pendidikan_sebelumnya_lama_belajar,
                'pindahan_dari_sekolah'             => $request->pindahan_dari_sekolah,
                'pindahan_alasan'                   => $request->pindahan_alasan,
                'diterima_di_tingkat'               => $request->diterima_di_tingkat,
                'diterima_di_kelompok'              => $request->diterima_di_kelompok,
                'diterima_di_jurusan'               => $request->diterima_di_jurusan,
                'diterima_di_tanggal'               => $request->diterima_di_tanggal,

                // Ayah
                'nama_ayah'             => $request->nama_ayah,
                'tempat_lahir_ayah'     => $request->tempat_lahir_ayah,
                'tanggal_lahir_ayah'    => $request->tanggal_lahir_ayah,
                'agama_ayah'            => $request->agama_ayah,
                'kewarganegaraan_ayah'  => $request->kewarganegaraan_ayah,
                'pendidikan_ayah'       => $request->pendidikan_ayah,
                'pekerjaan_ayah'        => $request->pekerjaan_ayah,
                'penghasilan_ayah'      => $request->penghasilan_ayah,
                'alamat_ayah'           => $request->alamat_ayah,
                'telepon_ayah'          => $request->telepon_ayah,
                'status_hidup_ayah'     => $request->status_hidup_ayah,

                // Ibu
                'nama_ibu'              => $request->nama_ibu,
                'tempat_lahir_ibu'      => $request->tempat_lahir_ibu,
                'tanggal_lahir_ibu'     => $request->tanggal_lahir_ibu,
                'agama_ibu'             => $request->agama_ibu,
                'kewarganegaraan_ibu'   => $request->kewarganegaraan_ibu,
                'pendidikan_ibu'        => $request->pendidikan_ibu,
                'pekerjaan_ibu'         => $request->pekerjaan_ibu,
                'penghasilan_ibu'       => $request->penghasilan_ibu,
                'alamat_ibu'            => $request->alamat_ibu,
                'telepon_ibu'           => $request->telepon_ibu,
                'status_hidup_ibu'      => $request->status_hidup_ibu,

                // Wali
                'nama_wali'             => $request->nama_wali,
                'tempat_lahir_wali'     => $request->tempat_lahir_wali,
                'tanggal_lahir_wali'    => $request->tanggal_lahir_wali,
                'agama_wali'            => $request->agama_wali,
                'kewarganegaraan_wali'  => $request->kewarganegaraan_wali,
                'pendidikan_wali'       => $request->pendidikan_wali,
                'pekerjaan_wali'        => $request->pekerjaan_wali,
                'penghasilan_wali'      => $request->penghasilan_wali,
                'alamat_wali'           => $request->alamat_wali,
                'telepon_wali'          => $request->telepon_wali,
                'nomor_wa_orangtua'     => $request->nomor_wa_orangtua,

                // Hobi
                'hobi_kesenian'         => $request->hobi_kesenian,
                'hobi_olahraga'         => $request->hobi_olahraga,
                'hobi_organisasi'       => $request->hobi_organisasi,
                'hobi_lainnya'          => $request->hobi_lainnya,

                // Perkembangan
                'perkembangan_beasiswa'        => $request->perkembangan_beasiswa,
                'meninggalkan_sekolah_tanggal' => $request->meninggalkan_sekolah_tanggal,
                'meninggalkan_sekolah_alasan'  => $request->meninggalkan_sekolah_alasan,
                'akhir_pendidikan_tamat'       => $request->akhir_pendidikan_tamat,
                'akhir_pendidikan_nomor_sttb'  => $request->akhir_pendidikan_nomor_sttb,

                // Selesai
                'selesai_melanjutkan_di'      => $request->selesai_melanjutkan_di,
                'selesai_bekerja_tanggal'     => $request->selesai_bekerja_tanggal,
                'selesai_bekerja_perusahaan'  => $request->selesai_bekerja_perusahaan,
                'selesai_bekerja_penghasilan' => $request->selesai_bekerja_penghasilan,

                'catatan_prestasi'  => $prestasiList,
                'status_siswa'      => $request->status_siswa ?? 'aktif',
                'pasfoto_url'       => $pasfotoUrl,
                'lain_lain'         => $request->lain_lain,
            ]);

            // Sync ke akun pengguna
            if ($siswa->pengguna) {
                $siswa->pengguna->update([
                    'nama'  => $siswa->nama_lengkap,
                    'email' => $siswa->email,
                ]);
            }

            LogAudit::catat(
                tindakan: 'update_buku_induk',
                modul: 'buku_induk',
                targetId: $siswa->id,
                lama: $dataLama,
                baru: $siswa->toArray()
            );

            DB::commit();

            return redirect()->route('admin.buku_induk.tampil', $siswa->id)
                ->with('sukses', 'Data Buku Induk register berhasil diperbarui.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    public function hapus(PesertaDidik $siswa): RedirectResponse
    {
        try {
            DB::beginTransaction();

            $dataLama = $siswa->toArray();

            // Hapus pengguna jika terhubung
            if ($siswa->pengguna) {
                $siswa->pengguna->delete();
            }

            $siswa->delete();

            LogAudit::catat(
                tindakan: 'hapus_buku_induk',
                modul: 'buku_induk',
                targetId: $siswa->id,
                lama: $dataLama
            );

            DB::commit();

            return redirect()->route('admin.buku_induk.index')
                ->with('sukses', 'Data Buku Induk beserta akun pengguna terkait berhasil dihapus.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }

    public function toggleKunci(PesertaDidik $siswa): RedirectResponse
    {
        $siswa->update([
            'is_dikunci'   => !$siswa->is_dikunci,
            'dikunci_pada' => !$siswa->is_dikunci ? now() : null,
        ]);

        LogAudit::catat(
            tindakan: $siswa->is_dikunci ? 'kunci_buku_induk' : 'buka_kunci_buku_induk',
            modul: 'buku_induk',
            targetId: $siswa->id
        );

        $status = $siswa->is_dikunci ? 'dikunci & sah' : 'dibuka kembali (draft)';
        return back()->with('sukses', "Status berkas siswa berhasil diubah menjadi {$status}.");
    }

    public function inspek(Request $request, PesertaDidik $siswa): RedirectResponse
    {
        $request->validate([
            'jabatan_pemeriksa'   => ['required', 'string'],
            'catatan_pemeriksaan' => ['required', 'string'],
        ]);

        PemeriksaanBukuInduk::create([
            'peserta_didik_id'    => $siswa->id,
            'pemeriksa_id'        => auth()->id(),
            'jabatan_pemeriksa'   => $request->jabatan_pemeriksa,
            'tanggal_pemeriksaan' => now()->toDateString(),
            'catatan_pemeriksaan' => $request->catatan_pemeriksaan,
        ]);

        LogAudit::catat('pemeriksaan_buku_induk', 'buku_induk', $siswa->id);

        return back()->with('sukses', 'Log pemeriksaan Buku Induk berhasil dicatat.');
    }

    // =========================================================
    // MANAJEMEN RAPOR / DATA NILAI SISWA
    // =========================================================

    public function indexRapor(PesertaDidik $siswa): View
    {
        $siswa->load(['rapor.tahunAjaran', 'rapor.rombel']);
        return view('admin.buku_induk.tampil', [
            'siswa' => $siswa,
            'tab'   => 'rapor',
        ]);
    }

    public function buatRapor(PesertaDidik $siswa): View
    {
        $tahunAjaran = TahunAjaran::orderBy('is_aktif', 'desc')->latest()->get();
        $rombel = Rombel::where('program', $siswa->program_pendidikan)->latest()->get();

        if ($rombel->isEmpty()) {
            $rombel = Rombel::latest()->get();
        }

        return view('admin.buku_induk.rapor_buat', [
            'siswa'       => $siswa,
            'tahunAjaran' => $tahunAjaran,
            'rombel'      => $rombel,
        ]);
    }

    public function simpanRapor(Request $request, PesertaDidik $siswa): RedirectResponse
    {
        $request->validate([
            'tahun_ajaran_id' => ['required', 'exists:tahun_ajaran,id'],
            'rombel_id'      => ['required', 'exists:rombel,id'],
        ]);

        try {
            DB::beginTransaction();

            $rapor = RaporAkademik::firstOrCreate([
                'peserta_didik_id' => $siswa->id,
                'tahun_ajaran_id'  => $request->tahun_ajaran_id,
                'rombel_id'        => $request->rombel_id,
            ]);

            // Auto-enroll mata pelajaran rombel ini ke Rapor Siswa
            $rombel = Rombel::with('mataPelajaran')->find($request->rombel_id);
            foreach ($rombel->mataPelajaran as $mapel) {
                NilaiAkademik::firstOrCreate([
                    'rapor_akademik_id' => $rapor->id,
                    'mata_pelajaran_id' => $mapel->id,
                ], [
                    'tutor_id'              => $mapel->pivot->tutor_id ?? null,
                    'nilai_pengetahuan'     => 0,
                    'predikat_pengetahuan'  => 'D',
                    'nilai_keterampilan'    => 0,
                    'predikat_keterampilan' => 'D',
                    'nilai_sikap'           => 'B',
                    'sikap_dalam_mapel'     => 'B',
                    'sikap_antar_mapel'     => 'B',
                    'deskripsi_capaian'     => 'Kompetensi cukup.',
                ]);
            }

            LogAudit::catat(
                tindakan: 'buat_rapor_akademik',
                modul: 'akademik',
                targetId: $rapor->id
            );

            DB::commit();

            return redirect()->route('admin.buku_induk.rapor.edit', [$siswa->id, $rapor->id])
                ->with('sukses', 'Lembar Rapor baru berhasil dibuat. Silakan isi nilai rapor.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal membuat Rapor: ' . $e->getMessage());
        }
    }

    public function tampilRapor(PesertaDidik $siswa, RaporAkademik $rapor): View
    {
        $rapor->load(['tahunAjaran', 'rombel.waliTutor', 'nilaiAkademik.mataPelajaran', 'nilaiAkademik.tutor']);

        return view('admin.buku_induk.rapor_tampil', [
            'siswa' => $siswa,
            'rapor' => $rapor,
        ]);
    }

    public function editRapor(PesertaDidik $siswa, RaporAkademik $rapor): View
    {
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
            'siswa'  => $siswa,
            'rapor'  => $rapor,
            'tutors' => $tutors,
        ]);
    }

    public function updateRapor(Request $request, PesertaDidik $siswa, RaporAkademik $rapor): RedirectResponse
    {
        $request->validate([
            'hadir' => ['required', 'integer', 'min:0'],
            'izin'  => ['required', 'integer', 'min:0'],
            'sakit' => ['required', 'integer', 'min:0'],
            'alpa'  => ['required', 'integer', 'min:0'],
        ]);

        try {
            DB::beginTransaction();

            $dataLama = $rapor->toArray();

            // 1. Update Rapor utama
            $rapor->update([
                'hadir'                 => (int)$request->hadir,
                'izin'                  => (int)$request->izin,
                'sakit'                 => (int)$request->sakit,
                'alpa'                  => (int)$request->alpa,
                'catatan_wali'          => $request->catatan_wali,
                'keputusan_akhir'       => $request->keputusan_akhir,
                'kenaikan_keputusan'    => $request->kenaikan_keputusan,
                'kenaikan_kelas_tujuan' => $request->kenaikan_kelas_tujuan,
                'kenaikan_tanggal'      => $request->kenaikan_tanggal,
                'is_terbit'             => $request->has('is_terbit'),
                'tanggal_terbit'        => $request->has('is_terbit') ? ($request->tanggal_terbit ?? now()->toDateString()) : null,
            ]);

            // 2. Simpan nilai mata pelajaran
            if ($request->has('nilai')) {
                foreach ($request->nilai as $mapelId => $item) {
                    $nilaiPengetahuan  = (int)($item['pengetahuan'] ?? 0);
                    $nilaiKeterampilan = (int)($item['keterampilan'] ?? 0);
                    $sikapDalamMapel   = $item['sikap_dalam_mapel'] ?? 'B';
                    $sikapAntarMapel   = $item['sikap_antar_mapel'] ?? 'B';
                    $deskripsi         = $item['deskripsi_capaian'] ?? '';
                    $tutorId           = $item['tutor_id'] ?? null;

                    $mapel = MataPelajaran::find($mapelId);
                    $kkm = $mapel ? $mapel->kkm : 75;

                    $predikatPengetahuan  = NilaiAkademik::HitungPredikat($nilaiPengetahuan, $kkm);
                    $predikatKeterampilan = NilaiAkademik::HitungPredikat($nilaiKeterampilan, $kkm);

                    NilaiAkademik::updateOrCreate(
                        [
                            'rapor_akademik_id' => $rapor->id,
                            'mata_pelajaran_id' => (int)$mapelId,
                        ],
                        [
                            'nilai_pengetahuan'     => $nilaiPengetahuan,
                            'predikat_pengetahuan'  => $predikatPengetahuan,
                            'nilai_keterampilan'    => $nilaiKeterampilan,
                            'predikat_keterampilan' => $predikatKeterampilan,
                            'nilai_sikap'           => $sikapDalamMapel,
                            'sikap_dalam_mapel'     => $sikapDalamMapel,
                            'sikap_antar_mapel'     => $sikapAntarMapel,
                            'deskripsi_capaian'     => $deskripsi,
                            'tutor_id'              => $tutorId ?: null,
                        ]
                    );
                }
            }

            // 3. Simpan Ekstrakurikuler
            $ekskulList = [];
            if ($request->has('ekskul_nama')) {
                foreach ($request->ekskul_nama as $index => $nama) {
                    if (trim((string)$nama) !== '') {
                        $ekskulList[] = [
                            'nama'       => $nama,
                            'nilai'      => $request->ekskul_nilai[$index] ?? '',
                            'keterangan' => $request->ekskul_keterangan[$index] ?? '',
                        ];
                    }
                }
            }
            $rapor->ekstrakurikuler = $ekskulList;

            // 4. Simpan Prestasi
            $prestasiList = [];
            if ($request->has('prestasi_nama')) {
                foreach ($request->prestasi_nama as $index => $nama) {
                    if (trim((string)$nama) !== '') {
                        $prestasiList[] = [
                            'nama'       => $nama,
                            'nilai'      => $request->prestasi_nilai[$index] ?? '',
                            'keterangan' => $request->prestasi_keterangan[$index] ?? '',
                        ];
                    }
                }
            }
            $rapor->prestasi = $prestasiList;

            // 5. Simpan Akhlak & Keterampilan Non-Akademik
            $rapor->update([
                'akhlak_nilai'           => $request->akhlak_nilai,
                'akhlak_keterangan'      => $request->akhlak_keterangan,
                'keterampilan_nilai'     => $request->keterampilan_nilai,
                'keterampilan_keterangan' => $request->keterampilan_keterangan,
            ]);

            $rapor->save();

            LogAudit::catat(
                tindakan: 'update_rapor_akademik',
                modul: 'akademik',
                targetId: $rapor->id,
                lama: $dataLama,
                baru: $rapor->toArray()
            );

            DB::commit();

            return redirect()->route('admin.buku_induk.rapor.tampil', [$siswa->id, $rapor->id])
                ->with('sukses', 'Data Nilai Rapor siswa berhasil disimpan.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal menyimpan nilai rapor: ' . $e->getMessage());
        }
    }

    public function hapusRapor(PesertaDidik $siswa, RaporAkademik $rapor): RedirectResponse
    {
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

            return redirect()->route('admin.buku_induk.tampil', $siswa->id)
                ->with('sukses', 'Lembar Rapor dan nilai akademiknya berhasil dihapus.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus lembar rapor: ' . $e->getMessage());
        }
    }

    /**
     * Unggah berkas dokumen pendukung Buku Induk oleh Admin TU.
     */
    public function unggahDokumen(Request $request, PesertaDidik $siswa): RedirectResponse
    {
        $validJenis = implode(',', array_keys(\App\Models\DokumenPesertaDidik::DAFTAR_JENIS_DOKUMEN));

        $request->validate([
            'jenis_dokumen' => ['required', 'string', 'in:' . $validJenis],
            'berkas'        => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf,docx', 'max:5120'],
        ]);

        $file = $request->file('berkas');
        $namaBerkas = $file->getClientOriginalName();
        $format = $file->getClientOriginalExtension();
        $path = $file->store('dokumen_siswa', 'public');

        $dokumen = \App\Models\DokumenPesertaDidik::create([
            'peserta_didik_id' => $siswa->id,
            'jenis_dokumen'    => $request->jenis_dokumen,
            'nama_berkas'      => $namaBerkas,
            'path_berkas'      => $path,
            'format_berkas'    => $format,
        ]);

        LogAudit::catat(
            tindakan: 'unggah_dokumen_buku_induk',
            modul: 'buku_induk',
            targetId: $siswa->id,
            baru: $dokumen->toArray()
        );

        return redirect()->route('admin.buku_induk.tampil', ['siswa' => $siswa->id, 'tab' => 'inspeksi'])
            ->with('sukses', 'Dokumen ' . $dokumen->label_jenis_dokumen . ' berhasil diunggah.');
    }

    /**
     * Hapus berkas dokumen pendukung Buku Induk oleh Admin TU.
     */
    public function hapusDokumen(PesertaDidik $siswa, \App\Models\DokumenPesertaDidik $dokumen): RedirectResponse
    {
        if ($dokumen->peserta_didik_id !== $siswa->id) {
            abort(403, 'Akses tidak sah.');
        }

        $dataLama = $dokumen->toArray();
        \Illuminate\Support\Facades\Storage::disk('public')->delete($dokumen->path_berkas);
        $dokumen->delete();

        LogAudit::catat(
            tindakan: 'hapus_dokumen_buku_induk',
            modul: 'buku_induk',
            targetId: $siswa->id,
            lama: $dataLama
        );

        return redirect()->route('admin.buku_induk.tampil', ['siswa' => $siswa->id, 'tab' => 'inspeksi'])
            ->with('sukses', 'Dokumen pendukung berhasil dihapus.');
    }

    /**
     * Konfirmasi kesesuaian kelas Dapodik untuk murid pindahan dari sekolah lain.
     * Mengesahkan mutasi kelas dari kelas awal ke kelas pengajuan berdasarkan bukti surat & rapor.
     */
    public function konfirmasiDapodik(Request $request, PesertaDidik $siswa): RedirectResponse
    {
        $request->validate([
            'nomor_surat_konfirmasi_dapodik' => ['required', 'string', 'max:150'],
            'tanggal_konfirmasi_dapodik'     => ['required', 'date'],
            'tingkat_kelas_tujuan'           => ['nullable', 'string', 'max:20'],
            'nomor_surat_pernyataan'         => ['nullable', 'string', 'max:150'],
            'catatan_konfirmasi_dapodik'     => ['nullable', 'string', 'max:1000'],
            'berkas_surat_pernyataan'        => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        try {
            DB::beginTransaction();

            $dataLama = $siswa->toArray();
            $berkasUrl = $siswa->berkas_surat_pernyataan_url;

            if ($request->hasFile('berkas_surat_pernyataan')) {
                $file = $request->file('berkas_surat_pernyataan');
                $namaBerkas = $file->getClientOriginalName();
                $format = $file->getClientOriginalExtension();
                $path = $file->store('dokumen_siswa', 'public');
                $berkasUrl = \Illuminate\Support\Facades\Storage::url($path);

                \App\Models\DokumenPesertaDidik::create([
                    'peserta_didik_id' => $siswa->id,
                    'jenis_dokumen'    => 'surat_mutasi',
                    'nama_berkas'      => 'Surat Pernyataan Mutasi & Rapor - ' . $namaBerkas,
                    'path_berkas'      => $path,
                    'format_berkas'    => $format,
                ]);
            }

            // Tentukan kelas tujuan resmi (dari input atau dari kelas pengajuan sebelumnya)
            $tingkatTujuan = $request->tingkat_kelas_tujuan ?: ($siswa->tingkat_kelas_pengajuan ?: $siswa->tingkat_kelas);

            $siswa->update([
                'status_konfirmasi_dapodik'      => 'terkonfirmasi',
                'tingkat_kelas'                  => (string)$tingkatTujuan,
                'tingkat_kelas_pengajuan'        => (string)$tingkatTujuan,
                'diterima_di_tingkat'            => (string)$tingkatTujuan,
                'nomor_surat_konfirmasi_dapodik' => $request->nomor_surat_konfirmasi_dapodik,
                'tanggal_konfirmasi_dapodik'     => $request->tanggal_konfirmasi_dapodik,
                'catatan_konfirmasi_dapodik'     => $request->catatan_konfirmasi_dapodik,
                'nomor_surat_pernyataan'         => $request->nomor_surat_pernyataan ?: $siswa->nomor_surat_pernyataan,
                'berkas_surat_pernyataan_url'    => $berkasUrl,
            ]);

            LogAudit::catat(
                tindakan: 'konfirmasi_dapodik_siswa',
                modul: 'buku_induk',
                targetId: $siswa->id,
                lama: $dataLama,
                baru: $siswa->toArray()
            );

            DB::commit();

            return redirect()->route('admin.buku_induk.tampil', ['siswa' => $siswa->id, 'tab' => 'dapodik'])
                ->with('sukses', "Kesesuaian Dapodik berhasil dikonfirmasi. Siswa resmi tercatat di Kelas {$siswa->tingkat_kelas}.");
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal memproses konfirmasi Dapodik: ' . $e->getMessage());
        }
    }

    /**
     * Membatalkan konfirmasi Dapodik dan mengembalikan siswa ke kelas awal program.
     */
    public function batalkanKonfirmasiDapodik(PesertaDidik $siswa): RedirectResponse
    {
        try {
            DB::beginTransaction();

            $dataLama = $siswa->toArray();
            $tingkatTetap = $siswa->tingkat_kelas_pengajuan ?: $siswa->tingkat_kelas;

            $siswa->update([
                'status_konfirmasi_dapodik'  => 'belum_dikonfirmasi',
                'tingkat_kelas'              => $tingkatTetap,
                'diterima_di_tingkat'        => $tingkatTetap,
                'catatan_konfirmasi_dapodik' => ($siswa->catatan_konfirmasi_dapodik ? $siswa->catatan_konfirmasi_dapodik . "\n" : '') . '[Status verifikasi Dapodik dikembalikan ke Belum Terverifikasi pada ' . now()->translatedFormat('d F Y H:i') . ']',
            ]);

            LogAudit::catat(
                tindakan: 'batalkan_konfirmasi_dapodik_siswa',
                modul: 'buku_induk',
                targetId: $siswa->id,
                lama: $dataLama,
                baru: $siswa->toArray()
            );

            DB::commit();

            return redirect()->route('admin.buku_induk.tampil', ['siswa' => $siswa->id, 'tab' => 'dapodik'])
                ->with('sukses', "Status verifikasi Dapodik dikembalikan ke status belum terverifikasi (Siswa tetap tercatat di Kelas {$tingkatTetap}).");
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal membatalkan konfirmasi Dapodik: ' . $e->getMessage());
        }
    }
}

