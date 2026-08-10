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
        {{-- Sidebar Shared --}}
        @include('komponen.sidebar-admin')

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
