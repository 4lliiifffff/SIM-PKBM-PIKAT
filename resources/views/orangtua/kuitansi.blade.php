<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuitansi Pelunasan #{{ $tagihan->nomor_tagihan }} - SIMPIKAT</title>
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
                if ($nilai < 1000000000000) {
                    $sisa = $nilai % 1000000000;
                    return terbilangAngka((int)($nilai / 1000000000)) . ' Miliar' . ($sisa ? ' ' . terbilangAngka($sisa) : '');
                }
                return (string) $nilai;
            }
        }

        $murid = $tagihan->murid;
        $wali = ($murid && $murid->wali) ? $murid->wali->nama : 'Orang Tua / Wali';
        $nominal = $tagihan->nominal_dibayar ?: $tagihan->nominal_tagihan;
        $kas = $tagihan->transaksiKas;
    @endphp

    {{-- Tombol Aksi di Atas (Sembunyi saat cetak) --}}
    <div class="max-w-3xl mx-auto mb-6 flex items-center justify-between no-print">
        <a href="{{ route('orangtua.tagihan.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-muted-600 hover:text-ink-900 bg-white px-3.5 py-2 rounded-xl border border-surface-border shadow-xs transition-colors">
            <x-komponen.ikon nama="chevron-left" kelas="w-4 h-4" />
            Kembali ke Daftar Tagihan
        </a>

        <div class="flex items-center gap-2">
            <button
                type="button"
                onclick="window.print()"
                class="inline-flex items-center gap-1.5 text-xs font-bold text-white bg-navy-950 hover:bg-navy-900 px-4 py-2 rounded-xl shadow-xs transition-colors"
            >
                <x-komponen.ikon nama="printer" kelas="w-4 h-4" />
                Cetak Kuitansi Resmi (A4)
            </button>
        </div>
    </div>

    {{-- Lembar Kuitansi Fisik --}}
    <div class="max-w-3xl mx-auto bg-white border border-slate-300 rounded-3xl p-8 sm:p-10 shadow-lg kuitansi-box relative overflow-hidden">
        
        {{-- Stempel Lunas Watermark --}}
        <div class="absolute right-8 top-28 pointer-events-none opacity-20 rotate-[-15deg]">
            <div class="border-4 border-emerald-600 rounded-2xl px-6 py-2 text-center text-emerald-700 font-black tracking-widest text-3xl uppercase">
                LUNAS
            </div>
        </div>

        {{-- Kop Lembaga --}}
        <div class="flex items-center justify-between border-b-2 border-navy-950 pb-5 mb-6">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-navy-950 text-white flex items-center justify-center font-black text-xl tracking-tighter">
                    PKBM
                </div>
                <div>
                    <h2 class="text-xl font-black text-navy-950 tracking-tight leading-none">{{ strtoupper(setting('nama_lembaga', 'PKBM PINTAR BERBAKAT')) }}</h2>
                    <p class="text-xs font-semibold text-slate-600 mt-1">Pusat Kegiatan Belajar Masyarakat - Pendidikan Kesetaraan Paket A, B, dan C</p>
                    <p class="text-[11px] text-slate-500">NPSN: {{ setting('npsn', 'P9985077') }} &bull; {{ setting('alamat_lengkap', 'Jl. Moch. Toha No. 155/19A, Regol, Kota Bandung') }}</p>
                </div>
            </div>

            <div class="text-right">
                <div class="text-[10px] uppercase font-bold tracking-wider text-muted-500">Nomor Kuitansi:</div>
                <div class="font-mono font-black text-base text-navy-950">KUI-{{ $tagihan->nomor_tagihan }}</div>
                <div class="text-[11px] text-muted-500 mt-0.5">
                    Tanggal: {{ $tagihan->dikonfirmasi_pada ? $tagihan->dikonfirmasi_pada->translatedFormat('d F Y') : date('d F Y') }}
                </div>
            </div>
        </div>

        {{-- Judul Dokumen --}}
        <div class="text-center my-4">
            <h1 class="text-lg font-black tracking-wider uppercase text-navy-950 inline-block border-b-2 border-navy-950 pb-0.5">
                TANDA BUKTI PEMBAYARAN RESMI
            </h1>
        </div>

        {{-- Rincian Transaksi Kuitansi --}}
        <div class="space-y-4 my-6 text-sm">
            <div class="grid grid-cols-12 gap-2 py-1.5 border-b border-slate-100">
                <div class="col-span-4 font-semibold text-slate-600">Telah Diterima Dari</div>
                <div class="col-span-1 text-center font-bold text-slate-400">:</div>
                <div class="col-span-7 font-bold text-ink-900">{{ $wali }}</div>
            </div>

            <div class="grid grid-cols-12 gap-2 py-1.5 border-b border-slate-100">
                <div class="col-span-4 font-semibold text-slate-600">Nama Murid</div>
                <div class="col-span-1 text-center font-bold text-slate-400">:</div>
                <div class="col-span-7 font-bold text-ink-900">
                    {{ $murid ? $murid->nama_lengkap : 'Murid' }}
                    <span class="text-xs font-normal text-slate-500 block">
                        NISN: {{ $murid->nisn ?? '-' }} &bull; Program: {{ $murid->program_pendidikan ?? '-' }} (Kelas {{ $murid->tingkat_kelas ?? '-' }})
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-12 gap-2 py-1.5 border-b border-slate-100">
                <div class="col-span-4 font-semibold text-slate-600">Untuk Pembayaran</div>
                <div class="col-span-1 text-center font-bold text-slate-400">:</div>
                <div class="col-span-7 font-semibold text-ink-900">
                    {{ $tagihan->judul_tagihan }}
                    @if($tagihan->kategoriLabel)
                        <span class="text-xs text-slate-500 block">Pos: {{ $tagihan->kategoriLabel->nama_label }}</span>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-12 gap-2 py-2 border-b border-slate-100">
                <div class="col-span-4 font-semibold text-slate-600">Uang Sejumlah (Terbilang)</div>
                <div class="col-span-1 text-center font-bold text-slate-400">:</div>
                <div class="col-span-7 italic font-bold text-navy-950 bg-slate-50 p-2.5 rounded-xl border border-slate-200">
                    "{{ terbilangAngka($nominal) }} Rupiah"
                </div>
            </div>

            <div class="grid grid-cols-12 gap-2 py-1.5 border-b border-slate-100">
                <div class="col-span-4 font-semibold text-slate-600">Metode & Referensi Kas</div>
                <div class="col-span-1 text-center font-bold text-slate-400">:</div>
                <div class="col-span-7 text-xs text-ink-900">
                    Transfer Bank {{ $tagihan->bank_pengirim ?? '-' }}
                    @if($kas)
                        &bull; Tercatat di Buku Kas Masuk (#{{ $kas->nomor_transaksi }})
                    @endif
                </div>
            </div>
        </div>

        {{-- Kotak Jumlah Nominal & Tanda Tangan --}}
        <div class="mt-8 pt-6 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-6">
            {{-- Nominal Kotak Besar --}}
            <div class="bg-navy-950 text-white p-4 rounded-2xl border border-navy-900 text-center min-w-[220px]">
                <div class="text-[10px] uppercase font-bold tracking-widest text-amber-400 mb-0.5">Jumlah Dibayarkan</div>
                <div class="font-mono text-2xl font-black">
                    Rp {{ number_format($nominal, 0, ',', '.') }}
                </div>
                <div class="text-[10px] text-emerald-400 font-bold uppercase mt-1 flex items-center justify-center gap-1"><x-komponen.ikon nama="centang" kelas="w-3.5 h-3.5" /> LUNAS RESMI</div>
            </div>

            {{-- Kolom Pengesahan / Tanda Tangan --}}
            <div class="text-center space-y-1">
                <div class="text-xs text-slate-500">
                    Diverifikasi & Diterbitkan Oleh Staf TU:
                </div>
                <div class="font-bold text-sm text-ink-900 mt-12 border-b border-slate-300 pb-1">
                    {{ $tagihan->verifikator ? $tagihan->verifikator->nama : 'Tata Usaha SIMPIKAT' }}
                </div>
                <div class="text-[10px] text-slate-400 font-mono">
                    Dokumen Sah Sistem Terintegrasi SIMPIKAT
                </div>
            </div>
        </div>

        {{-- Footer Keabsahan Dokumen --}}
        <div class="mt-10 pt-4 border-t border-slate-200 text-center text-[10px] text-slate-400">
            Kuitansi ini diterbitkan secara elektronik oleh Sistem Informasi Manajemen PKBM Pintar Berbakat (SIMPIKAT). Keabsahan pembayaran tercatat langsung pada Buku Kas Umum Lembaga.
        </div>
    </div>

</body>
</html>
