{{-- 401 Unauthorized: pengguna belum terautentikasi, arahkan ke halaman masuk --}}
@php
    $urlMasuk = \Illuminate\Support\Facades\Route::has('auth.masuk') ? route('auth.masuk') : url('/portal/masuk');
    $urlBerandaError = \Illuminate\Support\Facades\Route::has('beranda') ? route('beranda') : url('/');
@endphp
@include('errors.layout', [
    'kode' => 401,
    'judul' => 'Silakan Masuk Terlebih Dahulu',
    'deskripsi' => 'Halaman ini hanya dapat diakses setelah Anda masuk ke portal menggunakan akun yang terdaftar.',
    'ikon' => 'login',
    'nada' => 'netral',
    'aksiUtama' => ['label' => 'Masuk ke Portal', 'href' => $urlMasuk, 'ikon' => 'login'],
    'aksiLain' => ['label' => 'Kembali ke Beranda', 'href' => $urlBerandaError, 'ikon' => 'home'],
])
