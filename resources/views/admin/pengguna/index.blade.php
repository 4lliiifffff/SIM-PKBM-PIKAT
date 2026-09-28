@extends('layouts.admin')

@section('judul_halaman', 'Manajemen Pengguna Sistem')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-ink-900 transition-colors">Admin</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">Manajemen Pengguna</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full bg-status-purple-bg text-status-purple text-[10px] font-bold tracking-wider uppercase mb-2">
                <x-komponen.ikon nama="shield" kelas="w-3.5 h-3.5" />
                Otoritas Super Admin
            </div>
            <h1 class="text-3xl sm:text-4xl font-serif italic text-ink-900 tracking-tight">
                Manajemen Pengguna
            </h1>
            <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
                Kelola seluruh akun pengguna, hak akses peran, status aktif, dan pengaturan kata sandi.
            </p>
        </div>
        <div>
            <a href="{{ route('admin.pengguna.buat') }}" 
               class="btn-primary">
                <x-komponen.ikon nama="plus" kelas="w-4 h-4" />
                <span>Tambah Pengguna</span>
            </a>
        </div>
    </div>

    {{-- Statistik Ringkas Pengguna --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 mb-6">
        <div class="bg-white p-3.5 rounded-lg border border-surface-border">
            <p class="text-[10px] font-bold text-muted-400 uppercase tracking-wider">Total Akun</p>
            <p class="text-xl font-bold text-ink-900 mt-1">{{ $statistik['total'] }}</p>
        </div>
        <div class="bg-white p-3.5 rounded-lg border border-surface-border">
            <p class="text-[10px] font-bold text-status-purple uppercase tracking-wider">Super Admin</p>
            <p class="text-xl font-bold text-status-purple mt-1">{{ $statistik['super_admin'] }}</p>
        </div>
        <div class="bg-white p-3.5 rounded-lg border border-surface-border">
            <p class="text-[10px] font-bold text-blue-800 uppercase tracking-wider">Admin</p>
            <p class="text-xl font-bold text-blue-800 mt-1">{{ $statistik['admin'] }}</p>
        </div>
        <div class="bg-white p-3.5 rounded-lg border border-surface-border">
            <p class="text-[10px] font-bold text-emerald-700 uppercase tracking-wider">Tutor</p>
            <p class="text-xl font-bold text-emerald-700 mt-1">{{ $statistik['tutor'] }}</p>
        </div>
        <div class="bg-white p-3.5 rounded-lg border border-surface-border">
            <p class="text-[10px] font-bold text-amber-700 uppercase tracking-wider">Peserta Didik</p>
            <p class="text-xl font-bold text-amber-700 mt-1">{{ $statistik['peserta_didik'] }}</p>
        </div>
        <div class="bg-white p-3.5 rounded-lg border border-surface-border">
            <p class="text-[10px] font-bold text-rose-700 uppercase tracking-wider">Diblokir</p>
            <p class="text-xl font-bold text-rose-700 mt-1">{{ $statistik['diblokir'] }}</p>
        </div>
    </div>

    {{-- Filter & Pencarian --}}
    <div class="bg-white p-4 rounded-lg border border-surface-border mb-6">
        <form method="GET" action="{{ route('admin.pengguna.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
            <div class="sm:col-span-5 relative">
                <input type="text"
                       name="q"
                       value="{{ request('q') }}"
                       placeholder="Cari nama, username, atau email..."
                       class="w-full pl-9 pr-3 py-2 text-xs rounded-lg border border-surface-border focus:outline-none focus:border-ink-900 bg-surface-base">
                <x-komponen.ikon nama="search" kelas="w-4 h-4 text-muted-600 absolute left-3 top-2.5" />
            </div>

            <div class="sm:col-span-3">
                <select name="peran" class="w-full px-3 py-2 text-xs rounded-lg border border-surface-border focus:outline-none focus:border-ink-900 bg-surface-base">
                    <option value="">Semua Peran</option>
                    <option value="super_admin" {{ request('peran') === 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                    <option value="admin" {{ request('peran') === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="tutor" {{ request('peran') === 'tutor' ? 'selected' : '' }}>Tutor</option>
                    <option value="peserta_didik" {{ request('peran') === 'peserta_didik' ? 'selected' : '' }}>Peserta Didik</option>
                    <option value="orang_tua" {{ request('peran') === 'orang_tua' ? 'selected' : '' }}>Orang Tua</option>
                </select>
            </div>

            <div class="sm:col-span-2">
                <select name="status" class="w-full px-3 py-2 text-xs rounded-lg border border-surface-border focus:outline-none focus:border-ink-900 bg-surface-base">
                    <option value="">Semua Status</option>
                    <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    <option value="diblokir" {{ request('status') === 'diblokir' ? 'selected' : '' }}>Diblokir</option>
                </select>
            </div>

            <div class="sm:col-span-2 flex items-center gap-2">
                <button type="submit" class="w-full px-3 py-2 bg-ink-900 hover:bg-ink-800 text-white rounded-lg text-xs font-semibold transition-all">
                    Filter
                </button>
                @if(request()->hasAny(['q', 'peran', 'status']))
                    <a href="{{ route('admin.pengguna.index') }}" class="p-2 text-xs text-muted-600 hover:text-ink-900 rounded-lg border border-surface-border hover:bg-surface-muted" title="Reset Filter">
                        ✕
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Tabel & Kartu Mobile Pengguna --}}
    <div class="bg-white rounded-lg border border-surface-border overflow-hidden shadow-xs" x-data="{ modalPasswordOpen: false, targetUser: { id: null, nama: '', username: '' } }">
        
        {{-- Tampilan Desktop (Tabel Standar) --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left text-xs text-muted-600">
                <thead class="bg-surface-base text-[10px] font-bold uppercase tracking-wider text-muted-600 border-b border-surface-border">
                    <tr>
                        <th class="px-6 py-3.5">Pengguna</th>
                        <th class="px-6 py-3.5">Username</th>
                        <th class="px-6 py-3.5">Peran</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5">Terdaftar</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    @forelse($penggunaList as $user)
                        <tr class="hover:bg-surface-subtle transition-colors">
                            {{-- Foto & Nama --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $user->foto_url }}" alt="{{ $user->nama }}" class="w-8 h-8 rounded-lg object-cover border border-surface-border">
                                    <div>
                                        <p class="font-bold text-ink-900 leading-tight">{{ $user->nama }}</p>
                                        <p class="text-[11px] text-muted-400 mt-0.5">{{ $user->email ?? 'Tidak ada email' }}</p>
                                    </div>
                                </div>
                            </td>

                            {{-- Username --}}
                            <td class="px-6 py-4 font-mono font-semibold text-ink-900">
                                {{ $user->nama_pengguna }}
                            </td>

                            {{-- Peran Badge --}}
                            <td class="px-6 py-4">
                                @if($user->peran === 'super_admin')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold bg-status-purple-bg text-status-purple border border-status-purple-border">
                                        <x-komponen.ikon nama="shield" kelas="w-3 h-3" />
                                        Super Admin
                                    </span>
                                @elseif($user->peran === 'admin')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-100 text-indigo-800 border border-indigo-200">
                                        Admin
                                    </span>
                                @elseif($user->peran === 'tutor')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-status-success-border">
                                        Tutor
                                    </span>
                                @elseif($user->peran === 'peserta_didik')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800 border border-status-warning-border">
                                        Siswa
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-gray-100 text-gray-700 border border-gray-200">
                                        Orang Tua
                                    </span>
                                @endif
                            </td>

                            {{-- Status Badge & Toggle --}}
                            <td class="px-6 py-4">
                                @if($user->id === auth()->id())
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-800">
                                        ● Aktif (Anda)
                                    </span>
                                @else
                                    <form method="POST" action="{{ route('admin.pengguna.toggle_status', $user) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        @if($user->status === 'aktif')
                                            <button type="submit" title="Klik untuk memblokir akun" class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-800 hover:bg-emerald-100 transition-colors cursor-pointer border border-status-success-border">
                                                ● Aktif
                                            </button>
                                        @elseif($user->status === 'diblokir')
                                            <button type="submit" title="Klik untuk mengaktifkan akun" class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold bg-status-danger-bg text-red-800 hover:bg-status-danger-border transition-colors cursor-pointer border border-status-crimson-border">
                                                ✕ Diblokir
                                            </button>
                                        @else
                                            <button type="submit" title="Klik untuk mengaktifkan akun" class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold bg-gray-100 text-gray-600 hover:bg-gray-200 transition-colors cursor-pointer border border-gray-200">
                                                ○ Nonaktif
                                            </button>
                                        @endif
                                    </form>
                                @endif
                            </td>

                            {{-- Tanggal Daftar --}}
                            <td class="px-6 py-4 text-[11px] font-mono text-muted-600">
                                {{ $user->created_at->format('d/m/Y') }}
                            </td>

                            {{-- Tombol Aksi --}}
                            <td class="px-6 py-4 text-right">
                                @if($user->isSuperAdmin() && !auth()->user()->isSuperAdmin())
                                    <span class="text-[10px] text-muted-400 italic">Terkunci (Super Admin)</span>
                                @else
                                    <div class="inline-flex items-center gap-1.5">
                                        {{-- Tombol Reset Password --}}
                                        <button @click="modalPasswordOpen = true; targetUser = { id: {{ $user->id }}, nama: '{{ addslashes($user->nama) }}', username: '{{ $user->nama_pengguna }}' }"
                                                type="button"
                                                class="btn-action-edit"
                                                title="Reset Kata Sandi">
                                            <x-komponen.ikon nama="lock" kelas="w-3.5 h-3.5" />
                                            <span>Reset</span>
                                        </button>

                                        {{-- Tombol Edit --}}
                                        <a href="{{ route('admin.pengguna.edit', $user) }}"
                                           class="btn-action-edit"
                                           title="Edit Akun">
                                            <x-komponen.ikon nama="edit" kelas="w-3.5 h-3.5" />
                                            <span>Edit</span>
                                        </a>

                                        {{-- Tombol Hapus --}}
                                        @if($user->id !== auth()->id())
                                            <form method="POST" action="{{ route('admin.pengguna.hapus', $user) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun {{ $user->nama }}? Tindakan ini tidak dapat dibatalkan.');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-action-delete" title="Hapus Akun">
                                                    <x-komponen.ikon nama="trash" kelas="w-3.5 h-3.5" />
                                                    <span>Hapus</span>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-muted-600">
                                Tidak ada data pengguna yang sesuai dengan filter pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Tampilan Mobile (Stacked Cards View) --}}
        <div class="block md:hidden divide-y divide-surface-border">
            @forelse($penggunaList as $user)
                <div class="p-4 flex flex-col gap-3 hover:bg-surface-subtle transition-colors">
                    {{-- Header Kartu: Profil & Status --}}
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <img src="{{ $user->foto_url }}" alt="{{ $user->nama }}" class="w-10 h-10 rounded-lg object-cover border border-surface-border">
                            <div>
                                <h3 class="font-bold text-ink-900 text-sm leading-tight">{{ $user->nama }}</h3>
                                <p class="text-xs text-muted-600 font-mono mt-0.5">{{ '@' . $user->nama_pengguna }}</p>
                            </div>
                        </div>

                        {{-- Status Badge --}}
                        @if($user->id === auth()->id())
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-800 shrink-0">
                                ● Anda
                            </span>
                        @else
                            <form method="POST" action="{{ route('admin.pengguna.toggle_status', $user) }}" class="inline shrink-0">
                                @csrf
                                @method('PATCH')
                                @if($user->status === 'aktif')
                                    <button type="submit" class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-status-success-border cursor-pointer">
                                        ● Aktif
                                    </button>
                                @elseif($user->status === 'diblokir')
                                    <button type="submit" class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-status-danger-bg text-red-800 border border-status-crimson-border cursor-pointer">
                                        ✕ Diblokir
                                    </button>
                                @else
                                    <button type="submit" class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-gray-100 text-gray-600 border border-gray-200 cursor-pointer">
                                        ○ Nonaktif
                                    </button>
                                @endif
                            </form>
                        @endif
                    </div>

                    {{-- Informasi Detail: Peran, Email, Tanggal --}}
                    <div class="grid grid-cols-2 gap-2 text-xs py-2 px-3 bg-surface-base rounded-lg border border-surface-border">
                        <div>
                            <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">Peran</span>
                            @if($user->peran === 'super_admin')
                                <span class="inline-flex items-center gap-1 font-bold text-status-purple text-xs mt-0.5">
                                    <x-komponen.ikon nama="shield" kelas="w-3 h-3" />
                                    Super Admin
                                </span>
                            @elseif($user->peran === 'admin')
                                <span class="font-bold text-indigo-700 text-xs mt-0.5">Admin TU</span>
                            @elseif($user->peran === 'tutor')
                                <span class="font-bold text-emerald-700 text-xs mt-0.5">Tutor</span>
                            @elseif($user->peran === 'peserta_didik')
                                <span class="font-bold text-amber-700 text-xs mt-0.5">Siswa</span>
                            @else
                                <span class="font-bold text-gray-700 text-xs mt-0.5">Orang Tua</span>
                            @endif
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">Terdaftar</span>
                            <span class="font-mono text-muted-600 text-xs mt-0.5 block">{{ $user->created_at->format('d/m/Y') }}</span>
                        </div>
                        @if($user->email)
                            <div class="col-span-2 pt-1 border-t border-surface-border">
                                <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">Email</span>
                                <span class="text-muted-600 text-xs truncate block">{{ $user->email }}</span>
                            </div>
                        @endif
                    </div>

                    {{-- Tombol Aksi Mobile Touch-Friendly --}}
                    @if($user->isSuperAdmin() && !auth()->user()->isSuperAdmin())
                        <p class="text-[10px] text-muted-400 italic text-center py-1">Terkunci (Otoritas Super Admin)</p>
                    @else
                        <div class="grid grid-cols-3 gap-2 pt-1">
                            <button @click="modalPasswordOpen = true; targetUser = { id: {{ $user->id }}, nama: '{{ addslashes($user->nama) }}', username: '{{ $user->nama_pengguna }}' }"
                                    type="button"
                                    class="flex items-center justify-center gap-1.5 py-2 px-3 rounded-lg border border-surface-border bg-surface-base text-ink-900 text-xs font-semibold hover:bg-surface-muted active:scale-95 transition-all min-h-[44px]">
                                <x-komponen.ikon nama="lock" kelas="w-3.5 h-3.5 text-muted-600" />
                                <span>Reset</span>
                            </button>

                            <a href="{{ route('admin.pengguna.edit', $user) }}"
                               class="flex items-center justify-center gap-1.5 py-2 px-3 rounded-lg border border-surface-border bg-surface-base text-ink-900 text-xs font-semibold hover:bg-surface-muted active:scale-95 transition-all min-h-[44px]">
                                <x-komponen.ikon nama="edit" kelas="w-3.5 h-3.5 text-muted-600" />
                                <span>Edit</span>
                            </a>

                            @if($user->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.pengguna.hapus', $user) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun {{ $user->nama }}? Tindakan ini tidak dapat dibatalkan.');" class="w-full">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full flex items-center justify-center gap-1.5 py-2 px-3 rounded-lg border border-status-crimson-border bg-status-danger-bg text-red-800 text-xs font-semibold hover:bg-red-100 active:scale-95 transition-all min-h-[44px]">
                                        <x-komponen.ikon nama="trash" kelas="w-3.5 h-3.5 text-red-700" />
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            @else
                                <div class="flex items-center justify-center text-[10px] text-muted-400 italic">Akun Anda</div>
                            @endif
                        </div>
                    @endif
                </div>
            @empty
                <div class="p-8 text-center text-muted-600 text-xs">
                    Tidak ada data pengguna yang sesuai dengan filter pencarian.
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($penggunaList->hasPages())
            <div class="px-6 py-4 border-t border-surface-border bg-surface-base">
                {{ $penggunaList->links() }}
            </div>
        @endif

        {{-- Modal Reset Password --}}
        <div x-show="modalPasswordOpen"
             x-cloak
             class="fixed inset-0 z-[500] flex items-center justify-center p-4 bg-black/50"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">

            <div @click.outside="modalPasswordOpen = false"
                 class="bg-white rounded-xl border border-surface-border max-w-md w-full p-6 shadow-xl"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">

                <div class="flex items-center justify-between mb-4 pb-3 border-b border-surface-border">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-status-purple-bg text-status-purple flex items-center justify-center">
                            <x-komponen.ikon nama="lock" kelas="w-4 h-4" />
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-ink-900">Reset Kata Sandi</h3>
                            <p class="text-[11px] text-muted-600" x-text="'Pengguna: ' + targetUser.nama + ' (' + targetUser.username + ')'"></p>
                        </div>
                    </div>
                    <button @click="modalPasswordOpen = false" class="text-muted-600 hover:text-ink-900">✕</button>
                </div>

                <form :action="'{{ url('/admin/pengguna') }}/' + targetUser.id + '/ganti-password'" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block text-xs font-semibold text-ink-900 mb-1">Kata Sandi Baru</label>
                        <input type="password"
                               name="kata_sandi_baru"
                               required
                               placeholder="Masukkan kata sandi baru (min. 6 karakter)..."
                               class="w-full px-3 py-2 text-xs rounded-lg border border-surface-border focus:outline-none focus:border-ink-900 bg-surface-base">
                        <p class="text-[10px] text-muted-400 mt-1">Kata sandi akan langsung di-hash dan diperbarui.</p>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-surface-border">
                        <button @click="modalPasswordOpen = false" type="button" class="px-3.5 py-2 text-xs font-semibold text-muted-600 hover:text-ink-900 rounded-lg border border-surface-border hover:bg-surface-muted">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 bg-ink-900 hover:bg-ink-800 text-white text-xs font-semibold rounded-lg transition-all">
                            Simpan Kata Sandi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
