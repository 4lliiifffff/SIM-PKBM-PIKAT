@extends('layouts.admin')

@section('judul_halaman', 'Manajemen BOSP & LPJ Kesetaraan')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-ink-900">Admin</a>
        <span>/</span>
        <span class="font-medium text-ink-900">BOSP & LPJ Kesetaraan</span>
    </nav>
@endsection

@section('konten')
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-serif italic text-ink-900">Manajemen BOSP & Laporan Pertanggungjawaban</h1>
            <p class="text-xs text-muted-600 mt-1">Pembukuan multi-buku standar BOSP (BKU, Kas, Bank, Pajak, SPJ) & Generator Bundel Dokumen LPJ A4</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            {{-- Filter Tahun & Tahap --}}
            <form method="GET" action="{{ route('admin.bosp.index') }}" class="flex items-center gap-2">
                <select name="tahun" onchange="this.form.submit()" class="border border-surface-border rounded-lg px-3 py-1.5 text-xs font-bold bg-white text-ink-900 shadow-xs">
                    @for($y = date('Y') + 1; $y >= 2024; $y--)
                        <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>Tahun {{ $y }}</option>
                    @endfor
                </select>
                <select name="tahap" onchange="this.form.submit()" class="border border-surface-border rounded-lg px-3 py-1.5 text-xs font-bold bg-white text-ink-900 shadow-xs">
                    <option value="tahap_1" {{ $tahap == 'tahap_1' ? 'selected' : '' }}>Tahap I (Jan - Jun)</option>
                    <option value="tahap_2" {{ $tahap == 'tahap_2' ? 'selected' : '' }}>Tahap II (Jul - Des)</option>
                    <option value="tahunan" {{ $tahap == 'tahunan' ? 'selected' : '' }}>Tahunan (1 Tahun Penuh)</option>
                </select>
            </form>

            <a href="{{ route('admin.bosp.lpj.cetak', $lpj) }}" target="_blank" class="px-4 py-2 bg-emerald-600 text-white text-xs font-bold rounded-xl hover:bg-emerald-700 shadow-xs flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>Cetak Dokumen LPJ A4 (Bundel Lengkap)</span>
            </a>
        </div>
    </div>

    {{-- Ringkasan Metrik Serapan BOSP --}}
    @php
        $persenSerapan = $lpj->pagu_anggaran > 0 ? round(($totalKeluar / $lpj->pagu_anggaran) * 100, 1) : 0;
    @endphp
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
        <div class="bg-white border border-surface-border rounded-xl p-4 shadow-xs">
            <div class="text-[10px] text-muted-500 uppercase font-bold tracking-wider">Pagu Alokasi BOP</div>
            <div class="text-xl font-bold font-mono text-ink-900 mt-1">Rp {{ number_format($lpj->pagu_anggaran, 0, ',', '.') }}</div>
            <span class="text-[10px] text-muted-500 block mt-1">BOP Kesetaraan {{ strtoupper(str_replace('_', ' ', $tahap)) }}</span>
        </div>
        <div class="bg-white border border-surface-border rounded-xl p-4 shadow-xs">
            <div class="text-[10px] text-muted-500 uppercase font-bold tracking-wider">Total Realisasi Belanja</div>
            <div class="text-xl font-bold font-mono text-status-danger mt-1">Rp {{ number_format($totalKeluar, 0, ',', '.') }}</div>
            <span class="text-[10px] text-emerald-600 font-bold block mt-1">Serapan: {{ $persenSerapan }}%</span>
        </div>
        <div class="bg-white border border-surface-border rounded-xl p-4 shadow-xs">
            <div class="text-[10px] text-muted-500 uppercase font-bold tracking-wider">Sisa Saldo Kas & Bank</div>
            <div class="text-xl font-bold font-mono text-status-success mt-1">Rp {{ number_format($saldoAkhir, 0, ',', '.') }}</div>
            <span class="text-[10px] text-muted-500 block mt-1">Kas: Rp {{ number_format($transaksiTunai->where('jenis_arus', 'masuk')->sum('nominal') - $transaksiTunai->where('jenis_arus', 'keluar')->sum('nominal'), 0, ',', '.') }} | Bank: Rp {{ number_format($transaksiBank->where('jenis_arus', 'masuk')->sum('nominal') - $transaksiBank->where('jenis_arus', 'keluar')->sum('nominal'), 0, ',', '.') }}</span>
        </div>
        <div class="bg-white border border-surface-border rounded-xl p-4 shadow-xs">
            <div class="text-[10px] text-muted-500 uppercase font-bold tracking-wider">Pajak (PPh & PPN)</div>
            <div class="text-xl font-bold font-mono text-ink-900 mt-1">Rp {{ number_format($totalPajakDipungut, 0, ',', '.') }}</div>
            <span class="text-[10px] font-bold {{ $totalPajakDipungut == $totalPajakDisetor ? 'text-emerald-600' : 'text-amber-600' }} block mt-1">
                Disetor: Rp {{ number_format($totalPajakDisetor, 0, ',', '.') }} ({{ $totalPajakDipungut == $totalPajakDisetor ? 'Nihil/Lunas' : 'Belum Lengkap' }})
            </span>
        </div>
    </div>

    {{-- Main Tabbed Interface --}}
    <div x-data="{ tab: '{{ request('tab', 'bku') }}' }" class="space-y-6">
        {{-- Tabs --}}
        <div class="flex border-b border-surface-border gap-2 overflow-x-auto pb-px">
            <button @click="tab = 'bku'" :class="tab === 'bku' ? 'border-ink-900 text-ink-900 font-bold' : 'border-transparent text-muted-600 hover:text-ink-900'"
                class="px-4 py-2.5 text-xs border-b-2 transition-colors whitespace-nowrap flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                <span>Buku Kas Umum (BKU)</span>
            </button>
            <button @click="tab = 'multibuku'" :class="tab === 'multibuku' ? 'border-ink-900 text-ink-900 font-bold' : 'border-transparent text-muted-600 hover:text-ink-900'"
                class="px-4 py-2.5 text-xs border-b-2 transition-colors whitespace-nowrap flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5m0 0h4m-4 0V11m0 0h4"/></svg>
                <span>Buku Bank, Kas & Pajak</span>
            </button>
            <button @click="tab = 'rkas'" :class="tab === 'rkas' ? 'border-ink-900 text-ink-900 font-bold' : 'border-transparent text-muted-600 hover:text-ink-900'"
                class="px-4 py-2.5 text-xs border-b-2 transition-colors whitespace-nowrap flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                <span>RKAS Tahapan {{ $tahun }}</span>
            </button>
            <button @click="tab = 'spj'" :class="tab === 'spj' ? 'border-ink-900 text-ink-900 font-bold' : 'border-transparent text-muted-600 hover:text-ink-900'"
                class="px-4 py-2.5 text-xs border-b-2 transition-colors whitespace-nowrap flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>Kuitansi & Bukti SPJ</span>
            </button>
            <button @click="tab = 'legalitas'" :class="tab === 'legalitas' ? 'border-ink-900 text-ink-900 font-bold' : 'border-transparent text-muted-600 hover:text-ink-900'"
                class="px-4 py-2.5 text-xs border-b-2 transition-colors whitespace-nowrap flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                <span>Berkas Legalitas</span>
            </button>
            <button @click="tab = 'arsip_tahunan'" :class="tab === 'arsip_tahunan' ? 'border-ink-900 text-ink-900 font-bold' : 'border-transparent text-muted-600 hover:text-ink-900'"
                class="px-4 py-2.5 text-xs border-b-2 transition-colors whitespace-nowrap flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                <span>Arsip Scan Tahunan</span>
                <span class="text-[9px] font-bold px-1.5 py-0.5 rounded-full {{ $persenKelengkapanArsip === 100 ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                    {{ $kategoriTerisiWajib }}/{{ $totalKategoriWajib }}
                </span>
            </button>
            <button @click="tab = 'setup'" :class="tab === 'setup' ? 'border-ink-900 text-ink-900 font-bold' : 'border-transparent text-muted-600 hover:text-ink-900'"
                class="px-4 py-2.5 text-xs border-b-2 transition-colors whitespace-nowrap flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span>Setup & Narasi LPJ</span>
            </button>
        </div>

        {{-- TAB 1: BUKU KAS UMUM (BKU) --}}
        <div x-show="tab === 'bku'" class="space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h3 class="text-sm font-bold text-ink-900">Buku Kas Umum (BKU) — {{ strtoupper(str_replace('_', ' ', $tahap)) }} {{ $tahun }}</h3>
                    <p class="text-xs text-muted-600 mt-0.5">Catatan seluruh mutasi penerimaan dan pengeluaran dana BOP secara kronologis</p>
                </div>
                <button onclick="document.getElementById('modal-transaksi').showModal()"
                    class="px-3.5 py-2 bg-ink-900 text-white text-xs font-bold rounded-lg hover:bg-ink-700 shadow-xs flex items-center gap-1.5">
                    + Catat Transaksi Pembukuan
                </button>
            </div>

            <div class="bg-white border border-surface-border rounded-xl overflow-hidden shadow-xs">
                <div class="overflow-x-auto">
                    <table class="w-full text-xs">
                        <thead class="bg-surface-subtle border-b border-surface-border">
                            <tr>
                                <th class="text-center px-3 py-3 font-bold uppercase text-muted-600 w-12">No</th>
                                <th class="text-left px-3 py-3 font-bold uppercase text-muted-600 w-24">Tanggal</th>
                                <th class="text-left px-3 py-3 font-bold uppercase text-muted-600 w-28">No Bukti</th>
                                <th class="text-left px-3 py-3 font-bold uppercase text-muted-600">Uraian Transaksi & Penerima</th>
                                <th class="text-center px-3 py-3 font-bold uppercase text-muted-600 w-20">Metode</th>
                                <th class="text-right px-3 py-3 font-bold uppercase text-muted-600 w-28">Penerimaan (Rp)</th>
                                <th class="text-right px-3 py-3 font-bold uppercase text-muted-600 w-28">Pengeluaran (Rp)</th>
                                <th class="text-right px-3 py-3 font-bold uppercase text-muted-600 w-28">Saldo (Rp)</th>
                                <th class="px-3 py-3 w-28 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface-alt font-mono">
                            @forelse($semuaTransaksi as $idx => $trx)
                                <tr class="hover:bg-surface-base transition-colors">
                                    <td class="px-3 py-3 text-center text-muted-500">{{ $idx + 1 }}</td>
                                    <td class="px-3 py-3 text-ink-900 font-semibold">{{ $trx->tanggal->format('d/m/Y') }}</td>
                                    <td class="px-3 py-3 text-ink-900 font-bold">{{ $trx->nomor_bukti }}</td>
                                    <td class="px-3 py-3 font-sans">
                                        <div class="font-bold text-ink-900">{{ $trx->uraian }}</div>
                                        <div class="text-[11px] text-muted-600 flex items-center gap-2 mt-0.5">
                                            @if($trx->penerima_pembayar)<span>Pihak: <strong>{{ $trx->penerima_pembayar }}</strong></span>@endif
                                            @if($trx->komponen_bosp)<span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-700 text-[10px]">{{ $trx->komponen_bosp }}</span>@endif
                                            @if($trx->kena_pajak)<span class="px-1.5 py-0.5 rounded bg-amber-50 text-amber-700 border border-amber-200 text-[10px]">Pajak: {{ $trx->jenis_pajak }} (Rp {{ number_format($trx->nominal_pajak, 0, ',', '.') }})</span>@endif
                                        </div>
                                    </td>
                                    <td class="px-3 py-3 text-center font-sans">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $trx->metode_pembayaran === 'bank' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                                            {{ $trx->metode_pembayaran }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-3 text-right font-bold text-status-success">
                                        {{ $trx->jenis_arus === 'masuk' ? number_format($trx->nominal, 0, ',', '.') : '—' }}
                                    </td>
                                    <td class="px-3 py-3 text-right font-bold text-status-danger">
                                        {{ $trx->jenis_arus === 'keluar' ? number_format($trx->nominal, 0, ',', '.') : '—' }}
                                    </td>
                                    <td class="px-3 py-3 text-right font-bold text-ink-900">
                                        {{ number_format($trx->saldo_berjalan, 0, ',', '.') }}
                                    </td>
                                    <td class="px-3 py-3 text-center font-sans">
                                        <div class="flex items-center justify-center gap-1.5">
                                            <a href="{{ route('admin.bosp.transaksi.kuitansi', $trx) }}" target="_blank" title="Cetak Kuitansi" class="p-1 rounded text-blue-600 hover:bg-blue-50 font-bold text-[11px]">
                                                Kwitansi
                                            </a>
                                            <form action="{{ route('admin.bosp.transaksi.hapus', $trx) }}" method="POST" onsubmit="return confirm('Hapus transaksi ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="p-1 rounded text-status-danger hover:bg-red-50 text-[11px] font-bold">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="px-4 py-8 text-center text-xs text-muted-400 font-sans">
                                        Belum ada transaksi pembukuan pada tahap ini. Klik tombol "+ Catat Transaksi Pembukuan" untuk memulai.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot class="bg-surface-subtle font-mono font-bold border-t border-surface-border text-xs">
                            <tr>
                                <td colspan="5" class="px-3 py-3 text-right uppercase">Total Mutasi & Saldo Akhir:</td>
                                <td class="px-3 py-3 text-right text-status-success">Rp {{ number_format($totalMasuk, 0, ',', '.') }}</td>
                                <td class="px-3 py-3 text-right text-status-danger">Rp {{ number_format($totalKeluar, 0, ',', '.') }}</td>
                                <td class="px-3 py-3 text-right text-ink-900">Rp {{ number_format($saldoAkhir, 0, ',', '.') }}</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        {{-- TAB 2: BUKU BANK, KAS TUNAI & PAJAK --}}
        <div x-show="tab === 'multibuku'" class="space-y-6">
            {{-- Sub-tab or 3 Cards --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                {{-- 1. Buku Bank --}}
                <div class="bg-white border border-surface-border rounded-xl p-4 shadow-xs">
                    <h3 class="font-bold text-sm text-ink-900 mb-2 flex items-center justify-between">
                        <span class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/></svg>
                            <span>Buku Bank BOP</span>
                        </span>
                        <span class="text-xs font-mono font-bold text-blue-600">{{ $transaksiBank->count() }} Transaksi</span>
                    </h3>
                    <p class="text-xs text-muted-500 mb-3">Rekening Bank: {{ setting('no_rekening', 'Bank DKI: 105.23.09876.1') }}</p>
                    <div class="space-y-2 max-h-80 overflow-y-auto pr-1 text-xs">
                        @forelse($transaksiBank as $tb)
                            <div class="p-2.5 rounded-lg bg-surface-base border border-surface-border">
                                <div class="flex justify-between font-mono font-bold">
                                    <span class="text-ink-900">{{ $tb->tanggal->format('d/m/Y') }}</span>
                                    <span class="{{ $tb->jenis_arus === 'masuk' ? 'text-status-success' : 'text-status-danger' }}">
                                        {{ $tb->jenis_arus === 'masuk' ? '+' : '-' }} Rp {{ number_format($tb->nominal, 0, ',', '.') }}
                                    </span>
                                </div>
                                <div class="text-[11px] text-ink-900 font-semibold mt-1">{{ $tb->uraian }}</div>
                                <div class="text-[10px] text-muted-500 mt-0.5">Bukti: {{ $tb->nomor_bukti }}</div>
                            </div>
                        @empty
                            <p class="text-center text-xs text-muted-400 py-6">Belum ada transaksi bank.</p>
                        @endforelse
                    </div>
                </div>

                {{-- 2. Buku Kas Tunai --}}
                <div class="bg-white border border-surface-border rounded-xl p-4 shadow-xs">
                    <h3 class="font-bold text-sm text-ink-900 mb-2 flex items-center justify-between">
                        <span class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            <span>Buku Kas Tunai</span>
                        </span>
                        <span class="text-xs font-mono font-bold text-emerald-600">{{ $transaksiTunai->count() }} Transaksi</span>
                    </h3>
                    <p class="text-xs text-muted-500 mb-3">Kas kecil operasional harian sekolah</p>
                    <div class="space-y-2 max-h-80 overflow-y-auto pr-1 text-xs">
                        @forelse($transaksiTunai as $tt)
                            <div class="p-2.5 rounded-lg bg-surface-base border border-surface-border">
                                <div class="flex justify-between font-mono font-bold">
                                    <span class="text-ink-900">{{ $tt->tanggal->format('d/m/Y') }}</span>
                                    <span class="{{ $tt->jenis_arus === 'masuk' ? 'text-status-success' : 'text-status-danger' }}">
                                        {{ $tt->jenis_arus === 'masuk' ? '+' : '-' }} Rp {{ number_format($tt->nominal, 0, ',', '.') }}
                                    </span>
                                </div>
                                <div class="text-[11px] text-ink-900 font-semibold mt-1">{{ $tt->uraian }}</div>
                                <div class="text-[10px] text-muted-500 mt-0.5">Bukti: {{ $tt->nomor_bukti }}</div>
                            </div>
                        @empty
                            <p class="text-center text-xs text-muted-400 py-6">Belum ada transaksi tunai.</p>
                        @endforelse
                    </div>
                </div>

                {{-- 3. Buku Pembantu Pajak --}}
                <div class="bg-white border border-surface-border rounded-xl p-4 shadow-xs">
                    <h3 class="font-bold text-sm text-ink-900 mb-2 flex items-center justify-between">
                        <span class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                            <span>Buku Pembantu Pajak</span>
                        </span>
                        <span class="text-xs font-mono font-bold text-amber-600">{{ $transaksiPajak->count() }} Pungutan</span>
                    </h3>
                    <p class="text-xs text-muted-500 mb-3">Pungutan & Setoran PPh 21, PPh 22, PPh 23, PPN</p>
                    <div class="space-y-2 max-h-80 overflow-y-auto pr-1 text-xs">
                        @forelse($transaksiPajak as $tp)
                            <div class="p-2.5 rounded-lg bg-surface-base border border-surface-border">
                                <div class="flex justify-between font-mono font-bold">
                                    <span class="text-amber-700">{{ $tp->jenis_pajak }}</span>
                                    <span class="text-ink-900">Rp {{ number_format($tp->nominal_pajak, 0, ',', '.') }}</span>
                                </div>
                                <div class="text-[11px] text-ink-900 mt-1">{{ $tp->uraian }}</div>
                                <div class="text-[10px] text-muted-500 mt-1 flex justify-between">
                                    <span>NTPN: <strong>{{ $tp->ntpn_billing ?? 'Belum disetor' }}</strong></span>
                                    <span>{{ $tp->tanggal_setor_pajak ? $tp->tanggal_setor_pajak->format('d/m/y') : '—' }}</span>
                                </div>
                            </div>
                        @empty
                            <p class="text-center text-xs text-muted-400 py-6">Belum ada transaksi pemotongan pajak.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- TAB 3: RKAS 2026 --}}
        <div x-show="tab === 'rkas'" class="space-y-4">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="text-sm font-bold text-ink-900">Rencana Kegiatan dan Anggaran Satuan (RKAS) {{ $tahun }}</h3>
                    <p class="text-xs text-muted-600 mt-0.5">Alokasi anggaran per pos kegiatan operasional kesetaraan</p>
                </div>
                <button onclick="document.getElementById('modal-rkas').showModal()"
                    class="px-3.5 py-2 bg-ink-900 text-white text-xs font-bold rounded-lg hover:bg-ink-700 shadow-xs">
                    + Tambah Item RKAS
                </button>
            </div>

            <div class="bg-white border border-surface-border rounded-xl overflow-hidden shadow-xs">
                <table class="w-full text-xs">
                    <thead class="bg-surface-subtle border-b border-surface-border">
                        <tr>
                            <th class="text-left px-3 py-3 font-bold uppercase text-muted-600 w-20">Kode</th>
                            <th class="text-left px-3 py-3 font-bold uppercase text-muted-600">Kegiatan & Komponen BOSP</th>
                            <th class="text-left px-3 py-3 font-bold uppercase text-muted-600">Uraian Belanja</th>
                            <th class="text-center px-3 py-3 font-bold uppercase text-muted-600 w-24">Volume / Satuan</th>
                            <th class="text-right px-3 py-3 font-bold uppercase text-muted-600 w-28">Tarif (Rp)</th>
                            <th class="text-right px-3 py-3 font-bold uppercase text-muted-600 w-32">Total Anggaran (Rp)</th>
                            <th class="px-3 py-3 w-20"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-alt">
                        @forelse($rkasList as $rkas)
                            <tr class="hover:bg-surface-base">
                                <td class="px-3 py-3 font-mono font-bold text-ink-900">{{ $rkas->kode_kegiatan }}</td>
                                <td class="px-3 py-3">
                                    <div class="font-bold text-ink-900">{{ $rkas->nama_kegiatan }}</div>
                                    <span class="text-[10px] text-muted-500 block">{{ $rkas->komponen_bosp }}</span>
                                </td>
                                <td class="px-3 py-3 text-ink-900">{{ $rkas->uraian_belanja }}</td>
                                <td class="px-3 py-3 text-center font-mono">{{ $rkas->volume }} {{ $rkas->satuan }}</td>
                                <td class="px-3 py-3 text-right font-mono">Rp {{ number_format($rkas->tarif_harga, 0, ',', '.') }}</td>
                                <td class="px-3 py-3 text-right font-mono font-bold text-ink-900">Rp {{ number_format($rkas->total_anggaran, 0, ',', '.') }}</td>
                                <td class="px-3 py-3 text-right">
                                    <form action="{{ route('admin.bosp.rkas.hapus', $rkas) }}" method="POST" onsubmit="return confirm('Hapus item RKAS ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-status-danger text-xs font-bold hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-8 text-center text-xs text-muted-400">Belum ada item rencana anggaran RKAS.</td></tr>
                        @endforelse
                    </tbody>
                    <tfoot class="bg-surface-subtle font-mono font-bold border-t border-surface-border text-xs">
                        <tr>
                            <td colspan="5" class="px-3 py-3 text-right uppercase">Total Alokasi RKAS:</td>
                            <td class="px-3 py-3 text-right text-ink-900">Rp {{ number_format($rkasList->sum('total_anggaran'), 0, ',', '.') }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        {{-- TAB 4: ARSIP BUKTI SPJ & KUITANSI --}}
        <div x-show="tab === 'spj'" class="space-y-4">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="text-sm font-bold text-ink-900">Bukti Pembelian SPJ (Kwitansi, Faktur, Nota & Dokumentasi)</h3>
                    <p class="text-xs text-muted-600 mt-0.5">Berkas scan fisik kwitansi bermaterai, nota pembelian toko, dan foto barang modal</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @forelse($semuaTransaksi->where('jenis_arus', 'keluar') as $tSpj)
                    <div class="bg-white border border-surface-border rounded-xl p-4 shadow-xs space-y-3">
                        <div class="flex items-center justify-between pb-2 border-b border-surface-border">
                            <span class="font-mono font-bold text-xs text-ink-900">{{ $tSpj->nomor_bukti }}</span>
                            <span class="font-mono font-bold text-xs text-status-danger">Rp {{ number_format($tSpj->nominal, 0, ',', '.') }}</span>
                        </div>
                        <div>
                            <div class="font-bold text-xs text-ink-900">{{ $tSpj->uraian }}</div>
                            <div class="text-[11px] text-muted-600 mt-1">Penerima: <strong>{{ $tSpj->penerima_pembayar ?? 'Toko / Rekanan' }}</strong></div>
                            <div class="text-[10px] text-muted-500 mt-0.5">Tanggal: {{ $tSpj->tanggal->format('d F Y') }}</div>
                        </div>

                        {{-- Dokumen Bukti --}}
                        <div class="pt-2 border-t border-surface-border flex flex-wrap gap-2 text-xs">
                            <a href="{{ route('admin.bosp.transaksi.kuitansi', $tSpj) }}" target="_blank" class="px-2 py-1 rounded bg-blue-50 text-blue-700 border border-blue-200 font-bold hover:bg-blue-100 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                <span>Lembar Kwitansi</span>
                            </a>
                            @if($tSpj->file_kuitansi_url)
                                <a href="{{ asset('storage/'.$tSpj->file_kuitansi_url) }}" target="_blank" class="px-2 py-1 rounded bg-slate-100 text-slate-700 font-medium hover:bg-slate-200 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                    <span>Scan Kwitansi</span>
                                </a>
                            @endif
                            @if($tSpj->file_faktur_nota_url)
                                <a href="{{ asset('storage/'.$tSpj->file_faktur_nota_url) }}" target="_blank" class="px-2 py-1 rounded bg-slate-100 text-slate-700 font-medium hover:bg-slate-200 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    <span>Nota/Faktur</span>
                                </a>
                            @endif
                            @if($tSpj->file_foto_barang_url)
                                <a href="{{ asset('storage/'.$tSpj->file_foto_barang_url) }}" target="_blank" class="px-2 py-1 rounded bg-slate-100 text-slate-700 font-medium hover:bg-slate-200 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <span>Foto Fisik</span>
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full p-8 text-center text-xs text-muted-400 bg-white border border-dashed border-surface-border rounded-xl">
                        Belum ada bukti pengeluaran SPJ yang dicatat.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- TAB 5: BERKAS LEGALITAS SATUAN --}}
        <div x-show="tab === 'legalitas'" class="space-y-4">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="text-sm font-bold text-ink-900">Berkas Legalitas Satuan PKBM (Lampiran LPJ)</h3>
                    <p class="text-xs text-muted-600 mt-0.5">Arsip salinan KTP, NPWP, Rekening Bank, Akta Notaris, Izin Operasional, Domisili</p>
                </div>
                <button onclick="document.getElementById('modal-legalitas').showModal()"
                    class="px-3.5 py-2 bg-ink-900 text-white text-xs font-bold rounded-lg hover:bg-ink-700 shadow-xs">
                    + Upload Berkas Legalitas
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @php
                    $jenisWajib = [
                        'ktp_kepala'       => '3. Salinan KTP Kepala Sekolah',
                        'npwp_lembaga'     => '4. Salinan NPWP Lembaga & Pimpinan',
                        'rekening_bank'    => '5. Salinan Rekening Bank BOP',
                        'akta_pendirian'   => '6. Salinan Akta Pendirian Lembaga',
                        'izin_operasional' => '7. Salinan Ijin Operasional Lembaga',
                        'surat_domisili'   => '8. Salinan Surat Keterangan Domisili',
                    ];
                @endphp

                @foreach($jenisWajib as $kode => $label)
                    @php $berkas = $berkasLegalitas->firstWhere('jenis_dokumen', $kode); @endphp
                    <div class="bg-white border {{ $berkas ? 'border-emerald-200 bg-emerald-50/10' : 'border-dashed border-amber-300 bg-amber-50/20' }} rounded-xl p-4 shadow-xs flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs font-bold text-ink-900">{{ $label }}</span>
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $berkas ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                    {{ $berkas ? 'Tersedia' : 'Belum Ada' }}
                                </span>
                            </div>
                            @if($berkas)
                                <p class="text-xs text-ink-900 font-semibold">{{ $berkas->nama_file }}</p>
                                @if($berkas->nomor_dokumen)<p class="text-[10px] text-muted-500 mt-0.5">No: {{ $berkas->nomor_dokumen }}</p>@endif
                            @else
                                <p class="text-xs text-muted-500 italic mt-1">Belum diunggah untuk kelengkapan lampiran LPJ.</p>
                            @endif
                        </div>

                        <div class="pt-3 border-t border-surface-border mt-3 flex justify-between items-center">
                            @if($berkas)
                                <a href="{{ asset('storage/'.$berkas->file_url) }}" target="_blank" class="text-xs text-blue-600 font-bold hover:underline">Lihat Dokumen</a>
                                <form action="{{ route('admin.bosp.legalitas.hapus', $berkas) }}" method="POST" onsubmit="return confirm('Hapus berkas ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs text-status-danger font-bold hover:underline">Hapus</button>
                                </form>
                            @else
                                <button onclick="bukaModalUploadLegalitas('{{ $kode }}', '{{ $label }}')" class="text-xs text-ink-900 font-bold hover:underline">
                                    + Upload Sekarang
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- TAB 6: SETUP & PENGESAHAN LPJ --}}
        <div x-show="tab === 'setup'" class="space-y-4">
            <div class="bg-white border border-surface-border rounded-xl p-6 shadow-xs max-w-4xl">
                <h3 class="font-bold text-sm text-ink-900 mb-4 pb-2 border-b border-surface-border">Konfigurasi Pengesahan & Narasi LPJ (BAB I & Bagian Awal)</h3>
                
                <form action="{{ route('admin.bosp.lpj.update', $lpj) }}" method="POST" class="space-y-4">
                    @csrf @method('PUT')

                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Judul Resmi Laporan *</label>
                        <input type="text" name="judul_laporan" value="{{ $lpj->judul_laporan }}" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs font-semibold">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="text-[10px] font-bold text-muted-600 uppercase">Nomor Surat Pengantar LPJ</label>
                            <input type="text" name="nomor_surat_pengantar" value="{{ $lpj->nomor_surat_pengantar }}" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs font-mono">
                        </div>
                        <div>
                            <label class="text-[10px] font-bold text-muted-600 uppercase">Nomor SPTJM Bermaterai</label>
                            <input type="text" name="nomor_sptjm" value="{{ $lpj->nomor_sptjm }}" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs font-mono">
                        </div>
                        <div>
                            <label class="text-[10px] font-bold text-muted-600 uppercase">Tanggal Pengesahan *</label>
                            <input type="date" name="tanggal_pengesahan" value="{{ $lpj->tanggal_pengesahan->format('Y-m-d') }}" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs font-mono">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="p-3 bg-surface-base border border-surface-border rounded-lg space-y-2">
                            <h4 class="font-bold text-xs text-ink-900">Kepala Satuan PKBM (Penanggung Jawab)</h4>
                            <div>
                                <label class="text-[10px] font-bold text-muted-600 uppercase">Nama Lengkap & Gelar *</label>
                                <input type="text" name="nama_kepala" value="{{ $lpj->nama_kepala }}" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-muted-600 uppercase">NIP / NIK</label>
                                <input type="text" name="nip_nik_kepala" value="{{ $lpj->nip_nik_kepala }}" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs font-mono">
                            </div>
                        </div>

                        <div class="p-3 bg-surface-base border border-surface-border rounded-lg space-y-2">
                            <h4 class="font-bold text-xs text-ink-900">Bendahara BOSP Lembaga</h4>
                            <div>
                                <label class="text-[10px] font-bold text-muted-600 uppercase">Nama Lengkap & Gelar *</label>
                                <input type="text" name="nama_bendahara" value="{{ $lpj->nama_bendahara }}" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-muted-600 uppercase">NIP / NIK</label>
                                <input type="text" name="nip_nik_bendahara" value="{{ $lpj->nip_nik_bendahara }}" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs font-mono">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="text-[10px] font-bold text-muted-600 uppercase">Pagu Anggaran Tahap Ini (Rp) *</label>
                            <input type="number" name="pagu_anggaran" value="{{ $lpj->pagu_anggaran }}" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs font-mono">
                        </div>
                        <div>
                            <label class="text-[10px] font-bold text-muted-600 uppercase">Status LPJ *</label>
                            <select name="status" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs font-bold">
                                <option value="draf" {{ $lpj->status === 'draf' ? 'selected' : '' }}>Draf Penyusunan</option>
                                <option value="diverifikasi" {{ $lpj->status === 'diverifikasi' ? 'selected' : '' }}>Diverifikasi Internal</option>
                                <option value="final" {{ $lpj->status === 'final' ? 'selected' : '' }}>Final / Siap Kirim</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">BAB I: Latar Belakang</label>
                        <textarea name="latar_belakang" rows="3" class="mt-1 w-full border border-surface-border rounded-lg p-2.5 text-xs leading-relaxed">{{ $lpj->latar_belakang }}</textarea>
                    </div>

                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">BAB I: Maksud & Tujuan</label>
                        <textarea name="maksud_tujuan" rows="3" class="mt-1 w-full border border-surface-border rounded-lg p-2.5 text-xs leading-relaxed">{{ $lpj->maksud_tujuan }}</textarea>
                    </div>

                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">BAB I: Ruang Lingkup Kegiatan</label>
                        <textarea name="ruang_lingkup" rows="3" class="mt-1 w-full border border-surface-border rounded-lg p-2.5 text-xs leading-relaxed">{{ $lpj->ruang_lingkup }}</textarea>
                    </div>

                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">BAB I: Kesimpulan & Penutup</label>
                        <textarea name="kesimpulan_penutup" rows="2" class="mt-1 w-full border border-surface-border rounded-lg p-2.5 text-xs leading-relaxed">{{ $lpj->kesimpulan_penutup }}</textarea>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="px-5 py-2.5 bg-ink-900 text-white text-xs font-bold rounded-lg hover:bg-ink-700 shadow-xs">
                            Simpan Perubahan Konfigurasi LPJ
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- TAB 7: ARSIP SCAN TAHUNAN --}}
        @include('admin.bosp.partials.tab_arsip_tahunan')
    </div>

    {{-- MODAL TAMBAH TRANSAKSI --}}
    <dialog id="modal-transaksi" class="rounded-xl shadow-2xl border border-surface-border p-0 backdrop:bg-black/30 max-w-lg w-full">
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4 pb-2 border-b border-surface-border">Catat Transaksi Pembukuan BOSP</h3>
            <form action="{{ route('admin.bosp.transaksi.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <input type="hidden" name="bosp_lpj_id" value="{{ $lpj->id }}">

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Tanggal Transaksi *</label>
                        <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs font-mono">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Nomor Bukti / Kuitansi *</label>
                        <input type="text" name="nomor_bukti" placeholder="BKK-01 / BKM-01" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs font-mono">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Arus Kas *</label>
                        <select name="jenis_arus" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs font-semibold">
                            <option value="keluar">Kas Keluar (Pengeluaran Belanja)</option>
                            <option value="masuk">Kas Masuk (Penerimaan BOP / Bagi Hasil)</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Metode Pembayaran *</label>
                        <select name="metode_pembayaran" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs font-semibold">
                            <option value="bank">Transfer Bank (Buku Bank)</option>
                            <option value="tunai">Tunai / Kas Kecil (Buku Kas)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Uraian Keperluan Transaksi *</label>
                    <textarea name="uraian" rows="2" required placeholder="Pembelian modul pembelajaran Paket C..." class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Penerima / Toko / PTK</label>
                        <input type="text" name="penerima_pembayar" placeholder="CV Media Edukasi / Tutor..." class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Nominal Transaksi (Rp) *</label>
                        <input type="number" name="nominal" required placeholder="1500000" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs font-mono font-bold">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Komponen BOSP</label>
                        <select name="komponen_bosp" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                            <option value="Pelaksanaan Pembelajaran">Pelaksanaan Pembelajaran</option>
                            <option value="Pengadaan Modul & Bahan Ajar">Pengadaan Modul & Bahan Ajar</option>
                            <option value="Evaluasi Pembelajaran / UPK">Evaluasi Pembelajaran / UPK</option>
                            <option value="Langganan Daya & Jasa">Langganan Daya & Jasa (Listrik/Internet)</option>
                            <option value="Pemeliharaan Sarpras">Pemeliharaan Sarana & Prasarana</option>
                            <option value="Honorarium Pendidik">Honorarium Pendidik / Tutor</option>
                            <option value="Administrasi Kegiatan Satuan">Administrasi Kegiatan Satuan</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Kategori Belanja</label>
                        <select name="kategori_belanja" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                            <option value="Belanja Barang & Jasa">Belanja Barang & Jasa</option>
                            <option value="Belanja Pegawai">Belanja Pegawai (Honor)</option>
                            <option value="Belanja Modal">Belanja Modal (Peralatan)</option>
                        </select>
                    </div>
                </div>

                {{-- Pajak Section --}}
                <div x-data="{ kenaPajak: false }" class="p-3 bg-amber-50/50 border border-amber-200 rounded-lg space-y-2">
                    <div class="flex items-center gap-2">
                        <input type="checkbox" id="check-pajak" name="kena_pajak" value="1" @change="kenaPajak = $event.target.checked" class="rounded border-surface-border text-amber-600">
                        <label for="check-pajak" class="text-xs font-bold text-amber-900 cursor-pointer">Transaksi ini Kena Pajak (PPh / PPN)</label>
                    </div>
                    <div x-show="kenaPajak" class="grid grid-cols-3 gap-2 pt-1">
                        <div>
                            <label class="text-[9px] font-bold text-muted-600 uppercase">Jenis Pajak</label>
                            <select name="jenis_pajak" class="mt-0.5 w-full border border-surface-border rounded px-2 py-1 text-xs">
                                <option value="PPh 21">PPh 21 (Honor)</option>
                                <option value="PPh 22">PPh 22 (Barang)</option>
                                <option value="PPh 23">PPh 23 (Jasa)</option>
                                <option value="PPN">PPN (11%)</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-[9px] font-bold text-muted-600 uppercase">Nominal Pajak</label>
                            <input type="number" name="nominal_pajak" placeholder="50000" class="mt-0.5 w-full border border-surface-border rounded px-2 py-1 text-xs font-mono">
                        </div>
                        <div>
                            <label class="text-[9px] font-bold text-muted-600 uppercase">NTPN / Billing</label>
                            <input type="text" name="ntpn_billing" placeholder="NTPN-8823..." class="mt-0.5 w-full border border-surface-border rounded px-2 py-1 text-xs font-mono">
                        </div>
                    </div>
                </div>

                {{-- Upload SPJ File --}}
                <div class="grid grid-cols-3 gap-2 text-xs">
                    <div>
                        <label class="text-[9px] font-bold text-muted-600 uppercase">Scan Kwitansi</label>
                        <input type="file" name="file_kuitansi" accept=".pdf,image/*" class="mt-0.5 w-full text-[10px]">
                    </div>
                    <div>
                        <label class="text-[9px] font-bold text-muted-600 uppercase">Nota / Faktur</label>
                        <input type="file" name="file_faktur" accept=".pdf,image/*" class="mt-0.5 w-full text-[10px]">
                    </div>
                    <div>
                        <label class="text-[9px] font-bold text-muted-600 uppercase">Foto Barang</label>
                        <input type="file" name="file_foto" accept="image/*" class="mt-0.5 w-full text-[10px]">
                    </div>
                </div>

                <div class="flex gap-3 pt-3">
                    <button type="submit" class="flex-1 bg-ink-900 text-white text-xs font-bold py-2.5 rounded-lg hover:bg-ink-700">Simpan Transaksi</button>
                    <button type="button" onclick="document.getElementById('modal-transaksi').close()" class="px-4 py-2.5 border border-surface-border text-xs font-semibold text-muted-600 rounded-lg">Batal</button>
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL TAMBAH RKAS --}}
    <dialog id="modal-rkas" class="rounded-xl shadow-2xl border border-surface-border p-0 backdrop:bg-black/30 max-w-md w-full">
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4 pb-2 border-b border-surface-border">Tambah Item Anggaran RKAS {{ $tahun }}</h3>
            <form action="{{ route('admin.bosp.rkas.simpan') }}" method="POST" class="space-y-3">
                @csrf
                <input type="hidden" name="tahun_anggaran" value="{{ $tahun }}">
                <input type="hidden" name="tahap" value="{{ $tahap }}">

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Kode Kegiatan *</label>
                        <input type="text" name="kode_kegiatan" value="02.01" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs font-mono">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Komponen BOSP *</label>
                        <select name="komponen_bosp" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                            <option value="Pelaksanaan Pembelajaran">Pelaksanaan Pembelajaran</option>
                            <option value="Pengadaan Modul & Bahan Ajar">Pengadaan Modul & Bahan Ajar</option>
                            <option value="Evaluasi Pembelajaran / UPK">Evaluasi Pembelajaran / UPK</option>
                            <option value="Langganan Daya & Jasa">Langganan Daya & Jasa</option>
                            <option value="Pemeliharaan Sarpras">Pemeliharaan Sarpras</option>
                            <option value="Honorarium Pendidik">Honorarium Pendidik</option>
                            <option value="Administrasi Satuan">Administrasi Satuan</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Nama Kegiatan *</label>
                    <input type="text" name="nama_kegiatan" placeholder="Penyediaan Modul Kurikulum Merdeka Paket C" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                </div>

                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Uraian Rincian Belanja *</label>
                    <input type="text" name="uraian_belanja" placeholder="Cetak & Penggandaan Modul 50 Siswa" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                </div>

                <div class="grid grid-cols-3 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Volume *</label>
                        <input type="number" name="volume" value="1" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs font-mono">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Satuan *</label>
                        <input type="text" name="satuan" value="Paket" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Tarif (Rp) *</label>
                        <input type="number" name="tarif_harga" placeholder="5000000" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs font-mono">
                    </div>
                </div>

                <div class="flex gap-3 pt-3">
                    <button type="submit" class="flex-1 bg-ink-900 text-white text-xs font-bold py-2.5 rounded-lg hover:bg-ink-700">Simpan Item RKAS</button>
                    <button type="button" onclick="document.getElementById('modal-rkas').close()" class="px-4 py-2.5 border border-surface-border text-xs font-semibold text-muted-600 rounded-lg">Batal</button>
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL UPLOAD LEGALITAS --}}
    <dialog id="modal-legalitas" class="rounded-xl shadow-2xl border border-surface-border p-0 backdrop:bg-black/30 max-w-md w-full">
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4 pb-2 border-b border-surface-border">Upload Berkas Legalitas Satuan</h3>
            <form action="{{ route('admin.bosp.legalitas.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Jenis Berkas Legalitas *</label>
                    <select id="select-jenis-legalitas" name="jenis_dokumen" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs font-bold">
                        <option value="ktp_kepala">Salinan KTP Kepala Sekolah</option>
                        <option value="npwp_lembaga">Salinan NPWP Lembaga & Pimpinan</option>
                        <option value="rekening_bank">Salinan Rekening Buku Tabungan Bank</option>
                        <option value="akta_pendirian">Salinan Akta Pendirian Lembaga</option>
                        <option value="izin_operasional">Salinan Ijin Operasional Satuan</option>
                        <option value="surat_domisili">Salinan Surat Keterangan Domisili</option>
                        <option value="sk_kemenkumham">Salinan SK Kemenkumham</option>
                    </select>
                </div>

                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Judul / Nama File *</label>
                    <input type="text" id="input-nama-legalitas" name="nama_file" placeholder="KTP Kepala PKBM..." required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                </div>

                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Nomor Dokumen / SK</label>
                    <input type="text" name="nomor_dokumen" placeholder="317101... / 421.9/..." class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs font-mono">
                </div>

                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">File Berkas (PDF / JPG / PNG, Max 5MB) *</label>
                    <input type="file" name="berkas" accept=".pdf,image/*" required class="mt-1 w-full text-xs text-muted-600">
                </div>

                <div class="flex gap-3 pt-3">
                    <button type="submit" class="flex-1 bg-ink-900 text-white text-xs font-bold py-2.5 rounded-lg hover:bg-ink-700">Upload Dokumen</button>
                    <button type="button" onclick="document.getElementById('modal-legalitas').close()" class="px-4 py-2.5 border border-surface-border text-xs font-semibold text-muted-600 rounded-lg">Batal</button>
                </div>
            </form>
        </div>
    </dialog>

    <script>
        function bukaModalUploadLegalitas(jenis, nama) {
            document.getElementById('select-jenis-legalitas').value = jenis;
            document.getElementById('input-nama-legalitas').value = nama;
            document.getElementById('modal-legalitas').showModal();
        }
    </script>
@endsection
