<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Murid;
use App\Models\Pengguna;
use App\Models\TahunAjaran;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class BukuIndukSeeder extends Seeder
{
    /**
     * Jalankan Seeder Kelengkapan Buku Induk Register Abadi Murid Standar Kemendikbudristek RI.
     * Mengelola kelengkapan administrasi kependudukan, berkas PMB, dan audit pemeriksaan resmi.
     */
    public function run(): void
    {
        // 1. Pastikan Peran Resmi Spatie Tersedia
        $peranDaftar = [
            'super_admin',
            'admin',
            'kepala_sekolah',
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

        // 3. Dapatkan Akun Kepala Sekolah Resmi untuk Penandatangan Audit Pemeriksaan
        $kepalaSekolah = Pengguna::where('nama_pengguna', 'dara.agstiana')->first()
            ?? Pengguna::where('peran', 'kepala_sekolah')->first();

        // 4. Lengkapi Data Kependudukan Default Buku Induk Standar Kemendikbudristek (Bagian A s.d. L)
        DB::beginTransaction();
        try {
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

            // 5. Catat Dokumen Persyaratan PMB Terverifikasi (Kartu Keluarga & Akta Kelahiran)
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

            // 6. Catat Riwayat Audit & Pemeriksaan Buku Induk oleh Kepala PKBM Resmi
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
