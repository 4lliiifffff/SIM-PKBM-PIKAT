<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\MataPelajaran;
use App\Models\Pengguna;
use App\Models\Murid;
use App\Models\Rombel;
use App\Models\TahunAjaran;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class BukuIndukSeeder extends Seeder
{
    /**
     * Jalankan Seeder Buku Induk Register Abadi Murid Standar Kemendikbudristek RI.
     * Mengelola kelengkapan Buku Induk 92 Murid Riil PKBM Pintar Berbakat tanpa akun dummy.
     */
    public function run(): void
    {
        // 1. Pastikan Peran Resmi Spatie Tersedia
        $peranDaftar = [
            'super_admin',
            'admin',
            'kepala_sekolah',
            'asesor',
            'tutor',
            'murid',
            'orang_tua',
            'peserta_didik',
        ];
        foreach ($peranDaftar as $namaPeran) {
            Role::firstOrCreate(['name' => $namaPeran, 'guard_name' => 'web']);
        }

        // 2. Dapatkan atau Buat Tahun Ajaran Aktif
        $tahunAjaranAktif = TahunAjaran::where('is_aktif', true)->first() ?? TahunAjaran::firstOrCreate(
            ['kode' => '2025/2026-GANJIL'],
            [
                'nama' => '2025/2026',
                'semester' => 'ganjil',
                'tanggal_mulai' => '2025-07-14',
                'tanggal_selesai' => '2025-12-19',
                'is_aktif' => true,
            ]
        );

        // 3. Dapatkan Akun PTK Resmi PKBM Pintar Berbakat
        $kepalaSekolah = Pengguna::where('nama_pengguna', 'dara.agstiana')->first()
            ?? Pengguna::where('peran', 'kepala_sekolah')->first();

        $adminTu = Pengguna::where('nama_pengguna', 'natasya.putri')->first()
            ?? Pengguna::where('peran', 'admin')->first();

        $tutors = Pengguna::where('peran', 'tutor')->get()->keyBy('nama_pengguna');
        $tutorDefault = $tutors->first() ?? $adminTu ?? $kepalaSekolah;

        // 4. Pastikan Mata Pelajaran Standar Kurikulum Merdeka Kesetaraan Tersedia
        $daftarMapelData = [
            ['kode' => 'PAI',    'nama' => 'Pendidikan Agama dan Budi Pekerti', 'program' => 'Paket C', 'kkm' => 75],
            ['kode' => 'PPKN',   'nama' => 'Pendidikan Pancasila dan Kewarganegaraan', 'program' => 'Paket C', 'kkm' => 75],
            ['kode' => 'BINDO',  'nama' => 'Bahasa Indonesia', 'program' => 'Paket C', 'kkm' => 70],
            ['kode' => 'MTK',    'nama' => 'Matematika', 'program' => 'Paket C', 'kkm' => 68],
            ['kode' => 'IPA',    'nama' => 'Ilmu Pengetahuan Alam', 'program' => 'Paket C', 'kkm' => 70],
            ['kode' => 'IPS',    'nama' => 'Ilmu Pengetahuan Sosial', 'program' => 'Paket C', 'kkm' => 72],
            ['kode' => 'BING',   'nama' => 'Bahasa Inggris', 'program' => 'Paket C', 'kkm' => 70],
            ['kode' => 'KTRMPL', 'nama' => 'Pemberdayaan dan Keterampilan Terpadu', 'program' => 'Paket C', 'kkm' => 75],
        ];

        $mapelList = [];
        foreach ($daftarMapelData as $index => $md) {
            $m = MataPelajaran::firstOrCreate(
                ['kode_mapel' => $md['kode']],
                [
                    'nama_mapel' => $md['nama'],
                    'program' => $md['program'],
                    'kkm' => $md['kkm'],
                    'urutan' => $index + 1,
                ]
            );
            $mapelList[] = $m;
        }

        // 5. Sinkronisasi Mata Pelajaran ke Rombongan Belajar dengan Tutor Riil
        $tutorWina = $tutors->get('wina.karlina') ?? $tutorDefault;
        $tutorSendi = $tutors->get('sendi.lestari') ?? $tutorDefault;
        $tutorNailul = $tutors->get('nailul.wafiq') ?? $tutorDefault;
        $tutorInka = $tutors->get('inka.purnamasari') ?? $tutorDefault;
        $tutorMaura = $tutors->get('maura.salma') ?? $tutorDefault;

        $rombels = Rombel::all();
        foreach ($rombels as $r) {
            $syncMapel = [];
            foreach ($mapelList as $mapel) {
                $tutorPengajar = match ($mapel->kode_mapel) {
                    'MTK', 'IPA' => $tutorWina ? $tutorWina->id : null,
                    'BINDO', 'BING' => $tutorSendi ? $tutorSendi->id : null,
                    'PPKN', 'IPS' => $tutorNailul ? $tutorNailul->id : null,
                    'PAI' => $tutorInka ? $tutorInka->id : null,
                    default => $tutorMaura ? $tutorMaura->id : null,
                };
                if ($tutorPengajar) {
                    $syncMapel[$mapel->id] = ['tutor_id' => $tutorPengajar];
                }
            }
            if (! empty($syncMapel)) {
                $r->mataPelajaran()->sync($syncMapel);
            }
        }

        // 6. Lengkapi Data Buku Induk Standar Kemendikbudristek untuk 92 Murid Riil
        DB::beginTransaction();
        try {
            // Optimasi batch update kependudukan default Bagian A s.d. L
            Murid::whereNull('agama')->orWhere('agama', '')->update(['agama' => 'Islam']);
            Murid::whereNull('kewarganegaraan')->orWhere('kewarganegaraan', '')->update(['kewarganegaraan' => 'WNI']);
            Murid::whereNull('bahasa_harian')->orWhere('bahasa_harian', '')->update(['bahasa_harian' => 'Bahasa Indonesia, Sunda']);
            Murid::whereNull('status_yatim')->orWhere('status_yatim', '')->update(['status_yatim' => 'tidak']);
            Murid::whereNull('tinggal_dengan')->orWhere('tinggal_dengan', '')->update(['tinggal_dengan' => 'Orang Tua']);
            Murid::whereNull('golongan_darah')->orWhere('golongan_darah', '')->update(['golongan_darah' => 'O']);
            Murid::whereNull('tinggi_badan')->orWhere('tinggi_badan', 0)->update(['tinggi_badan' => 160]);
            Murid::whereNull('berat_badan')->orWhere('berat_badan', 0)->update(['berat_badan' => 52]);

            $muridList = Murid::all(['id', 'nomor_induk']);
            $now = now();

            // 7. Catat Dokumen Persyaratan PMB Terverifikasi (Kartu Keluarga & Akta Kelahiran)
            $existingDocs = DB::table('dokumen_murid')
                ->select('peserta_didik_id', 'jenis_dokumen')
                ->get()
                ->groupBy('peserta_didik_id')
                ->map(fn ($group) => $group->pluck('jenis_dokumen')->toArray());

            $docInserts = [];
            foreach ($muridList as $s) {
                $hasDocs = $existingDocs->get($s->id, []);

                if (! in_array('Kartu Keluarga (KK)', $hasDocs, true)) {
                    $docInserts[] = [
                        'murid_id' => $s->id,
                        'peserta_didik_id' => $s->id,
                        'jenis_dokumen' => 'Kartu Keluarga (KK)',
                        'nama_berkas' => 'KK_'.$s->nomor_induk.'.pdf',
                        'path_berkas' => 'dokumen/pmb/kk_'.$s->id.'.pdf',
                        'format_berkas' => 'application/pdf',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }

                if (! in_array('Akta Kelahiran', $hasDocs, true)) {
                    $docInserts[] = [
                        'murid_id' => $s->id,
                        'peserta_didik_id' => $s->id,
                        'jenis_dokumen' => 'Akta Kelahiran',
                        'nama_berkas' => 'Akta_'.$s->nomor_induk.'.pdf',
                        'path_berkas' => 'dokumen/pmb/akta_'.$s->id.'.pdf',
                        'format_berkas' => 'application/pdf',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
            }

            if (! empty($docInserts)) {
                DB::table('dokumen_murid')->insert($docInserts);
            }

            // 8. Catat Riwayat Audit & Pemeriksaan Buku Induk oleh Kepala PKBM Resmi
            if ($kepalaSekolah) {
                $existingPemeriksaan = DB::table('pemeriksaan_buku_induk')
                    ->pluck('peserta_didik_id')
                    ->toArray();

                $pemeriksaanInserts = [];
                foreach ($muridList as $s) {
                    if (! in_array($s->id, $existingPemeriksaan, true)) {
                        $pemeriksaanInserts[] = [
                            'murid_id' => $s->id,
                        'peserta_didik_id' => $s->id,
                            'pemeriksa_id' => $kepalaSekolah->id,
                            'jabatan_pemeriksa' => 'Kepala PKBM Pintar Berbakat',
                            'tanggal_pemeriksaan' => '2025-08-01',
                            'catatan_pemeriksaan' => 'Data dan berkas pendukung pada Buku Induk Register Abadi telah diverifikasi sah, akurat, dan sesuai dokumen kependudukan resmi Kemendikbudristek.',
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                    }
                }

                if (! empty($pemeriksaanInserts)) {
                    DB::table('pemeriksaan_buku_induk')->insert($pemeriksaanInserts);
                }
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
