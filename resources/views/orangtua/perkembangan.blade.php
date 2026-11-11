@extends('layouts.admin')

@section('judul_halaman', 'Perkembangan Belajar Anak')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('orangtua.dashboard') }}" class="hover:text-ink-900 transition-colors">Dashboard</a>
        <span>/</span>
        <span class="font-medium text-ink-900">Perkembangan</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl sm:text-4xl font-serif italic text-ink-900 tracking-tight">
                Perkembangan Belajar
            </h1>
            <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
                Laporan capaian hasil belajar dan transkrip nilai akademik putra/putri Anda.
            </p>
        </div>
        @if($rapor)
            <div>
                <x-komponen.ui.tombol tipe="button" onclick="window.print()" varian="primary" ukuran="sm" ikon="printer" label="Cetak Lembar Rapor" />
            </div>
        @endif
    </div>

    {{-- Child Selector (Jika Ada Lebih Dari 1 Anak) --}}
    @if($anakList->count() > 1)
        <div class="bg-white rounded-2xl border border-surface-border p-4 shadow-xs mb-8 flex flex-wrap items-center gap-3">
            <span class="text-xs font-bold text-muted-400 uppercase tracking-wider">Pilih Anak:</span>
            <div class="flex flex-wrap gap-2">
                @foreach($anakList as $a)
                    <a href="{{ route('orangtua.perkembangan', ['anak_id' => $a->id]) }}"
                       class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ ($selectedAnak && $selectedAnak->id === $a->id) ? 'bg-ink-900 text-white shadow-xs' : 'bg-surface-base text-ink-900 hover:bg-surface-muted border border-surface-border' }}">
                        {{ $a->nama_lengkap }} ({{ $a->program_pendidikan }})
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    @if(!$selectedAnak)
        <div class="bg-white rounded-2xl border border-surface-border p-12 text-center shadow-xs max-w-lg mx-auto">
            <div class="w-16 h-16 rounded-full bg-surface-muted flex items-center justify-center mx-auto mb-4 text-muted-400">
                <x-komponen.ikon nama="users" kelas="w-8 h-8" />
            </div>
            <h2 class="text-lg font-bold text-ink-900 mb-2">Belum Ada Data Anak</h2>
            <p class="text-xs text-muted-600 leading-relaxed mb-6">
                Belum ada data anak aktif yang terhubung dengan akun Anda.
            </p>
            <x-komponen.ui.tombol tautan="{{ route('orangtua.pendaftaran') }}" varian="primary" ukuran="sm" ikon="plus" label="Daftarkan Anak Baru" class="w-full justify-center" />
        </div>
    @elseif(!$rapor)
        <div class="bg-white rounded-2xl border border-surface-border p-8 shadow-xs mb-8">
            <div class="flex items-center gap-4 mb-6">
                <div class="w-12 h-12 rounded-xl bg-surface-muted flex items-center justify-center text-muted-400">
                    <x-komponen.ikon nama="user" kelas="w-6 h-6" />
                </div>
                <div>
                    <h3 class="font-bold text-ink-900 text-base">{{ $selectedAnak->nama_lengkap }}</h3>
                    <p class="text-xs text-muted-600">Nomor Register: <span class="font-mono font-bold text-ink-900">{{ $selectedAnak->nomor_register }}</span> · {{ $selectedAnak->program_pendidikan }}</p>
                </div>
            </div>
            <div class="p-6 bg-surface-base rounded-xl border border-surface-border text-center text-muted-400">
                <p class="text-xs font-semibold">Lembar rapor semester aktif untuk {{ $selectedAnak->nama_lengkap }} sedang dalam proses pengisian oleh tutor pengampu.</p>
            </div>
        </div>
    @else
        {{-- Card Header Rapor Anak --}}
        @if(isset($raporList) && $raporList->count() > 1)
            <div class="bg-white rounded-2xl border border-surface-border p-4 shadow-xs mb-6 flex flex-wrap items-center gap-2">
                <span class="text-xs font-bold text-muted-500 uppercase tracking-wider mr-2">Semester / Tahun Ajaran:</span>
                @foreach($raporList as $itemRapor)
                    <a href="{{ route('orangtua.perkembangan', ['anak_id' => $selectedAnak->id, 'rapor_id' => $itemRapor->id]) }}"
                       class="px-3.5 py-2 rounded-xl text-xs font-bold transition {{ $rapor->id === $itemRapor->id ? 'bg-navy-700 text-white' : 'bg-surface-base text-ink-900 border border-surface-border hover:bg-slate-100' }}">
                        {{ $itemRapor->tahunAjaran->nama_tahun ?? ($itemRapor->tahunAjaran->nama ?? 'Semester') }} ({{ ucfirst($itemRapor->tahunAjaran->semester ?? '-') }})
                    </a>
                @endforeach
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-surface-border p-6 sm:p-8 shadow-xs mb-8">
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-surface-border pb-6 mb-6">
                <div>
                    <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">Identitas Murid</span>
                    <h2 class="text-xl font-bold text-ink-900 mt-0.5">{{ $selectedAnak->nama_lengkap }}</h2>
                    <span class="text-xs text-muted-600 block mt-0.5 font-mono">NISN: {{ $selectedAnak->nisn ?? '-' }} · Reg: {{ $selectedAnak->nomor_register }}</span>
                </div>
                <div class="text-right">
                    <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">Tahun Ajaran & Kelas</span>
                    <span class="text-sm font-bold text-ink-900 block mt-0.5">{{ $rapor->tahunAjaran->nama_tahun ?? ($rapor->tahunAjaran->nama ?? '-') }} ({{ ucfirst($rapor->tahunAjaran->semester ?? '-') }})</span>
                    <span class="text-xs text-muted-600 font-semibold block">{{ $rapor->rombel->nama_rombel ?? '-' }}</span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold mt-1 {{ $rapor->status_pengesahan_kepsek === 'disahkan' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                        {{ $rapor->status_pengesahan_kepsek === 'disahkan' ? 'Disahkan Kepala Sekolah' : 'Semester Berjalan' }}
                    </span>
                </div>
            </div>

            {{-- Tampilan Desktop (Tabel Nilai Akademik) --}}
            <div class="hidden md:block overflow-x-auto -mx-6 sm:-mx-8">
                <table class="w-full text-left text-sm text-muted-600 border-collapse">
                    <thead class="bg-surface-base text-[10px] font-bold uppercase tracking-wider text-muted-600 border-b border-surface-border">
                        <tr>
                            <th class="px-6 py-3.5">Mata Pelajaran</th>
                            <th class="px-6 py-3.5 text-center">KKM</th>
                            <th class="px-6 py-3.5 text-center">Pengetahuan</th>
                            <th class="px-6 py-3.5 text-center">Keterampilan</th>
                            <th class="px-6 py-3.5 text-center">Sikap</th>
                            <th class="px-6 py-3.5">Capaian Kompetensi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-border">
                        @forelse($rapor->nilaiAkademik as $nilai)
                            <tr class="hover:bg-surface-subtle transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-ink-900">{{ $nilai->mataPelajaran->nama_mapel ?? '-' }}</div>
                                    <div class="text-[10px] text-muted-400 font-mono mt-0.5">{{ $nilai->mataPelajaran->kode_mapel ?? '' }}</div>
                                </td>
                                <td class="px-6 py-4 text-center font-bold text-ink-900">
                                    {{ $nilai->mataPelajaran->kkm ?? 75 }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="font-bold text-ink-900 text-sm">{{ $nilai->nilai_pengetahuan }}</span>
                                    <span class="text-[10px] font-bold text-muted-400 block mt-0.5">Predikat: {{ $nilai->predikat_pengetahuan }}</span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="font-bold text-ink-900 text-sm">{{ $nilai->nilai_keterampilan }}</span>
                                    <span class="text-[10px] font-bold text-muted-400 block mt-0.5">Predikat: {{ $nilai->predikat_keterampilan }}</span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-xs font-bold bg-surface-base text-ink-900 border border-surface-border">
                                        {{ $nilai->nilai_sikap ?? 'B' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-xs text-ink-900">
                                    {{ $nilai->deskripsi_capaian ?? 'Telah menguasai materi dengan baik.' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-muted-400 font-medium">
                                    Belum ada nilai yang diinputkan untuk semester ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Tampilan Mobile (Kartu Nilai Mapel) --}}
            <div class="block md:hidden divide-y divide-surface-border -mx-6">
                @forelse($rapor->nilaiAkademik as $nilai)
                    <div class="p-4 flex flex-col gap-3 hover:bg-surface-subtle transition-colors">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h4 class="text-sm font-bold text-ink-900">
                                    {{ $nilai->mataPelajaran->nama_mapel ?? '-' }}
                                </h4>
                                <span class="text-[10px] font-mono text-muted-500">
                                    {{ $nilai->mataPelajaran->kode_mapel ?? '' }} · KKM: {{ $nilai->mataPelajaran->kkm ?? 75 }}
                                </span>
                            </div>
                            <span class="inline-flex items-center justify-center px-2 py-0.5 rounded text-[10px] font-bold bg-surface-base text-ink-900 border border-surface-border">
                                Sikap: {{ $nilai->nilai_sikap ?? 'B' }}
                            </span>
                        </div>

                        {{-- Skor Grid 2 Kolom --}}
                        <div class="grid grid-cols-2 gap-2 text-center bg-surface-base p-2.5 rounded-xl border border-surface-border">
                            <div class="p-1">
                                <span class="text-[9px] uppercase font-bold text-muted-500 block">Pengetahuan</span>
                                <span class="text-base font-black text-ink-900 font-mono">{{ $nilai->nilai_pengetahuan }}</span>
                                <span class="text-[9px] font-bold text-muted-500 block">Predikat: {{ $nilai->predikat_pengetahuan }}</span>
                            </div>
                            <div class="p-1">
                                <span class="text-[9px] uppercase font-bold text-muted-500 block">Keterampilan</span>
                                <span class="text-base font-black text-ink-900 font-mono">{{ $nilai->nilai_keterampilan }}</span>
                                <span class="text-[9px] font-bold text-muted-500 block">Predikat: {{ $nilai->predikat_keterampilan }}</span>
                            </div>
                        </div>

                        {{-- Capaian --}}
                        @if($nilai->deskripsi_capaian)
                            <div class="text-[11px] text-muted-600 bg-surface-base/50 p-2.5 rounded-lg border border-surface-border">
                                <span class="font-bold text-ink-900 block text-[10px] uppercase mb-0.5">Capaian:</span>
                                {{ $nilai->deskripsi_capaian }}
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="p-8 text-center text-muted-400 font-medium text-xs">
                        Belum ada nilai yang diinputkan untuk semester ini.
                    </div>
                @endforelse
            </div>

            {{-- Catatan Wali Kelas & Presensi --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8 pt-6 border-t border-surface-border">
                <div class="p-5 bg-surface-base rounded-2xl border border-surface-border">
                    <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block mb-2">Rekapitulasi Kehadiran</span>
                    <div class="grid grid-cols-4 gap-2 text-center">
                        <div class="p-2 bg-white rounded-xl border border-surface-border">
                            <span class="text-xs font-bold text-emerald-600 block">{{ $rapor->hadir ?? 0 }}</span>
                            <span class="text-[9px] text-muted-400 uppercase">Hadir</span>
                        </div>
                        <div class="p-2 bg-white rounded-xl border border-surface-border">
                            <span class="text-xs font-bold text-amber-600 block">{{ $rapor->sakit ?? 0 }}</span>
                            <span class="text-[9px] text-muted-400 uppercase">Sakit</span>
                        </div>
                        <div class="p-2 bg-white rounded-xl border border-surface-border">
                            <span class="text-xs font-bold text-blue-600 block">{{ $rapor->izin ?? 0 }}</span>
                            <span class="text-[9px] text-muted-400 uppercase">Izin</span>
                        </div>
                        <div class="p-2 bg-white rounded-xl border border-surface-border">
                            <span class="text-xs font-bold text-rose-600 block">{{ $rapor->alpa ?? 0 }}</span>
                            <span class="text-[9px] text-muted-400 uppercase">Alpa</span>
                        </div>
                    </div>
                </div>

                <div class="p-5 bg-surface-base rounded-2xl border border-surface-border">
                    <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block mb-1">Catatan Wali Kelas</span>
                    <p class="text-xs text-ink-900 leading-relaxed font-medium mt-2">
                        {{ $rapor->catatan_wali ?? 'Ananda menunjukkan antusiasme dan perkembangan belajar yang sangat baik.' }}
                    </p>
                    @if($rapor->keputusan_akhir)
                        <div class="mt-3 pt-3 border-t border-surface-border text-[11px] font-bold text-emerald-700">
                            Keputusan: {{ $rapor->keputusan_akhir }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif
@endsection
