{{-- =========================================================================
     KOMPONEN REUSABLE: IKON SVG TERSTANDARISASI & BRAND IONICONS (SIMPIKAT)
     Anti-Decorative Slop: Menggunakan SVG path fungsional terstandarisasi.
     
     Penggunaan Blade Component:
     <x-komponen.ikon nama="whatsapp" kelas="w-5 h-5 text-emerald-500" />
     <x-komponen.ikon nama="document" kelas="w-4 h-4 text-ink-700" />
     
     Penggunaan @include:
     @include('komponen.ikon', ['nama' => 'wallet', 'kelas' => 'w-5 h-5'])
     ========================================================================= --}}
@props([
    'nama' => 'document',
    'kelas' => 'w-5 h-5',
    'strokeWidth' => '2'
])

@php
    $n = strtolower(trim((string) $nama));
    
    // Klasifikasi Ikon Brand (Ionicons 512x512 ViewBox) vs Ikon Fungsional (24x24 ViewBox)
    $isBrand = in_array($n, [
        'whatsapp', 'logo-whatsapp', 'wa',
        'instagram', 'logo-instagram', 'ig',
        'youtube', 'logo-youtube', 'yt',
        'facebook', 'logo-facebook', 'fb',
        'google', 'logo-google',
        'twitter', 'logo-twitter', 'x-corp', 'logo-x',
        'tiktok', 'logo-tiktok',
        'github', 'logo-github',
        'linkedin', 'logo-linkedin'
    ]);
@endphp

