{{-- =========================================================================
     KOMPONEN REUSABLE: KARTU STATISTIK / METRIC CARD (STANDAR SIMPIKAT)
     Digunakan untuk kartu ringkasan data di dashboard.
     
     Parameter Props:
     - $judul       : Label metrik (contoh: 'Total Warga Belajar')
     - $nilai       : Nilai numerik / teks utama (contoh: '342')
     - $subteks     : Keterangan tambahan (contoh: '+12 pendaftar baru')
     - $warna       : 'emerald', 'sky', 'amber', 'rose', 'indigo', 'slate'
     - $icon        : Slot icon atau SVG path
     - $url         : URL tautan tujuan jika kartu dapat diklik (opsional)
     ========================================================================= --}}
@props([
    'judul' => 'Metrik Data',
    'nilai' => '0',
    'subteks' => null,
    'warna' => 'emerald',
    'url' => null,
])

@php
    $temaWarna = match ($warna) {
        'sky' => [
            'bg_icon' => 'bg-sky-50 text-sky-600 border-sky-100',
            'badge' => 'text-sky-700 bg-sky-50',
            'border_hover' => 'hover:border-sky-300'
        ],
        'amber' => [
            'bg_icon' => 'bg-amber-50 text-amber-600 border-amber-100',
            'badge' => 'text-amber-700 bg-amber-50',
            'border_hover' => 'hover:border-amber-300'
        ],
        'rose' => [
            'bg_icon' => 'bg-rose-50 text-rose-600 border-rose-100',
            'badge' => 'text-rose-700 bg-rose-50',
            'border_hover' => 'hover:border-rose-300'
        ],
        'indigo' => [
            'bg_icon' => 'bg-indigo-50 text-indigo-600 border-indigo-100',
            'badge' => 'text-indigo-700 bg-indigo-50',
            'border_hover' => 'hover:border-indigo-300'
        ],
        'slate' => [
            'bg_icon' => 'bg-slate-100 text-slate-600 border-slate-200',
            'badge' => 'text-slate-700 bg-slate-100',
            'border_hover' => 'hover:border-slate-300'
        ],
        default => [
            'bg_icon' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
            'badge' => 'text-emerald-700 bg-emerald-50',
            'border_hover' => 'hover:border-emerald-300'
        ],
    };
@endphp

<{{ $url ? 'a href='.$url : 'div' }} class="relative p-5 sm:p-6 rounded-3xl bg-white border border-slate-200/80 shadow-sm transition-all duration-200 {{ $url ? 'hover:shadow-md hover:-translate-y-0.5 cursor-pointer ' . $temaWarna['border_hover'] : '' }}">
    <div class="flex items-center justify-between gap-4">
        <div class="flex-1 min-w-0">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1 truncate">{{ $judul }}</p>
            <h3 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">{{ $nilai }}</h3>
            @if($subteks)
                <p class="text-[11px] font-medium text-slate-500 mt-1.5 flex items-center gap-1 truncate">
                    {{ $subteks }}
                </p>
            @endif
        </div>

        <div class="w-12 h-12 rounded-2xl {{ $temaWarna['bg_icon'] }} border flex items-center justify-center shrink-0">
            {{ $slot ?? '' }}
        </div>
    </div>
</{{ $url ? 'a' : 'div' }}>
