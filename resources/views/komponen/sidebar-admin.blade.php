<aside class="sidebar" id="admin-sidebar" role="navigation" aria-label="Navigasi Admin">
    {{-- Header Sidebar / Brand --}}
    <div style="padding:1.5rem 1.25rem 1rem; border-bottom:1px solid var(--border-hairline);">
        <a href="{{ route('admin.dashboard') }}" class="nav-logo">
            <span class="nav-logo-badge" style="background:#1E3A8A; color:#FFFFFF;">PB</span>
            <div>
                <span style="font-weight:800; font-size:0.9375rem; color:var(--text-primary); display:block; line-height:1.2;">SIMPIKAT Admin</span>
                <span style="font-size:0.6875rem; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.08em; font-weight:600;">Panel Pengelola</span>
            </div>
        </a>
    </div>

    {{-- Menu Navigasi Admin --}}
    <nav class="sidebar-nav" style="padding:1rem 0.75rem; display:flex; flex-direction:column; gap:0.25rem; flex:1; overflow-y:auto;">

        {{-- Grup: Utama --}}
        <span class="sidebar-grup-label" style="font-size:0.6875rem; font-weight:700; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.12em; padding:0.75rem 0.75rem 0.375rem;">Utama</span>
        <a href="{{ route('admin.dashboard') }}" class="sidebar-item {{ request()->routeIs('admin.dashboard') ? 'aktif' : '' }}">
            <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            Dashboard
        </a>

        {{-- Grup: PMB & Buku Induk --}}
        <span class="sidebar-grup-label" style="font-size:0.6875rem; font-weight:700; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.12em; padding:0.75rem 0.75rem 0.375rem; margin-top:0.5rem;">PMB & Buku Induk</span>
        <a href="{{ route('admin.inbox.index') }}" class="sidebar-item {{ request()->routeIs('admin.inbox.*') ? 'aktif' : '' }}">
            <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
            Pesan Masuk
        </a>
        <a href="{{ route('admin.pmb.index') }}" class="sidebar-item {{ request()->routeIs('admin.pmb.*') ? 'aktif' : '' }}">
            <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a6.002 6.002 0 00-.941 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"/></svg>
            Pendaftaran PMB
        </a>
        <a href="{{ route('admin.buku_induk.index') }}" class="sidebar-item {{ request()->routeIs('admin.buku_induk.*') ? 'aktif' : '' }}">
            <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18c-2.305 0-4.408.867-6 2.292m0-14.25v14.25"/></svg>
            Buku Induk Register
        </a>

        {{-- Grup: Akademik & Siswa --}}
        <span class="sidebar-grup-label" style="font-size:0.6875rem; font-weight:700; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.12em; padding:0.75rem 0.75rem 0.375rem; margin-top:0.5rem;">Akademik & Kartu</span>
        <a href="{{ route('admin.akademik.index') }}" class="sidebar-item {{ request()->routeIs('admin.akademik.*') ? 'aktif' : '' }}">
            <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84 50.58 50.58 0 00-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342"/></svg>
            Master Akademik
        </a>
        <a href="{{ route('admin.kartu_pelajar.index') }}" class="sidebar-item {{ request()->routeIs('admin.kartu_pelajar.*') ? 'aktif' : '' }}">
            <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z"/></svg>
            Kartu Pelajar Digital
        </a>

        {{-- Grup: CMS Website --}}
        <span class="sidebar-grup-label" style="font-size:0.6875rem; font-weight:700; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.12em; padding:0.75rem 0.75rem 0.375rem; margin-top:0.5rem;">CMS Website</span>
        <a href="{{ route('admin.cms.pengaturan') }}" class="sidebar-item {{ request()->routeIs('admin.cms.pengaturan') ? 'aktif' : '' }}">
            <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            Pengaturan Situs
        </a>
        <a href="{{ route('admin.cms.postingan.index') }}" class="sidebar-item {{ request()->routeIs('admin.cms.postingan.*') ? 'aktif' : '' }}">
            <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
            Postingan Berita
        </a>
        <a href="{{ route('admin.cms.program.index') }}" class="sidebar-item {{ request()->routeIs('admin.cms.program.*') ? 'aktif' : '' }}">
            <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            Program Pendidikan
        </a>
        <a href="{{ route('admin.cms.faq.index') }}" class="sidebar-item {{ request()->routeIs('admin.cms.faq.*') ? 'aktif' : '' }}">
            <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M12 18h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            FAQ Pertanyaan
        </a>
    </nav>

    {{-- Footer Sidebar / Profil Pengguna --}}
    <div style="padding:1rem 1.25rem; border-top:1px solid var(--border-hairline);">
        <div style="display:flex; align-items:center; gap:0.75rem;">
            <img src="{{ Auth::user()->foto_url ?? asset('images/avatar-bawaan.webp') }}" alt="{{ Auth::user()->nama ?? 'Admin' }}"
                 style="width:2.25rem; height:2.25rem; border-radius:50%; object-fit:cover; border:1px solid var(--border-card);">
            <div style="flex:1; min-width:0;">
                <p style="font-size:0.875rem; font-weight:600; color:var(--text-primary); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; margin:0;">
                    {{ Auth::user()->nama ?? 'Administrator' }}
                </p>
                <p style="font-size:0.75rem; color:var(--text-muted); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; margin:0;">
                    {{ Auth::user()->email ?? 'admin@simpikat.sch.id' }}
                </p>
            </div>
            <form action="{{ route('auth.keluar') }}" method="POST" style="margin:0;">
                @csrf
                <button type="submit" title="Keluar" aria-label="Keluar"
                        style="background:none; border:none; color:var(--text-muted); cursor:pointer; padding:0.25rem; display:flex; align-items:center;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/></svg>
                </button>
            </form>
        </div>
    </div>
</aside>
