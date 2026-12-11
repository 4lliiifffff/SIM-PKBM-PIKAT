@extends('layouts.admin')

@section('judul_halaman', 'Pendaftaran Anak Baru')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('orangtua.dashboard') }}" class="hover:text-ink-900 transition-colors">Dashboard</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">Pendaftaran Anak</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="mb-8">
        <h1 class="text-3xl sm:text-4xl font-serif italic text-ink-900 tracking-tight">
            Pendaftaran Anak Baru
        </h1>
        <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
            Daftarkan putra/putri Anda dan pantau status penerimaan murid baru secara berkala.
        </p>
    </div>



    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        {{-- Form Pendaftaran Anak Baru --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl border border-surface-border p-6 shadow-xs">
                <h3 class="font-bold text-ink-900 text-base mb-4 border-b border-surface-border pb-3">Formulir Pendaftaran</h3>
                
                @if(isset($errors) && $errors instanceof \Illuminate\Support\ViewErrorBag && $errors->any())
                    <div class="mb-4 p-3 bg-rose-50 border border-rose-200 rounded-xl text-xs text-rose-800 space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <p class="font-bold">- {{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('orangtua.pendaftaran.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-muted-600 mb-1.5">Nama Lengkap Anak</label>
                        <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required placeholder="Nama Lengkap Anak"
                               class="w-full px-3 py-2.5 border border-surface-border rounded-xl text-xs text-ink-900 focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none font-medium">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-muted-600 mb-1.5">NIK Anak (16 Digit)</label>
                            <input type="text" name="nik" value="{{ old('nik') }}" maxlength="16" inputmode="numeric" placeholder="Opsional 16 digit"
                                   class="w-full px-3 py-2.5 border border-surface-border rounded-xl text-xs font-mono text-ink-900 focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none font-medium">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-muted-600 mb-1.5">NISN Anak (10 Digit)</label>
                            <input type="text" name="nisn" value="{{ old('nisn') }}" maxlength="10" inputmode="numeric" placeholder="Opsional 10 digit"
                                   class="w-full px-3 py-2.5 border border-surface-border rounded-xl text-xs font-mono text-ink-900 focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none font-medium">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-muted-600 mb-1.5">Jenis Kelamin</label>
                            <x-komponen.ui.dropdown-searchable
                                name="jenis_kelamin"
                                id="ortu_jenis_kelamin"
                                placeholder="Pilih..."
                                :opsi="['L' => 'Laki-laki', 'P' => 'Perempuan']"
                                :value="old('jenis_kelamin')"
                                ukuran="sm"
                                clearable="true"
                            />
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-muted-600 mb-1.5">Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir') }}" placeholder="Kota / Kabupaten"
                                   class="w-full px-3 py-2.5 border border-surface-border rounded-xl text-xs text-ink-900 focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none font-medium">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-muted-600 mb-1.5">WhatsApp Anak</label>
                            <input type="text" name="nomor_wa" value="{{ old('nomor_wa') }}" required placeholder="Contoh: 081234..."
                                   class="w-full px-3 py-2.5 border border-surface-border rounded-xl text-xs text-ink-900 focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none font-medium">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-muted-600 mb-1.5">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required
                                   class="w-full px-3 py-2.5 border border-surface-border rounded-xl text-xs text-ink-900 focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none font-medium">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-muted-600 mb-1.5">Program Pendidikan</label>
                        <x-komponen.ui.dropdown-searchable
                            name="tujuan_program"
                            id="ortu_tujuan_program"
                            placeholder="-- Pilih Program --"
                            :opsi="$programs->pluck('judul', 'judul')->toArray()"
                            :value="old('tujuan_program')"
                            required="true"
                            ukuran="sm"
                        />
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-muted-600 mb-1.5">Nama Ayah Kandung</label>
                            <input type="text" name="nama_ayah" value="{{ old('nama_ayah') }}" placeholder="Opsional"
                                   class="w-full px-3 py-2.5 border border-surface-border rounded-xl text-xs text-ink-900 focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none font-medium">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-muted-600 mb-1.5">Nama Ibu Kandung</label>
                            <input type="text" name="nama_ibu" value="{{ old('nama_ibu') }}" placeholder="Opsional"
                                   class="w-full px-3 py-2.5 border border-surface-border rounded-xl text-xs text-ink-900 focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none font-medium">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-muted-600 mb-1.5">Daerah Asal</label>
                            <input type="text" name="daerah_asal" value="{{ old('daerah_asal') }}" required placeholder="Kota Asal"
                                   class="w-full px-3 py-2.5 border border-surface-border rounded-xl text-xs text-ink-900 focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none font-medium">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-muted-600 mb-1.5">Domisili Saat Ini</label>
                            <input type="text" name="domisili_saat_ini" value="{{ old('domisili_saat_ini') }}" required placeholder="Kota Domisili"
                                   class="w-full px-3 py-2.5 border border-surface-border rounded-xl text-xs text-ink-900 focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none font-medium">
                        </div>
                    </div>

                    {{-- Upload Dokumen --}}
                    <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl space-y-4">
                        <div class="border-b border-slate-200 pb-1.5 flex items-center justify-between">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-navy-800">
                                 Berkas & Dokumen Anak (Opsional / Dapat Menyusul)
                            </p>
                            <span class="text-[9px] text-slate-500 font-normal">Maks. 5MB</span>
                        </div>

                        {{-- Kelompok 1: Kependudukan & Identitas --}}
                        <div class="space-y-2">
                            <p class="text-[9px] font-bold uppercase tracking-wider text-slate-600">Identitas & Kependudukan</p>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    @include('komponen.ui.drag-drop-upload', [
                                        'name' => 'berkas_pasfoto',
                                        'label' => 'Pas Foto Anak (3x4 / 4x6)',
                                        'accept' => 'image/*',
                                        'aspectRatio' => '3:4',
                                        'hint' => 'Rasio 3:4. Format: JPG, PNG, WebP (Maks. 5MB)',
                                        'height' => 'h-28'
                                    ])
                                </div>
                                <div>
                                    @include('komponen.ui.drag-drop-upload', [
                                        'name' => 'berkas_kk',
                                        'label' => 'Kartu Keluarga (KK)',
                                        'accept' => 'image/*,application/pdf',
                                        'hint' => 'Scan/foto KK (Maks. 5MB)',
                                        'height' => 'h-28'
                                    ])
                                </div>
                                <div>
                                    @include('komponen.ui.drag-drop-upload', [
                                        'name' => 'berkas_akta',
                                        'label' => 'Akta Kelahiran',
                                        'accept' => 'image/*,application/pdf',
                                        'hint' => 'Scan/foto Akta Kelahiran (Maks. 5MB)',
                                        'height' => 'h-28'
                                    ])
                                </div>
                                <div>
                                    @include('komponen.ui.drag-drop-upload', [
                                        'name' => 'berkas_ktp_murid',
                                        'label' => 'KTP / KIA Murid',
                                        'accept' => 'image/*,application/pdf',
                                        'hint' => 'Opsional: Kosongkan jika anak belum memiliki KTP/KIA',
                                        'height' => 'h-28'
                                    ])
                                </div>
                                <div>
                                    @include('komponen.ui.drag-drop-upload', [
                                        'name' => 'berkas_ktp_ayah',
                                        'label' => 'KTP Ayah Kandung',
                                        'accept' => 'image/*,application/pdf',
                                        'hint' => 'Scan/foto KTP Ayah (Maks. 5MB)',
                                        'height' => 'h-28'
                                    ])
                                </div>
                                <div>
                                    @include('komponen.ui.drag-drop-upload', [
                                        'name' => 'berkas_ktp_ibu',
                                        'label' => 'KTP Ibu Kandung',
                                        'accept' => 'image/*,application/pdf',
                                        'hint' => 'Scan/foto KTP Ibu (Maks. 5MB)',
                                        'height' => 'h-28'
                                    ])
                                </div>
                                <div class="sm:col-span-2">
                                    @include('komponen.ui.drag-drop-upload', [
                                        'name' => 'berkas_ktp_wali',
                                        'label' => 'KTP Wali Murid (Opsional)',
                                        'accept' => 'image/*,application/pdf',
                                        'hint' => 'Diisi hanya jika anak diasuh oleh wali',
                                        'height' => 'h-24'
                                    ])
                                </div>
                            </div>
                        </div>

                        {{-- Kelompok 2: Akademik & Kebutuhan Khusus --}}
                        <div class="pt-2 border-t border-slate-200 space-y-2">
                            <p class="text-[9px] font-bold uppercase tracking-wider text-slate-600">Akademik & Kebutuhan Khusus</p>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <div>
                                    @include('komponen.ui.drag-drop-upload', [
                                        'name' => 'berkas_ijazah',
                                        'label' => 'Ijazah Terakhir / SKL',
                                        'accept' => 'image/*,application/pdf',
                                        'hint' => 'Ijazah SD/SMP jenjang sebelumnya (Maks. 5MB)',
                                        'height' => 'h-28'
                                    ])
                                </div>
                                <div>
                                    @include('komponen.ui.drag-drop-upload', [
                                        'name' => 'berkas_rapor',
                                        'label' => 'Rapor Terakhir',
                                        'accept' => 'image/*,application/pdf',
                                        'hint' => 'Rapor semester/jenjang sebelumnya (Maks. 5MB)',
                                        'height' => 'h-28'
                                    ])
                                </div>
                                <div>
                                    @include('komponen.ui.drag-drop-upload', [
                                        'name' => 'berkas_surat_psikolog',
                                        'label' => 'Surat Psikolog (ABK)',
                                        'accept' => 'image/*,application/pdf',
                                        'hint' => 'Asesmen anak berkebutuhan khusus (Opsional)',
                                        'height' => 'h-28'
                                    ])
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="py-1">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="apakah_luar_negeri" value="1" {{ old('apakah_luar_negeri') ? 'checked' : '' }}
                                   class="text-navy-800 focus:ring-navy-800 rounded">
                            <span class="text-[11px] font-medium text-slate-600">Berdomisili di luar negeri</span>
                        </label>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-muted-600 mb-1.5">Catatan (Opsional)</label>
                        <textarea name="catatan_pmb" rows="2" placeholder="Catatan tambahan..."
                                  class="w-full px-3 py-2.5 border border-surface-border rounded-xl text-xs text-ink-900 focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none font-medium resize-none">{{ old('catatan_pmb') }}</textarea>
                    </div>

                    <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="plus" label="Kirim Pendaftaran Anak" class="w-full justify-center" />
                </form>
            </div>
        </div>

        {{-- Status Riwayat Pendaftaran --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl border border-surface-border overflow-hidden shadow-xs">
                <div class="px-6 py-5 border-b border-surface-border">
                    <h3 class="font-bold text-ink-900 text-base">Riwayat Pendaftaran Calon Murid</h3>
                </div>
                {{-- Desktop Table View --}}
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left text-sm text-muted-600 border-collapse">
                        <thead class="bg-surface-base text-[10px] font-bold uppercase tracking-wider text-muted-600 border-b border-surface-border">
                            <tr>
                                <th class="px-6 py-3.5">No. Pendaftaran</th>
                                <th class="px-6 py-3.5">Nama Calon Murid</th>
                                <th class="px-6 py-3.5">Program</th>
                                <th class="px-6 py-3.5">Tanggal Daftar</th>
                                <th class="px-6 py-3.5 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface-border">
                            @forelse($pmbList as $pmb)
                                <tr class="hover:bg-surface-subtle transition-colors">
                                    <td class="px-6 py-4 font-mono font-bold text-ink-900">{{ $pmb->nomor_pendaftaran }}</td>
                                    <td class="px-6 py-4 font-semibold text-ink-900">{{ $pmb->nama_lengkap }}</td>
                                    <td class="px-6 py-4 text-xs font-semibold">{{ $pmb->tujuan_program }}</td>
                                    <td class="px-6 py-4 text-xs">
                                        {{ $pmb->created_at->translatedFormat('d F Y') }}
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @php
                                            $badgePmb = match ($pmb->status) {
                                                'baru'     => ['kelas' => 'bg-blue-50 text-blue-700 border-blue-200', 'label' => 'Baru'],
                                                'menunggu' => ['kelas' => 'bg-sky-50 text-sky-700 border-sky-200', 'label' => 'Menunggu Verifikasi'],
                                                'diproses' => ['kelas' => 'bg-amber-50 text-amber-700 border-amber-200', 'label' => 'Diproses'],
                                                'diterima' => ['kelas' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'label' => 'Diterima'],
                                                'ditolak'  => ['kelas' => 'bg-rose-50 text-rose-700 border-rose-200', 'label' => 'Ditolak'],
                                                default    => ['kelas' => 'bg-slate-100 text-slate-700 border-slate-200', 'label' => ucfirst((string) $pmb->status)],
                                            };
                                        @endphp
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase border {{ $badgePmb['kelas'] }}">
                                            {{ $badgePmb['label'] }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-muted-400 font-medium">
                                        Belum ada riwayat pendaftaran anak yang Anda ajukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Mobile Card View --}}
                <div class="block md:hidden divide-y divide-surface-border">
                    @forelse($pmbList as $pmb)
                        <div class="p-4 space-y-2.5 bg-white">
                            <div class="flex items-start justify-between gap-2">
                                <span class="font-mono text-xs font-bold text-ink-900">{{ $pmb->nomor_pendaftaran }}</span>
                                @php
                                    $badgePmbMob = match ($pmb->status) {
                                        'baru'     => ['kelas' => 'bg-blue-50 text-blue-700 border-blue-200', 'label' => 'Baru'],
                                        'menunggu' => ['kelas' => 'bg-sky-50 text-sky-700 border-sky-200', 'label' => 'Menunggu Verifikasi'],
                                        'diproses' => ['kelas' => 'bg-amber-50 text-amber-700 border-amber-200', 'label' => 'Diproses'],
                                        'diterima' => ['kelas' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'label' => 'Diterima'],
                                        'ditolak'  => ['kelas' => 'bg-rose-50 text-rose-700 border-rose-200', 'label' => 'Ditolak'],
                                        default    => ['kelas' => 'bg-slate-100 text-slate-700 border-slate-200', 'label' => ucfirst((string) $pmb->status)],
                                    };
                                @endphp
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase border {{ $badgePmbMob['kelas'] }}">
                                    {{ $badgePmbMob['label'] }}
                                </span>
                            </div>
                            <h4 class="text-sm font-bold text-ink-900">{{ $pmb->nama_lengkap }}</h4>
                            <div class="grid grid-cols-2 gap-2 text-xs bg-surface-base p-2.5 rounded-xl border border-surface-border/60">
                                <div>
                                    <span class="text-[10px] text-muted-400 block uppercase font-bold">Program</span>
                                    <span class="font-semibold text-ink-900 text-[11px]">{{ $pmb->tujuan_program }}</span>
                                </div>
                                <div>
                                    <span class="text-[10px] text-muted-400 block uppercase font-bold">Tanggal Daftar</span>
                                    <span class="font-medium text-ink-900 text-[11px]">{{ $pmb->created_at->translatedFormat('d M Y') }}</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-center text-xs text-muted-400 font-medium">
                            Belum ada riwayat pendaftaran anak yang Anda ajukan.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
@endsection
