<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lembar Audit Kesiapan Akreditasi BAN-PDM - {{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}</title>
    {{-- Favicon Standar Terpadu SIMPIKAT --}}
    @include('komponen.meta-favicon')
    <style>
        @page {
            size: A4 portrait;
            margin: 15mm 15mm 15mm 15mm;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            color: #111;
            line-height: 1.4;
            font-size: 11pt;
            background: #fff;
            margin: 0;
            padding: 0;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 8px;
            margin-bottom: 16px;
        }
        .header h1 {
            font-size: 13pt;
            font-weight: bold;
            text-transform: uppercase;
            margin: 0;
            letter-spacing: 0.5px;
        }
        .header h2 {
            font-size: 15pt;
            font-weight: bold;
            margin: 4px 0;
            color: #1b3a78;
        }
        .header p {
            font-size: 9.5pt;
            margin: 0;
            color: #333;
        }
        .title-doc {
            text-align: center;
            margin: 12px 0 16px 0;
        }
        .title-doc h3 {
            font-size: 12pt;
            font-weight: bold;
            text-decoration: underline;
            margin: 0 0 4px 0;
            text-transform: uppercase;
        }
        .title-doc p {
            font-size: 10pt;
            margin: 0;
            color: #555;
        }
        .ringkasan-box {
            display: flex;
            justify-content: space-between;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            padding: 8px 12px;
            margin-bottom: 16px;
            font-size: 10pt;
        }
        .ringkasan-col {
            flex: 1;
        }
        .table-data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
            font-size: 9.5pt;
        }
        .table-data th, .table-data td {
            border: 1px solid #000;
            padding: 5px 7px;
            vertical-align: top;
        }
        .table-data th {
            background-color: #f1f5f9;
            font-weight: bold;
            text-align: center;
            text-transform: uppercase;
            font-size: 9pt;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .bg-red-light { background-color: #fff1f2; }
        .status-badge {
            display: inline-block;
            padding: 2px 6px;
            font-size: 8.5pt;
            font-weight: bold;
            border-radius: 3px;
        }
        .badge-red { background: #fee2e2; color: #991b1b; }
        .badge-green { background: #dcfce7; color: #166534; }
        .signatures {
            margin-top: 24px;
            width: 100%;
            page-break-inside: avoid;
        }
        .signatures td {
            vertical-align: top;
            width: 50%;
            text-align: center;
            font-size: 10.5pt;
        }
        .ttd-space {
            height: 60px;
        }
        .no-print {
            margin: 15px auto;
            text-align: center;
        }
        .btn-print {
            background: #1b3a78;
            color: #fff;
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            font-size: 11pt;
            font-weight: bold;
            cursor: pointer;
        }
        .btn-back {
            background: #64748b;
            color: #fff;
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            font-size: 11pt;
            text-decoration: none;
            display: inline-block;
            margin-left: 8px;
        }
        @media print {
            .no-print { display: none; }
            body { font-size: 10.5pt; }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <button onclick="window.print()" class="btn-print">Cetak Lembar Audit (A4)</button>
        @php
            $userCetak = auth()->user();
            $kembaliAuditUrl = match (true) {
                $userCetak && $userCetak->isAsesor() => route('asesor.dashboard'),
                $userCetak && $userCetak->isKepalaSekolah() && ! $userCetak->isAdmin() => route('kepala_sekolah.akreditasi'),
                default => route('admin.akreditasi.dashboard'),
            };
        @endphp
        <a href="{{ $kembaliAuditUrl }}" class="btn-back">Kembali ke Dashboard</a>
    </div>

    {{-- KOP SURAT --}}
    <div class="header">
        <h1>Pusat Kegiatan Belajar Masyarakat (PKBM)</h1>
        <h2>{{ setting('nama_lembaga', 'PKBM PINTAR BERBAKAT') }}</h2>
        <p>{{ setting('alamat_lembaga', 'Jl. Terusan Buah Batu No. 25, Kota Bandung, Jawa Barat') }} | Telp: {{ setting('telepon_lembaga', '(022) 730-1234') }} | NPSN: {{ setting('npsn', 'P9997451') }}</p>
    </div>

    {{-- JUDUL DOKUMEN --}}
    <div class="title-doc">
        <h3>Lembar Rekapitulasi Audit Kesiapan 8 Standar Akreditasi BAN-PDM</h3>
        <p>Pendidikan Kesetaraan Paket A, Paket B, dan Paket C Kurikulum Merdeka</p>
    </div>

    {{-- RINGKASAN DATA --}}
    @php
        $totalButirUpload = $totalButirUpload ?? count(\App\Services\Akreditasi\KonfigurasiButirAkreditasi::daftarButirUpload());
        $totalButirOtomatis = $totalButirOtomatis ?? count(\App\Services\Akreditasi\KonfigurasiButirAkreditasi::daftarButirOtomatis());
        $totalButirUploadTerunggah = $totalButirUploadTerunggah ?? 0;
        $totalButirOtomatisTerpenuhi = $totalButirOtomatisTerpenuhi ?? 0;
    @endphp
    <div class="ringkasan-box">
        <div class="ringkasan-col">
            <div><strong>Tanggal Audit Internal:</strong> {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</div>
            <div><strong>Waktu Cetak:</strong> {{ \Carbon\Carbon::now()->format('H:i') }} WIB</div>
            <div><strong>Klasifikasi Butir:</strong> {{ $totalButirUpload }} Upload Bukti ({{ $totalButirUploadTerunggah }} Terunggah) · {{ $totalButirOtomatis }} Otomatis ({{ $totalButirOtomatisTerpenuhi }} Terpenuhi)</div>
        </div>
        <div class="ringkasan-col text-right">
            <div><strong>Total Indikator:</strong> {{ $totalButir }} Butir</div>
            <div><strong>Terpenuhi:</strong> {{ $totalTerpenuhi }} Butir ({{ round($totalTerpenuhi / $totalButir * 100) }}%)</div>
            <div><strong>Belum Lengkap:</strong> <span style="color: #b91c1c; font-weight: bold;">{{ $totalBelumLengkap }} Butir</span></div>
        </div>
    </div>

    {{-- TABEL 1: REKAPITULASI PER STANDAR --}}
    <div style="font-weight: bold; margin-bottom: 6px; font-size: 10.5pt;">I. REKAPITULASI CAPAIAN PER STANDAR AKREDITASI</div>
    <table class="table-data">
        <thead>
            <tr>
                <th style="width: 35px;">No.</th>
                <th>Standar Nasional Pendidikan (SNP)</th>
                <th style="width: 80px;">Rentang Butir</th>
                <th style="width: 70px;">Total Butir</th>
                <th style="width: 70px;">Terpenuhi</th>
                <th style="width: 70px;">Kurang</th>
                <th style="width: 80px;">Capaian (%)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($progressStandar as $no => $st)
                @php
                    $kurangSt = $st['total'] - $st['terpenuhi'];
                @endphp
                <tr>
                    <td class="text-center font-bold">{{ $no }}</td>
                    <td>{{ $st['label'] }}</td>
                    <td class="text-center">{{ min($st['butir_list']) }} s.d. {{ max($st['butir_list']) }}</td>
                    <td class="text-center font-bold">{{ $st['total'] }}</td>
                    <td class="text-center" style="color: #166534; font-weight: bold;">{{ $st['terpenuhi'] }}</td>
                    <td class="text-center" style="{{ $kurangSt > 0 ? 'color: #b91c1c; font-weight: bold;' : 'color: #64748b;' }}">{{ $kurangSt }}</td>
                    <td class="text-center font-bold {{ $st['persen'] >= 75 ? 'text-emerald-700' : ($st['persen'] >= 50 ? 'text-amber-700' : 'text-rose-700') }}">
                        {{ $st['persen'] }}%
                    </td>
                </tr>
            @endforeach
            <tr style="background: #f8fafc; font-weight: bold;">
                <td colspan="3" class="text-center uppercase">Total Keseluruhan</td>
                <td class="text-center">{{ $totalButir }}</td>
                <td class="text-center" style="color: #166534;">{{ $totalTerpenuhi }}</td>
                <td class="text-center" style="color: #b91c1c;">{{ $totalBelumLengkap }}</td>
                <td class="text-center">{{ round($totalTerpenuhi / $totalButir * 100) }}%</td>
            </tr>
        </tbody>
    </table>

    {{-- TABEL 2: BUTIR YANG BELUM LENGKAP --}}
    <div style="font-weight: bold; margin-top: 14px; margin-bottom: 6px; font-size: 10.5pt;">
        II. DAFTAR BUTIR YANG BELUM LENGKAP & PETUNJUK TINDAK LANJUT ({{ count($butirBelumLengkap) }} BUTIR)
    </div>

    @if(count($butirBelumLengkap) > 0)
        <table class="table-data">
            <thead>
                <tr>
                    <th style="width: 30px;">No.</th>
                    <th style="width: 48px;">Butir</th>
                    <th style="width: 82px;">Jenis Bukti</th>
                    <th style="width: 125px;">Standar</th>
                    <th>Nama Indikator / Butir</th>
                    <th>Syarat Kekurangan &amp; Petunjuk Tindak Lanjut</th>
                    <th style="width: 100px;">Modul Terkait</th>
                </tr>
            </thead>
            <tbody>
                @foreach($butirBelumLengkap as $idx => $b)
                    @php
                        $perluUp = (bool) ($b['perlu_upload'] ?? \App\Services\Akreditasi\KonfigurasiButirAkreditasi::bolehUpload((int) $b['butir']));
                    @endphp
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td class="text-center font-bold">B-{{ $b['butir'] }}</td>
                        <td class="text-center" style="font-size: 8.5pt; font-weight: bold; color: {{ $perluUp ? '#075985' : '#475569' }};">
                            {{ $perluUp ? 'Upload File' : 'Data Sistem' }}
                        </td>
                        <td style="font-size: 8.5pt;">Standar {{ $b['standar'] }}: {{ $b['nama_standar'] }}</td>
                        <td class="font-bold">{{ $b['judul'] }}</td>
                        <td style="color: #7f1d1d;">
                            {{ $b['syarat'] }}
                            @if($perluUp && !empty($b['contoh_bukti']))
                                <div style="color: #075985; margin-top: 3px; font-size: 8.5pt;">
                                    <strong>Bukti Fisik:</strong> {{ $b['contoh_bukti'] }}
                                </div>
                            @endif
                        </td>
                        <td style="font-size: 8.5pt;">{{ $b['sub_modul']['modul'] ?? 'Dokumen Fisik' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div style="padding: 12px; background: #dcfce7; border: 1px solid #86efac; color: #166534; font-size: 10pt; text-align: center; margin-bottom: 16px;">
            <strong>Selamat!</strong> Seluruh 72 butir instrumen 8 Standar Akreditasi BAN-PDM telah terpenuhi 100%. Lembaga siap untuk proses visitasi akreditasi.
        </div>
    @endif

    {{-- BLOK TANDA TANGAN --}}
    <table class="signatures">
        <tr>
            <td>
                Mengetahui,<br>
                Kepala {{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}
                <div class="ttd-space"></div>
                <strong>{{ nama_kepala_sekolah() }}</strong><br>
                NIP/NIY: {{ nip_kepala_sekolah() }}
            </td>
            <td>
                {{ setting('site_city', 'Kota Bandung') }}, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}<br>
                {{ ($userCetak && $userCetak->isAsesor()) ? 'Asesor Visitasi Akreditasi' : 'Ketua Tim Akreditasi Lembaga' }}
                <div class="ttd-space"></div>
                <strong>{{ $userCetak?->nama ?? 'Tim Tata Usaha' }}</strong><br>
                {{ ($userCetak && $userCetak->isAsesor()) ? 'Akun Audit Read-Only BAN-PDM' : 'Pengelola Sistem SIMPIKAT' }}
            </td>
        </tr>
    </table>

</body>
</html>
