{{-- 429 Too Many Requests: pembatasan laju permintaan (throttle) --}}
@php
    $tungguDetik = null;
    if (isset($exception) && method_exists($exception, 'getHeaders')) {
        $nilaiRetry = $exception->getHeaders()['Retry-After'] ?? null;
        $tungguDetik = is_numeric($nilaiRetry) ? (int) $nilaiRetry : null;
    }
    $catatanTunggu = $tungguDetik
        ? 'Anda dapat mencoba kembali dalam sekitar '.$tungguDetik.' detik.'
        : 'Tunggu beberapa saat sebelum mencoba kembali.';
@endphp
@include('errors.layout', [
    'kode' => 429,
    'judul' => 'Terlalu Banyak Permintaan',
    'deskripsi' => 'Sistem menerima terlalu banyak permintaan dari perangkat Anda dalam waktu singkat. Pembatasan ini melindungi akun dan layanan.',
    'ikon' => 'clock',
    'nada' => 'peringatan',
    'catatan' => $catatanTunggu,
    'aksiLain' => ['label' => 'Coba Muat Ulang', 'muatUlang' => true, 'ikon' => 'refresh'],
])
