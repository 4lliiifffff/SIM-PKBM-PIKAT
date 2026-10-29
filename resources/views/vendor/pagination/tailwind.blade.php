@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi Halaman" class="flex flex-col gap-3 py-2 w-full">

        {{-- Tampilan Khusus Layar Ponsel / Mobile (< sm) --}}
        <div class="flex flex-col gap-2.5 sm:hidden w-full">
            {{-- Informasi Ringkasan Data di Mobile --}}
            <div class="text-center text-xs font-medium text-slate-500">
                Menampilkan 
                <strong class="font-bold text-slate-900">{{ $paginator->firstItem() ?? 0 }}</strong> 
                sampai 
                <strong class="font-bold text-slate-900">{{ $paginator->lastItem() ?? 0 }}</strong> 
                dari 
                <strong class="font-bold text-slate-900">{{ $paginator->total() }}</strong> data
            </div>

            {{-- Tombol Navigasi Jempol Ergonomis di Mobile (Touch Target >= 44x44px) --}}
            <div class="flex items-center justify-between gap-2 w-full">
                {{-- Tombol Sebelumnya Mobile --}}
                @if ($paginator->onFirstPage())
                    <span class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2.5 min-h-[44px] text-xs font-semibold text-slate-400 bg-slate-50 border border-slate-200 rounded-xl cursor-not-allowed opacity-60 flex-1 select-none">
                        <x-komponen.ikon nama="chevron-left" kelas="w-4 h-4 shrink-0" />
                        <span>Sebelumnya</span>
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2.5 min-h-[44px] text-xs font-bold text-slate-700 bg-white border border-slate-200 rounded-xl shadow-2xs hover:bg-slate-50 hover:text-navy-950 active:scale-95 transition-all flex-1">
                        <x-komponen.ikon nama="chevron-left" kelas="w-4 h-4 shrink-0" />
                        <span>Sebelumnya</span>
                    </a>
                @endif

                {{-- Indikator Halaman Saat Ini Mobile --}}
                <span class="inline-flex items-center justify-center px-3 py-2.5 min-h-[44px] text-xs font-bold text-navy-950 bg-slate-100/90 border border-slate-200/80 rounded-xl shrink-0 select-none">
                    {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}
                </span>

                {{-- Tombol Berikutnya Mobile --}}
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2.5 min-h-[44px] text-xs font-bold text-slate-700 bg-white border border-slate-200 rounded-xl shadow-2xs hover:bg-slate-50 hover:text-navy-950 active:scale-95 transition-all flex-1">
                        <span>Berikutnya</span>
                        <x-komponen.ikon nama="chevron-right" kelas="w-4 h-4 shrink-0" />
                    </a>
                @else
                    <span class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2.5 min-h-[44px] text-xs font-semibold text-slate-400 bg-slate-50 border border-slate-200 rounded-xl cursor-not-allowed opacity-60 flex-1 select-none">
                        <span>Berikutnya</span>
                        <x-komponen.ikon nama="chevron-right" kelas="w-4 h-4 shrink-0" />
                    </span>
                @endif
            </div>
        </div>

        {{-- Tampilan Desktop & Tablet (>= sm) --}}
        <div class="hidden sm:flex sm:items-center sm:justify-between gap-4 w-full">
            {{-- Informasi Rentang Data --}}
            <div>
                <p class="text-xs text-slate-500 font-medium leading-5">
                    Menampilkan 
                    @if ($paginator->firstItem())
                        <strong class="font-bold text-slate-900">{{ $paginator->firstItem() }}</strong>
                        sampai
                        <strong class="font-bold text-slate-900">{{ $paginator->lastItem() }}</strong>
                    @else
                        <strong class="font-bold text-slate-900">{{ $paginator->count() }}</strong>
                    @endif
                    dari
                    <strong class="font-bold text-slate-900">{{ $paginator->total() }}</strong>
                    data
                </p>
            </div>

            {{-- Navigasi Angka Halaman & Tombol Panah Desktop --}}
            <div>
                <ul class="inline-flex items-center gap-1 list-none p-0 m-0">

                    {{-- Tombol Sebelumnya Desktop --}}
                    @if ($paginator->onFirstPage())
                        <li aria-disabled="true" aria-label="Halaman Sebelumnya">
                            <span class="inline-flex items-center justify-center gap-1 px-3 h-9 text-xs font-semibold text-slate-400 bg-slate-50 border border-slate-200 rounded-xl cursor-not-allowed select-none opacity-50">
                                <x-komponen.ikon nama="chevron-left" kelas="w-3.5 h-3.5" />
                                <span>Sebelumnya</span>
                            </span>
                        </li>
                    @else
                        <li>
                            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman Sebelumnya" class="inline-flex items-center justify-center gap-1 px-3 h-9 text-xs font-semibold text-slate-700 bg-white border border-slate-200 rounded-xl shadow-2xs hover:bg-slate-50 hover:text-navy-950 active:scale-95 transition-all">
                                <x-komponen.ikon nama="chevron-left" kelas="w-3.5 h-3.5" />
                                <span>Sebelumnya</span>
                            </a>
                        </li>
                    @endif

                    {{-- Elemen Nomor Halaman --}}
                    @foreach ($elements as $element)
                        {{-- Pemisah Tiga Titik (...) --}}
                        @if (is_string($element))
                            <li aria-disabled="true">
                                <span class="inline-flex items-center justify-center h-9 min-w-[36px] px-2 text-xs font-bold text-slate-400 select-none">
                                    {{ $element }}
                                </span>
                            </li>
                        @endif

                        {{-- Array Nomor Halaman --}}
                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <li aria-current="page">
                                        <span class="inline-flex items-center justify-center h-9 min-w-[36px] px-2.5 text-xs font-black text-white bg-navy-900 border border-navy-950 rounded-xl shadow-xs select-none">
                                            {{ $page }}
                                        </span>
                                    </li>
                                @else
                                    <li>
                                        <a href="{{ $url }}" aria-label="Buka halaman {{ $page }}" class="inline-flex items-center justify-center h-9 min-w-[36px] px-2.5 text-xs font-semibold text-slate-700 bg-white border border-slate-200 rounded-xl shadow-2xs hover:bg-slate-100 hover:text-navy-900 active:scale-95 transition-all">
                                            {{ $page }}
                                        </a>
                                    </li>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    {{-- Tombol Berikutnya Desktop --}}
                    @if ($paginator->hasMorePages())
                        <li>
                            <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman Berikutnya" class="inline-flex items-center justify-center gap-1 px-3 h-9 text-xs font-semibold text-slate-700 bg-white border border-slate-200 rounded-xl shadow-2xs hover:bg-slate-50 hover:text-navy-950 active:scale-95 transition-all">
                                <span>Berikutnya</span>
                                <x-komponen.ikon nama="chevron-right" kelas="w-3.5 h-3.5" />
                            </a>
                        </li>
                    @else
                        <li aria-disabled="true" aria-label="Halaman Berikutnya">
                            <span class="inline-flex items-center justify-center gap-1 px-3 h-9 text-xs font-semibold text-slate-400 bg-slate-50 border border-slate-200 rounded-xl cursor-not-allowed select-none opacity-50">
                                <span>Berikutnya</span>
                                <x-komponen.ikon nama="chevron-right" kelas="w-3.5 h-3.5" />
                            </span>
                        </li>
                    @endif

                </ul>
            </div>
        </div>

    </nav>
@endif

