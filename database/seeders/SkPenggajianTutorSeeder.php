<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\SkPenggajianItem;
use App\Models\SkPenggajianTutor;
use Illuminate\Database\Seeder;

class SkPenggajianTutorSeeder extends Seeder
{
    /**
     * Jalankan seeder untuk SK Kepala Sekolah Upah Tutor (1 Juli 2024).
     */
    public function run(): void
    {
        $sk = SkPenggajianTutor::updateOrCreate(
            ['nomor_sk' => 'SK/01/HPB/VII/2024'],
            [
                'judul_sk'       => 'Upah Tutor Homeschooling Smart Talent Bandung',
                'berlaku_mulai'  => '2024-07-01',
                'berlaku_sampai' => null,
                'is_aktif'       => true,
                'catatan'        => 'SK penetapan standar honorarium tutor per 1 Juli 2024 untuk tutorial komunitas, distance learning, matrikulasi, asesmen, e-rapor, rapat, dan outing.',
            ]
        );

        $items = [
            // 1. Tutorial Komunitas (per kelas / rombel)
            [
                'kode_item'         => 'KOM_2JAM',
                'kategori'          => 'tutorial_komunitas',
                'nama_layanan'      => 'Tutorial Komunitas (Durasi 2 Jam)',
                'durasi_menit'      => 120,
                'is_abk'            => false,
                'satuan'            => 'pertemuan',
                'nominal_tarif'     => 75000,
                'is_custom_nominal' => false,
                'urutan'            => 1,
            ],
            [
                'kode_item'         => 'KOM_2JAM_ABK',
                'kategori'          => 'tutorial_komunitas',
                'nama_layanan'      => 'Tutorial Komunitas ABK (Durasi 2 Jam)',
                'durasi_menit'      => 120,
                'is_abk'            => true,
                'satuan'            => 'pertemuan',
                'nominal_tarif'     => 100000,
                'is_custom_nominal' => false,
                'urutan'            => 2,
            ],
            [
                'kode_item'         => 'KOM_3JAM',
                'kategori'          => 'tutorial_komunitas',
                'nama_layanan'      => 'Tutorial Komunitas (Durasi 3 Jam)',
                'durasi_menit'      => 180,
                'is_abk'            => false,
                'satuan'            => 'pertemuan',
                'nominal_tarif'     => 100000,
                'is_custom_nominal' => false,
                'urutan'            => 3,
            ],
            [
                'kode_item'         => 'KOM_GABUNGAN',
                'kategori'          => 'tutorial_komunitas',
                'nama_layanan'      => 'Tutorial Gabungan Komunitas',
                'durasi_menit'      => 120,
                'is_abk'            => false,
                'satuan'            => 'rombel',
                'nominal_tarif'     => 50000,
                'is_custom_nominal' => false,
                'urutan'            => 4,
            ],

            // 2. Tutorial Distance Learning / DL
            [
                'kode_item'         => 'DL_1_5JAM',
                'kategori'          => 'tutorial_dl',
                'nama_layanan'      => 'Tutorial Distance Learning / DL (Durasi 1,5 Jam)',
                'durasi_menit'      => 90,
                'is_abk'            => false,
                'satuan'            => 'pertemuan',
                'nominal_tarif'     => 100000,
                'is_custom_nominal' => false,
                'urutan'            => 5,
            ],
            [
                'kode_item'         => 'DL_1_5JAM_ABK',
                'kategori'          => 'tutorial_dl',
                'nama_layanan'      => 'Tutorial Distance Learning / DL ABK (Durasi 1,5 Jam)',
                'durasi_menit'      => 90,
                'is_abk'            => true,
                'satuan'            => 'pertemuan',
                'nominal_tarif'     => 130000,
                'is_custom_nominal' => false,
                'urutan'            => 6,
            ],

            // 3. Tutorial Matrikulasi Komunitas & DL
            [
                'kode_item'         => 'MATRIKULASI',
                'kategori'          => 'matrikulasi',
                'nama_layanan'      => 'Tutorial Matrikulasi Komunitas & DL',
                'durasi_menit'      => 90,
                'is_abk'            => false,
                'satuan'            => 'pertemuan',
                'nominal_tarif'     => 100000,
                'is_custom_nominal' => false,
                'urutan'            => 7,
            ],

            // 4. Tutorial Kasus Khusus
            [
                'kode_item'         => 'KASUS_KHUSUS',
                'kategori'          => 'kasus_khusus',
                'nama_layanan'      => 'Tutorial Kasus Khusus (Menyesuaikan)',
                'durasi_menit'      => null,
                'is_abk'            => false,
                'satuan'            => 'pertemuan',
                'nominal_tarif'     => 0,
                'is_custom_nominal' => true,
                'urutan'            => 8,
            ],

            // 5. Asesmen STS, SAS, SAT
            [
                'kode_item'         => 'ASESMEN_STS_SOAL',
                'kategori'          => 'asesmen',
                'nama_layanan'      => 'STS: Pembuatan Soal & Pemeriksaan',
                'durasi_menit'      => null,
                'is_abk'            => false,
                'satuan'            => 'mapel_kelas',
                'nominal_tarif'     => 50000,
                'is_custom_nominal' => false,
                'urutan'            => 9,
            ],
            [
                'kode_item'         => 'ASESMEN_SAS_SOAL',
                'kategori'          => 'asesmen',
                'nama_layanan'      => 'SAS & SAT: Pembuatan Soal & Pemeriksaan',
                'durasi_menit'      => null,
                'is_abk'            => false,
                'satuan'            => 'mapel_kelas',
                'nominal_tarif'     => 50000,
                'is_custom_nominal' => false,
                'urutan'            => 10,
            ],
            [
                'kode_item'         => 'ASESMEN_SAS_PENGAWAS',
                'kategori'          => 'asesmen',
                'nama_layanan'      => 'SAS & SAT: Pengawasan Ruang Ujian Serentak',
                'durasi_menit'      => null,
                'is_abk'            => false,
                'satuan'            => 'ruangan',
                'nominal_tarif'     => 50000,
                'is_custom_nominal' => false,
                'urutan'            => 11,
            ],
            [
                'kode_item'         => 'ASESMEN_MATRIKULASI',
                'kategori'          => 'asesmen',
                'nama_layanan'      => 'Sumatif Kelas Matrikulasi (Termasuk Pertemuan)',
                'durasi_menit'      => null,
                'is_abk'            => false,
                'satuan'            => 'pertemuan',
                'nominal_tarif'     => 0,
                'is_custom_nominal' => false,
                'urutan'            => 12,
            ],

            // 6. Penyusunan Rapor
            [
                'kode_item'         => 'PENYUSUNAN_RAPOR',
                'kategori'          => 'rapor',
                'nama_layanan'      => 'Penyusunan e-Rapor Warga Belajar',
                'durasi_menit'      => null,
                'is_abk'            => false,
                'satuan'            => 'siswa',
                'nominal_tarif'     => 50000,
                'is_custom_nominal' => false,
                'urutan'            => 13,
            ],

            // 7. Rapat Koordinasi
            [
                'kode_item'         => 'RAPAT_KOORDINASI',
                'kategori'          => 'kegiatan',
                'nama_layanan'      => 'Kehadiran Rapat Koordinasi Lembaga',
                'durasi_menit'      => null,
                'is_abk'            => false,
                'satuan'            => 'pertemuan',
                'nominal_tarif'     => 50000,
                'is_custom_nominal' => false,
                'urutan'            => 14,
            ],

            // 8. Pendampingan Outing
            [
                'kode_item'         => 'PENDAMPINGAN_OUTING',
                'kategori'          => 'kegiatan',
                'nama_layanan'      => 'Pendampingan Kegiatan Outing Belajar',
                'durasi_menit'      => null,
                'is_abk'            => false,
                'satuan'            => 'kegiatan',
                'nominal_tarif'     => 100000,
                'is_custom_nominal' => false,
                'urutan'            => 15,
            ],

            // 9. Tugas Tambahan
            [
                'kode_item'         => 'TUGAS_TAMBAHAN',
                'kategori'          => 'tugas_tambahan',
                'nama_layanan'      => 'Tugas Tambahan (Akreditasi / Undangan / dll)',
                'durasi_menit'      => null,
                'is_abk'            => false,
                'satuan'            => 'kegiatan',
                'nominal_tarif'     => 0,
                'is_custom_nominal' => true,
                'urutan'            => 16,
            ],
        ];

        foreach ($items as $item) {
            SkPenggajianItem::updateOrCreate(
                [
                    'sk_penggajian_tutor_id' => $sk->id,
                    'kode_item'              => $item['kode_item'],
                ],
                $item
            );
        }
    }
}
