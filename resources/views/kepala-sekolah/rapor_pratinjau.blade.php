@extends('layouts.admin')

@section('judul_halaman', 'Pratinjau Pengesahan e-Rapor')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('kepala_sekolah.dashboard') }}" class="hover:text-ink-900 transition-colors">Dashboard</a>
        <span>/</span>
        <a href="{{ route('kepala_sekolah.persetujuan.index', ['tab' => 'rapor']) }}" class="hover:text-ink-900 transition-colors">Pusat Persetujuan</a>
        <span>/</span>
        <span class="font-medium text-ink-900">Pratinjau e-Rapor</span>
    </nav>
@endsection

@section('konten')
    @if(isset($errors) && $errors instanceof \Illuminate\Support\ViewErrorBag && $errors->any())
        <div class="mb-6 p-4 bg-rose-50 border border-rose-200 rounded-2xl text-xs text-rose-900 flex items-start gap-3">
            <x-komponen.ikon nama="alert" kelas="w-5 h-5 text-rose-600 shrink-0 mt-0.5" />
            <div class="space-y-1">
                <div class="font-bold">Validasi pengesahan rapor gagal:</div>
                <ul class="list-disc list-inside space-y-0.5 text-rose-800">
                    @foreach($errors->all() as $pesanError)
                        <li>{{ $pesanError }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="mb-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-2 mb-1">
                <h1 class="text-xl sm:text-2xl font-bold text-ink-900">Pratinjau e-Rapor Murid</h1>
                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $rapor->badge_class_pengesahan }}">
                    {{ $rapor->label_pengesahan_kepsek }}
                </span>
            </div>
            <p class="text-xs text-muted-600">
                Pemeriksaan kelengkapan nilai akademik, kehadiran Butir 16 BAN-PDM, dan catatan wali kelas sebelum pengesahan resmi Kepala Sekolah.
            </p>
        </div>
        <div class="flex flex-col sm:flex-row sm:items-center gap-2.5 w-full lg:w-auto">
            <x-komponen.ui.tombol tautan="{{ route('kepala_sekolah.persetujuan.index', ['tab' => 'rapor']) }}" varian="secondary" ukuran="sm" ikon="arrow-left" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                Kembali ke Antrean
            </x-komponen.ui.tombol>
            @if($rapor->murid)
                <x-komponen.ui.tombol tautan="{{ route('kepala_sekolah.kesiswaan.detail', $rapor->murid_id) }}" varian="secondary" ukuran="sm" ikon="book" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                    Buka Buku Induk
                </x-komponen.ui.tombol>
            @endif
        </div>
    </div>

    {{-- Banner Catatan Revisi / Info Pengesahan --}}
    @if($rapor->status_pengesahan_normal === 'revisi' && !empty($rapor->catatan_kepsek))
        <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-900">
            <div class="font-bold mb-1">Catatan Revisi Kepala Sekolah:</div>
            <p>{{ $rapor->catatan_kepsek }}</p>
        </div>
    @elseif($rapor->status_pengesahan_normal === 'disahkan')
        <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-900 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <span class="font-bold">Telah Disahkan Secara Digital</span> oleh {{ $rapor->pengesahKepsek?->nama ?? 'Kepala Sekolah' }}
                @if($rapor->disahkan_kepsek_pada)
                    pada {{ $rapor->disahkan_kepsek_pada->format('d/m/Y H:i') }} WIB.
                @endif
            </div>
            @if(!empty($rapor->catatan_kepsek))
                <span class="italic text-emerald-800">Catatan: "{{ $rapor->catatan_kepsek }}"</span>
            @endif
        </div>
    @endif

    {{-- Biodata Murid & Ringkasan Kehadiran --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <div class="lg:col-span-2 bg-white border border-surface-border rounded-3xl p-5 sm:p-6 shadow-xs">
            <h2 class="text-sm font-bold text-ink-900 mb-4 flex items-center gap-2">
                <x-komponen.ikon nama="user" kelas="w-4 h-4 text-indigo-600" />
                <span>Identitas Murid &amp; Rombongan Belajar</span>
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div>
                    <span class="text-slate-500 block">Nama Lengkap Murid</span>
                    <span class="font-bold text-ink-900 text-sm">{{ $rapor->murid?->nama_lengkap ?? '-' }}</span>
                </div>
                <div>
                    <span class="text-slate-500 block">No. Register / NISN / NIS</span>
                    <span class="font-mono font-semibold text-ink-900">
                        {{ $rapor->murid?->nomor_register ?? '-' }} / {{ $rapor->murid?->nisn ?? '-' }} / {{ $rapor->murid?->nomor_induk ?? '-' }}
                    </span>
                </div>
                <div>
                    <span class="text-slate-500 block">Program &amp; Rombel</span>
                    <span class="font-bold text-ink-900">
                        {{ $rapor->rombel?->program ?? ($rapor->murid?->program_pendidikan ?? '-') }} - {{ $rapor->rombel?->nama_rombel ?? '-' }}
                    </span>
                </div>
                <div>
                    <span class="text-slate-500 block">Tahun Ajaran &amp; Wali Kelas</span>
                    <span class="font-semibold text-ink-900">
                        {{ $rapor->tahunAjaran?->nama ?? '-' }} | {{ $rapor->rombel?->waliTutor?->nama ?? '-' }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Rekap Kehadiran Butir 16 --}}
        <div class="bg-white border border-surface-border rounded-3xl p-5 sm:p-6 shadow-xs">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-sm font-bold text-ink-900">Kehadiran (Butir 16)</h2>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                    {{ $rapor->predikat_kehadiran }}
                </span>
            </div>
            <div class="text-3xl font-black font-mono text-ink-900 mb-3">{{ $rapor->persentase_kehadiran }}%</div>
            <div class="grid grid-cols-4 gap-2 text-center text-[11px]">
                <div class="p-2 rounded-xl bg-emerald-50 border border-emerald-200">
                    <div class="font-mono font-bold text-emerald-800">{{ (int) $rapor->hadir }}</div>
                    <div class="text-emerald-700">Hadir</div>
                </div>
                <div class="p-2 rounded-xl bg-sky-50 border border-sky-200">
                    <div class="font-mono font-bold text-sky-800">{{ (int) $rapor->sakit }}</div>
                    <div class="text-sky-700">Sakit</div>
                </div>
                <div class="p-2 rounded-xl bg-amber-50 border border-amber-200">
                    <div class="font-mono font-bold text-amber-800">{{ (int) $rapor->izin }}</div>
                    <div class="text-amber-700">Izin</div>
                </div>
                <div class="p-2 rounded-xl bg-rose-50 border border-rose-200">
                    <div class="font-mono font-bold text-rose-800">{{ (int) $rapor->alpa }}</div>
                    <div class="text-rose-700">Alpa</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Nilai Akademik --}}
    <div class="bg-white border border-surface-border rounded-3xl p-5 sm:p-6 shadow-xs mb-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-bold text-ink-900">Capaian Nilai Mata Pelajaran</h2>
            <span class="text-xs font-mono font-bold text-slate-600">{{ $rapor->nilaiAkademik->count() }} Mata Pelajaran</span>
        </div>

        {{-- Desktop Table --}}
        <div class="hidden md:block overflow-x-auto border border-surface-border rounded-2xl">
            <table class="w-full text-left text-xs border-collapse">
                <thead class="bg-slate-50 border-b border-surface-border text-muted-500 font-bold uppercase tracking-wider">
                    <tr>
                        <th class="py-3 px-4 w-10 text-center">No</th>
                        <th class="py-3 px-4">Mata Pelajaran</th>
                        <th class="py-3 px-4">Tutor Pengampu</th>
                        <th class="py-3 px-4 text-center">Pengetahuan</th>
                        <th class="py-3 px-4 text-center">Keterampilan</th>
                        <th class="py-3 px-4">Deskripsi Capaian Kompetensi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    @forelse($rapor->nilaiAkademik as $idx => $nilai)
                        <tr class="hover:bg-slate-50/50">
                            <td class="py-3 px-4 text-center font-mono text-slate-500">{{ $idx + 1 }}</td>
                            <td class="py-3 px-4 font-bold text-ink-900">{{ $nilai->mataPelajaran?->nama ?? 'Mata Pelajaran' }}</td>
                            <td class="py-3 px-4 text-slate-600">{{ $nilai->tutor?->nama ?? '-' }}</td>
                            <td class="py-3 px-4 text-center font-mono font-bold text-ink-900">
                                {{ $nilai->nilai_pengetahuan ?? '-' }}
                                @if($nilai->predikat_pengetahuan)
                                    <span class="ml-1 px-1.5 py-0.5 rounded bg-slate-100 text-[10px]">{{ $nilai->predikat_pengetahuan }}</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center font-mono font-bold text-ink-900">
                                {{ $nilai->nilai_keterampilan ?? '-' }}
                                @if($nilai->predikat_keterampilan)
                                    <span class="ml-1 px-1.5 py-0.5 rounded bg-slate-100 text-[10px]">{{ $nilai->predikat_keterampilan }}</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-slate-600 leading-relaxed">{{ $nilai->deskripsi_capaian ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-muted-500">Belum ada data nilai mata pelajaran yang diinput.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="block md:hidden space-y-2.5">
            @forelse($rapor->nilaiAkademik as $idx => $nilai)
                <div class="p-3.5 rounded-2xl border border-surface-border bg-slate-50/70 space-y-2">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <div class="text-xs font-bold text-ink-900">{{ $idx + 1 }}. {{ $nilai->mataPelajaran?->nama ?? 'Mata Pelajaran' }}</div>
                            <div class="text-[11px] text-slate-500">Tutor: {{ $nilai->tutor?->nama ?? '-' }}</div>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2 text-xs">
                        <div class="p-2 rounded-xl bg-white border border-slate-200">
                            <span class="text-[10px] text-slate-500 block">Pengetahuan</span>
                            <span class="font-mono font-bold text-ink-900">{{ $nilai->nilai_pengetahuan ?? '-' }} {{ $nilai->predikat_pengetahuan ? '(' . $nilai->predikat_pengetahuan . ')' : '' }}</span>
                        </div>
                        <div class="p-2 rounded-xl bg-white border border-slate-200">
                            <span class="text-[10px] text-slate-500 block">Keterampilan</span>
                            <span class="font-mono font-bold text-ink-900">{{ $nilai->nilai_keterampilan ?? '-' }} {{ $nilai->predikat_keterampilan ? '(' . $nilai->predikat_keterampilan . ')' : '' }}</span>
                        </div>
                    </div>
                    @if($nilai->deskripsi_capaian)
                        <p class="text-[11px] text-slate-600 leading-relaxed">{{ $nilai->deskripsi_capaian }}</p>
                    @endif
                </div>
            @empty
                <div class="p-6 text-center text-xs text-muted-500 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                    Belum ada data nilai mata pelajaran yang diinput.
                </div>
            @endforelse
        </div>

        {{-- Catatan Wali & Keputusan Akhir --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-5 pt-5 border-t border-surface-border text-xs">
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                <div class="font-bold text-slate-700 mb-1">Catatan Wali Kelas</div>
                <p class="text-slate-600 leading-relaxed">{{ $rapor->catatan_wali ?: 'Belum ada catatan wali kelas.' }}</p>
            </div>
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                <div class="font-bold text-slate-700 mb-1">Keputusan Kenaikan / Kelulusan</div>
                <p class="text-ink-900 font-semibold">{{ $rapor->keputusan_akhir ?: ($rapor->kenaikan_keputusan ?: 'Belum ditetapkan') }}</p>
            </div>
        </div>
    </div>

    {{-- Panel Keputusan Pengesahan Pimpinan --}}
    @if($rapor->is_terbit && $rapor->status_pengesahan_normal !== 'disahkan')
        <div class="bg-white border border-surface-border rounded-3xl p-5 sm:p-6 shadow-xs grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Form Sahkan --}}
            <form action="{{ route('kepala_sekolah.persetujuan.rapor.sahkan', $rapor->id) }}" method="POST" class="p-4 rounded-2xl bg-emerald-50/60 border border-emerald-200 space-y-3">
                @csrf
                <h3 class="text-sm font-bold text-emerald-900 flex items-center gap-2">
                    <x-komponen.ikon nama="badge-check" kelas="w-4 h-4 text-emerald-700" />
                    <span>Sahkan e-Rapor Secara Digital</span>
                </h3>
                <p class="text-xs text-emerald-800">
                    Setelah disahkan, e-Rapor dapat dicetak resmi oleh Murid dan Orang Tua, serta notifikasi otomatis dikirim ke seluruh pihak terkait.
                </p>
                <div>
                    <label class="block text-[11px] font-bold text-emerald-900 mb-1">Catatan Pengesahan (Opsional)</label>
                    <input type="text" name="catatan_kepsek" placeholder="Contoh: Rapor telah diperiksa dan disetujui."
                           class="w-full px-3 py-2 text-xs rounded-xl border border-emerald-200 bg-white min-h-[44px]">
                </div>
                <x-komponen.ui.tombol tipe="submit" varian="emerald" ukuran="md" ikon="check" kelas="w-full justify-center min-h-[44px]">
                    Sahkan e-Rapor Sekarang
                </x-komponen.ui.tombol>
            </form>

            {{-- Form Minta Revisi --}}
            <form action="{{ route('kepala_sekolah.persetujuan.rapor.revisi', $rapor->id) }}" method="POST" class="p-4 rounded-2xl bg-amber-50/60 border border-amber-200 space-y-3">
                @csrf
                <h3 class="text-sm font-bold text-amber-900 flex items-center gap-2">
                    <x-komponen.ikon nama="alert" kelas="w-4 h-4 text-amber-700" />
                    <span>Kembalikan untuk Revisi</span>
                </h3>
                <p class="text-xs text-amber-900">
                    Kirim catatan koreksi kepada Admin Akademik dan Wali Kelas apabila ditemukan kekeliruan nilai, kehadiran, atau deskripsi capaian.
                </p>
                <div>
                    <label class="block text-[11px] font-bold text-amber-900 mb-1">Catatan Alasan Revisi *</label>
                    <input type="text" name="catatan_kepsek" required placeholder="Tuliskan bagian yang wajib diperbaiki..."
                           class="w-full px-3 py-2 text-xs rounded-xl border border-amber-200 bg-white min-h-[44px]">
                </div>
                <x-komponen.ui.tombol tipe="submit" varian="amber" ukuran="md" ikon="refresh" kelas="w-full justify-center min-h-[44px]">
                    Kirim Permintaan Revisi
                </x-komponen.ui.tombol>
            </form>
        </div>
    @endif
@endsection
