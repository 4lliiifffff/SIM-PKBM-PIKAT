@extends('layouts.admin')

@section('judul_halaman', 'Manajemen Pengguna Sistem')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-[#787774]">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-[#111111] transition-colors">Admin</a>
        <span>/</span>
        <span class="font-semibold text-[#111111]">Manajemen Pengguna</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full bg-[#EDE9FE] text-[#6D28D9] text-[10px] font-bold tracking-wider uppercase mb-2">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
                Otoritas Super Admin
            </div>
            <h1 class="text-3xl sm:text-4xl font-serif italic text-[#111111] tracking-tight">
                Manajemen Pengguna
            </h1>
            <p class="text-xs sm:text-sm text-[#787774] font-medium mt-1">
                Kelola seluruh akun pengguna, hak akses peran, status aktif, dan pengaturan kata sandi.
            </p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.pengguna.buat') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#111111] hover:bg-[#222222] text-white rounded-lg text-xs font-semibold shadow-xs transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
                <span>Tambah Pengguna</span>
            </a>
        </div>
    </div>

    {{-- Statistik Ringkas Pengguna --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 mb-6">
        <div class="bg-white p-3.5 rounded-lg border border-[#EAEAEA]">
            <p class="text-[10px] font-bold text-[#A09F9C] uppercase tracking-wider">Total Akun</p>
            <p class="text-xl font-bold text-[#111111] mt-1">{{ $statistik['total'] }}</p>
        </div>
        <div class="bg-white p-3.5 rounded-lg border border-[#EAEAEA]">
            <p class="text-[10px] font-bold text-[#6D28D9] uppercase tracking-wider">Super Admin</p>
            <p class="text-xl font-bold text-[#6D28D9] mt-1">{{ $statistik['super_admin'] }}</p>
        </div>
        <div class="bg-white p-3.5 rounded-lg border border-[#EAEAEA]">
            <p class="text-[10px] font-bold text-[#1E40AF] uppercase tracking-wider">Admin</p>
            <p class="text-xl font-bold text-[#1E40AF] mt-1">{{ $statistik['admin'] }}</p>
        </div>
        <div class="bg-white p-3.5 rounded-lg border border-[#EAEAEA]">
            <p class="text-[10px] font-bold text-[#047857] uppercase tracking-wider">Tutor</p>
            <p class="text-xl font-bold text-[#047857] mt-1">{{ $statistik['tutor'] }}</p>
        </div>
        <div class="bg-white p-3.5 rounded-lg border border-[#EAEAEA]">
            <p class="text-[10px] font-bold text-[#B45309] uppercase tracking-wider">Peserta Didik</p>
            <p class="text-xl font-bold text-[#B45309] mt-1">{{ $statistik['peserta_didik'] }}</p>
        </div>
        <div class="bg-white p-3.5 rounded-lg border border-[#EAEAEA]">
            <p class="text-[10px] font-bold text-[#BE123C] uppercase tracking-wider">Diblokir</p>
            <p class="text-xl font-bold text-[#BE123C] mt-1">{{ $statistik['diblokir'] }}</p>
        </div>
    </div>

    {{-- Filter & Pencarian --}}
    <div class="bg-white p-4 rounded-lg border border-[#EAEAEA] mb-6">
        <form method="GET" action="{{ route('admin.pengguna.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
            <div class="sm:col-span-5 relative">
                <input type="text"
                       name="q"
                       value="{{ request('q') }}"
                       placeholder="Cari nama, username, atau email..."
                       class="w-full pl-9 pr-3 py-2 text-xs rounded-lg border border-[#EAEAEA] focus:outline-none focus:border-[#111111] bg-[#FBFBFA]">
                <svg class="w-4 h-4 text-[#787774] absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>

            <div class="sm:col-span-3">
                <select name="peran" class="w-full px-3 py-2 text-xs rounded-lg border border-[#EAEAEA] focus:outline-none focus:border-[#111111] bg-[#FBFBFA]">
                    <option value="">Semua Peran</option>
                    <option value="super_admin" {{ request('peran') === 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                    <option value="admin" {{ request('peran') === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="tutor" {{ request('peran') === 'tutor' ? 'selected' : '' }}>Tutor</option>
                    <option value="peserta_didik" {{ request('peran') === 'peserta_didik' ? 'selected' : '' }}>Peserta Didik</option>
                    <option value="orang_tua" {{ request('peran') === 'orang_tua' ? 'selected' : '' }}>Orang Tua</option>
                </select>
            </div>

            <div class="sm:col-span-2">
                <select name="status" class="w-full px-3 py-2 text-xs rounded-lg border border-[#EAEAEA] focus:outline-none focus:border-[#111111] bg-[#FBFBFA]">
                    <option value="">Semua Status</option>
                    <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    <option value="diblokir" {{ request('status') === 'diblokir' ? 'selected' : '' }}>Diblokir</option>
                </select>
            </div>

            <div class="sm:col-span-2 flex items-center gap-2">
                <button type="submit" class="w-full px-3 py-2 bg-[#111111] hover:bg-[#222222] text-white rounded-lg text-xs font-semibold transition-all">
                    Filter
                </button>
                @if(request()->hasAny(['q', 'peran', 'status']))
                    <a href="{{ route('admin.pengguna.index') }}" class="p-2 text-xs text-[#787774] hover:text-[#111111] rounded-lg border border-[#EAEAEA] hover:bg-[#F5F5F4]" title="Reset Filter">
                        ✕
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Tabel Pengguna --}}
    <div class="bg-white rounded-lg border border-[#EAEAEA] overflow-hidden shadow-xs" x-data="{ modalPasswordOpen: false, targetUser: { id: null, nama: '', username: '' } }">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-[#787774]">
                <thead class="bg-[#FBFBFA] text-[10px] font-bold uppercase tracking-wider text-[#787774] border-b border-[#EAEAEA]">
                    <tr>
                        <th class="px-6 py-3.5">Pengguna</th>
                        <th class="px-6 py-3.5">Username</th>
                        <th class="px-6 py-3.5">Peran</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5">Terdaftar</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EAEAEA]">
                    @forelse($penggunaList as $user)
                        <tr class="hover:bg-[#F9F9F8] transition-colors">
                            {{-- Foto & Nama --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $user->foto_url }}" alt="{{ $user->nama }}" class="w-8 h-8 rounded-lg object-cover border border-[#EAEAEA]">
                                    <div>
                                        <p class="font-bold text-[#111111] leading-tight">{{ $user->nama }}</p>
                                        <p class="text-[11px] text-[#A09F9C] mt-0.5">{{ $user->email ?? 'Tidak ada email' }}</p>
                                    </div>
                                </div>
                            </td>

                            {{-- Username --}}
                            <td class="px-6 py-4 font-mono font-semibold text-[#111111]">
                                {{ $user->nama_pengguna }}
                            </td>

                            {{-- Peran Badge --}}
                            <td class="px-6 py-4">
                                @if($user->peran === 'super_admin')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold bg-[#EDE9FE] text-[#6D28D9] border border-[#DDD6FE]">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                                        Super Admin
                                    </span>
                                @elseif($user->peran === 'admin')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-[#E0E7FF] text-[#3730A3] border border-[#C7D2FE]">
                                        Admin
                                    </span>
                                @elseif($user->peran === 'tutor')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-[#ECFDF5] text-[#065F46] border border-[#A7F3D0]">
                                        Tutor
                                    </span>
                                @elseif($user->peran === 'peserta_didik')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-[#FEF3C7] text-[#92400E] border border-[#FDE68A]">
                                        Siswa
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-[#F3F4F6] text-[#374151] border border-[#E5E7EB]">
                                        Orang Tua
                                    </span>
                                @endif
                            </td>

                            {{-- Status Badge & Toggle --}}
                            <td class="px-6 py-4">
                                @if($user->id === auth()->id())
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold bg-[#ECFDF5] text-[#065F46]">
                                        ● Aktif (Anda)
                                    </span>
                                @else
                                    <form method="POST" action="{{ route('admin.pengguna.toggle_status', $user) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        @if($user->status === 'aktif')
                                            <button type="submit" title="Klik untuk memblokir akun" class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold bg-[#ECFDF5] text-[#065F46] hover:bg-[#D1FAE5] transition-colors cursor-pointer border border-[#A7F3D0]">
                                                ● Aktif
                                            </button>
                                        @elseif($user->status === 'diblokir')
                                            <button type="submit" title="Klik untuk mengaktifkan akun" class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold bg-[#FEE2E2] text-[#991B1B] hover:bg-[#FECACA] transition-colors cursor-pointer border border-[#FCA5A5]">
                                                ✕ Diblokir
                                            </button>
                                        @else
                                            <button type="submit" title="Klik untuk mengaktifkan akun" class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold bg-[#F3F4F6] text-[#4B5563] hover:bg-[#E5E7EB] transition-colors cursor-pointer border border-[#E5E7EB]">
                                                ○ Nonaktif
                                            </button>
                                        @endif
                                    </form>
                                @endif
                            </td>

                            {{-- Tanggal Daftar --}}
                            <td class="px-6 py-4 text-[11px] font-mono text-[#787774]">
                                {{ $user->created_at->format('d/m/Y') }}
                            </td>

                            {{-- Tombol Aksi --}}
                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    {{-- Tombol Reset Password --}}
                                    <button @click="modalPasswordOpen = true; targetUser = { id: {{ $user->id }}, nama: '{{ addslashes($user->nama) }}', username: '{{ $user->nama_pengguna }}' }"
                                            type="button"
                                            class="p-1.5 text-[#787774] hover:text-[#111111] hover:bg-[#F5F5F4] rounded-md transition-colors"
                                            title="Reset Kata Sandi">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                                        </svg>
                                    </button>

                                    {{-- Tombol Edit --}}
                                    <a href="{{ route('admin.pengguna.edit', $user) }}"
                                       class="p-1.5 text-[#787774] hover:text-[#111111] hover:bg-[#F5F5F4] rounded-md transition-colors"
                                       title="Edit Akun">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>

                                    {{-- Tombol Hapus --}}
                                    @if($user->id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.pengguna.hapus', $user) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun {{ $user->nama }}? Tindakan ini tidak dapat dibatalkan.');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-[#787774] hover:text-[#991B1B] hover:bg-[#FEE2E2] rounded-md transition-colors" title="Hapus Akun">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-[#787774]">
                                Tidak ada data pengguna yang sesuai dengan filter pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($penggunaList->hasPages())
            <div class="px-6 py-4 border-t border-[#EAEAEA] bg-[#FBFBFA]">
                {{ $penggunaList->links() }}
            </div>
        @endif

        {{-- Modal Reset Password --}}
        <div x-show="modalPasswordOpen"
             x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">

            <div @click.outside="modalPasswordOpen = false"
                 class="bg-white rounded-xl border border-[#EAEAEA] max-w-md w-full p-6 shadow-xl"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">

                <div class="flex items-center justify-between mb-4 pb-3 border-b border-[#EAEAEA]">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-[#EDE9FE] text-[#6D28D9] flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-[#111111]">Reset Kata Sandi</h3>
                            <p class="text-[11px] text-[#787774]" x-text="'Pengguna: ' + targetUser.nama + ' (' + targetUser.username + ')'"></p>
                        </div>
                    </div>
                    <button @click="modalPasswordOpen = false" class="text-[#787774] hover:text-[#111111]">✕</button>
                </div>

                <form :action="'{{ url('/admin/pengguna') }}/' + targetUser.id + '/ganti-password'" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block text-xs font-semibold text-[#111111] mb-1">Kata Sandi Baru</label>
                        <input type="password"
                               name="kata_sandi_baru"
                               required
                               placeholder="Masukkan kata sandi baru (min. 6 karakter)..."
                               class="w-full px-3 py-2 text-xs rounded-lg border border-[#EAEAEA] focus:outline-none focus:border-[#111111] bg-[#FBFBFA]">
                        <p class="text-[10px] text-[#A09F9C] mt-1">Kata sandi akan langsung di-hash dan diperbarui.</p>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-[#EAEAEA]">
                        <button @click="modalPasswordOpen = false" type="button" class="px-3.5 py-2 text-xs font-semibold text-[#787774] hover:text-[#111111] rounded-lg border border-[#EAEAEA] hover:bg-[#F5F5F4]">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 bg-[#111111] hover:bg-[#222222] text-white text-xs font-semibold rounded-lg transition-all">
                            Simpan Kata Sandi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
