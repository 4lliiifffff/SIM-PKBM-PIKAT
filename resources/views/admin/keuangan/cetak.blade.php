<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan {{ strtoupper(str_replace('_', ' ', $jenis)) }} - {{ $labelPeriode }}</title>
    @include('komponen.meta-favicon')
    <style>
        @page { size: A4 portrait; margin: 14mm 14mm 14mm 14mm; }
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 9pt; line-height: 1.4; color: #1e293b; margin: 0; padding: 0; }
        .kop-surat { text-align: center; border-bottom: 2.5px solid #0f172a; padding-bottom: 10px; margin-bottom: 14px; }
        .kop-surat h1 { font-size: 13.5pt; margin: 0 0 3px 0; font-weight: bold; text-transform: uppercase; color: #0f172a; letter-spacing: 0.5px; }
        .kop-surat h2 { font-size: 10pt; margin: 0 0 4px 0; color: #1b3a78; font-weight: bold; }
        .kop-surat p { font-size: 8.2pt; margin: 0; color: #64748b; }
        .judul-laporan { text-align: center; margin-bottom: 14px; }
        .judul-laporan h3 { font-size: 11pt; margin: 0 0 4px 0; text-transform: uppercase; text-decoration: underline; font-weight: bold; color: #0f172a; }
        .judul-laporan .periode { font-size: 9pt; color: #334155; font-weight: 600; }
        .judul-laporan .filter-badge { display: inline-block; font-size: 8pt; background: #f1f5f9; padding: 2px 8px; border-radius: 4px; border: 1px solid #cbd5e1; margin: 4px 3px 0 3px; color: #334155; }
        .section-title { font-size: 9.5pt; font-weight: bold; text-transform: uppercase; color: #0f172a; margin: 14px 0 6px 0; padding-left: 8px; border-left: 3px solid #1b3a78; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 12px; page-break-inside: auto; }
        tr { page-break-inside: avoid; page-break-after: auto; }
        table, th, td { border: 1px solid #cbd5e1; }
        th { background-color: #f1f5f9; padding: 5px 7px; font-size: 8pt; text-transform: uppercase; font-weight: bold; color: #334155; }
        td { padding: 4.5px 7px; font-size: 8.2pt; vertical-align: top; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .text-left { text-align: left; }
        .font-bold { font-weight: bold; }
        .mono { font-family: 'Courier New', Courier, monospace; }
        .bg-subtotal { background-color: #f8fafc; font-weight: bold; }
        .bg-total { background-color: #e2e8f0; font-weight: bold; font-size: 8.6pt; }
        .badge-kantong { display: inline-block; font-size: 7.5pt; padding: 1px 5px; border-radius: 3px; background: #eef2ff; color: #1b3a78; border: 1px solid #c7d2fe; font-weight: bold; }
        .badge-transfer { display: inline-block; font-size: 7pt; padding: 1px 4px; border-radius: 3px; background: #fef3c7; color: #92400e; border: 1px solid #fde68a; font-weight: bold; }
        .grid-2 { display: table; width: 100%; table-layout: fixed; border: none; margin-bottom: 10px; }
        .grid-2-col { display: table-cell; width: 50%; vertical-align: top; border: none; }
        .grid-2-col:first-child { padding-right: 6px; }
        .grid-2-col:last-child { padding-left: 6px; }
        .box-terbilang { border: 1px dashed #94a3b8; background-color: #f8fafc; padding: 7px 12px; border-radius: 6px; font-size: 8.4pt; margin-top: 8px; margin-bottom: 16px; }
        .tanda-tangan { margin-top: 24px; width: 100%; border: none; page-break-inside: avoid; }
        .tanda-tangan td { border: none; padding: 0; text-align: center; font-size: 8.8pt; }
        .tanda-tangan .space { height: 52px; }
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body>

    @php
        if (!function_exists('terbilangRupiah')) {
            function terbilangRupiah($angka) {
                $angka = abs((float)$angka);
                $baca = ['', 'Satu', 'Dua', 'Tiga', 'Empat', 'Lima', 'Enam', 'Tujuh', 'Delapan', 'Sembilan', 'Sepuluh', 'Sebelas'];
                if ($angka < 12) {
                    $kata = $baca[(int)$angka];
                } elseif ($angka < 20) {
                    $kata = terbilangRupiah($angka - 10) . ' Belas';
                } elseif ($angka < 100) {
                    $kata = terbilangRupiah((int)($angka / 10)) . ' Puluh ' . terbilangRupiah($angka % 10);
                } elseif ($angka < 200) {
                    $kata = 'Seratus ' . terbilangRupiah($angka - 100);
                } elseif ($angka < 1000) {
                    $kata = terbilangRupiah((int)($angka / 100)) . ' Ratus ' . terbilangRupiah($angka % 100);
                } elseif ($angka < 2000) {
                    $kata = 'Seribu ' . terbilangRupiah($angka - 1000);
                } elseif ($angka < 1000000) {
                    $kata = terbilangRupiah((int)($angka / 1000)) . ' Ribu ' . terbilangRupiah($angka % 1000);
                } elseif ($angka < 1000000000) {
                    $kata = terbilangRupiah((int)($angka / 1000000)) . ' Juta ' . terbilangRupiah($angka % 1000000);
                } elseif ($angka < 1000000000000) {
                    $kata = terbilangRupiah((int)($angka / 1000000000)) . ' Miliar ' . terbilangRupiah(fmod($angka, 1000000000));
                } else {
                    $kata = 'Nominal Terlalu Besar';
                }
                return trim(preg_replace('/\s+/', ' ', $kata));
            }
        }

        $ruteExcel = auth()->user()?->peran === 'kepala_sekolah'
            ? route('kepala_sekolah.keuangan.ekspor_excel', request()->query())
            : route('admin.keuangan.ekspor_excel', request()->query());
    @endphp

    {{-- Bar Aksi Layar Browser --}}
    <div class="no-print" style="background: #f8fafc; padding: 10px 16px; border-bottom: 1px solid #e2e8f0; margin-bottom: 18px; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 10px;">
        <span style="font-size: 8.5pt; color: #475569;">
            Dokumen Laporan Keuangan Resmi A4 (Terintegrasi Kas Kecil, Kas Besar, Bank BNI, Bank BJB, BKU &amp; Akuntansi).
        </span>
        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
            <a href="{{ $ruteExcel }}" style="padding: 8px 16px; background: #059669; color: #fff; text-decoration: none; border-radius: 6px; font-weight: bold; font-size: 8.5pt;">
                Unduh Excel (.xlsx)
            </a>
            <button onclick="window.print()" style="padding: 8px 16px; background: #1b3a78; color: #fff; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 8.5pt;">
                Cetak Dokumen / Simpan PDF
            </button>
        </div>
    </div>

    {{-- KOP LEMBAGA RESMI --}}
    <div class="kop-surat">
        <h1>{{ setting('nama_lembaga', 'PKBM PINTAR BERBAKAT') }}</h1>
        <h2>SATUAN PENDIDIKAN NON-FORMAL KESETARAAN (PAKET A, B, DAN C)</h2>
        <p>{{ setting('alamat_lengkap', 'Jl. Terusan Buah Batu No. 25, Kota Bandung, Jawa Barat') }} | Telp/WA: {{ setting('kontak_wa', '081234567890') }} | Email: {{ setting('email_lembaga', 'admin@pkbmpintarberbakat.sch.id') }}</p>
    </div>

    {{-- JUDUL LAPORAN --}}
    <div class="judul-laporan">
        <h3>
            @if($jenis === 'bku')
                LAPORAN KEUANGAN &amp; BUKU KAS UMUM (BKU) OPERASIONAL
            @elseif($jenis === 'masuk')
                REKAPITULASI PENERIMAAN KAS MASUK
            @elseif($jenis === 'keluar')
                REKAPITULASI PENGELUARAN KAS KELUAR
            @elseif($jenis === 'laba_rugi')
                LAPORAN LABA RUGI / SURPLUS-DEFISIT OPERASIONAL
            @elseif($jenis === 'neraca_saldo')
                NERACA SALDO (TRIAL BALANCE)
            @else
                LAPORAN ARUS KAS &amp; POSISI LIKUIDITAS LEMBAGA
            @endif
        </h3>
        <div class="periode">{{ $labelPeriode }}</div>
        <div>
            @if(!empty($kantongTerpilih))
                <span class="filter-badge">Sumber Dana: <strong>{{ $kantongTerpilih->nama }}</strong></span>
            @else
                <span class="filter-badge">Cakupan: <strong>Seluruh Kantong Kas &amp; Rekening Bank</strong></span>
            @endif
            @if($kategoriTerpilih)
                <span class="filter-badge">Filter Kategori: <strong>{{ $kategoriTerpilih->nama_label }}</strong></span>
            @endif
        </div>
    </div>

    {{-- =========================================================================
         BAGIAN I: RANGKUMAN POSISI SALDO PER SUMBER DANA (KAS KECIL, KAS BESAR, BANK A, BANK B)
         ========================================================================= --}}
    @if(!empty($ringkasanKantong['daftar']))
        <div class="section-title">I. Rangkuman Posisi Saldo Kas Kecil, Kas Besar, dan Rekening Bank</div>
        <table>
            <thead>
                <tr>
                    <th class="text-center" style="width: 4%;">No</th>
                    <th class="text-left" style="width: 12%;">Kelompok</th>
                    <th class="text-left">Nama Sumber Dana / Rekening</th>
                    <th class="text-center" style="width: 8%;">COA</th>
                    <th class="text-right" style="width: 14%;">Saldo Awal (Rp)</th>
                    <th class="text-right" style="width: 14%;">Total Masuk (Rp)</th>
                    <th class="text-right" style="width: 14%;">Total Keluar (Rp)</th>
                    <th class="text-right" style="width: 15%;">Saldo Akhir (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($ringkasanKantong['daftar'] as $idx => $ktg)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td class="font-bold">{{ $ktg['label_ringkas'] }}</td>
                        <td>
                            <strong>{{ $ktg['nama'] }}</strong>
                            @if(!empty($ktg['nomor_rekening']))
                                <br><small style="color: #64748b;">No. Rek: {{ $ktg['nomor_rekening'] }} {{ $ktg['atas_nama'] ? 'a.n. ' . $ktg['atas_nama'] : '' }}</small>
                            @endif
                        </td>
                        <td class="text-center mono">{{ $ktg['kode_akun'] }}</td>
                        <td class="text-right mono">{{ number_format($ktg['saldo_awal'], 0, ',', '.') }}</td>
                        <td class="text-right mono" style="color: #059669;">{{ number_format($ktg['total_masuk'], 0, ',', '.') }}</td>
                        <td class="text-right mono" style="color: #e11d48;">{{ number_format($ktg['total_keluar'], 0, ',', '.') }}</td>
                        <td class="text-right mono font-bold">{{ number_format($ktg['saldo_akhir'], 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                <tr class="bg-subtotal">
                    <td colspan="4" class="text-right">Subtotal Kas Tunai (Kas Kecil + Kas Besar):</td>
                    <td class="text-right mono">{{ number_format($ringkasanKantong['subtotal_kas_tunai']['saldo_awal'], 0, ',', '.') }}</td>
                    <td class="text-right mono">{{ number_format($ringkasanKantong['subtotal_kas_tunai']['total_masuk'], 0, ',', '.') }}</td>
                    <td class="text-right mono">{{ number_format($ringkasanKantong['subtotal_kas_tunai']['total_keluar'], 0, ',', '.') }}</td>
                    <td class="text-right mono">{{ number_format($ringkasanKantong['subtotal_kas_tunai']['saldo_akhir'], 0, ',', '.') }}</td>
                </tr>
                <tr class="bg-subtotal">
                    <td colspan="4" class="text-right">Subtotal Rekening Bank (Bank A, Bank B, dst.):</td>
                    <td class="text-right mono">{{ number_format($ringkasanKantong['subtotal_bank']['saldo_awal'], 0, ',', '.') }}</td>
                    <td class="text-right mono">{{ number_format($ringkasanKantong['subtotal_bank']['total_masuk'], 0, ',', '.') }}</td>
                    <td class="text-right mono">{{ number_format($ringkasanKantong['subtotal_bank']['total_keluar'], 0, ',', '.') }}</td>
                    <td class="text-right mono">{{ number_format($ringkasanKantong['subtotal_bank']['saldo_akhir'], 0, ',', '.') }}</td>
                </tr>
                <tr class="bg-total">
                    <td colspan="4" class="text-right">GRAND TOTAL LIKUIDITAS KAS &amp; BANK LEMBAGA:</td>
                    <td class="text-right mono">Rp {{ number_format($ringkasanKantong['grand_total']['saldo_awal'], 0, ',', '.') }}</td>
                    <td class="text-right mono">Rp {{ number_format($ringkasanKantong['grand_total']['total_masuk'], 0, ',', '.') }}</td>
                    <td class="text-right mono">Rp {{ number_format($ringkasanKantong['grand_total']['total_keluar'], 0, ',', '.') }}</td>
                    <td class="text-right mono" style="color: {{ $ringkasanKantong['grand_total']['saldo_akhir'] >= 0 ? '#059669' : '#e11d48' }};">
                        Rp {{ number_format($ringkasanKantong['grand_total']['saldo_akhir'], 0, ',', '.') }}
                    </td>
                </tr>
            </tbody>
        </table>
    @endif

    {{-- =========================================================================
         BAGIAN II: REKAPITULASI OPERASIONAL PER KATEGORI (UNTUK BKU & ARUS KAS)
         ========================================================================= --}}
    @if(in_array($jenis, ['bku', 'arus_kas'], true) && isset($rekapKategori))
        <div class="section-title">II. Rekapitulasi Pemasukan &amp; Pengeluaran Operasional per Kategori</div>
        <div class="grid-2">
            <div class="grid-2-col">
                <table>
                    <thead>
                        <tr>
                            <th class="text-left">Kategori Pemasukan</th>
                            <th class="text-center" style="width: 14%;">Trx</th>
                            <th class="text-right" style="width: 34%;">Jumlah (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rekapKategori['pemasukan'] as $pm)
                            <tr>
                                <td>{{ $pm->label_kategori }}</td>
                                <td class="text-center">{{ $pm->jumlah_trx }}</td>
                                <td class="text-right mono">{{ number_format((float)$pm->total_nominal, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center" style="color: #94a3b8;">Belum ada pemasukan operasional.</td></tr>
                        @endforelse
                        <tr class="bg-subtotal">
                            <td colspan="2" class="text-right">Total Pemasukan:</td>
                            <td class="text-right mono" style="color: #059669;">Rp {{ number_format($rekapKategori['total_pemasukan'], 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="grid-2-col">
                <table>
                    <thead>
                        <tr>
                            <th class="text-left">Kategori Pengeluaran</th>
                            <th class="text-center" style="width: 14%;">Trx</th>
                            <th class="text-right" style="width: 34%;">Jumlah (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rekapKategori['pengeluaran'] as $pk)
                            <tr>
                                <td>{{ $pk->label_kategori }}</td>
                                <td class="text-center">{{ $pk->jumlah_trx }}</td>
                                <td class="text-right mono">{{ number_format((float)$pk->total_nominal, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center" style="color: #94a3b8;">Belum ada pengeluaran operasional.</td></tr>
                        @endforelse
                        <tr class="bg-subtotal">
                            <td colspan="2" class="text-right">Total Pengeluaran:</td>
                            <td class="text-right mono" style="color: #e11d48;">Rp {{ number_format($rekapKategori['total_pengeluaran'], 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- =========================================================================
         BAGIAN III: RINCIAN LAPORAN UTAMA SESUAI JENIS TERPILIH
         ========================================================================= --}}
    @if($jenis === 'bku')
        <div class="section-title">III. Buku Kas Umum (BKU) Kronologis Lengkap dengan Sumber Dana</div>
        <table>
            <thead>
                <tr>
                    <th class="text-center" style="width: 4%;">No</th>
                    <th class="text-center" style="width: 9%;">Tanggal</th>
                    <th class="text-center" style="width: 12%;">No. Transaksi</th>
                    <th class="text-left" style="width: 14%;">Sumber Dana</th>
                    <th class="text-left">Kategori, Uraian &amp; Pihak Terkait</th>
                    <th class="text-right" style="width: 12%;">Masuk (Rp)</th>
                    <th class="text-right" style="width: 12%;">Keluar (Rp)</th>
                    <th class="text-right" style="width: 13%;">Saldo (Rp)</th>
                </tr>
            </thead>
            <tbody>
                <tr class="bg-subtotal">
                    <td class="text-center">-</td>
                    <td class="text-center">{{ $tanggalMulai->format('d/m/Y') }}</td>
                    <td class="text-center mono">-</td>
                    <td>{{ $kantongTerpilih ? $kantongTerpilih->nama : 'Semua Kantong' }}</td>
                    <td>SALDO AWAL KAS KUMULATIF (sebelum {{ $tanggalMulai->format('d/m/Y') }})</td>
                    <td class="text-right mono">-</td>
                    <td class="text-right mono">-</td>
                    <td class="text-right mono" style="color: {{ $saldoAwal >= 0 ? '#1b3a78' : '#e11d48' }};">
                        {{ number_format($saldoAwal, 0, ',', '.') }}
                    </td>
                </tr>

                @php $saldoBerjalan = $saldoAwal; @endphp
                @forelse($daftarKas as $idx => $k)
                    @php
                        $saldoBerjalan += ($k->jenis === 'masuk' ? (float)$k->nominal : -(float)$k->nominal);
                    @endphp
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td class="text-center">{{ $k->tanggal ? $k->tanggal->format('d/m/Y') : '-' }}</td>
                        <td class="text-center mono">{{ $k->nomor_transaksi }}</td>
                        <td>
                            <span class="badge-kantong">{{ $k->label_kantong }}</span>
                            @if($k->jenis_mutasi === 'transfer_internal')
                                <br><span class="badge-transfer">Transfer Internal</span>
                            @endif
                        </td>
                        <td>
                            <strong>[{{ $k->label_kategori }}]</strong> {{ $k->keterangan }}
                            @if($k->nama_pihak)
                                <br><small style="color: #64748b;">Pihak: {{ $k->nama_pihak }}</small>
                            @endif
                        </td>
                        <td class="text-right mono">{{ $k->jenis === 'masuk' ? number_format($k->nominal, 0, ',', '.') : '-' }}</td>
                        <td class="text-right mono">{{ $k->jenis === 'keluar' ? number_format($k->nominal, 0, ',', '.') : '-' }}</td>
                        <td class="text-right mono font-bold">{{ number_format($saldoBerjalan, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center" style="padding: 14px; color: #94a3b8;">
                            Tidak ada catatan transaksi kas pada periode ini.
                        </td>
                    </tr>
                @endforelse

                <tr class="bg-total">
                    <td colspan="5" class="text-right">TOTAL MUTASI PERIODE &amp; SALDO AKHIR KAS:</td>
                    <td class="text-right mono">Rp {{ number_format($totalMasukPeriode, 0, ',', '.') }}</td>
                    <td class="text-right mono">Rp {{ number_format($totalKeluarPeriode, 0, ',', '.') }}</td>
                    <td class="text-right mono" style="color: {{ $saldoAkhir >= 0 ? '#059669' : '#e11d48' }};">
                        Rp {{ number_format($saldoAkhir, 0, ',', '.') }}
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="box-terbilang">
            <strong>Terbilang Saldo Akhir Kas:</strong>
            <em>{{ $saldoAkhir < 0 ? 'Minus ' : '' }}{{ terbilangRupiah($saldoAkhir) }} Rupiah</em>
        </div>

    @elseif($jenis === 'masuk')
        <div class="section-title">II. Rincian Penerimaan Kas Masuk</div>
        <table>
            <thead>
                <tr>
                    <th class="text-center" style="width: 4%;">No</th>
                    <th class="text-center" style="width: 10%;">Tanggal</th>
                    <th class="text-center" style="width: 14%;">No. Transaksi</th>
                    <th class="text-left" style="width: 16%;">Sumber Dana</th>
                    <th class="text-left">Kategori &amp; Uraian Penerimaan</th>
                    <th class="text-left" style="width: 18%;">Diterima Dari</th>
                    <th class="text-right" style="width: 15%;">Jumlah (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($daftarKas as $idx => $k)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td class="text-center">{{ $k->tanggal ? $k->tanggal->format('d/m/Y') : '-' }}</td>
                        <td class="text-center mono">{{ $k->nomor_transaksi }}</td>
                        <td><span class="badge-kantong">{{ $k->label_kantong }}</span></td>
                        <td><strong>[{{ $k->label_kategori }}]</strong> {{ $k->keterangan }}</td>
                        <td>{{ $k->nama_pihak ?: '-' }}</td>
                        <td class="text-right font-bold mono">{{ number_format($k->nominal, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center" style="padding: 14px; color: #94a3b8;">Tidak ada catatan penerimaan pada periode ini.</td></tr>
                @endforelse
                <tr class="bg-total">
                    <td colspan="6" class="text-right">TOTAL PENERIMAAN KAS MASUK:</td>
                    <td class="text-right mono" style="color: #059669;">Rp {{ number_format($totalMasukPeriode, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>
        <div class="box-terbilang">
            <strong>Terbilang Total Penerimaan:</strong>
            <em>{{ terbilangRupiah($totalMasukPeriode) }} Rupiah</em>
        </div>

    @elseif($jenis === 'keluar')
        <div class="section-title">II. Rincian Pengeluaran Kas Keluar</div>
        <table>
            <thead>
                <tr>
                    <th class="text-center" style="width: 4%;">No</th>
                    <th class="text-center" style="width: 10%;">Tanggal</th>
                    <th class="text-center" style="width: 14%;">No. Transaksi</th>
                    <th class="text-left" style="width: 16%;">Sumber Dana</th>
                    <th class="text-left">Kategori &amp; Uraian Pengeluaran</th>
                    <th class="text-left" style="width: 18%;">Diserahkan Kepada</th>
                    <th class="text-right" style="width: 15%;">Jumlah (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($daftarKas as $idx => $k)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td class="text-center">{{ $k->tanggal ? $k->tanggal->format('d/m/Y') : '-' }}</td>
                        <td class="text-center mono">{{ $k->nomor_transaksi }}</td>
                        <td><span class="badge-kantong">{{ $k->label_kantong }}</span></td>
                        <td><strong>[{{ $k->label_kategori }}]</strong> {{ $k->keterangan }}</td>
                        <td>{{ $k->nama_pihak ?: '-' }}</td>
                        <td class="text-right font-bold mono">{{ number_format($k->nominal, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center" style="padding: 14px; color: #94a3b8;">Tidak ada catatan pengeluaran pada periode ini.</td></tr>
                @endforelse
                <tr class="bg-total">
                    <td colspan="6" class="text-right">TOTAL PENGELUARAN KAS KELUAR:</td>
                    <td class="text-right mono" style="color: #e11d48;">Rp {{ number_format($totalKeluarPeriode, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>
        <div class="box-terbilang">
            <strong>Terbilang Total Pengeluaran:</strong>
            <em>{{ terbilangRupiah($totalKeluarPeriode) }} Rupiah</em>
        </div>

    @elseif($jenis === 'laba_rugi')
        <div class="section-title">II. Laporan Laba Rugi / Surplus-Defisit Periode</div>
        <table>
            <thead>
                <tr>
                    <th class="text-center" style="width: 14%;">Kode Akun</th>
                    <th class="text-left">Uraian Akun Pendapatan &amp; Beban</th>
                    <th class="text-right" style="width: 24%;">Jumlah Periode (Rp)</th>
                </tr>
            </thead>
            <tbody>
                <tr class="bg-subtotal"><td colspan="3">I. PENDAPATAN OPERASIONAL LEMBAGA</td></tr>
                @php $totalPendapatan = 0; @endphp
                @foreach($akunPendapatan as $ak)
                    @php $totalPendapatan += (float)$ak->saldo_akhir; @endphp
                    <tr>
                        <td class="text-center mono">{{ $ak->kode_akun }}</td>
                        <td style="padding-left: 18px;">{{ $ak->nama_akun }}</td>
                        <td class="text-right mono">Rp {{ number_format($ak->saldo_akhir, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                <tr class="bg-subtotal">
                    <td colspan="2" class="text-right">TOTAL PENDAPATAN OPERASIONAL:</td>
                    <td class="text-right mono">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</td>
                </tr>

                <tr class="bg-subtotal"><td colspan="3">II. BEBAN OPERASIONAL LEMBAGA</td></tr>
                @php $totalBeban = 0; @endphp
                @foreach($akunBeban as $ak)
                    @php $totalBeban += (float)$ak->saldo_akhir; @endphp
                    <tr>
                        <td class="text-center mono">{{ $ak->kode_akun }}</td>
                        <td style="padding-left: 18px;">{{ $ak->nama_akun }}</td>
                        <td class="text-right mono">Rp {{ number_format($ak->saldo_akhir, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                <tr class="bg-subtotal">
                    <td colspan="2" class="text-right">TOTAL BEBAN OPERASIONAL:</td>
                    <td class="text-right mono">Rp {{ number_format($totalBeban, 0, ',', '.') }}</td>
                </tr>

                @php $surplusDefisit = $totalPendapatan - $totalBeban; @endphp
                <tr class="bg-total">
                    <td colspan="2" class="text-right">
                        {{ $surplusDefisit >= 0 ? 'SURPLUS BERSIH OPERASIONAL:' : 'DEFISIT BERSIH OPERASIONAL:' }}
                    </td>
                    <td class="text-right mono" style="color: {{ $surplusDefisit >= 0 ? '#059669' : '#e11d48' }};">
                        Rp {{ number_format($surplusDefisit, 0, ',', '.') }}
                    </td>
                </tr>
            </tbody>
        </table>
        <div class="box-terbilang">
            <strong>Terbilang {{ $surplusDefisit >= 0 ? 'Surplus' : 'Defisit' }} Bersih:</strong>
            <em>{{ $surplusDefisit < 0 ? 'Minus ' : '' }}{{ terbilangRupiah($surplusDefisit) }} Rupiah</em>
        </div>

    @elseif($jenis === 'neraca_saldo')
        <div class="section-title">II. Neraca Saldo Perkiraan (Trial Balance per {{ $tanggalSelesai->format('d/m/Y') }})</div>
        <table>
            <thead>
                <tr>
                    <th class="text-center" style="width: 12%;">Kode Akun</th>
                    <th class="text-left">Nama Akun Perkiraan</th>
                    <th class="text-center" style="width: 14%;">Kategori</th>
                    <th class="text-right" style="width: 20%;">Debit (Rp)</th>
                    <th class="text-right" style="width: 20%;">Kredit (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @php $totDeb = 0; $totKred = 0; @endphp
                @foreach($semuaAkun as $ak)
                    @php
                        $deb = $ak->saldo_normal === 'debit' ? (float)$ak->saldo_akhir : 0.0;
                        $kred = $ak->saldo_normal === 'kredit' ? (float)$ak->saldo_akhir : 0.0;
                        $totDeb += $deb;
                        $totKred += $kred;
                    @endphp
                    <tr>
                        <td class="text-center font-bold mono">{{ $ak->kode_akun }}</td>
                        <td>{{ $ak->nama_akun }}</td>
                        <td class="text-center">{{ ucfirst($ak->kategori) }}</td>
                        <td class="text-right mono">{{ $deb != 0.0 ? 'Rp ' . number_format($deb, 0, ',', '.') : '-' }}</td>
                        <td class="text-right mono">{{ $kred != 0.0 ? 'Rp ' . number_format($kred, 0, ',', '.') : '-' }}</td>
                    </tr>
                @endforeach
                <tr class="bg-total">
                    <td colspan="3" class="text-right">TOTAL NERACA SALDO:</td>
                    <td class="text-right mono">Rp {{ number_format($totDeb, 0, ',', '.') }}</td>
                    <td class="text-right mono">Rp {{ number_format($totKred, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

    @else
        <div class="section-title">III. Ringkasan Arus Kas Bersih Lembaga</div>
        <table>
            <thead>
                <tr>
                    <th class="text-left">Komponen Mutasi Kas &amp; Bank</th>
                    <th class="text-right" style="width: 30%;">Nominal (Rp)</th>
                </tr>
            </thead>
            <tbody>
                <tr class="bg-subtotal">
                    <td>I. Saldo Awal Likuiditas Kas &amp; Bank (sebelum {{ $tanggalMulai->format('d/m/Y') }})</td>
                    <td class="text-right mono">Rp {{ number_format($saldoAwal, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td style="padding-left: 18px;">Penerimaan Operasional Periode Ini</td>
                    <td class="text-right mono" style="color: #059669;">+ Rp {{ number_format($rekapKategori['total_pemasukan'] ?? $totalMasukPeriode, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td style="padding-left: 18px;">Pengeluaran Operasional Periode Ini</td>
                    <td class="text-right mono" style="color: #e11d48;">- Rp {{ number_format($rekapKategori['total_pengeluaran'] ?? $totalKeluarPeriode, 0, ',', '.') }}</td>
                </tr>
                <tr class="bg-total">
                    <td>II. Saldo Akhir Likuiditas Kas &amp; Bank (per {{ $tanggalSelesai->format('d/m/Y') }})</td>
                    <td class="text-right mono" style="color: {{ $saldoAkhir >= 0 ? '#059669' : '#e11d48' }};">
                        Rp {{ number_format($saldoAkhir, 0, ',', '.') }}
                    </td>
                </tr>
            </tbody>
        </table>
        <div class="box-terbilang">
            <strong>Terbilang Saldo Akhir Likuiditas:</strong>
            <em>{{ $saldoAkhir < 0 ? 'Minus ' : '' }}{{ terbilangRupiah($saldoAkhir) }} Rupiah</em>
        </div>
    @endif

    {{-- TANDA TANGAN PENGESAHAN RESMI --}}
    <table class="tanda-tangan">
        <tr>
            <td style="width: 50%;">
                Mengetahui,<br>
                <strong>Kepala {{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}</strong>
                <div class="space"></div>
                <strong><u>{{ nama_kepala_sekolah() }}</u></strong><br>
                NIP/NUPTK: {{ nip_kepala_sekolah() }}
            </td>
            <td style="width: 50%;">
                Kota Bandung, {{ now()->translatedFormat('d F Y') }}<br>
                Dibuat Oleh,<br>
                <strong>Bendahara / Administrasi Keuangan</strong>
                <div class="space"></div>
                <strong><u>{{ setting('nama_bendahara', 'Natasya Dwi Putri, S.E.') }}</u></strong><br>
                Staf Pengelola Keuangan Lembaga
            </td>
        </tr>
    </table>

</body>
</html>
