<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kwitansi {{ $transaksi->nomor_bukti }} — {{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 20mm 20mm 20mm 20mm;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            color: #111;
            line-height: 1.5;
            font-size: 12pt;
            background: #fff;
            padding: 20px;
        }
        .kop-kuitansi {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 8px;
            margin-bottom: 20px;
        }
        .kop-kuitansi h1 {
            font-size: 13pt;
            font-weight: bold;
            text-transform: uppercase;
            margin: 0;
        }
        .kop-kuitansi h2 {
            font-size: 15pt;
            font-weight: bold;
            margin: 3px 0;
        }
        .kop-kuitansi p {
            font-size: 9.5pt;
            margin: 0;
        }
        .kwitansi-title {
            text-align: center;
            font-size: 14pt;
            font-weight: bold;
            text-decoration: underline;
            text-transform: uppercase;
            margin: 15px 0 5px 0;
        }
        .kwitansi-no {
            text-align: center;
            font-size: 10.5pt;
            margin-bottom: 25px;
        }
        table.tbl-kuitansi {
            width: 100%;
            border-collapse: collapse;
            font-size: 11.5pt;
            margin-bottom: 25px;
        }
        table.tbl-kuitansi td {
            padding: 6px 4px;
            vertical-align: top;
        }
        .nominal-box {
            display: inline-block;
            border: 2px solid #000;
            background: #f4f4f4;
            padding: 8px 20px;
            font-size: 14pt;
            font-weight: bold;
            font-family: monospace;
            margin: 10px 0;
        }
        .tanda-tangan-grid {
            width: 100%;
            margin-top: 30px;
            display: table;
        }
        .ttd-col {
            display: table-cell;
            width: 50%;
            text-align: center;
            vertical-align: top;
        }
        .ttd-space {
            height: 70px;
        }
        .no-print {
            background: #1e293b;
            color: #fff;
            padding: 10px 20px;
            text-align: right;
            margin-bottom: 20px;
            font-family: sans-serif;
        }
        @media print {
            .no-print { display: none !important; }
            body { padding: 0; }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <button onclick="window.print()" style="background: #059669; color: #fff; border: none; padding: 7px 16px; border-radius: 5px; font-weight: bold; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
            <svg style="width: 15px; height: 15px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            <span>Cetak Lembar Kwitansi</span>
        </button>
    </div>

    <div class="kop-kuitansi">
        <h1>KEMENTERIAN PENDIDIKAN, KEBUDAYAAN, RISET, DAN TEKNOLOGI</h1>
        <h2>{{ setting('nama_lembaga', 'PKBM PINTAR BERBAKAT') }}</h2>
        <p>{{ setting('alamat_lembaga', 'Jl. Percetakan Negara No. 12, Jakarta') }} • NPSN: {{ setting('npsn', 'P9962804') }}</p>
    </div>

    <div class="kwitansi-title">K W I T A N S I / B U K T I  P E M B A Y A R A N</div>
    <div class="kwitansi-no">Nomor Bukti: <strong>{{ $transaksi->nomor_bukti }}</strong></div>

    <table class="tbl-kuitansi">
        <tr>
            <td style="width: 180px;">Sudah Terima Dari</td>
            <td style="width: 15px;">:</td>
            <td><strong>Bendahara BOSP {{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}</strong></td>
        </tr>
        <tr>
            <td>Banyaknya Uang</td>
            <td>:</td>
            <td style="font-style: italic; background: #fafafa; padding: 8px; border: 1px dashed #ccc;">
                # {{ ucwords(terbilang($transaksi->nominal)) }} Rupiah #
            </td>
        </tr>
        <tr>
            <td>Untuk Pembayaran</td>
            <td>:</td>
            <td>{{ $transaksi->uraian }}</td>
        </tr>
        <tr>
            <td>Komponen BOSP</td>
            <td>:</td>
            <td>{{ $transaksi->komponen_bosp ?? 'Belanja Operasional Pembelajaran' }}</td>
        </tr>
        <tr>
            <td>Jumlah Nominal</td>
            <td>:</td>
            <td>
                <div class="nominal-box">
                    Rp {{ number_format($transaksi->nominal, 0, ',', '.') }}
                </div>
            </td>
        </tr>
    </table>

    <div class="tanda-tangan-grid">
        <div class="ttd-col">
            Setuju Dibayar,<br>
            <strong>Kepala Satuan PKBM</strong>
            <div class="ttd-space"></div>
            <strong><u>{{ $transaksi->lpj->nama_kepala ?? setting('nama_pimpinan', 'Drs. H. Ahmad Sudrajat, M.Pd.') }}</u></strong><br>
            <span>NIP/NIK: {{ $transaksi->lpj->nip_nik_kepala ?? '-' }}</span>
        </div>
        <div class="ttd-col">
            Jakarta, {{ $transaksi->tanggal->translatedFormat('d F Y') }}<br>
            <strong>Yang Menerima Pembayaran,</strong>
            <div class="ttd-space"></div>
            <strong><u>{{ $transaksi->penerima_pembayar ?? 'Rekanan / Penerima' }}</u></strong><br>
            <span>Lunas Dibayar (Metode: {{ strtoupper($transaksi->metode_pembayaran) }})</span>
        </div>
    </div>

</body>
</html>
