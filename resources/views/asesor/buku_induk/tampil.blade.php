@extends('layouts.admin')

@section('judul_halaman', "Buku Induk: {$siswa->nama_lengkap}")

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('asesor.dashboard') }}" class="hover:text-ink-900">Asesor</a>
        <span>/</span>
        <a href="{{ route('asesor.buku_induk.index') }}" class="hover:text-ink-900">Buku Induk</a>
        <span>/</span>
        <span class="font-medium text-ink-900">{{ $siswa->nama_lengkap }}</span>
    </nav>
@endsection

@section('konten')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <div class="text-[10px] font-bold uppercase tracking-wider text-muted-400 mb-1">
                Lembar Kearsipan Register Negara (A - L)
            </div>
            <h1 class="text-2xl font-serif italic text-ink-900">
                {{ $siswa->nama_lengkap }} ({{ $siswa->nomor_register }})
            </h1>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('asesor.buku_induk.index') }}" class="btn-secondary">
                ← Kembali ke Daftar Siswa
            </a>
        </div>
    </div>

    {{-- Kartu Ringkasan Status --}}
    <div class="bg-white border border-surface-border p-6 rounded-3xl shadow-xs mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-navy-950 text-white flex items-center justify-center font-extrabold text-lg">
                {{ substr($siswa->nama_lengkap, 0, 1) }}
            </div>
            <div>
                <h3 class="font-bold text-base text-ink-900">{{ $siswa->nama_lengkap }}</h3>
                <div class="text-xs text-muted-600">
                    {{ $siswa->program_pendidikan }} • Kelas {{ $siswa->tingkat_kelas }} • NISN: {{ $siswa->nisn ?? '-' }} • NIK: {{ $siswa->nik }}
                </div>
            </div>
        </div>
        <div>
            @if($siswa->is_dikunci)
                <span class="text-xs font-bold text-purple-700 bg-purple-50 px-3 py-1 rounded-full border border-purple-200">
                    🔒 Arsip Terverifikasi & Terkunci
                </span>
            @else
                <span class="text-xs font-bold text-amber-700 bg-amber-50 px-3 py-1 rounded-full border border-amber-200">
                    Draf Terbuka
                </span>
            @endif
        </div>
    </div>

    {{-- Tab Lembar Data A - L --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        {{-- Lembar A & B: Identitas & Domisili --}}
        <div class="bg-white border border-surface-border p-6 rounded-3xl shadow-xs space-y-4">
            <h3 class="font-bold text-xs uppercase tracking-wider text-slate-900 border-b border-surface-border pb-3">
                Lembar A & B: Identitas Siswa & Domisili
            </h3>
            <div class="grid grid-cols-2 gap-3 text-xs">
                <div>
                    <span class="text-[10px] font-bold text-muted-400 uppercase block">Jenis Kelamin</span>
                    <span class="font-semibold text-ink-900">{{ $siswa->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-muted-400 uppercase block">Tempat, Tgl Lahir</span>
                    <span class="font-semibold text-ink-900">{{ $siswa->tempat_lahir }}, {{ $siswa->tanggal_lahir?->translatedFormat('d F Y') }}</span>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-muted-400 uppercase block">Agama</span>
                    <span class="font-semibold text-ink-900">{{ $siswa->agama ?? 'Islam' }}</span>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-muted-400 uppercase block">Nomor WhatsApp</span>
                    <span class="font-semibold text-ink-900">{{ $siswa->nomor_wa ?? '-' }}</span>
                </div>
                <div class="col-span-2">
                    <span class="text-[10px] font-bold text-muted-400 uppercase block">Alamat Lengkap</span>
                    <span class="font-semibold text-ink-900">{{ $siswa->alamat_lengkap ?? '-' }}</span>
                </div>
            </div>
        </div>

        {{-- Lembar E, F & G: Orang Tua / Wali --}}
        <div class="bg-white border border-surface-border p-6 rounded-3xl shadow-xs space-y-4">
            <h3 class="font-bold text-xs uppercase tracking-wider text-slate-900 border-b border-surface-border pb-3">
                Lembar E, F, G: Data Orang Tua & Wali
            </h3>
            <div class="grid grid-cols-2 gap-3 text-xs">
                <div>
                    <span class="text-[10px] font-bold text-muted-400 uppercase block">Nama Ibu Kandung</span>
                    <span class="font-semibold text-ink-900">{{ $siswa->nama_ibu_kandung ?? '-' }}</span>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-muted-400 uppercase block">Nama Ayah Kandung</span>
                    <span class="font-semibold text-ink-900">{{ $siswa->nama_ayah_kandung ?? '-' }}</span>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-muted-400 uppercase block">Pekerjaan Orang Tua</span>
                    <span class="font-semibold text-ink-900">{{ $siswa->pekerjaan_orangtua ?? '-' }}</span>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-muted-400 uppercase block">No. WA Orang Tua / Wali</span>
                    <span class="font-semibold text-ink-900">{{ $siswa->nomor_wa_orangtua ?? '-' }}</span>
                </div>
            </div>
        </div>

        {{-- Lembar J: Rapor Akademik & Nilai --}}
        <div class="bg-white border border-surface-border p-6 rounded-3xl shadow-xs space-y-4 md:col-span-2">
            <h3 class="font-bold text-xs uppercase tracking-wider text-slate-900 border-b border-surface-border pb-3 flex items-center justify-between">
                <span>Lembar J: Riwayat e-Rapor & Capaian Belajar</span>
                <span class="text-[11px] font-bold text-muted-600">Total: {{ $siswa->raporAkademik->count() }} Semester</span>
            </h3>

            @if($siswa->raporAkademik->count() > 0)
                <div class="divide-y divide-surface-border">
                    @foreach($siswa->raporAkademik as $rapor)
                        <div class="py-3 flex items-center justify-between gap-4">
                            <div>
                                <span class="font-bold text-xs text-ink-900">
                                    Tahun Ajaran: {{ $rapor->tahunAjaran?->nama ?? '-' }} (Semester {{ ucfirst($rapor->tahunAjaran?->semester ?? 'Ganjil') }})
                                </span>
                                <div class="text-[11px] text-muted-600">
                                    Kehadiran: Hadir {{ $rapor->hadir }} hari • Sakit {{ $rapor->sakit }} • Izin {{ $rapor->izin }} • Alpa {{ $rapor->alpa }} • Nilai Mapel: {{ $rapor->nilaiAkademik->count() }} Matpel
                                </div>
                            </div>
                            <div>
                                <a href="{{ route('asesor.buku_induk.rapor', [$siswa->id, $rapor->id]) }}" class="btn-secondary text-xs">
                                    Lihat Lembar Rapor →
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-muted-600 italic">Belum ada rapor semester yang diterbitkan untuk warga belajar ini.</p>
            @endif
        </div>
    </div>
@endsection
