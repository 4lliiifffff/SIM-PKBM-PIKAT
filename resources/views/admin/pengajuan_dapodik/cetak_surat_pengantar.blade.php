<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Pengantar Pelaporan Dapodik - {{ $murid->nama_lengkap }}</title>
    {{-- Favicon Standar Terpadu SIMPIKAT --}}
    @include('komponen.meta-favicon')
    <style>
        @page {
            size: A4;
            margin: 20mm 20mm 20mm 20mm;
        }
        body {
            font-family: "Times New Roman", Times, serif;
            color: #000;
            line-height: 1.45;
            font-size: 11pt;
            background: #fff;
            margin: 0;
            padding: 0;
        }
        .kop-surat {
            text-align: center;
            border-bottom: 3px solid #000;
            padding-bottom: 8px;
            margin-bottom: 16px;
            position: relative;
        }
        .kop-surat h2 {
            font-size: 13pt;
            margin: 0;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .kop-surat h1 {
            font-size: 16pt;
            margin: 2px 0;
            font-weight: 900;
            color: #1b3a78;
            letter-spacing: 1px;
        }
        .kop-surat p {
            font-size: 9pt;
            margin: 2px 0;
            font-family: Arial, sans-serif;
        }
        .kop-surat .double-line {
            height: 1px;
            background: #000;
            margin-top: 2px;
        }
        .meta-surat {
            width: 100%;
            margin-bottom: 14px;
            font-size: 11pt;
        }
        .meta-surat td {
            vertical-align: top;
            padding: 2px 0;
        }
        .tujuan-surat {
            margin-bottom: 18px;
            font-size: 11pt;
        }
        .isi-surat {
            text-align: justify;
            text-indent: 32px;
            margin-bottom: 12px;
            font-size: 11pt;
        }
        .tabel-identitas {
            width: 95%;
            margin: 10px auto 16px auto;
            border-collapse: collapse;
            font-size: 10.5pt;
        }
        .tabel-identitas td {
            padding: 3px 4px;
            vertical-align: top;
        }
        .tabel-identitas td.label {
            width: 32%;
            font-weight: normal;
        }
        .tabel-identitas td.separator {
            width: 3%;
        }
        .tabel-identitas td.value {
            width: 65%;
            font-weight: bold;
        }
        .tanda-tangan-grid {
            width: 100%;
            margin-top: 25px;
            border-collapse: collapse;
        }
        .tanda-tangan-grid td {
            vertical-align: top;
            text-align: center;
            font-size: 10pt;
            padding: 0 8px;
        }
        .space-ttd {
            height: 65px;
        }
        .nama-pejabat {
            font-weight: bold;
            text-decoration: underline;
        }
        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>

    {{-- Tombol Cetak Browser --}}
    <div class="no-print" style="background: #f1f5f9; padding: 12px 20px; border-bottom: 1px solid #cbd5e1; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
        <div style="font-family: Arial, sans-serif; font-size: 12px; font-weight: bold; color: #1e293b;">
            Pratinjau Dokumen Cetak Surat Pengantar Resmi (A4)
        </div>
        <div style="display: flex; gap: 8px;">
            <button onclick="window.print()" style="padding: 8px 18px; background: #1b3a78; color: #fff; border: none; border-radius: 6px; font-family: Arial, sans-serif; font-size: 12px; font-weight: bold; cursor: pointer;">
                Cetak Surat Pengantar (A4)
            </button>
            <button onclick="window.close()" style="padding: 8px 14px; background: #e2e8f0; color: #334155; border: none; border-radius: 6px; font-family: Arial, sans-serif; font-size: 12px; font-weight: bold; cursor: pointer;">
                Tutup
            </button>
        </div>
    </div>

    {{-- KOP SURAT RESMI PKBM PINTAR BERBAKAT --}}
    <div class="kop-surat">
        <h2>PUSAT KEGIATAN BELAJAR MASYARAKAT (PKBM)</h2>
        <h1>{{ $pengaturan['nama_lembaga'] }}</h1>
        <p>
            <strong>NPSN:</strong> {{ $pengaturan['npsn'] }} |
            <strong>Izin Operasional:</strong> {{ $pengaturan['ijin_operasional'] }} |
            <strong>Status:</strong> {{ $pengaturan['status_akreditasi'] }}
        </p>
        <p>
            {{ $pengaturan['alamat'] }} | Telp/WA: {{ $pengaturan['telepon'] }} | Surel: {{ $pengaturan['email'] }}
        </p>
        <div class="double-line"></div>
    </div>

    {{-- NOMOR & PERIHAL SURAT --}}
    <table class="meta-surat">
        <tr>
            <td style="width: 15%;">Nomor</td>
            <td style="width: 2%;">:</td>
            <td style="width: 48%;">421.9/{{ $murid->nomor_register }}/PKBM-PB/{{ date('m/Y') }}</td>
            <td style="width: 35%; text-align: right;">Bandung, {{ date('d F Y') }}</td>
        </tr>
        <tr>
            <td>Lampiran</td>
            <td>:</td>
            <td>1 (satu) Berkas Dokumen Pendukung</td>
            <td></td>
        </tr>
        <tr>
            <td>Perihal</td>
            <td>:</td>
            <td><strong>Permohonan {{ $kategoriLabel }}</strong></td>
            <td></td>
        </tr>
    </table>

    {{-- TUJUAN SURAT --}}
    <div class="tujuan-surat">
        Kepada Yth.<br>
        <strong>Kepala Dinas Pendidikan Kota Bandung</strong><br>
        C.q. Penilik PAUD & DIKMAS / Tim Pengelola SP Dapodik Dikmas<br>
        di - <br>
        &nbsp;&nbsp;&nbsp;&nbsp;<strong>Kota Bandung</strong>
    </div>

    {{-- ISI SURAT PENGANTAR --}}
    <div class="isi-surat">
        Dengan hormat, sehubungan dengan adanya pembaruan dan verifikasi data murid pada Satuan Pendidikan Non-Formal PKBM Pintar Berbakat, bersama surat ini kami mengajukan permohonan <strong>{{ $kategoriLabel }}</strong> pada sistem Aplikasi Dapodikdasmen / Manajemen SP Dapodik Kota Bandung, untuk murid:
    </div>

    {{-- TABEL IDENTITAS MURID --}}
    <table class="tabel-identitas">
        <tr>
            <td class="label">Nama Lengkap Murid</td>
            <td class="separator">:</td>
            <td class="value">{{ $murid->nama_lengkap }}</td>
        </tr>
        <tr>
            <td class="label">Nomor Register Induk</td>
            <td class="separator">:</td>
            <td class="value">{{ $murid->nomor_register }}</td>
        </tr>
        <tr>
            <td class="label">NISN / NIK</td>
            <td class="separator">:</td>
            <td class="value">
                {{ ($murid->nisn ?: 'Belum Terbit (Dalam Antrian)') }} / {{ ($murid->nik ?: '-') }}
            </td>
        </tr>
        <tr>
            <td class="label">Tempat, Tanggal Lahir</td>
            <td class="separator">:</td>
            <td class="value">
                {{ ($murid->tempat_lahir ? $murid->tempat_lahir . ', ' : '') . ($murid->tanggal_lahir ? $murid->tanggal_lahir->translatedFormat('d F Y') : '-') }}
            </td>
        </tr>
        <tr>
            <td class="label">Program Pendidikan</td>
            <td class="separator">:</td>
            <td class="value">{{ $murid->program_pendidikan }} (Tingkat Kelas {{ $murid->tingkat_kelas }})</td>
        </tr>
        <tr>
            <td class="label">Rombel Penempatan</td>
            <td class="separator">:</td>
            <td class="value">
                {{ $murid->rombel ? $murid->rombel->nama_rombel : ($murid->diterima_di_kelompok ?: 'Kelas ' . $murid->tingkat_kelas) }}
            </td>
        </tr>
        @if($murid->pindahan_dari_sekolah)
            <tr>
                <td class="label">Sekolah Asal</td>
                <td class="separator">:</td>
                <td class="value">{{ $murid->pindahan_dari_sekolah }}</td>
            </tr>
        @endif
        <tr>
            <td class="label">Kategori Pelaporan</td>
            <td class="separator">:</td>
            <td class="value">{{ $kategoriLabel }} (Kategori #{{ $kategoriId }})</td>
        </tr>
    </table>

    <div class="isi-surat">
        Sebagai bahan verifikasi dan kelengkapan administrasi, kami lampirkan berkas format Excel resmi FK-PKBM Kota Bandung, surat pernyataan orang tua/murid, salinan buku rapor/ijazah jenjang sebelumnya, serta berkas identitas kependudukan (KK & Akta Kelahiran) yang sah.
    </div>

    <div class="isi-surat">
        Demikian surat pengantar ini kami sampaikan. Atas perhatian, bantuan, dan kerja sama Bapak/Ibu demi kelancaran administrasi murid di Kota Bandung, kami mengucapkan terima kasih.
    </div>

    {{-- TANDA TANGAN 3 KOLOM RESMI --}}
    <table class="tanda-tangan-grid">
        <tr>
            <td style="width: 33%;">
                Mengetahui,<br>
                <strong>Penilik PAUD & DIKMAS</strong><br>
                Kecamatan Wilayah Binaan
                <div class="space-ttd"></div>
                <div class="nama-pejabat">( .................................................... )</div>
                <div>NIP. ....................................................</div>
            </td>
            <td style="width: 34%;">
                Diverifikasi Oleh,<br>
                <strong>Koordinator Dapodik Dikmas</strong><br>
                Dinas Pendidikan Kota Bandung
                <div class="space-ttd"></div>
                <div class="nama-pejabat">( .................................................... )</div>
                <div>NIP. ....................................................</div>
            </td>
            <td style="width: 33%;">
                Hormat Kami,<br>
                <strong>Kepala PKBM Pintar Berbakat</strong><br>
                Satuan Pendidikan Kesetaraan
                <div class="space-ttd"></div>
                <div class="nama-pejabat">{{ $pengaturan['kepala_sekolah'] }}</div>
                <div>NIP/NIY. {{ $pengaturan['nip_kepala'] }}</div>
            </td>
        </tr>
    </table>

</body>
</html>
