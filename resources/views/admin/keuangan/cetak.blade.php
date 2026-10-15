<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan {{ strtoupper(str_replace('_', ' ', $jenis)) }} - Tahun {{ $tahun }}</title>
    <style>
        @page { size: A4 portrait; margin: 15mm 15mm 15mm 15mm; }
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 10pt; line-height: 1.4; color: #1e293b; margin: 0; padding: 0; }
        .kop-surat { text-align: center; border-bottom: 2px solid #0f172a; padding-bottom: 10px; margin-bottom: 20px; }
        .kop-surat h1 { font-size: 14pt; margin: 0 0 4px 0; font-weight: bold; text-transform: uppercase; color: #0f172a; }
        .kop-surat h2 { font-size: 11pt; margin: 0 0 4px 0; color: #1b3a78; font-weight: bold; }
        .kop-surat p { font-size: 8.5pt; margin: 0; color: #64748b; }
        .judul-laporan { text-align: center; margin-bottom: 20px; }
        .judul-laporan h3 { font-size: 12pt; margin: 0 0 4px 0; text-transform: uppercase; text-decoration: underline; font-weight: bold; }
        .judul-laporan span { font-size: 9.5pt; color: #475569; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        table, th, td { border: 1px solid #cbd5e1; }
        th { background-color: #f1f5f9; padding: 6px 8px; font-size: 9pt; text-transform: uppercase; font-weight: bold; }
        td { padding: 5px 8px; font-size: 9pt; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .font-bold { font-weight: bold; }
        .bg-subtotal { background-color: #f8fafc; font-weight: bold; }
        .bg-total { background-color: #e2e8f0; font-weight: bold; font-size: 10pt; }
        .tanda-tangan { margin-top: 35px; width: 100%; border: none; }
        .tanda-tangan td { border: none; padding: 0; text-align: center; font-size: 9.5pt; }
        .tanda-tangan .space { height: 60px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>

    <div class="no-print" style="background: #f8fafc; padding: 10px; border-bottom: 1px solid #e2e8f0; margin-bottom: 20px; text-align: right;">
        <button onclick="window.print()" style="padding: 8px 16px; background: #1b3a78; color: #fff; border: none; border-radius: 6px; font-weight: bold; cursor: pointer;">
            Cetak / Simpan PDF (A4)
        </button>
    </div>

    {{-- KOP LEMBAGA RESMI --}}
    <div class="kop-surat">
        <h1>{{ setting('nama_lembaga', 'PKBM PINTAR BERBAKAT') }}</h1>
        <h2>SATUAN PENDIDIKAN NON-FORMAL KESETARAAN (PAKET A, B, DAN C)</h2>
        <p>{{ setting('alamat_lengkap', 'Jl. Terusan Buah Batu No. 25, Kota Bandung, Jawa Barat') }} | Telp/WA: {{ setting('kontak_wa', '081234567890') }}</p>
    </div>

    {{-- JUDUL LAPORAN --}}
    <div class="judul-laporan">
        <h3>
            @if($jenis === 'bku')
                BUKU KAS UMUM (BKU) OPERASIONAL SATUAN PENDIDIKAN
            @elseif($jenis === 'laba_rugi')
                LAPORAN LABA RUGI / SURPLUS-DEFISIT OPERASIONAL
            @elseif($jenis === 'neraca_saldo')
                NERACA SALDO (TRIAL BALANCE)
            @else
                LAPORAN ARUS KAS (CASH FLOW)
            @endif
        </h3>
        <span>Periode Tahun Anggaran: 01 Januari {{ $tahun }} s.d. 31 Desember {{ $tahun }}</span>
    </div>

    {{-- KONTEN LAPORAN: BUKU KAS UMUM (BKU) --}}
    @if($jenis === 'bku')
        <table>
            <thead>
                <tr>
                    <th class="text-center" style="width: 5%;">No</th>
                    <th class="text-center" style="width: 11%;">Tanggal</th>
                    <th class="text-center" style="width: 14%;">No. Bukti / Kas</th>
                    <th class="text-left">Uraian Transaksi & Pihak Terkait</th>
                    <th class="text-right" style="width: 14%;">Penerimaan (Rp)</th>
                    <th class="text-right" style="width: 14%;">Pengeluaran (Rp)</th>
                    <th class="text-right" style="width: 15%;">Saldo (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $saldoBerjalan = 0;
                    $totalMasuk = 0;
                    $totalKeluar = 0;
                @endphp
                @forelse($daftarKas as $idx => $k)
                    @php
                        if ($k->jenis === 'masuk') {
                            $saldoBerjalan += $k->nominal;
                            $totalMasuk += $k->nominal;
                        } else {
                            $saldoBerjalan -= $k->nominal;
                            $totalKeluar += $k->nominal;
                        }
                    @endphp
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td class="text-center">{{ $k->tanggal ? $k->tanggal->format('d/m/Y') : '-' }}</td>
                        <td class="text-center" style="font-family: monospace;">{{ $k->nomor_transaksi }}</td>
                        <td>
                            <strong>[{{ $k->label_kategori }}]</strong> {{ $k->keterangan }}
                            @if($k->nama_pihak)
                                <br><small style="color: #64748b;">Pihak: {{ $k->nama_pihak }}</small>
                            @endif
                        </td>
                        <td class="text-right" style="font-family: monospace;">
                            {{ $k->jenis === 'masuk' ? number_format($k->nominal, 0, ',', '.') : '-' }}
                        </td>
                        <td class="text-right" style="font-family: monospace;">
                            {{ $k->jenis === 'keluar' ? number_format($k->nominal, 0, ',', '.') : '-' }}
                        </td>
                        <td class="text-right font-bold" style="font-family: monospace;">
                            {{ number_format($saldoBerjalan, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center" style="padding: 15px; color: #94a3b8;">
                            Belum ada catatan transaksi kas pada tahun {{ $tahun }}.
                        </td>
                    </tr>
                @endforelse
                <tr class="bg-total">
                    <td colspan="4" class="text-right font-bold">TOTAL MUTASI & SALDO AKHIR KAS:</td>
                    <td class="text-right font-bold" style="font-family: monospace;">Rp {{ number_format($totalMasuk, 0, ',', '.') }}</td>
                    <td class="text-right font-bold" style="font-family: monospace;">Rp {{ number_format($totalKeluar, 0, ',', '.') }}</td>
                    <td class="text-right font-bold" style="font-family: monospace; color: #059669;">Rp {{ number_format($saldoBerjalan, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

    {{-- KONTEN LAPORAN: LABA RUGI --}}
    @elseif($jenis === 'laba_rugi')
        <table>
            <thead>
                <tr>
                    <th class="text-left" style="width: 15%;">Kode Akun</th>
                    <th class="text-left">Uraian Akun Pendapatan & Beban</th>
                    <th class="text-right" style="width: 25%;">Jumlah (Rp)</th>
                </tr>
            </thead>
            <tbody>
                <tr class="bg-subtotal"><td colspan="3">I. PENDAPATAN LEMBAGA</td></tr>
                @php $totalPendapatan = 0; @endphp
                @foreach($akunPendapatan as $ak)
                    @php $totalPendapatan += $ak->saldo_akhir; @endphp
                    <tr>
                        <td class="text-center" style="font-family: monospace;">{{ $ak->kode_akun }}</td>
                        <td style="padding-left: 20px;">{{ $ak->nama_akun }}</td>
                        <td class="text-right" style="font-family: monospace;">Rp {{ number_format($ak->saldo_akhir, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                <tr class="bg-subtotal">
                    <td colspan="2" class="text-right">TOTAL PENDAPATAN OPERASIONAL:</td>
                    <td class="text-right font-bold" style="font-family: monospace;">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</td>
                </tr>

                <tr class="bg-subtotal"><td colspan="3">II. BEBAN OPERASIONAL LEMBAGA</td></tr>
                @php $totalBeban = 0; @endphp
                @foreach($akunBeban as $ak)
                    @php $totalBeban += $ak->saldo_akhir; @endphp
                    <tr>
                        <td class="text-center" style="font-family: monospace;">{{ $ak->kode_akun }}</td>
                        <td style="padding-left: 20px;">{{ $ak->nama_akun }}</td>
                        <td class="text-right" style="font-family: monospace;">Rp {{ number_format($ak->saldo_akhir, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                <tr class="bg-subtotal">
                    <td colspan="2" class="text-right">TOTAL BEBAN OPERASIONAL:</td>
                    <td class="text-right font-bold" style="font-family: monospace;">Rp {{ number_format($totalBeban, 0, ',', '.') }}</td>
                </tr>

                @php $surplusDefisit = $totalPendapatan - $totalBeban; @endphp
                <tr class="bg-total">
                    <td colspan="2" class="text-right">
                        {{ $surplusDefisit >= 0 ? 'SURPLUS BERSIH OPERASIONAL:' : 'DEFISIT BERSIH OPERASIONAL:' }}
                    </td>
                    <td class="text-right font-bold" style="font-family: monospace; color: {{ $surplusDefisit >= 0 ? '#059669' : '#e11d48' }};">
                        Rp {{ number_format($surplusDefisit, 0, ',', '.') }}
                    </td>
                </tr>
            </tbody>
        </table>

    {{-- KONTEN LAPORAN: NERACA SALDO --}}
    @elseif($jenis === 'neraca_saldo')
        <table>
            <thead>
                <tr>
                    <th class="text-center" style="width: 12%;">Kode Akun</th>
                    <th class="text-left">Nama Akun Perkiraan</th>
                    <th class="text-right" style="width: 22%;">Debit (Rp)</th>
                    <th class="text-right" style="width: 22%;">Kredit (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $semuaAkun = \App\Models\AkunKeuangan::orderBy('kode_akun')->get();
                    $totDeb = 0; $totKred = 0;
                @endphp
                @foreach($semuaAkun as $ak)
                    @php
                        $deb = $ak->saldo_normal === 'debit' ? $ak->saldo_akhir : 0;
                        $kred = $ak->saldo_normal === 'kredit' ? $ak->saldo_akhir : 0;
                        $totDeb += $deb; $totKred += $kred;
                    @endphp
                    <tr>
                        <td class="text-center font-bold" style="font-family: monospace;">{{ $ak->kode_akun }}</td>
                        <td>{{ $ak->nama_akun }} ({{ ucfirst($ak->kategori) }})</td>
                        <td class="text-right" style="font-family: monospace;">{{ $deb > 0 ? 'Rp ' . number_format($deb, 0, ',', '.') : '-' }}</td>
                        <td class="text-right" style="font-family: monospace;">{{ $kred > 0 ? 'Rp ' . number_format($kred, 0, ',', '.') : '-' }}</td>
                    </tr>
                @endforeach
                <tr class="bg-total">
                    <td colspan="2" class="text-right">TOTAL NERACA SALDO BERIMBANG:</td>
                    <td class="text-right font-bold" style="font-family: monospace;">Rp {{ number_format($totDeb, 0, ',', '.') }}</td>
                    <td class="text-right font-bold" style="font-family: monospace;">Rp {{ number_format($totKred, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

    {{-- KONTEN LAPORAN: ARUS KAS --}}
    @else
        <table>
            <thead>
                <tr>
                    <th class="text-left">Komponen Mutasi Kas & Bank</th>
                    <th class="text-right" style="width: 30%;">Nominal (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $kasAkun = \App\Models\AkunKeuangan::whereIn('kode_akun', ['1101', '1102', '1103'])->get();
                    $saldoAwalKas = $kasAkun->sum('saldo_awal');
                    $totDeb = $kasAkun->sum('total_debit');
                    $totKred = $kasAkun->sum('total_kredit');
                    $saldoAkhirKas = $saldoAwalKas + $totDeb - $totKred;
                @endphp
                <tr class="bg-subtotal"><td>I. SALDO AWAL KAS & BANK (01 Januari {{ $tahun }})</td><td class="text-right" style="font-family: monospace;">Rp {{ number_format($saldoAwalKas, 0, ',', '.') }}</td></tr>
                <tr><td style="padding-left: 20px;">Penerimaan Arus Kas Masuk (Pendapatan & Bantuan)</td><td class="text-right" style="font-family: monospace;">+ Rp {{ number_format($totDeb, 0, ',', '.') }}</td></tr>
                <tr><td style="padding-left: 20px;">Pengeluaran Arus Kas Keluar (Beban Operasional & Belanja)</td><td class="text-right" style="font-family: monospace;">- Rp {{ number_format($totKred, 0, ',', '.') }}</td></tr>
                <tr class="bg-total"><td>II. SALDO AKHIR KAS & BANK (31 Desember {{ $tahun }})</td><td class="text-right font-bold" style="font-family: monospace;">Rp {{ number_format($saldoAkhirKas, 0, ',', '.') }}</td></tr>
            </tbody>
        </table>
    @endif

    {{-- TANDA TANGAN PENGESAHAN RESMI --}}
    <table class="tanda-tangan">
        <tr>
            <td style="width: 50%;">
                Mengetahui,<br>
                <strong>Kepala {{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}</strong>
                <div class="space"></div>
                <strong><u>{{ setting('nama_pimpinan', 'Dara Agstiana, M.Pd.') }}</u></strong><br>
                NUPTK: 4839201948572019
            </td>
            <td style="width: 50%;">
                Dibuat Oleh,<br>
                <strong>Staf Tata Usaha & Bendahara</strong>
                <div class="space"></div>
                <strong><u>Natasya Dwi Putri</u></strong><br>
                Staf Administrasi Keuangan
            </td>
        </tr>
    </table>

</body>
</html>
