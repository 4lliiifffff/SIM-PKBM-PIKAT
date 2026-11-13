{{-- 404 Not Found: halaman atau data tidak ditemukan --}}
@php
    $urlProgram = \Illuminate\Support\Facades\Route::has('program.index') ? route('program.index') : url('/program');
@endphp
@include('errors.layout', [
    'kode' => 404,
    'judul' => 'Halaman Tidak Ditemukan',
    'deskripsi' => 'Alamat yang Anda tuju tidak tersedia, telah dipindahkan, atau terdapat kesalahan penulisan pada URL.',
    'ikon' => 'search',
    'nada' => 'netral',
    'aksiLain' => ['label' => 'Lihat Program Kesetaraan', 'href' => $urlProgram, 'ikon' => 'academic'],
    'tampilkanDasbor' => true,
])
