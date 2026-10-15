<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\AkunKeuangan;
use App\Models\JurnalDetail;
use App\Models\JurnalTransaksi;
use App\Models\KeuanganKategoriLabel;
use App\Models\KeuanganTransaksiKas;
use App\Models\Pengguna;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KeuanganKategoriLabelSeeder extends Seeder
{
    /**
     * Jalankan database seeder untuk Master Kategori Label Kas Sederhana dan Contoh Transaksi Kas Riil.
     */
    public function run(): void
    {
        // 1. Master Kategori Label Kas Sederhana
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
                'deskripsi'          => 'Penerimaan iuran bulanan atau infak operasional pembelajaran warga belajar Paket A, B, dan C.',
                'urutan'             => 2,
            ],
            [
                'nama_label'         => 'Biaya Formulir Pendaftaran PMB',
                'jenis'              => 'masuk',
                'kode_akun_pemetaan' => '4103',
                'kategori_bosp'      => 'Penerimaan Murid Baru',
                'deskripsi'          => 'Penerimaan biaya administrasi formulir pendaftaran dan asesmen calon murid baru.',
                'urutan'             => 3,
            ],
            [
                'nama_label'         => 'Sumbangan & Donasi Mitra Pendidikan',
                'jenis'              => 'masuk',
                'kode_akun_pemetaan' => '4104',
                'kategori_bosp'      => 'Bantuan Mitra/CSR',
                'deskripsi'          => 'Penerimaan hibah kemitraan, donasi yayasan, atau kontribusi sukarela masyarakat peduli pendidikan.',
                'urutan'             => 4,
            ],
            [
                'nama_label'         => 'Pemasukan Kas Insidental Lainnya',
                'jenis'              => 'masuk',
                'kode_akun_pemetaan' => '4199',
                'kategori_bosp'      => 'Lain-Lain',
                'deskripsi'          => 'Pemasukan kas operasional non-rutin lainnya.',
                'urutan'             => 5,
            ],

            // --- PENGELUARAN (Uang Keluar) ---
            [
                'nama_label'         => 'Honorarium Tutor Pengajar',
                'jenis'              => 'keluar',
                'kode_akun_pemetaan' => '5101',
                'kategori_bosp'      => 'Pembayaran Honor PTK',
                'deskripsi'          => 'Pembayaran honorarium mengajar tutorial, asesmen, rapor, dan tugas pendampingan belajar.',
                'urutan'             => 10,
            ],
            [
                'nama_label'         => 'Gaji Staf Tata Usaha & Karyawan',
                'jenis'              => 'keluar',
                'kode_akun_pemetaan' => '5102',
                'kategori_bosp'      => 'Honor Tenaga Kependidikan',
                'deskripsi'          => 'Pembayaran honor staf tata usaha, operator dapodik, dan staf kebersihan.',
                'urutan'             => 11,
            ],
            [
                'nama_label'         => 'Belanja ATK & Kebutuhan Kantor',
                'jenis'              => 'keluar',
                'kode_akun_pemetaan' => '5105',
                'kategori_bosp'      => 'Pengadaan Alat Tulis Kantor',
                'deskripsi'          => 'Pembelian kertas HVS, tinta printer, map arsip, buku register, dan perlengkapan kantor.',
                'urutan'             => 12,
            ],
            [
                'nama_label'         => 'Tagihan Listrik, Air & Internet WiFi',
                'jenis'              => 'keluar',
                'kode_akun_pemetaan' => '5104',
                'kategori_bosp'      => 'Langganan Daya & Jasa',
                'deskripsi'          => 'Tagihan rutin bulanan listrik PLN, air PDAM, dan internet WiFi sentral pembelajaran.',
                'urutan'             => 13,
            ],
            [
                'nama_label'         => 'Penggandaan Modul & Bahan Belajar',
                'jenis'              => 'keluar',
                'kode_akun_pemetaan' => '5103',
                'kategori_bosp'      => 'Pengembangan Bahan Pembelajaran',
                'deskripsi'          => 'Pencetakan modul kurikulum merdeka kesetaraan Paket A, Paket B, dan Paket C.',
                'urutan'             => 14,
            ],
            [
                'nama_label'         => 'Pelaksanaan Ujian & Asesmen Pembelajaran',
                'jenis'              => 'keluar',
                'kode_akun_pemetaan' => '5107',
                'kategori_bosp'      => 'Pelaksanaan Kegiatan Evaluasi Pembelajaran',
                'deskripsi'          => 'Biaya perlengkapan, konsumsi proktor, dan penyelenggaraan STS, SAS, SAT, serta ANBK.',
                'urutan'             => 15,
            ],
            [
                'nama_label'         => 'Pemeliharaan Gedung & Sanitasi',
                'jenis'              => 'keluar',
                'kode_akun_pemetaan' => '5106',
                'kategori_bosp'      => 'Pemeliharaan Sarana & Prasarana',
                'deskripsi'          => 'Pengecatan, perbaikan ringan sanitasi, perbaikan kipas/AC, dan perlengkapan kebersihan.',
                'urutan'             => 16,
            ],
            [
                'nama_label'         => 'Konsumsi Rapat Koordinasi Tutor',
                'jenis'              => 'keluar',
                'kode_akun_pemetaan' => '5105',
                'kategori_bosp'      => 'Operasional Rapat Kelembagaan',
                'deskripsi'          => 'Konsumsi rapat rutin bulanan tutor dan pengelola PKBM Pintar Berbakat.',
                'urutan'             => 17,
            ],
            [
                'nama_label'         => 'Kegiatan Outing & Kunjungan Belajar',
                'jenis'              => 'keluar',
                'kode_akun_pemetaan' => '5105',
                'kategori_bosp'      => 'Kegiatan Pembelajaran Luar Kelas',
                'deskripsi'          => 'Biaya sewa transportasi edukasi, tiket masuk tempat belajar, dan konsumsi outing warga belajar.',
                'urutan'             => 18,
            ],
            [
                'nama_label'         => 'Pengeluaran Kas Insidental Lainnya',
                'jenis'              => 'keluar',
                'kode_akun_pemetaan' => '5105',
                'kategori_bosp'      => 'Biaya Operasional Lainnya',
                'deskripsi'          => 'Pengeluaran kas operasional tak terduga lainnya.',
                'urutan'             => 19,
            ],
        ];

        foreach ($kategoriList as $kat) {
            KeuanganKategoriLabel::updateOrCreate(
                ['nama_label' => $kat['nama_label'], 'jenis' => $kat['jenis']],
                $kat
            );
        }

        // 2. Buat Contoh Transaksi Kas Operasional Riil (Jika Belum Ada Data Transaksi Kas)
        $admin = Pengguna::where('nama_pengguna', 'natasya.putri')->first()
            ?? Pengguna::where('peran', 'admin')->first();

        $kasUtama = AkunKeuangan::where('kode_akun', '1101')->first();

        // Hanya buat contoh alur kas jika jumlah transaksi kas kurang dari 5
        if (KeuanganTransaksiKas::count() <= 2) {
            $contohTransaksi = [
                [
                    'jenis'           => 'masuk',
                    'label_nama'      => 'Penerimaan Dana BOSP',
                    'nominal'         => 45000000,
                    'tanggal'         => date('Y-08-10'),
                    'nama_pihak'      => 'Kemendikbudristek RI / Bank Penyalur BOSP',
                    'keterangan'      => 'Penyaluran Dana Bantuan Operasional Satuan Pendidikan (BOSP) Kesetaraan Tahap 1 Tahun Anggaran Berjalan.',
                ],
                [
                    'jenis'           => 'masuk',
                    'label_nama'      => 'Iuran & SPP Warga Belajar',
                    'nominal'         => 3500000,
                    'tanggal'         => date('Y-09-05'),
                    'nama_pihak'      => 'Perwakilan Orang Tua Warga Belajar Paket C',
                    'keterangan'      => 'Penerimaan iuran swadana pembelajaran mandiri warga belajar Paket C bulan September.',
                ],
                [
                    'jenis'           => 'masuk',
                    'label_nama'      => 'Biaya Formulir Pendaftaran PMB',
                    'nominal'         => 750000,
                    'tanggal'         => date('Y-09-12'),
                    'nama_pihak'      => 'Calon Warga Belajar Baru',
                    'keterangan'      => 'Biaya formulir dan administrasi verifikasi berkas PMB calon murid baru kesetaraan.',
                ],
                [
                    'jenis'           => 'masuk',
                    'label_nama'      => 'Sumbangan & Donasi Mitra Pendidikan',
                    'nominal'         => 5000000,
                    'tanggal'         => date('Y-09-20'),
                    'nama_pihak'      => 'Yayasan Mitra Pintar Berbakat',
                    'keterangan'      => 'Bantuan donasi kemitraan untuk penguatan sarana lab komputer dan media pembelajaran.',
                ],
                [
                    'jenis'           => 'keluar',
                    'label_nama'      => 'Honorarium Tutor Pengajar',
                    'nominal'         => 3250000,
                    'tanggal'         => date('Y-09-25'),
                    'nama_pihak'      => 'Tim Tutor PKBM Pintar Berbakat',
                    'keterangan'      => 'Pembayaran honorarium mengajar tutorial dan penyusunan modul periode September.',
                ],
                [
                    'jenis'           => 'keluar',
                    'label_nama'      => 'Belanja ATK & Kebutuhan Kantor',
                    'nominal'         => 650000,
                    'tanggal'         => date('Y-09-28'),
                    'nama_pihak'      => 'Toko ATK Sinar Harapan',
                    'keterangan'      => 'Pembelian kertas HVS 75gr, tinta printer Epson, map arsip raport, dan spidol whiteboard.',
                ],
                [
                    'jenis'           => 'keluar',
                    'label_nama'      => 'Tagihan Listrik, Air & Internet WiFi',
                    'nominal'         => 550000,
                    'tanggal'         => date('Y-10-02'),
                    'nama_pihak'      => 'PT Telkom Indonesia & PLN',
                    'keterangan'      => 'Pembayaran tagihan listrik operasional gedung dan paket internet bandwidth sentral PKBM.',
                ],
                [
                    'jenis'           => 'keluar',
                    'label_nama'      => 'Penggandaan Modul & Bahan Belajar',
                    'nominal'         => 1200000,
                    'tanggal'         => date('Y-10-05'),
                    'nama_pihak'      => 'Percetakan Berkah Mandiri',
                    'keterangan'      => 'Penggandaan buku modul Kurikulum Merdeka Paket A dan Paket B untuk semester ganjil.',
                ],
            ];

            foreach ($contohTransaksi as $ctx) {
                $katModel = KeuanganKategoriLabel::where('nama_label', $ctx['label_nama'])->first();
                if (!$katModel) {
                    continue;
                }

                $nomorTrx = KeuanganTransaksiKas::generateNomorTransaksi($ctx['jenis']);

                $trx = KeuanganTransaksiKas::create([
                    'nomor_transaksi'   => $nomorTrx,
                    'tanggal'           => $ctx['tanggal'],
                    'jenis'             => $ctx['jenis'],
                    'kategori_label_id' => $katModel->id,
                    'label_kategori'    => $katModel->nama_label,
                    'nominal'           => (float) $ctx['nominal'],
                    'keterangan'        => $ctx['keterangan'],
                    'nama_pihak'        => $ctx['nama_pihak'],
                    'file_bukti'        => null,
                    'created_by'        => $admin?->id,
                ]);

                // Sinkronisasikan secara otomatis ke Jurnal Akuntansi di balik layar
                if ($kasUtama && $katModel->kode_akun_pemetaan) {
                    $akunLawan = AkunKeuangan::where('kode_akun', $katModel->kode_akun_pemetaan)->first();

                    if ($akunLawan) {
                        $jurnal = JurnalTransaksi::create([
                            'nomor_transaksi'   => JurnalTransaksi::buatNomorTransaksi(),
                            'tanggal'           => $ctx['tanggal'],
                            'nomor_referensi'   => $nomorTrx,
                            'uraian'            => $ctx['keterangan'],
                            'total_nominal'     => (float) $ctx['nominal'],
                            'dokumen_bukti_url' => null,
                            'created_by'        => $admin?->id,
                        ]);

                        if ($ctx['jenis'] === 'masuk') {
                            // Debit Kas Utama, Kredit Pendapatan
                            JurnalDetail::create([
                                'jurnal_transaksi_id' => $jurnal->id,
                                'akun_keuangan_id'    => $kasUtama->id,
                                'debit'               => (float) $ctx['nominal'],
                                'kredit'              => 0,
                                'keterangan'          => "Kas Masuk ({$nomorTrx}) - {$katModel->nama_label}",
                            ]);
                            JurnalDetail::create([
                                'jurnal_transaksi_id' => $jurnal->id,
                                'akun_keuangan_id'    => $akunLawan->id,
                                'debit'               => 0,
                                'kredit'              => (float) $ctx['nominal'],
                                'keterangan'          => $ctx['keterangan'],
                            ]);
                        } else {
                            // Debit Beban, Kredit Kas Utama
                            JurnalDetail::create([
                                'jurnal_transaksi_id' => $jurnal->id,
                                'akun_keuangan_id'    => $akunLawan->id,
                                'debit'               => (float) $ctx['nominal'],
                                'kredit'              => 0,
                                'keterangan'          => $ctx['keterangan'],
                            ]);
                            JurnalDetail::create([
                                'jurnal_transaksi_id' => $jurnal->id,
                                'akun_keuangan_id'    => $kasUtama->id,
                                'debit'               => 0,
                                'kredit'              => (float) $ctx['nominal'],
                                'keterangan'          => "Kas Keluar ({$nomorTrx}) - {$katModel->nama_label}",
                            ]);
                        }
                    }
                }
            }
        }
    }
}
