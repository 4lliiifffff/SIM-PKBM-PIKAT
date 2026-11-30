{{-- =========================================================================
     KOMPONEN REUSABLE: METADATA FAVICON STANDAR SIMPIKAT (CROSS-BROWSER)
     Mendukung Favicon Dinamis CMS (WebP/PNG/SVG/ICO) dengan Cache-Busting
     serta fallback otomatis ke aset statis jika belum diatur di CMS.
     ========================================================================= --}}
@php
    $favUrl = favicon_situs();
    $favMime = favicon_mime_type($favUrl);
    $favPath = (string) parse_url($favUrl, PHP_URL_PATH);
    $isCustomFavicon = ! str_ends_with(strtolower($favPath), '/favicon.ico') && strtolower($favPath) !== 'favicon.ico';
    $v = file_exists(public_path('favicon.ico')) ? filemtime(public_path('favicon.ico')) : '1';
@endphp
<link rel="icon" type="{{ $favMime }}" href="{{ $favUrl }}">
<link rel="shortcut icon" type="{{ $favMime }}" href="{{ $favUrl }}">
@if($isCustomFavicon)
    <link rel="apple-touch-icon" href="{{ $favUrl }}">
@else
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v={{ $v }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}?v={{ $v }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v={{ $v }}">
@endif
<link rel="manifest" href="{{ asset('site.webmanifest') }}?v={{ $v }}">
<meta name="theme-color" content="#1B3A78">
<meta name="msapplication-TileColor" content="#1B3A78">
