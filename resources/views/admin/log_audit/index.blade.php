@extends('layouts.admin')

@section('judul_halaman', 'Log Audit Aktivitas Sistem')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-ink-900 transition-colors">Admin</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">Log Audit</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full bg-status-purple-bg text-status-purple text-[10px] font-bold tracking-wider uppercase mb-2">
                <x-komponen.ikon nama="shield" kelas="w-3.5 h-3.5" />
                Audit Trail & Forensik
            </div>
            <h1 class="text-3xl sm:text-4xl font-serif italic text-ink-900 tracking-tight">
                Log Audit Aktivitas
            </h1>
            <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
                Rekaman transaksional dan riwayat perubahan data pada sistem SIMPIKAT.
            </p>
        </div>

        {{-- Form Bersihkan Log Lawas --}}
        <form method="POST" action="{{ route('admin.log_audit.bersihkan') }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus log audit yang berusia lebih dari 90 hari?');">
            @csrf
            <input type="hidden" name="hari" value="90">
            <button type="submit" class="inline-flex items-center gap-2 px-3.5 py-2 bg-transparent hover:bg-status-danger-bg text-red-800 rounded-lg text-xs font-semibold border border-status-crimson-border transition-all">
                <x-komponen.ikon nama="trash" kelas="w-4 h-4" />
                <span>Bersihkan Log > 90 Hari</span>
            </button>
        </form>
    </div>

    {{-- Statistik Ringkas Log --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white p-4 rounded-lg border border-surface-border">
            <p class="text-[10px] font-bold text-muted-400 uppercase tracking-wider">Total Rekaman Log</p>
            <p class="text-2xl font-bold text-ink-900 mt-1">{{ number_format($totalLog) }}</p>
        </div>
        <div class="bg-white p-4 rounded-lg border border-surface-border">
            <p class="text-[10px] font-bold text-emerald-600 uppercase tracking-wider">Aktivitas Hari Ini</p>
            <p class="text-2xl font-bold text-emerald-600 mt-1">{{ number_format($totalHariIni) }}</p>
        </div>
        <div class="bg-white p-4 rounded-lg border border-surface-border">
            <p class="text-[10px] font-bold text-status-purple uppercase tracking-wider">Modul Terekam</p>
            <p class="text-2xl font-bold text-status-purple mt-1">{{ $daftarModul->count() }}</p>
        </div>
    </div>

    {{-- Filter Pencarian Log --}}
    <div class="bg-white p-4 rounded-lg border border-surface-border mb-6">
        <form method="GET" action="{{ route('admin.log_audit.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
            <div class="sm:col-span-3">
                <select name="modul" class="w-full px-3 py-2 text-xs rounded-lg border border-surface-border focus:outline-none focus:border-ink-900 bg-surface-base">
                    <option value="">Semua Modul</option>
                    @foreach($daftarModul as $mod)
                        <option value="{{ $mod }}" {{ request('modul') === $mod ? 'selected' : '' }}>
                            {{ ucfirst(str_replace('_', ' ', $mod)) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-3">
                <input type="text"
                       name="tindakan"
                       value="{{ request('tindakan') }}"
                       placeholder="Cari kata kunci tindakan..."
                       class="w-full px-3 py-2 text-xs rounded-lg border border-surface-border focus:outline-none focus:border-ink-900 bg-surface-base">
            </div>

            <div class="sm:col-span-2">
                <input type="date"
                       name="tanggal_mulai"
                       value="{{ request('tanggal_mulai') }}"
                       class="w-full px-3 py-2 text-xs rounded-lg border border-surface-border focus:outline-none focus:border-ink-900 bg-surface-base"
                       title="Tanggal Mulai">
            </div>

            <div class="sm:col-span-2">
                <input type="date"
                       name="tanggal_selesai"
                       value="{{ request('tanggal_selesai') }}"
                       class="w-full px-3 py-2 text-xs rounded-lg border border-surface-border focus:outline-none focus:border-ink-900 bg-surface-base"
                       title="Tanggal Selesai">
            </div>

            <div class="sm:col-span-2 flex items-center gap-2">
                <button type="submit" class="w-full px-3 py-2 bg-ink-900 hover:bg-ink-800 text-white rounded-lg text-xs font-semibold transition-all">
                    Filter
                </button>
                @if(request()->hasAny(['modul', 'tindakan', 'tanggal_mulai', 'tanggal_selesai']))
                    <a href="{{ route('admin.log_audit.index') }}" class="p-2 text-xs text-muted-600 hover:text-ink-900 rounded-lg border border-surface-border hover:bg-surface-muted inline-flex items-center justify-center" title="Reset Filter">
                        <x-komponen.ikon nama="silang" kelas="w-3.5 h-3.5" />
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Tabel Log Audit --}}
    <div class="bg-white rounded-lg border border-surface-border overflow-hidden shadow-xs" x-data="{ modalPayload: false, payloadTitle: '', payloadLama: null, payloadBaru: null }">
        {{-- Tampilan Desktop (Tabel Standar) --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left text-xs text-muted-600">
                <thead class="bg-surface-base text-[10px] font-bold uppercase tracking-wider text-muted-600 border-b border-surface-border">
                    <tr>
                        <th class="px-6 py-3.5">Waktu</th>
                        <th class="px-6 py-3.5">Pengguna</th>
                        <th class="px-6 py-3.5">Modul</th>
                        <th class="px-6 py-3.5">Tindakan</th>
                        <th class="px-6 py-3.5">IP Address</th>
                        <th class="px-6 py-3.5 text-right">Data Payload</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    @forelse($logs as $log)
                        <tr class="hover:bg-surface-subtle transition-colors">
                            {{-- Waktu --}}
                            <td class="px-6 py-3.5 font-mono text-[11px] text-ink-900 whitespace-nowrap">
                                <div>{{ $log->created_at?->format('d/m/Y') ?? '-' }}</div>
                                <div class="text-[10px] text-muted-400">{{ $log->created_at ? $log->created_at->format('H:i:s') . ' WIB' : '-' }}</div>
                            </td>

                            {{-- Pengguna --}}
                            <td class="px-6 py-3.5">
                                @if($log->pengguna)
                                    <div class="font-semibold text-ink-900">{{ $log->pengguna->nama }}</div>
                                    <div class="text-[10px] text-muted-400 font-mono">{{ $log->pengguna->nama_pengguna }} ({{ $log->pengguna->label_peran }})</div>
                                @else
                                    <span class="text-muted-400 italic">Sistem / Anonim</span>
                                @endif
                            </td>

                            {{-- Modul --}}
                            <td class="px-6 py-3.5">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-surface-alt text-slate-600 border border-surface-border">
                                    {{ $log->modul }}
                                </span>
                            </td>

                            {{-- Tindakan --}}
                            <td class="px-6 py-3.5">
                                <span class="font-mono text-[11px] font-semibold text-ink-900">
                                    {{ $log->tindakan }}
                                </span>
                                @if($log->target_id)
                                    <span class="text-[10px] text-muted-400">#{{ $log->target_id }}</span>
                                @endif
                            </td>

                            {{-- IP Address --}}
                            <td class="px-6 py-3.5 font-mono text-[11px] text-muted-600">
                                {{ $log->alamat_ip ?? '-' }}
                            </td>

                            {{-- Payload / Detail --}}
                            <td class="px-6 py-3.5 text-right">
                                @if($log->data_lama || $log->data_baru)
                                    <button @click="modalPayload = true; payloadTitle = '{{ $log->tindakan }} ({{ $log->modul }})'; payloadLama = {{ json_encode($log->data_lama) }}; payloadBaru = {{ json_encode($log->data_baru) }}"
                                            type="button"
                                            class="px-2.5 py-1 text-[10px] font-semibold rounded bg-surface-alt hover:bg-surface-border text-ink-900 transition-colors border border-surface-border">
                                        Lihat Detail
                                    </button>
                                @else
                                    <span class="text-muted-400 text-[10px]">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-muted-600">
                                Belum ada data log aktivitas yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Tampilan Mobile (Kartu Stacked) --}}
        <div class="block md:hidden divide-y divide-surface-border">
            @forelse($logs as $log)
                <div class="p-4 flex flex-col gap-2.5 hover:bg-surface-subtle transition-colors">
                    {{-- Header Kartu: Pengguna, Modul, Waktu --}}
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            @if($log->pengguna)
                                <h3 class="text-xs font-semibold text-ink-900 leading-tight">
                                    {{ $log->pengguna->nama }}
                                </h3>
                                <p class="text-[10px] text-muted-500 font-mono mt-0.5">
                                    {{ $log->pengguna->nama_pengguna }} ({{ $log->pengguna->label_peran }})
                                </p>
                            @else
                                <span class="text-xs text-muted-500 italic">Sistem / Anonim</span>
                            @endif
                        </div>
                        <div class="text-right">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-surface-alt text-slate-600 border border-surface-border">
                                {{ $log->modul }}
                            </span>
                            <div class="text-[10px] font-mono text-muted-500 mt-1">
                                {{ $log->created_at?->format('d/m/Y H:i') ?? '-' }}
                            </div>
                        </div>
                    </div>

                    {{-- Tindakan & Target --}}
                    <div class="bg-surface-base p-2.5 rounded-lg border border-surface-border flex items-center justify-between text-xs">
                        <div>
                            <span class="text-[10px] uppercase font-bold text-muted-500 tracking-wider block">Tindakan</span>
                            <span class="font-mono text-xs font-semibold text-ink-900">{{ $log->tindakan }}</span>
                            @if($log->target_id)
                                <span class="text-[10px] text-muted-400">#{{ $log->target_id }}</span>
                            @endif
                        </div>
                        <div class="text-right">
                            <span class="text-[10px] uppercase font-bold text-muted-500 tracking-wider block">IP Address</span>
                            <span class="font-mono text-[11px] text-muted-600">{{ $log->alamat_ip ?? '-' }}</span>
                        </div>
                    </div>

                    {{-- Payload Button Mobile --}}
                    @if($log->data_lama || $log->data_baru)
                        <div class="pt-1">
                            <button @click="modalPayload = true; payloadTitle = '{{ $log->tindakan }} ({{ $log->modul }})'; payloadLama = {{ json_encode($log->data_lama) }}; payloadBaru = {{ json_encode($log->data_baru) }}"
                                    type="button"
                                    class="w-full min-h-[44px] flex items-center justify-center gap-1.5 px-3 py-2 text-xs font-semibold text-ink-800 bg-surface-muted hover:bg-surface-border rounded-lg border border-surface-border transition-colors">
                                <x-komponen.ikon nama="eye" kelas="w-4 h-4 text-muted-600" />
                                <span>Lihat Detail Perubahan Payload</span>
                            </button>
                        </div>
                    @endif
                </div>
            @empty
                <div class="p-8 text-center text-muted-600 text-xs">
                    Belum ada data log aktivitas yang tercatat.
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($logs->hasPages())
            <div class="px-6 py-4 border-t border-surface-border bg-surface-base">
                {{ $logs->links() }}
            </div>
        @endif

        {{-- Modal Payload Inspector (REC-12 Diff Inspector) --}}
        <div x-show="modalPayload"
             x-cloak
             class="fixed inset-0 z-[500] flex items-center justify-center p-4 bg-black/60"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">

            <div @click.outside="modalPayload = false"
                 class="bg-white rounded-xl border border-surface-border max-w-3xl w-full p-6 shadow-xl max-h-[85vh] flex flex-col"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">

                <div class="flex items-center justify-between pb-3 border-b border-surface-border mb-4">
                    <div>
                        <h3 class="text-sm font-bold text-ink-900">Inspeksi Data Audit Trail (Before vs After Diff)</h3>
                        <p class="text-[11px] text-muted-600" x-text="payloadTitle"></p>
                    </div>
                    <button @click="modalPayload = false" class="text-muted-600 hover:text-ink-900 p-1 rounded-lg hover:bg-surface-subtle transition-colors"><x-komponen.ikon nama="silang" kelas="w-5 h-5" /></button>
                </div>

                <div class="flex-1 overflow-y-auto space-y-4 pr-1">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <div>
                            <p class="text-[10px] font-bold text-red-800 uppercase tracking-wider mb-1 flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-red-500"></span>
                                Data Sebelumnya (Before / Old)
                            </p>
                            <template x-if="payloadLama">
                                <pre class="p-3 bg-red-50/70 border border-red-200 rounded-lg text-[11px] font-mono text-red-900 overflow-x-auto whitespace-pre-wrap max-h-72" x-text="JSON.stringify(payloadLama, null, 2)"></pre>
                            </template>
                            <template x-if="!payloadLama">
                                <div class="p-3 bg-slate-50 border border-slate-200 rounded-lg text-xs text-muted-400 italic">Tidak ada snapshot data lama (rekam baru)</div>
                            </template>
                        </div>

                        <div>
                            <p class="text-[10px] font-bold text-emerald-800 uppercase tracking-wider mb-1 flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                Data Terkini (After / New)
                            </p>
                            <template x-if="payloadBaru">
                                <pre class="p-3 bg-emerald-50/70 border border-emerald-200 rounded-lg text-[11px] font-mono text-emerald-900 overflow-x-auto whitespace-pre-wrap max-h-72" x-text="JSON.stringify(payloadBaru, null, 2)"></pre>
                            </template>
                            <template x-if="!payloadBaru">
                                <div class="p-3 bg-slate-50 border border-slate-200 rounded-lg text-xs text-muted-400 italic">Tidak ada snapshot data baru (rekam hapus)</div>
                            </template>
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-surface-border mt-4 flex justify-end">
                    <button @click="modalPayload = false" type="button" class="w-full sm:w-auto px-4 py-2 bg-ink-900 hover:bg-ink-800 text-white text-xs font-semibold rounded-lg min-h-[44px]">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection
