{{-- 403 Forbidden: tidak memiliki izin. Tidak menyediakan jalur akses alternatif. --}}
@php
    $urlKontak = \Illuminate\Support\Facades\Route::has('kontak') ? route('kontak') : url('/kontak');
@endphp
@include('errors.layout', [
    'kode' => 403,
    'judul' => 'Akses Ditolak',
    'deskripsi' => 'Akun Anda tidak memiliki hak akses ke halaman ini. Hak akses ditetapkan berdasarkan peran pengguna di SIMPIKAT.',
    'ikon' => 'lock',
    'nada' => 'bahaya',
    'catatan' => 'Jika Anda merasa seharusnya memiliki akses, hubungi administrator untuk peninjauan peran akun.',
    'aksiLain' => ['label' => 'Hubungi Administrator', 'href' => $urlKontak, 'ikon' => 'mail'],
    'tampilkanDasbor' => true,
])
