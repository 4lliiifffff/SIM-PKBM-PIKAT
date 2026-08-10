<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inbox Pesan Masuk — {{ setting('nama_lembaga', 'SIMPIKAT') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-mesh antialiased">
    <div class="layout-admin">
        {{-- Sidebar --}}
        <aside id="sidebar-admin" class="sidebar" aria-label="Navigasi Admin">
            <a href="{{ route('admin.beranda') }}" class="sidebar-brand">
                <span class="nav-logo-badge" style="width:2.5rem; height:2.5rem; border-radius:0.75rem;">PB</span>
                <div>
                    <p style="font-size:0.9375rem; font-weight:700; color:var(--text-primary); line-height:1.2;">SIMPIKAT</p>
                    <p style="font-size:0.75rem; color:var(--text-muted);">Panel Admin</p>
                </div>
            </a>

            <nav class="sidebar-nav">
                <span class="sidebar-grup-label">Utama</span>
                <a href="{{ route('admin.beranda') }}" class="sidebar-item {{ request()->routeIs('admin.beranda') ? 'aktif' : '' }}">
                    <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Dashboard
                </a>

                <span class="sidebar-grup-label">Komunikasi & PMB</span>
                <a href="{{ route('admin.inbox.index') }}" class="sidebar-item {{ request()->routeIs('admin.inbox.*') ? 'aktif' : '' }}">
                    <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                    Pesan Masuk
                    @if($jumlahStat['belum_dibalas'] > 0)
                        <span class="lencana lencana-kuning" style="margin-left:auto; font-size:0.75rem;">{{ $jumlahStat['belum_dibalas'] }}</span>
                    @endif
                </a>

                <span class="sidebar-grup-label">CMS Website</span>
                <a href="{{ route('admin.cms.pengaturan') }}" class="sidebar-item {{ request()->routeIs('admin.cms.pengaturan') ? 'aktif' : '' }}">
                    <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 011.45.12l.773.774c.39.389.44 1.002.12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.893.15c.543.09.94.56.94 1.109v1.094c0 .55-.397 1.02-.94 1.11l-.893.149c-.425.07-.765.383-.93.78-.165.398-.143.854.107 1.204l.527.738c.32.447.269 1.06-.12 1.45l-.774.773a1.125 1.125 0 01-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.397.165-.71.505-.781.929l-.149.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527c-.447.32-1.06.269-1.45-.12l-.773-.774a1.125 1.125 0 01-.12-1.45l.527-.737c.25-.35.273-.806.108-1.204-.165-.397-.505-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.109v-1.094c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.107-1.204l-.527-.738a1.125 1.125 0 01.12-1.45l.773-.773a1.125 1.125 0 011.45-.12l.737.527c.35.25.807.272 1.204.107.397-.165.71-.505.78-.929l.15-.894z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Pengaturan Situs
                </a>
                <a href="{{ route('admin.cms.postingan.index') }}" class="sidebar-item {{ request()->routeIs('admin.cms.postingan.*') ? 'aktif' : '' }}">
                    <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                    Postingan Berita
                </a>
                <a href="{{ route('admin.cms.program.index') }}" class="sidebar-item {{ request()->routeIs('admin.cms.program.*') ? 'aktif' : '' }}">
                    <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    Program Pendidikan
                </a>
                <a href="{{ route('admin.cms.faq.index') }}" class="sidebar-item {{ request()->routeIs('admin.cms.faq.*') ? 'aktif' : '' }}">
                    <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M12 18h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    FAQ Pertanyaan
                </a>
            </nav>

            {{-- Profil --}}
            <div style="padding:1rem 1.25rem; border-top:1px solid var(--border-hairline);">
                <div style="display:flex; align-items:center; gap:0.75rem;">
                    <img src="{{ Auth::user()->foto_url }}" alt="{{ Auth::user()->nama }}"
                         style="width:2.25rem; height:2.25rem; border-radius:50%; object-fit:cover; border:1px solid var(--border-card);">
                    <div style="flex:1; min-width:0;">
                        <p style="font-size:0.875rem; font-weight:600; color:var(--text-primary); white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                            {{ Auth::user()->nama }}
                        </p>
                        <p style="font-size:0.75rem; color:var(--text-muted);">{{ Auth::user()->label_peran }}</p>
                    </div>
                </div>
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
                    <h1 style="font-size:1rem; font-weight:600; color:var(--text-primary);">Inbox Pesan Masuk</h1>
                </div>
                <a href="{{ route('beranda') }}" target="_blank" class="btn btn-kaca btn-sm">Lihat Website →</a>
            </header>

            <main style="flex:1; padding:2rem 1.5rem;">
                @if(session('sukses'))
                    <div class="notifikasi notifikasi-sukses" style="margin-bottom:1.5rem;">
                        <span>✓</span>
                        <p style="font-size:0.875rem;">{{ session('sukses') }}</p>
                    </div>
                @endif

                {{-- Filter & Search Header --}}
                <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem; margin-bottom:1.5rem;">
                    <div style="display:flex; gap:0.5rem; flex-wrap:wrap;">
                        <a href="{{ route('admin.inbox.index') }}"
                           class="btn {{ !request('status') ? 'btn-primer' : 'btn-kaca' }} btn-sm">
                            Semua ({{ $jumlahStat['semua'] }})
                        </a>
                        <a href="{{ route('admin.inbox.index', ['status' => 'belum_dibalas']) }}"
                           class="btn {{ request('status') === 'belum_dibalas' ? 'btn-primer' : 'btn-kaca' }} btn-sm">
                            Belum Dibalas ({{ $jumlahStat['belum_dibalas'] }})
                        </a>
                        <a href="{{ route('admin.inbox.index', ['status' => 'sudah_dibalas']) }}"
                           class="btn {{ request('status') === 'sudah_dibalas' ? 'btn-primer' : 'btn-kaca' }} btn-sm">
                            Sudah Dibalas ({{ $jumlahStat['sudah_dibalas'] }})
                        </a>
                        <a href="{{ route('admin.inbox.index', ['status' => 'diarsipkan']) }}"
                           class="btn {{ request('status') === 'diarsipkan' ? 'btn-primer' : 'btn-kaca' }} btn-sm">
                            Diarsipkan ({{ $jumlahStat['diarsipkan'] }})
                        </a>
                    </div>

                    <form method="GET" action="{{ route('admin.inbox.index') }}" style="display:flex; gap:0.5rem;">
                        @if(request('status'))
                            <input type="hidden" name="status" value="{{ request('status') }}">
                        @endif
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama/no WA/pesan..." class="input-form" style="padding:0.4rem 0.75rem; font-size:0.875rem;">
                        <button type="submit" class="btn btn-kaca btn-sm">Cari</button>
                    </form>
                </div>

                {{-- Tabel Pesan Masuk --}}
                <div class="kartu-shell">
                    <div class="kartu-inti" style="padding:0; overflow-x:auto;">
                        <table style="width:100%; text-align:left; border-collapse:collapse; font-size:0.875rem;">
                            <thead>
                                <tr style="border-bottom:1px solid var(--border-hairline); background:rgba(255,255,255,0.02);">
                                    <th style="padding:1rem; font-weight:600; color:var(--text-muted);">Pengirim</th>
                                    <th style="padding:1rem; font-weight:600; color:var(--text-muted);">Kategori</th>
                                    <th style="padding:1rem; font-weight:600; color:var(--text-muted);">Pesan / Tujuan</th>
                                    <th style="padding:1rem; font-weight:600; color:var(--text-muted);">Tanggal</th>
                                    <th style="padding:1rem; font-weight:600; color:var(--text-muted);">Status</th>
                                    <th style="padding:1rem; font-weight:600; color:var(--text-muted); text-align:right;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pesanMasuk as $p)
                                    <tr style="border-bottom:1px solid var(--border-hairline);">
                                        <td style="padding:1rem; vertical-align:top;">
                                            <p style="font-weight:600; color:var(--text-primary);">{{ $p->nama_pengirim }}</p>
                                            <p style="font-size:0.75rem; color:var(--text-muted);">📱 {{ $p->nomor_wa }}</p>
                                            @if($p->daerah_asal)
                                                <p style="font-size:0.75rem; color:var(--text-muted);">📍 {{ $p->daerah_asal }}</p>
                                            @endif
                                        </td>
                                        <td style="padding:1rem; vertical-align:top;">
                                            <span class="lencana lencana-biru" style="font-size:0.75rem;">{{ $p->label_kategori }}</span>
                                        </td>
                                        <td style="padding:1rem; vertical-align:top; max-width:280px;">
                                            @if($p->tujuan_program)
                                                <p style="font-size:0.75rem; font-weight:600; color:var(--text-accent); margin-bottom:0.25rem;">
                                                    Program: {{ $p->tujuan_program }}
                                                </p>
                                            @endif
                                            <p style="color:var(--text-secondary); line-height:1.4;">
                                                {{ Str::limit($p->isi_pesan ?? 'Tanpa pesan teks', 100) }}
                                            </p>
                                        </td>
                                        <td style="padding:1rem; vertical-align:top; color:var(--text-muted); font-size:0.75rem;">
                                            {{ $p->created_at->translatedFormat('d M Y H:i') }}
                                        </td>
                                        <td style="padding:1rem; vertical-align:top;">
                                            <span class="{{ $p->kelas_lencana }}" style="font-size:0.75rem;">
                                                {{ $p->label_status }}
                                            </span>
                                        </td>
                                        <td style="padding:1rem; vertical-align:top; text-align:right;">
                                            <div style="display:inline-flex; gap:0.375rem; align-items:center;">
                                                <a href="{{ route('admin.inbox.balas_wa', $p->id) }}" target="_blank"
                                                   class="btn btn-primer btn-sm" style="padding:0.25rem 0.5rem; font-size:0.75rem; background:#10B981; border-color:#059669;"
                                                   title="Balas via WhatsApp">
                                                    Balas WA ↗
                                                </a>
                                                <form method="POST" action="{{ route('admin.inbox.status', $p->id) }}" style="display:inline;">
                                                    @csrf
                                                    @method('PATCH')
                                                    @if($p->status !== 'diarsipkan')
                                                        <input type="hidden" name="status" value="diarsipkan">
                                                        <button type="submit" class="btn btn-kaca btn-sm" style="padding:0.25rem 0.5rem; font-size:0.75rem;" title="Arsipkan">
                                                            Arsipkan
                                                        </button>
                                                    @else
                                                        <input type="hidden" name="status" value="belum_dibalas">
                                                        <button type="submit" class="btn btn-kaca btn-sm" style="padding:0.25rem 0.5rem; font-size:0.75rem;">
                                                            Buka Lagi
                                                        </button>
                                                    @endif
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" style="padding:3rem; text-align:center; color:var(--text-muted);">
                                            Tidak ada pesan masuk yang sesuai dengan filter.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div style="margin-top:1.5rem;">
                    {{ $pesanMasuk->links() }}
                </div>
            </main>
        </div>
    </div>
</body>
</html>
