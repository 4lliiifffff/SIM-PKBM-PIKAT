<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu Tagihan {{ $paket->label_semester }} - {{ $paket->murid?->nama_lengkap ?? 'Murid' }} - SIMPIKAT</title>
    @include('komponen.meta-favicon')
    @vite(['resources/css/app.css'])
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: #ffffff !important; padding: 0 !important; }
            .lembar-a4 { box-shadow: none !important; border: none !important; margin: 0 !important; max-width: 100% !important; }
        }
    </style>
</head>
<body class="bg-slate-100 min-h-screen py-8 px-4 font-sans text-slate-900">
    @php
        $murid = $paket->murid;
        $entitas = $paket->entitasTujuan;
        $namaLembaga = setting('nama_lembaga', 'PKBM Pintar Berbakat');
    @endphp

    <div class="no-print max-w-4xl mx-auto mb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
        <a href="javascript:history.back()" class="w-full sm:w-auto min-h-[44px] justify-center px-4 py-2 text-xs font-bold text-slate-700 bg-white border border-slate-200 rounded-xl hover:bg-slate-50 inline-flex items-center gap-1.5">
            <x-komponen.ikon nama="arrow-left" kelas="w-4 h-4" />
            <span>Kembali</span>
        </a>
        <button type="button" onclick="window.print()" class="w-full sm:w-auto min-h-[44px] justify-center px-4 py-2 text-xs font-bold text-white bg-navy-950 hover:bg-navy-900 rounded-xl inline-flex items-center gap-1.5 cursor-pointer">
            <x-komponen.ikon nama="printer" kelas="w-4 h-4" />
            <span>Cetak Kartu Semester (A4)</span>
        </button>
    </div>

    <div class="lembar-a4 max-w-4xl mx-auto bg-white p-6 sm:p-10 rounded-2xl shadow-sm border border-slate-300 space-y-6">
        {{-- Kop Lembaga --}}
        <div class="flex items-center justify-between gap-4 border-b-2 border-slate-900 pb-4">
            <div class="flex items-center gap-3.5">
                <img src="{{ asset('img/logo-pkbm-pikat.png') }}" alt="Logo PKBM" class="w-14 h-14 object-contain" onerror="this.style.display='none'">
                <div>
                    <h1 class="text-base font-black text-navy-950 uppercase tracking-tight">{{ strtoupper($namaLembaga) }}</h1>
                    <p class="text-[11px] text-slate-600">NPSN: {{ setting('npsn', 'P9985077') }} | Izin Operasional: {{ setting('sk_operasional', '0001/IPSPNFI/VI/2022/DPMPTSP') }}</p>
                    <p class="text-[10px] text-slate-500">{{ setting('alamat_lengkap', 'Jl. Moch. Toha No. 155/19A, Regol, Kota Bandung') }}</p>
                </div>
            </div>
            <div class="text-right">
                <span class="inline-block px-3 py-1 rounded-lg bg-navy-50 text-navy-900 border border-navy-200 text-[11px] font-black uppercase">
                    {{ $paket->isTagihanSemester() ? 'KARTU TAGIHAN SEMESTER (3 BULAN: 50% / 25% / 25%)' : 'KARTU TAGIHAN SPP (6 BULAN)' }}
                </span>
                <p class="font-mono text-xs font-bold text-slate-800 mt-1">#{{ $paket->nomor_surat }}</p>
                <p class="text-[10px] text-slate-500">Terbit: {{ $paket->tanggal_surat?->translatedFormat('d F Y') ?? date('d F Y') }}</p>
            </div>
        </div>

        {{-- Identitas Murid & Periode --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs">
            <div class="space-y-1.5">
                <div class="flex justify-between gap-2">
                    <span class="text-slate-500">Nama Murid</span>
                    <span class="font-bold text-slate-900">{{ $murid?->nama_lengkap ?? '-' }}</span>
                </div>
                <div class="flex justify-between gap-2">
                    <span class="text-slate-500">NISN / No. Induk</span>
                    <span class="font-mono font-semibold text-slate-800">{{ $murid?->nisn ?? $murid?->nomor_induk ?? '-' }}</span>
                </div>
                <div class="flex justify-between gap-2">
                    <span class="text-slate-500">Program &amp; Kelas</span>
                    <span class="font-semibold text-slate-800">{{ $murid?->program_pendidikan }} (Kelas {{ $murid?->tingkat_kelas ?? '-' }})</span>
                </div>
                <div class="flex justify-between gap-2">
                    <span class="text-slate-500">Orang Tua / Wali</span>
                    <span class="font-semibold text-slate-800">{{ $murid?->wali?->nama ?? '-' }}</span>
                </div>
            </div>
            <div class="space-y-1.5">
                <div class="flex justify-between gap-2">
                    <span class="text-slate-500">Periode Semester</span>
                    <span class="font-bold text-navy-900">{{ $paket->label_semester }}</span>
                </div>
                <div class="flex justify-between gap-2">
                    <span class="text-slate-500">Rentang Periode</span>
                    <span class="font-semibold text-slate-800">
                        {{ $paket->tanggal_mulai_semester?->translatedFormat('d M Y') ?? '-' }} s.d. {{ $paket->tanggal_akhir_semester?->translatedFormat('d M Y') ?? '-' }}
                    </span>
                </div>
                <div class="flex justify-between gap-2">
                    <span class="text-slate-500">Rekening Tujuan</span>
                    <span class="font-semibold text-slate-800 text-right">{{ $entitas ? "{$entitas->nama_bank} {$entitas->nomor_rekening}" : '-' }}</span>
                </div>
                <div class="flex justify-between gap-2">
                    <span class="text-slate-500">Atas Nama</span>
                    <span class="font-semibold text-slate-800">{{ $entitas?->atas_nama ?? $namaLembaga }}</span>
                </div>
            </div>
        </div>

        {{-- Tabel Rincian 6 Bulan --}}
        <table class="w-full text-xs border-collapse border border-slate-300">
            <thead>
                <tr class="bg-slate-900 text-white text-[10px] uppercase">
                    <th class="border border-slate-700 px-3 py-2 text-center w-10">No</th>
                    <th class="border border-slate-700 px-3 py-2 text-left">Bulan / Periode</th>
                    <th class="border border-slate-700 px-3 py-2 text-center">Jatuh Tempo</th>
                    <th class="border border-slate-700 px-3 py-2 text-right">Pokok Bulan</th>
                    <th class="border border-slate-700 px-3 py-2 text-right">Tunggakan Lalu</th>
                    <th class="border border-slate-700 px-3 py-2 text-right">Terbayar</th>
                    <th class="border border-slate-700 px-3 py-2 text-right">Sisa Bulan</th>
                    <th class="border border-slate-700 px-3 py-2 text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rincian['daftar_bulan'] as $idx => $bln)
                    <tr class="{{ $idx % 2 === 1 ? 'bg-slate-50/70' : 'bg-white' }}">
                        <td class="border border-slate-300 px-3 py-2 text-center font-mono">{{ $bln['nomor_urut'] }}</td>
                        <td class="border border-slate-300 px-3 py-2 font-bold">
                            {{ $bln['nama_bulan'] }} {{ $bln['periode_tahun'] }}
                            @if(!empty($bln['persentase_angsuran']))
                                <span class="ml-1 inline-block px-1.5 py-0.5 rounded bg-navy-50 text-navy-800 text-[9px] font-black">{{ (int) $bln['persentase_angsuran'] }}%</span>
                            @endif
                        </td>
                        <td class="border border-slate-300 px-3 py-2 text-center font-mono">{{ $bln['tagihan']->tanggal_jatuh_tempo?->format('d/m/Y') ?? '-' }}</td>
                        <td class="border border-slate-300 px-3 py-2 text-right font-mono">Rp {{ number_format($bln['nominal_pokok'], 0, ',', '.') }}</td>
                        <td class="border border-slate-300 px-3 py-2 text-right font-mono {{ ($bln['tunggakan_sebelumnya'] > 0 && $bln['sisa_bulan_ini'] > 0) ? 'text-rose-700 font-bold' : 'text-slate-400' }}">
                            {{ ($bln['tunggakan_sebelumnya'] > 0 && $bln['sisa_bulan_ini'] > 0) ? '+ Rp ' . number_format($bln['tunggakan_sebelumnya'], 0, ',', '.') : 'Rp 0' }}
                        </td>
                        <td class="border border-slate-300 px-3 py-2 text-right font-mono text-emerald-700 font-semibold">Rp {{ number_format($bln['terbayar'], 0, ',', '.') }}</td>
                        <td class="border border-slate-300 px-3 py-2 text-right font-mono font-bold {{ $bln['sisa_bulan_ini'] > 0 ? 'text-rose-700' : 'text-emerald-700' }}">Rp {{ number_format($bln['sisa_bulan_ini'], 0, ',', '.') }}</td>
                        <td class="border border-slate-300 px-3 py-2 text-center font-bold">{{ $bln['label_visual'] }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="bg-slate-100 font-black">
                    <td colspan="3" class="border border-slate-300 px-3 py-2.5 text-right uppercase">Total 1 Semester</td>
                    <td class="border border-slate-300 px-3 py-2.5 text-right font-mono">Rp {{ number_format($rincian['total_semester'], 0, ',', '.') }}</td>
                    <td class="border border-slate-300 px-3 py-2.5 text-right font-mono text-rose-700">Rp {{ number_format($rincian['tunggakan_berjalan'], 0, ',', '.') }}</td>
                    <td class="border border-slate-300 px-3 py-2.5 text-right font-mono text-emerald-700">Rp {{ number_format($rincian['total_terbayar'], 0, ',', '.') }}</td>
                    <td class="border border-slate-300 px-3 py-2.5 text-right font-mono text-rose-700">Rp {{ number_format($rincian['sisa_semester'], 0, ',', '.') }}</td>
                    <td class="border border-slate-300 px-3 py-2.5 text-center">{{ $rincian['bulan_lunas'] }}/{{ $rincian['total_bulan_aktif'] }} Lunas</td>
                </tr>
            </tfoot>
        </table>

        {{-- Ketentuan & Pengesahan --}}
        <div class="grid grid-cols-1 sm:grid-cols-12 gap-4 pt-3 text-[11px]">
            <div class="sm:col-span-7 p-3.5 rounded-xl bg-slate-50 border border-slate-200 space-y-1 text-slate-700">
                <div class="font-bold text-slate-900 uppercase text-[10px]">
                    {{ $paket->isTagihanSemester() ? 'Ketentuan Tagihan Semester (Maksimal 3 Bulan):' : 'Ketentuan Tagihan SPP (6 Bulan):' }}
                </div>
                <ul class="list-disc list-inside space-y-0.5 leading-relaxed">
                    @if($paket->isTagihanSemester())
                        <li>Tagihan semester diangsur maksimal 3 bulan dengan ketentuan 50% pada bulan pertama, 25% pada bulan kedua, dan 25% pada bulan ketiga.</li>
                        <li>Kekurangan pembayaran pada bulan pertama atau kedua akan menumpuk ke angsuran bulan berikutnya secara otomatis.</li>
                        <li>Apabila belum lunas melewati batas jatuh tempo angsuran bulan ketiga, akun murid ditangguhkan sementara dan aktif kembali otomatis setelah pelunasan terverifikasi.</li>
                    @else
                        <li>Tagihan SPP diterbitkan dalam jangka waktu 6 bulan; keterlambatan bulan sebelumnya terakumulasi ke bulan berikutnya sebagai tunggakan.</li>
                        <li>Kelebihan nominal transfer otomatis memotong tagihan SPP bulan berikutnya secara berurutan setelah verifikasi Tata Usaha.</li>
                        <li>Apabila tidak terdapat pembayaran selama 1 semester penuh, akses akun belajar murid ditangguhkan sementara dan aktif kembali otomatis setelah pembayaran terverifikasi.</li>
                    @endif
                </ul>
            </div>
            <div class="sm:col-span-5 text-center flex flex-col justify-between">
                <div>
                    <p>Bandung, {{ now()->translatedFormat('d F Y') }}</p>
                    <p class="font-bold text-slate-900">Tata Usaha &amp; Keuangan</p>
                </div>
                <div class="my-4 relative flex items-center justify-center min-h-[48px]">
                    <img src="{{ asset('img/stempel-pikat.png') }}" alt="Stempel Pengesahan" class="w-16 opacity-80" onerror="this.style.display='none'">
                </div>
                <p class="font-bold underline text-slate-900">{{ $namaLembaga }}</p>
            </div>
        </div>
    </div>
</body>
</html>
