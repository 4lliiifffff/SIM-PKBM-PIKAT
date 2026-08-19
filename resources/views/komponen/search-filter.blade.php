@props([
    'actionUrl' => '',
    'nameCari' => 'cari',
    'nilaiCari' => null,
    'nilaiKategori' => null,
    'nameKategori' => 'kategori',
    'labelCari' => 'Cari...',
    'opsiKategori' => [],
    'labelKategori' => 'Semua Kategori',
    'totalHasil' => null,
    'filterAktif' => false,
])

<div class="bg-white rounded-lg border border-surface-border p-5 mb-6">
    <form method="GET" action="{{ $actionUrl }}" class="flex flex-col sm:flex-row gap-4 items-center flex-wrap">

        {{-- Kotak Pencarian --}}
        <div class="relative w-full sm:flex-1 min-w-[200px]">
            <span class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-slate-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                          d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </span>
            <input type="text"
                   name="{{ $nameCari }}"
                   value="{{ $nilaiCari }}"
                   placeholder="{{ $labelCari }}"
                   class="w-full pl-9 pr-4 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900 focus:ring-1 focus:ring-ink-900 placeholder-slate-400">
        </div>

        {{-- Dropdown Filter Kategori --}}
        @if(!empty($opsiKategori))
            <div class="w-full sm:w-56">
                <select name="{{ $nameKategori }}"
                        class="w-full py-2 px-3 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900">
                    <option value="">{{ $labelKategori }}</option>
                    @foreach($opsiKategori as $id => $nama)
                        <option value="{{ $id }}" {{ (string) $nilaiKategori === (string) $id ? 'selected' : '' }}>
                            {{ $nama }}
                        </option>
                    @endforeach
                </select>
            </div>
        @endif

        {{-- Tombol Aksi --}}
        <div class="w-full sm:w-auto flex items-center gap-2">
            <button type="submit"
                    class="px-5 py-2 bg-ink-900 hover:bg-ink-700 text-white text-xs font-semibold uppercase tracking-wider rounded-lg transition-colors flex items-center justify-center gap-1.5 cursor-pointer">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                          d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                Cari
            </button>

            @if($filterAktif)
                <a href="{{ $actionUrl }}"
                   class="px-4 py-2 bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-semibold uppercase tracking-wider rounded-lg transition-colors flex items-center justify-center gap-1 cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                              d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Reset
                </a>
            @endif
        </div>

    </form>

    {{-- Indikator Filter Aktif + Total Hasil --}}
    @if($filterAktif)
        <div class="mt-3 pt-3 border-t border-surface-border flex items-center gap-2 flex-wrap">
            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 bg-amber-50 border border-amber-200 text-amber-700 rounded text-[10px] font-bold uppercase tracking-wider">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/>
                </svg>
                Filter Aktif
            </span>
            @if($totalHasil !== null)
                <span class="text-xs text-muted-600">
                    Menampilkan <strong class="text-ink-900">{{ number_format($totalHasil) }}</strong> hasil
                </span>
            @endif
        </div>
    @endif
</div>
