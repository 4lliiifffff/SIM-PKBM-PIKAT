<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Slip Gaji - {{ $penggajian->tutor->nama }} - {{ \Carbon\Carbon::create(2024, $penggajian->periode_bulan, 1)->translatedFormat('F') }} {{ $penggajian->periode_tahun }}</title>
    {{-- Favicon Standar Terpadu SIMPIKAT --}}
    @include('komponen.meta-favicon')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @media print {
            body {
                background: white !important;
                padding: 0 !important;
            }
            .no-print {
                display: none !important;
            }
            .print-container {
                box-shadow: none !important;
                border: none !important;
                margin: 0 !important;
                max-width: 100% !important;
                padding: 0 !important;
            }
        }
    </style>
</head>
<body class="bg-slate-100 min-h-screen py-8 px-4 font-sans text-slate-800 antialiased">

    {{-- Floating Action Bar for Web View --}}
    <div class="max-w-3xl mx-auto mb-6 flex items-center justify-between no-print">
        <a href="{{ route('admin.penggajian.detail', $penggajian->id) }}" class="inline-flex items-center gap-2 px-4 py-2 text-xs font-bold text-slate-700 bg-white hover:bg-slate-50 rounded-xl border border-slate-200 shadow-xs transition-colors">
            <span>&larr; Kembali ke Rincian</span>
        </a>
        <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 px-5 py-2 text-xs font-bold text-white bg-navy-900 hover:bg-navy-800 rounded-xl shadow-sm transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            <span>Cetak Dokumen (A4)</span>
        </button>
    </div>

    {{-- Main Printable Document --}}
    <div class="max-w-3xl mx-auto bg-white p-8 sm:p-12 rounded-2xl border border-slate-200 shadow-lg print-container">

        {{-- Kop Surat PKBM Pintar Berbakat --}}
        <div class="border-b-2 border-slate-900 pb-4 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-xl bg-navy-950 text-white font-black flex items-center justify-center text-xl flex-shrink-0">
                    PB
                </div>
                <div>
                    <h2 class="text-base font-extrabold uppercase tracking-tight text-slate-900 leading-snug">PKBM PINTAR BERBAKAT</h2>
                    <p class="text-[11px] text-slate-500 font-medium leading-tight">Pusat Kegiatan Belajar Masyarakat Pendidikan Kesetaraan Paket A, B, & C</p>
                    <p class="text-[10px] text-slate-400">Kota Bandung, Jawa Barat | Sistem Informasi Manajemen SIMPIKAT</p>
                </div>
            </div>
            <div class="text-right">
                <span class="inline-block px-2.5 py-1 rounded text-[10px] font-bold uppercase tracking-wider bg-slate-100 text-slate-700 border border-slate-200">
                    SLIP HONORARIUM
                </span>
                <div class="text-[10px] text-slate-400 mt-1">Ref: #PAY-{{ str_pad((string)$penggajian->id, 5, '0', STR_PAD_LEFT) }}</div>
            </div>
        </div>

        {{-- Header Judul Dokumen --}}
        <div class="text-center py-5">
            <h1 class="text-lg font-black text-slate-900 tracking-wide uppercase">SLIP PENERIMAAN HONORARIUM TUTOR</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Periode: <strong>{{ \Carbon\Carbon::create(2024, $penggajian->periode_bulan, 1)->translatedFormat('F') }} {{ $penggajian->periode_tahun }}</strong>
            </p>
        </div>

        {{-- Metadata Penerima & Dasar SK --}}
        <div class="bg-slate-50 rounded-xl p-4 border border-slate-200 grid grid-cols-2 gap-4 text-xs mb-6">
            <div>
                <table class="w-full">
                    <tr>
                        <td class="text-slate-500 py-0.5 w-28">Nama Pendidik</td>
                        <td class="text-slate-900 font-bold py-0.5">: {{ $penggajian->tutor->nama }}</td>
                    </tr>
                    <tr>
                        <td class="text-slate-500 py-0.5">Email / Kontak</td>
                        <td class="text-slate-700 py-0.5">: {{ $penggajian->tutor->email ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-slate-500 py-0.5">Status Penggajian</td>
                        <td class="text-slate-900 font-semibold py-0.5">: {{ ucfirst($penggajian->status) }}</td>
                    </tr>
                </table>
            </div>
            <div>
                <table class="w-full">
                    <tr>
                        <td class="text-slate-500 py-0.5 w-28">Dasar SK Tarif</td>
                        <td class="text-slate-900 font-bold py-0.5">: {{ $penggajian->sk->nomor_sk ?? 'SK Standar' }}</td>
                    </tr>
                    <tr>
                        <td class="text-slate-500 py-0.5">Total Jam Mengajar</td>
                        <td class="text-slate-900 font-bold py-0.5">: {{ round($penggajian->total_menit_mengajar / 60, 1) }} Jam ({{ $penggajian->total_menit_mengajar }} mnt)</td>
                    </tr>
                    <tr>
                        <td class="text-slate-500 py-0.5">Tanggal Cetak</td>
                        <td class="text-slate-700 py-0.5">: {{ now()->translatedFormat('d F Y') }}</td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- Tabel Rincian Komponen Honorarium --}}
        <div class="border border-slate-200 rounded-xl overflow-hidden mb-6">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-100 text-slate-700 font-bold uppercase tracking-wider text-[10px] border-b border-slate-200">
                    <tr>
                        <th class="p-3 w-8 text-center">No</th>
                        <th class="p-3">Uraian Tugas / Komponen Upah</th>
                        <th class="p-3 text-center">Volume</th>
                        <th class="p-3 text-right">Tarif Satuan (Rp)</th>
                        <th class="p-3 text-right">Subtotal (Rp)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @php $no = 1; @endphp
                    @forelse($penggajian->details as $item)
                        <tr>
                            <td class="p-3 text-center text-slate-400 font-medium">{{ $no++ }}</td>
                            <td class="p-3">
                                <div class="font-bold text-slate-900">
                                    {{ $item->deskripsi ?? ucfirst($item->jenis_kegiatan) }}
                                </div>
                                <div class="text-[10px] text-slate-400">
                                    {{ strtoupper($item->jenis_kegiatan) }}
                                    @if($item->tanggal_kegiatan)
                                        | Tgl: {{ $item->tanggal_kegiatan->format('d/m/Y') }}
                                    @endif
                                    @if($item->durasi_menit)
                                        | Durasi: {{ $item->durasi_menit }} mnt
                                    @endif
                                    @if($item->is_abk)
                                        | <span class="text-amber-600 font-semibold">Kelas ABK</span>
                                    @endif
                                </div>
                            </td>
                            <td class="p-3 text-center font-semibold text-slate-800">{{ $item->volume }}</td>
                            <td class="p-3 text-right font-medium text-slate-700">{{ number_format($item->tarif_satuan, 0, ',', '.') }}</td>
                            <td class="p-3 text-right font-black {{ $item->tipe_nilai === 'pengurang' ? 'text-rose-600' : 'text-slate-900' }}">
                                {{ $item->tipe_nilai === 'pengurang' ? '-' : '' }}{{ number_format($item->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-6 text-center text-slate-400">Belum ada rincian komponen honorarium.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot class="bg-slate-50 border-t-2 border-slate-200 text-xs">
                    <tr>
                        <td colspan="4" class="p-2.5 text-right font-bold text-slate-600">Subtotal Honor Mengajar & Tugas</td>
                        <td class="p-2.5 text-right font-bold text-slate-900">
                            Rp {{ number_format($penggajian->total_honor_mengajar + $penggajian->total_tugas_tambahan, 0, ',', '.') }}
                        </td>
                    </tr>
                    @if($penggajian->total_potongan > 0)
                        <tr>
                            <td colspan="4" class="p-2.5 text-right font-bold text-rose-600">Total Potongan</td>
                            <td class="p-2.5 text-right font-bold text-rose-600">
                                -Rp {{ number_format($penggajian->total_potongan, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endif
                    <tr class="bg-slate-100/80 font-black text-sm text-slate-900 border-t border-slate-300">
                        <td colspan="4" class="p-3 text-right uppercase tracking-wider">Grand Total Bersih Diterima</td>
                        <td class="p-3 text-right text-base text-navy-950 font-black">
                            Rp {{ number_format($penggajian->grand_total_diterima, 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        {{-- Catatan & Tanda Tangan --}}
        <div class="mt-8 pt-4 grid grid-cols-2 gap-8 text-xs text-slate-700">
            <div>
                <div class="text-[11px] text-slate-500 font-medium">
                    Catatan:
                    <p class="mt-0.5 text-slate-400 leading-tight">
                        Dokumen ini adalah bukti resmi penerimaan honorarium mengajar dan tugas tambahan di lingkungan PKBM Pintar Berbakat.
                    </p>
                </div>
            </div>
            <div class="text-center space-y-16">
                <div>
                    <div>Bandung, {{ now()->translatedFormat('d F Y') }}</div>
                    <div class="text-[11px] text-slate-500 font-semibold">Penerima Honorarium,</div>
                </div>
                <div>
                    <div class="font-extrabold text-slate-900 underline">{{ $penggajian->tutor->nama }}</div>
                    <div class="text-[10px] text-slate-400">Pendidik / Tutor PKBM</div>
                </div>
            </div>
        </div>

    </div>

</body>
</html>
