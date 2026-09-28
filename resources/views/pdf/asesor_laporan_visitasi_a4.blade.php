<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita Acara Visitasi Akreditasi - {{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 15mm 15mm 15mm 15mm;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            color: #111;
            line-height: 1.4;
            font-size: 12pt;
            background: #fff;
            margin: 0;
            padding: 0;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h1 {
            font-size: 14pt;
            font-weight: bold;
            text-transform: uppercase;
            margin: 0;
        }
        .header h2 {
            font-size: 16pt;
            font-weight: bold;
            margin: 4px 0;
        }
        .header p {
            font-size: 10pt;
            margin: 0;
            color: #444;
        }
        .title-doc {
            text-align: center;
            margin: 20px 0;
        }
        .title-doc h3 {
            font-size: 13pt;
            font-weight: bold;
            text-decoration: underline;
            margin: 0 0 5px 0;
        }
        .info-table {
            width: 100%;
            margin-bottom: 20px;
            font-size: 11pt;
        }
        .info-table td {
            padding: 3px 0;
            vertical-align: top;
        }
        .info-table td.label {
            width: 200px;
        }
        .info-table td.colon {
            width: 15px;
        }
        .table-data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
            font-size: 10pt;
        }
        .table-data th, .table-data td {
            border: 1px solid #333;
            padding: 6px 8px;
        }
        .table-data th {
            background-color: #f2f2f2;
            text-align: center;
            font-weight: bold;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .signature-section {
            width: 100%;
            margin-top: 30px;
            page-break-inside: avoid;
        }
        .signature-box {
            width: 45%;
            text-align: center;
            float: right;
            font-size: 11pt;
        }
        .signature-space {
            height: 70px;
        }
        .clear { clear: both; }
        @media print {
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>

    <div class="no-print" style="background: #1e293b; color: #fff; padding: 12px 20px; text-align: right; margin-bottom: 20px; font-family: sans-serif;">
        <span style="font-size: 12px; margin-right: 15px;">Lembar Berita Acara Visitasi / Asesmen Akreditasi PNF (Siap Cetak A4)</span>
        <button onclick="window.print()" style="background: #059669; color: #fff; border: none; padding: 8px 16px; border-radius: 6px; font-weight: bold; cursor: pointer;">
            🖨 Cetak Dokumen (PDF)
        </button>
    </div>

    {{-- KOP SURAT --}}
    <div class="header">
        <h1>Badan Akreditasi Nasional Pendidikan Nonformal (BAN-PNF)</h1>
        <h2>BERITA ACARA ASESMEN VISITASI SATUAN PKBM</h2>
        <p>{{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }} • {{ setting('alamat_lembaga', 'Jakarta, Indonesia') }}</p>
    </div>

    <div class="title-doc">
        <h3>LEMBAR HASIL VERIFIKASI & ASESMEN 8 STANDAR</h3>
        <span style="font-size: 10pt;">Nomor Berita Acara: BA-AKR/{{ date('Y') }}/{{ str_pad((string)$asesor->id, 3, '0', STR_PAD_LEFT) }}</span>
    </div>

    <table class="info-table">
        <tr>
            <td class="label">Nama Satuan Pendidikan</td>
            <td class="colon">:</td>
            <td class="font-bold">{{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}</td>
        </tr>
        <tr>
            <td class="label">Nama Asesor / Auditor</td>
            <td class="colon">:</td>
            <td>{{ $asesor->nama }} ({{ $asesor->email }})</td>
        </tr>
        <tr>
            <td class="label">Tanggal Pelaksanaan Asesmen</td>
            <td class="colon">:</td>
            <td>{{ now()->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <td class="label">Status Evaluasi</td>
            <td class="colon">:</td>
            <td class="font-bold">Verifikasi Lapangan & Asesmen Kecukupan Dokumen (72 Butir)</td>
        </tr>
    </table>

    {{-- Tabel Ringkasan Nilai --}}
    <table class="table-data">
        <thead>
            <tr>
                <th style="width: 35px;">No.</th>
                <th>Standar Nasional Pendidikan</th>
                <th style="width: 70px;">Jumlah Butir</th>
                <th style="width: 80px;">Memenuhi</th>
                <th style="width: 90px;">Perlu Perbaikan</th>
                <th style="width: 80px;">Rerata Skor</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalSkorAll = 0;
                $countStdAll = 0;
            @endphp
            @foreach($pemetaanStandar as $std => $butirList)
                @php
                    $memenuhi = 0;
                    $perlu = 0;
                    $skorStd = 0;
                    $countB = 0;
                    foreach($butirList as $b) {
                        if(isset($penilaian[$b])) {
                            if($penilaian[$b]->status_kelayakan === 'memenuhi') $memenuhi++;
                            elseif($penilaian[$b]->status_kelayakan === 'perlu_perbaikan') $perlu++;
                            if($penilaian[$b]->skor !== null) {
                                $skorStd += $penilaian[$b]->skor;
                                $totalSkorAll += $penilaian[$b]->skor;
                                $countB++;
                                $countStdAll++;
                            }
                        }
                    }
                    $avg = $countB > 0 ? round($skorStd / $countB, 1) : 0;
                @endphp
                <tr>
                    <td class="text-center">{{ $std }}</td>
                    <td class="font-bold">{{ $labelStandar[$std] }}</td>
                    <td class="text-center">{{ count($butirList) }}</td>
                    <td class="text-center">{{ $memenuhi }}</td>
                    <td class="text-center">{{ $perlu }}</td>
                    <td class="text-center font-bold">{{ $avg }}</td>
                </tr>
            @endforeach
            <tr style="background: #f9f9f9;">
                <td colspan="2" class="text-right font-bold">Rata-Rata Nilai Akhir Asesmen:</td>
                <td colspan="4" class="text-center font-bold" style="font-size: 11pt;">
                    {{ $countStdAll > 0 ? round($totalSkorAll / $countStdAll, 1) : 0 }} / 100
                </td>
            </tr>
        </tbody>
    </table>

    <p style="font-size: 10pt; line-height: 1.5; margin-bottom: 20px;">
        Demikian Berita Acara dan Hasil Asesmen Verifikasi Kelayakan 8 Standar Nasional Pendidikan (72 Butir Instrumen Akreditasi) ini dibuat dengan sebenarnya berdasarkan bukti fisik dan verifikasi data pada sistem SIMPIKAT.
    </p>

    {{-- Tanda Tangan --}}
    <div class="signature-section">
        <div class="signature-box">
            Ditetapkan di: Jakarta<br>
            Pada Tanggal: {{ now()->translatedFormat('d F Y') }}<br>
            <strong>Asesor / Tim Akreditasi,</strong>
            <div class="signature-space"></div>
            <strong><u>{{ $asesor->nama }}</u></strong><br>
            <span>NIP / Reg: {{ $asesor->nomor_nuptk ?? 'ASESOR-BAN-PNF' }}</span>
        </div>
        <div class="clear"></div>
    </div>

</body>
</html>
