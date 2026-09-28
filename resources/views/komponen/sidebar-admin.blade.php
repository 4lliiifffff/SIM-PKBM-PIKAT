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
            <x-komponen.ikon nama="grid" kelas="ikon" />
            Dashboard
        </a>

        {{-- Grup: PMB & Buku Induk --}}
        <span class="sidebar-grup-label" style="font-size:0.6875rem; font-weight:700; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.12em; padding:0.75rem 0.75rem 0.375rem; margin-top:0.5rem;">PMB & Buku Induk</span>
        <a href="{{ route('admin.inbox.index') }}" class="sidebar-item {{ request()->routeIs('admin.inbox.*') ? 'aktif' : '' }}">
            <x-komponen.ikon nama="inbox" kelas="ikon" />
            Pesan Masuk
        </a>
        <a href="{{ route('admin.pmb.index') }}" class="sidebar-item {{ request()->routeIs('admin.pmb.*') ? 'aktif' : '' }}">
            <x-komponen.ikon nama="pmb" kelas="ikon" />
            Pendaftaran PMB
        </a>
        <a href="{{ route('admin.buku_induk.index') }}" class="sidebar-item {{ request()->routeIs('admin.buku_induk.*') ? 'aktif' : '' }}">
            <x-komponen.ikon nama="buku-induk" kelas="ikon" />
            Buku Induk Register
        </a>

        {{-- Grup: Akademik & Siswa --}}
        <span class="sidebar-grup-label" style="font-size:0.6875rem; font-weight:700; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.12em; padding:0.75rem 0.75rem 0.375rem; margin-top:0.5rem;">Akademik & Kartu</span>
        <a href="{{ route('admin.akademik.index') }}" class="sidebar-item {{ request()->routeIs('admin.akademik.*') ? 'aktif' : '' }}">
            <x-komponen.ikon nama="academic" kelas="ikon" />
            Master Akademik
        </a>
        <a href="{{ route('admin.kartu_pelajar.index') }}" class="sidebar-item {{ request()->routeIs('admin.kartu_pelajar.*') ? 'aktif' : '' }}">
            <x-komponen.ikon nama="kartu-pelajar" kelas="ikon" />
            Kartu Pelajar Digital
        </a>

        {{-- Grup: CMS Website --}}
        <span class="sidebar-grup-label" style="font-size:0.6875rem; font-weight:700; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.12em; padding:0.75rem 0.75rem 0.375rem; margin-top:0.5rem;">CMS Website</span>
        <a href="{{ route('admin.cms.pengaturan') }}" class="sidebar-item {{ request()->routeIs('admin.cms.pengaturan') ? 'aktif' : '' }}">
            <x-komponen.ikon nama="cog" kelas="ikon" />
            Pengaturan Situs
        </a>
        <a href="{{ route('admin.cms.postingan.index') }}" class="sidebar-item {{ request()->routeIs('admin.cms.postingan.*') ? 'aktif' : '' }}">
            <x-komponen.ikon nama="newspaper" kelas="ikon" />
            Postingan Berita
        </a>
        <a href="{{ route('admin.cms.program.index') }}" class="sidebar-item {{ request()->routeIs('admin.cms.program.*') ? 'aktif' : '' }}">
            <x-komponen.ikon nama="book" kelas="ikon" />
            Program Pendidikan
        </a>
        <a href="{{ route('admin.cms.faq.index') }}" class="sidebar-item {{ request()->routeIs('admin.cms.faq.*') ? 'aktif' : '' }}">
            <x-komponen.ikon nama="faq" kelas="ikon" />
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
                    <x-komponen.ikon nama="logout" kelas="w-[18px] h-[18px]" lebar="18" tinggi="18" />
                </button>
            </form>
        </div>
    </div>
</aside>
