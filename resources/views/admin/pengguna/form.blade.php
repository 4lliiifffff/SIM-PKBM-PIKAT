@extends('layouts.admin')

@section('judul_halaman', $isEdit ? 'Edit Pengguna - SIMPIKAT' : 'Tambah Pengguna Baru - SIMPIKAT')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-ink-900 transition-colors">Admin</a>
        <span>/</span>
        <a href="{{ route('admin.pengguna.index') }}" class="hover:text-ink-900 transition-colors">Pengguna</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">{{ $isEdit ? 'Edit' : 'Tambah' }}</span>
    </nav>
@endsection

@section('konten')
    {{-- Header --}}
    <div class="mb-8">
        <a href="{{ route('admin.pengguna.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-muted-600 hover:text-ink-900 transition-colors mb-3">
            <x-komponen.ikon nama="arrow-left" kelas="w-4 h-4" />
            Kembali ke Daftar Pengguna
        </a>
        <h1 class="text-3xl sm:text-4xl font-serif italic text-ink-900 tracking-tight">
            {{ $isEdit ? 'Edit Akun Pengguna' : 'Tambah Akun Pengguna Baru' }}
        </h1>
        <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
            {{ $isEdit ? 'Perbarui informasi profil, hak akses peran, dan status akun.' : 'Lengkapi formulir berikut untuk mendaftarkan akun baru ke dalam sistem.' }}
        </p>
    </div>

    {{-- Form --}}
    <div class="max-w-2xl bg-white rounded-xl border border-surface-border p-6 sm:p-8 shadow-xs" x-data="{ peran: '{{ old('peran', $pengguna->peran ?? 'murid') }}' }">
        <form method="POST"
              action="{{ $isEdit ? route('admin.pengguna.update', $pengguna) : route('admin.pengguna.simpan') }}"
              enctype="multipart/form-data"
              class="space-y-6">
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            {{-- Nama Lengkap --}}
            <div>
                <label for="nama" class="block text-xs font-semibold text-ink-900 uppercase tracking-wider mb-1.5">
                    Nama Lengkap <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       name="nama"
                       id="nama"
                       value="{{ old('nama', $pengguna->nama) }}"
                       required
                       placeholder="Contoh: Siti Rahmawati, S.Pd."
                       class="w-full px-3.5 py-2.5 text-xs rounded-lg border border-surface-border focus:outline-none focus:border-ink-900 bg-surface-base">
                @error('nama')
                    <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Grid Username & Email --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                {{-- Username --}}
                <div>
                    <label for="nama_pengguna" class="block text-xs font-semibold text-ink-900 uppercase tracking-wider mb-1.5">
                        Username (Nama Pengguna) <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           name="nama_pengguna"
                           id="nama_pengguna"
                           value="{{ old('nama_pengguna', $pengguna->nama_pengguna) }}"
                           required
                           placeholder="Contoh: sitirahma / 3171010001"
                           class="w-full px-3.5 py-2.5 text-xs font-mono rounded-lg border border-surface-border focus:outline-none focus:border-ink-900 bg-surface-base">
                    @error('nama_pengguna')
                        <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-xs font-semibold text-ink-900 uppercase tracking-wider mb-1.5">
                        Alamat Email
                    </label>
                    <input type="email"
                           name="email"
                           id="email"
                           value="{{ old('email', $pengguna->email) }}"
                           placeholder="Contoh: user@simpikat.sch.id"
                           class="w-full px-3.5 py-2.5 text-xs rounded-lg border border-surface-border focus:outline-none focus:border-ink-900 bg-surface-base">
                    @error('email')
                        <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Kata Sandi (Hanya saat Buat Baru) --}}
            @if(!$isEdit)
                <div>
                    <label for="kata_sandi" class="block text-xs font-semibold text-ink-900 uppercase tracking-wider mb-1.5">
                        Kata Sandi Awal <span class="text-red-500">*</span>
                    </label>
                    <input type="password"
                           name="kata_sandi"
                           id="kata_sandi"
                           required
                           placeholder="Minimal 6 karakter"
                           class="w-full px-3.5 py-2.5 text-xs rounded-lg border border-surface-border focus:outline-none focus:border-ink-900 bg-surface-base">
                    @error('kata_sandi')
                        <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            @endif

            {{-- Grid Peran & Status --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                {{-- Peran --}}
                <div>
                    <label for="peran" class="block text-xs font-semibold text-ink-900 uppercase tracking-wider mb-1.5">
                        Hak Akses Peran (Role) <span class="text-red-500">*</span>
                    </label>
                    <select name="peran" id="peran" x-model="peran" required class="w-full px-3.5 py-2.5 text-xs rounded-lg border border-surface-border focus:outline-none focus:border-ink-900 bg-surface-base">
                        @if(auth()->user()->isAdmin())
                            <option value="admin" {{ old('peran', $pengguna->peran) === 'admin' ? 'selected' : '' }}>
                                Administrator (Pengelolaan Lengkap & Kontrol Sistem)
                            </option>
                        @endif
                        <option value="kepala_sekolah" {{ old('peran', $pengguna->peran) === 'kepala_sekolah' ? 'selected' : '' }}>
                            Kepala Sekolah (Manajerial & Laporan Lembaga)
                        </option>
                        <option value="tutor" {{ old('peran', $pengguna->peran) === 'tutor' ? 'selected' : '' }}>
                            Tutor (Pendidik & Input Nilai Akademik)
                        </option>
                        <option value="murid" {{ in_array(old('peran', $pengguna->peran), ['murid', 'murid']) ? 'selected' : '' }}>
                            Murid (Murid Kesetaraan)
                        </option>
                        <option value="orang_tua" {{ old('peran', $pengguna->peran) === 'orang_tua' ? 'selected' : '' }}>
                            Orang Tua (Wali Murid)
                        </option>
                        <option value="asesor" {{ old('peran', $pengguna->peran) === 'asesor' ? 'selected' : '' }}>
                            Asesor Akreditasi (Hanya Lihat / Audit 8 Standar BAN-PDM)
                        </option>
                    </select>
                    @error('peran')
                        <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Status --}}
                <div>
                    <label for="status" class="block text-xs font-semibold text-ink-900 uppercase tracking-wider mb-1.5">
                        Status Akun <span class="text-red-500">*</span>
                    </label>
                    <select name="status" id="status" required class="w-full px-3.5 py-2.5 text-xs rounded-lg border border-surface-border focus:outline-none focus:border-ink-900 bg-surface-base">
                        <option value="aktif" {{ old('status', $pengguna->status) === 'aktif' ? 'selected' : '' }}>
                            Aktif (Bisa Login)
                        </option>
                        <option value="nonaktif" {{ old('status', $pengguna->status) === 'nonaktif' ? 'selected' : '' }}>
                            Nonaktif (Sementara Tidak Aktif)
                        </option>
                        <option value="diblokir" {{ old('status', $pengguna->status) === 'diblokir' ? 'selected' : '' }}>
                            Diblokir (Dilarang Masuk)
                        </option>
                    </select>
                    @error('status')
                        <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Informasi Hak Akses Khusus Asesor Akreditasi (Read-Only) --}}
            <div x-show="peran === 'asesor'" x-cloak class="p-4 rounded-xl border border-indigo-200 bg-indigo-50/70 space-y-2">
                <div class="flex items-center gap-2">
                    <x-komponen.ikon nama="badge-check" kelas="w-4 h-4 text-indigo-700" />
                    <h3 class="text-xs font-bold text-indigo-950 uppercase tracking-wider">
                        Kebijakan Keamanan Akun Asesor Akreditasi (100% Read-Only)
                    </h3>
                </div>
                <p class="text-[11px] text-indigo-900 leading-relaxed">
                    Akun Asesor hanya dapat meninjau kesiapan 8 Standar / 72 Butir Akreditasi BAN-PDM, memeriksa data pendukung standar, melihat atau mengunduh bukti fisik akreditasi, dan mencetak Lembar Audit A4. Seluruh operasi tulis, unggah, ubah, hapus, pengesahan, dan akses SSO diblokir otomatis oleh sistem.
                </p>
                <p class="text-[11px] text-indigo-800 font-semibold">
                    Saran operasional: Ubah status akun menjadi Nonaktif atau Diblokir segera setelah kegiatan visitasi akreditasi selesai.
                </p>
            </div>

            {{-- Penautan Anak / Murid Asuh (Khusus Peran Orang Tua) --}}
            <div x-show="peran === 'orang_tua'" x-cloak x-data="{ cariAnak: '' }" class="p-4 rounded-xl border border-amber-200 bg-amber-50/50 space-y-3">
                <div class="flex items-center gap-2">
                    <x-komponen.ikon nama="users" kelas="w-4 h-4 text-amber-600" />
                    <h3 class="text-xs font-bold text-ink-900 uppercase tracking-wider">
                        Murid yang Dinaungi (Anak Asuh)
                    </h3>
                </div>
                <p class="text-[11px] text-muted-600">
                    Centang murid yang berada di bawah perwalian akun orang tua ini. Saat akun orang tua login, dashboard otomatis memuat data presensi, nilai akademik, dan e-Rapor anak terpilih.
                </p>

                {{-- Input Pencarian Anak Asuh --}}
                <div class="relative">
                    <input type="text"
                           x-model="cariAnak"
                           placeholder="Cari nama anak, NIS, nomor register, atau kelas"
                           class="w-full pl-9 pr-8 py-2 text-xs rounded-lg border border-amber-300 bg-white focus:outline-none focus:border-ink-900 shadow-2xs">
                    <x-komponen.ikon nama="search" kelas="w-3.5 h-3.5 text-muted-400 absolute left-3 top-2.5" />
                    <button type="button"
                            x-show="cariAnak"
                            @click="cariAnak = ''"
                            class="absolute right-2.5 top-2 text-muted-400 hover:text-ink-900 p-0.5"
                            title="Bersihkan pencarian">
                        <x-komponen.ikon nama="silang" kelas="w-3.5 h-3.5" />
                    </button>
                </div>

                <div class="max-h-60 overflow-y-auto space-y-1.5 pr-2 bg-white p-3 rounded-lg border border-surface-border">
                    @forelse($daftarMurid as $m)
                        @php
                            $kataKunciMurid = strtolower($m->nama_lengkap . ' ' . ($m->nomor_induk ?? '') . ' ' . ($m->nomor_register ?? '') . ' ' . $m->program_pendidikan . ' kelas ' . $m->tingkat_kelas);
                        @endphp
                        <label x-show="!cariAnak || {{ json_encode($kataKunciMurid) }}.includes(cariAnak.toLowerCase().trim())"
                               class="flex items-center gap-2.5 p-2 rounded-lg hover:bg-surface-subtle cursor-pointer transition-colors text-xs border border-transparent hover:border-surface-border">
                            <input type="checkbox"
                                   name="anak_ids[]"
                                   value="{{ $m->id }}"
                                   {{ in_array($m->id, old('anak_ids', $anakTerpilih ?? [])) ? 'checked' : '' }}
                                   class="rounded border-surface-border text-ink-900 focus:ring-ink-900">
                            <div class="flex-1 min-w-0">
                                <span class="font-bold text-ink-900">{{ $m->nama_lengkap }}</span>
                                <span class="text-[11px] text-muted-500 font-mono">({{ $m->nomor_induk ?? $m->nomor_register }})</span>
                            </div>
                            <span class="text-[10px] px-1.5 py-0.5 rounded bg-surface-muted text-muted-600 font-medium">
                                {{ $m->program_pendidikan }} (Kelas {{ $m->tingkat_kelas }})
                            </span>
                        </label>
                    @empty
                        <p class="text-xs text-muted-500 italic p-2">Belum ada data murid terdaftar di sistem.</p>
                    @endforelse
                </div>
            </div>

            {{-- Penautan Murid Binaan (Khusus Peran Tutor) --}}
            <div x-show="peran === 'tutor'" x-cloak x-data="{ cariMuridBinaan: '' }" class="p-4 rounded-xl border border-emerald-200 bg-emerald-50/50 space-y-3">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <x-komponen.ikon nama="academic-cap" kelas="w-4 h-4 text-emerald-600" />
                        <h3 class="text-xs font-bold text-ink-900 uppercase tracking-wider">
                            Murid Binaan (Bimbingan Akademik)
                        </h3>
                    </div>
                    <span class="text-[11px] text-muted-500 font-medium">
                        Total {{ count($daftarMurid) }} Murid
                    </span>
                </div>
                <p class="text-[11px] text-muted-600">
                    Centang murid yang dibina langsung oleh tutor ini. Tutor yang bersangkutan memiliki wewenang mengelola penilaian capaian pembelajaran, perkembangan belajar, dan presensi murid binaannya.
                </p>

                {{-- Input Pencarian Murid Binaan --}}
                <div class="relative">
                    <input type="text"
                           x-model="cariMuridBinaan"
                           placeholder="Cari nama murid, NIS, nomor register, atau kelas"
                           class="w-full pl-9 pr-8 py-2 text-xs rounded-lg border border-emerald-300 bg-white focus:outline-none focus:border-ink-900 shadow-2xs">
                    <x-komponen.ikon nama="search" kelas="w-3.5 h-3.5 text-muted-400 absolute left-3 top-2.5" />
                    <button type="button"
                            x-show="cariMuridBinaan"
                            @click="cariMuridBinaan = ''"
                            class="absolute right-2.5 top-2 text-muted-400 hover:text-ink-900 p-0.5"
                            title="Bersihkan pencarian">
                        <x-komponen.ikon nama="silang" kelas="w-3.5 h-3.5" />
                    </button>
                </div>

                {{-- Daftar Kotak Centang Murid Binaan --}}
                <div class="max-h-60 overflow-y-auto space-y-1.5 pr-2 bg-white p-3 rounded-lg border border-surface-border">
                    @forelse($daftarMurid as $m)
                        @php
                            $pencarianTeksBinaan = strtolower($m->nama_lengkap . ' ' . ($m->nomor_induk ?? '') . ' ' . ($m->nomor_register ?? '') . ' ' . $m->program_pendidikan . ' kelas ' . $m->tingkat_kelas);
                        @endphp
                        <label x-show="!cariMuridBinaan || {{ json_encode($pencarianTeksBinaan) }}.includes(cariMuridBinaan.toLowerCase().trim())"
                               class="flex items-center gap-2.5 p-2 rounded-lg hover:bg-surface-subtle cursor-pointer transition-colors text-xs border border-transparent hover:border-surface-border">
                            <input type="checkbox"
                                   name="murid_binaan_ids[]"
                                   value="{{ $m->id }}"
                                   {{ in_array($m->id, old('murid_binaan_ids', $muridBinaanTerpilih ?? [])) ? 'checked' : '' }}
                                   class="rounded border-surface-border text-ink-900 focus:ring-ink-900">
                            <div class="flex-1 min-w-0">
                                <span class="font-bold text-ink-900">{{ $m->nama_lengkap }}</span>
                                <span class="text-[11px] text-muted-500 font-mono">({{ $m->nomor_induk ?? $m->nomor_register }})</span>
                            </div>
                            <span class="text-[10px] px-1.5 py-0.5 rounded bg-surface-muted text-muted-600 font-medium">
                                {{ $m->program_pendidikan }} (Kelas {{ $m->tingkat_kelas }})
                            </span>
                        </label>
                    @empty
                        <p class="text-xs text-muted-500 italic p-2">Belum ada data murid terdaftar di sistem.</p>
                    @endforelse
                </div>
            </div>

            {{-- Foto Profil --}}
            <div>
                @include('komponen.ui.drag-drop-upload', [
                    'name' => 'foto',
                    'label' => 'Foto Profil (Opsional)',
                    'accept' => 'image/png,image/jpeg,image/jpg,image/webp',
                    'aspectRatio' => '1:1',
                    'hint' => 'Rasio 1:1 (Kotak). Format: JPG, PNG, WebP (Maks. 2MB)',
                    'default' => ($isEdit && $pengguna->foto_url) ? $pengguna->foto_url : null,
                    'height' => 'h-32'
                ])
                @error('foto')
                    <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-2 pt-6 border-t border-surface-border">
                <x-komponen.ui.tombol tautan="{{ route('admin.pengguna.index') }}" varian="secondary" ukuran="sm" ikon="arrow-left" kelas="w-full sm:w-auto">
                    Batal
                </x-komponen.ui.tombol>
                <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" kelas="w-full sm:w-auto">
                    {{ $isEdit ? 'Perbarui Pengguna' : 'Simpan Pengguna' }}
                </x-komponen.ui.tombol>
            </div>
        </form>
    </div>
@endsection