@if($isBrand)
    {{-- =========================================================================
         BRAND / SOCIAL ICONS (IONICONS OFFICIAL VECTORS - VIEWBOX 0 0 512 512)
         ========================================================================= --}}
    <svg class="{{ $kelas }}" viewBox="0 0 512 512" fill="currentColor" aria-hidden="true">
        @switch($n)
            @case('whatsapp')
            @case('logo-whatsapp')
            @case('wa')
                {{-- Ionicons: logo-whatsapp --}}
                <path d="M414.73 97.1A222.14 222.14 0 00256.94 32C134 32 33.92 131.49 33.87 253.77a221.72 221.72 0 0030.73 112.55L32 480l116.4-30.34A222.62 222.62 0 00256.9 475.5h.1c122.9 0 223-99.49 223.05-221.77a221 221 0 00-65.32-156.63zM256.9 438.66h-.08a184.75 184.75 0 01-94.13-25.77l-6.75-4-70 18.23 18.66-67.88-4.43-7a184 184 0 01-28.32-98.49c0-101.44 83.1-184 185.34-184A184.34 184.34 0 01442.2 254c-.05 101.49-83.15 184.06-185.3 184.66zm101.69-138.6c-5.57-2.78-33-16.2-38.08-18.05s-8.83-2.78-12.54 2.78-14.4 18-17.65 21.75-6.5 4.18-12.07 1.4-23.5-8.62-44.76-27.48c-16.55-14.7-27.72-32.84-31-38.41s-.35-8.59 2.44-11.36c2.5-2.49 5.57-6.5 8.36-9.75s3.72-5.56 5.57-9.28.93-6.96-.46-9.75-12.54-30.08-17.18-41.21c-4.52-10.84-9.12-9.37-12.54-9.54s-7-.21-10.7-.21a20.59 20.59 0 00-14.86 6.96c-5.11 5.57-19.5 19-19.5 46.41s19.95 53.84 22.74 57.55 39.24 59.62 95.06 83.6c13.28 5.71 23.64 9.12 31.73 11.69 13.34 4.22 25.48 3.63 35.07 2.2 10.7-1.6 33-13.46 37.63-26.46s4.64-24.13 3.25-26.46-5.11-3.71-10.68-6.49z"/>
                @break

            @case('instagram')
            @case('logo-instagram')
            @case('ig')
                {{-- Ionicons: logo-instagram --}}
                <path d="M349.33 69.33a93.62 93.62 0 0193.34 93.34v186.66a93.62 93.62 0 01-93.34 93.34H162.67a93.62 93.62 0 01-93.34-93.34V162.67a93.62 93.62 0 0193.34-93.34h186.66m0-37.33H162.67C90.8 32 32 90.8 32 162.67v186.66C32 421.2 90.8 480 162.67 480h186.66C421.2 480 480 421.2 480 349.33V162.67C480 90.8 421.2 32 349.33 32z"/>
                <path d="M256 149.33c-58.8 0-106.67 47.87-106.67 106.67S197.2 362.67 256 362.67 362.67 314.8 362.67 256 314.8 149.33 256 149.33zm0 176c-38.27 0-69.33-31.06-69.33-69.33S217.73 186.67 256 186.67 325.33 217.73 325.33 256 294.27 325.33 256 325.33z"/>
                <circle cx="373.33" cy="138.67" r="21.33"/>
                @break

            @case('youtube')
            @case('logo-youtube')
            @case('yt')
                {{-- Ionicons: logo-youtube --}}
                <path d="M508.64 148.79c0-45-33.1-81.2-74-81.2C379.2 64 256 64 256 64s-123.2 0-178.64 3.59c-40.9 0-74 36.2-74 81.2 0 0-3.36 63.5-3.36 107.21s3.36 107.21 3.36 107.21c0 45 33.1 81.2 74 81.2 55.44 3.59 178.64 3.59 178.64 3.59s123.2 0 178.64-3.59c40.9 0 74-36.2 74-81.2 0 0 3.36-63.5 3.36-107.21s-3.36-107.21-3.36-107.21zM208 336V176l144 80z"/>
                @break

            @case('facebook')
            @case('logo-facebook')
            @case('fb')
                {{-- Ionicons: logo-facebook --}}
                <path d="M480 257.35c0-123.7-100.3-224-224-224s-224 100.3-224 224c0 111.8 81.9 204.47 189 221.29V322.12h-56.89v-64.77H221V208c0-56.13 33.45-87.16 84.61-87.16 24.51 0 50.15 4.38 50.15 4.38v55.13H327.5c-27.81 0-36.51 17.26-36.51 35v42h62.12l-9.92 64.77H291v156.54c107.1-16.81 189-109.48 189-221.31z" fill-rule="evenodd"/>
                @break

            @case('google')
            @case('logo-google')
                {{-- Ionicons: logo-google --}}
                <path d="M473.16 221.48l-2.26-9.59H262.4v88.22h120.63c-12.92 58.2-63.8 93.85-120.63 93.85-69.8 0-126.52-56.61-126.52-126.31 0-69.7 56.72-126.31 126.52-126.31 39.97 0 64.71 15.27 79.9 29.4l67.4-67.4C368.4 63.9 319.47 43.1 262.4 43.1c-116 0-210 93.9-210 209.8s94 209.8 210 209.8c108.3 0 195.6-76.3 195.6-208.6 0-12.3-.9-23.7-2.84-32.62z"/>
                @break

            @case('twitter')
            @case('logo-twitter')
            @case('x-corp')
            @case('logo-x')
                {{-- Ionicons: logo-x (X / Twitter) --}}
                <path d="M389.2 48h70.6L305.6 224.2 487 464H345L233.7 318.6 106.5 464H35.8L200.7 275.5 26.8 48H172.4L272.9 180.9 389.2 48zM364.4 421.8h39.1L151.1 88.2h-42L364.4 421.8z"/>
                @break

            @case('tiktok')
            @case('logo-tiktok')
                {{-- Ionicons: logo-tiktok --}}
                <path d="M412.19 118.66a109.27 109.27 0 01-9.45-55 13.28 13.28 0 00-13.35-13.35h-64.79a12.55 12.55 0 00-12.54 12.57c-.11 71.36-.14 139.84-.14 211.28 0 49.33-28.79 93.71-73.23 103.77-50.55 11.45-98.37-24.11-98.37-73.81 0-41.52 30.64-76.69 71.91-81.58a13.33 13.33 0 0011.77-13.22V144.1a13.34 13.34 0 00-14.86-13.27C125 140.64 64 210.84 64 293.88 64 382.22 135.43 454 223.77 454c86.41 0 157.08-68.64 159.67-154.91v-123a175.76 175.76 0 00101.45 32 13.29 13.29 0 0013.34-13.29v-61.45a13.28 13.28 0 00-13.25-13.29 109.17 109.17 0 01-72.79-21.4z"/>
                @break

            @case('github')
            @case('logo-github')
                {{-- Ionicons: logo-github --}}
                <path fill-rule="evenodd" d="M256 32C132.3 32 32 134.9 32 261.7c0 101.5 64.2 187.6 153.2 217.9 11.2 2.1 15.3-5 15.3-11.1 0-5.5-.2-23.8-.3-43.1-62.3 13.9-75.5-27.1-75.5-27.1-10.2-26.5-24.9-33.6-24.9-33.6-20.3-14.3 1.5-14 1.5-14 22.5 1.6 34.4 23.7 34.4 23.7 20 35.1 52.4 25 65.2 19.1 2-14.8 7.8-25 14.2-30.7-49.7-5.8-102-25.5-102-113.5 0-25.1 8.7-45.6 23-61.6-2.3-5.8-10-29.2 2.2-60.8 0 0 18.8-6.2 61.6 23.5 17.9-5.1 37-7.6 56.1-7.7 19 .1 38.2 2.6 56.1 7.7 42.8-29.7 61.5-23.5 61.5-23.5 12.3 31.6 4.5 55 2.2 60.8 14.3 16.1 23 36.6 23 61.6 0 88.2-52.4 107.6-102.3 113.3 8 7.1 15.2 21.1 15.2 42.5 0 30.7-.3 55.5-.3 63 0 6.1 4 13.3 15.4 11C415.9 449.2 480 363.1 480 261.7 480 134.9 379.7 32 256 32z"/>
                @break

            @case('linkedin')
            @case('logo-linkedin')
                {{-- Ionicons: logo-linkedin --}}
                <path d="M444.17 32H70.28C49.85 32 32 46.7 32 66.89v341.41C32 428.3 49.85 448 70.28 448h373.89c20.5 0 37.83-19.7 37.83-39.7V66.89c0-20.19-17.33-34.89-37.83-34.89zM148.91 386.67h-60V194.22h60v192.45zm-30-218.89a34.72 34.72 0 1134.72-34.72 34.72 34.72 0 01-34.72 34.72zm267.76 218.89h-60V292.83c0-22.39-.41-51.19-31.18-51.19-31.21 0-36 24.38-36 49.58v95.45h-60V194.22h57.58v26.29h.82c8-15.18 27.59-31.18 56.79-31.18 60.75 0 71.99 40 71.99 92v105.34z"/>
                @break
        @endswitch
    </svg>
