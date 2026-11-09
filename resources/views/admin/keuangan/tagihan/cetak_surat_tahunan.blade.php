<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Rincian Kewajiban Administrasi Pendidikan - {{ $paket->murid?->nama_lengkap }}</title>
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
            <span class="w-3 h-3 rounded-full bg-emerald-500 animate-pulse"></span>
            <span class="text-xs font-bold text-ink-900">Format Resmi Standar PKBM Pintar Berbakat (Siap Cetak A4)</span>
        </div>
        <div class="flex items-center gap-2">
            <button onclick="window.history.back()" class="px-4 py-2 text-xs font-bold text-muted-600 bg-surface-muted hover:bg-slate-200 rounded-xl transition-all">
                Kembali
            </button>
            <button onclick="window.print()" class="px-4 py-2 text-xs font-bold text-white bg-navy-950 hover:bg-navy-900 rounded-xl shadow-xs transition-all flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                Cetak Surat (Ctrl + P)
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

        {{-- Tanggal & Nomor Surat --}}
        <div class="flex justify-end text-[10pt] mb-3">
            <p>Bandung, {{ $paket->tanggal_surat ? $paket->tanggal_surat->translatedFormat('d F Y') : date('d F Y') }}</p>
        </div>

        <div class="grid grid-cols-12 gap-1 text-[10pt] mb-4">
            <div class="col-span-2 font-medium">No</div>
            <div class="col-span-10">: {{ $paket->nomor_surat }}</div>
            <div class="col-span-2 font-medium">Perihal</div>
            <div class="col-span-10 font-bold">: Pemberitahuan Rincian Kewajiban Administrasi Pendidikan Tahun Ajaran {{ $paket->tahunAjaran?->nama ?? '2026/2027' }}</div>
            <div class="col-span-2 font-medium">Lampiran</div>
            <div class="col-span-10">: -</div>
        </div>

        {{-- Tujuan Surat --}}
        <div class="text-[10pt] mb-4">
            <p class="font-medium">Kepada Yth.</p>
            <p class="font-bold">Bapak/Ibu Orang Tua/Wali</p>
            <p class="font-bold">Ananda {{ $paket->murid?->nama_lengkap }}</p>
            <p>Di Tempat</p>
        </div>

        {{-- Paragraf Pembuka --}}
        <div class="text-[9.5pt] text-justify space-y-2 mb-4">
            <p>Dengan hormat,</p>
            <p>
                Sehubungan dengan dimulainya Tahun Ajaran {{ $paket->tahunAjaran?->nama ?? '2026/2027' }}, bersama ini kami sampaikan <strong>Rincian Kewajiban Administrasi Pendidikan</strong> atas nama murid sebagai pedoman pembayaran biaya pendidikan selama satu tahun ajaran.
            </p>
            <p>
                Pembayaran biaya pendidikan dilakukan sesuai dengan batas waktu yang tercantum pada tabel di bawah ini. Setelah melakukan pembayaran, mohon mengirimkan bukti transfer sebagai konfirmasi agar pembayaran dapat diverifikasi dan dicatat dalam administrasi sekolah.
            </p>
        </div>

        {{-- Data Murid --}}
        <div class="text-[9.5pt] mb-3 bg-slate-50/50 p-2.5 rounded-lg border border-slate-200">
            <p class="font-bold text-[10pt] mb-1">Data Murid</p>
            <div class="grid grid-cols-12 gap-1">
                <div class="col-span-2">Nama</div>
                <div class="col-span-10 font-bold">: {{ $paket->murid?->nama_lengkap }}</div>
                <div class="col-span-2">Kelas</div>
                <div class="col-span-10">: {{ $paket->murid?->tingkat_kelas ?? 'XII' }} ({{ $paket->murid?->tingkat_kelas === 'XII' ? 'Dua Belas' : ($paket->murid?->tingkat_kelas === 'XI' ? 'Sebelas' : 'Sepuluh') }})</div>
                <div class="col-span-2">Program</div>
                <div class="col-span-10">: {{ $paket->program_layanan ?? ($paket->murid?->program_pendidikan ?? 'Intensif - Distance Learning') }}</div>
            </div>
        </div>

        {{-- Tabel Rincian Kewajiban Administrasi Pendidikan (14 Baris Standar) --}}
        <p class="font-bold text-[10pt] mb-1.5">Rincian Kewajiban Administrasi Pendidikan</p>
        <table class="w-full border-collapse border border-black text-[9pt] mb-4">
            <thead>
                <tr class="bg-slate-100 text-center font-bold text-black">
                    <th class="border border-black py-1.5 px-2 w-8">No.</th>
                    <th class="border border-black py-1.5 px-3 text-left">Jenis Tagihan</th>
                    <th class="border border-black py-1.5 px-3 text-left">Uraian</th>
                    <th class="border border-black py-1.5 px-3 text-right">Total</th>
                    <th class="border border-black py-1.5 px-3 text-center">Rekening Tujuan</th>
                    <th class="border border-black py-1.5 px-3 text-center">Tenggat Pembayaran</th>
                </tr>
            </thead>
            <tbody>
                @forelse($paket->posTagihan as $pos)
                    @php
                        $isTidakAktif = $pos->status === 'tidak_aktif';
                    @endphp
                    <tr @class(['text-black', 'bg-slate-50 text-slate-400' => $isTidakAktif])>
                        <td class="border border-black py-1 px-2 text-center font-medium">{{ $pos->nomor_urut }}</td>
                        <td class="border border-black py-1 px-3 font-semibold">{{ $pos->judul_tagihan }}</td>
                        <td class="border border-black py-1 px-3 text-xs">
                            @if($isTidakAktif)
                                <span class="tracking-widest">XXXXXXXXXX</span>
                            @else
                                {{ $pos->uraian ?: '-' }}
                            @endif
                        </td>
                        <td class="border border-black py-1 px-3 text-right font-mono font-bold">
                            @if($isTidakAktif)
                                -
                            @else
                                Rp{{ number_format((float) $pos->nominal_tagihan, 0, ',', '.') }}
                            @endif
                        </td>
                        <td class="border border-black py-1 px-3 text-center font-medium text-xs">
                            @if($isTidakAktif)
                                -
                            @else
                                {{ $pos->entitasTujuan ? ($pos->entitasTujuan->nama_bank . ' - ' . ($pos->entitasTujuan->masuk_kas_sekolah ? 'PKBM' : 'Yayasan')) : 'BNI - PKBM' }}
                            @endif
                        </td>
                        <td class="border border-black py-1 px-3 text-center text-xs">
                            @if($isTidakAktif)
                                -
                            @else
                                {{ $pos->tanggal_jatuh_tempo ? $pos->tanggal_jatuh_tempo->translatedFormat('d F') : '-' }}
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="border border-black py-3 text-center text-muted-500">Belum ada rincian pos tagihan yang tercatat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Keterangan Rekening Pembayaran --}}
        <div class="text-[9pt] mb-3 bg-slate-50 p-2.5 rounded-lg border border-slate-300">
            <p class="font-bold mb-1">Keterangan Rekening Pembayaran</p>
            @php
                $daftarEntitasSurat = \App\Models\TagihanEntitasTujuan::aktif()->get();
            @endphp
            @foreach($daftarEntitasSurat as $ent)
                <p class="font-medium">
                    • <strong>{{ $ent->nama_bank }} No. Rekening: {{ $ent->nomor_rekening }}</strong> a.n. <strong>{{ $ent->atas_nama }}</strong> ({{ $ent->masuk_kas_sekolah ? 'SPP & Operasional Sekolah' : 'Biaya Semester Yayasan' }})
                </p>
            @endforeach
        </div>

        {{-- Paragraf Informasi Kartu SPP --}}
        <div class="text-[9pt] text-justify space-y-2 mb-6">
            <p>
                <em>Sebagai informasi, surat ini diterbitkan sebagai acuan pembayaran biaya pendidikan selama Tahun Ajaran {{ $paket->tahunAjaran?->nama ?? '2026/2027' }}. Oleh karena itu, mulai periode pembayaran berikutnya PKBM Pintar Berbakat tidak lagi menerbitkan surat tagihan secara berkala seperti sebelumnya. Setiap pembayaran yang telah diverifikasi akan dicatat pada <strong>Kartu SPP</strong> sebagai bukti administrasi pembayaran murid.</em>
            </p>
            <p>Demikian pemberitahuan ini kami sampaikan. Atas perhatian dan kerja sama Bapak/Ibu, kami ucapkan terima kasih.</p>
        </div>

        {{-- Tanda Tangan & Stempel Resmi Kepala PKBM --}}
        <div class="flex justify-end text-[10pt]">
            <div class="w-64 text-center">
                <p>Hormat kami,</p>
                <p class="font-bold">Kepala PKBM Pintar Berbakat,</p>
                
                {{-- Stempel & Tanda Tangan Digital --}}
                <div class="my-2 relative flex items-center justify-center min-h-[75px]">
                    <img src="{{ asset('img/stempel-pikat.png') }}" alt="Stempel PKBM" class="w-24 absolute opacity-85 object-contain" onerror="this.style.display='none'">
                    <img src="{{ asset('img/ttd-kepala-sekolah.png') }}" alt="TTD Kepala" class="w-28 relative z-10 object-contain" onerror="this.style.display='none'">
                </div>

                <p class="font-bold underline text-black">{{ nama_kepala_sekolah() }}</p>
            </div>
        </div>

    </div>

</body>
</html>
