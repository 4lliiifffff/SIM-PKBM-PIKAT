<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\KeuanganKategoriLabel;
use Illuminate\Database\Seeder;

class KeuanganKategoriLabelSeeder extends Seeder
{
    /**
     * Jalankan database seeder untuk Master Kategori Label Kas Sederhana.
     */
    public function run(): void
    {
        $kategoriList = [
            // --- PEMASUKAN (Uang Masuk) ---
            [
                'nama_label'         => 'Penerimaan Dana BOSP',
                'jenis'              => 'masuk',
                'kode_akun_pemetaan' => '4101',
                'kategori_bosp'      => 'BOSP Reguler',
                'deskripsi'          => 'Penerimaan transfer dana Bantuan Operasional Satuan Pendidikan dari Rekening Kas Umum Negara.',
                'urutan'             => 1,
            ],
            [
                'nama_label'         => 'Iuran & SPP Warga Belajar',
                'jenis'              => 'masuk',
                'kode_akun_pemetaan' => '4102',
                'kategori_bosp'      => 'Swadaya Warga Belajar',
                'deskripsi'          => 'Penerimaan iuran bulanan atau infak operasional dari warga belajar.',
                'urutan'             => 2,
            ],
            [
                'nama_label'         => 'Biaya Pendaftaran PMB',
                'jenis'              => 'masuk',
                'kode_akun_pemetaan' => '4103',
                'kategori_bosp'      => 'Penerimaan Murid Baru',
                'deskripsi'          => 'Penerimaan biaya administrasi formulir dan verifikasi pendaftaran murid baru.',
                'urutan'             => 3,
            ],
            [
                'nama_label'         => 'Sumbangan & Donasi Mitra',
                'jenis'              => 'masuk',
                'kode_akun_pemetaan' => '4104',
                'kategori_bosp'      => 'Bantuan Mitra/CSR',
                'deskripsi'          => 'Penerimaan hibah, donasi yayasan, atau dana kemitraan CSR.',
                'urutan'             => 4,
            ],
            [
                'nama_label'         => 'Penerimaan Lain-Lain',
                'jenis'              => 'masuk',
                'kode_akun_pemetaan' => '4199',
                'kategori_bosp'      => 'Lain-Lain',
                'deskripsi'          => 'Pemasukan kas insidental lainnya.',
                'urutan'             => 5,
            ],

            // --- PENGELUARAN (Uang Keluar) ---
            [
                'nama_label'         => 'Honorarium Tutor',
                'jenis'              => 'keluar',
                'kode_akun_pemetaan' => '5101',
                'kategori_bosp'      => 'Pembayaran Honor PTK',
                'deskripsi'          => 'Pembayaran upah mengajar tutorial, asesmen, rapor, dan tugas tambahan pendidik.',
                'urutan'             => 10,
            ],
            [
                'nama_label'         => 'Gaji Staf Tata Usaha & Karyawan',
                'jenis'              => 'keluar',
                'kode_akun_pemetaan' => '5102',
                'kategori_bosp'      => 'Honor Tenaga Kependidikan',
                'deskripsi'          => 'Pembayaran gaji bulanan staf administrasi, operator, dan tenaga kebersihan.',
                'urutan'             => 11,
            ],
            [
                'nama_label'         => 'Belanja ATK & Kebutuhan Kantor',
                'jenis'              => 'keluar',
                'kode_akun_pemetaan' => '5201',
                'kategori_bosp'      => 'Pengadaan Alat Tulis Kantor',
                'deskripsi'          => 'Pembelian kertas, tinta printer, map arsip, spidol papan tulis, dan ATK.',
                'urutan'             => 12,
            ],
            [
                'nama_label'         => 'Biaya Listrik, Air & Internet',
                'jenis'              => 'keluar',
                'kode_akun_pemetaan' => '5202',
                'kategori_bosp'      => 'Langganan Daya & Jasa',
                'deskripsi'          => 'Tagihan bulanan PLN, PDAM, dan internet WiFi sentral PKBM.',
                'urutan'             => 13,
            ],
            [
                'nama_label'         => 'Penggandaan Modul Ajar & Bahan Belajar',
                'jenis'              => 'keluar',
                'kode_akun_pemetaan' => '5203',
                'kategori_bosp'      => 'Pengembangan Bahan Pembelajaran',
                'deskripsi'          => 'Biaya cetak modul belajar kesetaraan Paket A, Paket B, dan Paket C.',
                'urutan'             => 14,
            ],
            [
                'nama_label'         => 'Kegiatan Asesmen & Ujian Semester',
                'jenis'              => 'keluar',
                'kode_akun_pemetaan' => '5204',
                'kategori_bosp'      => 'Pelaksanaan Kegiatan Evaluasi Pembelajaran',
                'deskripsi'          => 'Biaya konsumsi, perlengkapan, dan operasional STS, SAS, dan SAT.',
                'urutan'             => 15,
            ],
            [
                'nama_label'         => 'Kegiatan Outing & Kunjungan Belajar',
                'jenis'              => 'keluar',
                'kode_akun_pemetaan' => '5205',
                'kategori_bosp'      => 'Kegiatan Pembelajaran Luar Kelas',
                'deskripsi'          => 'Biaya sewa transportasi, tiket edukasi, dan konsumsi kegiatan outing warga belajar.',
                'urutan'             => 16,
            ],
            [
                'nama_label'         => 'Pemeliharaan Sarana & Gedung',
                'jenis'              => 'keluar',
                'kode_akun_pemetaan' => '5301',
                'kategori_bosp'      => 'Pemeliharaan Sarana & Prasarana',
                'deskripsi'          => 'Perbaikan ringan gedung, pengecatan, perbaikan AC, dan inventaris ruang kelas.',
                'urutan'             => 17,
            ],
            [
                'nama_label'         => 'Konsumsi Rapat Koordinasi',
                'jenis'              => 'keluar',
                'kode_akun_pemetaan' => '5206',
                'kategori_bosp'      => 'Operasional Rapat Kelembagaan',
                'deskripsi'          => 'Konsumsi snack dan makan rapat bulanan tutor serta pengelola yayasan.',
                'urutan'             => 18,
            ],
            [
                'nama_label'         => 'Pengeluaran Lain-Lain',
                'jenis'              => 'keluar',
                'kode_akun_pemetaan' => '5999',
                'kategori_bosp'      => 'Biaya Operasional Lainnya',
                'deskripsi'          => 'Pengeluaran kas operasional insidental lainnya.',
                'urutan'             => 19,
            ],
        ];

        foreach ($kategoriList as $kat) {
            KeuanganKategoriLabel::updateOrCreate(
                ['nama_label' => $kat['nama_label'], 'jenis' => $kat['jenis']],
                $kat
            );
        }
    }
}
