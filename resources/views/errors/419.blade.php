{{-- 419 Page Expired: sesi atau token CSRF kedaluwarsa --}}
@php
    $urlMasuk = \Illuminate\Support\Facades\Route::has('auth.masuk') ? route('auth.masuk') : url('/portal/masuk');
    $urlBerandaError = \Illuminate\Support\Facades\Route::has('beranda') ? route('beranda') : url('/');
@endphp
@include('errors.layout', [
    'kode' => 419,
    'judul' => 'Sesi Telah Berakhir',
    'deskripsi' => 'Halaman terlalu lama tidak digunakan sehingga token keamanan formulir telah kedaluwarsa.',
    'ikon' => 'clock',
    'nada' => 'peringatan',
    'catatan' => 'Demi keamanan, data formulir yang belum tersimpan perlu diisi dan dikirim ulang.',
    'aksiUtama' => ['label' => 'Masuk Kembali', 'href' => $urlMasuk, 'ikon' => 'login'],
    'aksiLain' => ['label' => 'Kembali ke Beranda', 'href' => $urlBerandaError, 'ikon' => 'home'],
])
