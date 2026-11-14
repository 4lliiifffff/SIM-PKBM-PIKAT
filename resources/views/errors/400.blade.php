{{-- 400 Bad Request: permintaan tidak valid --}}
@include('errors.layout', [
    'kode' => 400,
    'judul' => 'Permintaan Tidak Valid',
    'deskripsi' => 'Permintaan tidak dapat diproses karena format atau data yang dikirim tidak sesuai. Periksa kembali isian Anda, lalu coba lagi.',
    'ikon' => 'alert',
    'nada' => 'peringatan',
    'aksiLain' => ['label' => 'Coba Muat Ulang', 'muatUlang' => true, 'ikon' => 'refresh'],
    'tampilkanDasbor' => true,
])
