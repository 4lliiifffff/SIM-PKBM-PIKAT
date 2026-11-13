{{-- 500 Internal Server Error: mode aman tanpa basis data, tanpa detail teknis --}}
@php
    $urlBerandaError = \Illuminate\Support\Facades\Route::has('beranda') ? route('beranda') : url('/');
@endphp
@include('errors.layout', [
    'kode' => 500,
    'judul' => 'Terjadi Kesalahan Sistem',
    'deskripsi' => 'Server mengalami kendala saat memproses permintaan Anda. Kejadian ini telah tercatat untuk ditindaklanjuti. Silakan coba beberapa saat lagi.',
    'ikon' => 'alert',
    'nada' => 'bahaya',
    'modeAman' => true,
    'aksiUtama' => ['label' => 'Coba Lagi', 'muatUlang' => true, 'ikon' => 'refresh'],
    'aksiLain' => ['label' => 'Kembali ke Beranda', 'href' => $urlBerandaError, 'ikon' => 'home'],
])
