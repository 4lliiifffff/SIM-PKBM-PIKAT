{{-- =========================================================================
     KOMPONEN BLADE TERPUSAT: TOMBOL STANDAR (SIMPIKAT DESIGN SYSTEM)
     Anti-UI Slop: Layout presisi, proporsional, hemat ruang, dan responsif mobile-first.
     
     Penggunaan:
     <x-komponen.ui.tombol varian="primary" ukuran="sm" ikon="plus">Tambah Data</x-komponen.ui.tombol>
     <x-komponen.ui.tombol tipe="link" href="{{ route(...) }}" varian="secondary" ikon="arrow-left">Kembali</x-komponen.ui.tombol>
     <x-komponen.ui.tombol varian="danger" ikon="trash" hanyaIkon title="Hapus Data" />
     ========================================================================= --}}

@props([
    'tipe'       => 'button', // 'button', 'submit', 'reset', 'link'
    'href'       => null,
    'tautan'     => null,
    'url'        => null,
    'label'      => null,
    'varian'     => 'primary', // 'primary', 'secondary', 'danger', 'emerald', 'amber', 'ghost', 'action-edit', 'action-delete', 'action-view', 'action-download'
    'ukuran'     => 'sm', // 'xs', 'sm', 'md', 'lg'
    'ikon'       => null,
    'posisiIkon' => 'kiri', // 'kiri', 'kanan'
    'hanyaIkon'  => false,
    'disabled'   => false,
    'kelas'      => '',
])

