@extends('layouts.admin')

@section('judul_halaman', 'Warga Belajar Bimbingan')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('tutor.dashboard') }}" class="hover:text-ink-900 transition-colors">Tutor</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">Warga Belajar</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl sm:text-4xl font-serif italic text-ink-900 tracking-tight">
                Warga Belajar Bimbingan
            </h1>
            <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
                Direktori peserta didik yang berada di bawah pengampuan, bimbingan, dan perwalian belajar Anda.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-blue-50 border border-blue-200 text-blue-700 text-xs font-bold font-mono">
                Total: {{ $totalBimbingan }} Siswa
            </span>
            @if(isset($totalPindahan) && $totalPindahan > 0)
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-purple-50 border border-purple-200 text-purple-700 text-xs font-bold font-mono">
                    {{ $totalPindahan }} Pindahan / Lanjutan
                </span>
            @endif
            @if($totalAbk > 0)
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-700 text-xs font-bold font-mono">
                    {{ $totalAbk }} Inklusi (ABK)
                </span>
            @endif
        </div>
    </div>

    {{-- Filter & Pencarian Bar Terpadu --}}
    <div class="bg-white rounded-2xl border border-surface-border p-4 mb-6 shadow-xs">
        <form method="GET" action="{{ route('tutor.warga_belajar.index') }}" class="space-y-3">
            {{-- Baris 1: Pencarian Cepat & Tombol Aksi --}}
            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                <div class="sm:col-span-8 lg:col-span-9 relative">
                    <span class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-slate-400">
                        <x-komponen.ikon nama="search" kelas="w-4 h-4" />
                    </span>
                    <input
                        type="text"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Cari nama siswa, NISN, NIK, atau nomor register..."
                        class="w-full pl-9 pr-3 py-2 text-xs border border-surface-border rounded-xl bg-white text-ink-900 focus:outline-none focus:border-ink-900 focus:ring-1 focus:ring-ink-900 placeholder-muted-400 min-h-[42px]"
                    />
                </div>
                <div class="sm:col-span-4 lg:col-span-3 flex items-center gap-2">
                    <button type="submit" class="flex-1 py-2 px-4 rounded-xl text-xs font-semibold bg-[#1B3A78] hover:bg-navy-900 text-white transition-colors shadow-2xs flex items-center justify-center gap-1.5 min-h-[42px] cursor-pointer">
                        <x-komponen.ikon nama="search" kelas="w-3.5 h-3.5" />
                        <span>Terapkan Filter</span>
                    </button>
                    @if(request()->hasAny(['q', 'tahun_ajaran_id', 'semester', 'tingkat_kelas', 'tipe_masuk', 'program', 'status_abk']))
                        <a href="{{ route('tutor.warga_belajar.index') }}" class="py-2 px-3 rounded-xl text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 transition-colors flex items-center justify-center min-h-[42px]">
                            Reset
                        </a>
                    @endif
                </div>
            </div>

            {{-- Baris 2: Filter Periode & Kategori (Searchable Dropdown) --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 pt-1 border-t border-slate-100">
                {{-- 1. Filter Tahun Ajaran --}}
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Tahun Ajaran</label>
                    @php
                        $opsiTahun = [
                            ['nilai' => '', 'label' => 'Semua Periode']
                        ];
                        if (isset($daftarTahunAjaran)) {
                            foreach($daftarTahunAjaran as $ta) {
                                $opsiTahun[] = [
                                    'nilai' => (string)$ta->id,
                                    'label' => $ta->nama . ($ta->is_aktif ? ' (Aktif)' : '')
                                ];
                            }
                        }
                    @endphp
                    <x-komponen.ui.dropdown-searchable
                        nama="tahun_ajaran_id"
                        :opsi="$opsiTahun"
                        placeholder="Pilih Tahun Ajaran..."
                        :nilaiDipilih="request('tahun_ajaran_id', '')"
                    />
                </div>

                {{-- 2. Filter Semester --}}
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Semester</label>
                    <x-komponen.ui.dropdown-searchable
                        nama="semester"
                        :opsi="[
                            ['nilai' => '', 'label' => 'Semua Semester'],
                            ['nilai' => 'ganjil', 'label' => 'Semester Ganjil'],
                            ['nilai' => 'genap', 'label' => 'Semester Genap'],
                        ]"
                        placeholder="Pilih Semester..."
                        :nilaiDipilih="request('semester', '')"
                    />
                </div>

                {{-- 3. Filter Tingkat Kelas --}}
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Tingkat Kelas</label>
                    @php
                        $opsiKelas = [['nilai' => '', 'label' => 'Semua Kelas']];
                        for($k = 1; $k <= 12; $k++) {
                            $opsiKelas[] = ['nilai' => (string)$k, 'label' => 'Kelas ' . $k];
                        }
                    @endphp
                    <x-komponen.ui.dropdown-searchable
                        nama="tingkat_kelas"
                        :opsi="$opsiKelas"
                        placeholder="Pilih Kelas..."
                        :nilaiDipilih="request('tingkat_kelas', '')"
                    />
                </div>

                {{-- 4. Filter Kategori Masuk (Pemisahan Baru vs Pernah Belajar) --}}
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Kategori Masuk</label>
                    <x-komponen.ui.dropdown-searchable
                        nama="tipe_masuk"
                        :opsi="[
                            ['nilai' => '', 'label' => 'Semua Status Siswa'],
                            ['nilai' => 'baru', 'label' => 'Murid Baru (Tingkat Awal)'],
                            ['nilai' => 'lanjutan', 'label' => 'Siswa Berjalan (Tingkat Lanjutan)'],
                            ['nilai' => 'pindahan', 'label' => 'Pindahan / Lanjutan'],
                        ]"
                        placeholder="Pilih Kategori..."
                        :nilaiDipilih="request('tipe_masuk', '')"
                    />
                </div>

                {{-- 5. Filter Program Pendidikan --}}
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Program</label>
                    <x-komponen.ui.dropdown-searchable
                        nama="program"
                        :opsi="[
                            ['nilai' => '', 'label' => 'Semua Program'],
                            ['nilai' => 'Paket A', 'label' => 'Paket A (Setara SD)'],
                            ['nilai' => 'Paket B', 'label' => 'Paket B (Setara SMP)'],
                            ['nilai' => 'Paket C', 'label' => 'Paket C (Setara SMA)'],
                        ]"
                        placeholder="Pilih Program..."
                        :nilaiDipilih="request('program', '')"
                    />
                </div>

                {{-- 6. Filter Inklusi / ABK --}}
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Kebutuhan Khusus</label>
                    <x-komponen.ui.dropdown-searchable
                        nama="status_abk"
                        :opsi="[
                            ['nilai' => '', 'label' => 'Semua Siswa'],
                            ['nilai' => 'ya', 'label' => 'Khusus Inklusi (ABK)'],
                            ['nilai' => 'tidak', 'label' => 'Siswa Reguler'],
                        ]"
                        placeholder="Pilih Status..."
                        :nilaiDipilih="request('status_abk', '')"
                    />
                </div>
            </div>
        </form>
    </div>

    {{-- Daftar Warga Belajar --}}
    <div class="bg-white rounded-2xl border border-surface-border overflow-hidden shadow-xs">
        {{-- 1. Tampilan Desktop (Tabel Tabular) --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left text-sm text-muted-600 border-collapse">
                <thead class="bg-surface-base text-[10px] font-bold uppercase tracking-wider text-muted-600 border-b border-surface-border">
                    <tr>
                        <th class="px-6 py-3.5">Nama & Identitas Induk</th>
                        <th class="px-6 py-3.5">Program & Rombel</th>
                        <th class="px-6 py-3.5">Kategori Masuk</th>
                        <th class="px-6 py-3.5">Kontak Wali / Ortu</th>
                        <th class="px-6 py-3.5 text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    @forelse($daftarMurid as $m)
                        @php
                            $nomorWa = $m->wali ? ($m->wali->nomor_telepon_ayah ?? $m->wali->nomor_telepon_ibu ?? $m->wali->nomor_telepon_wali ?? null) : null;
                            if (!$nomorWa) {
                                $nomorWa = $m->nomor_wa;
                            }
                            $nomorWaBersih = null;
                            if ($nomorWa) {
                                $nomorWaBersih = preg_replace('/[^0-9]/', '', $nomorWa);
                                if (str_starts_with($nomorWaBersih, '0')) {
                                    $nomorWaBersih = '62' . substr($nomorWaBersih, 1);
                                }
                            }
                        @endphp
                        <tr class="hover:bg-surface-subtle transition-colors">
                            <td class="px-6 py-4">
                                <div class="font-semibold text-ink-900">{{ $m->nama_lengkap }}</div>
                                <div class="text-[11px] text-muted-400 font-mono mt-0.5">
                                    NISN: {{ $m->nisn ?? '-' }} · Reg: {{ $m->nomor_induk ?? $m->nomor_register }}
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap items-center gap-1.5 mb-1">
                                    <span class="inline-block px-2 py-0.5 rounded-md text-[11px] font-bold bg-slate-100 text-slate-800 border border-slate-200">
                                        {{ $m->program_pendidikan ?? $m->program }} (Kelas {{ $m->tingkat_kelas ?? $m->tingkat }})
                                    </span>
                                    @if($m->is_abk)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                            Inklusi (ABK)
                                        </span>
                                    @endif
                                </div>
                                <div class="text-[11px] text-muted-500">
                                    {{ $m->rombel ? $m->rombel->nama_rombel : 'Belum Terdaftar di Rombel' }}
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                @if(!empty($m->pindahan_dari_sekolah))
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-purple-50 text-purple-800 border border-purple-200">
                                        Pindahan / Lanjutan
                                    </span>
                                    <div class="text-[11px] text-muted-500 mt-1 max-w-xs truncate" title="{{ $m->pindahan_dari_sekolah }}">
                                        Asal: {{ $m->pindahan_dari_sekolah }}
                                    </div>
                                @elseif($m->is_tingkat_awal)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                        Murid Baru Pemula
                                    </span>
                                    <div class="text-[11px] text-muted-500 mt-1">
                                        Mulai dari Awal
                                    </div>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-blue-50 text-blue-800 border border-blue-200">
                                        Siswa Berjalan
                                    </span>
                                    <div class="text-[11px] text-muted-500 mt-1">
                                        Melanjutkan (Kelas {{ $m->tingkat_kelas ?? $m->tingkat }})
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-xs text-ink-900 font-medium">
                                    {{ $m->wali ? ($m->wali->nama_ayah ?? $m->wali->nama_ibu ?? $m->wali->nama_wali ?? 'Orang Tua / Wali') : 'Orang Tua / Wali' }}
                                </div>
                                <div class="text-[11px] text-muted-500 font-mono mt-0.5 flex items-center gap-2">
                                    <span>{{ $nomorWa ?? 'Tanpa nomor' }}</span>
                                    @if(!empty($nomorWaBersih))
                                        <a href="https://wa.me/{{ $nomorWaBersih }}?text=Halo%20Bapak%2FIbu%20wali%20dari%20{{ urlencode($m->nama_lengkap) }}%2C%20saya%20tutor%20pembimbing%20di%20PKBM%20Pintar%20Berbakat."
                                           target="_blank"
                                           class="inline-flex items-center justify-center w-6 h-6 rounded-md bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white transition-all border border-emerald-200"
                                           title="Kirim Pesan WhatsApp">
                                            <x-komponen.ikon nama="whatsapp" kelas="w-3.5 h-3.5" />
                                        </a>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <x-komponen.ui.tombol tautan="{{ route('tutor.warga_belajar.detail', $m->id) }}" varian="secondary" ukuran="xs" ikon="user">
                                    Profil & Nilai
                                </x-komponen.ui.tombol>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-muted-400">
                                <x-komponen.ikon nama="users" kelas="w-10 h-10 mx-auto mb-2 opacity-40" />
                                Tidak ada data warga belajar bimbingan yang cocok dengan kriteria filter pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- 2. Tampilan Mobile (Kartu Stacked / Table-to-Card Pattern) --}}
        <div class="block md:hidden divide-y divide-surface-border">
            @forelse($daftarMurid as $m)
                @php
                    $nomorWa = $m->wali ? ($m->wali->nomor_telepon_ayah ?? $m->wali->nomor_telepon_ibu ?? $m->wali->nomor_telepon_wali ?? null) : null;
                    if (!$nomorWa) {
                        $nomorWa = $m->nomor_wa;
                    }
                    $nomorWaBersih = null;
                    if ($nomorWa) {
                        $nomorWaBersih = preg_replace('/[^0-9]/', '', $nomorWa);
                        if (str_starts_with($nomorWaBersih, '0')) {
                            $nomorWaBersih = '62' . substr($nomorWaBersih, 1);
                        }
                    }
                @endphp
                <div class="p-4 flex flex-col gap-3 hover:bg-surface-subtle transition-colors">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <h4 class="text-sm font-bold text-ink-900 leading-tight">
                                {{ $m->nama_lengkap }}
                            </h4>
                            <p class="text-[11px] font-mono text-muted-500 mt-0.5">
                                NISN: {{ $m->nisn ?? '-' }} · Reg: {{ $m->nomor_induk ?? $m->nomor_register }}
                            </p>
                        </div>
                        <div class="flex flex-col items-end gap-1 shrink-0">
                            @if(!empty($m->pindahan_dari_sekolah))
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-purple-100 text-purple-800">
                                    Pindahan
                                </span>
                            @elseif($m->is_tingkat_awal)
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                    Murid Baru
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800">
                                    Siswa Berjalan
                                </span>
                            @endif
                            @if($m->is_abk)
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">
                                    Inklusi
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <span class="px-2 py-0.5 bg-slate-100 text-slate-800 font-semibold rounded-md border border-slate-200 text-[11px]">
                            {{ $m->program_pendidikan ?? $m->program }} (Kelas {{ $m->tingkat_kelas ?? $m->tingkat }})
                        </span>
                        <span class="text-muted-500 text-[11px]">
                            {{ $m->rombel ? $m->rombel->nama_rombel : 'Belum Ada Rombel' }}
                        </span>
                    </div>

                    @if(!empty($m->pindahan_dari_sekolah))
                        <div class="text-[11px] text-purple-700 bg-purple-50/60 p-2 rounded-lg border border-purple-100">
                            <span class="font-bold">Asal Sekolah:</span> {{ $m->pindahan_dari_sekolah }}
                        </div>
                    @endif

                    <div class="p-3 bg-surface-base rounded-xl border border-surface-border flex items-center justify-between text-xs">
                        <div>
                            <span class="text-[10px] text-muted-400 uppercase font-bold block">Orang Tua / Wali:</span>
                            <span class="font-medium text-ink-900">
                                {{ $m->wali ? ($m->wali->nama_ayah ?? $m->wali->nama_ibu ?? $m->wali->nama_wali ?? 'Orang Tua / Wali') : 'Orang Tua / Wali' }}
                            </span>
                            <span class="text-[11px] text-muted-500 font-mono block mt-0.5">
                                {{ $nomorWa ?? 'Tanpa nomor' }}
                            </span>
                        </div>

                        @if(!empty($nomorWaBersih))
                            <a href="https://wa.me/{{ $nomorWaBersih }}?text=Halo%20Bapak%2FIbu%20wali%20dari%20{{ urlencode($m->nama_lengkap) }}%2C%20saya%20tutor%20pembimbing%20di%20PKBM%20Pintar%20Berbakat."
                               target="_blank"
                               class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs shadow-2xs transition-colors min-h-[44px]">
                                <x-komponen.ikon nama="whatsapp" kelas="w-4 h-4" />
                                <span>Hubungi WA</span>
                            </a>
                        @endif
                    </div>

                    <div>
                        <x-komponen.ui.tombol tautan="{{ route('tutor.warga_belajar.detail', $m->id) }}" varian="secondary" ukuran="sm" ikon="user" kelas="w-full justify-center min-h-[44px]">
                            Buka Lembar Profil & Nilai
                        </x-komponen.ui.tombol>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-muted-400">
                    <x-komponen.ikon nama="users" kelas="w-10 h-10 mx-auto mb-2 opacity-40" />
                    Tidak ada data warga belajar bimbingan yang cocok dengan kriteria filter pencarian.
                </div>
            @endforelse
        </div>
    </div>

    {{-- Pagination --}}
    @if($daftarMurid->hasPages())
        <div class="mt-6 px-6 py-4 bg-white rounded-2xl border border-surface-border shadow-xs">
            {{ $daftarMurid->links() }}
        </div>
    @endif
@endsection
