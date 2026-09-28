{{-- =========================================================================
     KOMPONEN REUSABLE: BADGE STATUS (STANDAR SIMPIKAT)
     Digunakan untuk menampilkan indikator status dengan gaya warna seragam.
     
     Parameter Props:
     - $status : Nilai status string (contoh: 'aktif', 'terverifikasi', 'menunggu', 'ditolak', 'lengkap', 'terkunci')
     - $label  : Teks label yang ditampilkan (opsional, jika kosong diformat otomatis)
     - $ukuran : 'sm' (kecil/default), 'md' (sedang), 'lg' (besar)
     ========================================================================= --}}
@props([
    'status' => 'aktif',
    'label' => null,
    'ukuran' => 'sm'
])

@php
    $st = strtolower(trim((string) $status));
    
    // Pemetaan warna status
    $config = match ($st) {
        'aktif', 'terverifikasi', 'lulus', 'selesai', 'lengkap', 'disetujui', 'sudah_bayar', 'valid' => [
            'bg' => 'bg-emerald-50 text-emerald-700 border-emerald-200/80',
            'dot' => 'bg-emerald-500',
            'icon' => 'check',
            'default_label' => 'Aktif'
        ],
        'menunggu', 'proses', 'draf', 'pending', 'belum_lengkap', 'belum_bayar', 'review' => [
            'bg' => 'bg-amber-50 text-amber-700 border-amber-200/80',
            'dot' => 'bg-amber-500 animate-pulse',
            'icon' => 'clock',
            'default_label' => 'Menunggu'
        ],
        'nonaktif', 'ditolak', 'dibatalkan', 'tidak_aktif', 'keluar', 'drop_out', 'kedaluwarsa' => [
            'bg' => 'bg-rose-50 text-rose-700 border-rose-200/80',
            'dot' => 'bg-rose-500',
            'icon' => 'x',
            'default_label' => 'Nonaktif'
        ],
        'terkunci', 'locked', 'arsip', 'permanen' => [
            'bg' => 'bg-indigo-50 text-indigo-700 border-indigo-200/80',
            'dot' => 'bg-indigo-500',
            'icon' => 'lock',
            'default_label' => 'Terkunci'
        ],
        'info', 'publikasi', 'dibuka' => [
            'bg' => 'bg-sky-50 text-sky-700 border-sky-200/80',
            'dot' => 'bg-sky-500',
            'icon' => 'info',
            'default_label' => 'Publikasi'
        ],
        default => [
            'bg' => 'bg-slate-50 text-slate-700 border-slate-200/80',
            'dot' => 'bg-slate-400',
            'icon' => 'dot',
            'default_label' => ucfirst(str_replace('_', ' ', $st))
        ]
    };

    $teksLabel = $label ?? ($config['default_label'] ?: ucfirst(str_replace('_', ' ', $st)));
    
    $pad = match($ukuran) {
        'lg' => 'px-3 py-1.5 text-xs',
        'md' => 'px-2.5 py-1 text-[11px]',
        default => 'px-2 py-0.5 text-[10px]'
    };
@endphp

<span class="inline-flex items-center gap-1.5 font-bold rounded-full border {{ $config['bg'] }} {{ $pad }}">
    <span class="w-1.5 h-1.5 rounded-full {{ $config['dot'] }}"></span>
    <span>{{ $teksLabel }}</span>
</span>