@else
    {{-- =========================================================================
         STANDARDIZED UI ACTION & FEATURE ICONS (HEROICONS SVG PATH - 24 X 24)
         ========================================================================= --}}
    <svg class="{{ $kelas }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="{{ $strokeWidth }}" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        @switch($n)
            @case('home')
            @case('beranda')
                <path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                @break

            @case('user')
            @case('pengguna')
                <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                @break

            @case('users')
            @case('murid')
            @case('murid')
                <path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                @break

            @case('book')
            @case('buku-induk')
                <path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                @break

            @case('academic')
            @case('rombel')
            @case('mapel')
                <path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5m0 0h4m-4 0V11m0 0h4"/>
                @break

            @case('card')
            @case('kartu-pelajar')
                <path d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 012-2h2a2 2 0 012 2v1m-6 0h6"/>
                @break

            @case('shield')
            @case('akreditasi')
                <path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                @break

            @case('wallet')
            @case('keuangan')
            @case('buku-besar')
                <path d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                @break

            @case('cash')
            @case('uang')
            @case('banknotes')
                <path d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                @break

            @case('bosp')
            @case('folder-bosp')
                <path d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                @break

            @case('file-pdf')
            @case('pdf')
                <path d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                <path d="M9 13h6m-6 4h4"/>
                @break

            @case('archive')
            @case('arsip')
            @case('kearsipan')
                <path d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                @break

            @case('document')
            @case('dokumen')
            @case('file')
            @case('berkas')
            @case('document-text')
                <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                @break

            @case('document-arrow-down')
                <path d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                @break

            @case('clipboard-document')
            @case('clipboard-document-list')
                <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                @break

            @case('paper-airplane')
            @case('kirim')
                <path d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                @break

            @case('chat')
            @case('pesan')
                <path d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                @break

            @case('file-zip')
            @case('zip')
                <path d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                @break

            @case('check')
            @case('centang')
                <path d="M5 13l4 4L19 7"/>
                @break

            @case('x')
            @case('silang')
            @case('close')
                <path d="M6 18L18 6M6 6l12 12"/>
                @break

            @case('plus')
            @case('tambah')
                <path d="M12 4v16m8-8H4"/>
                @break

            @case('edit')
            @case('ubah')
            @case('pencil')
            @case('sunting')
                <path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                @break

            @case('trash')
            @case('hapus')
            @case('delete')
            @case('buang')
                <path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                @break

            @case('download')
            @case('unduh')
                <path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                @break

            @case('upload')
            @case('unggah')
                <path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                @break

            @case('printer')
            @case('cetak')
            @case('print')
                <path d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                @break

            @case('search')
            @case('cari')
                <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                @break

            @case('filter')
            @case('saring')
                <path d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                @break

            @case('lock')
            @case('kunci')
                <path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                @break

            @case('unlock')
            @case('buka-kunci')
                <path d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"/>
                @break

            @case('eye')
            @case('lihat')
            @case('detail')
            @case('pratinjau')
            @case('preview')
                <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                <path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                @break

            @case('eye-off')
            @case('eye-closed')
            @case('mata-tutup')
                <path d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>
                @break

            @case('refresh')
            @case('sinkron')
            @case('rotate-ccw')
            @case('reset')
            @case('ulang')
            @case('arrow-path')
                <path d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                @break

            @case('calendar')
            @case('kalender')
                <path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                @break

            @case('grid')
            @case('dashboard')
            @case('tata-letak')
                <path d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                @break

            @case('menu')
            @case('hamburger')
                <path d="M4 6h16M4 12h16M4 18h16"/>
                @break

            @case('user-plus')
            @case('pmb')
            @case('tambah-pengguna')
                <path d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                @break

            @case('badge-check')
            @case('check-badge')
            @case('terverifikasi')
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z"/>
                @break

            @case('check-circle')
            @case('sukses-lingkaran')
                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                @break

            @case('photo')
            @case('galeri')
            @case('gambar')
                <path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                @break

            @case('newspaper')
            @case('berita')
            @case('artikel')
                <path d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                @break

            @case('faq')
            @case('bantuan')
            @case('tanya')
            @case('help')
            @case('question')
                <path d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                @break

            @case('clipboard-check')
            @case('presensi')
            @case('kehadiran')
                <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                @break

            @case('document-check')
            @case('pengelolaan')
                <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                @break

            @case('currency-dollar')
            @case('pembiayaan')
                <path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                @break

            @case('structure')
            @case('struktur-organisasi')
                <path d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                @break

            @case('user-group')
            @case('forum')
            @case('komunitas')
                <path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                @break

            @case('briefcase')
            @case('mitra')
            @case('kerjasama')
                <path d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                @break

            @case('external-link')
            @case('tautan-luar')
                <path d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                @break

            @case('login')
            @case('masuk')
                <path d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                @break

            @case('logout')
            @case('keluar')
                <path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                @break

            @case('chevron-double-left')
                <path d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
                @break

            @case('chevron-double-right')
                <path d="M13 5l7 7-7 7M5 5l7 7-7 7"/>
                @break

            @case('clock')
            @case('waktu')
                <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                @break

            @case('bell')
            @case('notifikasi')
                <path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                @break

            @case('cog')
            @case('pengaturan')
                <path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                @break

            @case('chart')
            @case('grafik')
            @case('statistik')
                <path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                @break

            @case('building')
            @case('gedung')
            @case('sarpras')
                <path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                @break

            @case('bolt')
            @case('kilat')
            @case('lightning')
                <path d="M13 10V3L4 14h7v7l9-11h-7z"/>
                @break

            @case('alert')
            @case('warning')
            @case('peringatan')
                <path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                @break

            @case('info')
            @case('informasi')
                <path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                @break

            @case('mail')
            @case('email')
            @case('surat')
            @case('inbox')
                <path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                @break

            @case('phone')
            @case('telepon')
            @case('kontak')
                <path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                @break

            @case('location')
            @case('lokasi')
            @case('map')
            @case('peta')
                <path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                <path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                @break

            @case('arrow-right')
            @case('panah-kanan')
                <path d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                @break

            @case('arrow-left')
            @case('panah-kiri')
                <path d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                @break

            @case('chevron-right')
                <path d="M9 5l7 7-7 7"/>
                @break

            @case('chevron-left')
                <path d="M15 19l-7-7 7-7"/>
                @break

            @case('chevron-down')
                <path d="M19 9l-7 7-7-7"/>
                @break

            @case('chevron-up')
                <path d="M5 15l7-7 7 7"/>
                @break

            @case('star')
            @case('bintang')
            @case('prestasi')
                <path d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                @break

            @default
                {{-- Document Fallback --}}
                <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
        @endswitch
    </svg>
@endif
