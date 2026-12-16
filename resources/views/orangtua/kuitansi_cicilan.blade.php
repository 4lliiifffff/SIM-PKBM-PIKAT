<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuitansi Tanda Terima Angsuran #{{ $riwayat->nomor_transaksi_bayar }} - SIMPIKAT</title>
    {{-- Favicon Standar Terpadu SIMPIKAT --}}
    @include('komponen.meta-favicon')
    @vite(['resources/css/app.css'])
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: white !important;
                padding: 0 !important;
            }
            .kuitansi-box {
                box-shadow: none !important;
                border: 1px solid #cbd5e1 !important;
            }
        }
    </style>
</head>
<body class="bg-slate-100 min-h-screen py-8 px-4 font-sans text-ink-900">

    @php
        /**
         * Helper konversi angka ke teks terbilang bahasa Indonesia.
         */
        if (!function_exists('terbilangAngka')) {
            function terbilangAngka($nilai) {
                $nilai = abs((float) $nilai);
                $huruf = ['', 'Satu', 'Dua', 'Tiga', 'Empat', 'Lima', 'Enam', 'Tujuh', 'Delapan', 'Sembilan', 'Sepuluh', 'Sebelas'];
                if ($nilai < 12) {
                    return $huruf[(int) $nilai];
                }
                if ($nilai < 20) {
                    return terbilangAngka($nilai - 10) . ' Belas';
                }
                if ($nilai < 100) {
                    $sisa = $nilai % 10;
                    return terbilangAngka((int)($nilai / 10)) . ' Puluh' . ($sisa ? ' ' . terbilangAngka($sisa) : '');
                }
                if ($nilai < 200) {
                    $sisa = $nilai - 100;
                    return 'Seratus' . ($sisa ? ' ' . terbilangAngka($sisa) : '');
                }
                if ($nilai < 1000) {
                    $sisa = $nilai % 100;
                    return terbilangAngka((int)($nilai / 100)) . ' Ratus' . ($sisa ? ' ' . terbilangAngka($sisa) : '');
                }
                if ($nilai < 2000) {
                    $sisa = $nilai - 1000;
                    return 'Seribu' . ($sisa ? ' ' . terbilangAngka($sisa) : '');
                }
                if ($nilai < 1000000) {
                    $sisa = $nilai % 1000;
                    return terbilangAngka((int)($nilai / 1000)) . ' Ribu' . ($sisa ? ' ' . terbilangAngka($sisa) : '');
                }
                if ($nilai < 1000000000) {
                    $sisa = $nilai % 1000000;
                    return terbilangAngka((int)($nilai / 1000000)) . ' Juta' . ($sisa ? ' ' . terbilangAngka($sisa) : '');
                }
                return (string) $nilai;
            }
        }

        $tagihan = $riwayat->tagihan;
        $murid = $tagihan?->murid;
        $terbilangTeks = terbilangAngka($riwayat->nominal_bayar) . ' Rupiah';
        $entitas = $tagihan?->entitasTujuan;
    @endphp

    {{-- Aksi Atas Layar --}}
    <div class="no-print max-w-2xl mx-auto mb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
        <a href="{{ route('orangtua.tagihan.index') }}" class="w-full sm:w-auto min-h-[44px] justify-center px-4 py-2 text-xs font-bold text-muted-600 bg-white border border-surface-border rounded-xl hover:bg-slate-50 transition-all inline-flex items-center gap-1.5">
            <x-komponen.ikon nama="arrow-left" kelas="w-4 h-4" />
            <span>Kembali ke Daftar Tagihan</span>
        </a>
        <button onclick="window.print()" class="w-full sm:w-auto min-h-[44px] justify-center px-4 py-2 text-xs font-bold text-white bg-navy-950 hover:bg-navy-900 rounded-xl shadow-xs transition-all inline-flex items-center gap-1.5">
            <x-komponen.ikon nama="printer" kelas="w-4 h-4" />
            <span>Cetak Kuitansi (Ctrl + P)</span>
        </button>
    </div>

    {{-- Kuitansi Box --}}
    <div class="kuitansi-box max-w-2xl mx-auto bg-white p-8 rounded-2xl shadow-sm border border-slate-300 relative overflow-hidden">
        
        {{-- Watermark Lunas / Angsuran --}}
        <div class="absolute -right-12 -top-12 w-48 h-48 pointer-events-none select-none opacity-10 flex items-center justify-center rotate-12">
            <span class="text-4xl font-black uppercase text-emerald-600 border-4 border-emerald-600 px-4 py-2 rounded-xl">ANGSURAN</span>
        </div>

        {{-- Header Kuitansi --}}
        <div class="flex items-center justify-between border-b-2 border-slate-900 pb-4 mb-5">
            <div class="flex items-center gap-3">
                <img src="{{ asset('img/logo-pkbm-pikat.png') }}" alt="Logo PKBM" class="w-12 h-12 object-contain" onerror="this.style.display='none'">
                <div>
                    <h1 class="text-sm font-black text-navy-950 uppercase tracking-tight">{{ strtoupper(setting('nama_lembaga', 'PKBM PINTAR BERBAKAT')) }}</h1>
                    <p class="text-[10px] text-muted-600">NPSN: {{ setting('npsn', 'P9985077') }} | Izin: {{ setting('sk_operasional', '0001/IPSPNFI/VI/2022/DPMPTSP') }}</p>
                    <p class="text-[9px] text-muted-500">{{ setting('alamat_lengkap', 'Jl. Moch. Toha No. 155/19A, Regol, Kota Bandung') }}</p>
                </div>
            </div>
            <div class="text-right">
                <span class="inline-block px-2.5 py-1 text-[11px] font-black uppercase tracking-wider bg-emerald-50 text-emerald-800 rounded-lg border border-emerald-200">
                    KUITANSI ANGSURAN KE-{{ $riwayat->cicilan_ke }}
                </span>
                <p class="font-mono text-xs font-bold text-slate-800 mt-1">#{{ $riwayat->nomor_transaksi_bayar }}</p>
                <p class="text-[10px] text-muted-500">Tgl: {{ $riwayat->tanggal_bayar ? $riwayat->tanggal_bayar->translatedFormat('d F Y') : date('d F Y') }}</p>
            </div>
        </div>

        {{-- Isi Kuitansi --}}
        <div class="space-y-3.5 text-xs">
            <div class="grid grid-cols-12 gap-2">
                <span class="col-span-4 text-muted-600">Telah Diterima Dari</span>
                <span class="col-span-8 font-bold text-ink-900">: {{ $riwayat->nama_pengirim ?? ($murid?->wali?->nama ?? 'Orang Tua / Wali') }}</span>
            </div>

            <div class="grid grid-cols-12 gap-2">
                <span class="col-span-4 text-muted-600">Untuk Murid</span>
                <span class="col-span-8 font-semibold text-ink-900">: {{ $murid?->nama_lengkap }} (NISN: {{ $murid?->nisn ?? '-' }})</span>
            </div>

            <div class="grid grid-cols-12 gap-2">
                <span class="col-span-4 text-muted-600">Program & Jenjang</span>
                <span class="col-span-8 text-ink-900">: {{ $murid?->program_pendidikan }} (Kelas {{ $murid?->tingkat_kelas ?? '-' }})</span>
            </div>

            <div class="grid grid-cols-12 gap-2">
                <span class="col-span-4 text-muted-600">Pos Tagihan Induk</span>
                <span class="col-span-8 font-semibold text-ink-900">: {{ $tagihan?->judul_tagihan }} {{ $tagihan?->uraian ? '(' . $tagihan->uraian . ')' : '' }} (Tagihan #{{ $tagihan?->nomor_tagihan }})</span>
            </div>

            <div class="grid grid-cols-12 gap-2">
                <span class="col-span-4 text-muted-600">Rekening Tujuan</span>
                <span class="col-span-8 text-ink-900">: {{ $entitas ? ($entitas->nama_bank . ' - ' . $entitas->nomor_rekening . ' a.n. ' . $entitas->atas_nama) : 'Bank BNI 8402584026 a.n. PKBM Pintar Berbakat' }}</span>
            </div>

            <div class="grid grid-cols-12 gap-2 bg-slate-50 p-2.5 rounded-xl border border-slate-200">
                <span class="col-span-4 text-muted-600 font-medium">Uang Sejumlah</span>
                <span class="col-span-8 font-bold italic text-ink-900">: "{{ $terbilangTeks }}"</span>
            </div>

            {{-- Rekap Saldo Pos Tagihan --}}
            <div class="p-3 bg-slate-50/80 rounded-xl border border-slate-200 grid grid-cols-3 gap-2 text-center">
                <div>
                    <span class="text-[10px] text-muted-500 block">Total Pos Tagihan</span>
                    <span class="font-mono text-xs font-semibold">Rp {{ number_format((float) $tagihan?->nominal_tagihan, 0, ',', '.') }}</span>
                </div>
                <div>
                    <span class="text-[10px] text-muted-500 block">Nominal Sah Diterima</span>
                    <span class="font-mono text-xs font-bold text-emerald-700">Rp {{ number_format((float) $riwayat->nominal_bayar, 0, ',', '.') }}</span>
                </div>
                <div>
                    <span class="text-[10px] text-muted-500 block">Sisa Pos Induk</span>
                    <span class="font-mono text-xs font-bold text-rose-700">Rp {{ number_format((float) $tagihan?->sisa_tagihan, 0, ',', '.') }}</span>
                </div>
            </div>

            {{-- Rincian Alokasi Otomatis Lintas Bulan (FIFO Waterfall) --}}
            @if($riwayat->relationLoaded('alokasiPembayaran') && $riwayat->alokasiPembayaran->isNotEmpty())
                <div class="p-3.5 bg-sky-50/60 rounded-xl border border-sky-200 space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[10px] font-black uppercase tracking-wider text-sky-900">
                            Rincian Alokasi Pembayaran Per Bulan (Otomatis FIFO)
                        </span>
                        <span class="text-[10px] font-bold text-sky-700">{{ $riwayat->alokasiPembayaran->count() }} Pos Bulan</span>
                    </div>
                    <table class="w-full text-[11px] border-collapse">
                        <thead>
                            <tr class="border-b border-sky-200 text-left text-sky-800">
                                <th class="py-1 font-bold">Pos Bulan</th>
                                <th class="py-1 font-bold">Keterangan Alokasi</th>
                                <th class="py-1 font-bold text-right">Nominal Dialokasikan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-sky-100">
                            @foreach($riwayat->alokasiPembayaran->sortBy('urutan_alokasi') as $alokasi)
                                @php
                                    $labelJenisAlokasi = match($alokasi->jenis_alokasi) {
                                        'tunggakan_lalu' => 'Pelunasan Tunggakan Lalu',
                                        'potong_bulan_depan' => 'Potongan Bulan Berikutnya',
                                        default => 'Pembayaran Bulan Berjalan',
                                    };
                                @endphp
                                <tr>
                                    <td class="py-1.5 font-semibold text-slate-900">{{ $alokasi->tagihan?->judul_tagihan ?? 'Pos Tagihan' }}</td>
                                    <td class="py-1.5 text-slate-600">{{ $labelJenisAlokasi }}</td>
                                    <td class="py-1.5 text-right font-mono font-bold text-emerald-700">Rp {{ number_format((float) $alokasi->nominal_dialokasikan, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            @if($riwayat->nominal_diajukan && abs((float) $riwayat->nominal_diajukan - (float) $riwayat->nominal_bayar) >= 1)
                <div class="p-2.5 rounded-xl bg-amber-50 border border-amber-200 text-[11px] text-amber-900">
                    Catatan Verifikasi: Nominal yang diajukan sebelumnya Rp {{ number_format((float) $riwayat->nominal_diajukan, 0, ',', '.') }}, disesuaikan menjadi nominal sah sesuai bukti transfer sebesar Rp {{ number_format((float) $riwayat->nominal_bayar, 0, ',', '.') }}.
                </div>
            @endif

            @if((float) ($riwayat->nominal_kelebihan_refund ?? 0) > 0)
                <div class="p-3 rounded-xl border text-[11px] {{ $riwayat->status_refund === 'sudah_dikembalikan' ? 'bg-sky-50 border-sky-200 text-sky-950' : 'bg-rose-50 border-rose-200 text-rose-950' }}">
                    <div class="font-bold">
                        Kelebihan Transfer untuk Pengembalian Dana (Refund): Rp {{ number_format((float) $riwayat->nominal_kelebihan_refund, 0, ',', '.') }}
                    </div>
                    <div class="mt-0.5">
                        Status Refund:
                        <strong>{{ $riwayat->status_refund === 'sudah_dikembalikan' ? 'Sudah Dikembalikan ke Orang Tua' : 'Menunggu Pengembalian oleh Tata Usaha' }}</strong>
                        @if($riwayat->refund_pada)
                            (pada {{ $riwayat->refund_pada->translatedFormat('d F Y') }})
                        @endif
                        @if($riwayat->refund_catatan)
                            | Catatan: {{ $riwayat->refund_catatan }}
                        @endif
                    </div>
                </div>
            @endif
        </div>

        {{-- Nominal Besar & Tanda Tangan --}}
        <div class="mt-6 pt-4 border-t border-slate-200 flex items-center justify-between">
            <div class="px-4 py-2.5 bg-emerald-50 border border-emerald-300 rounded-xl">
                <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-800 block">Jumlah Dibayar:</span>
                <span class="font-mono text-lg font-black text-emerald-900">
                    Rp {{ number_format((float) $riwayat->nominal_bayar, 0, ',', '.') }}
                </span>
            </div>

            <div class="text-center w-48">
                <p class="text-[11px] text-muted-600">Bandung, {{ date('d F Y') }}</p>
                <p class="text-[11px] font-bold text-ink-900">Tata Usaha & Keuangan,</p>
                
                <div class="my-1.5 relative flex items-center justify-center min-h-[50px]">
                    <img src="{{ asset('img/stempel-pikat.png') }}" alt="Stempel" class="w-14 absolute opacity-85" onerror="this.style.display='none'">
                    <span class="font-script text-base text-slate-700 relative z-10 italic">Lunas Terverifikasi</span>
                </div>

                <p class="text-[11px] font-semibold text-ink-900 underline">PKBM Pintar Berbakat</p>
            </div>
        </div>

    </div>

</body>
</html>
