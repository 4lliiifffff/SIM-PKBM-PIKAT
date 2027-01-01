<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\AkunKeuangan;
use Illuminate\Database\Seeder;

class KeuanganAkuntansiSeeder extends Seeder
{
    /**
     * Jalankan seeder master Bagan Akun (Chart of Accounts) standar operasional PKBM Pintar Berbakat.
     * Murni menginisialisasi master akun tanpa data operasional dummy.
     */
    public function run(): void
    {
        $daftarAkun = [
            // ── 1. ASET & KAS (ASET LANCAR & TETAP) ───────────────────────────
            [
                'kode_akun' => '1100',
                'nama_akun' => 'Kas Besar Lembaga (Tunai)',
                'kategori' => 'aset',
                'saldo_normal' => 'debit',
                'saldo_awal' => 0,
                'deskripsi' => 'Simpanan kas tunai utama / brankas lembaga PKBM Pintar Berbakat',
                'urutan' => 0,
            ],
            [
                'kode_akun' => '1101',
                'nama_akun' => 'Kas Kecil Lembaga (Tunai)',
                'kategori' => 'aset',
                'saldo_normal' => 'debit',
                'saldo_awal' => 0,
                'deskripsi' => 'Kas tunai operasional harian yang dipegang bendahara PKBM',
                'urutan' => 1,
            ],
            [
                'kode_akun' => '1102',
                'nama_akun' => 'Bank BNI Operasional PKBM (No. Rek: 8402584026)',
                'kategori' => 'aset',
                'saldo_normal' => 'debit',
                'saldo_awal' => 0,
                'deskripsi' => 'Rekening resmi operasional penerimaan SPP, modul, kegiatan, dan belanja sekolah',
                'urutan' => 2,
            ],
            [
                'kode_akun' => '1103',
                'nama_akun' => 'Bank Penyalur Dana BOSP Kesetaraan',
                'kategori' => 'aset',
                'saldo_normal' => 'debit',
                'saldo_awal' => 0,
                'deskripsi' => 'Rekening khusus penampungan penyaluran dana BOSP Kesetaraan dari Kemendikbudristek',
                'urutan' => 3,
            ],
            [
                'kode_akun' => '1104',
                'nama_akun' => 'Bank Mandiri Rekening Yayasan Mitra Sauyunan (No. Rek: 1300025509103)',
                'kategori' => 'aset',
                'saldo_normal' => 'debit',
                'saldo_awal' => 0,
                'deskripsi' => 'Rekening resmi penampungan biaya semester ganjil, semester genap, dan infaq sarana yayasan',
                'urutan' => 4,
            ],
            [
                'kode_akun' => '1105',
                'nama_akun' => 'Piutang Tagihan & SPP Murid',
                'kategori' => 'aset',
                'saldo_normal' => 'debit',
                'saldo_awal' => 0,
                'deskripsi' => 'Kewajiban pembayaran iuran dan tagihan pendidikan murid yang belum terealisasi',
                'urutan' => 5,
            ],
            [
                'kode_akun' => '1201',
                'nama_akun' => 'Inventaris Sarana Lab Komputer & Multimedia',
                'kategori' => 'aset',
                'saldo_normal' => 'debit',
                'saldo_awal' => 0,
                'deskripsi' => 'Aset tetap unit komputer, proyektor, dan server pembelajaran asesmen ANBK',
                'urutan' => 6,
            ],
            [
                'kode_akun' => '1202',
                'nama_akun' => 'Inventaris Meja, Kursi & Perabot Kelas',
                'kategori' => 'aset',
                'saldo_normal' => 'debit',
                'saldo_awal' => 0,
                'deskripsi' => 'Aset sarana mebeler ruang belajar dan kantor tata usaha',
                'urutan' => 7,
            ],
            [
                'kode_akun' => '1203',
                'nama_akun' => 'Inventaris Sarana Perpustakaan & Modul Referensi',
                'kategori' => 'aset',
                'saldo_normal' => 'debit',
                'saldo_awal' => 0,
                'deskripsi' => 'Aset koleksi modul ajar Kurikulum Merdeka dan buku referensi pembelajaran',
                'urutan' => 8,
            ],

            // ── 2. KEWAJIBAN / UTANG ──────────────────────────────────────────
            [
                'kode_akun' => '2101',
                'nama_akun' => 'Utang Operasional & Pengadaan Modul',
                'kategori' => 'kewajiban',
                'saldo_normal' => 'kredit',
                'saldo_awal' => 0,
                'deskripsi' => 'Kewajiban pembayaran ke percetakan atau rekanan modul yang belum lunas',
                'urutan' => 10,
            ],
            [
                'kode_akun' => '2102',
                'nama_akun' => 'Utang Pajak PPh 21 / PPh 23 / PPN Belum Disetor',
                'kategori' => 'kewajiban',
                'saldo_normal' => 'kredit',
                'saldo_awal' => 0,
                'deskripsi' => 'Pajak honorarium dan belanja barang yang telah dipungut namun menunggu penyetoran NTPN',
                'urutan' => 11,
            ],
            [
                'kode_akun' => '2103',
                'nama_akun' => 'Titipan Dana Yayasan Mitra Sauyunan',
                'kategori' => 'kewajiban',
                'saldo_normal' => 'kredit',
                'saldo_awal' => 0,
                'deskripsi' => 'Penerimaan dana titipan semester yayasan yang menunggu penerusan alokasi',
                'urutan' => 12,
            ],

            // ── 3. EKUITAS & MODAL ────────────────────────────────────────────
            [
                'kode_akun' => '3101',
                'nama_akun' => 'Modal Awal Yayasan Mitra Sauyunan / Lembaga',
                'kategori' => 'ekuitas',
                'saldo_normal' => 'kredit',
                'saldo_awal' => 0,
                'deskripsi' => 'Akumulasi modal dan aset pendirian PKBM Pintar Berbakat',
                'urutan' => 20,
            ],
            [
                'kode_akun' => '3201',
                'nama_akun' => 'Sisa Hasil Usaha / Surplus Tahun Lalu',
                'kategori' => 'ekuitas',
                'saldo_normal' => 'kredit',
                'saldo_awal' => 0,
                'deskripsi' => 'Akumulasi surplus atau defisit operasional tahun-tahun sebelumnya',
                'urutan' => 21,
            ],

            // ── 4. PENDAPATAN ─────────────────────────────────────────────────
            [
                'kode_akun' => '4101',
                'nama_akun' => 'Pendapatan Bantuan Operasional Satuan Pendidikan (BOSP)',
                'kategori' => 'pendapatan',
                'saldo_normal' => 'kredit',
                'saldo_awal' => 0,
                'deskripsi' => 'Penerimaan penyaluran dana BOSP Kesetaraan Paket A, B, dan C dari Kemendikbudristek',
                'urutan' => 30,
            ],
            [
                'kode_akun' => '4102',
                'nama_akun' => 'Pendapatan Iuran & SPP Murid Kesetaraan',
                'kategori' => 'pendapatan',
                'saldo_normal' => 'kredit',
                'saldo_awal' => 0,
                'deskripsi' => 'Penerimaan iuran bulanan / SPP swadana pembelajaran murid Paket A, B, dan C',
                'urutan' => 31,
            ],
            [
                'kode_akun' => '4103',
                'nama_akun' => 'Pendapatan Biaya Formulir Pendaftaran PMB',
                'kategori' => 'pendapatan',
                'saldo_normal' => 'kredit',
                'saldo_awal' => 0,
                'deskripsi' => 'Penerimaan biaya administrasi formulir pendaftaran dan asesmen minat bakat calon murid',
                'urutan' => 32,
            ],
            [
                'kode_akun' => '4104',
                'nama_akun' => 'Pendapatan Biaya Semester Ganjil & Genap Yayasan',
                'kategori' => 'pendapatan',
                'saldo_normal' => 'kredit',
                'saldo_awal' => 0,
                'deskripsi' => 'Penerimaan biaya daftar ulang per semester melalui rekening Yayasan Mitra Sauyunan',
                'urutan' => 33,
            ],
            [
                'kode_akun' => '4105',
                'nama_akun' => 'Pendapatan Penggantian Modul Kurikulum Merdeka',
                'kategori' => 'pendapatan',
                'saldo_normal' => 'kredit',
                'saldo_awal' => 0,
                'deskripsi' => 'Penerimaan penggantian biaya cetak modul mandiri Kurikulum Merdeka oleh murid',
                'urutan' => 34,
            ],
            [
                'kode_akun' => '4106',
                'nama_akun' => 'Pendapatan Biaya Asesmen & Ujian Mandiri',
                'kategori' => 'pendapatan',
                'saldo_normal' => 'kredit',
                'saldo_awal' => 0,
                'deskripsi' => 'Penerimaan kontribusi evaluasi belajar, simulasi, dan penyelenggaraan asesmen',
                'urutan' => 35,
            ],
            [
                'kode_akun' => '4107',
                'nama_akun' => 'Pendapatan Hibah Pemda / Mitra CSR / Donasi',
                'kategori' => 'pendapatan',
                'saldo_normal' => 'kredit',
                'saldo_awal' => 0,
                'deskripsi' => 'Penerimaan dana hibah non-pemerintah, CSR kemitraan, dan donasi masyarakat',
                'urutan' => 36,
            ],
            [
                'kode_akun' => '4199',
                'nama_akun' => 'Pendapatan Operasional Lainnya',
                'kategori' => 'pendapatan',
                'saldo_normal' => 'kredit',
                'saldo_awal' => 0,
                'deskripsi' => 'Pemasukan kas operasional non-rutin dan penerimaan jasa insidental lainnya',
                'urutan' => 37,
            ],

            // ── 5. BEBAN OPERASIONAL ──────────────────────────────────────────
            [
                'kode_akun' => '5101',
                'nama_akun' => 'Beban Honorarium Mengajar Tutorial Tatap Muka & Daring',
                'kategori' => 'beban',
                'saldo_normal' => 'debit',
                'saldo_awal' => 0,
                'deskripsi' => 'Pembayaran jasa tutorial mengajar riil tutor berdasarkan rekap durasi presensi terpadu (Poin 1 & 2 SK)',
                'urutan' => 40,
            ],
            [
                'kode_akun' => '5102',
                'nama_akun' => 'Beban Honorarium Tugas Tambahan, Asesmen & Wali Rombel',
                'kategori' => 'beban',
                'saldo_normal' => 'debit',
                'saldo_awal' => 0,
                'deskripsi' => 'Pembayaran insentif tutor sesuai SK Direktur (penyusunan modul, wali rombel, pengawas ujian, Poin 3-9 SK)',
                'urutan' => 41,
            ],
            [
                'kode_akun' => '5103',
                'nama_akun' => 'Beban Gaji & Honor Staf Tata Usaha / Tenaga Kependidikan',
                'kategori' => 'beban',
                'saldo_normal' => 'debit',
                'saldo_awal' => 0,
                'deskripsi' => 'Gaji staf administrasi tata usaha, operator dapodik, dan petugas kebersihan sarana',
                'urutan' => 42,
            ],
            [
                'kode_akun' => '5104',
                'nama_akun' => 'Beban Penggandaan Modul & Bahan Belajar Kurikulum Merdeka',
                'kategori' => 'beban',
                'saldo_normal' => 'debit',
                'saldo_awal' => 0,
                'deskripsi' => 'Pencetakan buku teks modul ajar Kurikulum Merdeka Paket A, Paket B, dan Paket C',
                'urutan' => 43,
            ],
            [
                'kode_akun' => '5105',
                'nama_akun' => 'Beban Belanja ATK, Kearsipan Buku Induk & Pelaporan',
                'kategori' => 'beban',
                'saldo_normal' => 'debit',
                'saldo_awal' => 0,
                'deskripsi' => 'Kertas HVS, tinta printer, map kearsipan buku induk murid, formulir PMB, dan cetak rapor',
                'urutan' => 44,
            ],
            [
                'kode_akun' => '5106',
                'nama_akun' => 'Beban Daya & Jasa (Listrik, Air, Internet WiFi Lab)',
                'kategori' => 'beban',
                'saldo_normal' => 'debit',
                'saldo_awal' => 0,
                'deskripsi' => 'Tagihan rutin bulanan listrik PLN, air PDAM, dan internet bandwidth sentral pembelajaran',
                'urutan' => 45,
            ],
            [
                'kode_akun' => '5107',
                'nama_akun' => 'Beban Evaluasi Pembelajaran, Ujian & Asesmen ANBK',
                'kategori' => 'beban',
                'saldo_normal' => 'debit',
                'saldo_awal' => 0,
                'deskripsi' => 'Konsumsi proktor, pengawas, kuota simulasi ANBK, dan evaluasi hasil belajar semester',
                'urutan' => 46,
            ],
            [
                'kode_akun' => '5108',
                'nama_akun' => 'Beban Pemeliharaan Ringan Sarana, Gedung & Sanitasi',
                'kategori' => 'beban',
                'saldo_normal' => 'debit',
                'saldo_awal' => 0,
                'deskripsi' => 'Pengecatan ruang kelas, perbaikan instalasi kelistrikan, servis pendingin ruangan, dan sanitasi',
                'urutan' => 47,
            ],
            [
                'kode_akun' => '5109',
                'nama_akun' => 'Beban Sosialisasi PMB & Humas Pendidikan',
                'kategori' => 'beban',
                'saldo_normal' => 'debit',
                'saldo_awal' => 0,
                'deskripsi' => 'Biaya publikasi informasi penerimaan murid baru, brosur profil lembaga, dan kegiatan kemitraan',
                'urutan' => 48,
            ],
            [
                'kode_akun' => '5110',
                'nama_akun' => 'Beban Kegiatan Pembelajaran Luar Kelas & Outing',
                'kategori' => 'beban',
                'saldo_normal' => 'debit',
                'saldo_awal' => 0,
                'deskripsi' => 'Transportasi edukasi dan operasional kunjungan belajar kontekstual murid di luar kelas',
                'urutan' => 49,
            ],
            [
                'kode_akun' => '5199',
                'nama_akun' => 'Beban Operasional Insidental Lainnya',
                'kategori' => 'beban',
                'saldo_normal' => 'debit',
                'saldo_awal' => 0,
                'deskripsi' => 'Pengeluaran kas operasional tak terduga dan kebutuhan mendesak lembaga lainnya',
                'urutan' => 50,
            ],
        ];

        foreach ($daftarAkun as $item) {
            $item['is_system_core'] = true;
            AkunKeuangan::updateOrCreate(
                ['kode_akun' => $item['kode_akun']],
                $item
            );
        }
    }
}
