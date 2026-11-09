<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Slip Gaji - {{ $penggajian->tutor ? $penggajian->tutor->nama : 'Tutor' }} - {{ date('F Y', mktime(0, 0, 0, $penggajian->periode_bulan, 1, $penggajian->periode_tahun)) }}</title>
    {{-- Favicon Standar Terpadu SIMPIKAT --}}
    @include('komponen.meta-favicon')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; padding: 0 !important; }
            .slip-sheet { box-shadow: none !important; border: none !important; width: 100% !important; margin: 0 !important; }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 font-sans p-4 sm:p-8 antialiased">
    {{-- Bilah Aksi Atas (Hanya Layar) --}}
    <div class="max-w-3xl mx-auto mb-4 flex items-center justify-between no-print">
        <a href="javascript:history.back()" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-slate-900 bg-white px-3 py-1.5 rounded-lg border border-slate-200 shadow-2xs">
            &larr; Kembali
        </a>
        <button onclick="window.print()" class="inline-flex items-center gap-1.5 text-xs font-semibold text-white bg-[#1B3A78] hover:bg-navy-900 px-4 py-1.5 rounded-lg shadow-2xs">
            Cetak Dokumen (A4)
        </button>
    </div>

    {{-- Lembar Cetak Slip Gaji Resmi A4 --}}
    <div class="slip-sheet max-w-3xl mx-auto bg-white border border-slate-200 rounded-2xl p-8 sm:p-10 shadow-sm">
        {{-- Kop Lembaga Resmi --}}
        <div class="flex items-center justify-between border-b-2 border-slate-800 pb-5 mb-6">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-[#1B3A78] text-white flex items-center justify-center font-bold text-xl tracking-wider shadow-xs">
                    PIKAT
                </div>
                <div>
                    <h2 class="text-lg font-bold text-slate-900 uppercase tracking-tight">
                        PKBM PINTAR BERBAKAT
                    </h2>
                    <p class="text-xs text-slate-600 font-medium leading-relaxed">
                        Pusat Kegiatan Belajar Masyarakat · Kesetaraan Paket A, B, dan C
                    </p>
                    <p class="text-[11px] text-slate-400 font-mono mt-0.5">
                        SK Operasional No. 421.1/040-Disdik/2020 · NPSN: P9984729
                    </p>
                </div>
            </div>
            <div class="text-right hidden sm:block">
                <span class="inline-block px-3 py-1 bg-slate-100 text-slate-700 font-mono font-bold text-[11px] rounded-lg border border-slate-200">
                    SLIP HONORARIUM
                </span>
                <p class="text-[11px] text-slate-500 font-mono mt-1">
                    No: SLP/{{ $penggajian->periode_tahun }}/{{ str_pad((string)$penggajian->periode_bulan, 2, '0', STR_PAD_LEFT) }}/{{ $penggajian->id }}
                </p>
            </div>
        </div>

        {{-- Judul Slip & Periode --}}
        <div class="text-center mb-6">
            <h1 class="text-base font-bold text-slate-900 uppercase tracking-wider">
                BUKTI PEMBAYARAN HONORARIUM TUTOR / PENDIDIK
            </h1>
            <p class="text-xs font-semibold text-[#1B3A78] mt-0.5">
                Periode: {{ date('F Y', mktime(0, 0, 0, $penggajian->periode_bulan, 1, $penggajian->periode_tahun)) }}
            </p>
        </div>

        {{-- Metadata Identitas Penerima --}}
        <div class="grid grid-cols-2 gap-4 p-4 bg-slate-50 rounded-xl border border-slate-200 text-xs mb-6">
            <div>
                <div class="text-slate-500">Nama Penerima:</div>
                <div class="font-bold text-slate-900 text-sm mt-0.5">
                    {{ $penggajian->tutor ? $penggajian->tutor->nama : '-' }}
                </div>
                <div class="text-[11px] text-slate-500 font-mono mt-0.5">
                    NIK / ID: {{ $penggajian->tutor ? ($penggajian->tutor->nik ?? '-') : '-' }}
                </div>
            </div>
            <div class="text-right">
                <div class="text-slate-500">Dasar Tarif SK:</div>
                <div class="font-semibold text-slate-800 mt-0.5">
                    {{ $penggajian->sk ? $penggajian->sk->judul_sk : 'SK Tarif Penggajian Tutor' }}
                </div>
                <div class="text-[11px] text-slate-500 font-mono mt-0.5">
                    No. SK: {{ $penggajian->sk ? $penggajian->sk->nomor_sk : '-' }}
                </div>
            </div>
        </div>

        {{-- Tabel Komponen Rincian Upah --}}
        <div class="overflow-x-auto mb-6">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-100 text-slate-700 border-y border-slate-200">
                        <th class="py-2.5 px-3 w-8 text-center">No</th>
                        <th class="py-2.5 px-3">Uraian Layanan & Komponen Tugas</th>
                        <th class="py-2.5 px-3 text-center">Volume</th>
                        <th class="py-2.5 px-3 text-right">Tarif Satuan (Rp)</th>
                        <th class="py-2.5 px-3 text-right">Subtotal (Rp)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($penggajian->details as $index => $detail)
                        <tr>
                            <td class="py-2.5 px-3 text-center font-mono text-slate-500">{{ $index + 1 }}</td>
                            <td class="py-2.5 px-3">
                                <div class="font-semibold text-slate-900">{{ $detail->nama_komponen }}</div>
                                <div class="text-[10px] text-slate-500 leading-tight mt-0.5">
                                    {{ strtoupper($detail->jenis_kegiatan ?? 'TUTORIAL') }}
                                    @if($detail->tanggal_kegiatan)
                                        | Tgl: {{ $detail->tanggal_kegiatan->format('d/m/Y') }}
                                    @endif
                                    @if($detail->durasi_menit)
                                        | Durasi: {{ $detail->durasi_menit }} mnt
                                    @endif
                                    @if($detail->is_abk)
                                        | <span class="text-amber-600 font-semibold">Kelas ABK</span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-2.5 px-3 text-center font-mono">
                                {{ $detail->volume }} {{ $detail->satuan }}
                            </td>
                            <td class="py-2.5 px-3 text-right font-mono text-slate-600">
                                {{ number_format($detail->nominal_satuan, 0, ',', '.') }}
                            </td>
                            <td class="py-2.5 px-3 text-right font-mono font-semibold {{ $detail->jenis === 'potongan' ? 'text-rose-600' : 'text-slate-900' }}">
                                {{ $detail->jenis === 'potongan' ? '-' : '' }}{{ number_format($detail->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-6 text-center text-slate-400">
                                Tidak ada rincian butir penggajian tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="border-t-2 border-slate-200 bg-slate-50 text-slate-800 font-semibold">
                        <td colspan="4" class="py-2.5 px-3 text-right">Total Honorarium Mengajar:</td>
                        <td class="py-2.5 px-3 text-right font-mono">
                            Rp {{ number_format($penggajian->total_honor_tutorial, 0, ',', '.') }}
                        </td>
                    </tr>
                    <tr class="bg-slate-50 text-slate-800 font-semibold">
                        <td colspan="4" class="py-2 px-3 text-right">Total Honor Tugas Tambahan:</td>
                        <td class="py-2 px-3 text-right font-mono">
                            Rp {{ number_format($penggajian->total_honor_tambahan, 0, ',', '.') }}
                        </td>
                    </tr>
                    @if($penggajian->total_potongan > 0)
                        <tr class="bg-slate-50 text-rose-600 font-semibold">
                            <td colspan="4" class="py-2 px-3 text-right">Potongan:</td>
                            <td class="py-2 px-3 text-right font-mono">
                                -Rp {{ number_format($penggajian->total_potongan, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endif
                    <tr class="border-t-2 border-slate-900 bg-slate-100 text-slate-900 font-bold text-sm">
                        <td colspan="4" class="py-3 px-3 text-right uppercase tracking-wider">
                            Total Bersih Diterima:
                        </td>
                        <td class="py-3 px-3 text-right font-mono text-[#1B3A78]">
                            Rp {{ number_format($penggajian->grand_total_diterima, 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        {{-- Tanda Tangan Pengesahan --}}
        <div class="grid grid-cols-2 gap-8 text-xs pt-8 border-t border-slate-200">
            <div class="text-center">
                <p class="text-slate-500 mb-16">Penerima Honorarium,</p>
                <p class="font-bold text-slate-900 underline">{{ $penggajian->tutor ? $penggajian->tutor->nama : '-' }}</p>
                <p class="text-[11px] text-slate-500 font-mono">Tutor / Pendidik</p>
            </div>
            <div class="text-center">
                <p class="text-slate-500 mb-16">
                    Bandung, {{ $penggajian->tanggal_bayar ? $penggajian->tanggal_bayar->translatedFormat('d F Y') : date('d F Y') }}<br>
                    Kepala PKBM Pintar Berbakat,
                </p>
                <p class="font-bold text-slate-900 underline">
                    {{ $penggajian->approver ? $penggajian->approver->nama : 'Kepala Sekolah' }}
                </p>
                <p class="text-[11px] text-slate-500 font-mono">Pimpinan Lembaga</p>
            </div>
        </div>

        {{-- Footer Validasi Dokumen --}}
        <div class="mt-8 pt-4 border-t border-slate-100 flex items-center justify-between text-[10px] text-slate-400 font-mono">
            <span>SIMPIKAT ERP Pendidikan Non-Formal</span>
            <span>Dokumen Resmi Diterbitkan Elektronik · Sah Tanpa Basah</span>
        </div>
    </div>
</body>
</html>
