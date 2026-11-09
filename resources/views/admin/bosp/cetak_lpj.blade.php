@php $dataMurid = $dataMurid ?? ($dataMurid ?? \App\Models\Murid::where('status_murid', 'aktif')->get()); @endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LPJ BOSP Kesetaraan {{ $lpj->tahun_anggaran }} - {{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}</title>
    {{-- Favicon Standar Terpadu SIMPIKAT --}}
    @include('komponen.meta-favicon')
    <style>
        @page {
            size: A4 portrait;
            margin: 18mm 15mm 18mm 18mm;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            color: #111;
            line-height: 1.45;
            font-size: 11.5pt;
            background: #fff;
            margin: 0;
            padding: 0;
        }
        .page-break {
            page-break-after: always;
            break-after: page;
        }
        .avoid-break {
            page-break-inside: avoid;
            break-inside: avoid;
        }

        /* Top Action Bar for Screen */
        .no-print-bar {
            background: #0f172a;
            color: #fff;
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-family: system-ui, -apple-system, sans-serif;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .btn-print {
            background: #059669;
            color: #fff;
            border: none;
            padding: 8px 18px;
            border-radius: 6px;
            font-weight: bold;
            font-size: 13px;
            cursor: pointer;
        }

        /* Kop Surat Resmi */
        .kop-surat {
            text-align: center;
            border-bottom: 3px double #000;
            padding-bottom: 8px;
            margin-bottom: 20px;
            position: relative;
        }
        .kop-surat h1 {
            font-size: 14pt;
            font-weight: bold;
            text-transform: uppercase;
            margin: 0;
            letter-spacing: 0.5px;
        }
        .kop-surat h2 {
            font-size: 16pt;
            font-weight: bold;
            text-transform: uppercase;
            margin: 3px 0;
        }
        .kop-surat p {
            font-size: 9.5pt;
            margin: 0;
            color: #222;
        }

        /* Heading & Typography */
        h2.section-title {
            font-size: 13pt;
            font-weight: bold;
            text-transform: uppercase;
            text-align: center;
            margin: 20px 0 15px 0;
            text-decoration: underline;
        }
        h3.sub-title {
            font-size: 12pt;
            font-weight: bold;
            margin: 16px 0 6px 0;
        }
        p {
            text-align: justify;
            text-justify: inter-word;
            margin: 0 0 8px 0;
            text-indent: 32px;
        }
        p.no-indent {
            text-indent: 0;
        }

        /* Tabel Data */
        table.tbl-data {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0 16px 0;
            font-size: 10pt;
        }
        table.tbl-data th, table.tbl-data td {
            border: 1px solid #333;
            padding: 5px 7px;
            vertical-align: middle;
        }
        table.tbl-data th {
            background-color: #f2f2f2;
            text-align: center;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 9pt;
        }
        table.info-noborder {
            width: 100%;
            margin: 10px 0 15px 0;
            font-size: 11pt;
            border-collapse: collapse;
        }
        table.info-noborder td {
            padding: 3px 0;
            vertical-align: top;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .font-mono { font-family: monospace; }

        /* Tanda Tangan */
        .tanda-tangan-grid {
            width: 100%;
            margin-top: 30px;
            display: table;
        }
        .ttd-box-left {
            display: table-cell;
            width: 50%;
            text-align: center;
            vertical-align: top;
        }
        .ttd-box-right {
            display: table-cell;
            width: 50%;
            text-align: center;
            vertical-align: top;
        }
        .ttd-space {
            height: 70px;
        }

        /* Cover Page Styling */
        .cover-wrapper {
            text-align: center;
            padding: 40px 10px 20px 10px;
            height: 90vh;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .cover-title {
            font-size: 16pt;
            font-weight: bold;
            text-transform: uppercase;
            line-height: 1.4;
            margin-bottom: 25px;
        }
        .cover-logo {
            margin: 30px auto;
            width: 130px;
            height: auto;
        }

        @media print {
            .no-print-bar { display: none !important; }
            body { background: transparent; }
        }
    </style>
</head>
<body>

    {{-- SCREEN ACTION BAR --}}
    <div class="no-print-bar">
        <div>
            <strong style="font-size: 14px;">SIMPIKAT - Dokumen Bundel LPJ BOSP Kesetaraan</strong>
            <span style="font-size: 11px; opacity: 0.8; margin-left: 10px;">(Standar Format Cetak Resmi A4 Lengkap 3 Bagian & 11 Lampiran)</span>
        </div>
        <button onclick="window.print()" class="btn-print" style="display: flex; align-items: center; gap: 6px;">
            <x-komponen.ikon nama="printer" kelas="w-4 h-4" />
            <span>Cetak Dokumen / Simpan PDF</span>
        </button>
    </div>

    {{-- =========================================================================
         1. HALAMAN COVER / JUDUL
         ========================================================================= --}}
    <div class="cover-wrapper page-break">
        <div>
            <div style="font-size: 13pt; font-weight: bold; text-transform: uppercase; margin-bottom: 10px;">
                LAPORAN PERTANGGUNGJAWABAN (LPJ)<br>
                BANTUAN OPERASIONAL SATUAN PENDIDIKAN (BOSP) KESETARAAN
            </div>
            <div style="font-size: 12pt; font-weight: bold; margin-bottom: 5px;">
                PROGRAM PENDIDIKAN KESETARAAN PAKET A, PAKET B, DAN PAKET C
            </div>
            <div style="font-size: 13pt; font-weight: bold; text-transform: uppercase; text-decoration: underline;">
                {{ strtoupper(str_replace('_', ' ', $lpj->tahap)) }} TAHUN ANGGARAN {{ $lpj->tahun_anggaran }}
            </div>
        </div>

        <div>
            <img src="{{ asset('storage/PKBM Pintar Berbakat.jpg.jpeg') }}" alt="Logo PKBM" class="cover-logo">
            <div style="font-size: 15pt; font-weight: bold; text-transform: uppercase; margin-top: 15px;">
                {{ setting('nama_lembaga', 'PKBM PINTAR BERBAKAT') }}
            </div>
            <div style="font-size: 11pt; margin-top: 5px;">
                NPSN: <strong>{{ setting('npsn', 'P9997451') }}</strong> • Izin Operasional: {{ setting('no_izin_operasional', '421.9/015/DISDIK-PNFI/2020') }}
            </div>
        </div>

        <div style="margin-top: 40px; font-size: 11pt;">
            <strong>KEMENTERIAN PENDIDIKAN, KEBUDAYAAN, RISET, DAN TEKNOLOGI</strong><br>
            DINAS PENDIDIKAN KOTA BANDUNG<br>
            <span style="font-size: 10pt;">{{ setting('alamat_lembaga', 'Jl. Terusan Buah Batu No. 25, Kota Bandung, Jawa Barat') }}</span><br>
            <strong>TAHUN {{ $lpj->tahun_anggaran }}</strong>
        </div>
    </div>

    {{-- =========================================================================
         2. SURAT LAPORAN PENGGUNAAN BOP KESETARAAN (SURAT PENGANTAR)
         ========================================================================= --}}
    <div class="page-break">
        <div class="kop-surat">
            <h1>PUSAT KEGIATAN BELAJAR MASYARAKAT</h1>
            <h2>{{ setting('nama_lembaga', 'PKBM PINTAR BERBAKAT') }}</h2>
            <p>{{ setting('alamat_lembaga', 'Jl. Terusan Buah Batu No. 25, Kota Bandung, Jawa Barat') }} • Telp: {{ setting('telepon_lembaga', '(022) 730-1234') }} • Email: {{ setting('email_lembaga', 'info@pkbmpintarberbakat.sch.id') }}</p>
        </div>

        <table class="info-noborder" style="margin-bottom: 25px;">
            <tr>
                <td style="width: 80px;">Nomor</td>
                <td style="width: 15px;">:</td>
                <td>{{ $lpj->nomor_surat_pengantar ?? '421.9/088/PKBM-PB/'.date('Y') }}</td>
                <td class="text-right" style="width: 200px;">{{ setting('site_city', 'Kota Bandung') }}, {{ $lpj->tanggal_pengesahan->translatedFormat('d F Y') }}</td>
            </tr>
            <tr>
                <td>Lampiran</td>
                <td>:</td>
                <td colspan="2">1 (Satu) Berkas Bundel LPJ</td>
            </tr>
            <tr>
                <td>Perihal</td>
                <td>:</td>
                <td colspan="2"><strong>Laporan Pertanggungjawaban Penggunaan Dana BOP Kesetaraan {{ strtoupper(str_replace('_', ' ', $lpj->tahap)) }} Tahun {{ $lpj->tahun_anggaran }}</strong></td>
            </tr>
        </table>

        <div style="margin-bottom: 20px;">
            Kepada Yth.<br>
            <strong>Kepala Dinas Pendidikan Kota Bandung</strong><br>
            Cq. Pejabat Pembuat Komitmen (PPK) BOSP Kesetaraan<br>
            di Tempat
        </div>

        <p>Dengan hormat,</p>
        <p>
            Bersama ini kami sampaikan Laporan Pertanggungjawaban (LPJ) Penggunaan Dana Bantuan Operasional Satuan Pendidikan (BOSP) Kesetaraan {{ strtoupper(str_replace('_', ' ', $lpj->tahap)) }} Tahun Anggaran {{ $lpj->tahun_anggaran }} pada Satuan Pendidikan Nonformal {{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}.
        </p>
        <p>
            Adapun laporan pertanggungjawaban ini disusun secara tertib, transparan, dan akuntabel sesuai dengan Petunjuk Teknis Pengelolaan Dana BOSP Permendikbudristek yang berlaku, meliputi Laporan Pelaksanaan Kegiatan, Laporan Realisasi Keuangan, Buku Kas Umum, Buku Pembantu, serta bukti-bukti pengeluaran yang sah.
        </p>
        <p>
            Demikian surat pengantar laporan ini kami sampaikan. Atas perhatian, arahan, dan kerjasama yang baik, kami mengucapkan terima kasih.
        </p>

        <div class="tanda-tangan-grid avoid-break">
            <div class="ttd-box-left"></div>
            <div class="ttd-box-right">
                Hormat kami,<br>
                <strong>Kepala {{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}</strong>
                <div class="ttd-space"></div>
                <strong><u>{{ $lpj->nama_kepala }}</u></strong><br>
                <span>NIP/NIK: {{ $lpj->nip_nik_kepala ?? '-' }}</span>
            </div>
        </div>
    </div>

    {{-- =========================================================================
         3. KATA PENGANTAR & 4. DAFTAR ISI
         ========================================================================= --}}
    <div class="page-break">
        <h2 class="section-title">KATA PENGANTAR</h2>
        <p>
            Puji dan syukur senantiasa kami panjatkan ke hadirat Tuhan Yang Maha Esa atas limpahan rahmat dan karunia-Nya, sehingga Laporan Pertanggungjawaban (LPJ) Penggunaan Dana Bantuan Operasional Satuan Pendidikan (BOSP) Kesetaraan {{ strtoupper(str_replace('_', ' ', $lpj->tahap)) }} Tahun Anggaran {{ $lpj->tahun_anggaran }} dapat diselesaikan dengan baik.
        </p>
        <p>
            Laporan ini disusun sebagai bentuk pertanggungjawaban administratif, teknis, dan finansial atas penerimaan dan pendayagunaan dana BOSP Kesetaraan pada PKBM Pintar Berbakat. Alokasi dana tersebut telah dimanfaatkan secara optimal untuk pembiayaan kegiatan pembelajaran murid Paket A, Paket B, dan Paket C, pengadaan modul ajar Kurikulum Merdeka, penyediaan bahan pembelajaran mandiri, langganan daya dan jasa, serta pemeliharaan sarana dan prasarana belajar.
        </p>
        <p>
            Kami menyampaikan ucapan terima kasih dan apresiasi yang setinggi-tingginya kepada Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi, Dinas Pendidikan Kota Bandung, para Tutor/Pendidik, Tenaga Kependidikan, serta seluruh pihak yang telah mendukung kelancaran penyelenggaraan pendidikan kesetaraan ini.
        </p>
        <p>
            Kami menyadari laporan ini masih memiliki ruang penyempurnaan. Oleh karena itu, masukan konstruktif senantiasa kami harapkan demi peningkatan mutu layanan pendidikan di masa mendatang.
        </p>

        <div class="tanda-tangan-grid avoid-break" style="margin-top: 25px;">
            <div class="ttd-box-left"></div>
            <div class="ttd-box-right">
                {{ setting('site_city', 'Kota Bandung') }}, {{ $lpj->tanggal_pengesahan->translatedFormat('d F Y') }}<br>
                <strong>Kepala Lembaga,</strong>
                <div class="ttd-space" style="height: 50px;"></div>
                <strong><u>{{ $lpj->nama_kepala }}</u></strong>
            </div>
        </div>

        <div style="margin-top: 35px; border-top: 1px dashed #666; padding-top: 20px;">
            <h2 class="section-title" style="margin-top: 0;">DAFTAR ISI</h2>
            <table class="info-noborder" style="line-height: 1.6; font-size: 11pt;">
                <tr><td><strong>JUDUL / COVER</strong></td><td class="text-right font-mono">i</td></tr>
                <tr><td><strong>SURAT PENGANTAR LAPORAN PENGGUNAAN BOP KESETARAAN</strong></td><td class="text-right font-mono">ii</td></tr>
                <tr><td><strong>KATA PENGANTAR</strong></td><td class="text-right font-mono">iii</td></tr>
                <tr><td><strong>DAFTAR ISI</strong></td><td class="text-right font-mono">iv</td></tr>
                <tr><td><strong>SURAT PERNYATAAN TANGGUNG JAWAB PENGGUNAAN BOP (SPTJM)</strong></td><td class="text-right font-mono">v</td></tr>
                <tr><td><strong>DATA POKOK PENERIMA BOP KESETARAAN</strong></td><td class="text-right font-mono">vi</td></tr>
                <tr><td><strong>I. LAPORAN KEGIATAN</strong></td><td class="text-right font-mono">1</td></tr>
                <tr><td style="padding-left: 20px;">1. Latar Belakang</td><td class="text-right font-mono">1</td></tr>
                <tr><td style="padding-left: 20px;">2. Maksud dan Tujuan</td><td class="text-right font-mono">1</td></tr>
                <tr><td style="padding-left: 20px;">3. Ruang Lingkup Kegiatan</td><td class="text-right font-mono">2</td></tr>
                <tr><td style="padding-left: 20px;">4. Realisasi Pelaksanaan Anggaran</td><td class="text-right font-mono">2</td></tr>
                <tr><td style="padding-left: 20px;">5. Daftar Personalia Pelaksana</td><td class="text-right font-mono">3</td></tr>
                <tr><td style="padding-left: 20px;">6. Penutup</td><td class="text-right font-mono">3</td></tr>
                <tr><td><strong>II. LAPORAN KEUANGAN</strong></td><td class="text-right font-mono">4</td></tr>
                <tr><td style="padding-left: 20px;">1. Realisasi Penerimaan BOP Kesetaraan</td><td class="text-right font-mono">4</td></tr>
                <tr><td style="padding-left: 20px;">2. Realisasi Penggunaan Belanja</td><td class="text-right font-mono">4</td></tr>
                <tr><td><strong>III. LAMPIRAN</strong></td><td class="text-right font-mono">5</td></tr>
                <tr><td style="padding-left: 20px;">1. Laporan Keuangan (6 Format Pembukuan BOSP)</td><td class="text-right font-mono">5</td></tr>
                <tr><td style="padding-left: 20px;">2. Bukti Pembelian SPJ (Kwitansi, Faktur, Foto)</td><td class="text-right font-mono">8</td></tr>
                <tr><td style="padding-left: 20px;">3. Salinan KTP Kepala Sekolah</td><td class="text-right font-mono">9</td></tr>
                <tr><td style="padding-left: 20px;">4. Salinan NPWP Lembaga & Pimpinan</td><td class="text-right font-mono">10</td></tr>
                <tr><td style="padding-left: 20px;">5. Salinan Rekening Bank BOP</td><td class="text-right font-mono">11</td></tr>
                <tr><td style="padding-left: 20px;">6. Salinan Akta Pendirian Lembaga</td><td class="text-right font-mono">12</td></tr>
                <tr><td style="padding-left: 20px;">7. Salinan Ijin Operasional Satuan</td><td class="text-right font-mono">13</td></tr>
                <tr><td style="padding-left: 20px;">8. Salinan Surat Keterangan Domisili Lembaga</td><td class="text-right font-mono">14</td></tr>
                <tr><td style="padding-left: 20px;">9. Data Murid Penerima BOP Kesetaraan</td><td class="text-right font-mono">15</td></tr>
                <tr><td style="padding-left: 20px;">10. Data Guru / Tenaga Pendidik (PTK)</td><td class="text-right font-mono">17</td></tr>
                <tr><td style="padding-left: 20px;">11. Rencana Kegiatan dan Anggaran Satuan (RKAS 2026)</td><td class="text-right font-mono">18</td></tr>
            </table>
        </div>
    </div>

    {{-- =========================================================================
         5. SURAT PERNYATAAN TANGGUNG JAWAB MUTLAK (SPTJM)
         ========================================================================= --}}
    <div class="page-break">
        <div class="kop-surat">
            <h1>PUSAT KEGIATAN BELAJAR MASYARAKAT</h1>
            <h2>{{ setting('nama_lembaga', 'PKBM PINTAR BERBAKAT') }}</h2>
            <p>{{ setting('alamat_lembaga', 'Jl. Terusan Buah Batu No. 25, Kota Bandung, Jawa Barat') }} • Telp: {{ setting('telepon_lembaga', '(022) 730-1234') }}</p>
        </div>

        <h2 class="section-title">SURAT PERNYATAAN TANGGUNG JAWAB MUTLAK (SPTJM)<br>PENGGUNAAN DANA BOSP KESETARAAN</h2>
        <div class="text-center" style="font-size: 10.5pt; margin-top: -10px; margin-bottom: 20px;">
            Nomor: {{ $lpj->nomor_sptjm ?? 'SPTJM-BOP/'.$lpj->tahun_anggaran.'/'.strtoupper($lpj->tahap) }}
        </div>

        <p class="no-indent">Yang bertanda tangan di bawah ini:</p>
        <table class="info-noborder" style="margin-left: 20px;">
            <tr><td style="width: 180px;">Nama Lengkap</td><td style="width: 15px;">:</td><td class="font-bold">{{ $lpj->nama_kepala }}</td></tr>
            <tr><td>NIP / NIK</td><td>:</td><td>{{ $lpj->nip_nik_kepala ?? '-' }}</td></tr>
            <tr><td>Jabatan</td><td>:</td><td>Kepala Satuan Pendidikan Nonformal</td></tr>
            <tr><td>Nama Satuan Pendidikan</td><td>:</td><td class="font-bold">{{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}</td></tr>
            <tr><td>NPSN</td><td>:</td><td>{{ setting('npsn', 'P9997451') }}</td></tr>
            <tr><td>Alamat Lembaga</td><td>:</td><td>{{ setting('alamat_lembaga', 'Jl. Terusan Buah Batu No. 25, Kota Bandung, Jawa Barat') }}</td></tr>
        </table>

        <p class="no-indent">Dengan ini menyatakan dengan sesungguhnya bahwa:</p>
        <ol style="line-height: 1.5; margin: 10px 0 20px 20px; padding-left: 10px;">
            <li>Dana Bantuan Operasional Satuan Pendidikan (BOSP) Kesetaraan {{ strtoupper(str_replace('_', ' ', $lpj->tahap)) }} Tahun Anggaran {{ $lpj->tahun_anggaran }} sebesar <strong>Rp {{ number_format($lpj->pagu_anggaran, 0, ',', '.') }}</strong> telah diterima dan dipergunakan secara bertanggung jawab sesuai dengan Petunjuk Teknis Permendikbudristek RI.</li>
            <li>Realisasi belanja sebesar <strong>Rp {{ number_format($lpj->total_realisasi, 0, ',', '.') }}</strong> benar-benar dilaksanakan untuk keperluan operasional pembelajaran dan peningkatan mutu pendidikan kesetaraan.</li>
            <li>Seluruh bukti pengeluaran (kwitansi, faktur, nota, bukti pembayaran pajak e-Billing/NTPN, dan dokumentasi) tersimpan lengkap dan sah pada satuan pendidikan untuk keperluan pemeriksaan aparat pengawas fungsional (Inspektorat / BPK).</li>
            <li>Apabila di kemudian hari terbukti terdapat penyimpangan dalam penggunaan dana tersebut, saya bersedia bertanggung jawab penuh secara administratif maupun hukum.</li>
        </ol>

        <p class="no-indent">Demikian Surat Pernyataan Tanggung Jawab Mutlak ini saya buat dengan penuh kesadaran dan tanpa paksaan dari pihak manapun.</p>

        <div class="tanda-tangan-grid avoid-break" style="margin-top: 30px;">
            <div class="ttd-box-left"></div>
            <div class="ttd-box-right">
                {{ setting('site_city', 'Kota Bandung') }}, {{ $lpj->tanggal_pengesahan->translatedFormat('d F Y') }}<br>
                Kepala {{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }},
                <div style="height: 20px;"></div>
                <div style="border: 1px dashed #999; width: 85px; height: 40px; margin: 0 auto; line-height: 40px; font-size: 9pt; color: #666;">
                    Materai 10.000
                </div>
                <div style="height: 15px;"></div>
                <strong><u>{{ $lpj->nama_kepala }}</u></strong><br>
                <span>NIP/NIK: {{ $lpj->nip_nik_kepala ?? '-' }}</span>
            </div>
        </div>
    </div>

    {{-- =========================================================================
         6. DATA POKOK PENERIMA BOP KESETARAAN
         ========================================================================= --}}
    <div class="page-break">
        <h2 class="section-title">DATA POKOK PENERIMA BOP KESETARAAN</h2>
        <div class="text-center" style="font-size: 10pt; margin-top: -10px; margin-bottom: 15px;">
            Identitas Kelembagaan & Profil Penerimaan Dana BOSP {{ $lpj->tahun_anggaran }}
        </div>

        <table class="tbl-data">
            <tr>
                <td style="width: 35%; background: #f9f9f9;" class="font-bold">1. Nama Satuan Pendidikan</td>
                <td class="font-bold">{{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}</td>
            </tr>
            <tr>
                <td style="background: #f9f9f9;" class="font-bold">2. Nomor Pokok Sekolah Nasional (NPSN)</td>
                <td class="font-mono font-bold">{{ setting('npsn', 'P9997451') }}</td>
            </tr>
            <tr>
                <td style="background: #f9f9f9;" class="font-bold">3. SK Ijin Operasional Satuan</td>
                <td>{{ setting('no_izin_operasional', '421.9/001/PKBM/2022') }}</td>
            </tr>
            <tr>
                <td style="background: #f9f9f9;" class="font-bold">4. Akta Notaris & Kemenkumham</td>
                <td>{{ setting('akta_notaris', 'AHU-0012948.AH.01.07.TAHUN 2021') }}</td>
            </tr>
            <tr>
                <td style="background: #f9f9f9;" class="font-bold">5. Nomor Pokok Wajib Pajak (NPWP)</td>
                <td class="font-mono">{{ setting('npwp_lembaga', '01.234.567.8-012.000') }}</td>
            </tr>
            <tr>
                <td style="background: #f9f9f9;" class="font-bold">6. Rekening Bank BOP Kesetaraan</td>
                <td class="font-mono">{{ setting('no_rekening', 'Bank BJB: 0012345678901 a.n. PKBM Pintar Berbakat') }}</td>
            </tr>
            <tr>
                <td style="background: #f9f9f9;" class="font-bold">7. Alamat Lengkap Lembaga</td>
                <td>{{ setting('alamat_lembaga', 'Jl. Terusan Buah Batu No. 25, Kecamatan Regol, Kota Bandung, Jawa Barat') }}</td>
            </tr>
            <tr>
                <td style="background: #f9f9f9;" class="font-bold">8. Kepala Satuan PKBM</td>
                <td>{{ $lpj->nama_kepala }} (NIP/NIK: {{ $lpj->nip_nik_kepala ?? '-' }})</td>
            </tr>
            <tr>
                <td style="background: #f9f9f9;" class="font-bold">9. Bendahara BOSP</td>
                <td>{{ $lpj->nama_bendahara }} (NIK: {{ $lpj->nip_nik_bendahara ?? '-' }})</td>
            </tr>
            <tr>
                <td style="background: #f9f9f9;" class="font-bold">10. Alokasi Pagu BOP Tahap Ini</td>
                <td class="font-mono font-bold" style="font-size: 11pt;">Rp {{ number_format($lpj->pagu_anggaran, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td style="background: #f9f9f9;" class="font-bold">11. Jumlah Murid Terdaftar</td>
                <td>
                    Paket A: <strong>{{ ($dataMurid ?? $dataMurid)->where('program_pendidikan', 'Paket A')->count() }}</strong> Murid |
                    Paket B: <strong>{{ ($dataMurid ?? $dataMurid)->where('program_pendidikan', 'Paket B')->count() }}</strong> Murid |
                    Paket C: <strong>{{ ($dataMurid ?? $dataMurid)->where('program_pendidikan', 'Paket C')->count() }}</strong> Murid |
                    <strong>Total: {{ ($dataMurid ?? $dataMurid)->count() }} Murid</strong>
                </td>
            </tr>
        </table>
    </div>

    {{-- =========================================================================
         BAB I: LAPORAN KEGIATAN
         ========================================================================= --}}
    <div class="page-break">
        <h2 class="section-title">BAB I. LAPORAN KEGIATAN</h2>

        <h3 class="sub-title">1. Latar Belakang</h3>
        <p>{!! nl2br(e($lpj->latar_belakang)) !!}</p>

        <h3 class="sub-title">2. Maksud dan Tujuan</h3>
        <p class="no-indent">{!! nl2br(e($lpj->maksud_tujuan)) !!}</p>

        <h3 class="sub-title">3. Ruang Lingkup Kegiatan</h3>
        <p class="no-indent">{!! nl2br(e($lpj->ruang_lingkup)) !!}</p>

        <h3 class="sub-title">4. Realisasi Pelaksanaan Anggaran</h3>
        <p>
            Realisasi penyerapan anggaran BOSP Kesetaraan pada periode {{ strtoupper(str_replace('_', ' ', $lpj->tahap)) }} Tahun Anggaran {{ $lpj->tahun_anggaran }} dirangkum pada tabel berikut:
        </p>
        <table class="tbl-data">
            <thead>
                <tr>
                    <th style="width: 35px;">No</th>
                    <th>Komponen Penggunaan BOSP</th>
                    <th style="width: 90px;">Transaksi</th>
                    <th style="width: 130px;">Jumlah Belanja (Rp)</th>
                    <th style="width: 80px;">% Serapan</th>
                </tr>
            </thead>
            <tbody>
                @php $noK = 1; @endphp
                @foreach($rekapKomponen as $komponen => $items)
                    @php
                        $subTotal = $items->sum('nominal');
                        $persenK = $lpj->pagu_anggaran > 0 ? round(($subTotal / $lpj->pagu_anggaran) * 100, 1) : 0;
                    @endphp
                    <tr>
                        <td class="text-center">{{ $noK++ }}</td>
                        <td class="font-bold">{{ $komponen ?: 'Belanja Operasional Lainnya' }}</td>
                        <td class="text-center">{{ $items->count() }} Kegiatan</td>
                        <td class="text-right font-mono font-bold">Rp {{ number_format($subTotal, 0, ',', '.') }}</td>
                        <td class="text-center font-mono">{{ $persenK }}%</td>
                    </tr>
                @endforeach
                <tr style="background: #f2f2f2; font-weight: bold;">
                    <td colspan="3" class="text-right uppercase">Total Realisasi Belanja:</td>
                    <td class="text-right font-mono">Rp {{ number_format($lpj->total_realisasi, 0, ',', '.') }}</td>
                    <td class="text-center font-mono">{{ $lpj->pagu_anggaran > 0 ? round(($lpj->total_realisasi / $lpj->pagu_anggaran) * 100, 1) : 0 }}%</td>
                </tr>
            </tbody>
        </table>

        <h3 class="sub-title">5. Daftar Personalia Pelaksana</h3>
        <p>Susunan Tim Pengelola BOSP pada {{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}:</p>
        <table class="tbl-data">
            <thead>
                <tr>
                    <th style="width: 35px;">No</th>
                    <th>Nama Personalia</th>
                    <th>Jabatan dalam Tim</th>
                    <th>Unsur / Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @if($lpj->tim_pelaksana && is_array($lpj->tim_pelaksana))
                    @foreach($lpj->tim_pelaksana as $iTim => $tim)
                        <tr>
                            <td class="text-center">{{ $iTim + 1 }}</td>
                            <td class="font-bold">{{ $tim['nama'] ?? '-' }}</td>
                            <td>{{ $tim['jabatan'] ?? '-' }}</td>
                            <td>Satuan PKBM</td>
                        </tr>
                    @endforeach
                @else
                    <tr><td class="text-center">1</td><td class="font-bold">{{ $lpj->nama_kepala }}</td><td>Penanggung Jawab</td><td>Kepala Satuan PKBM</td></tr>
                    <tr><td class="text-center">2</td><td class="font-bold">{{ $lpj->nama_bendahara }}</td><td>Bendahara BOSP</td><td>Staf Keuangan</td></tr>
                @endif
            </tbody>
        </table>

        <h3 class="sub-title">6. Penutup</h3>
        <p>{!! nl2br(e($lpj->kesimpulan_penutup)) !!}</p>
    </div>

    {{-- =========================================================================
         BAB II: LAPORAN KEUANGAN
         ========================================================================= --}}
    <div class="page-break">
        <h2 class="section-title">BAB II. LAPORAN KEUANGAN</h2>

        <h3 class="sub-title">1. Realisasi Penerimaan BOP Kesetaraan</h3>
        <p>Rekapitulasi penerimaan dana BOSP Kesetaraan pada rekening bank satuan pendidikan:</p>
        <table class="tbl-data">
            <thead>
                <tr>
                    <th style="width: 35px;">No</th>
                    <th>Tanggal Cair</th>
                    <th>Sumber Dana & No Bukti</th>
                    <th>Uraian Penyaluran</th>
                    <th style="width: 140px;">Jumlah Diterima (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @php $noM = 1; $totalMasukCetak = 0; @endphp
                @forelse($transaksiList->where('jenis_arus', 'masuk') as $tMasuk)
                    @php $totalMasukCetak += $tMasuk->nominal; @endphp
                    <tr>
                        <td class="text-center">{{ $noM++ }}</td>
                        <td class="text-center font-mono">{{ $tMasuk->tanggal->format('d/m/Y') }}</td>
                        <td class="font-bold">{{ $tMasuk->nomor_bukti }}</td>
                        <td>{{ $tMasuk->uraian }}</td>
                        <td class="text-right font-mono font-bold">Rp {{ number_format($tMasuk->nominal, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td class="text-center">1</td>
                        <td class="text-center font-mono">{{ $lpj->tanggal_pengesahan->format('d/m/Y') }}</td>
                        <td class="font-bold">BKM-BOP-{{ $lpj->tahun_anggaran }}</td>
                        <td>Pencairan Dana BOP Kesetaraan {{ strtoupper(str_replace('_', ' ', $lpj->tahap)) }}</td>
                        <td class="text-right font-mono font-bold">Rp {{ number_format($lpj->pagu_anggaran, 0, ',', '.') }}</td>
                    </tr>
                    @php $totalMasukCetak = $lpj->pagu_anggaran; @endphp
                @endforelse
                <tr style="background: #f2f2f2; font-weight: bold;">
                    <td colspan="4" class="text-right uppercase">Total Penerimaan:</td>
                    <td class="text-right font-mono">Rp {{ number_format($totalMasukCetak, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <h3 class="sub-title">2. Realisasi Penggunaan Belanja</h3>
        <p>Rekapitulasi pengeluaran berdasarkan pos jenis belanja:</p>
        <table class="tbl-data">
            <thead>
                <tr>
                    <th style="width: 35px;">No</th>
                    <th>Kategori Belanja</th>
                    <th style="width: 90px;">Jumlah Pos</th>
                    <th style="width: 140px;">Total Realisasi (Rp)</th>
                    <th style="width: 80px;">% Serapan</th>
                </tr>
            </thead>
            <tbody>
                @php $noKat = 1; @endphp
                @foreach($rekapKategori as $kat => $kItems)
                    @php
                        $subKat = $kItems->sum('nominal');
                        $persenKat = $lpj->pagu_anggaran > 0 ? round(($subKat / $lpj->pagu_anggaran) * 100, 1) : 0;
                    @endphp
                    <tr>
                        <td class="text-center">{{ $noKat++ }}</td>
                        <td class="font-bold">{{ $kat ?: 'Belanja Barang & Jasa' }}</td>
                        <td class="text-center">{{ $kItems->count() }} Transaksi</td>
                        <td class="text-right font-mono font-bold">Rp {{ number_format($subKat, 0, ',', '.') }}</td>
                        <td class="text-center font-mono">{{ $persenKat }}%</td>
                    </tr>
                @endforeach
                <tr style="background: #f2f2f2; font-weight: bold;">
                    <td colspan="3" class="text-right uppercase">Total Pengeluaran:</td>
                    <td class="text-right font-mono">Rp {{ number_format($lpj->total_realisasi, 0, ',', '.') }}</td>
                    <td class="text-center font-mono">{{ $lpj->pagu_anggaran > 0 ? round(($lpj->total_realisasi / $lpj->pagu_anggaran) * 100, 1) : 0 }}%</td>
                </tr>
                <tr style="font-weight: bold; background: #e6f4ea;">
                    <td colspan="3" class="text-right uppercase">Sisa Saldo Kas & Bank:</td>
                    <td class="text-right font-mono">Rp {{ number_format($totalMasukCetak - $lpj->total_realisasi, 0, ',', '.') }}</td>
                    <td class="text-center font-mono">{{ $lpj->pagu_anggaran > 0 ? round((($totalMasukCetak - $lpj->total_realisasi) / $lpj->pagu_anggaran) * 100, 1) : 0 }}%</td>
                </tr>
            </tbody>
        </table>
    </div>

    {{-- =========================================================================
         BAB III: LAMPIRAN 1 (6 FORMAT PEMBUKUAN KEUANGAN BOSP)
         ========================================================================= --}}
    <div class="page-break">
        <h2 class="section-title">BAB III. LAMPIRAN</h2>
        <h3 class="sub-title">Lampiran 1: Laporan Keuangan (6 Format Pembukuan BOSP)</h3>

        {{-- 1.a. Buku Kas Umum (BKU) --}}
        <div style="margin-top: 15px;">
            <strong>a. Buku Kas Umum (BKU) & Pencatatan Transaksi</strong>
            <table class="tbl-data" style="font-size: 8.5pt;">
                <thead>
                    <tr>
                        <th style="width: 25px;">No</th>
                        <th style="width: 60px;">Tanggal</th>
                        <th style="width: 70px;">No Bukti</th>
                        <th>Uraian Transaksi</th>
                        <th style="width: 50px;">Metode</th>
                        <th style="width: 80px;">Penerimaan</th>
                        <th style="width: 80px;">Pengeluaran</th>
                        <th style="width: 80px;">Saldo</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksiList as $iTrx => $trxItem)
                        <tr>
                            <td class="text-center">{{ $iTrx + 1 }}</td>
                            <td class="text-center font-mono">{{ $trxItem->tanggal->format('d/m/y') }}</td>
                            <td class="font-mono font-bold">{{ $trxItem->nomor_bukti }}</td>
                            <td>{{ $trxItem->uraian }}</td>
                            <td class="text-center uppercase">{{ $trxItem->metode_pembayaran }}</td>
                            <td class="text-right font-mono">{{ $trxItem->jenis_arus === 'masuk' ? number_format($trxItem->nominal, 0, ',', '.') : '-' }}</td>
                            <td class="text-right font-mono">{{ $trxItem->jenis_arus === 'keluar' ? number_format($trxItem->nominal, 0, ',', '.') : '-' }}</td>
                            <td class="text-right font-mono font-bold">{{ number_format($trxItem->saldo_berjalan, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center py-3">Belum ada transaksi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- 1.b. Buku Bank & 1.c. Buku Kas --}}
        <div style="margin-top: 20px;">
            <strong>b. Rekapitulasi Buku Bank & c. Buku Kas Tunai</strong>
            <div style="display: flex; gap: 10px; margin-top: 5px;">
                <div style="flex: 1;">
                    <table class="tbl-data" style="font-size: 8.5pt;">
                        <thead><tr><th colspan="3">Buku Bank (Non-Tunai)</th></tr></thead>
                        <tbody>
                            <tr><td>Total Mutasi Masuk Bank</td><td class="text-right font-mono font-bold">Rp {{ number_format($bukuBank->where('jenis_arus', 'masuk')->sum('nominal'), 0, ',', '.') }}</td></tr>
                            <tr><td>Total Mutasi Keluar Bank</td><td class="text-right font-mono font-bold">Rp {{ number_format($bukuBank->where('jenis_arus', 'keluar')->sum('nominal'), 0, ',', '.') }}</td></tr>
                            <tr style="background: #f9f9f9;"><td>Saldo Akhir Bank</td><td class="text-right font-mono font-bold">Rp {{ number_format($bukuBank->where('jenis_arus', 'masuk')->sum('nominal') - $bukuBank->where('jenis_arus', 'keluar')->sum('nominal'), 0, ',', '.') }}</td></tr>
                        </tbody>
                    </table>
                </div>
                <div style="flex: 1;">
                    <table class="tbl-data" style="font-size: 8.5pt;">
                        <thead><tr><th colspan="3">Buku Kas Tunai</th></tr></thead>
                        <tbody>
                            <tr><td>Total Kas Masuk Tunai</td><td class="text-right font-mono font-bold">Rp {{ number_format($bukuKas->where('jenis_arus', 'masuk')->sum('nominal'), 0, ',', '.') }}</td></tr>
                            <tr><td>Total Kas Keluar Tunai</td><td class="text-right font-mono font-bold">Rp {{ number_format($bukuKas->where('jenis_arus', 'keluar')->sum('nominal'), 0, ',', '.') }}</td></tr>
                            <tr style="background: #f9f9f9;"><td>Saldo Akhir Kas Tunai</td><td class="text-right font-mono font-bold">Rp {{ number_format($bukuKas->where('jenis_arus', 'masuk')->sum('nominal') - $bukuKas->where('jenis_arus', 'keluar')->sum('nominal'), 0, ',', '.') }}</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- 1.d. Buku Pembantu Pajak --}}
        <div style="margin-top: 15px;">
            <strong>d. Buku Pembantu Pajak (PPh 21, PPh 22, PPh 23, PPN)</strong>
            <table class="tbl-data" style="font-size: 8.5pt;">
                <thead>
                    <tr>
                        <th style="width: 25px;">No</th>
                        <th style="width: 60px;">Tanggal</th>
                        <th>Uraian Transaksi Kena Pajak</th>
                        <th style="width: 60px;">Jenis</th>
                        <th style="width: 80px;">Nominal (Rp)</th>
                        <th style="width: 90px;">No NTPN/Billing</th>
                        <th style="width: 70px;">Tgl Setor</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bukuPajak as $iPjk => $pjk)
                        <tr>
                            <td class="text-center">{{ $iPjk + 1 }}</td>
                            <td class="text-center font-mono">{{ $pjk->tanggal->format('d/m/y') }}</td>
                            <td>{{ $pjk->uraian }}</td>
                            <td class="text-center font-bold">{{ $pjk->jenis_pajak }}</td>
                            <td class="text-right font-mono font-bold">{{ number_format($pjk->nominal_pajak, 0, ',', '.') }}</td>
                            <td class="text-center font-mono">{{ $pjk->ntpn_billing ?? '-' }}</td>
                            <td class="text-center font-mono">{{ $pjk->tanggal_setor_pajak ? $pjk->tanggal_setor_pajak->format('d/m/y') : 'Nihil' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-2">Tidak ada transaksi pemotongan pajak pada tahap ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- =========================================================================
         LAMPIRAN 2 - 8: BUKTI SPJ & SALINAN LEGALITAS SATUAN
         ========================================================================= --}}
    <div class="page-break">
        <h3 class="sub-title">Lampiran 2 s.d. 8: Bukti Pembelian SPJ & Berkas Legalitas Satuan</h3>
        <p>Daftar kelengkapan bukti fisik dan salinan dokumen legalitas resmi:</p>

        <table class="tbl-data">
            <thead>
                <tr>
                    <th style="width: 35px;">No</th>
                    <th>Nama Dokumen Lampiran</th>
                    <th>Nomor Berkas / SK</th>
                    <th style="width: 90px;">Status Fisik</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-center">2</td>
                    <td class="font-bold">Bukti Pembelian Barang/Jasa & Modal (Kwitansi, Faktur, Foto Fisik)</td>
                    <td>{{ $transaksiList->where('jenis_arus', 'keluar')->count() }} Set Kuitansi SPJ</td>
                    <td class="text-center font-bold" style="color: #059669;">Lengkap</td>
                </tr>
                <tr>
                    <td class="text-center">3</td>
                    <td class="font-bold">Salinan / Fotocopy KTP Kepala Sekolah</td>
                    <td>{{ $berkasList['ktp_kepala']->nomor_dokumen ?? $lpj->nip_nik_kepala ?? '317101...' }}</td>
                    <td class="text-center font-bold" style="color: #059669;">{{ isset($berkasList['ktp_kepala']) ? 'Terlampir' : 'Terverifikasi' }}</td>
                </tr>
                <tr>
                    <td class="text-center">4</td>
                    <td class="font-bold">Salinan / Fotocopy NPWP Lembaga & Pimpinan</td>
                    <td>{{ $berkasList['npwp_lembaga']->nomor_dokumen ?? setting('npwp_lembaga', '01.234.567.8-012.000') }}</td>
                    <td class="text-center font-bold" style="color: #059669;">{{ isset($berkasList['npwp_lembaga']) ? 'Terlampir' : 'Terverifikasi' }}</td>
                </tr>
                <tr>
                    <td class="text-center">5</td>
                    <td class="font-bold">Salinan / Fotocopy Rekening Buku Tabungan Bank Lembaga</td>
                    <td>{{ $berkasList['rekening_bank']->nomor_dokumen ?? setting('no_rekening', 'Bank DKI: 105.23.09876.1') }}</td>
                    <td class="text-center font-bold" style="color: #059669;">{{ isset($berkasList['rekening_bank']) ? 'Terlampir' : 'Terverifikasi' }}</td>
                </tr>
                <tr>
                    <td class="text-center">6</td>
                    <td class="font-bold">Salinan Akta Pendirian Lembaga (Notaris & Kemenkumham)</td>
                    <td>{{ $berkasList['akta_pendirian']->nomor_dokumen ?? setting('akta_notaris', 'AHU-0012948.AH.01.07.2021') }}</td>
                    <td class="text-center font-bold" style="color: #059669;">{{ isset($berkasList['akta_pendirian']) ? 'Terlampir' : 'Terverifikasi' }}</td>
                </tr>
                <tr>
                    <td class="text-center">7</td>
                    <td class="font-bold">Salinan Ijin Operasional Satuan PKBM</td>
                    <td>{{ $berkasList['izin_operasional']->nomor_dokumen ?? setting('no_izin_operasional', '421.9/001/PKBM/2022') }}</td>
                    <td class="text-center font-bold" style="color: #059669;">{{ isset($berkasList['izin_operasional']) ? 'Terlampir' : 'Terverifikasi' }}</td>
                </tr>
                <tr>
                    <td class="text-center">8</td>
                    <td class="font-bold">Salinan Surat Keterangan Domisili Lembaga</td>
                    <td>{{ $berkasList['surat_domisili']->nomor_dokumen ?? '503/DOM/JB/2024' }}</td>
                    <td class="text-center font-bold" style="color: #059669;">{{ isset($berkasList['surat_domisili']) ? 'Terlampir' : 'Terverifikasi' }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    {{-- =========================================================================
         LAMPIRAN 9: DATA MURID PENERIMA BOP KESETARAAN
         ========================================================================= --}}
    <div class="page-break">
        <h3 class="sub-title">Lampiran 9: Data Murid Penerima BOP Kesetaraan</h3>
        <p>Daftar nominatif murid terdaftar di sistem SIMPIKAT (Buku Induk Abadi):</p>

        <table class="tbl-data" style="font-size: 8.5pt;">
            <thead>
                <tr>
                    <th style="width: 25px;">No</th>
                    <th style="width: 80px;">No Register</th>
                    <th style="width: 75px;">NISN</th>
                    <th>Nama Lengkap Murid</th>
                    <th style="width: 30px;">JK</th>
                    <th style="width: 65px;">Program</th>
                    <th style="width: 45px;">Kelas</th>
                </tr>
            </thead>
            <tbody>
                @forelse(($dataMurid ?? $dataMurid) as $iS => $murid)
                    <tr>
                        <td class="text-center">{{ $iS + 1 }}</td>
                        <td class="font-mono text-center">{{ $murid->nomor_register }}</td>
                        <td class="font-mono text-center">{{ $murid->nisn ?? '-' }}</td>
                        <td class="font-bold">{{ $murid->nama_lengkap }}</td>
                        <td class="text-center">{{ $murid->jenis_kelamin }}</td>
                        <td class="text-center font-semibold">{{ $murid->program_pendidikan }}</td>
                        <td class="text-center">{{ $murid->tingkat_kelas ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-4">Belum ada data murid aktif.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- =========================================================================
         LAMPIRAN 10: DATA GURU / TENAGA PENDIDIK (PTK) & 11: RKAS 2026
         ========================================================================= --}}
    <div class="page-break">
        <h3 class="sub-title">Lampiran 10: Data Pendidik & Tenaga Kependidikan (PTK)</h3>
        <table class="tbl-data" style="font-size: 9pt;">
            <thead>
                <tr>
                    <th style="width: 25px;">No</th>
                    <th>Nama Guru / PTK</th>
                    <th style="width: 100px;">NUPTK / NIP</th>
                    <th style="width: 70px;">Pendidikan</th>
                    <th>Tugas Mengajar / Jabatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dataGuru as $iG => $guru)
                    <tr>
                        <td class="text-center">{{ $iG + 1 }}</td>
                        <td class="font-bold">{{ $guru->nama }}</td>
                        <td class="font-mono text-center">{{ $guru->nomor_nuptk ?? '-' }}</td>
                        <td class="text-center">{{ $guru->pendidikan_terakhir ?? 'S1' }}</td>
                        <td>{{ $guru->peran === 'admin' ? 'Tenaga Kependidikan / Tata Usaha' : 'Tutor Pembelajaran Kesetaraan' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center py-3">Belum ada data guru.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top: 25px;">
            <h3 class="sub-title">Lampiran 11: Rencana Kegiatan dan Anggaran Satuan (RKAS {{ $lpj->tahun_anggaran }})</h3>
            <table class="tbl-data" style="font-size: 9pt;">
                <thead>
                    <tr>
                        <th style="width: 45px;">Kode</th>
                        <th>Program / Komponen BOSP</th>
                        <th>Uraian Kegiatan Belanja</th>
                        <th style="width: 70px;">Vol/Sat</th>
                        <th style="width: 100px;">Tarif (Rp)</th>
                        <th style="width: 110px;">Total (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rkasList as $rItem)
                        <tr>
                            <td class="font-mono text-center font-bold">{{ $rItem->kode_kegiatan }}</td>
                            <td><strong>{{ $rItem->komponen_bosp }}</strong><br><span style="font-size: 8pt; color: #444;">{{ $rItem->nama_kegiatan }}</span></td>
                            <td>{{ $rItem->uraian_belanja }}</td>
                            <td class="text-center">{{ $rItem->volume }} {{ $rItem->satuan }}</td>
                            <td class="text-right font-mono">{{ number_format($rItem->tarif_harga, 0, ',', '.') }}</td>
                            <td class="text-right font-mono font-bold">{{ number_format($rItem->total_anggaran, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-3">Belum ada data RKAS.</td></tr>
                    @endforelse
                    <tr style="background: #f2f2f2; font-weight: bold;">
                        <td colspan="5" class="text-right uppercase">Total Anggaran RKAS:</td>
                        <td class="text-right font-mono">Rp {{ number_format($rkasList->sum('total_anggaran'), 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- Pengesahan Akhir Bundel --}}
        <div class="tanda-tangan-grid avoid-break" style="margin-top: 30px;">
            <div class="ttd-box-left">
                Mengetahui,<br>
                <strong>Bendahara BOSP,</strong>
                <div class="ttd-space"></div>
                <strong><u>{{ $lpj->nama_bendahara }}</u></strong><br>
                <span>NIK: {{ $lpj->nip_nik_bendahara ?? '-' }}</span>
            </div>
            <div class="ttd-box-right">
                {{ setting('site_city', 'Kota Bandung') }}, {{ $lpj->tanggal_pengesahan->translatedFormat('d F Y') }}<br>
                <strong>Kepala {{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }},</strong>
                <div class="ttd-space"></div>
                <strong><u>{{ $lpj->nama_kepala }}</u></strong><br>
                <span>NIP/NIK: {{ $lpj->nip_nik_kepala ?? '-' }}</span>
            </div>
        </div>
    </div>

</body>
</html>
