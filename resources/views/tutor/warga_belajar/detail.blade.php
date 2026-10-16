@extends('layouts.admin')

@section('judul_halaman', 'Profil Warga Belajar Bimbingan')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('tutor.dashboard') }}" class="hover:text-ink-900 transition-colors">Tutor</a>
        <span>/</span>
        <a href="{{ route('tutor.warga_belajar.index') }}" class="hover:text-ink-900 transition-colors">Warga Belajar</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">{{ $pesertaDidik->nama_lengkap }}</span>
    </nav>
@endsection

@section('konten')
    {{-- Alert Flash Message --}}
    @if(session('sukses'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center justify-between">
            <div class="flex items-center gap-2">
                <x-komponen.ikon nama="check-circle" kelas="w-4 h-4 text-emerald-600 shrink-0" />
                <span>{{ session('sukses') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 cursor-pointer">
                <x-komponen.ikon nama="x" kelas="w-3.5 h-3.5" />
            </button>
        </div>
    @endif

    {{-- Header Profil --}}
    <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-2 mb-1.5">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-[#1B3A78] text-white">
                    {{ $pesertaDidik->program_pendidikan ?? $pesertaDidik->program }}
                </span>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-700 font-mono">
                    Kelas {{ $pesertaDidik->tingkat_kelas ?? $pesertaDidik->tingkat }}
                </span>
                @if(!empty($pesertaDidik->pindahan_dari_sekolah))
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-purple-100 text-purple-800 border border-purple-200">
                        Siswa Pindahan / Lanjutan
                    </span>
                @elseif($pesertaDidik->is_tingkat_awal)
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                        Murid Baru Pemula
                    </span>
                @else
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-800 border border-blue-200">
                        Siswa Berjalan (Kelas {{ $pesertaDidik->tingkat_kelas ?? $pesertaDidik->tingkat }})
                    </span>
                @endif
                @if($pesertaDidik->is_abk)
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                        Inklusi (ABK)
                    </span>
                @endif
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold text-ink-900 tracking-tight">
                {{ $pesertaDidik->nama_lengkap }}
            </h1>
            <p class="text-xs sm:text-sm text-muted-600 font-mono mt-0.5">
                Nomor Register: {{ $pesertaDidik->nomor_induk ?? $pesertaDidik->nomor_register }} · NISN: {{ $pesertaDidik->nisn ?? 'Belum ada' }} · NIK: {{ $pesertaDidik->nik ?? '-' }}
            </p>
        </div>

        <div class="flex items-center gap-2">
            <x-komponen.ui.tombol tautan="{{ route('tutor.warga_belajar.index') }}" varian="secondary" ukuran="sm" ikon="arrow-left" kelas="min-h-[44px] sm:min-h-0">
                Kembali ke Direktori
            </x-komponen.ui.tombol>
        </div>
    </div>

    {{-- Detail 2 Kolom --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Kolom Kiri: Informasi Pribadi & Riwayat Masuk --}}
        <div class="lg:col-span-1 space-y-6">
            {{-- Kartu Riwayat Masuk & Asal Sekolah --}}
            <div class="bg-white border border-surface-border rounded-2xl p-5 shadow-xs">
                <h3 class="text-xs font-bold text-muted-400 uppercase tracking-wider mb-4">
                    Kategori Masuk & Asal Sekolah
                </h3>
                <dl class="space-y-3 text-xs">
                    <div>
                        <dt class="text-muted-500 font-medium">Status Masuk</dt>
                        <dd class="text-ink-900 font-bold mt-0.5">
                            @if(!empty($pesertaDidik->pindahan_dari_sekolah))
                                <span class="text-purple-700">Pindahan dari Sekolah Lain</span>
                            @elseif($pesertaDidik->is_tingkat_awal)
                                <span class="text-emerald-700">Murid Baru (Mulai Tingkat Awal)</span>
                            @else
                                <span class="text-blue-700">Siswa Berjalan (Melanjutkan di PKBM)</span>
                            @endif
                        </dd>
                    </div>
                    @if(!empty($pesertaDidik->pindahan_dari_sekolah))
                        <div>
                            <dt class="text-muted-500 font-medium">Sekolah Asal</dt>
                            <dd class="text-ink-900 font-semibold mt-0.5">{{ $pesertaDidik->pindahan_dari_sekolah }}</dd>
                        </div>
                        <div>
                            <dt class="text-muted-500 font-medium">Alasan Kepindahan</dt>
                            <dd class="text-ink-900 mt-0.5">{{ $pesertaDidik->pindahan_alasan ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-muted-500 font-medium">Diterima di Tingkat</dt>
                            <dd class="text-ink-900 font-semibold mt-0.5">Tingkat {{ $pesertaDidik->diterima_di_tingkat ?? $pesertaDidik->tingkat_kelas }}</dd>
                        </div>
                    @elseif($pesertaDidik->is_tingkat_awal)
                        <div>
                            <dt class="text-muted-500 font-medium">Pendidikan Sebelumnya</dt>
                            <dd class="text-ink-900 font-semibold mt-0.5">{{ $pesertaDidik->pendidikan_sebelumnya_lulusan ?? 'Lulusan Jenjang Sebelumnya' }}</dd>
                        </div>
                    @else
                        <div>
                            <dt class="text-muted-500 font-medium">Keterangan Tingkat</dt>
                            <dd class="text-ink-900 font-semibold mt-0.5">Melanjutkan Pendidikan Kesetaraan (Kelas {{ $pesertaDidik->tingkat_kelas ?? $pesertaDidik->tingkat }})</dd>
                        </div>
                    @endif
                    <div>
                        <dt class="text-muted-500 font-medium">Tanggal Diterima</dt>
                        <dd class="text-ink-900 font-mono mt-0.5">
                            {{ $pesertaDidik->diterima_di_tanggal ?? ($pesertaDidik->created_at ? $pesertaDidik->created_at->format('d/m/Y') : '-') }}
                        </dd>
                    </div>
                </dl>
            </div>

            {{-- Kartu Data Pribadi --}}
            <div class="bg-white border border-surface-border rounded-2xl p-5 shadow-xs">
                <h3 class="text-xs font-bold text-muted-400 uppercase tracking-wider mb-4">
                    Data Pribadi
                </h3>
                <dl class="space-y-3 text-xs">
                    <div>
                        <dt class="text-muted-500 font-medium">Tempat, Tanggal Lahir</dt>
                        <dd class="text-ink-900 font-semibold mt-0.5">
                            {{ $pesertaDidik->tempat_lahir ?? '-' }}, {{ $pesertaDidik->tanggal_lahir ? $pesertaDidik->tanggal_lahir->translatedFormat('d F Y') : '-' }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-muted-500 font-medium">Jenis Kelamin</dt>
                        <dd class="text-ink-900 font-semibold mt-0.5">
                            {{ $pesertaDidik->jenis_kelamin === 'L' ? 'Laki-laki' : ($pesertaDidik->jenis_kelamin === 'P' ? 'Perempuan' : '-') }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-muted-500 font-medium">Agama</dt>
                        <dd class="text-ink-900 font-semibold mt-0.5">{{ $pesertaDidik->agama ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-muted-500 font-medium">Alamat Tinggal</dt>
                        <dd class="text-ink-900 font-medium mt-0.5 leading-relaxed">{{ $pesertaDidik->alamat_lengkap ?? $pesertaDidik->alamat ?? '-' }}</dd>
                    </div>
                </dl>
            </div>

            {{-- Kartu Orang Tua / Wali & Kontak --}}
            <div class="bg-white border border-surface-border rounded-2xl p-5 shadow-xs">
                <h3 class="text-xs font-bold text-muted-400 uppercase tracking-wider mb-4">
                    Data Orang Tua & Wali
                </h3>
                @php
                    $wali = $pesertaDidik->wali;
                    $nomorTelp = $wali ? ($wali->nomor_telepon_ayah ?? $wali->nomor_telepon_ibu ?? $wali->nomor_telepon_wali ?? null) : null;
                    if (!$nomorTelp) {
                        $nomorTelp = $pesertaDidik->nomor_wa;
                    }
                    $nomorWaBersih = null;
                    if ($nomorTelp) {
                        $nomorWaBersih = preg_replace('/[^0-9]/', '', $nomorTelp);
                        if (str_starts_with($nomorWaBersih, '0')) {
                            $nomorWaBersih = '62' . substr($nomorWaBersih, 1);
                        }
                    }
                @endphp
                <dl class="space-y-3 text-xs">
                    <div>
                        <dt class="text-muted-500 font-medium">Nama Ayah</dt>
                        <dd class="text-ink-900 font-semibold mt-0.5">{{ $pesertaDidik->nama_ayah ?? ($wali->nama_ayah ?? '-') }}</dd>
                    </div>
                    <div>
                        <dt class="text-muted-500 font-medium">Nama Ibu</dt>
                        <dd class="text-ink-900 font-semibold mt-0.5">{{ $pesertaDidik->nama_ibu ?? ($wali->nama_ibu ?? '-') }}</dd>
                    </div>
                    <div>
                        <dt class="text-muted-500 font-medium">Kontak WhatsApp</dt>
                        <dd class="text-ink-900 font-mono font-medium mt-0.5 flex items-center justify-between">
                            <span>{{ $nomorTelp ?? 'Belum ada' }}</span>
                            @if(!empty($nomorWaBersih))
                                <a href="https://wa.me/{{ $nomorWaBersih }}?text=Halo%20Bapak%2FIbu%20wali%20dari%20{{ urlencode($pesertaDidik->nama_lengkap) }}%2C%20saya%20tutor%20pembimbing%20di%20PKBM%20Pintar%20Berbakat."
                                   target="_blank"
                                   class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-emerald-600 text-white font-semibold text-[11px] hover:bg-emerald-700 transition-colors">
                                    <x-komponen.ikon nama="whatsapp" kelas="w-3.5 h-3.5" />
                                    <span>Chat WA</span>
                                </a>
                            @endif
                        </dd>
                    </div>
                </dl>
            </div>
        </div>

        {{-- Kolom Kanan: Rombel & Riwayat Nilai per Tahun/Semester --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Kartu Rombongan Belajar --}}
            <div class="bg-white border border-surface-border rounded-2xl p-5 shadow-xs">
                <h3 class="text-xs font-bold text-muted-400 uppercase tracking-wider mb-3">
                    Status Rombongan Belajar Aktif
                </h3>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-4 bg-surface-base rounded-xl border border-surface-border">
                    <div>
                        <h4 class="font-bold text-sm text-ink-900">
                            {{ $pesertaDidik->rombel ? $pesertaDidik->rombel->nama_rombel : 'Belum Ditempatkan di Rombel' }}
                        </h4>
                        <p class="text-xs text-muted-500 mt-0.5">
                            Program: {{ $pesertaDidik->program_pendidikan ?? $pesertaDidik->program }} · Kelas: {{ $pesertaDidik->tingkat_kelas ?? $pesertaDidik->tingkat }}
                            @if($pesertaDidik->rombel && $pesertaDidik->rombel->waliTutor)
                                · Wali Kelas: {{ $pesertaDidik->rombel->waliTutor->nama }}
                            @endif
                        </p>
                    </div>
                    <span class="inline-block px-3 py-1 bg-emerald-100 text-emerald-800 text-xs font-bold rounded-full text-center">
                        Status Aktif
                    </span>
                </div>
            </div>

            {{-- Kartu Riwayat Capaian Belajar / Rapor per Tahun & Semester --}}
            <div class="bg-white border border-surface-border rounded-2xl p-5 shadow-xs">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                    <div>
                        <h3 class="text-xs font-bold text-muted-400 uppercase tracking-wider">
                            Riwayat Asesmen & Rapor Akademik
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Tersusun per Tahun Ajaran dan Semester Kurikulum Merdeka.
                        </p>
                    </div>
                    @if(isset($mapelDiampu) && $mapelDiampu->count() > 0 && $pesertaDidik->rapor && $pesertaDidik->rapor->count() > 0)
                        <x-komponen.ui.tombol
                            tipe="button"
                            varian="primary"
                            ukuran="sm"
                            ikon="pencil"
                            onclick="document.getElementById('modal-input-nilai-murid').showModal()"
                            kelas="min-h-[44px] sm:min-h-0"
                        >
                            Input Nilai Murid Ini
                        </x-komponen.ui.tombol>
                    @endif
                </div>

                @if($pesertaDidik->rapor && $pesertaDidik->rapor->count() > 0)
                    <div class="space-y-5">
                        @foreach($pesertaDidik->rapor as $r)
                            <div class="p-4 bg-surface-base rounded-2xl border border-surface-border">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 mb-3 border-b border-surface-border/80">
                                    <div>
                                        <h4 class="font-bold text-sm text-ink-900 flex items-center gap-2">
                                            <span>Tahun {{ $r->tahunAjaran ? $r->tahunAjaran->nama : '-' }}</span>
                                            <span class="text-slate-300">·</span>
                                            <span class="text-blue-700">Semester {{ ucfirst($r->semester ?? 'Ganjil') }}</span>
                                        </h4>
                                        <p class="text-xs text-muted-500 mt-0.5 font-mono">
                                            Rombel: {{ $r->rombel ? $r->rombel->nama_rombel : '-' }}
                                        </p>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        @if($r->is_terbit)
                                            <span class="px-2.5 py-1 rounded-md text-[11px] font-bold bg-emerald-100 text-emerald-800">
                                                Rapor Resmi Diterbitkan
                                            </span>
                                        @else
                                            <span class="px-2.5 py-1 rounded-md text-[11px] font-bold bg-amber-100 text-amber-800">
                                                Periode Berjalan (Draft)
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                @if($r->nilaiAkademik && $r->nilaiAkademik->count() > 0)
                                    {{-- 1. Tampilan Desktop --}}
                                    <div class="hidden md:block overflow-x-auto">
                                        <table class="w-full text-left text-xs border-collapse">
                                            <thead>
                                                <tr class="text-muted-500 border-b border-surface-border bg-white/50">
                                                    <th class="py-2 px-3">Mata Pelajaran</th>
                                                    <th class="py-2 px-2 text-center">Formatif (Materi)</th>
                                                    <th class="py-2 px-2 text-center">Sumatif (Akhir)</th>
                                                    <th class="py-2 px-2 text-center">Sikap Profil</th>
                                                    <th class="py-2 px-3">Deskripsi Capaian Pembelajaran</th>
                                                    <th class="py-2 px-2 text-center">Tutor</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-surface-border/60">
                                                @foreach($r->nilaiAkademik as $na)
                                                    <tr class="hover:bg-white/80 transition-colors">
                                                        <td class="py-2.5 px-3 font-semibold text-ink-900">
                                                            {{ $na->mataPelajaran ? $na->mataPelajaran->nama_mapel : '-' }}
                                                        </td>
                                                        <td class="py-2.5 px-2 text-center font-mono font-bold text-slate-800">
                                                            {{ $na->nilai_pengetahuan ?? '-' }}
                                                            <span class="text-[10px] text-muted-400 block font-normal">({{ $na->predikat_pengetahuan ?? '-' }})</span>
                                                        </td>
                                                        <td class="py-2.5 px-2 text-center font-mono font-bold text-slate-800">
                                                            {{ $na->nilai_keterampilan ?? '-' }}
                                                            <span class="text-[10px] text-muted-400 block font-normal">({{ $na->predikat_keterampilan ?? '-' }})</span>
                                                        </td>
                                                        <td class="py-2.5 px-2 text-center font-bold">
                                                            <span class="px-2 py-0.5 rounded bg-slate-100 font-mono text-[11px]">
                                                                {{ $na->nilai_sikap ?? '-' }}
                                                            </span>
                                                        </td>
                                                        <td class="py-2.5 px-3 text-muted-600 text-[11px] leading-relaxed max-w-xs break-words">
                                                            {{ $na->deskripsi_capaian ?? '-' }}
                                                        </td>
                                                        <td class="py-2.5 px-2 text-center text-[10px] text-muted-500">
                                                            {{ $na->tutor ? $na->tutor->nama : '-' }}
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>

                                    {{-- 2. Tampilan Mobile (Table-to-Card Pattern) --}}
                                    <div class="block md:hidden space-y-2.5">
                                        @foreach($r->nilaiAkademik as $na)
                                            <div class="p-3 bg-white rounded-xl border border-surface-border space-y-2 text-xs">
                                                <div class="flex items-start justify-between gap-2">
                                                    <h5 class="font-bold text-ink-900">
                                                        {{ $na->mataPelajaran ? $na->mataPelajaran->nama_mapel : '-' }}
                                                    </h5>
                                                    <span class="px-2 py-0.5 rounded bg-slate-100 font-mono font-bold text-[10px]">
                                                        Sikap: {{ $na->nilai_sikap ?? '-' }}
                                                    </span>
                                                </div>
                                                <div class="grid grid-cols-2 gap-2 p-2 bg-slate-50 rounded-lg text-center font-mono">
                                                    <div>
                                                        <span class="text-[10px] text-slate-500 block">Formatif:</span>
                                                        <span class="font-bold text-slate-800">{{ $na->nilai_pengetahuan ?? '-' }} ({{ $na->predikat_pengetahuan ?? '-' }})</span>
                                                    </div>
                                                    <div>
                                                        <span class="text-[10px] text-slate-500 block">Sumatif:</span>
                                                        <span class="font-bold text-slate-800">{{ $na->nilai_keterampilan ?? '-' }} ({{ $na->predikat_keterampilan ?? '-' }})</span>
                                                    </div>
                                                </div>
                                                @if(!empty($na->deskripsi_capaian))
                                                    <p class="text-[11px] text-slate-600 leading-relaxed bg-slate-50/50 p-2 rounded-lg">
                                                        {{ $na->deskripsi_capaian }}
                                                    </p>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-xs text-muted-400 py-3 text-center italic">
                                        Belum ada nilai mata pelajaran yang diinput pada periode rapor ini.
                                    </p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-8 text-center text-muted-400 bg-surface-base rounded-2xl border border-surface-border">
                        <x-komponen.ikon nama="document" kelas="w-10 h-10 mx-auto mb-2 opacity-40" />
                        <h4 class="text-sm font-semibold text-slate-700">Belum Ada Rapor Diterbitkan</h4>
                        <p class="text-xs mt-1">Siswa ini belum memiliki lembar rapor akademik aktif di SIMPIKAT.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Modal Operasional: Input Nilai Asesmen Individual Siswa Ini --}}
    @if(isset($mapelDiampu) && $mapelDiampu->count() > 0 && $pesertaDidik->rapor && $pesertaDidik->rapor->count() > 0)
        <x-komponen.ui.modal-operasional
            id="modal-input-nilai-murid"
            judul="Input Nilai Asesmen: {{ $pesertaDidik->nama_lengkap }}"
            subjudul="Simpan nilai capaian Kurikulum Merdeka secara individual khusus untuk warga belajar ini."
            formAction="{{ route('tutor.warga_belajar.nilai.simpan', $pesertaDidik->id) }}"
            formMethod="POST"
            teksSubmit="Simpan Nilai Asesmen"
            lebar="2xl"
        >
            <div class="space-y-4">
                {{-- Pilihan Periode Rapor / Semester --}}
                <div>
                    <label class="block text-xs font-bold text-ink-900 mb-1">
                        Periode Belajar & Rapor <span class="text-rose-500">*</span>
                    </label>
                    @php
                        $opsiRapor = $pesertaDidik->rapor->map(function($rap) {
                            $tahun = $rap->tahunAjaran ? $rap->tahunAjaran->nama : 'Tahun Ajaran';
                            $rom = $rap->rombel ? ' (' . $rap->rombel->nama_rombel . ')' : '';
                            return [
                                'nilai' => (string)$rap->id,
                                'label' => "{$tahun} - Semester " . ucfirst($rap->semester ?? 'Ganjil') . $rom
                            ];
                        })->toArray();
                    @endphp
                    <x-komponen.ui.dropdown-searchable
                        nama="rapor_akademik_id"
                        :opsi="$opsiRapor"
                        placeholder="Pilih periode rapor..."
                        :diperlukan="true"
                    />
                </div>

                {{-- Pilihan Mata Pelajaran --}}
                <div>
                    <label class="block text-xs font-bold text-ink-900 mb-1">
                        Mata Pelajaran <span class="text-rose-500">*</span>
                    </label>
                    @php
                        $opsiMapel = $mapelDiampu->map(function($mp) {
                            return [
                                'nilai' => (string)$mp->id,
                                'label' => $mp->nama_mapel . ' (' . $mp->kode_mapel . ') - KKM: ' . $mp->kkm
                            ];
                        })->toArray();
                    @endphp
                    <x-komponen.ui.dropdown-searchable
                        nama="mata_pelajaran_id"
                        :opsi="$opsiMapel"
                        placeholder="Pilih mata pelajaran yang diampu..."
                        :diperlukan="true"
                    />
                </div>

                {{-- Nilai Asesmen Formatif & Sumatif --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-ink-900 mb-1">
                            Asesmen Formatif (Materi) <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="number"
                            name="nilai_pengetahuan"
                            min="0"
                            max="100"
                            required
                            placeholder="0-100"
                            inputmode="numeric"
                            class="w-full px-3 py-2 text-xs border border-surface-border rounded-xl bg-white text-ink-900 focus:outline-none focus:border-ink-900 font-mono font-bold"
                        />
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-ink-900 mb-1">
                            Asesmen Sumatif (Akhir) <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="number"
                            name="nilai_keterampilan"
                            min="0"
                            max="100"
                            required
                            placeholder="0-100"
                            inputmode="numeric"
                            class="w-full px-3 py-2 text-xs border border-surface-border rounded-xl bg-white text-ink-900 focus:outline-none focus:border-ink-900 font-mono font-bold"
                        />
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-ink-900 mb-1">
                            Sikap Profil Pelajar <span class="text-rose-500">*</span>
                        </label>
                        <x-komponen.ui.dropdown-searchable
                            nama="nilai_sikap"
                            :opsi="[
                                ['nilai' => 'A', 'label' => 'A (Sangat Baik)'],
                                ['nilai' => 'B', 'label' => 'B (Baik)'],
                                ['nilai' => 'C', 'label' => 'C (Cukup)'],
                                ['nilai' => 'D', 'label' => 'D (Kurang)'],
                            ]"
                            placeholder="Pilih nilai sikap..."
                            nilaiDipilih="A"
                            :diperlukan="true"
                        />
                    </div>
                </div>

                {{-- Deskripsi Capaian Pembelajaran --}}
                <div>
                    <label class="block text-xs font-bold text-ink-900 mb-1">
                        Deskripsi Capaian Pembelajaran (Kurikulum Merdeka)
                    </label>
                    <textarea
                        name="deskripsi_capaian"
                        rows="3"
                        placeholder="Uraikan capaian kompetensi dan perkembangan belajar siswa pada mata pelajaran ini..."
                        class="w-full px-3 py-2 text-xs border border-surface-border rounded-xl bg-white text-ink-900 focus:outline-none focus:border-ink-900 placeholder-muted-400"
                    ></textarea>
                </div>
            </div>
        </x-komponen.ui.modal-operasional>
    @endif
@endsection
