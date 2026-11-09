<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan {{ strtoupper(str_replace('_', ' ', $jenis)) }} - {{ $labelPeriode }}</title>
    {{-- Favicon Standar Terpadu SIMPIKAT --}}
    @include('komponen.meta-favicon')
    <style>
        @page { size: A4 portrait; margin: 15mm 15mm 15mm 15mm; }
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 9.5pt; line-height: 1.4; color: #1e293b; margin: 0; padding: 0; }
        .kop-surat { text-align: center; border-bottom: 2.5px solid #0f172a; padding-bottom: 10px; margin-bottom: 16px; }
        .kop-surat h1 { font-size: 14pt; margin: 0 0 3px 0; font-weight: bold; text-transform: uppercase; color: #0f172a; letter-spacing: 0.5px; }
        .kop-surat h2 { font-size: 10.5pt; margin: 0 0 4px 0; color: #1b3a78; font-weight: bold; }
        .kop-surat p { font-size: 8.5pt; margin: 0; color: #64748b; }
        .judul-laporan { text-align: center; margin-bottom: 16px; }
        .judul-laporan h3 { font-size: 11.5pt; margin: 0 0 4px 0; text-transform: uppercase; text-decoration: underline; font-weight: bold; color: #0f172a; }
        .judul-laporan .periode { font-size: 9.5pt; color: #334155; font-weight: 600; }
        .judul-laporan .kategori-badge { display: inline-block; font-size: 8.5pt; background: #f1f5f9; padding: 2px 8px; border-radius: 4px; border: 1px solid #cbd5e1; margin-top: 4px; color: #475569; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        table, th, td { border: 1px solid #cbd5e1; }
        th { background-color: #f1f5f9; padding: 6px 8px; font-size: 8.5pt; text-transform: uppercase; font-weight: bold; color: #334155; }
        td { padding: 5px 8px; font-size: 8.5pt; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .text-left { text-align: left; }
        .font-bold { font-weight: bold; }
        .bg-subtotal { background-color: #f8fafc; font-weight: bold; }
        .bg-total { background-color: #e2e8f0; font-weight: bold; font-size: 9pt; }
        .box-terbilang { border: 1px dashed #94a3b8; background-color: #f8fafc; padding: 8px 12px; border-radius: 6px; font-size: 8.5pt; margin-top: 10px; margin-bottom: 20px; }
        .tanda-tangan { margin-top: 30px; width: 100%; border: none; }
        .tanda-tangan td { border: none; padding: 0; text-align: center; font-size: 9pt; }
        .tanda-tangan .space { height: 55px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>

    @php
        // Helper fungsi terbilang rupiah baku
        if (!function_exists('terbilangRupiah')) {
            function terbilangRupiah($angka) {
                $angka = abs((float)$angka);
                $baca = ['', 'Satu', 'Dua', 'Tiga', 'Empat', 'Lima', 'Enam', 'Tujuh', 'Delapan', 'Sembilan', 'Sepuluh', 'Sebelas'];
                if ($angka < 12) {
                    $kata = ' ' . $baca[(int)$angka];
                } elseif ($angka < 20) {
                    $kata = terbilangRupiah($angka - 10) . ' Belas';
                } elseif ($angka < 100) {
                    $kata = terbilangRupiah((int)($angka / 10)) . ' Puluh' . terbilangRupiah($angka % 10);
                } elseif ($angka < 200) {
                    $kata = ' Seratus' . terbilangRupiah($angka - 100);
                } elseif ($angka < 1000) {
                    $kata = terbilangRupiah((int)($angka / 100)) . ' Ratus' . terbilangRupiah($angka % 100);
                } elseif ($angka < 2000) {
                    $kata = ' Seribu' . terbilangRupiah($angka - 1000);
                } elseif ($angka < 1000000) {
                    $kata = terbilangRupiah((int)($angka / 1000)) . ' Ribu' . terbilangRupiah($angka % 1000);
                } elseif ($angka < 1000000000) {
                    $kata = terbilangRupiah((int)($angka / 1000000)) . ' Juta' . terbilangRupiah($angka % 1000000);
                } elseif ($angka < 1000000000000) {
                    $kata = terbilangRupiah((int)($angka / 1000000000)) . ' Miliar' . terbilangRupiah(fmod($angka, 1000000000));
                } else {
                    $kata = 'Nominal Terlalu Besar';
                }
                return trim($kata);
            }
        }
    @endphp

    {{-- Tombol Aksi di Layar Browser --}}
    <div class="no-print" style="background: #f8fafc; padding: 10px 16px; border-bottom: 1px solid #e2e8f0; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
        <span style="font-size: 8.5pt; color: #64748b;">
            Tampilan Dokumen Cetak Standar A4 | Silakan klik tombol di samping untuk mencetak atau menyimpan sebagai PDF.
        </span>
        <button onclick="window.print()" style="padding: 8px 18px; background: #1b3a78; color: #fff; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 9pt;">
            Cetak Dokumen / Simpan PDF
        </button>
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
                BUKU KAS UMUM (BKU) OPERASIONAL SATUAN PENDIDIKAN
            @elseif($jenis === 'masuk')
                REKAPITULASI PENERIMAAN KAS MASUK
            @elseif($jenis === 'keluar')
                REKAPITULASI PENGELUARAN KAS KELUAR
            @elseif($jenis === 'laba_rugi')
                LAPORAN LABA RUGI / SURPLUS-DEFISIT OPERASIONAL
            @elseif($jenis === 'neraca_saldo')
                NERACA SALDO (TRIAL BALANCE)
            @else
                LAPORAN ARUS KAS (CASH FLOW)
            @endif
        </h3>
        <div class="periode">{{ $labelPeriode }}</div>
        @if($kategoriTerpilih)
            <div class="kategori-badge">Filter Kategori: <strong>{{ $kategoriTerpilih->nama_label ?? $kategoriTerpilih->nama }}</strong></div>
        @endif
    </div>

    {{-- KONTEN LAPORAN: BUKU KAS UMUM (BKU) --}}
    @if($jenis === 'bku')
        <table>
            <thead>
                <tr>
                    <th class="text-center" style="width: 4%;">No</th>
                    <th class="text-center" style="width: 10%;">Tanggal</th>
                    <th class="text-center" style="width: 13%;">No. Transaksi</th>
                    <th class="text-left">Uraian Transaksi & Pihak Terkait</th>
                    <th class="text-right" style="width: 14%;">Penerimaan (Rp)</th>
                    <th class="text-right" style="width: 14%;">Pengeluaran (Rp)</th>
                    <th class="text-right" style="width: 15%;">Saldo (Rp)</th>
                </tr>
            </thead>
            <tbody>
                {{-- Baris Saldo Awal Kumulatif --}}
                <tr class="bg-subtotal">
                    <td class="text-center font-bold">-</td>
                    <td class="text-center font-bold">{{ $tanggalMulai->format('d/m/Y') }}</td>
                    <td class="text-center font-bold" style="font-family: monospace;">-</td>
                    <td class="font-bold">
                        SALDO AWAL KAS (Kumulatif sebelum {{ $tanggalMulai->format('d/m/Y') }})
                    </td>
                    <td class="text-right" style="font-family: monospace;">-</td>
                    <td class="text-right" style="font-family: monospace;">-</td>
                    <td class="text-right font-bold" style="font-family: monospace; color: {{ $saldoAwal >= 0 ? '#1b3a78' : '#e11d48' }};">
                        {{ number_format($saldoAwal, 0, ',', '.') }}
                    </td>
                </tr>

                @php
                    $saldoBerjalan = $saldoAwal;
                @endphp
                @forelse($daftarKas as $idx => $k)
                    @php
                        if ($k->jenis === 'masuk') {
                            $saldoBerjalan += $k->nominal;
                        } else {
                            $saldoBerjalan -= $k->nominal;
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
                        <td colspan="7" class="text-center" style="padding: 14px; color: #94a3b8;">
                            Tidak ada catatan transaksi kas pada periode ini.
                        </td>
                    </tr>
                @endforelse

                <tr class="bg-total">
                    <td colspan="4" class="text-right font-bold">TOTAL MUTASI PERIODE & SALDO AKHIR KAS:</td>
                    <td class="text-right font-bold" style="font-family: monospace;">Rp {{ number_format($totalMasukPeriode, 0, ',', '.') }}</td>
                    <td class="text-right font-bold" style="font-family: monospace;">Rp {{ number_format($totalKeluarPeriode, 0, ',', '.') }}</td>
                    <td class="text-right font-bold" style="font-family: monospace; color: {{ $saldoAkhir >= 0 ? '#059669' : '#e11d48' }};">
                        Rp {{ number_format($saldoAkhir, 0, ',', '.') }}
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="box-terbilang">
            <strong>Terbilang Saldo Akhir Kas:</strong>
            <em>{{ $saldoAkhir < 0 ? 'Minus ' : '' }}{{ terbilangRupiah($saldoAkhir) }} Rupiah</em>
        </div>

    {{-- KONTEN LAPORAN: PENERIMAAN KAS MASUK SAJA --}}
    @elseif($jenis === 'masuk')
        <table>
            <thead>
                <tr>
                    <th class="text-center" style="width: 5%;">No</th>
                    <th class="text-center" style="width: 12%;">Tanggal</th>
                    <th class="text-center" style="width: 16%;">No. Transaksi</th>
                    <th class="text-left">Kategori & Uraian Penerimaan</th>
                    <th class="text-left" style="width: 20%;">Diterima Dari</th>
                    <th class="text-right" style="width: 18%;">Jumlah (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($daftarKas as $idx => $k)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td class="text-center">{{ $k->tanggal ? $k->tanggal->format('d/m/Y') : '-' }}</td>
                        <td class="text-center" style="font-family: monospace;">{{ $k->nomor_transaksi }}</td>
                        <td>
                            <strong>[{{ $k->label_kategori }}]</strong> {{ $k->keterangan }}
                        </td>
                        <td>{{ $k->nama_pihak ?: '-' }}</td>
                        <td class="text-right font-bold" style="font-family: monospace;">
                            {{ number_format($k->nominal, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center" style="padding: 14px; color: #94a3b8;">
                            Tidak ada catatan penerimaan kas masuk pada periode ini.
                        </td>
                    </tr>
                @endforelse
                <tr class="bg-total">
                    <td colspan="5" class="text-right font-bold">TOTAL PENERIMAAN KAS MASUK:</td>
                    <td class="text-right font-bold" style="font-family: monospace; color: #059669;">
                        Rp {{ number_format($totalMasukPeriode, 0, ',', '.') }}
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="box-terbilang">
            <strong>Terbilang Total Penerimaan:</strong>
            <em>{{ terbilangRupiah($totalMasukPeriode) }} Rupiah</em>
        </div>

    {{-- KONTEN LAPORAN: PENGELUARAN KAS KELUAR SAJA --}}
    @elseif($jenis === 'keluar')
        <table>
            <thead>
                <tr>
                    <th class="text-center" style="width: 5%;">No</th>
                    <th class="text-center" style="width: 12%;">Tanggal</th>
                    <th class="text-center" style="width: 16%;">No. Transaksi</th>
                    <th class="text-left">Kategori & Uraian Pengeluaran</th>
                    <th class="text-left" style="width: 20%;">Diserahkan Kepada</th>
                    <th class="text-right" style="width: 18%;">Jumlah (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($daftarKas as $idx => $k)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td class="text-center">{{ $k->tanggal ? $k->tanggal->format('d/m/Y') : '-' }}</td>
                        <td class="text-center" style="font-family: monospace;">{{ $k->nomor_transaksi }}</td>
                        <td>
                            <strong>[{{ $k->label_kategori }}]</strong> {{ $k->keterangan }}
                        </td>
                        <td>{{ $k->nama_pihak ?: '-' }}</td>
                        <td class="text-right font-bold" style="font-family: monospace;">
                            {{ number_format($k->nominal, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center" style="padding: 14px; color: #94a3b8;">
                            Tidak ada catatan pengeluaran kas keluar pada periode ini.
                        </td>
                    </tr>
                @endforelse
                <tr class="bg-total">
                    <td colspan="5" class="text-right font-bold">TOTAL PENGELUARAN KAS KELUAR:</td>
                    <td class="text-right font-bold" style="font-family: monospace; color: #e11d48;">
                        Rp {{ number_format($totalKeluarPeriode, 0, ',', '.') }}
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="box-terbilang">
            <strong>Terbilang Total Pengeluaran:</strong>
            <em>{{ terbilangRupiah($totalKeluarPeriode) }} Rupiah</em>
        </div>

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
                <tr class="bg-subtotal"><td colspan="3">I. PENDAPATAN OPERASIONAL LEMBAGA</td></tr>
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

        <div class="box-terbilang">
            <strong>Terbilang {{ $surplusDefisit >= 0 ? 'Surplus' : 'Defisit' }} Bersih:</strong>
            <em>{{ $surplusDefisit < 0 ? 'Minus ' : '' }}{{ terbilangRupiah($surplusDefisit) }} Rupiah</em>
        </div>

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
                <tr class="bg-subtotal">
                    <td>I. SALDO AWAL KAS (Kumulatif sebelum {{ $tanggalMulai->format('d/m/Y') }})</td>
                    <td class="text-right" style="font-family: monospace;">Rp {{ number_format($saldoAwal, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td style="padding-left: 20px;">Penerimaan Kas Masuk Periode Ini</td>
                    <td class="text-right" style="font-family: monospace;">+ Rp {{ number_format($totalMasukPeriode, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td style="padding-left: 20px;">Pengeluaran Kas Keluar Periode Ini</td>
                    <td class="text-right" style="font-family: monospace;">- Rp {{ number_format($totalKeluarPeriode, 0, ',', '.') }}</td>
                </tr>
                <tr class="bg-total">
                    <td>II. SALDO AKHIR KAS PERIODE (per {{ $tanggalSelesai->format('d/m/Y') }})</td>
                    <td class="text-right font-bold" style="font-family: monospace; color: {{ $saldoAkhir >= 0 ? '#059669' : '#e11d48' }};">
                        Rp {{ number_format($saldoAkhir, 0, ',', '.') }}
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="box-terbilang">
            <strong>Terbilang Saldo Akhir Kas:</strong>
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
