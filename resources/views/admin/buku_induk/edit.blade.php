@extends('layouts.admin')

@section('judul_halaman', 'Edit Buku Induk — ' . $siswa->nama_lengkap)

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-ink-900 transition-colors">Admin</a>
        <span>/</span>
        <a href="{{ route('admin.buku_induk.index') }}" class="hover:text-ink-900 transition-colors">Buku Induk</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">Edit</span>
    </nav>
@endsection

@section('konten')
    <div class="max-w-5xl mx-auto" x-data="{ tab: 'diri' }">
        {{-- Header Halaman --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-serif italic text-ink-900 tracking-tight">
                    Edit Buku Induk
                </h1>
                <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
                    Ubah rincian data register abadi {{ $siswa->nama_lengkap }} ({{ $siswa->nomor_register }}).
                </p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.buku_induk.tampil', $siswa->id) }}"
                   class="inline-flex items-center justify-center gap-2 px-3.5 py-2 bg-white hover:bg-surface-muted border border-surface-border rounded-lg text-xs font-semibold uppercase tracking-wider text-muted-600 hover:text-ink-900 transition-all duration-200">
                    ← Detail Siswa
                </a>
            </div>
        </div>

        {{-- Form Edit --}}
        <form method="POST" action="{{ route('admin.buku_induk.update', $siswa->id) }}" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('PUT')

            {{-- Tab Navigation --}}
            <div class="flex flex-wrap border-b border-surface-border gap-2 mb-6">
                <button type="button" @click="tab = 'diri'" :class="tab === 'diri' ? 'border-ink-900 text-ink-900' : 'border-transparent text-muted-600 hover:text-ink-900'"
                        class="px-4 py-2 text-xs font-bold uppercase tracking-wider border-b-2 transition-all">
                    A-B. Diri & Tinggal
                </button>
                <button type="button" @click="tab = 'kesehatan'" :class="tab === 'kesehatan' ? 'border-ink-900 text-ink-900' : 'border-transparent text-muted-600 hover:text-ink-900'"
                        class="px-4 py-2 text-xs font-bold uppercase tracking-wider border-b-2 transition-all">
                    C-D. Sehat & Didik
                </button>
                <button type="button" @click="tab = 'keluarga'" :class="tab === 'keluarga' ? 'border-ink-900 text-ink-900' : 'border-transparent text-muted-600 hover:text-ink-900'"
                        class="px-4 py-2 text-xs font-bold uppercase tracking-wider border-b-2 transition-all">
                    E-G. Orang Tua & Wali
                </button>
                <button type="button" @click="tab = 'kegemaran'" :class="tab === 'kegemaran' ? 'border-ink-900 text-ink-900' : 'border-transparent text-muted-600 hover:text-ink-900'"
                        class="px-4 py-2 text-xs font-bold uppercase tracking-wider border-b-2 transition-all">
                    H-J. Hobi & Rencana
                </button>
                <button type="button" @click="tab = 'prestasi'" :class="tab === 'prestasi' ? 'border-ink-900 text-ink-900' : 'border-transparent text-muted-600 hover:text-ink-900'"
                        class="px-4 py-2 text-xs font-bold uppercase tracking-wider border-b-2 transition-all">
                    K-L. Prestasi & Lain
                </button>
            </div>

            {{-- TAB 1: IDENTITAS & TINGGAL (A-B) --}}
            <div x-show="tab === 'diri'" class="bg-white rounded-xl border border-surface-border p-6 space-y-6">
                <div>
                    <h3 class="text-sm font-bold text-ink-900 uppercase tracking-wider border-b border-surface-border pb-2 mb-4">A. Keterangan Tentang Diri Siswa</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Nama Lengkap*</label>
                            <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $siswa->nama_lengkap) }}" required class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Nama Panggilan</label>
                            <input type="text" name="nama_panggilan" value="{{ old('nama_panggilan', $siswa->nama_panggilan) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Jenis Kelamin*</label>
                            <select name="jenis_kelamin" required class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                                <option value="L" {{ $siswa->jenis_kelamin == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ $siswa->jenis_kelamin == 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Tempat Lahir*</label>
                            <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $siswa->tempat_lahir) }}" required class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Tanggal Lahir*</label>
                            <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $siswa->tanggal_lahir ? $siswa->tanggal_lahir->toDateString() : '') }}" required class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Agama</label>
                            <input type="text" name="agama" value="{{ old('agama', $siswa->agama) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Kewarganegaraan</label>
                            <input type="text" name="kewarganegaraan" value="{{ old('kewarganegaraan', $siswa->kewarganegaraan) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Anak Keberapa</label>
                            <input type="number" name="anak_keberapa" value="{{ old('anak_keberapa', $siswa->anak_keberapa) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Jumlah Saudara Kandung</label>
                            <input type="number" name="jumlah_saudara_kandung" value="{{ old('jumlah_saudara_kandung', $siswa->jumlah_saudara_kandung) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Jumlah Saudara Tiri</label>
                            <input type="number" name="jumlah_saudara_tiri" value="{{ old('jumlah_saudara_tiri', $siswa->jumlah_saudara_tiri) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Jumlah Saudara Angkat</label>
                            <input type="number" name="jumlah_saudara_angkat" value="{{ old('jumlah_saudara_angkat', $siswa->jumlah_saudara_angkat) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Anak Yatim / Yatim Piatu</label>
                            <select name="status_yatim" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                                <option value="" {{ $siswa->status_yatim == '' ? 'selected' : '' }}>Bukan Anak Yatim</option>
                                <option value="Yatim" {{ $siswa->status_yatim == 'Yatim' ? 'selected' : '' }}>Anak Yatim</option>
                                <option value="Piatu" {{ $siswa->status_yatim == 'Piatu' ? 'selected' : '' }}>Anak Piatu</option>
                                <option value="Yatim Piatu" {{ $siswa->status_yatim == 'Yatim Piatu' ? 'selected' : '' }}>Yatim Piatu</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Bahasa Sehari-hari Di Rumah</label>
                            <input type="text" name="bahasa_harian" value="{{ old('bahasa_harian', $siswa->bahasa_harian) }}" placeholder="Contoh: Bahasa Indonesia / Jawa / Sunda" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Pasfoto Resmi Murid (JPEG/PNG/WebP, Max 2MB)</label>
                            <div class="flex items-center gap-3">
                                @if($siswa->pasfoto_url)
                                    <img src="{{ asset('storage/' . $siswa->pasfoto_url) }}" alt="Pasfoto" class="w-10 h-10 object-cover rounded-lg border border-surface-border flex-shrink-0">
                                @endif
                                <input type="file" name="pasfoto" accept="image/*"
                                       class="w-full px-3 py-1 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none file:mr-2 file:py-0.5 file:px-2 file:rounded file:border-0 file:text-[10px] file:font-semibold file:bg-ink-900 file:text-white hover:file:bg-black">
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-sm font-bold text-ink-900 uppercase tracking-wider border-b border-surface-border pb-2 mb-4">B. Keterangan Tempat Tinggal</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Alamat Rumah Lengkap</label>
                            <textarea name="alamat_lengkap" rows="3" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none resize-none">{{ old('alamat_lengkap', $siswa->alamat_lengkap) }}</textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Nomor Telepon / WhatsApp*</label>
                            <input type="text" name="nomor_wa" value="{{ old('nomor_wa', $siswa->nomor_wa) }}" required class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Email</label>
                            <input type="email" name="email" value="{{ old('email', $siswa->email) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Tinggal / Kost</label>
                            <input type="text" name="tinggal_dengan" value="{{ old('tinggal_dengan', $siswa->tinggal_dengan) }}" placeholder="Contoh: Tinggal dengan Orang Tua / Kost / Asrama" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Jarak Tempat Tinggal ke Sekolah</label>
                            <input type="text" name="jarak_sekolah" value="{{ old('jarak_sekolah', $siswa->jarak_sekolah) }}" placeholder="Contoh: 2 KM" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                    </div>
                </div>
            </div>

            {{-- TAB 2: KESEHATAN & PENDIDIKAN (C-D) --}}
            <div x-show="tab === 'kesehatan'" class="bg-white rounded-xl border border-surface-border p-6 space-y-6">
                <div>
                    <h3 class="text-sm font-bold text-ink-900 uppercase tracking-wider border-b border-surface-border pb-2 mb-4">C. Keterangan Kesehatan</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Golongan Darah</label>
                            <input type="text" name="golongan_darah" value="{{ old('golongan_darah', $siswa->golongan_darah) }}" placeholder="A / B / AB / O" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Tinggi & Berat Badan</label>
                            <div class="flex items-center gap-2">
                                <input type="number" name="tinggi_badan" value="{{ old('tinggi_badan', $siswa->tinggi_badan) }}" placeholder="Tinggi (cm)" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                                <input type="number" name="berat_badan" value="{{ old('berat_badan', $siswa->berat_badan) }}" placeholder="Berat (kg)" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                            </div>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Penyakit Yang Pernah Diderita</label>
                            <textarea name="penyakit_diderita" rows="2" placeholder="Contoh: TBC, Cacar, Malaria, atau kosongkan jika tidak ada" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none resize-none">{{ old('penyakit_diderita', $siswa->penyakit_diderita) }}</textarea>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Kelainan Jasmani</label>
                            <input type="text" name="kelainan_jasmani" value="{{ old('kelainan_jasmani', $siswa->kelainan_jasmani) }}" placeholder="Tulis kelainan fisik jika ada" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-sm font-bold text-ink-900 uppercase tracking-wider border-b border-surface-border pb-2 mb-4">D. Keterangan Pendidikan</h3>
                    <div class="space-y-4">
                        <div class="bg-surface-base p-4 rounded-lg border border-surface-border">
                            <h4 class="text-xs font-bold text-ink-900 uppercase mb-3">1. Pendidikan Sebelumnya</h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[10px] font-semibold text-muted-600 mb-1">Lulusan Dari</label>
                                    <input type="text" name="pendidikan_sebelumnya_lulusan" value="{{ old('pendidikan_sebelumnya_lulusan', $siswa->pendidikan_sebelumnya_lulusan) }}" placeholder="Contoh: SMP Pintar" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-semibold text-muted-600 mb-1">Tanggal STTB / Ijazah</label>
                                    <input type="date" name="pendidikan_sebelumnya_tanggal_sttb" value="{{ old('pendidikan_sebelumnya_tanggal_sttb', $siswa->pendidikan_sebelumnya_tanggal_sttb ? $siswa->pendidikan_sebelumnya_tanggal_sttb->toDateString() : '') }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-semibold text-muted-600 mb-1">Nomor STTB / Ijazah</label>
                                    <input type="text" name="pendidikan_sebelumnya_nomor_sttb" value="{{ old('pendidikan_sebelumnya_nomor_sttb', $siswa->pendidikan_sebelumnya_nomor_sttb) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-semibold text-muted-600 mb-1">Lama Belajar</label>
                                    <input type="text" name="pendidikan_sebelumnya_lama_belajar" value="{{ old('pendidikan_sebelumnya_lama_belajar', $siswa->pendidikan_sebelumnya_lama_belajar) }}" placeholder="Contoh: 3 Tahun" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none">
                                </div>
                            </div>
                        </div>

                        <div class="bg-surface-base p-4 rounded-lg border border-surface-border">
                            <h4 class="text-xs font-bold text-ink-900 uppercase mb-3">2. Pindahan (Bila Siswa Pindahan)</h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[10px] font-semibold text-muted-600 mb-1">Dari Sekolah Asal</label>
                                    <input type="text" name="pindahan_dari_sekolah" value="{{ old('pindahan_dari_sekolah', $siswa->pindahan_dari_sekolah) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-semibold text-muted-600 mb-1">Alasan Pindah</label>
                                    <input type="text" name="pindahan_alasan" value="{{ old('pindahan_alasan', $siswa->pindahan_alasan) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none">
                                </div>
                            </div>
                        </div>

                        <div class="bg-surface-base p-4 rounded-lg border border-surface-border">
                            <h4 class="text-xs font-bold text-ink-900 uppercase mb-3">3. Diterima Di Sekolah Ini</h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[10px] font-semibold text-muted-600 mb-1">Program Pendidikan*</label>
                                    <select name="program_pendidikan" required class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none">
                                        @foreach($paketList as $paket)
                                            <option value="{{ $paket->judul }}" {{ $siswa->program_pendidikan == $paket->judul ? 'selected' : '' }}>
                                                {{ $paket->judul }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-semibold text-muted-600 mb-1">Tingkat Kelas Penempatan*</label>
                                    <input type="text" name="tingkat_kelas" value="{{ old('tingkat_kelas', $siswa->tingkat_kelas) }}" required class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-semibold text-muted-600 mb-1">Diterima di Tingkat</label>
                                    <input type="text" name="diterima_di_tingkat" value="{{ old('diterima_di_tingkat', $siswa->diterima_di_tingkat) }}" placeholder="Contoh: Kelas X" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-semibold text-muted-600 mb-1">Diterima di Kelompok / Rombel</label>
                                    <input type="text" name="diterima_di_kelompok" value="{{ old('diterima_di_kelompok', $siswa->diterima_di_kelompok) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-semibold text-muted-600 mb-1">Jurusan</label>
                                    <input type="text" name="diterima_di_jurusan" value="{{ old('diterima_di_jurusan', $siswa->diterima_di_jurusan) }}" placeholder="Umum / IPS / IPA" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-semibold text-muted-600 mb-1">Tanggal Diterima</label>
                                    <input type="date" name="diterima_di_tanggal" value="{{ old('diterima_di_tanggal', $siswa->diterima_di_tanggal ? $siswa->diterima_di_tanggal->toDateString() : '') }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TAB 3: DATA ORANG TUA / AYAH, IBU, WALI (E-G) --}}
            <div x-show="tab === 'keluarga'" class="bg-white rounded-xl border border-surface-border p-6 space-y-6">
                {{-- Ayah Kandung --}}
                <div class="border-b border-surface-border pb-6">
                    <h3 class="text-sm font-bold text-ink-900 uppercase tracking-wider mb-4">E. Keterangan Tentang Ayah Kandung</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Nama Ayah</label>
                            <input type="text" name="nama_ayah" value="{{ old('nama_ayah', $siswa->nama_ayah) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Tempat & Tanggal Lahir</label>
                            <div class="flex items-center gap-2">
                                <input type="text" name="tempat_lahir_ayah" value="{{ old('tempat_lahir_ayah', $siswa->tempat_lahir_ayah) }}" placeholder="Tempat" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                                <input type="date" name="tanggal_lahir_ayah" value="{{ old('tanggal_lahir_ayah', $siswa->tanggal_lahir_ayah ? $siswa->tanggal_lahir_ayah->toDateString() : '') }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Agama</label>
                            <input type="text" name="agama_ayah" value="{{ old('agama_ayah', $siswa->agama_ayah) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Kewarganegaraan</label>
                            <input type="text" name="kewarganegaraan_ayah" value="{{ old('kewarganegaraan_ayah', $siswa->kewarganegaraan_ayah) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Pendidikan Terakhir</label>
                            <input type="text" name="pendidikan_ayah" value="{{ old('pendidikan_ayah', $siswa->pendidikan_ayah) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Pekerjaan</label>
                            <input type="text" name="pekerjaan_ayah" value="{{ old('pekerjaan_ayah', $siswa->pekerjaan_ayah) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Penghasilan per Bulan</label>
                            <input type="text" name="penghasilan_ayah" value="{{ old('penghasilan_ayah', $siswa->penghasilan_ayah) }}" placeholder="Contoh: Rp 3.000.000" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Nomor Telepon Ayah</label>
                            <input type="text" name="telepon_ayah" value="{{ old('telepon_ayah', $siswa->telepon_ayah) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Alamat Rumah Ayah</label>
                            <textarea name="alamat_ayah" rows="2" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none resize-none">{{ old('alamat_ayah', $siswa->alamat_ayah) }}</textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Status Keberadaan</label>
                            <input type="text" name="status_hidup_ayah" value="{{ old('status_hidup_ayah', $siswa->status_hidup_ayah) }}" placeholder="Masih Hidup / Meninggal Dunia Tahun..." class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                    </div>
                </div>

                {{-- Ibu Kandung --}}
                <div class="border-b border-surface-border pb-6">
                    <h3 class="text-sm font-bold text-ink-900 uppercase tracking-wider mb-4">F. Keterangan Tentang Ibu Kandung</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Nama Ibu</label>
                            <input type="text" name="nama_ibu" value="{{ old('nama_ibu', $siswa->nama_ibu) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Tempat & Tanggal Lahir</label>
                            <div class="flex items-center gap-2">
                                <input type="text" name="tempat_lahir_ibu" value="{{ old('tempat_lahir_ibu', $siswa->tempat_lahir_ibu) }}" placeholder="Tempat" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                                <input type="date" name="tanggal_lahir_ibu" value="{{ old('tanggal_lahir_ibu', $siswa->tanggal_lahir_ibu ? $siswa->tanggal_lahir_ibu->toDateString() : '') }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Agama</label>
                            <input type="text" name="agama_ibu" value="{{ old('agama_ibu', $siswa->agama_ibu) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Kewarganegaraan</label>
                            <input type="text" name="kewarganegaraan_ibu" value="{{ old('kewarganegaraan_ibu', $siswa->kewarganegaraan_ibu) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Pendidikan Terakhir</label>
                            <input type="text" name="pendidikan_ibu" value="{{ old('pendidikan_ibu', $siswa->pendidikan_ibu) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Pekerjaan</label>
                            <input type="text" name="pekerjaan_ibu" value="{{ old('pekerjaan_ibu', $siswa->pekerjaan_ibu) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Penghasilan per Bulan</label>
                            <input type="text" name="penghasilan_ibu" value="{{ old('penghasilan_ibu', $siswa->penghasilan_ibu) }}" placeholder="Contoh: Rp 3.000.000" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Nomor Telepon Ibu</label>
                            <input type="text" name="telepon_ibu" value="{{ old('telepon_ibu', $siswa->telepon_ibu) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Alamat Rumah Ibu</label>
                            <textarea name="alamat_ibu" rows="2" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none resize-none">{{ old('alamat_ibu', $siswa->alamat_ibu) }}</textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Status Keberadaan</label>
                            <input type="text" name="status_hidup_ibu" value="{{ old('status_hidup_ibu', $siswa->status_hidup_ibu) }}" placeholder="Masih Hidup / Meninggal Dunia Tahun..." class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                    </div>
                </div>

                {{-- Wali Siswa --}}
                <div>
                    <h3 class="text-sm font-bold text-ink-900 uppercase tracking-wider mb-4">G. Keterangan Tentang Wali</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Nama Wali</label>
                            <input type="text" name="nama_wali" value="{{ old('nama_wali', $siswa->nama_wali) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Tempat & Tanggal Lahir</label>
                            <div class="flex items-center gap-2">
                                <input type="text" name="tempat_lahir_wali" value="{{ old('tempat_lahir_wali', $siswa->tempat_lahir_wali) }}" placeholder="Tempat" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                                <input type="date" name="tanggal_lahir_wali" value="{{ old('tanggal_lahir_wali', $siswa->tanggal_lahir_wali ? $siswa->tanggal_lahir_wali->toDateString() : '') }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Agama</label>
                            <input type="text" name="agama_wali" value="{{ old('agama_wali', $siswa->agama_wali) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Kewarganegaraan</label>
                            <input type="text" name="kewarganegaraan_wali" value="{{ old('kewarganegaraan_wali', $siswa->kewarganegaraan_wali) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Pendidikan Terakhir</label>
                            <input type="text" name="pendidikan_wali" value="{{ old('pendidikan_wali', $siswa->pendidikan_wali) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Pekerjaan</label>
                            <input type="text" name="pekerjaan_wali" value="{{ old('pekerjaan_wali', $siswa->pekerjaan_wali) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Penghasilan per Bulan</label>
                            <input type="text" name="penghasilan_wali" value="{{ old('penghasilan_wali', $siswa->penghasilan_wali) }}" placeholder="Contoh: Rp 3.000.000" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Nomor Telepon Wali</label>
                            <input type="text" name="telepon_wali" value="{{ old('telepon_wali', $siswa->telepon_wali) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Alamat Rumah Wali</label>
                            <textarea name="alamat_wali" rows="2" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none resize-none">{{ old('alamat_wali', $siswa->alamat_wali) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TAB 4: HOBI, PERKEMBANGAN & SELESAI PENDIDIKAN (H-J) --}}
            <div x-show="tab === 'kegemaran'" class="bg-white rounded-xl border border-surface-border p-6 space-y-6">
                <div>
                    <h3 class="text-sm font-bold text-ink-900 uppercase tracking-wider border-b border-surface-border pb-2 mb-4">H. Kegemaran Siswa</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Kesenian</label>
                            <input type="text" name="hobi_kesenian" value="{{ old('hobi_kesenian', $siswa->hobi_kesenian) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Olah Raga</label>
                            <input type="text" name="hobi_olahraga" value="{{ old('hobi_olahraga', $siswa->hobi_olahraga) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Kemasyarakatan / Organisasi</label>
                            <input type="text" name="hobi_organisasi" value="{{ old('hobi_organisasi', $siswa->hobi_organisasi) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Kegemaran Lain-lain</label>
                            <input type="text" name="hobi_lainnya" value="{{ old('hobi_lainnya', $siswa->hobi_lainnya) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-sm font-bold text-ink-900 uppercase tracking-wider border-b border-surface-border pb-2 mb-4">I. Keterangan Perkembangan Siswa</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Menerima Beasiswa</label>
                            <textarea name="perkembangan_beasiswa" rows="2" placeholder="Contoh: Tahun 2025/Paket C dari Kemdikbud" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none resize-none">{{ old('perkembangan_beasiswa', $siswa->perkembangan_beasiswa) }}</textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Tanggal Meninggalkan Sekolah</label>
                            <input type="date" name="meninggalkan_sekolah_tanggal" value="{{ old('meninggalkan_sekolah_tanggal', $siswa->meninggalkan_sekolah_tanggal ? $siswa->meninggalkan_sekolah_tanggal->toDateString() : '') }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Alasan Meninggalkan Sekolah</label>
                            <input type="text" name="meninggalkan_sekolah_alasan" value="{{ old('meninggalkan_sekolah_alasan', $siswa->meninggalkan_sekolah_alasan) }}" placeholder="Lulus / Pindah Sekolah / Mengundurkan Diri" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Akhir Pendidikan (Tamat Belajar)</label>
                            <input type="text" name="akhir_pendidikan_tamat" value="{{ old('akhir_pendidikan_tamat', $siswa->akhir_pendidikan_tamat) }}" placeholder="Tamat Belajar / Lulus Tanggal..." class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">STTB Nomor</label>
                            <input type="text" name="akhir_pendidikan_nomor_sttb" value="{{ old('akhir_pendidikan_nomor_sttb', $siswa->akhir_pendidikan_nomor_sttb) }}" placeholder="Nomor Ijazah Kelulusan" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-sm font-bold text-ink-900 uppercase tracking-wider border-b border-surface-border pb-2 mb-4">J. Keterangan Setelah Selesai Pendidikan</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Melanjutkan Di</label>
                            <input type="text" name="selesai_melanjutkan_di" value="{{ old('selesai_melanjutkan_di', $siswa->selesai_melanjutkan_di) }}" placeholder="Nama Perguruan Tinggi / Lembaga Kursus Lanjutan" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Bekerja Mulai Tanggal</label>
                            <input type="date" name="selesai_bekerja_tanggal" value="{{ old('selesai_bekerja_tanggal', $siswa->selesai_bekerja_tanggal ? $siswa->selesai_bekerja_tanggal->toDateString() : '') }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Nama Perusahaan / Lembaga</label>
                            <input type="text" name="selesai_bekerja_perusahaan" value="{{ old('selesai_bekerja_perusahaan', $siswa->selesai_bekerja_perusahaan) }}" placeholder="Tempat Bekerja" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Penghasilan Bekerja</label>
                            <input type="text" name="selesai_bekerja_penghasilan" value="{{ old('selesai_bekerja_penghasilan', $siswa->selesai_bekerja_penghasilan) }}" placeholder="Rata-rata penghasilan per bulan" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                    </div>
                </div>
            </div>

            {{-- TAB 5: PRESTASI & LAIN-LAIN (K-L) --}}
            <div x-show="tab === 'prestasi'" class="bg-white rounded-xl border border-surface-border p-6 space-y-6">
                <div>
                    <div class="flex items-center justify-between border-b border-surface-border pb-2 mb-4">
                        <h3 class="text-sm font-bold text-ink-900 uppercase tracking-wider">K. Catatan Prestasi</h3>
                        <button type="button" onclick="tambahBarisPrestasi()" class="text-xs font-bold text-emerald-600 hover:text-emerald-700">
                            + Tambah Baris
                        </button>
                    </div>

                    <div id="wrapper-prestasi" class="space-y-3">
                        @if($siswa->catatan_prestasi && is_array($siswa->catatan_prestasi))
                            @foreach($siswa->catatan_prestasi as $idx => $pres)
                                <div class="flex items-center gap-3 baris-prestasi border border-surface-border p-3 rounded-lg bg-surface-base">
                                    <div class="flex-1 grid grid-cols-1 sm:grid-cols-3 gap-2">
                                        <input type="text" name="prestasi_nama[]" value="{{ $pres['nama'] ?? '' }}" placeholder="Nama Prestasi" class="w-full px-2.5 py-1.5 text-xs border border-surface-border rounded-md focus:outline-none">
                                        <input type="text" name="prestasi_tahun[]" value="{{ $pres['tahun'] ?? '' }}" placeholder="Tahun Dicapai" class="w-full px-2.5 py-1.5 text-xs border border-surface-border rounded-md focus:outline-none">
                                        <input type="text" name="prestasi_keterangan[]" value="{{ $pres['keterangan'] ?? '' }}" placeholder="Tingkat / Keterangan" class="w-full px-2.5 py-1.5 text-xs border border-surface-border rounded-md focus:outline-none">
                                    </div>
                                    <button type="button" onclick="hapusBarisPrestasi(this)" class="text-rose-500 hover:text-rose-700 text-sm font-bold px-2">✕</button>
                                </div>
                            @endforeach
                        @else
                            <div class="flex items-center gap-3 baris-prestasi border border-surface-border p-3 rounded-lg bg-surface-base">
                                <div class="flex-1 grid grid-cols-1 sm:grid-cols-3 gap-2">
                                    <input type="text" name="prestasi_nama[]" placeholder="Nama Prestasi" class="w-full px-2.5 py-1.5 text-xs border border-surface-border rounded-md focus:outline-none">
                                    <input type="text" name="prestasi_tahun[]" placeholder="Tahun Dicapai" class="w-full px-2.5 py-1.5 text-xs border border-surface-border rounded-md focus:outline-none">
                                    <input type="text" name="prestasi_keterangan[]" placeholder="Tingkat / Keterangan" class="w-full px-2.5 py-1.5 text-xs border border-surface-border rounded-md focus:outline-none">
                                </div>
                                <button type="button" onclick="hapusBarisPrestasi(this)" class="text-rose-500 hover:text-rose-700 text-sm font-bold px-2">✕</button>
                            </div>
                        @endif
                    </div>
                </div>

                <div>
                    <h3 class="text-sm font-bold text-ink-900 uppercase tracking-wider border-b border-surface-border pb-2 mb-4">L. Lain-lain</h3>
                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Catatan Lain-lain</label>
                            <textarea name="lain_lain" rows="4" placeholder="Keterangan lain yang dirasa perlu..." class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none resize-none">{{ old('lain_lain', $siswa->lain_lain) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Submit --}}
            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.buku_induk.tampil', $siswa->id) }}" class="px-4 py-2 border border-surface-border rounded-lg text-xs font-bold uppercase tracking-wider text-muted-600 hover:bg-surface-muted transition-colors">
                    Batalkan
                </a>
                <button type="submit" class="px-6 py-2 bg-ink-900 hover:bg-ink-800 text-white rounded-lg text-xs font-semibold uppercase tracking-wider transition-colors shadow-2xs">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    @push('scripts')
        <script>
            function tambahBarisPrestasi() {
                const wrapper = document.getElementById('wrapper-prestasi');
                const row = document.createElement('div');
                row.className = 'flex items-center gap-3 baris-prestasi border border-surface-border p-3 rounded-lg bg-surface-base';
                row.innerHTML = `
                    <div class="flex-1 grid grid-cols-1 sm:grid-cols-3 gap-2">
                        <input type="text" name="prestasi_nama[]" placeholder="Nama Prestasi" class="w-full px-2.5 py-1.5 text-xs border border-surface-border rounded-md focus:outline-none">
                        <input type="text" name="prestasi_tahun[]" placeholder="Tahun Dicapai" class="w-full px-2.5 py-1.5 text-xs border border-surface-border rounded-md focus:outline-none">
                        <input type="text" name="prestasi_keterangan[]" placeholder="Tingkat / Keterangan" class="w-full px-2.5 py-1.5 text-xs border border-surface-border rounded-md focus:outline-none">
                    </div>
                    <button type="button" onclick="hapusBarisPrestasi(this)" class="text-rose-500 hover:text-rose-700 text-sm font-bold px-2">✕</button>
                `;
                wrapper.appendChild(row);
            }

            function hapusBarisPrestasi(button) {
                const row = button.closest('.baris-prestasi');
                row.remove();
            }

            (function() {
                // Load Cropper.css and Cropper.js dynamically
                const cropperCss = "https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css";
                const cropperJs = "https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js";
                
                const link = document.createElement('link');
                link.rel = 'stylesheet';
                link.href = cropperCss;
                document.head.appendChild(link);
                
                const script = document.createElement('script');
                script.src = cropperJs;
                script.onload = () => {
                    initPasfotoCropper();
                };
                document.head.appendChild(script);
                
                // Append Cropper HTML Modal to body
                const modalHtml = `
                <div id="cropper-modal" class="fixed inset-0 z-[999] hidden flex items-center justify-center bg-black/60 backdrop-blur-xs p-4">
                    <div class="bg-white rounded-2xl max-w-md w-full overflow-hidden shadow-2xl flex flex-col">
                        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                            <h3 class="font-bold text-sm text-slate-800 uppercase tracking-wider">Potong Pasfoto (Rasio 3:4)</h3>
                            <button type="button" id="crop-close-btn" class="text-slate-400 hover:text-slate-600 text-lg">&times;</button>
                        </div>
                        <div class="p-6 flex-1 flex flex-col items-center justify-center bg-slate-50 min-h-[300px] max-h-[400px]">
                            <div class="w-full h-full max-h-[300px] overflow-hidden flex items-center justify-center">
                                <img id="cropper-image" src="" class="max-w-full max-h-full block">
                            </div>
                        </div>
                        <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-between gap-4">
                            <div class="flex gap-2">
                                <button type="button" id="crop-rotate-left" class="p-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-semibold">🔄 Putar</button>
                                <button type="button" id="crop-rotate-right" class="p-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-semibold">🔄 Putar</button>
                            </div>
                            <div class="flex gap-2">
                                <button type="button" id="crop-cancel-btn" class="px-4 py-2 border border-slate-200 text-slate-500 hover:bg-slate-50 rounded-lg text-xs font-semibold uppercase tracking-wider">Batal</button>
                                <button type="button" id="crop-apply-btn" class="px-4 py-2 bg-ink-900 hover:bg-black text-white rounded-lg text-xs font-semibold uppercase tracking-wider">Terapkan</button>
                            </div>
                        </div>
                    </div>
                </div>`;
                
                const div = document.createElement('div');
                div.innerHTML = modalHtml;
                document.body.appendChild(div.firstElementChild);
                
                let cropperInstance = null;
                let currentFileInput = null;
                let currentFile = null;
                
                function initPasfotoCropper() {
                    const fileInput = document.querySelector('input[name="pasfoto"]');
                    if (!fileInput) return;
                    
                    fileInput.addEventListener('change', function(e) {
                        if (e.target.files && e.target.files[0]) {
                            currentFileInput = e.target;
                            currentFile = e.target.files[0];
                            
                            const reader = new FileReader();
                            reader.onload = function(event) {
                                const modal = document.getElementById('cropper-modal');
                                const img = document.getElementById('cropper-image');
                                img.src = event.target.result;
                                modal.classList.remove('hidden');
                                
                                if (cropperInstance) {
                                    cropperInstance.destroy();
                                }
                                
                                cropperInstance = new Cropper(img, {
                                    aspectRatio: 3 / 4,
                                    viewMode: 1,
                                    dragMode: 'move',
                                    autoCropArea: 0.9,
                                    restore: false,
                                    guides: true,
                                    center: true,
                                    highlight: false,
                                    cropBoxMovable: true,
                                    cropBoxResizable: true,
                                    toggleDragModeOnDblclick: false,
                                });
                            };
                            reader.readAsDataURL(currentFile);
                        }
                    });
                    
                    // Modal actions
                    const closeBtn = document.getElementById('crop-close-btn');
                    const cancelBtn = document.getElementById('crop-cancel-btn');
                    const closeAction = () => {
                        document.getElementById('cropper-modal').classList.add('hidden');
                        if (cropperInstance) {
                            cropperInstance.destroy();
                            cropperInstance = null;
                        }
                        if (currentFileInput) currentFileInput.value = "";
                    };
                    if (closeBtn) closeBtn.addEventListener('click', closeAction);
                    if (cancelBtn) cancelBtn.addEventListener('click', closeAction);
                    
                    // Rotate
                    const rotLeft = document.getElementById('crop-rotate-left');
                    const rotRight = document.getElementById('crop-rotate-right');
                    if (rotLeft) rotLeft.addEventListener('click', () => cropperInstance && cropperInstance.rotate(-90));
                    if (rotRight) rotRight.addEventListener('click', () => cropperInstance && cropperInstance.rotate(90));
                    
                    // Apply
                    const applyBtn = document.getElementById('crop-apply-btn');
                    if (applyBtn) {
                        applyBtn.addEventListener('click', () => {
                            if (cropperInstance && currentFileInput) {
                                cropperInstance.getCroppedCanvas({
                                    width: 300,
                                    height: 400
                                }).toBlob((blob) => {
                                    const croppedFile = new File([blob], currentFile.name, {
                                        type: 'image/jpeg',
                                        lastModified: Date.now()
                                    });
                                    
                                    const dataTransfer = new DataTransfer();
                                    dataTransfer.items.add(croppedFile);
                                    currentFileInput.files = dataTransfer.files;
                                    
                                    // Update preview image
                                    const parent = currentFileInput.parentNode;
                                    if (parent) {
                                        const imgNode = parent.querySelector('img');
                                        if (imgNode) {
                                            imgNode.src = URL.createObjectURL(blob);
                                        }
                                    }
                                    
                                    document.getElementById('cropper-modal').classList.add('hidden');
                                    cropperInstance.destroy();
                                    cropperInstance = null;
                                }, 'image/jpeg', 0.9);
                            }
                        });
                    }
                }
            })();
        </script>
    @endpush
@endsection
