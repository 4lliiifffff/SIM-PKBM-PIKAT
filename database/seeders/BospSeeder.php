<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\BospBerkasLegalitas;
use App\Models\BospLpj;
use App\Models\BospRkas;
use App\Models\BospTransaksi;
use Illuminate\Database\Seeder;

class BospSeeder extends Seeder
{
    public function run(): void
    {
        $tahun = (int) date('Y');

        // 1. Induk LPJ BOSP 2026 Tahap I
        $lpj = BospLpj::firstOrCreate(
            ['tahun_anggaran' => $tahun, 'tahap' => 'tahap_1'],
            [
                'judul_laporan'          => 'Laporan Pertanggungjawaban Penggunaan BOP Kesetaraan Tahun ' . $tahun,
                'nomor_surat_pengantar'  => '421.9/088/PKBM-PB/' . $tahun,
                'nomor_sptjm'            => 'SPTJM-BOP/' . $tahun . '/TAHAP-1',
                'tanggal_pengesahan'     => $tahun . '-06-30',
                'pagu_anggaran'          => 65000000,
                'total_realisasi'        => 62450000,
                'sisa_anggaran'          => 2550000,
                'latar_belakang'         => 'Pendidikan nonformal kesetaraan Program Paket A, Paket B, dan Paket C PKBM Pintar Berbakat diselenggarakan guna memberikan akses pendidikan bermutu dan inklusif bagi seluruh lapisan masyarakat yang belum menyelesaikan pendidikan dasar dan menengah. Bantuan Operasional Satuan Pendidikan (BOSP) Kesetaraan tahun 2026 merupakan stimulus esensial dalam pembiayaan operasional pembelajaran, peningkatan kompetensi tutor, pengadaan bahan ajar kurikulum merdeka, serta penyediaan sarana evaluasi berbasis digital.',
                'maksud_tujuan'          => "1. Menjamin kelancaran dan mutu proses belajar mengajar kesetaraan Paket A, B, dan C.\n2. Menyediakan modul pembelajaran kontekstual dan bahan ajar kesetaraan yang memadai.\n3. Membiayai langganan daya dan jasa internet untuk asesmen berbasis komputer.\n4. Memberikan dukungan operasional dan honorarium bagi para tutor kesetaraan.\n5. Mewujudkan akuntabilitas dan transparansi tata kelola pembiayaan BOSP.",
                'ruang_lingkup'          => "1. Pelaksanaan Kegiatan Belajar Mengajar & Evaluasi Asesmen.\n2. Pengadaan Buku Teks, Modul Kurikulum Merdeka & Media Praktik Pembelajaran.\n3. Langganan Daya, Jasa Listrik & Internet Lab Komputer.\n4. Pemeliharaan Ringan Sarana Pembelajaran & Sanitasi.\n5. Honorarium Tenaga Pendidik (Tutor Kesetaraan).",
                'kesimpulan_penutup'     => 'Demikian Laporan Pertanggungjawaban (LPJ) Penggunaan Dana BOP Kesetaraan ini disusun dengan sebenarnya sebagai wujud akuntabilitas dan transparansi pelaksanaan program. Seluruh dokumen bukti pengeluaran, pembukuan kas, serta arsip pendukung tersimpan secara aman dan tertib di satuan pendidikan.',
                'nama_kepala'            => (string) setting('nama_pimpinan', 'Drs. H. Ahmad Sudrajat, M.Pd.'),
                'nip_nik_kepala'         => (string) setting('nip_pimpinan', '19750814 200501 1 004'),
                'nama_bendahara'         => 'Siti Rahmawati, S.E.',
                'nip_nik_bendahara'      => '3171015609870003',
                'tim_pelaksana'          => [
                    ['jabatan' => 'Penanggung Jawab', 'nama' => (string) setting('nama_pimpinan', 'Drs. H. Ahmad Sudrajat, M.Pd.')],
                    ['jabatan' => 'Bendahara BOSP', 'nama' => 'Siti Rahmawati, S.E.'],
                    ['jabatan' => 'Koordinator Kurikulum & Pembelajaran', 'nama' => 'Rahmat Hidayat, S.Kom.'],
                    ['jabatan' => 'Koordinator Sarpras & IT', 'nama' => 'Budi Prasetyo, S.Pd.'],
                ],
                'status'                 => 'final',
            ]
        );

        // 2. RKAS 2026 Tahap I
        $rkasData = [
            ['kode_kegiatan' => '02.01', 'nama_kegiatan' => 'Pengadaan Modul Pembelajaran Kurikulum Merdeka Paket C', 'komponen_bosp' => 'Pengadaan Modul & Bahan Ajar', 'uraian_belanja' => 'Cetak & Penggandaan Modul Tematik 50 Siswa', 'volume' => 50, 'satuan' => 'Paket', 'tarif_harga' => 250000, 'total_anggaran' => 12500000],
            ['kode_kegiatan' => '02.02', 'nama_kegiatan' => 'Honorarium Tutor Pembelajaran Kesetaraan', 'komponen_bosp' => 'Honorarium Pendidik', 'uraian_belanja' => 'Honor Tutor Semester Ganjil (6 Bulan x 5 Tutor)', 'volume' => 6, 'satuan' => 'Bulan', 'tarif_harga' => 4500000, 'total_anggaran' => 27000000],
            ['kode_kegiatan' => '03.01', 'nama_kegiatan' => 'Pelaksanaan Evaluasi Formatif & Asesmen UPK', 'komponen_bosp' => 'Evaluasi Pembelajaran / UPK', 'uraian_belanja' => 'Penggandaan Naskah & Konsumsi Panitia Evaluasi', 'volume' => 1, 'satuan' => 'Kegiatan', 'tarif_harga' => 6500000, 'total_anggaran' => 6500000],
            ['kode_kegiatan' => '04.01', 'nama_kegiatan' => 'Langganan Daya Listrik & Internet Lab Komputer', 'komponen_bosp' => 'Langganan Daya & Jasa', 'uraian_belanja' => 'Pembayaran Internet Dedicated 100 Mbps & Listrik', 'volume' => 6, 'satuan' => 'Bulan', 'tarif_harga' => 1200000, 'total_anggaran' => 7200000],
            ['kode_kegiatan' => '05.01', 'nama_kegiatan' => 'Pengadaan Bahan Praktik Keterampilan Komputer & Media Pembelajaran', 'komponen_bosp' => 'Pelaksanaan Pembelajaran', 'uraian_belanja' => 'Perangkat Lunak Pembelajaran, Kertas Praktik & Media Interaktif', 'volume' => 1, 'satuan' => 'Paket', 'tarif_harga' => 8000000, 'total_anggaran' => 8000000],
            ['kode_kegiatan' => '06.01', 'nama_kegiatan' => 'Administrasi & Pelaporan BOSP', 'komponen_bosp' => 'Administrasi Satuan', 'uraian_belanja' => 'Kertas F4, Toner Printer & Penjilidan LPJ', 'volume' => 1, 'satuan' => 'Paket', 'tarif_harga' => 3800000, 'total_anggaran' => 3800000],
        ];

        foreach ($rkasData as $r) {
            BospRkas::firstOrCreate(
                ['tahun_anggaran' => $tahun, 'tahap' => 'tahap_1', 'kode_kegiatan' => $r['kode_kegiatan']],
                array_merge($r, ['tahun_anggaran' => $tahun, 'tahap' => 'tahap_1'])
            );
        }

        // 3. Transaksi Multi-Buku BOSP Tahap I
        $transaksiData = [
            [
                'tanggal' => $tahun . '-01-15', 'nomor_bukti' => 'BKM-01/BOP/' . $tahun, 'jenis_arus' => 'masuk', 'metode_pembayaran' => 'bank',
                'uraian' => 'Penerimaan Penyaluran Dana BOP Kesetaraan Tahap I Tahun ' . $tahun,
                'penerima_pembayar' => 'KPPN / Penyalur Kemendikbudristek', 'nominal' => 65000000,
                'kena_pajak' => false, 'nominal_pajak' => 0, 'komponen_bosp' => 'Penerimaan BOSP', 'kategori_belanja' => 'Penerimaan'
            ],
            [
                'tanggal' => $tahun . '-01-20', 'nomor_bukti' => 'BKK-01/BOP/' . $tahun, 'jenis_arus' => 'keluar', 'metode_pembayaran' => 'bank',
                'uraian' => 'Pembelian Modul & Buku Teks Kurikulum Merdeka Paket C',
                'penerima_pembayar' => 'CV Media Sarana Edukasi', 'nominal' => 12500000,
                'kena_pajak' => true, 'jenis_pajak' => 'PPh 22', 'nominal_pajak' => 187500, 'ntpn_billing' => 'NTPN-8829103847', 'tanggal_setor_pajak' => $tahun . '-01-22',
                'komponen_bosp' => 'Pengadaan Modul & Bahan Ajar', 'kategori_belanja' => 'Belanja Barang & Jasa'
            ],
            [
                'tanggal' => $tahun . '-02-10', 'nomor_bukti' => 'BKK-02/BOP/' . $tahun, 'jenis_arus' => 'keluar', 'metode_pembayaran' => 'bank',
                'uraian' => 'Pembayaran Honorarium Tutor Pembelajaran Bulan Januari & Februari',
                'penerima_pembayar' => 'Tim Tutor PKBM (5 Orang)', 'nominal' => 9000000,
                'kena_pajak' => true, 'jenis_pajak' => 'PPh 21', 'nominal_pajak' => 450000, 'ntpn_billing' => 'NTPN-9918237461', 'tanggal_setor_pajak' => $tahun . '-02-12',
                'komponen_bosp' => 'Honorarium Pendidik', 'kategori_belanja' => 'Belanja Pegawai'
            ],
            [
                'tanggal' => $tahun . '-03-05', 'nomor_bukti' => 'BKK-03/BOP/' . $tahun, 'jenis_arus' => 'keluar', 'metode_pembayaran' => 'bank',
                'uraian' => 'Langganan Internet Dedicated 100 Mbps & Listrik Triwulan I',
                'penerima_pembayar' => 'PT Telkom Indonesia & PLN', 'nominal' => 3600000,
                'kena_pajak' => true, 'jenis_pajak' => 'PPN', 'nominal_pajak' => 396000, 'ntpn_billing' => 'NTPN-7738291045', 'tanggal_setor_pajak' => $tahun . '-03-06',
                'komponen_bosp' => 'Langganan Daya & Jasa', 'kategori_belanja' => 'Belanja Barang & Jasa'
            ],
            [
                'tanggal' => $tahun . '-03-25', 'nomor_bukti' => 'BKK-04/BOP/' . $tahun, 'jenis_arus' => 'keluar', 'metode_pembayaran' => 'tunai',
                'uraian' => 'Pengadaan Bahan Praktik Keterampilan Komputer & Media Pembelajaran',
                'penerima_pembayar' => 'Toko Media Komputer Mandiri', 'nominal' => 7850000,
                'kena_pajak' => false, 'nominal_pajak' => 0,
                'komponen_bosp' => 'Pelaksanaan Pembelajaran', 'kategori_belanja' => 'Belanja Barang & Jasa'
            ],
            [
                'tanggal' => $tahun . '-04-15', 'nomor_bukti' => 'BKK-05/BOP/' . $tahun, 'jenis_arus' => 'keluar', 'metode_pembayaran' => 'bank',
                'uraian' => 'Pembayaran Honorarium Tutor Pembelajaran Bulan Maret & April',
                'penerima_pembayar' => 'Tim Tutor PKBM (5 Orang)', 'nominal' => 9000000,
                'kena_pajak' => true, 'jenis_pajak' => 'PPh 21', 'nominal_pajak' => 450000, 'ntpn_billing' => 'NTPN-6628193048', 'tanggal_setor_pajak' => $tahun . '-04-16',
                'komponen_bosp' => 'Honorarium Pendidik', 'kategori_belanja' => 'Belanja Pegawai'
            ],
            [
                'tanggal' => $tahun . '-05-18', 'nomor_bukti' => 'BKK-06/BOP/' . $tahun, 'jenis_arus' => 'keluar', 'metode_pembayaran' => 'bank',
                'uraian' => 'Pelaksanaan Evaluasi Akhir Semester & Ujian Pendidikan Kesetaraan (UPK)',
                'penerima_pembayar' => 'Panitia Evaluasi & Asesmen PKBM', 'nominal' => 6500000,
                'kena_pajak' => true, 'jenis_pajak' => 'PPh 23', 'nominal_pajak' => 130000, 'ntpn_billing' => 'NTPN-5549201837', 'tanggal_setor_pajak' => $tahun . '-05-20',
                'komponen_bosp' => 'Evaluasi Pembelajaran / UPK', 'kategori_belanja' => 'Belanja Barang & Jasa'
            ],
            [
                'tanggal' => $tahun . '-06-10', 'nomor_bukti' => 'BKK-07/BOP/' . $tahun, 'jenis_arus' => 'keluar', 'metode_pembayaran' => 'bank',
                'uraian' => 'Pembayaran Honorarium Tutor Pembelajaran Bulan Mei & Juni',
                'penerima_pembayar' => 'Tim Tutor PKBM (5 Orang)', 'nominal' => 9000000,
                'kena_pajak' => true, 'jenis_pajak' => 'PPh 21', 'nominal_pajak' => 450000, 'ntpn_billing' => 'NTPN-4439201948', 'tanggal_setor_pajak' => $tahun . '-06-12',
                'komponen_bosp' => 'Honorarium Pendidik', 'kategori_belanja' => 'Belanja Pegawai'
            ],
            [
                'tanggal' => $tahun . '-06-25', 'nomor_bukti' => 'BKK-08/BOP/' . $tahun, 'jenis_arus' => 'keluar', 'metode_pembayaran' => 'tunai',
                'uraian' => 'Biaya Administrasi, Penjilidan & Penggandaan Bundel LPJ Tahap I',
                'penerima_pembayar' => 'Percetakan Berkah Usaha', 'nominal' => 5000000,
                'kena_pajak' => false, 'nominal_pajak' => 0,
                'komponen_bosp' => 'Administrasi Kegiatan Satuan', 'kategori_belanja' => 'Belanja Barang & Jasa'
            ],
        ];

        $saldoRunning = 0;
        foreach ($transaksiData as $tData) {
            if ($tData['jenis_arus'] === 'masuk') {
                $saldoRunning += $tData['nominal'];
            } else {
                $saldoRunning -= $tData['nominal'];
            }

            BospTransaksi::firstOrCreate(
                ['bosp_lpj_id' => $lpj->id, 'nomor_bukti' => $tData['nomor_bukti']],
                array_merge($tData, [
                    'bosp_lpj_id'    => $lpj->id,
                    'saldo_berjalan' => $saldoRunning,
                ])
            );
        }

        $lpj->hitungUlangRealisasi();

        // 4. Berkas Legalitas Pendukung Lembaga
        $legalitasList = [
            ['jenis_dokumen' => 'ktp_kepala', 'nama_file' => 'KTP Kepala PKBM Pintar Berbakat', 'nomor_dokumen' => '3171011408750004', 'file_url' => 'bosp/legalitas/ktp_kepala.pdf', 'keterangan' => 'KTP Pimpinan Satuan'],
            ['jenis_dokumen' => 'npwp_lembaga', 'nama_file' => 'NPWP Resmi PKBM Pintar Berbakat', 'nomor_dokumen' => '01.234.567.8-012.000', 'file_url' => 'bosp/legalitas/npwp_lembaga.pdf', 'keterangan' => 'NPWP Badan Hukum'],
            ['jenis_dokumen' => 'rekening_bank', 'nama_file' => 'Rekening Koran Buku Tabungan Bank BOP', 'nomor_dokumen' => '105.23.09876.1', 'file_url' => 'bosp/legalitas/rekening_bop.pdf', 'keterangan' => 'Rekening Bank DKI Penampung BOP'],
            ['jenis_dokumen' => 'akta_pendirian', 'nama_file' => 'Akta Pendirian Yayasan Notaris', 'nomor_dokumen' => 'AHU-0012948.AH.01.07.2021', 'file_url' => 'bosp/legalitas/akta_notaris.pdf', 'keterangan' => 'Akta Notaris & Kemenkumham'],
            ['jenis_dokumen' => 'izin_operasional', 'nama_file' => 'Surat Keputusan Izin Operasional Satuan', 'nomor_dokumen' => '421.9/001/PKBM/2022', 'file_url' => 'bosp/legalitas/izin_operasional.pdf', 'keterangan' => 'SK Dinas Pendidikan'],
            ['jenis_dokumen' => 'surat_domisili', 'nama_file' => 'Surat Keterangan Domisili Lembaga', 'nomor_dokumen' => '503/DOM/JB/2024', 'file_url' => 'bosp/legalitas/surat_domisili.pdf', 'keterangan' => 'SK Domisili Kelurahan Johar Baru'],
        ];

        foreach ($legalitasList as $leg) {
            BospBerkasLegalitas::firstOrCreate(['jenis_dokumen' => $leg['jenis_dokumen']], $leg);
        }

        // 5. Berkas Scan Arsip BOSP Tahunan (Sample Arsip 2026)
        $sampleArsip = [
            [
                'tahun_anggaran'    => $tahun,
                'tahap'             => 'tahunan',
                'kategori_dokumen'  => 'lpj_lengkap_ttd',
                'judul_dokumen'     => 'Scan Bundel Lengkap LPJ BOSP Kesetaraan ' . $tahun . ' Bertandatangan & Cap Basah',
                'nomor_dokumen'     => '421.9/088/PKBM-PB/' . $tahun,
                'tanggal_dokumen'   => $tahun . '-06-30',
                'file_url'          => 'bosp/arsip/' . $tahun . '/scan_lpj_lengkap_' . $tahun . '.pdf',
                'ukuran_file'       => 4194304, // 4 MB
                'tipe_mime'         => 'application/pdf',
                'keterangan'        => 'Dokumen LPJ utuh yang telah dijilid dan disahkan Kepala Sekolah & Bendahara.',
                'status_verifikasi' => 'tersimpan',
            ],
            [
                'tahun_anggaran'    => $tahun,
                'tahap'             => 'tahap_1',
                'kategori_dokumen'  => 'sptjm_materai',
                'judul_dokumen'     => 'Scan SPTJM BOSP Bermaterai Rp10.000 Asli',
                'nomor_dokumen'     => 'SPTJM-BOP/' . $tahun . '/TAHAP-1',
                'tanggal_dokumen'   => $tahun . '-06-30',
                'file_url'          => 'bosp/arsip/' . $tahun . '/scan_sptjm_' . $tahun . '.pdf',
                'ukuran_file'       => 819200, // 800 KB
                'tipe_mime'         => 'application/pdf',
                'keterangan'        => 'SPTJM asli bermaterai 10.000 bertanda tangan Kepala PKBM.',
                'status_verifikasi' => 'tersimpan',
            ],
            [
                'tahun_anggaran'    => $tahun,
                'tahap'             => 'tahap_1',
                'kategori_dokumen'  => 'surat_tanda_terima_dinas',
                'judul_dokumen'     => 'Scan Tanda Terima Penyerahan LPJ ke Suku Dinas Pendidikan',
                'nomor_dokumen'     => 'EKSP/DISDIK/' . $tahun . '/091',
                'tanggal_dokumen'   => $tahun . '-07-05',
                'file_url'          => 'bosp/arsip/' . $tahun . '/scan_tanda_terima_dinas.pdf',
                'ukuran_file'       => 655360,
                'tipe_mime'         => 'application/pdf',
                'keterangan'        => 'Lembar ekspedisi penyerahan LPJ ke Seksi Dikmas Sudin Pendidikan.',
                'status_verifikasi' => 'tersimpan',
            ],
            [
                'tahun_anggaran'    => $tahun,
                'tahap'             => 'tahap_1',
                'kategori_dokumen'  => 'rekening_koran_bank',
                'judul_dokumen'     => 'Scan Rekening Koran Bank DKI Penampung Dana BOSP (Jan - Jun)',
                'nomor_dokumen'     => '105.23.09876.1',
                'tanggal_dokumen'   => $tahun . '-06-30',
                'file_url'          => 'bosp/arsip/' . $tahun . '/scan_rekening_koran_' . $tahun . '.pdf',
                'ukuran_file'       => 1572864,
                'tipe_mime'         => 'application/pdf',
                'keterangan'        => 'Rekening koran cetak resmi dari Bank DKI per 30 Juni ' . $tahun . '.',
                'status_verifikasi' => 'tersimpan',
            ],
            [
                'tahun_anggaran'    => $tahun,
                'tahap'             => 'tahap_1',
                'kategori_dokumen'  => 'bku_buku_pembantu_ttd',
                'judul_dokumen'     => 'Scan BKU, Buku Kas, Buku Bank & Buku Pajak Fisik Bertanda Tangan',
                'nomor_dokumen'     => 'BKU-BOP/' . $tahun . '/01',
                'tanggal_dokumen'   => $tahun . '-06-30',
                'file_url'          => 'bosp/arsip/' . $tahun . '/scan_bku_fisik_' . $tahun . '.pdf',
                'ukuran_file'       => 2097152,
                'tipe_mime'         => 'application/pdf',
                'keterangan'        => 'Buku Kas Umum dan Buku Pembantu yang telah diparaf Bendahara & Kepala Sekolah.',
                'status_verifikasi' => 'tersimpan',
            ],
            [
                'tahun_anggaran'    => $tahun,
                'tahap'             => 'tahap_1',
                'kategori_dokumen'  => 'bukti_setor_pajak_ntpn',
                'judul_dokumen'     => 'Scan Bukti Penerimaan Negara (BPN) / NTPN Pajak PPh & PPN',
                'nomor_dokumen'     => 'NTPN-8829103847-9918237461',
                'tanggal_dokumen'   => $tahun . '-06-20',
                'file_url'          => 'bosp/arsip/' . $tahun . '/scan_bukti_setor_pajak_' . $tahun . '.pdf',
                'ukuran_file'       => 1048576,
                'tipe_mime'         => 'application/pdf',
                'keterangan'        => 'Bukti cetak setoran pajak e-Billing resmi ke Kas Negara.',
                'status_verifikasi' => 'tersimpan',
            ],
            [
                'tahun_anggaran'    => $tahun,
                'tahap'             => 'tahap_1',
                'kategori_dokumen'  => 'bundel_kuitansi_spj',
                'judul_dokumen'     => 'Scan Bundel Kwitansi Bermaterai & Faktur Belanja Toko SPJ',
                'nomor_dokumen'     => 'SPJ-BOP/' . $tahun . '/01-08',
                'tanggal_dokumen'   => $tahun . '-06-25',
                'file_url'          => 'bosp/arsip/' . $tahun . '/scan_bundel_kuitansi_spj_' . $tahun . '.pdf',
                'ukuran_file'       => 5242880,
                'tipe_mime'         => 'application/pdf',
                'keterangan'        => 'Bundel kuitansi toko rekanan, nota belanja buku modul dan bahan ajar kesetaraan.',
                'status_verifikasi' => 'tersimpan',
            ],
            [
                'tahun_anggaran'    => $tahun,
                'tahap'             => 'tahunan',
                'kategori_dokumen'  => 'rkas_berita_acara',
                'judul_dokumen'     => 'Scan RKAS ' . $tahun . ' & Berita Acara Rapat Penetapan Bersama Komite',
                'nomor_dokumen'     => 'BA-RKAS/' . $tahun . '/001',
                'tanggal_dokumen'   => $tahun . '-01-10',
                'file_url'          => 'bosp/arsip/' . $tahun . '/scan_rkas_berita_acara_' . $tahun . '.pdf',
                'ukuran_file'       => 1887436,
                'tipe_mime'         => 'application/pdf',
                'keterangan'        => 'Berita Acara musyawarah penetapan RKAS Tahun ' . $tahun . '.',
                'status_verifikasi' => 'tersimpan',
            ],
        ];

        foreach ($sampleArsip as $arsip) {
            \App\Models\BospArsipTahunan::firstOrCreate(
                ['tahun_anggaran' => $arsip['tahun_anggaran'], 'kategori_dokumen' => $arsip['kategori_dokumen']],
                $arsip
            );
        }
    }
}

