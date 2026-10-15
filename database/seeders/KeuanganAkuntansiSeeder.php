<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\AkunKeuangan;
use App\Models\JurnalDetail;
use App\Models\JurnalTransaksi;
use App\Models\Pengguna;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KeuanganAkuntansiSeeder extends Seeder
{
    /**
     * Jalankan seeder master Bagan Akun (Chart of Accounts) standar PKBM.
     */
    public function run(): void
    {
        $daftarAkun = [
            // ── 1. ASET & KAS (ASET LANCAR & TETAP) ───────────────────────────
            [
                'kode_akun'    => '1101',
                'nama_akun'    => 'Kas Utama Lembaga (Tunai)',
                'kategori'     => 'aset',
                'saldo_normal' => 'debit',
                'saldo_awal'   => 15000000,
                'deskripsi'    => 'Kas tunai operasional harian yang dipegang bendahara',
                'urutan'       => 1,
            ],
            [
                'kode_akun'    => '1102',
                'nama_akun'    => 'Bank BRI Operasional PKBM',
                'kategori'     => 'aset',
                'saldo_normal' => 'debit',
                'saldo_awal'   => 45000000,
                'deskripsi'    => 'Rekening giro/tabungan operasional penerimaan & pengeluaran',
                'urutan'       => 2,
            ],
            [
                'kode_akun'    => '1103',
                'nama_akun'    => 'Bank Penyalur Dana BOSP Kesetaraan',
                'kategori'     => 'aset',
                'saldo_normal' => 'debit',
                'saldo_awal'   => 65000000,
                'deskripsi'    => 'Rekening khusus penampungan dana BOSP dari Kemendikbudristek',
                'urutan'       => 3,
            ],
            [
                'kode_akun'    => '1104',
                'nama_akun'    => 'Piutang Iuran / SPP Warga Belajar',
                'kategori'     => 'aset',
                'saldo_normal' => 'debit',
                'saldo_awal'   => 2500000,
                'deskripsi'    => 'Kewajiban pembayaran iuran warga belajar yang belum terealisasi',
                'urutan'       => 4,
            ],
            [
                'kode_akun'    => '1201',
                'nama_akun'    => 'Inventaris Sarana Lab Komputer & Multimedia',
                'kategori'     => 'aset',
                'saldo_normal' => 'debit',
                'saldo_awal'   => 75000000,
                'deskripsi'    => 'Aset tetap komputer, proyektor, dan server pembelajaran',
                'urutan'       => 5,
            ],
            [
                'kode_akun'    => '1202',
                'nama_akun'    => 'Inventaris Meja, Kursi & Perabot Kelas',
                'kategori'     => 'aset',
                'saldo_normal' => 'debit',
                'saldo_awal'   => 35000000,
                'deskripsi'    => 'Aset sarana mebeler ruang belajar dan kantor tata usaha',
                'urutan'       => 6,
            ],

            // ── 2. KEWAJIBAN / UTANG ──────────────────────────────────────────
            [
                'kode_akun'    => '2101',
                'nama_akun'    => 'Utang Operasional & Pengadaan Modul',
                'kategori'     => 'kewajiban',
                'saldo_normal' => 'kredit',
                'saldo_awal'   => 0,
                'deskripsi'    => 'Kewajiban pembayaran ke penerbit buku/percetakan yang belum lunas',
                'urutan'       => 10,
            ],
            [
                'kode_akun'    => '2102',
                'nama_akun'    => 'Utang Pajak PPh 21 / PPh 23 / PPN Belum Disetor',
                'kategori'     => 'kewajiban',
                'saldo_normal' => 'kredit',
                'saldo_awal'   => 0,
                'deskripsi'    => 'Pajak yang telah dipungut namun masih menunggu penyetoran NTPN',
                'urutan'       => 11,
            ],

            // ── 3. EKUITAS & MODAL ────────────────────────────────────────────
            [
                'kode_akun'    => '3101',
                'nama_akun'    => 'Modal Awal Yayasan / Lembaga',
                'kategori'     => 'ekuitas',
                'saldo_normal' => 'kredit',
                'saldo_awal'   => 237500000,
                'deskripsi'    => 'Akumulasi modal dan aset pendirian PKBM Pintar Berbakat',
                'urutan'       => 20,
            ],
            [
                'kode_akun'    => '3201',
                'nama_akun'    => 'Sisa Hasil Usaha / Surplus Tahun Lalu',
                'kategori'     => 'ekuitas',
                'saldo_normal' => 'kredit',
                'saldo_awal'   => 0,
                'deskripsi'    => 'Akumulasi surplus/defisit operasional tahun-tahun sebelumnya',
                'urutan'       => 21,
            ],

            // ── 4. PENDAPATAN ─────────────────────────────────────────────────
            [
                'kode_akun'    => '4101',
                'nama_akun'    => 'Pendapatan Bantuan Operasional Satuan Pendidikan (BOSP)',
                'kategori'     => 'pendapatan',
                'saldo_normal' => 'kredit',
                'saldo_awal'   => 0,
                'deskripsi'    => 'Penerimaan dana BOSP Kesetaraan Paket A, B, C dari APBN',
                'urutan'       => 30,
            ],
            [
                'kode_akun'    => '4102',
                'nama_akun'    => 'Pendapatan Iuran Sukarela / SPP Warga Belajar',
                'kategori'     => 'pendapatan',
                'saldo_normal' => 'kredit',
                'saldo_awal'   => 0,
                'deskripsi'    => 'Penerimaan kontribusi swadana pendidikan warga belajar',
                'urutan'       => 31,
            ],
            [
                'kode_akun'    => '4103',
                'nama_akun'    => 'Pendapatan Swadana / Sumbangan Pendidikan Masyarakat',
                'kategori'     => 'pendapatan',
                'saldo_normal' => 'kredit',
                'saldo_awal'   => 0,
                'deskripsi'    => 'Penerimaan sumbangan sukarela dan kontribusi pendidikan warga belajar',
                'urutan'       => 32,
            ],
            [
                'kode_akun'    => '4104',
                'nama_akun'    => 'Pendapatan Hibah Pemda / Mitra CSR / Donasi',
                'kategori'     => 'pendapatan',
                'saldo_normal' => 'kredit',
                'saldo_awal'   => 0,
                'deskripsi'    => 'Penerimaan dana hibah non-pemerintah dan bantuan mitra masyarakat',
                'urutan'       => 33,
            ],

            // ── 5. BEBAN OPERASIONAL ──────────────────────────────────────────
            [
                'kode_akun'    => '5101',
                'nama_akun'    => 'Beban Honorarium & Transpor Tutor / Pendidik',
                'kategori'     => 'beban',
                'saldo_normal' => 'debit',
                'saldo_awal'   => 0,
                'deskripsi'    => 'Pembayaran jasa mengajar tutor Paket A, Paket B, dan Paket C',
                'urutan'       => 40,
            ],
            [
                'kode_akun'    => '5102',
                'nama_akun'    => 'Beban Gaji & Honor Tenaga Kependidikan / Tata Usaha',
                'kategori'     => 'beban',
                'saldo_normal' => 'debit',
                'saldo_awal'   => 0,
                'deskripsi'    => 'Gaji staf administrasi, operator dapodik, dan penjaga gedung',
                'urutan'       => 41,
            ],
            [
                'kode_akun'    => '5103',
                'nama_akun'    => 'Beban Pengadaan Buku Teks, Modul & Bahan Praktik',
                'kategori'     => 'beban',
                'saldo_normal' => 'debit',
                'saldo_awal'   => 0,
                'deskripsi'    => 'Pencetakan modul kurikulum merdeka dan bahan ajar kesetaraan',
                'urutan'       => 42,
            ],
            [
                'kode_akun'    => '5104',
                'nama_akun'    => 'Beban Daya & Jasa (Listrik, Air, Internet Lab)',
                'kategori'     => 'beban',
                'saldo_normal' => 'debit',
                'saldo_awal'   => 0,
                'deskripsi'    => 'Tagihan bulanan PLN, PDAM, dan bandwidth internet asesmen',
                'urutan'       => 43,
            ],
            [
                'kode_akun'    => '5105',
                'nama_akun'    => 'Beban ATK, Kearsipan, Penggandaan & Pelaporan',
                'kategori'     => 'beban',
                'saldo_normal' => 'debit',
                'saldo_awal'   => 0,
                'deskripsi'    => 'Kertas HVS, tinta printer, map arsip buku induk, dan cetak rapor',
                'urutan'       => 44,
            ],
            [
                'kode_akun'    => '5106',
                'nama_akun'    => 'Beban Pemeliharaan Ringan Sarana & Sanitasi',
                'kategori'     => 'beban',
                'saldo_normal' => 'debit',
                'saldo_awal'   => 0,
                'deskripsi'    => 'Pengecatan, perbaikan instalasi listrik, dan perlengkapan kebersihan',
                'urutan'       => 45,
            ],
            [
                'kode_akun'    => '5107',
                'nama_akun'    => 'Beban Evaluasi Pembelajaran & Asesmen (ANBK/Ujian)',
                'kategori'     => 'beban',
                'saldo_normal' => 'debit',
                'saldo_awal'   => 0,
                'deskripsi'    => 'Konsumsi proktor/pengawas, sertifikat kelulusan, dan tryout',
                'urutan'       => 46,
            ],
        ];

        foreach ($daftarAkun as $item) {
            AkunKeuangan::updateOrCreate(
                ['kode_akun' => $item['kode_akun']],
                $item
            );
        }

        // Buat 1 contoh Jurnal Transaksi seimbang jika belum ada
        if (JurnalTransaksi::count() === 0) {
            $admin = Pengguna::whereIn('peran', ['super_admin', 'admin'])->first();
            $kas = AkunKeuangan::where('kode_akun', '1101')->first();
            $pendapatanSpp = AkunKeuangan::where('kode_akun', '4102')->first();

            if ($kas && $pendapatanSpp) {
                $jurnal = JurnalTransaksi::create([
                    'nomor_transaksi'  => JurnalTransaksi::buatNomorTransaksi(),
                    'tanggal'          => now()->toDateString(),
                    'nomor_referensi'  => 'KW-2026/001',
                    'uraian'           => 'Penerimaan iuran swadana pembelajaran warga belajar Paket C',
                    'total_nominal'    => 1500000,
                    'created_by'       => $admin?->id,
                ]);

                // Debit Kas
                JurnalDetail::create([
                    'jurnal_transaksi_id' => $jurnal->id,
                    'akun_keuangan_id'    => $kas->id,
                    'debit'               => 1500000,
                    'kredit'              => 0,
                    'keterangan'          => 'Penerimaan kas tunai',
                ]);

                // Kredit Pendapatan
                JurnalDetail::create([
                    'jurnal_transaksi_id' => $jurnal->id,
                    'akun_keuangan_id'    => $pendapatanSpp->id,
                    'debit'               => 0,
                    'kredit'              => 1500000,
                    'keterangan'          => 'Pendapatan iuran swadana Paket C',
                ]);
            }
        }
    }
}
