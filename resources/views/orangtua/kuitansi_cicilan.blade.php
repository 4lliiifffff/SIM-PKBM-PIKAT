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
    <div class="no-print max-w-2xl mx-auto mb-4 flex items-center justify-between gap-3">
        <a href="{{ route('orangtua.tagihan.index') }}" class="px-4 py-2 text-xs font-bold text-muted-600 bg-white border border-surface-border rounded-xl hover:bg-slate-50 transition-all flex items-center gap-1.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Daftar Tagihan
        </a>
        <button onclick="window.print()" class="px-4 py-2 text-xs font-bold text-white bg-navy-950 hover:bg-navy-900 rounded-xl shadow-xs transition-all flex items-center gap-1.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
            </svg>
            Cetak Kuitansi (Ctrl + P)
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
                    <h1 class="text-sm font-black text-navy-950 uppercase tracking-tight">PKBM PINTAR BERBAKAT</h1>
                    <p class="text-[10px] text-muted-600">NPSN: P9985077 • Ijin: 0001/IPSPNFI/VI/2022/DPMPTSP</p>
                    <p class="text-[9px] text-muted-500">Jl. Moch. Toha No. 155/19A, Regol, Kota Bandung</p>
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
                    <span class="font-mono text-xs font-semibold">Rp{{ number_format((float) $tagihan?->nominal_tagihan, 0, ',', '.') }}</span>
                </div>
                <div>
                    <span class="text-[10px] text-muted-500 block">Angsuran Masuk Ini</span>
                    <span class="font-mono text-xs font-bold text-emerald-700">Rp{{ number_format((float) $riwayat->nominal_bayar, 0, ',', '.') }}</span>
                </div>
                <div>
                    <span class="text-[10px] text-muted-500 block">Sisa Kewajiban</span>
                    <span class="font-mono text-xs font-bold text-rose-700">Rp{{ number_format((float) $tagihan?->sisa_tagihan, 0, ',', '.') }}</span>
                </div>
            </div>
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
