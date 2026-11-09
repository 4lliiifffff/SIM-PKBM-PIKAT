<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lembar Rekapitulasi Kewajiban Tagihan Keluarga - {{ $wali->nama }}</title>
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
                margin: 0 !important;
                font-size: 11pt !important;
                color: #000 !important;
            }
            .surat-container {
                box-shadow: none !important;
                border: none !important;
                padding: 10mm 15mm !important;
                max-width: 100% !important;
            }
        }
    </style>
</head>
<body class="bg-slate-100 min-h-screen py-8 px-4 font-sans text-ink-900">

    {{-- Tombol Aksi Cetak di Layar --}}
    <div class="no-print max-w-[210mm] mx-auto mb-4 flex items-center justify-between gap-3 bg-white p-4 rounded-2xl shadow-xs border border-surface-border">
        <div class="flex items-center gap-2">
            <span class="w-3 h-3 rounded-full bg-navy-600 animate-pulse"></span>
            <span class="text-xs font-bold text-ink-900">Rekapitulasi Tagihan Terpadu Keluarga (Family Statement)</span>
        </div>
        <div class="flex items-center gap-2">
            <button onclick="window.history.back()" class="px-4 py-2 text-xs font-bold text-muted-600 bg-surface-muted hover:bg-slate-200 rounded-xl transition-all">
                Kembali
            </button>
            <button onclick="window.print()" class="px-4 py-2 text-xs font-bold text-white bg-navy-950 hover:bg-navy-900 rounded-xl shadow-xs transition-all flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                Cetak Dokumen (Ctrl + P)
            </button>
        </div>
    </div>

    {{-- Kertas Dokumen Surat A4 --}}
    <div class="surat-container max-w-[210mm] mx-auto bg-white p-10 sm:p-14 rounded-2xl shadow-md border border-surface-border text-[11pt] leading-relaxed text-black">
        
        {{-- KOP SURAT RESMI PKBM PINTAR BERBAKAT --}}
        <div class="border-b-4 border-double border-black pb-3 mb-5">
            <div class="flex items-center justify-between gap-4">
                <div class="w-24 shrink-0 text-center">
                    <img src="{{ asset('img/logo-pkbm-pikat.png') }}" alt="Logo PKBM" class="w-20 mx-auto object-contain" onerror="this.style.display='none'">
                </div>
                <div class="grow text-center">
                    <h3 class="text-xs sm:text-sm tracking-wider font-semibold uppercase text-black">PUSAT KEGIATAN BELAJAR MASYARAKAT (PKBM)</h3>
                    <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-black my-0.5">PINTAR BERBAKAT</h1>
                    <p class="text-[9pt] font-bold text-black tracking-wide">NPSN: P9985077</p>
                    <p class="text-[8.5pt] text-black">SK IJIN OPERASIONAL: 0001/IPSPNFI/VI/2022/DPMPTSP</p>
                    <p class="text-[8pt] text-black">JL. MOCH. TOHA NO. 155/19A, KEL. PUNGKUR, KEC. REGOL, KOTA BANDUNG</p>
                    <p class="text-[8pt] text-black">TELP. 022-42830900 E-MAIL: PINTARBERBAKAT.PKBM@GMAIL.COM</p>
                </div>
                <div class="w-24 shrink-0"></div>
            </div>
        </div>

        <div class="text-center mb-6">
            <h2 class="text-base font-black uppercase underline tracking-wide">LEMBAR REKAPITULASI KEWAJIBAN BIAYA PENDIDIKAN KELUARGA</h2>
            <p class="text-[9.5pt] text-muted-600">Pedoman Pembayaran Administrasi Seluruh Murid</p>
        </div>

        {{-- Identitas Orang Tua / Kepala Keluarga --}}
        <div class="grid grid-cols-12 gap-1 text-[10pt] mb-5 bg-slate-50 p-3 rounded-lg border border-slate-300">
            <div class="col-span-3 font-semibold">Nama Orang Tua / Wali</div>
            <div class="col-span-9 font-bold">: {{ $wali->nama }}</div>
            <div class="col-span-3 font-semibold">Nomor WhatsApp / Telp</div>
            <div class="col-span-9">: {{ $wali->nomor_wa ?? '-' }}</div>
            <div class="col-span-3 font-semibold">Jumlah Anak Terdaftar</div>
            <div class="col-span-9 font-bold">: {{ $daftarAnak->count() }} Murid</div>
        </div>

        @php
            $subtotalSekolahSemua = 0;
            $subtotalYayasanSemua = 0;
            $totalTerbayarSemua = 0;
        @endphp

        {{-- Perulangan Setiap Anak --}}
        @foreach($daftarAnak as $idx => $anak)
            @php
                $posAnak = $tagihanSemua->where('murid_id', $anak->id);
                $totalKewajibanAnak = $posAnak->sum('nominal_tagihan');
                $terbayarAnak = $posAnak->sum('total_terbayar');
                $sisaAnak = max(0, $totalKewajibanAnak - $terbayarAnak);
            @endphp
            <div class="mb-5">
                <div class="flex items-center justify-between border-b-2 border-black pb-1 mb-2">
                    <p class="font-bold text-[10pt]">
                        {{ $idx + 1 }}. Ananda {{ $anak->nama_lengkap }} ({{ $anak->program_pendidikan }} - Kelas {{ $anak->tingkat_kelas }})
                    </p>
                    <span class="text-xs font-mono font-bold">NISN: {{ $anak->nisn ?? '-' }}</span>
                </div>

                <table class="w-full border-collapse border border-black text-[8.5pt] mb-2">
                    <thead>
                        <tr class="bg-slate-100 text-center font-bold">
                            <th class="border border-black py-1 px-2 w-8">No</th>
                            <th class="border border-black py-1 px-2 text-left">Pos Tagihan</th>
                            <th class="border border-black py-1 px-2 text-left">Uraian / Periode</th>
                            <th class="border border-black py-1 px-2 text-right">Kewajiban</th>
                            <th class="border border-black py-1 px-2 text-right">Terbayar</th>
                            <th class="border border-black py-1 px-2 text-right">Sisa</th>
                            <th class="border border-black py-1 px-2 text-center">Rekening Tujuan</th>
                            <th class="border border-black py-1 px-2 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($posAnak as $t)
                            @php
                                $isSekolah = $t->entitasTujuan ? $t->entitasTujuan->masuk_kas_sekolah : true;
                                if ($isSekolah) {
                                    $subtotalSekolahSemua += (float) $t->nominal_tagihan;
                                } else {
                                    $subtotalYayasanSemua += (float) $t->nominal_tagihan;
                                }
                                $totalTerbayarSemua += (float) $t->total_terbayar;
                            @endphp
                            <tr>
                                <td class="border border-black py-0.5 px-2 text-center">{{ $loop->iteration }}</td>
                                <td class="border border-black py-0.5 px-2 font-medium">{{ $t->judul_tagihan }}</td>
                                <td class="border border-black py-0.5 px-2 text-muted-600">{{ $t->uraian ?: '-' }}</td>
                                <td class="border border-black py-0.5 px-2 text-right font-mono">Rp{{ number_format((float) $t->nominal_tagihan, 0, ',', '.') }}</td>
                                <td class="border border-black py-0.5 px-2 text-right font-mono text-emerald-700">Rp{{ number_format((float) $t->total_terbayar, 0, ',', '.') }}</td>
                                <td class="border border-black py-0.5 px-2 text-right font-mono font-bold text-rose-700">Rp{{ number_format((float) $t->sisa_tagihan, 0, ',', '.') }}</td>
                                <td class="border border-black py-0.5 px-2 text-center font-medium">{{ $isSekolah ? 'BNI - PKBM' : 'Mandiri - Yayasan' }}</td>
                                <td class="border border-black py-0.5 px-2 text-center font-bold text-[8pt]">{{ $t->label_status }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="border border-black py-2 text-center text-muted-500">Belum ada tagihan aktif untuk ananda ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endforeach

        {{-- Ringkasan Konsolidasi Per Rekening & Grand Total --}}
        <div class="mt-4 p-4 bg-slate-50 border-2 border-black rounded-xl text-[9.5pt]">
            <p class="font-black text-[10.5pt] mb-2 uppercase border-b border-black pb-1">Ringkasan Pembayaran Menurut Rekening Tujuan</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="p-3 bg-white border border-slate-300 rounded-lg">
                    <p class="font-bold text-navy-950">1. Pos Operasional Sekolah / SPP</p>
                    <p class="text-xs text-muted-600 mb-1">Bank BNI: <strong>8402584026</strong> a.n. PKBM Pintar Berbakat</p>
                    <p class="font-mono text-sm font-bold text-ink-900">Total: Rp{{ number_format($subtotalSekolahSemua, 0, ',', '.') }}</p>
                </div>
                <div class="p-3 bg-white border border-slate-300 rounded-lg">
                    <p class="font-bold text-navy-950">2. Pos Biaya Semester Yayasan</p>
                    <p class="text-xs text-muted-600 mb-1">Bank Mandiri: <strong>1300025509103</strong> a.n. Mitra Sauyunan</p>
                    <p class="font-mono text-sm font-bold text-ink-900">Total: Rp{{ number_format($subtotalYayasanSemua, 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="mt-3 pt-2 border-t border-black flex items-center justify-between font-bold text-[11pt]">
                <span>GRAND TOTAL KEWAJIBAN PENDIDIKAN KELUARGA:</span>
                <span class="font-mono text-base text-rose-700">Rp{{ number_format($subtotalSekolahSemua + $subtotalYayasanSemua, 0, ',', '.') }}</span>
            </div>
            <div class="flex items-center justify-between text-xs font-semibold text-emerald-800">
                <span>Total Sudah Disetujui / Terbayar:</span>
                <span class="font-mono">Rp{{ number_format($totalTerbayarSemua, 0, ',', '.') }}</span>
            </div>
            <div class="flex items-center justify-between text-xs font-bold text-navy-950">
                <span>Sisa Tunggakan Keseluruhan:</span>
                <span class="font-mono">Rp{{ number_format(max(0, ($subtotalSekolahSemua + $subtotalYayasanSemua) - $totalTerbayarSemua), 0, ',', '.') }}</span>
            </div>
        </div>

        {{-- Tanda Tangan & Stempel Resmi Kepala PKBM --}}
        <div class="flex justify-between items-end text-[10pt] mt-8">
            <div class="text-xs text-muted-600 max-w-[300px]">
                <p>Catatan:</p>
                <p>Bukti transfer dapat diunggah melalui portal orang tua masing-masing pada menu Tagihan & Pembayaran.</p>
            </div>
            <div class="w-60 text-center">
                <p>Bandung, {{ date('d F Y') }}</p>
                <p class="font-bold">Kepala PKBM Pintar Berbakat,</p>
                
                <div class="my-2 relative flex items-center justify-center min-h-[70px]">
                    <img src="{{ asset('img/stempel-pikat.png') }}" alt="Stempel PKBM" class="w-20 absolute opacity-85 object-contain" onerror="this.style.display='none'">
                    <img src="{{ asset('img/ttd-kepala-sekolah.png') }}" alt="TTD Kepala" class="w-24 relative z-10 object-contain" onerror="this.style.display='none'">
                </div>

                <p class="font-bold underline text-black">{{ nama_kepala_sekolah() }}</p>
            </div>
        </div>

    </div>

</body>
</html>
