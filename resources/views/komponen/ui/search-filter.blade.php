@props([
    'actionUrl' => '',
    'nameCari' => 'cari',
    'nilaiCari' => null,
    'nilaiKategori' => null,
    'nameKategori' => 'kategori',
    'labelCari' => 'Cari kata kunci...',
    'opsiKategori' => [],
    'labelKategori' => 'Semua Kategori',
    'totalHasil' => null,
    'filterAktif' => false,
])

<div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 mb-6 shadow-xs">
    <form method="GET" action="{{ $actionUrl }}" class="flex flex-col sm:flex-row gap-2.5 sm:gap-3 items-stretch sm:items-center">

        {{-- Kotak Pencarian --}}
        <div class="relative flex-1 min-w-[200px]">
            <span class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-slate-400">
                <x-komponen.ikon nama="search" kelas="w-4 h-4" />
            </span>
            <input type="text"
                   name="{{ $nameCari }}"
                   value="{{ $nilaiCari }}"
                   placeholder="{{ $labelCari }}"
                   class="w-full pl-9 pr-4 py-2 text-xs border border-slate-200 rounded-xl bg-white text-slate-900 focus:outline-none focus:border-slate-900 focus:ring-2 focus:ring-slate-900/10 placeholder-slate-400 min-h-[38px] transition-all">
        </div>

        {{-- Dropdown Filter Kategori Searchable --}}
        @if(!empty($opsiKategori))
            <div class="w-full sm:w-60">
                <x-komponen.ui.dropdown-searchable
                    :name="$nameKategori"
                    :value="$nilaiKategori"
                    :placeholder="$labelKategori"
                    :opsi="$opsiKategori"
                    :clearable="true"
                    searchPlaceholder="Cari kategori..."
                    ukuran="sm"
                />
            </div>
        @endif

        {{-- Tombol Aksi Serasi --}}
        <div class="flex items-center gap-2 shrink-0">
            <x-komponen.ui.tombol
                tipe="submit"
                varian="primary"
                ukuran="sm"
                ikon="search"
                label="Cari"
                class="flex-1 sm:flex-none justify-center"
            />

            @if($filterAktif)
                <x-komponen.ui.tombol
                    tautan="{{ $actionUrl }}"
                    varian="secondary"
                    ukuran="sm"
                    ikon="rotate-ccw"
                    label="Reset"
                    class="flex-1 sm:flex-none justify-center"
                />
            @endif
        </div>

    </form>

    {{-- Indikator Filter Aktif + Total Hasil --}}
    @if($filterAktif)
        <div class="mt-3 pt-3 border-t border-slate-100 flex items-center gap-2 flex-wrap text-xs">
            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 bg-amber-50 border border-amber-200 text-amber-700 rounded-full text-[10px] font-bold uppercase tracking-wider">
                <x-komponen.ikon nama="filter" kelas="w-3 h-3" />
                Filter Aktif
            </span>
            @if($totalHasil !== null)
                <span class="text-slate-500 font-medium">
                    Ditemukan <strong class="text-slate-900 font-bold">{{ number_format($totalHasil) }}</strong> data
                </span>
            @endif
        </div>
    @endif
</div>
