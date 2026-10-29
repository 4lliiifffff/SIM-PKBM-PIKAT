@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi Halaman Sederhana" class="flex items-center justify-between gap-3 py-2 w-full">
        {{-- Tombol Sebelumnya --}}
        @if ($paginator->onFirstPage())
            <span class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 min-h-[44px] sm:min-h-[38px] sm:py-2 text-xs font-semibold text-slate-400 bg-slate-50 border border-slate-200 rounded-xl cursor-not-allowed opacity-60 select-none">
                <x-komponen.ikon nama="chevron-left" kelas="w-4 h-4 shrink-0" />
                <span>Sebelumnya</span>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 min-h-[44px] sm:min-h-[38px] sm:py-2 text-xs font-bold text-slate-700 bg-white border border-slate-200 rounded-xl shadow-2xs hover:bg-slate-50 hover:text-navy-950 active:scale-95 transition-all">
                <x-komponen.ikon nama="chevron-left" kelas="w-4 h-4 shrink-0" />
                <span>Sebelumnya</span>
            </a>
        @endif

        {{-- Indikator Halaman (Opsional / Penanda Tengah) --}}
        <span class="text-xs font-medium text-slate-500">
            Halaman <strong class="font-bold text-slate-900">{{ $paginator->currentPage() }}</strong>
        </span>

        {{-- Tombol Berikutnya --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 min-h-[44px] sm:min-h-[38px] sm:py-2 text-xs font-bold text-slate-700 bg-white border border-slate-200 rounded-xl shadow-2xs hover:bg-slate-50 hover:text-navy-950 active:scale-95 transition-all">
                <span>Berikutnya</span>
                <x-komponen.ikon nama="chevron-right" kelas="w-4 h-4 shrink-0" />
            </a>
        @else
            <span class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 min-h-[44px] sm:min-h-[38px] sm:py-2 text-xs font-semibold text-slate-400 bg-slate-50 border border-slate-200 rounded-xl cursor-not-allowed opacity-60 select-none">
                <span>Berikutnya</span>
                <x-komponen.ikon nama="chevron-right" kelas="w-4 h-4 shrink-0" />
            </span>
        @endif
    </nav>
@endif

