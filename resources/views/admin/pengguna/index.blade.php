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
                Otoritas Administrator
            </div>
            <h1 class="text-3xl sm:text-4xl font-serif italic text-ink-900 tracking-tight">
                Manajemen Pengguna
            </h1>
            <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
                Kelola seluruh akun pengguna, hak akses peran, status aktif, dan pengaturan kata sandi.
            </p>
        </div>
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 w-full sm:w-auto">
            <x-komponen.ui.tombol tautan="{{ route('admin.pengguna.tiket_reset.index') }}" varian="secondary" ukuran="sm" ikon="key" kelas="w-full sm:w-auto justify-center">
                Tiket Lupa Sandi ({{ isset($tiketResetMenunggu) ? $tiketResetMenunggu->count() : 0 }})
            </x-komponen.ui.tombol>
            <x-komponen.ui.tombol tautan="{{ route('admin.pengguna.buat') }}" varian="primary" ukuran="sm" ikon="plus" kelas="w-full sm:w-auto justify-center">
                Tambah Pengguna
            </x-komponen.ui.tombol>
        </div>
    </div>

    {{-- Banner Kredensial Sementara (Hasil Reset Password Admin) --}}
    @if(session('kredensial_sementara_dibuat'))
        @php
            $kred = session('kredensial_sementara_dibuat');
        @endphp
        <div x-data="{ tersalin: false }" class="mb-6 p-4 sm:p-5 rounded-xl border border-amber-300 bg-amber-50/90 shadow-sm">
            <div class="flex items-start justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-lg bg-amber-500 text-white flex items-center justify-center shrink-0">
                        <x-komponen.ikon nama="lock" kelas="w-5 h-5" />
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-amber-950">Kredensial Sementara Berhasil Diterbitkan</h3>
                        <p class="text-xs text-amber-800 mt-0.5">
                            Akun telah ditandai wajib mengganti kata sandi. Sampaikan kredensial sementara ini kepada pemohon secara aman.
                        </p>
                    </div>
                </div>
            </div>

            <div class="mt-4 p-3.5 bg-white rounded-lg border border-amber-200 grid grid-cols-1 sm:grid-cols-3 gap-3 items-center">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-muted-600 block">Nama / Pengguna</span>
                    <span class="text-xs font-bold text-ink-900 block mt-0.5">{{ $kred['nama'] }}</span>
                    <span class="text-[11px] font-mono text-muted-600 block">{{ '@' . $kred['nama_pengguna'] }} ({{ $kred['peran'] }})</span>
                </div>
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-muted-600 block">Kata Sandi Sementara</span>
                    <span class="inline-flex items-center gap-1.5 font-mono font-bold text-xs text-status-crimson bg-red-50 border border-status-crimson-border px-2.5 py-1 rounded mt-0.5">
                        <x-komponen.ikon nama="lock" kelas="w-3.5 h-3.5" />
                        {{ $kred['kata_sandi_sementara'] }}
                    </span>
                </div>
                <div class="flex sm:justify-end">
                    <button type="button"
                            @click="navigator.clipboard.writeText('Username: {{ $kred['nama_pengguna'] }}\nKata Sandi Sementara: {{ $kred['kata_sandi_sementara'] }}'); tersalin = true; setTimeout(() => tersalin = false, 3000)"
                            class="inline-flex items-center justify-center gap-2 px-3.5 py-2 text-xs font-bold rounded-lg border transition-all cursor-pointer min-h-[44px] w-full sm:w-auto"
                            :class="tersalin ? 'bg-emerald-600 border-emerald-700 text-white' : 'bg-ink-900 border-ink-900 text-white hover:bg-ink-800'">
                        <template x-if="!tersalin">
                            <span class="inline-flex items-center gap-1.5">
                                <x-komponen.ikon nama="dokumen" kelas="w-4 h-4" />
                                Salin Kredensial
                            </span>
                        </template>
                        <template x-if="tersalin">
                            <span class="inline-flex items-center gap-1.5">
                                <x-komponen.ikon nama="check" kelas="w-4 h-4" />
                                Kredensial Tersalin!
                            </span>
                        </template>
                    </button>
                </div>
            </div>

            <p class="text-[11px] text-amber-800/80 mt-2.5 flex items-center gap-1.5">
                <x-komponen.ikon nama="shield" kelas="w-3.5 h-3.5 shrink-0 text-amber-700" />
                Demi alasan privasi dan keamanan akun, kata sandi sementara ini hanya ditampilkan satu kali pada sesi ini dan tidak dapat dilihat kembali setelah halaman dimuat ulang.
            </p>
        </div>
    @endif

    {{-- Statistik Ringkas Pengguna --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 mb-6">
        <div class="bg-white p-3.5 rounded-lg border border-surface-border">
            <p class="text-[10px] font-bold text-muted-400 uppercase tracking-wider">Total Akun</p>
            <p class="text-xl font-bold text-ink-900 mt-1">{{ $statistik['total'] }}</p>
        </div>
        <div class="bg-white p-3.5 rounded-lg border border-surface-border">
            <p class="text-[10px] font-bold text-status-purple uppercase tracking-wider">Administrator</p>
            <p class="text-xl font-bold text-status-purple mt-1">{{ $statistik['admin'] }}</p>
        </div>
        <div class="bg-white p-3.5 rounded-lg border border-surface-border">
            <p class="text-[10px] font-bold text-blue-800 uppercase tracking-wider">Kepala Sekolah</p>
            <p class="text-xl font-bold text-blue-800 mt-1">{{ $statistik['kepala_sekolah'] }}</p>
        </div>
        <div class="bg-white p-3.5 rounded-lg border border-surface-border">
            <p class="text-[10px] font-bold text-emerald-700 uppercase tracking-wider">Tutor</p>
            <p class="text-xl font-bold text-emerald-700 mt-1">{{ $statistik['tutor'] }}</p>
        </div>
        <div class="bg-white p-3.5 rounded-lg border border-surface-border">
            <p class="text-[10px] font-bold text-amber-700 uppercase tracking-wider">Murid</p>
            <p class="text-xl font-bold text-amber-700 mt-1">{{ $statistik['murid'] }}</p>
        </div>
    </div>

    {{-- Antrean Tiket Permintaan Reset Kata Sandi (REC-09) --}}
    @if(isset($tiketResetList) && $tiketResetList->isNotEmpty())
        <div class="bg-white p-4 sm:p-5 rounded-xl border border-amber-300 mb-6 shadow-xs">
            <div class="flex items-center justify-between gap-3 mb-3">
                <div class="flex items-center gap-2">
                    <x-komponen.ikon nama="lock" kelas="w-4 h-4 text-amber-700" />
                    <h3 class="text-xs sm:text-sm font-bold text-ink-900">Antrean Tiket Permohonan Reset Kata Sandi ({{ $tiketResetList->count() }})</h3>
                </div>
            </div>
            <div class="space-y-2.5">
                @foreach($tiketResetList as $tiket)
                    <div class="p-3 rounded-xl bg-amber-50/60 border border-amber-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <p class="text-xs font-bold text-ink-900">
                                {{ $tiket->nama_pemohon ?: ($tiket->pengguna?->nama ?? 'Pemohon') }}
                                <span class="font-mono text-[11px] text-muted-600">({{ $tiket->identitas_input }})</span>
                            </p>
                            <p class="text-[11px] text-muted-600 mt-0.5">
                                Peran: {{ $tiket->peran_pemohon ?? ($tiket->pengguna?->label_peran ?? '-') }} •
                                Status Akun: {{ $tiket->pengguna ? 'Terverifikasi (@' . $tiket->pengguna->nama_pengguna . ')' : 'Identitas Belum Cocok' }}
                            </p>
                        </div>
                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                            @if($tiket->pengguna)
                                <form action="{{ route('admin.pengguna.tiket_reset.selesaikan', $tiket->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full sm:w-auto min-h-[44px] px-3 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">
                                        Terbitkan Sandi Sementara
                                    </button>
                                </form>
                            @endif
                            <form action="{{ route('admin.pengguna.tiket_reset.tolak', $tiket->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full sm:w-auto min-h-[44px] px-3 py-2 rounded-lg bg-slate-200 hover:bg-slate-300 text-slate-800 text-xs font-bold transition">
                                    Tolak
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Filter & Pencarian --}}
    <div class="bg-white p-4 rounded-lg border border-surface-border mb-6">
        <form method="GET" action="{{ route('admin.pengguna.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
            <div class="sm:col-span-5 relative">
                <input type="text"
                       name="q"
                       value="{{ request('q') }}"
                       placeholder="Cari nama, username, email, anak asuh, atau murid binaan"
                       class="w-full pl-9 pr-3 py-2 text-xs rounded-lg border border-surface-border focus:outline-none focus:border-ink-900 bg-surface-base">
                <x-komponen.ikon nama="search" kelas="w-4 h-4 text-muted-600 absolute left-3 top-2.5" />
            </div>

            <div class="sm:col-span-3">
                <select name="peran" class="w-full px-3 py-2 text-xs rounded-lg border border-surface-border focus:outline-none focus:border-ink-900 bg-surface-base">
                    <option value="">Semua Peran</option>
                    <option value="admin" {{ request('peran') === 'admin' ? 'selected' : '' }}>Administrator</option>
                    <option value="kepala_sekolah" {{ request('peran') === 'kepala_sekolah' ? 'selected' : '' }}>Kepala Sekolah</option>
                    <option value="tutor" {{ request('peran') === 'tutor' ? 'selected' : '' }}>Tutor</option>
                    <option value="murid" {{ in_array(request('peran'), ['murid', 'murid']) ? 'selected' : '' }}>Murid</option>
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
                    <a href="{{ route('admin.pengguna.index') }}" class="p-2 text-xs text-muted-600 hover:text-ink-900 rounded-lg border border-surface-border hover:bg-surface-muted inline-flex items-center justify-center" title="Reset Filter">
                        <x-komponen.ikon nama="silang" kelas="w-3.5 h-3.5" />
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Tabel & Kartu Mobile Pengguna --}}
    <div class="bg-white rounded-lg border border-surface-border overflow-hidden shadow-xs" x-data="{ modalPasswordOpen: false, targetUser: { id: null, nama: '', username: '' }, modeReset: 'otomatis', kataSandiManual: '', showPassword: false }">
        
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
                                @if($user->peran === 'admin')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold bg-status-purple-bg text-status-purple border border-status-purple-border">
                                        <x-komponen.ikon nama="shield" kelas="w-3 h-3" />
                                        Administrator
                                    </span>
                                @elseif($user->peran === 'kepala_sekolah')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-blue-100 text-blue-800 border border-blue-200">
                                        Kepala Sekolah
                                    </span>
                                @elseif($user->peran === 'tutor')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-status-success-border">
                                        Tutor
                                    </span>
                                    @if($user->muridBinaan->isNotEmpty())
                                        <div class="mt-1 flex flex-wrap gap-1">
                                            @foreach($user->muridBinaan->take(3) as $mb)
                                                <span class="inline-flex items-center text-[9px] bg-emerald-50 text-emerald-900 border border-emerald-200 px-1.5 py-0.5 rounded font-medium" title="Murid binaan: {{ $mb->nama_lengkap }}">
                                                    {{ $mb->nama_lengkap }}
                                                </span>
                                            @endforeach
                                            @if($user->muridBinaan->count() > 3)
                                                <span class="inline-flex items-center text-[9px] bg-emerald-100 text-emerald-800 px-1.5 py-0.5 rounded font-bold" title="{{ $user->muridBinaan->count() }} murid binaan">
                                                    +{{ $user->muridBinaan->count() - 3 }} lainnya
                                                </span>
                                            @endif
                                        </div>
                                    @endif
                                @elseif($user->peran === 'murid' || $user->peran === 'murid')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800 border border-status-warning-border">
                                        Murid
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-gray-100 text-gray-700 border border-gray-200">
                                        Orang Tua
                                    </span>
                                    @if($user->anakWali->isNotEmpty())
                                        <div class="mt-1 flex flex-wrap gap-1">
                                            @foreach($user->anakWali as $anak)
                                                <span class="inline-flex items-center text-[9px] bg-amber-50 text-amber-900 border border-amber-200 px-1.5 py-0.5 rounded font-medium" title="Anak asuh: {{ $anak->nama_lengkap }}">
                                                    {{ $anak->nama_lengkap }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif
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
                                                <x-komponen.ikon nama="silang" kelas="w-3 h-3 text-red-600 inline-block" /> Diblokir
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
                                {{ $user->created_at?->format('d/m/Y') ?? '-' }}
                            </td>

                            {{-- Tombol Aksi --}}
                            <td class="px-6 py-4 text-right">
                                @if($user->isAdmin() && !auth()->user()->isAdmin())
                                    <span class="text-[10px] text-muted-400 italic">Terkunci (Administrator)</span>
                                @else
                                    <div class="inline-flex items-center gap-1.5">
                                        {{-- Tombol Reset Password --}}
                                        <x-komponen.ui.tombol tipe="button" @click="modalPasswordOpen = true; modeReset = 'otomatis'; kataSandiManual = ''; showPassword = false; targetUser = { id: {{ $user->id }}, nama: '{{ addslashes($user->nama) }}', username: '{{ $user->nama_pengguna }}' }" varian="secondary" ukuran="xs" ikon="lock" hanyaIkon title="Reset Kata Sandi" />

                                        {{-- Tombol Edit --}}
                                        <x-komponen.ui.tombol tautan="{{ route('admin.pengguna.edit', $user) }}" varian="action-edit" ukuran="xs" hanyaIkon title="Edit Akun" />

                                        {{-- Tombol Hapus --}}
                                        @if($user->id !== auth()->id())
                                            <form method="POST" action="{{ route('admin.pengguna.hapus', $user) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun {{ $user->nama }}? Tindakan ini tidak dapat dibatalkan.');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <x-komponen.ui.tombol tipe="submit" varian="action-delete" ukuran="xs" hanyaIkon title="Hapus Akun" />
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
                                        <x-komponen.ikon nama="silang" kelas="w-3 h-3 text-red-600 inline-block" /> Diblokir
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
                            @if($user->peran === 'admin')
                                <span class="inline-flex items-center gap-1 font-bold text-status-purple text-xs mt-0.5">
                                    <x-komponen.ikon nama="shield" kelas="w-3 h-3" />
                                    Administrator
                                </span>
                            @elseif($user->peran === 'kepala_sekolah')
                                <span class="font-bold text-blue-700 text-xs mt-0.5">Kepala Sekolah</span>
                            @elseif($user->peran === 'tutor')
                                <span class="font-bold text-emerald-700 text-xs mt-0.5 block">Tutor</span>
                                @if($user->muridBinaan->isNotEmpty())
                                    <div class="mt-1 flex flex-wrap gap-1">
                                        @foreach($user->muridBinaan->take(3) as $mb)
                                            <span class="text-[9px] bg-emerald-50 text-emerald-900 border border-emerald-200 px-1.5 py-0.5 rounded font-medium">
                                                {{ $mb->nama_lengkap }}
                                            </span>
                                        @endforeach
                                        @if($user->muridBinaan->count() > 3)
                                            <span class="text-[9px] bg-emerald-100 text-emerald-800 px-1.5 py-0.5 rounded font-bold">
                                                +{{ $user->muridBinaan->count() - 3 }} lainnya
                                            </span>
                                        @endif
                                    </div>
                                @endif
                            @elseif($user->peran === 'murid' || $user->peran === 'murid')
                                <span class="font-bold text-amber-700 text-xs mt-0.5">Murid</span>
                            @else
                                <span class="font-bold text-gray-700 text-xs mt-0.5 block">Orang Tua</span>
                                @if($user->anakWali->isNotEmpty())
                                    <div class="mt-1 flex flex-wrap gap-1">
                                        @foreach($user->anakWali as $anak)
                                            <span class="text-[9px] bg-amber-50 text-amber-900 border border-amber-200 px-1.5 py-0.5 rounded font-medium">
                                                {{ $anak->nama_lengkap }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            @endif
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">Terdaftar</span>
                            <span class="font-mono text-muted-600 text-xs mt-0.5 block">{{ $user->created_at?->format('d/m/Y') ?? '-' }}</span>
                        </div>
                        @if($user->email)
                            <div class="col-span-2 pt-1 border-t border-surface-border">
                                <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">Email</span>
                                <span class="text-muted-600 text-xs truncate block">{{ $user->email }}</span>
                            </div>
                        @endif
                    </div>

                    {{-- Tombol Aksi Mobile Touch-Friendly --}}
                    @if($user->isAdmin() && !auth()->user()->isAdmin())
                        <p class="text-[10px] text-muted-400 italic text-center py-1">Terkunci (Otoritas Administrator)</p>
                    @else
                        <div class="flex items-center gap-2 pt-2 border-t border-slate-100">
                            <x-komponen.ui.tombol tipe="button" @click="modalPasswordOpen = true; modeReset = 'otomatis'; kataSandiManual = ''; showPassword = false; targetUser = { id: {{ $user->id }}, nama: '{{ addslashes($user->nama) }}', username: '{{ $user->nama_pengguna }}' }" varian="secondary" ukuran="sm" ikon="lock" kelas="flex-1">
                                Reset
                            </x-komponen.ui.tombol>

                            <x-komponen.ui.tombol tautan="{{ route('admin.pengguna.edit', $user) }}" varian="secondary" ukuran="sm" ikon="edit" kelas="flex-1">
                                Edit
                            </x-komponen.ui.tombol>

                            @if($user->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.pengguna.hapus', $user) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun {{ $user->nama }}? Tindakan ini tidak dapat dibatalkan.');" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <x-komponen.ui.tombol tipe="submit" varian="danger" ukuran="sm" ikon="trash" hanyaIkon title="Hapus" />
                                </form>
                            @else
                                <div class="px-2 text-[10px] text-muted-400 italic">Akun Anda</div>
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
             class="fixed inset-0 z-[500] flex items-center justify-center p-4 bg-black/60"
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
                            <h3 class="text-sm font-bold text-ink-900">Reset Kata Sandi Akun</h3>
                            <p class="text-[11px] text-muted-600" x-text="'Pengguna: ' + targetUser.nama + ' (@' + targetUser.username + ')'"></p>
                        </div>
                    </div>
                    <button type="button" @click="modalPasswordOpen = false" class="text-muted-600 hover:text-ink-900 p-1.5 rounded-lg hover:bg-surface-subtle transition-colors min-h-[44px] min-w-[44px] inline-flex items-center justify-center">
                        <x-komponen.ikon nama="silang" kelas="w-5 h-5" />
                    </button>
                </div>

                <form :action="'{{ url('/admin/pengguna') }}/' + targetUser.id + '/ganti-password'" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Kebijakan Reset Terverifikasi --}}
                    <div class="p-3 bg-blue-50 border border-blue-200 rounded-lg text-xs text-blue-900 mb-4">
                        <p class="font-semibold flex items-center gap-1.5">
                            <x-komponen.ikon nama="shield" kelas="w-4 h-4 text-blue-700 shrink-0" />
                            Kebijakan Pemulihan Terverifikasi
                        </p>
                        <p class="text-[11px] text-blue-800 mt-1 leading-relaxed">
                            Akun otomatis berstatus <strong>Wajib Ganti Kata Sandi</strong>. Pengguna wajib langsung memperbarui kata sandinya saat pertama kali masuk ke sistem.
                        </p>
                    </div>

                    {{-- Pilihan Mode Pembuatan Kata Sandi --}}
                    <div class="mb-4">
                        <label class="block text-xs font-semibold text-ink-900 mb-2">Metode Kata Sandi Sementara</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            <button type="button"
                                    @click="modeReset = 'otomatis'"
                                    class="p-2.5 rounded-lg border text-xs font-medium text-left transition-all min-h-[44px] flex items-center gap-2 cursor-pointer"
                                    :class="modeReset === 'otomatis' ? 'bg-primary-50/50 border-primary-600 text-primary-900 font-bold ring-1 ring-primary-600' : 'bg-surface-base border-surface-border text-muted-600 hover:bg-surface-subtle'">
                                <span class="w-3.5 h-3.5 rounded-full border flex items-center justify-center shrink-0"
                                      :class="modeReset === 'otomatis' ? 'border-primary-600 bg-primary-600' : 'border-gray-300'">
                                    <span class="w-1.5 h-1.5 rounded-full bg-white" x-show="modeReset === 'otomatis'"></span>
                                </span>
                                <span>Otomatis (Acak)</span>
                            </button>

                            <button type="button"
                                    @click="modeReset = 'manual'"
                                    class="p-2.5 rounded-lg border text-xs font-medium text-left transition-all min-h-[44px] flex items-center gap-2 cursor-pointer"
                                    :class="modeReset === 'manual' ? 'bg-primary-50/50 border-primary-600 text-primary-900 font-bold ring-1 ring-primary-600' : 'bg-surface-base border-surface-border text-muted-600 hover:bg-surface-subtle'">
                                <span class="w-3.5 h-3.5 rounded-full border flex items-center justify-center shrink-0"
                                      :class="modeReset === 'manual' ? 'border-primary-600 bg-primary-600' : 'border-gray-300'">
                                    <span class="w-1.5 h-1.5 rounded-full bg-white" x-show="modeReset === 'manual'"></span>
                                </span>
                                <span>Input Manual</span>
                            </button>
                        </div>
                        <input type="hidden" name="mode_reset" :value="modeReset">
                    </div>

                    {{-- Informasi Pembuatan Acak --}}
                    <div x-show="modeReset === 'otomatis'" class="mb-4 p-3 bg-surface-base rounded-lg border border-surface-border text-xs text-muted-600">
                        <p class="text-[11px] text-muted-600">
                            Sistem akan membuat kombinasi kata sandi sementara yang acak dan kuat (contoh: <code>Pikat#XXXXXX</code>). Kredensial sementara akan langsung ditampilkan di layar Administrator untuk disalin setelah disimpan.
                        </p>
                    </div>

                    {{-- Input Kata Sandi Manual (Jika Mode Manual) --}}
                    <div class="mb-4" x-show="modeReset === 'manual'" x-transition>
                        <label class="block text-xs font-semibold text-ink-900 mb-1">Kata Sandi Sementara Baru</label>
                        <div class="relative">
                            <input :type="showPassword ? 'text' : 'password'"
                                   name="kata_sandi_baru"
                                   :required="modeReset === 'manual'"
                                   x-model="kataSandiManual"
                                   placeholder="Masukkan kata sandi baru (min. 6 karakter)..."
                                   class="w-full pl-3 pr-10 py-2.5 text-xs rounded-lg border border-surface-border focus:outline-none focus:border-ink-900 bg-surface-base">
                            <button type="button"
                                    @click="showPassword = !showPassword"
                                    class="absolute right-2 top-1/2 -translate-y-1/2 text-muted-400 hover:text-ink-900 p-1 min-h-[36px] min-w-[36px] inline-flex items-center justify-center">
                                <span x-show="!showPassword"><x-komponen.ikon nama="eye" kelas="w-4 h-4" /></span>
                                <span x-show="showPassword" x-cloak><x-komponen.ikon nama="eye-off" kelas="w-4 h-4" /></span>
                            </button>
                        </div>
                        <p class="text-[10px] text-muted-400 mt-1">Kata sandi minimal 6 karakter. Kata sandi akan langsung di-hash.</p>
                    </div>

                    <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-2.5 pt-3 border-t border-surface-border">
                        <x-komponen.ui.tombol tipe="button" @click="modalPasswordOpen = false" varian="secondary" ukuran="sm" kelas="w-full sm:w-auto min-h-[44px]">
                            Batal
                        </x-komponen.ui.tombol>
                        <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" kelas="w-full sm:w-auto min-h-[44px]">
                            Reset Kata Sandi
                        </x-komponen.ui.tombol>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
