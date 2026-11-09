{{-- =========================================================================
     KOMPONEN REUSABLE: METADATA FAVICON STANDAR SIMPIKAT (CROSS-BROWSER)
     Mendukung Multi-Resolusi Browser Modern, Apple Touch Icon, dan Android PWA
     ========================================================================= --}}
@php
    $favUrl = favicon_situs();
    $v = file_exists(public_path('favicon.ico')) ? filemtime(public_path('favicon.ico')) : '1';
@endphp
<link rel="icon" type="image/x-icon" href="{{ $favUrl }}">
<link rel="shortcut icon" type="image/x-icon" href="{{ $favUrl }}">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v={{ $v }}">
<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}?v={{ $v }}">
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v={{ $v }}">
<link rel="manifest" href="{{ asset('site.webmanifest') }}?v={{ $v }}">
<meta name="theme-color" content="#1B3A78">
<meta name="msapplication-TileColor" content="#1B3A78">

