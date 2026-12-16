<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\KeuanganKategoriLabel;
use Illuminate\Database\Seeder;

class KeuanganKategoriLabelSeeder extends Seeder
{
    /**
     * Jalankan database seeder untuk Master Kategori Label Kas Sederhana.
     * Murni menginisialisasi master kategori kas tanpa data operasional dummy.
     */
    public function run(): void
    {
        // 1. Master Kategori Label Kas Sederhana Terintegrasi COA
        $kategoriList = [
            // --- PEMASUKAN (Uang Masuk) ---
            [
                'nama_label' => 'Penerimaan Dana BOSP',
                'jenis' => 'masuk',
                'kode_akun_pemetaan' => '4101',
                'kategori_bosp' => 'BOSP Reguler',
                'deskripsi' => 'Penerimaan penyaluran dana Bantuan Operasional Satuan Pendidikan (BOSP) Kesetaraan dari Kemendikbudristek.',
                'urutan' => 1,
            ],
            [
                'nama_label' => 'Iuran & SPP Murid',
                'jenis' => 'masuk',
                'kode_akun_pemetaan' => '4102',
                'kategori_bosp' => 'Swadaya Murid',
                'deskripsi' => 'Penerimaan iuran bulanan atau SPP operasional pembelajaran murid Paket A, Paket B, dan Paket C.',
                'urutan' => 2,
            ],
            [
                'nama_label' => 'Biaya Formulir Pendaftaran PMB',
                'jenis' => 'masuk',
                'kode_akun_pemetaan' => '4103',
                'kategori_bosp' => 'Penerimaan Murid Baru',
                'deskripsi' => 'Penerimaan biaya administrasi formulir pendaftaran dan asesmen minat bakat calon murid baru.',
                'urutan' => 3,
            ],
            [
                'nama_label' => 'Biaya Semester Ganjil / Genap Yayasan',
                'jenis' => 'masuk',
                'kode_akun_pemetaan' => '4104',
                'kategori_bosp' => 'Iuran Yayasan',
                'deskripsi' => 'Penerimaan biaya pendaftaran ulang semester melalui rekening Bank Mandiri Yayasan Mitra Sauyunan.',
                'urutan' => 4,
            ],
            [
                'nama_label' => 'Penggantian Modul Kurikulum Merdeka',
                'jenis' => 'masuk',
                'kode_akun_pemetaan' => '4105',
                'kategori_bosp' => 'Pengembangan Bahan Pembelajaran',
                'deskripsi' => 'Penerimaan penggantian biaya cetak modul mandiri ajar Kurikulum Merdeka oleh murid.',
                'urutan' => 5,
            ],
            [
                'nama_label' => 'Biaya Asesmen & Ujian Mandiri',
                'jenis' => 'masuk',
                'kode_akun_pemetaan' => '4106',
                'kategori_bosp' => 'Evaluasi Pembelajaran',
                'deskripsi' => 'Penerimaan kontribusi evaluasi belajar, ujian, dan simulasi asesmen kesetaraan.',
                'urutan' => 6,
            ],
            [
                'nama_label' => 'Sumbangan & Donasi Mitra Pendidikan',
                'jenis' => 'masuk',
                'kode_akun_pemetaan' => '4107',
                'kategori_bosp' => 'Bantuan Mitra/CSR',
                'deskripsi' => 'Penerimaan hibah kemitraan, donasi CSR, atau sumbangan sukarela masyarakat peduli pendidikan.',
                'urutan' => 7,
            ],
            [
                'nama_label' => 'Pemasukan Kas Insidental Lainnya',
                'jenis' => 'masuk',
                'kode_akun_pemetaan' => '4199',
                'kategori_bosp' => 'Lain-Lain',
                'deskripsi' => 'Pemasukan kas operasional non-rutin dan penerimaan insidental lainnya.',
                'urutan' => 8,
            ],

            // --- PENGELUARAN (Uang Keluar) ---
            [
                'nama_label' => 'Honorarium Tutor Pengajar',
                'jenis' => 'keluar',
                'kode_akun_pemetaan' => '5101',
                'kategori_bosp' => 'Pembayaran Honor PTK',
                'deskripsi' => 'Pembayaran honorarium tutorial tatap muka dan daring tutor berdasarkan log durasi presensi terpadu (Poin 1 & 2 SK).',
                'urutan' => 10,
            ],
            [
                'nama_label' => 'Honor Tugas Tambahan, Asesmen & Wali Rombel',
                'jenis' => 'keluar',
                'kode_akun_pemetaan' => '5102',
                'kategori_bosp' => 'Pembayaran Honor PTK',
                'deskripsi' => 'Pembayaran insentif tutor untuk tugas tambahan wali rombel, modul, proktor/pengawas, dan evaluasi hasil belajar (Poin 3 s.d. 9 SK).',
                'urutan' => 11,
            ],
            [
                'nama_label' => 'Gaji Staf Tata Usaha & Karyawan',
                'jenis' => 'keluar',
                'kode_akun_pemetaan' => '5103',
                'kategori_bosp' => 'Honor Tenaga Kependidikan',
                'deskripsi' => 'Pembayaran gaji staf tata usaha, operator dapodik, dan petugas kebersihan sarana.',
                'urutan' => 12,
            ],
            [
                'nama_label' => 'Penggandaan Modul & Bahan Belajar',
                'jenis' => 'keluar',
                'kode_akun_pemetaan' => '5104',
                'kategori_bosp' => 'Pengembangan Bahan Pembelajaran',
                'deskripsi' => 'Pencetakan modul Kurikulum Merdeka pendidikan kesetaraan Paket A, Paket B, dan Paket C.',
                'urutan' => 13,
            ],
            [
                'nama_label' => 'Belanja ATK & Kebutuhan Kantor',
                'jenis' => 'keluar',
                'kode_akun_pemetaan' => '5105',
                'kategori_bosp' => 'Pengadaan Alat Tulis Kantor',
                'deskripsi' => 'Pembelian kertas HVS, tinta printer, map kearsipan register abadi buku induk, dan perlengkapan kantor.',
                'urutan' => 14,
            ],
            [
                'nama_label' => 'Tagihan Listrik, Air & Internet WiFi',
                'jenis' => 'keluar',
                'kode_akun_pemetaan' => '5106',
                'kategori_bosp' => 'Langganan Daya & Jasa',
                'deskripsi' => 'Tagihan rutin bulanan listrik PLN, air PDAM, dan internet bandwidth sentral pembelajaran.',
                'urutan' => 15,
            ],
            [
                'nama_label' => 'Pelaksanaan Ujian & Asesmen Pembelajaran',
                'jenis' => 'keluar',
                'kode_akun_pemetaan' => '5107',
                'kategori_bosp' => 'Pelaksanaan Kegiatan Evaluasi Pembelajaran',
                'deskripsi' => 'Biaya perlengkapan, konsumsi proktor, dan penyelenggaraan STS, SAS, SAT, serta ANBK.',
                'urutan' => 16,
            ],
            [
                'nama_label' => 'Pemeliharaan Gedung & Sanitasi',
                'jenis' => 'keluar',
                'kode_akun_pemetaan' => '5108',
                'kategori_bosp' => 'Pemeliharaan Sarana & Prasarana',
                'deskripsi' => 'Pengecatan, perbaikan instalasi kelistrikan, servis AC/kipas, dan pengadaan perlengkapan sanitasi.',
                'urutan' => 17,
            ],
            [
                'nama_label' => 'Sosialisasi PMB & Kemitraan',
                'jenis' => 'keluar',
                'kode_akun_pemetaan' => '5109',
                'kategori_bosp' => 'Kegiatan Penerimaan Murid Baru',
                'deskripsi' => 'Biaya pembuatan spanduk pendaftaran, brosur, publikasi profil lembaga, dan kegiatan kemitraan.',
                'urutan' => 18,
            ],
            [
                'nama_label' => 'Kegiatan Outing & Kunjungan Belajar',
                'jenis' => 'keluar',
                'kode_akun_pemetaan' => '5110',
                'kategori_bosp' => 'Kegiatan Pembelajaran Luar Kelas',
                'deskripsi' => 'Biaya sewa transportasi edukasi, tiket masuk tempat belajar kontekstual, dan konsumsi murid.',
                'urutan' => 19,
            ],
            [
                'nama_label' => 'Konsumsi Rapat Koordinasi Tutor',
                'jenis' => 'keluar',
                'kode_akun_pemetaan' => '5105',
                'kategori_bosp' => 'Operasional Rapat Kelembagaan',
                'deskripsi' => 'Konsumsi rapat rutin evaluasi bulanan pendidik dan pengelola PKBM Pintar Berbakat.',
                'urutan' => 20,
            ],
            [
                'nama_label' => 'Pengeluaran Kas Insidental Lainnya',
                'jenis' => 'keluar',
                'kode_akun_pemetaan' => '5199',
                'kategori_bosp' => 'Biaya Operasional Lainnya',
                'deskripsi' => 'Pengeluaran kas operasional tak terduga dan kebutuhan mendesak lembaga lainnya.',
                'urutan' => 21,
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
