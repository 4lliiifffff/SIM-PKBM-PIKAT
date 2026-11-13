{{-- 503 Service Unavailable: pemeliharaan atau layanan sementara tidak tersedia --}}
@include('errors.layout', [
    'kode' => 503,
    'judul' => 'Layanan Sedang Dalam Pemeliharaan',
    'deskripsi' => 'SIMPIKAT sedang menjalani pemeliharaan terjadwal atau sementara tidak tersedia. Silakan kembali beberapa saat lagi.',
    'ikon' => 'cog',
    'nada' => 'peringatan',
    'modeAman' => true,
    'aksiUtama' => ['label' => 'Coba Lagi', 'muatUlang' => true, 'ikon' => 'refresh'],
    'tampilkanKembali' => false,
])