@php
    $urlTautan = $href ?? $tautan ?? $url ?? null;
    $teksTombol = trim((string) $slot) !== '' ? $slot : ($label ?? '');
    $isLink = ($tipe === 'link' || !empty($urlTautan));

    // Pemetaan Ikon Default Otomatis Berdasarkan Varian Aksi
    if (empty($ikon)) {
        $defaultIkonMap = [
            'action-edit'     => 'edit',
            'action-delete'   => 'trash',
            'action-view'     => 'eye',
            'action-download' => 'download',
            'action-print'    => 'printer',
        ];
        $ikon = $defaultIkonMap[$varian] ?? null;
    }

    // Basis Layout & Ergonomi
    $baseKelas = "inline-flex items-center justify-center font-bold tracking-normal transition-all duration-150 select-none focus:outline-none focus:ring-2 focus:ring-offset-1 disabled:opacity-50 disabled:pointer-events-none active:scale-[0.98]";

    // Dukungan Alias Bahasa Indonesia & Normalisasi Varian
    $varianNormal = strtolower(trim((string) $varian));
    $aliasVarian = [
        'primer'     => 'primary',
        'sekunder'   => 'secondary',
        'netral'     => 'secondary',
        'bahaya'     => 'danger',
        'sukses'     => 'emerald',
        'peringatan' => 'amber',
        'warning'    => 'amber',
        'batal'      => 'secondary',
        'hapus'      => 'danger',
    ];
    $varianKunci = $aliasVarian[$varianNormal] ?? $varianNormal;

    // Ukuran Padding & Font (Kompak, Proporsional, Tanpa Ruang Berlebih)
    if ($hanyaIkon) {
        $ukuranMap = [
            'xs' => 'p-1.5 min-h-[32px] min-w-[32px] sm:min-h-[28px] sm:min-w-[28px] rounded-lg text-xs',
            'sm' => 'p-2 min-h-[40px] min-w-[40px] sm:min-h-[34px] sm:min-w-[34px] rounded-xl text-xs',
            'md' => 'p-2.5 min-h-[44px] min-w-[44px] sm:min-h-[38px] sm:min-w-[38px] rounded-xl text-sm',
            'lg' => 'p-3 min-h-[48px] min-w-[48px] rounded-2xl text-base',
        ];
        $ukuranIkon = [
            'xs' => 'w-3.5 h-3.5',
            'sm' => 'w-4 h-4',
            'md' => 'w-4 h-4 sm:w-5 sm:h-5',
            'lg' => 'w-5 h-5 sm:w-6 sm:h-6',
        ];
    } else {
        $ukuranMap = [
            'xs' => 'px-2.5 py-1 min-h-[32px] sm:min-h-[28px] text-[11px] rounded-lg gap-1.5',
            'sm' => 'px-3 py-1.5 min-h-[38px] sm:min-h-[34px] text-xs rounded-xl gap-1.5',
            'md' => 'px-4 py-2 min-h-[44px] sm:min-h-[40px] text-xs sm:text-sm rounded-xl gap-2',
            'lg' => 'px-5 py-2.5 min-h-[48px] sm:min-h-[44px] text-sm sm:text-base rounded-2xl gap-2.5',
        ];
        $ukuranIkon = [
            'xs' => 'w-3.5 h-3.5',
            'sm' => 'w-4 h-4',
            'md' => 'w-4 h-4',
            'lg' => 'w-5 h-5',
        ];
    }

    $ukuranClass = $ukuranMap[$ukuran] ?? $ukuranMap['sm'];
    $ikonClass = $ukuranIkon[$ukuran] ?? $ukuranIkon['sm'];

    // Skema Warna Semantik Terpadu
    $varianMap = [
        'primary' => 'bg-slate-900 hover:bg-slate-800 text-white shadow-xs focus:ring-slate-900 border border-slate-900',
        'secondary' => 'bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 shadow-xs focus:ring-slate-400',
        'emerald' => 'bg-emerald-600 hover:bg-emerald-700 text-white shadow-xs shadow-emerald-600/20 focus:ring-emerald-500 border border-emerald-600',
        'amber' => 'bg-amber-600 hover:bg-amber-700 text-white shadow-xs shadow-amber-600/20 focus:ring-amber-500 border border-amber-600',
        'danger' => 'bg-rose-600 hover:bg-rose-700 text-white shadow-xs shadow-rose-600/20 focus:ring-rose-500 border border-rose-600',
        'ghost' => 'bg-transparent hover:bg-slate-100 text-slate-600 hover:text-slate-900 border border-transparent focus:ring-slate-300',
        
        // Varian Khusus Baris Tabel / Compact Row Actions
        'action-edit' => 'bg-white hover:bg-slate-50 text-slate-700 hover:text-blue-700 border border-slate-200 hover:border-blue-300 focus:ring-blue-400',
        'action-delete' => 'bg-rose-50 hover:bg-rose-100 text-rose-700 hover:text-rose-800 border border-rose-200 hover:border-rose-300 focus:ring-rose-400',
        'action-view' => 'bg-slate-100 hover:bg-slate-200 text-slate-700 hover:text-slate-900 border border-slate-200 focus:ring-slate-400',
        'action-download' => 'bg-emerald-50 hover:bg-emerald-100 text-emerald-700 hover:text-emerald-800 border border-emerald-200 hover:border-emerald-300 focus:ring-emerald-400',
        'action-print' => 'bg-indigo-50 hover:bg-indigo-100 text-indigo-700 hover:text-indigo-800 border border-indigo-200 hover:border-indigo-300 focus:ring-indigo-400',
    ];

    $varianClass = $varianMap[$varianKunci] ?? $varianMap['primary'];
    $finalClass = "{$baseKelas} {$ukuranClass} {$varianClass} {$kelas}";
@endphp

@if($isLink)
    <a href="{{ $urlTautan }}" {{ $attributes->merge(['class' => $finalClass]) }}>
        @if($ikon && $posisiIkon === 'kiri')
            <x-komponen.ikon :nama="$ikon" :kelas="$ikonClass" />
        @endif
        @if(!$hanyaIkon && $teksTombol !== '')
            <span>{{ $teksTombol }}</span>
        @endif
        @if($ikon && $posisiIkon === 'kanan')
            <x-komponen.ikon :nama="$ikon" :kelas="$ikonClass" />
        @endif
    </a>
@else
    <button type="{{ $tipe }}" {{ $disabled ? 'disabled' : '' }} {{ $attributes->merge(['class' => $finalClass]) }}>
        @if($ikon && $posisiIkon === 'kiri')
            <x-komponen.ikon :nama="$ikon" :kelas="$ikonClass" />
        @endif
        @if(!$hanyaIkon && $teksTombol !== '')
            <span>{{ $teksTombol }}</span>
        @endif
        @if($ikon && $posisiIkon === 'kanan')
            <x-komponen.ikon :nama="$ikon" :kelas="$ikonClass" />
        @endif
    </button>
@endif
