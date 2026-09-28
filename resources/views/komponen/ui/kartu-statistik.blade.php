@props([
    'judul' => 'Metrik Data',
    'nilai' => '0',
    'subteks' => null,
    'warna' => 'emerald',
    'url' => null,
    'icon' => null,
])

@php
    $temaWarna = match ($warna) {
        'sky' => [
            'badge' => 'bg-sky-50 text-sky-700 border-sky-200/80',
            'dot' => 'bg-sky-500',
            'border_hover' => 'hover:border-sky-300'
        ],
        'amber' => [
            'badge' => 'bg-amber-50 text-amber-700 border-amber-200/80',
            'dot' => 'bg-amber-500',
            'border_hover' => 'hover:border-amber-300'
        ],
        'rose' => [
            'badge' => 'bg-rose-50 text-rose-700 border-rose-200/80',
            'dot' => 'bg-rose-500',
            'border_hover' => 'hover:border-rose-300'
        ],
        'indigo' => [
            'badge' => 'bg-indigo-50 text-indigo-700 border-indigo-200/80',
            'dot' => 'bg-indigo-500',
            'border_hover' => 'hover:border-indigo-300'
        ],
        'slate' => [
            'badge' => 'bg-slate-100 text-slate-700 border-slate-200',
            'dot' => 'bg-slate-500',
            'border_hover' => 'hover:border-slate-300'
        ],
        default => [
            'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200/80',
            'dot' => 'bg-emerald-500',
            'border_hover' => 'hover:border-emerald-300'
        ],
    };

    $hasSlotContent = isset($slot) && !empty(trim((string)$slot));
@endphp

<{{ $url ? 'a href='.$url : 'div' }} class="relative p-4 sm:p-5 rounded-2xl bg-white border border-slate-200 shadow-2xs transition-all duration-200 flex flex-col justify-between {{ $url ? 'hover:shadow-md hover:-translate-y-0.5 cursor-pointer ' . $temaWarna['border_hover'] : '' }}">
    <div>
        <div class="flex items-center justify-between gap-2 mb-2">
            <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-slate-500 truncate flex-1 min-w-0">
                {{ $judul }}
            </span>
            <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $temaWarna['badge'] }} shrink-0">
                <span class="w-1.5 h-1.5 rounded-full {{ $temaWarna['dot'] }}"></span>
                @if($icon)
                    <x-komponen.ikon :nama="$icon" kelas="w-3 h-3" />
                @elseif($hasSlotContent)
                    {{ $slot }}
                @endif
            </span>
        </div>

        <div class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight break-words font-mono">
            {{ $nilai }}
        </div>
    </div>

    @if($subteks)
        <div class="text-[10px] sm:text-[11px] font-medium text-slate-500 mt-2 pt-2 border-t border-slate-100 flex items-center gap-1 truncate">
            {{ $subteks }}
        </div>
    @endif
</{{ $url ? 'a' : 'div' }}>
