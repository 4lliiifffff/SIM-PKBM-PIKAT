@extends('layouts.admin')

@section('judul_halaman', 'Log Audit Aktivitas Sistem')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-[#787774]">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-[#111111] transition-colors">Admin</a>
        <span>/</span>
        <span class="font-semibold text-[#111111]">Log Audit</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full bg-[#EDE9FE] text-[#6D28D9] text-[10px] font-bold tracking-wider uppercase mb-2">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
                Audit Trail & Forensik
            </div>
            <h1 class="text-3xl sm:text-4xl font-serif italic text-[#111111] tracking-tight">
                Log Audit Aktivitas
            </h1>
            <p class="text-xs sm:text-sm text-[#787774] font-medium mt-1">
                Rekaman transaksional dan riwayat perubahan data pada sistem SIMPIKAT.
            </p>
        </div>

        {{-- Form Bersihkan Log Lawas --}}
        <form method="POST" action="{{ route('admin.log_audit.bersihkan') }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus log audit yang berusia lebih dari 90 hari?');">
            @csrf
            <input type="hidden" name="hari" value="90">
            <button type="submit" class="inline-flex items-center gap-2 px-3.5 py-2 bg-transparent hover:bg-[#FEE2E2] text-[#991B1B] rounded-lg text-xs font-semibold border border-[#FCA5A5] transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
                <span>Bersihkan Log > 90 Hari</span>
            </button>
        </form>
    </div>

    {{-- Statistik Ringkas Log --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white p-4 rounded-lg border border-[#EAEAEA]">
            <p class="text-[10px] font-bold text-[#A09F9C] uppercase tracking-wider">Total Rekaman Log</p>
            <p class="text-2xl font-bold text-[#111111] mt-1">{{ number_format($totalLog) }}</p>
        </div>
        <div class="bg-white p-4 rounded-lg border border-[#EAEAEA]">
            <p class="text-[10px] font-bold text-[#059669] uppercase tracking-wider">Aktivitas Hari Ini</p>
            <p class="text-2xl font-bold text-[#059669] mt-1">{{ number_format($totalHariIni) }}</p>
        </div>
        <div class="bg-white p-4 rounded-lg border border-[#EAEAEA]">
            <p class="text-[10px] font-bold text-[#6D28D9] uppercase tracking-wider">Modul Terekam</p>
            <p class="text-2xl font-bold text-[#6D28D9] mt-1">{{ $daftarModul->count() }}</p>
        </div>
    </div>

    {{-- Filter Pencarian Log --}}
    <div class="bg-white p-4 rounded-lg border border-[#EAEAEA] mb-6">
        <form method="GET" action="{{ route('admin.log_audit.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
            <div class="sm:col-span-3">
                <select name="modul" class="w-full px-3 py-2 text-xs rounded-lg border border-[#EAEAEA] focus:outline-none focus:border-[#111111] bg-[#FBFBFA]">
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
                       class="w-full px-3 py-2 text-xs rounded-lg border border-[#EAEAEA] focus:outline-none focus:border-[#111111] bg-[#FBFBFA]">
            </div>

            <div class="sm:col-span-2">
                <input type="date"
                       name="tanggal_mulai"
                       value="{{ request('tanggal_mulai') }}"
                       class="w-full px-3 py-2 text-xs rounded-lg border border-[#EAEAEA] focus:outline-none focus:border-[#111111] bg-[#FBFBFA]"
                       title="Tanggal Mulai">
            </div>

            <div class="sm:col-span-2">
                <input type="date"
                       name="tanggal_selesai"
                       value="{{ request('tanggal_selesai') }}"
                       class="w-full px-3 py-2 text-xs rounded-lg border border-[#EAEAEA] focus:outline-none focus:border-[#111111] bg-[#FBFBFA]"
                       title="Tanggal Selesai">
            </div>

            <div class="sm:col-span-2 flex items-center gap-2">
                <button type="submit" class="w-full px-3 py-2 bg-[#111111] hover:bg-[#222222] text-white rounded-lg text-xs font-semibold transition-all">
                    Filter
                </button>
                @if(request()->hasAny(['modul', 'tindakan', 'tanggal_mulai', 'tanggal_selesai']))
                    <a href="{{ route('admin.log_audit.index') }}" class="p-2 text-xs text-[#787774] hover:text-[#111111] rounded-lg border border-[#EAEAEA] hover:bg-[#F5F5F4]" title="Reset Filter">
                        ✕
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Tabel Log Audit --}}
    <div class="bg-white rounded-lg border border-[#EAEAEA] overflow-hidden shadow-xs" x-data="{ modalPayload: false, payloadTitle: '', payloadLama: null, payloadBaru: null }">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-[#787774]">
                <thead class="bg-[#FBFBFA] text-[10px] font-bold uppercase tracking-wider text-[#787774] border-b border-[#EAEAEA]">
                    <tr>
                        <th class="px-6 py-3.5">Waktu</th>
                        <th class="px-6 py-3.5">Pengguna</th>
                        <th class="px-6 py-3.5">Modul</th>
                        <th class="px-6 py-3.5">Tindakan</th>
                        <th class="px-6 py-3.5">IP Address</th>
                        <th class="px-6 py-3.5 text-right">Data Payload</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EAEAEA]">
                    @forelse($logs as $log)
                        <tr class="hover:bg-[#F9F9F8] transition-colors">
                            {{-- Waktu --}}
                            <td class="px-6 py-3.5 font-mono text-[11px] text-[#111111] whitespace-nowrap">
                                <div>{{ $log->created_at->format('d/m/Y') }}</div>
                                <div class="text-[10px] text-[#A09F9C]">{{ $log->created_at->format('H:i:s') }} WIB</div>
                            </td>

                            {{-- Pengguna --}}
                            <td class="px-6 py-3.5">
                                @if($log->pengguna)
                                    <div class="font-semibold text-[#111111]">{{ $log->pengguna->nama }}</div>
                                    <div class="text-[10px] text-[#A09F9C] font-mono">{{ $log->pengguna->nama_pengguna }} ({{ $log->pengguna->label_peran }})</div>
                                @else
                                    <span class="text-[#A09F9C] italic">Sistem / Anonim</span>
                                @endif
                            </td>

                            {{-- Modul --}}
                            <td class="px-6 py-3.5">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-[#F1F1F0] text-[#475569] border border-[#EAEAEA]">
                                    {{ $log->modul }}
                                </span>
                            </td>

                            {{-- Tindakan --}}
                            <td class="px-6 py-3.5">
                                <span class="font-mono text-[11px] font-semibold text-[#111111]">
                                    {{ $log->tindakan }}
                                </span>
                                @if($log->target_id)
                                    <span class="text-[10px] text-[#A09F9C]">#{{ $log->target_id }}</span>
                                @endif
                            </td>

                            {{-- IP Address --}}
                            <td class="px-6 py-3.5 font-mono text-[11px] text-[#787774]">
                                {{ $log->alamat_ip ?? '-' }}
                            </td>

                            {{-- Payload / Detail --}}
                            <td class="px-6 py-3.5 text-right">
                                @if($log->data_lama || $log->data_baru)
                                    <button @click="modalPayload = true; payloadTitle = '{{ $log->tindakan }} ({{ $log->modul }})'; payloadLama = {{ json_encode($log->data_lama) }}; payloadBaru = {{ json_encode($log->data_baru) }}"
                                            type="button"
                                            class="px-2.5 py-1 text-[10px] font-semibold rounded bg-[#F1F1F0] hover:bg-[#EAEAEA] text-[#111111] transition-colors border border-[#EAEAEA]">
                                        Lihat Detail
                                    </button>
                                @else
                                    <span class="text-[#A09F9C] text-[10px]">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-[#787774]">
                                Belum ada data log aktivitas yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($logs->hasPages())
            <div class="px-6 py-4 border-t border-[#EAEAEA] bg-[#FBFBFA]">
                {{ $logs->links() }}
            </div>
        @endif

        {{-- Modal Payload Inspector --}}
        <div x-show="modalPayload"
             x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">

            <div @click.outside="modalPayload = false"
                 class="bg-white rounded-xl border border-[#EAEAEA] max-w-2xl w-full p-6 shadow-xl max-h-[85vh] flex flex-col"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">

                <div class="flex items-center justify-between pb-3 border-b border-[#EAEAEA] mb-4">
                    <div>
                        <h3 class="text-sm font-bold text-[#111111]">Inspeksi Data Perubahan (Payload)</h3>
                        <p class="text-[11px] text-[#787774]" x-text="payloadTitle"></p>
                    </div>
                    <button @click="modalPayload = false" class="text-[#787774] hover:text-[#111111]">✕</button>
                </div>

                <div class="flex-1 overflow-y-auto space-y-4 pr-1">
                    <template x-if="payloadLama">
                        <div>
                            <p class="text-[10px] font-bold text-[#991B1B] uppercase tracking-wider mb-1">Data Sebelumnya (Lama)</p>
                            <pre class="p-3 bg-[#FEF2F2] border border-[#FEE2E2] rounded-lg text-xs font-mono text-[#991B1B] overflow-x-auto whitespace-pre-wrap" x-text="JSON.stringify(payloadLama, null, 2)"></pre>
                        </div>
                    </template>

                    <template x-if="payloadBaru">
                        <div>
                            <p class="text-[10px] font-bold text-[#065F46] uppercase tracking-wider mb-1">Data Baru (Tersimpan)</p>
                            <pre class="p-3 bg-[#ECFDF5] border border-[#D1FAE5] rounded-lg text-xs font-mono text-[#065F46] overflow-x-auto whitespace-pre-wrap" x-text="JSON.stringify(payloadBaru, null, 2)"></pre>
                        </div>
                    </template>
                </div>

                <div class="pt-4 border-t border-[#EAEAEA] mt-4 flex justify-end">
                    <button @click="modalPayload = false" type="button" class="px-4 py-2 bg-[#111111] hover:bg-[#222222] text-white text-xs font-semibold rounded-lg">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection
