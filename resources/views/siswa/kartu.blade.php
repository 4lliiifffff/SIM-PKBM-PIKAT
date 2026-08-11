<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu Pelajar Digital — Portal Siswa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    {{-- Client-side PDF generation --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    
    <style>
        /* Card Frame Aspect-Ratio Golden Credit Card Dimensions */
        .preview-wrapper {
            perspective: 1500px;
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
        }

        .card-rotator {
            position: relative;
            width: 100%;
            aspect-ratio: 1.586; /* Credit card golden ratio: 85.6mm / 53.98mm */
            transition: transform 0.8s cubic-bezier(0.19, 1, 0.22, 1);
            transform-style: preserve-3d;
            cursor: pointer;
        }

        .card-rotator.flipped {
            transform: rotateY(180deg);
        }

        /* Front & Back Faces */
        .card-face-layout {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            backface-visibility: hidden;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 15px 35px -5px rgba(0, 0, 0, 0.12);
            background-color: #F8FAFC;
            border: 1px solid #E2E8F0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .card-face-back {
            transform: rotateY(180deg);
        }

        /* Header Style matching reference */
        .card-header-bar {
            background-color: #003E5B;
            padding: 8px 16px;
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 2px solid #E2E8F0;
            height: 24%;
        }

        .header-logo-shield {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background-color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        /* Footer Style matching reference */
        .card-footer-bar {
            background-color: #003E5B;
            height: 12%;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding-right: 16px;
            color: #FFFFFF;
        }

        /* Yellow Accent Polygon on bottom left */
        .card-footer-bar::before {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            top: 0;
            width: 45%;
            background-color: #EAB308; /* Yellow/Gold accent */
            clip-path: polygon(0 0, 85% 0, 100% 100%, 0 100%);
            z-index: 1;
        }

        .card-footer-bar::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            top: 0;
            width: 42%;
            background-color: #002D42; /* Deep Blue polygon */
            clip-path: polygon(0 0, 88% 0, 100% 100%, 0 100%);
            z-index: 2;
        }

        .footer-text-link {
            position: relative;
            z-index: 3;
            font-size: 8.5px;
            font-weight: 500;
            letter-spacing: 0.02em;
        }

        /* Body Area Layout */
        .card-body-section {
            flex: 1;
            padding: 12px 18px;
            display: flex;
            gap: 16px;
            align-items: center;
            position: relative;
            background-image: radial-gradient(rgba(0, 62, 91, 0.02) 1px, transparent 0);
            background-size: 8px 8px;
            overflow: hidden;
        }

        /* Back Body Specific alignment */
        .card-face-back .card-body-section {
            align-items: flex-start;
        }

        /* Explicit Styles to prevent Tailwind compile dependency */
        .card-front-title {
            font-size: 14px;
            font-weight: 900;
            color: #003E5B;
            text-transform: uppercase;
            margin-bottom: 6px;
            letter-spacing: 0.5px;
        }

        .card-info-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.5px;
            line-height: 1.25;
            text-align: left;
        }

        .card-info-table td {
            padding: 1.5px 0;
            vertical-align: top;
        }

        .card-info-label {
            width: 70px;
            font-weight: bold;
            color: #003E5B;
        }

        .card-info-sep {
            width: 8px;
            font-weight: bold;
            color: #003E5B;
        }

        .card-info-value {
            font-weight: 800;
            color: #1E293B;
        }

        .card-terms-title {
            font-size: 10px;
            font-weight: 900;
            color: #003E5B;
            text-transform: uppercase;
            margin-bottom: 4px;
            letter-spacing: 0.2px;
        }

        .card-terms-list {
            font-size: 7.2px;
            line-height: 9.5px;
            color: #475569;
            list-style-type: disc;
            padding-left: 12px;
            margin: 0;
        }

        .card-terms-list li {
            margin-bottom: 3.5px;
        }

        /* Dynamic scale properties for printing */
        #pdf-print-container {
            width: 85.6mm;
            position: relative;
        }

        .print-card-face {
            width: 85.6mm;
            height: 53.98mm;
            background-color: #F8FAFC;
            border-radius: 3.5mm;
            border: 0.25mm solid #CBD5E1;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            box-sizing: border-box;
        }

        /* Custom print template sizes */
        .print-header {
            background-color: #003E5B;
            padding: 1.5mm 3.5mm;
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 24%;
            box-sizing: border-box;
        }

        .print-body {
            flex: 1;
            padding: 2.2mm 3.5mm;
            display: flex;
            gap: 3mm;
            align-items: center;
            box-sizing: border-box;
            overflow: hidden;
        }

        .print-card-face-back .print-body {
            align-items: flex-start;
        }

        .print-footer {
            background-color: #003E5B;
            height: 12%;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding-right: 4mm;
            color: #FFFFFF;
            box-sizing: border-box;
        }

        .print-footer::before {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            top: 0;
            width: 45%;
            background-color: #EAB308;
            clip-path: polygon(0 0, 85% 0, 100% 100%, 0 100%);
            z-index: 1;
        }

        .print-footer::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            top: 0;
            width: 42%;
            background-color: #002D42;
            clip-path: polygon(0 0, 88% 0, 100% 100%, 0 100%);
            z-index: 2;
        }
    </style>
</head>
<body class="bg-mesh antialiased">
    <div class="layout-admin">
        {{-- Sidebar --}}
        <aside id="sidebar-admin" class="sidebar" aria-label="Navigasi Siswa">
            <a href="{{ route('siswa.beranda') }}" class="sidebar-brand">
                <span class="nav-logo-badge" style="width:2.5rem; height:2.5rem; border-radius:0.75rem; background:linear-gradient(135deg, #6366F1, #4F46E5);">PS</span>
                <div>
                    <p style="font-size:0.9375rem; font-weight:700; color:var(--text-primary); line-height:1.2;">SIMPIKAT</p>
                    <p style="font-size:0.75rem; color:var(--text-muted);">Portal Siswa</p>
                </div>
            </a>

            <nav class="sidebar-nav">
                <span class="sidebar-grup-label">Utama</span>
                <a href="{{ route('siswa.beranda') }}" class="sidebar-item">
                    <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Dashboard
                </a>

                <span class="sidebar-grup-label">Akademik</span>
                <a href="{{ route('siswa.jadwal') }}" class="sidebar-item">
                    <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                    Jadwal Belajar
                </a>
                <a href="{{ route('siswa.materi') }}" class="sidebar-item">
                    <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    Modul & Materi
                </a>
                <a href="{{ route('siswa.raport') }}" class="sidebar-item">
                    <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84 51.38 51.38 0 00-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342"/></svg>
                    Raport & Hasil Belajar
                </a>
                <a href="{{ route('siswa.kartu') }}" class="sidebar-item {{ request()->routeIs('siswa.kartu') ? 'aktif' : '' }}">
                    <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5zm6-10.125a1.875 1.875 0 11-3.75 0 1.875 1.875 0 013.75 0zm1.294 6.336a6.721 6.721 0 01-3.17.789 6.721 6.721 0 01-3.168-.789 3.376 3.376 0 016.338 0z"/></svg>
                    Kartu Pelajar Digital
                </a>
                <a href="{{ route('siswa.profil.index') }}" class="sidebar-item {{ request()->routeIs('siswa.profil.index') ? 'aktif' : '' }}">
                    <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                    Edit Profil Saya
                </a>
            </nav>

            {{-- Profil Pengguna --}}
            <div style="padding:1rem 1.25rem; border-top:1px solid var(--border-hairline);">
                <a href="{{ route('siswa.profil.index') }}" style="display:flex; align-items:center; gap:0.75rem; text-decoration:none;" class="hover:opacity-80 transition-opacity">
                    <img src="{{ Auth::user()->foto_url }}" alt="{{ Auth::user()->nama }}"
                          style="width:2.25rem; height:2.25rem; border-radius:50%; object-fit:cover; border:1px solid var(--border-card);">
                    <div style="flex:1; min-width:0;">
                        <p style="font-size:0.875rem; font-weight:600; color:var(--text-primary); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; margin:0;">
                            {{ Auth::user()->nama }}
                        </p>
                        <p style="font-size:0.75rem; color:var(--text-muted); margin:0;">{{ Auth::user()->label_peran }}</p>
                    </div>
                </a>
                <form method="POST" action="{{ route('auth.keluar') }}" style="margin-top:0.75rem;">
                    @csrf
                    <button type="submit" class="sidebar-item" style="color:var(--color-rose-500); width:100%;">
                        <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/></svg>
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        {{-- Konten Utama --}}
        <div class="konten-utama">
            <header class="topbar-admin">
                <div style="flex:1;">
                    <h1 style="font-size:1rem; font-weight:600; color:var(--text-primary);">Portal Peserta Didik</h1>
                </div>
                <a href="{{ route('beranda') }}" target="_blank" class="btn btn-kaca btn-sm">Website →</a>
            </header>

            <main style="flex:1; padding:2rem 1.5rem; display:flex; flex-direction:column; align-items:center; justify-content:center;">
                
                @if($kartu && $kartu->status === 'aktif')
                    {{-- Interactive 3D Flip Card --}}
                    <div class="preview-wrapper" id="card-click-trigger">
                        <div class="card-rotator" id="card-interactive-element">
                            
                            {{-- ==========================================
                                 CARD FRONT
                                 ========================================== --}}
                            <div class="card-face-layout card-face-front">
                                {{-- Header --}}
                                <header class="card-header-bar">
                                    <div class="header-logo-shield">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#003E5B" class="w-5 h-5">
                                            <path d="M12 2L1 8l11 6 9-4.91v7.66h2V8L12 2zM4.14 11.23L12 15.5l7.86-4.27v3.02L12 18.5l-7.86-4.25v-3.02z"/>
                                        </svg>
                                    </div>
                                    <div class="text-center flex-1 pr-6 leading-tight">
                                        <p class="text-[7px] font-bold tracking-wider uppercase text-slate-300">KEMENTERIAN PENDIDIKAN, KEBUDAYAAN, RISET, DAN TEKNOLOGI</p>
                                        <h2 class="text-[11px] font-black uppercase text-white tracking-wide mt-0.5">{{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}</h2>
                                        <p class="text-[6px] text-slate-200 tracking-wide mt-0.5">{{ setting('alamat_lembaga', 'Jl. Pendidikan No. 1, Kota Jakarta Pusat') }}</p>
                                    </div>
                                    <div class="header-logo-shield">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#003E5B" class="w-5 h-5">
                                            <path d="M12 2L1 8l11 6 9-4.91v7.66h2V8L12 2zM4.14 11.23L12 15.5l7.86-4.27v3.02L12 18.5l-7.86-4.25v-3.02z"/>
                                        </svg>
                                    </div>
                                </header>
                                
                                {{-- Body --}}
                                <div class="card-body-section">
                                    {{-- Photo --}}
                                    <div class="w-[95px] h-[125px] rounded border border-[#003E5B] overflow-hidden bg-slate-200 shrink-0 flex items-center justify-center">
                                        @if($siswa->pasfoto_url)
                                            <img src="{{ asset('storage/' . $siswa->pasfoto_url) }}" alt="Foto Siswa" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full bg-gradient-to-br from-[#003E5B] to-[#002D42] text-white flex flex-col items-center justify-center font-extrabold tracking-wider select-none">
                                                <span class="text-3xl font-mono uppercase">{{ mb_substr($siswa->nama_lengkap, 0, 2, 'UTF-8') }}</span>
                                                <span class="text-[8px] opacity-75 font-sans mt-1 uppercase">SIMPIKAT</span>
                                            </div>
                                        @endif
                                    </div>
                                    
                                    {{-- Info fields --}}
                                    <div class="flex-1 min-w-0">
                                        <h3 class="card-front-title">KARTU PELAJAR SISWA</h3>
                                        
                                        <table class="card-info-table">
                                            <tr>
                                                <td class="card-info-label">Nama Lengkap</td>
                                                <td class="card-info-sep">:</td>
                                                <td class="card-info-value uppercase">{{ $siswa->nama_lengkap }}</td>
                                            </tr>
                                            <tr>
                                                <td class="card-info-label">NISN</td>
                                                <td class="card-info-sep">:</td>
                                                <td class="card-info-value font-mono">{{ $siswa->nisn ?? '0012345678' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="card-info-label">T.T.L</td>
                                                <td class="card-info-sep">:</td>
                                                <td class="card-info-value font-semibold">
                                                    {{ $siswa->tempat_lahir ?? 'Jakarta' }}, {{ $siswa->tanggal_lahir?->format('d F Y') ?? '12 Mei 2008' }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="card-info-label">Kelas</td>
                                                <td class="card-info-sep">:</td>
                                                <td class="card-info-value font-semibold">{{ $siswa->program_pendidikan }}</td>
                                            </tr>
                                            <tr>
                                                <td class="card-info-label">Alamat</td>
                                                <td class="card-info-sep">:</td>
                                                <td class="card-info-value font-medium text-slate-600 leading-snug line-clamp-2">{{ Str::limit($siswa->alamat_lengkap, 60) }}</td>
                                            </tr>
                                        </table>
                                        
                                        {{-- Barcode vector graphic --}}
                                        <div class="mt-2 w-[140px] h-5 flex items-center">
                                            <svg viewBox="0 0 100 20" class="w-full h-full" preserveAspectRatio="none" aria-hidden="true">
                                                <path d="M0 0h2v20H0zm3 0h1v20H3zm2 0h3v20H5zm5 0h1v20h-1zm2 0h2v20h-2zm4 0h4v20h-4zm5 0h1v20h-1zm2 0h2v20h-2zm3 0h1v20h-1zm3 0h3v20h-3zm4 0h1v20h-1zm2 0h2v20h-2zm4 0h4v20h-4zm5 0h1v20h-1zm2 0h2v20h-2zm3 0h1v20h-1zm3 0h3v20h-3zm4 0h1v20h-1zm2 0h2v20h-2zm4 0h4v20h-4zm5 0h1v20h-1zm2 0h2v20h-2zm3 0h1v20h-1" fill="#003E5B" />
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                                
                                {{-- Footer --}}
                                <footer class="card-footer-bar">
                                    <span class="footer-text-link">Register Buku Induk Abadi | {{ request()->getHost() }}</span>
                                </footer>
                            </div>
                            
                            {{-- ==========================================
                                 CARD BACK
                                 ========================================== --}}
                            <div class="card-face-layout card-face-back">
                                {{-- Header --}}
                                <header class="card-header-bar">
                                    <div class="header-logo-shield">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#003E5B" class="w-5 h-5">
                                            <path d="M12 2L1 8l11 6 9-4.91v7.66h2V8L12 2zM4.14 11.23L12 15.5l7.86-4.27v3.02L12 18.5l-7.86-4.25v-3.02z"/>
                                        </svg>
                                    </div>
                                    <div class="text-center flex-1 pr-6 leading-tight">
                                        <p class="text-[7px] font-bold tracking-wider uppercase text-slate-300">KEMENTERIAN PENDIDIKAN, KEBUDAYAAN, RISET, DAN TEKNOLOGI</p>
                                        <h2 class="text-[11px] font-black uppercase text-white tracking-wide mt-0.5">{{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}</h2>
                                        <p class="text-[6px] text-slate-200 tracking-wide mt-0.5">{{ setting('alamat_lembaga', 'Jl. Pendidikan No. 1, Kota Jakarta Pusat') }}</p>
                                    </div>
                                    <div class="header-logo-shield">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#003E5B" class="w-5 h-5">
                                            <path d="M12 2L1 8l11 6 9-4.91v7.66h2V8L12 2zM4.14 11.23L12 15.5l7.86-4.27v3.02L12 18.5l-7.86-4.25v-3.02z"/>
                                        </svg>
                                    </div>
                                </header>
                                
                                {{-- Body --}}
                                <div class="card-body-section gap-4">
                                    <div class="flex-1 min-w-0">
                                        <h3 class="card-terms-title">SYARAT DAN KETENTUAN</h3>
                                        <ul class="card-terms-list">
                                            <li>Kartu ini merupakan identitas resmi pemegang kartu selama menjadi siswa aktif dan tidak dapat dipindahtangankan kepada pihak lain.</li>
                                            <li>Pemegang kartu wajib membawa dan menunjukkan kartu ini saat menggunakan fasilitas sekolah atau mengikuti kegiatan resmi kependidikan.</li>
                                            <li>Apabila kartu ini hilang atau rusak, pemegang kartu segera melapor ke bagian tata usaha, dan bagi yang menemukan harap mengembalikan ke alamat sekolah yang tertera.</li>
                                        </ul>
                                    </div>
                                    
                                    {{-- QR Code frame --}}
                                    <div class="shrink-0 text-center flex flex-col items-center gap-1 self-center">
                                        <div class="bg-white p-1 rounded border border-slate-200">
                                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&color=003e5b&data={{ urlencode(route('verifikasi.kartu', $kartu->token_qr)) }}" 
                                                 alt="QR Validator" class="w-16 h-16 block object-contain" crossorigin="anonymous">
                                        </div>
                                        <p class="text-[5.5px] text-slate-500 font-bold uppercase tracking-wider font-mono">SCAN VALIDATOR QR</p>
                                    </div>
                                </div>
                                
                                {{-- Footer --}}
                                <footer class="card-footer-bar">
                                    <span class="footer-text-link">Register Buku Induk Abadi | {{ request()->getHost() }}</span>
                                </footer>
                            </div>
                            
                        </div>
                    </div>

                    {{-- Dynamic PDF Export Container (Wrapped in invisible zero-size container to maintain non-zero layout bounds) --}}
                    <div style="position: absolute; width: 0; height: 0; overflow: hidden; pointer-events: none; opacity: 0; top: 0; left: 0;">
                        <div id="pdf-print-container">
                        {{-- Front --}}
                        <div class="print-card-face" id="print-front">
                            <header class="print-header">
                                <div style="width: 6mm; height: 6mm; border-radius: 50%; background-color: #FFFFFF; display: flex; align-items: center; justify-content: center;">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#003E5B" style="width: 4.5mm; height: 4.5mm;">
                                        <path d="M12 2L1 8l11 6 9-4.91v7.66h2V8L12 2zM4.14 11.23L12 15.5l7.86-4.27v3.02L12 18.5l-7.86-4.25v-3.02z"/>
                                    </svg>
                                </div>
                                <div style="text-align: center; flex: 1; padding-right: 4mm; line-height: 1.1;">
                                    <p style="font-size: 1.4mm; font-weight: bold; margin: 0; text-transform: uppercase; color: #CBD5E1; letter-spacing: 0.05mm;">KEMENTERIAN PENDIDIKAN, KEBUDAYAAN, RISET, DAN TEKNOLOGI</p>
                                    <h2 style="font-size: 2.2mm; font-weight: 900; margin: 0.1mm 0 0 0; text-transform: uppercase; color: #FFFFFF; letter-spacing: 0.05mm;">{{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}</h2>
                                    <p style="font-size: 1.3mm; margin: 0.1mm 0 0 0; color: #E2E8F0; letter-spacing: 0.02mm;">{{ setting('alamat_lembaga', 'Jl. Pendidikan No. 1, Kota Jakarta Pusat') }}</p>
                                </div>
                                <div style="width: 6mm; height: 6mm; border-radius: 50%; background-color: #FFFFFF; display: flex; align-items: center; justify-content: center;">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#003E5B" style="width: 4.5mm; height: 4.5mm;">
                                        <path d="M12 2L1 8l11 6 9-4.91v7.66h2V8L12 2zM4.14 11.23L12 15.5l7.86-4.27v3.02L12 18.5l-7.86-4.25v-3.02z"/>
                                    </svg>
                                </div>
                            </header>
                            
                            <div class="print-body" style="align-items: center;">
                                <div style="width: 20mm; height: 26mm; border-radius: 1.2mm; border: 0.4mm solid #003E5B; overflow: hidden; background: linear-gradient(135deg, #003E5B, #002D42); flex-shrink: 0; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                                    @if($siswa->pasfoto_url)
                                        <img src="{{ asset('storage/' . $siswa->pasfoto_url) }}" style="width: 100%; height: 100%; object-fit: cover;">
                                    @else
                                        <div style="color: #FFFFFF; font-weight: 900; font-family: monospace; font-size: 7.5mm; text-transform: uppercase; line-height: 1;">{{ mb_substr($siswa->nama_lengkap, 0, 2, 'UTF-8') }}</div>
                                        <div style="color: #FFFFFF; font-size: 1.6mm; font-family: sans-serif; opacity: 0.75; letter-spacing: 0.1mm; margin-top: 1mm; text-transform: uppercase;">SIMPIKAT</div>
                                    @endif
                                </div>
                                <div style="flex: 1; display: flex; flex-direction: column; justify-content: space-between; height: 26mm;">
                                    <h3 style="font-size: 2.7mm; font-weight: 900; color: #003E5B; margin: 0 0 1mm 0; letter-spacing: 0.15mm; text-transform: uppercase;">KARTU PELAJAR SISWA</h3>
                                    
                                    <table style="width: 100%; text-align: left; font-size: 1.8mm; line-height: 1.35; border-collapse: collapse; margin-bottom: 0.5mm;">
                                        <tr style="vertical-align: top;">
                                            <td style="width: 14mm; font-weight: bold; color: #003E5B;">Nama Lengkap</td>
                                            <td style="width: 2mm; font-weight: bold; color: #003E5B;">:</td>
                                            <td style="font-weight: 900; color: #1E293B; text-transform: uppercase;">{{ $siswa->nama_lengkap }}</td>
                                        </tr>
                                        <tr style="vertical-align: top;">
                                            <td style="font-weight: bold; color: #003E5B;">NISN</td>
                                            <td style="font-weight: bold; color: #003E5B;">:</td>
                                            <td style="font-weight: bold; font-family: monospace; color: #1E293B;">{{ $siswa->nisn ?? '0012345678' }}</td>
                                        </tr>
                                        <tr style="vertical-align: top;">
                                            <td style="font-weight: bold; color: #003E5B;">T.T.L</td>
                                            <td style="font-weight: bold; color: #003E5B;">:</td>
                                            <td style="font-weight: 600; color: #1E293B;">{{ $siswa->tempat_lahir ?? 'Jakarta' }}, {{ $siswa->tanggal_lahir?->format('d F Y') ?? '12 Mei 2008' }}</td>
                                        </tr>
                                        <tr style="vertical-align: top;">
                                            <td style="font-weight: bold; color: #003E5B;">Kelas</td>
                                            <td style="font-weight: bold; color: #003E5B;">:</td>
                                            <td style="font-weight: 600; color: #1E293B;">{{ $siswa->program_pendidikan }}</td>
                                        </tr>
                                        <tr style="vertical-align: top;">
                                            <td style="font-weight: bold; color: #003E5B;">Alamat</td>
                                            <td style="font-weight: bold; color: #003E5B;">:</td>
                                            <td style="color: #475569; font-size: 1.6mm; line-height: 1.2;">{{ Str::limit($siswa->alamat_lengkap, 60) }}</td>
                                        </tr>
                                    </table>
                                    
                                    {{-- Barcode --}}
                                    <div style="width: 32mm; height: 4mm;">
                                        <svg viewBox="0 0 100 20" style="width: 100%; height: 100%;" preserveAspectRatio="none">
                                            <path d="M0 0h2v20H0zm3 0h1v20H3zm2 0h3v20H5zm5 0h1v20h-1zm2 0h2v20h-2zm4 0h4v20h-4zm5 0h1v20h-1zm2 0h2v20h-2zm3 0h1v20h-1zm3 0h3v20h-3zm4 0h1v20h-1zm2 0h2v20h-2zm4 0h4v20h-4zm5 0h1v20h-1zm2 0h2v20h-2zm3 0h1v20h-1zm3 0h3v20h-3zm4 0h1v20h-1zm2 0h2v20h-2zm4 0h4v20h-4zm5 0h1v20h-1zm2 0h2v20h-2zm3 0h1v20h-1" fill="#003E5B" />
                                        </svg>
                                    </div>
                                </div>
                            </div>
                            
                            <footer class="print-footer">
                                <span style="font-size: 1.6mm; font-weight: 500; z-index: 3;">Register Buku Induk Abadi | {{ request()->getHost() }}</span>
                            </footer>
                        </div>
                        
                        {{-- Page break for next card face --}}
                        <div style="page-break-after: always;"></div>
                        
                        {{-- Back --}}
                        <div class="print-card-face print-card-face-back" id="print-back">
                            <header class="print-header">
                                <div style="width: 6mm; height: 6mm; border-radius: 50%; background-color: #FFFFFF; display: flex; align-items: center; justify-content: center;">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#003E5B" style="width: 4.5mm; height: 4.5mm;">
                                        <path d="M12 2L1 8l11 6 9-4.91v7.66h2V8L12 2zM4.14 11.23L12 15.5l7.86-4.27v3.02L12 18.5l-7.86-4.25v-3.02z"/>
                                    </svg>
                                </div>
                                <div style="text-align: center; flex: 1; padding-right: 4mm; line-height: 1.1;">
                                    <p style="font-size: 1.4mm; font-weight: bold; margin: 0; text-transform: uppercase; color: #CBD5E1; letter-spacing: 0.05mm;">KEMENTERIAN PENDIDIKAN, KEBUDAYAAN, RISET, DAN TEKNOLOGI</p>
                                    <h2 style="font-size: 2.2mm; font-weight: 900; margin: 0.1mm 0 0 0; text-transform: uppercase; color: #FFFFFF; letter-spacing: 0.05mm;">{{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}</h2>
                                    <p style="font-size: 1.3mm; margin: 0.1mm 0 0 0; color: #E2E8F0; letter-spacing: 0.02mm;">{{ setting('alamat_lembaga', 'Jl. Pendidikan No. 1, Kota Jakarta Pusat') }}</p>
                                </div>
                                <div style="width: 6mm; height: 6mm; border-radius: 50%; background-color: #FFFFFF; display: flex; align-items: center; justify-content: center;">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#003E5B" style="width: 4.5mm; height: 4.5mm;">
                                        <path d="M12 2L1 8l11 6 9-4.91v7.66h2V8L12 2zM4.14 11.23L12 15.5l7.86-4.27v3.02L12 18.5l-7.86-4.25v-3.02z"/>
                                    </svg>
                                </div>
                            </header>
                            
                            <div class="print-body" style="padding: 3mm 4mm;">
                                <div style="flex: 1; display: flex; flex-direction: column; justify-content: space-between; height: 26mm;">
                                    <div>
                                        <h3 style="font-size: 2.2mm; font-weight: 900; color: #003E5B; margin: 0 0 1.5mm 0; letter-spacing: 0.05mm; text-transform: uppercase;">SYARAT DAN KETENTUAN</h3>
                                        <ul style="font-size: 1.55mm; color: #475569; padding-left: 3mm; margin: 0; line-height: 1.35; list-style-type: disc;">
                                            <li style="margin-bottom: 0.8mm;">Kartu ini merupakan identitas resmi pemegang kartu selama menjadi siswa aktif dan tidak dapat dipindahtangankan kepada pihak lain.</li>
                                            <li style="margin-bottom: 0.8mm;">Pemegang kartu wajib membawa dan menunjukkan kartu ini saat menggunakan fasilitas sekolah atau mengikuti kegiatan resmi kependidikan.</li>
                                            <li style="margin-bottom: 0;">Apabila kartu ini hilang atau rusak, pemegang kartu segera melapor ke bagian tata usaha, dan bagi yang menemukan harap mengembalikan ke alamat sekolah yang tertera.</li>
                                        </ul>
                                    </div>
                                </div>
                                <div style="width: 20mm; text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 1mm;">
                                    <div style="background-color: #FFFFFF; padding: 1.2mm; border-radius: 1.5mm; border: 0.25mm solid #CBD5E1; display: inline-block;">
                                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&color=003e5b&data={{ urlencode(route('verifikasi.kartu', $kartu->token_qr)) }}" 
                                             style="width: 15mm; height: 15mm; display: block;" crossorigin="anonymous">
                                    </div>
                                    <p style="font-size: 1.3mm; font-weight: bold; margin: 0; color: #64748B; font-family: monospace; text-transform: uppercase;">SCAN VALIDATOR QR</p>
                                </div>
                            </div>
                            
                            <footer class="print-footer">
                                <span style="font-size: 1.6mm; font-weight: 500; z-index: 3;">Register Buku Induk Abadi | {{ request()->getHost() }}</span>
                            </footer>
                        </div>
                    </div>
                    </div>

                    {{-- Actions Controls --}}
                    <div class="card-controls mt-8 flex flex-col items-center gap-4 w-full max-w-[600px]">
                        <div class="flex items-center gap-2">
                            <button id="btn-card-rotate" class="btn btn-kaca btn-md">
                                🔄 Putar Kartu
                            </button>
                            <button id="btn-download-pdf" class="btn btn-primer btn-md">
                                📥 Unduh PDF Kartu
                            </button>
                        </div>
                        <p class="info-note text-xs text-[#787774] text-center leading-relaxed">
                            💡 <strong>Petunjuk:</strong> Ketuk kartu di atas atau klik tombol <em>Putar Kartu</em> untuk membalik sisi kartu. Klik <em>Unduh PDF Kartu</em> untuk mengunduh PDF depan-belakang dengan ukuran credit card standar (85.6 x 53.98 mm) to print or save.
                        </p>
                    </div>

                    <script>
                        document.addEventListener('DOMContentLoaded', () => {
                            const cardTrigger = document.getElementById('card-click-trigger');
                            const cardElement = document.getElementById('card-interactive-element');
                            const btnFlip = document.getElementById('btn-card-rotate');
                            const btnPdf = document.getElementById('btn-download-pdf');

                            // Toggle flip
                            const performFlip = () => {
                                cardElement.classList.toggle('flipped');
                            };

                            cardTrigger.addEventListener('click', performFlip);
                            btnFlip.addEventListener('click', (e) => {
                                e.stopPropagation();
                                performFlip();
                            });

                            // Generate and download PDF using html2pdf
                            btnPdf.addEventListener('click', (e) => {
                                e.stopPropagation();
                                const opt = {
                                    margin:       0,
                                    filename:     "kartu_pelajar_{{ Str::slug($siswa->nama_lengkap, '_') }}.pdf",
                                    image:        { type: 'jpeg', quality: 0.98 },
                                    html2canvas:  { scale: 3, useCORS: true, letterRendering: true },
                                    jsPDF:        { unit: 'mm', format: [85.6, 53.98], orientation: 'landscape' },
                                    pagebreak:    { mode: ['avoid-all', 'css'] }
                                };

                                // Load print element
                                const element = document.getElementById('pdf-print-container');
                                
                                // Show loading feedback
                                const originalText = btnPdf.innerHTML;
                                btnPdf.innerHTML = "⌛ Sedang Membuat PDF...";
                                btnPdf.disabled = true;

                                html2pdf().set(opt).from(element).save().then(() => {
                                    btnPdf.innerHTML = originalText;
                                    btnPdf.disabled = false;
                                }).catch((err) => {
                                    console.error("PDF generation error: ", err);
                                    btnPdf.innerHTML = originalText;
                                    btnPdf.disabled = false;
                                    alert("Gagal mengunduh PDF. Silakan coba kembali.");
                                });
                            });
                        });
                    </script>
                @else
                    {{-- Warning if not issued yet --}}
                    <div class="kartu p-10 max-w-[28rem] text-center">
                        <div class="w-16 h-16 rounded-full bg-[#FBF3DB] text-[#D97706] border border-[#FDE68A] flex items-center justify-center mx-auto mb-6">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                        </div>
                        <h2 class="text-lg font-bold text-[#111111] mb-2">Kartu Belum Diterbitkan</h2>
                        <p class="text-xs text-[#787774] leading-relaxed mb-6">
                            Kartu pelajar digital Anda belum diterbitkan oleh bagian administrasi. Silakan hubungi admin PKBM Pintar Berbakat untuk meminta penerbitan kartu identitas resmi Anda.
                        </p>
                        <a href="{{ route('siswa.beranda') }}" class="btn btn-kaca btn-md w-full justify-center">
                            Kembali ke Dashboard
                        </a>
                    </div>
                @endif
                
            </main>
        </div>
    </div>
</body>
</html>
