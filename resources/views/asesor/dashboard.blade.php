@extends('layouts.admin')

@section('judul_halaman', 'Dashboard Audit Akreditasi BAN-PDM')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <span>Portal Asesor</span>
        <span>/</span>
        <span class="font-medium text-ink-900">Ringkasan Audit 8 Standar</span>
    </nav>
@endsection

@section('konten')
@php
    $persenGlobal = $totalButir > 0 ? round($totalTerpenuhi / $totalButir * 100) : 0;
    $persenUpload = $totalButirUpload > 0 ? round($totalButirUploadTerunggah / $totalButirUpload * 100) : 0;
    $persenOtomatis = $totalButirOtomatis > 0 ? round($totalButirOtomatisTerpenuhi / $totalButirOtomatis * 100) : 0;
    $tautanStandar = [
        1 => route('asesor.kurikulum', ['tab' => 'skl']),
        2 => route('asesor.kurikulum', ['tab' => 'kurikulum']),
        3 => route('asesor.kurikulum', ['tab' => 'rpp']),
        4 => route('asesor.ptk_sarpras', ['tab' => 'pendidik']),
        5 => route('asesor.ptk_sarpras', ['tab' => 'inventaris']),
        6 => route('asesor.pengelolaan', ['tab' => 'pimpinan']),
        7 => route('asesor.pembiayaan_penilaian', ['tab' => 'pembiayaan']),
        8 => route('asesor.pembiayaan_penilaian', ['tab' => 'penilaian']),
    ];
    $ikonStandar = [
        1 => 'academic',
        2 => 'book',
        3 => 'clipboard-check',
        4 => 'users',
        5 => 'building',
        6 => 'document-check',
        7 => 'wallet',
        8 => 'star',
    ];
@endphp

<div class="space-y-6">
    {{-- Banner Mode Audit Read-Only --}}
    <div class="rounded-2xl border border-indigo-200 bg-indigo-50/80 p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-start gap-3">
            <div class="w-10 h-10 rounded-xl bg-indigo-600 text-white flex items-center justify-center shrink-0">
                <x-komponen.ikon nama="shield" kelas="w-5 h-5" />
            </div>
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-indigo-100 text-indigo-800 border border-indigo-200">
                        Mode Audit Asesor (Hanya Lihat)
                    </span>
                    @if($tahunAjaranAktif)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-white text-slate-700 border border-slate-200">
                            Tahun Ajaran: {{ $tahunAjaranAktif->nama }} ({{ ucfirst((string) ($tahunAjaranAktif->semester ?? 'aktif')) }})
                        </span>
                    @endif
                </div>
                <p class="text-xs sm:text-sm text-indigo-950 mt-1.5 leading-relaxed">
                    Seluruh data kepatuhan 8 Standar Nasional Pendidikan (72 Butir BAN-PDM) bersumber langsung secara waktu nyata dari basis data operasional SIMPIKAT. Akses akun Anda bersifat hanya lihat (read-only) demi menjaga integritas bukti audit.
                </p>
            </div>
        </div>
        <div class="flex flex-col sm:flex-row sm:items-center gap-2.5 w-full sm:w-auto shrink-0">
            <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.butir') }}" varian="primary" ukuran="sm" ikon="clipboard-document-list" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                Matriks 72 Butir
            </x-komponen.ui.tombol>
            <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.cetak_audit') }}" varian="secondary" ukuran="sm" ikon="printer" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                Cetak Audit A4
            </x-komponen.ui.tombol>
        </div>
    </div>

    {{-- Header & Skor Kepatuhan Global --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <div class="lg:col-span-5 rounded-2xl bg-slate-900 text-white p-6 flex flex-col justify-between shadow-sm">
            <div>
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-300">Kesiapan Akreditasi Global</span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-white/10 text-xs font-mono font-bold text-amber-300">
                        {{ $totalTerpenuhi }}/{{ $totalButir }} Butir
                    </span>
                </div>
                <div class="mt-4 flex items-baseline gap-3">
                    <span class="text-4xl sm:text-5xl font-mono font-extrabold tracking-tight">{{ $persenGlobal }}%</span>
                    <span class="text-xs text-slate-300">
                        ({{ $totalBelumLengkap }} butir belum dilengkapi)
                    </span>
                </div>
                <div class="mt-4 w-full h-3 rounded-full bg-white/15 overflow-hidden">
                    <div class="h-full rounded-full bg-emerald-400 transition-all duration-500" style="width: {{ min(100, max(0, $persenGlobal)) }}%"></div>
                </div>
            </div>

            <div class="mt-6 grid grid-cols-2 gap-3 pt-5 border-t border-white/10">
                <div class="rounded-xl bg-white/5 p-3">
                    <div class="text-[11px] font-semibold text-slate-300">Bukti Fisik Upload</div>
                    <div class="mt-1 text-lg font-mono font-bold text-white">{{ $totalButirUploadTerunggah }}/{{ $totalButirUpload }}</div>
                    <div class="text-[11px] text-emerald-300 font-medium">{{ $persenUpload }}% terunggah</div>
                </div>
                <div class="rounded-xl bg-white/5 p-3">
                    <div class="text-[11px] font-semibold text-slate-300">Otomatis Data Sistem</div>
                    <div class="mt-1 text-lg font-mono font-bold text-white">{{ $totalButirOtomatisTerpenuhi }}/{{ $totalButirOtomatis }}</div>
                    <div class="text-[11px] text-amber-300 font-medium">{{ $persenOtomatis }}% terpenuhi</div>
                </div>
            </div>
        </div>

        {{-- Identitas Legal Satuan Pendidikan --}}
        <div class="lg:col-span-7 rounded-2xl bg-white border border-slate-200 p-5 sm:p-6 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-slate-100">
                    <div>
                        <h1 class="text-lg sm:text-xl font-bold text-ink-900">{{ $identitasLembaga['nama_lembaga'] }}</h1>
                        <p class="text-xs text-muted-600 mt-0.5">Identitas Legal &amp; Profil Satuan Pendidikan Kesetaraan (Paket A, B, C)</p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200 self-start sm:self-auto">
                        <x-komponen.ikon nama="badge-check" kelas="w-4 h-4" />
                        Akreditasi: {{ $identitasLembaga['status_akreditasi'] ?: '-' }}
                    </span>
                </div>

                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4 text-xs">
                    <div class="rounded-xl bg-slate-50 border border-slate-100 p-3">
                        <dt class="text-muted-500 font-semibold uppercase tracking-wide text-[10px]">NPSN</dt>
                        <dd class="font-mono font-bold text-sm text-ink-900 mt-0.5">{{ $identitasLembaga['npsn'] ?: '-' }}</dd>
                    </div>
                    <div class="rounded-xl bg-slate-50 border border-slate-100 p-3">
                        <dt class="text-muted-500 font-semibold uppercase tracking-wide text-[10px]">Izin Operasional</dt>
                        <dd class="font-semibold text-ink-900 mt-0.5 break-words">{{ $identitasLembaga['ijin_operasional'] ?: '-' }}</dd>
                    </div>
                    <div class="rounded-xl bg-slate-50 border border-slate-100 p-3">
                        <dt class="text-muted-500 font-semibold uppercase tracking-wide text-[10px]">Kepala Satuan Pendidikan</dt>
                        <dd class="font-semibold text-ink-900 mt-0.5">{{ $identitasLembaga['kepala_sekolah'] ?: '-' }}</dd>
                        @if(!empty($identitasLembaga['nip_kepala_sekolah']) && $identitasLembaga['nip_kepala_sekolah'] !== '-')
                            <div class="text-[11px] font-mono text-muted-500 mt-0.5">NIP/NUPTK: {{ $identitasLembaga['nip_kepala_sekolah'] }}</div>
                        @endif
                    </div>
                    <div class="rounded-xl bg-slate-50 border border-slate-100 p-3">
                        <dt class="text-muted-500 font-semibold uppercase tracking-wide text-[10px]">Alamat Lembaga</dt>
                        <dd class="font-medium text-ink-900 mt-0.5 leading-snug">{{ $identitasLembaga['alamat_lembaga'] ?: '-' }}</dd>
                    </div>
                </dl>
            </div>

            <div class="mt-4 pt-3 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                <div>
                    <div class="font-bold text-ink-900 mb-1">Visi Lembaga</div>
                    <p class="text-muted-600 leading-relaxed line-clamp-3">
                        {{ $identitasLembaga['visi'] !== '' ? $identitasLembaga['visi'] : 'Belum diisi pada Pengaturan CMS.' }}
                    </p>
                </div>
                <div>
                    <div class="font-bold text-ink-900 mb-1">Misi Lembaga</div>
                    <p class="text-muted-600 leading-relaxed line-clamp-3">
                        {{ $identitasLembaga['misi'] !== '' ? $identitasLembaga['misi'] : 'Belum diisi pada Pengaturan CMS.' }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Statistik Makro Lembaga (Agregat Bebas PII) --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3.5">
        <div class="rounded-2xl bg-white border border-slate-200 p-4">
            <div class="text-[11px] font-semibold text-muted-500">Murid Aktif</div>
            <div class="mt-1.5 text-2xl font-mono font-bold text-ink-900">{{ number_format((int) ($ringkasanMurid['murid_aktif'] ?? 0)) }}</div>
            <div class="text-[11px] text-muted-500 mt-0.5">Lulusan: {{ number_format((int) ($ringkasanMurid['murid_lulus'] ?? 0)) }}</div>
        </div>
        <div class="rounded-2xl bg-white border border-slate-200 p-4">
            <div class="text-[11px] font-semibold text-muted-500">Pendidik (Tutor)</div>
            <div class="mt-1.5 text-2xl font-mono font-bold text-ink-900">{{ number_format((int) ($ringkasanPtk['total_tutor'] ?? 0)) }}</div>
            <div class="text-[11px] text-emerald-700 mt-0.5">S1/D4+: {{ number_format((int) ($ringkasanPtk['tutor_s1_keatas'] ?? 0)) }}</div>
        </div>
        <div class="rounded-2xl bg-white border border-slate-200 p-4">
            <div class="text-[11px] font-semibold text-muted-500">Rombel Aktif</div>
            <div class="mt-1.5 text-2xl font-mono font-bold text-ink-900">{{ number_format((int) ($ringkasanPtk['total_rombel'] ?? 0)) }}</div>
            <div class="text-[11px] text-muted-500 mt-0.5">Paket A, B, C</div>
        </div>
        <div class="rounded-2xl bg-white border border-slate-200 p-4">
            <div class="text-[11px] font-semibold text-muted-500">e-Rapor Disahkan</div>
            <div class="mt-1.5 text-2xl font-mono font-bold text-ink-900">{{ number_format((int) ($ringkasanRapor['disahkan'] ?? 0)) }}</div>
            <div class="text-[11px] text-muted-500 mt-0.5">dari {{ number_format((int) ($ringkasanRapor['total'] ?? 0)) }} rapor</div>
        </div>
        <div class="rounded-2xl bg-white border border-slate-200 p-4">
            <div class="text-[11px] font-semibold text-muted-500">Bundel LPJ BOSP</div>
            <div class="mt-1.5 text-2xl font-mono font-bold text-ink-900">{{ number_format((int) ($ringkasanKeuangan['bosp']['total_bundel'] ?? 0)) }}</div>
            <div class="text-[11px] text-emerald-700 mt-0.5">Sah Kepsek: {{ number_format((int) ($ringkasanKeuangan['bosp']['disahkan'] ?? 0)) }}</div>
        </div>
        <div class="rounded-2xl bg-white border border-slate-200 p-4">
            <div class="text-[11px] font-semibold text-muted-500">Saldo Kas &amp; Bank</div>
            <div class="mt-1.5 text-base sm:text-lg font-mono font-bold text-ink-900 truncate" title="Rp {{ number_format((float) ($ringkasanKeuangan['saldo_kas_bank'] ?? 0), 0, ',', '.') }}">
                Rp {{ number_format((float) ($ringkasanKeuangan['saldo_kas_bank'] ?? 0), 0, ',', '.') }}
            </div>
            <div class="text-[11px] text-muted-500 mt-0.5">Agregat likuid</div>
        </div>
    </div>

    {{-- Grid Progres 8 Standar Nasional Pendidikan --}}
    <div class="rounded-2xl bg-white border border-slate-200 p-5 sm:p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5">
            <div>
                <h2 class="text-base sm:text-lg font-bold text-ink-900">Peta Kesiapan 8 Standar Nasional Pendidikan (SNP)</h2>
                <p class="text-xs text-muted-600 mt-0.5">Klik kartu standar di bawah ini untuk memverifikasi bukti operasional secara langsung pada sub-modul terkait.</p>
            </div>
            <span class="text-xs font-mono font-semibold text-muted-500">SSOT Terintegrasi 6 Peran</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($progressStandar as $noStandar => $info)
                @php
                    $persen = (int) ($info['persen'] ?? 0);
                    $warnaBar = $persen >= 80 ? 'bg-emerald-500' : ($persen >= 50 ? 'bg-amber-500' : 'bg-rose-500');
                    $warnaBadge = $persen >= 80 ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : ($persen >= 50 ? 'bg-amber-50 text-amber-800 border-amber-200' : 'bg-rose-50 text-rose-800 border-rose-200');
                @endphp
                <a href="{{ $tautanStandar[$noStandar] ?? route('asesor.butir') }}" class="group rounded-2xl border border-slate-200 bg-slate-50/40 hover:bg-white hover:border-indigo-300 hover:shadow-sm transition-all p-4 flex flex-col justify-between">
                    <div>
                        <div class="flex items-start justify-between gap-2">
                            <div class="w-9 h-9 rounded-xl bg-white border border-slate-200 text-slate-700 group-hover:text-indigo-700 group-hover:border-indigo-200 flex items-center justify-center shrink-0">
                                <x-komponen.ikon :nama="$ikonStandar[$noStandar] ?? 'shield'" kelas="w-4 h-4" />
                            </div>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-mono font-bold border {{ $warnaBadge }}">
                                {{ $persen }}%
                            </span>
                        </div>
                        <div class="mt-3 text-[11px] font-bold uppercase tracking-wide text-indigo-700">Standar {{ $noStandar }}</div>
                        <h3 class="text-sm font-bold text-ink-900 mt-0.5 leading-snug group-hover:text-indigo-900">{{ $info['label'] }}</h3>
                    </div>

                    <div class="mt-4">
                        <div class="w-full h-2 rounded-full bg-slate-200 overflow-hidden">
                            <div class="h-full rounded-full {{ $warnaBar }}" style="width: {{ min(100, max(0, $persen)) }}%"></div>
                        </div>
                        <div class="mt-2.5 flex items-center justify-between text-[11px] text-muted-600">
                            <span class="font-mono font-semibold">{{ $info['terpenuhi'] }}/{{ $info['total'] }} butir</span>
                            <span class="inline-flex items-center gap-1 font-semibold text-indigo-700 group-hover:translate-x-0.5 transition-transform">
                                Periksa
                                <x-komponen.ikon nama="arrow-right" kelas="w-3.5 h-3.5" />
                            </span>
                        </div>
                        <div class="mt-1 text-[10px] text-muted-500">
                            Upload: {{ $info['upload_terunggah'] }}/{{ $info['jumlah_upload'] }} | Sistem: {{ $info['otomatis_terpenuhi'] }}/{{ $info['jumlah_otomatis'] }}
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>

    {{-- Ringkasan Temuan Butir Belum Lengkap --}}
    <div class="rounded-2xl bg-white border border-slate-200 p-5 sm:p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
            <div>
                <h2 class="text-base sm:text-lg font-bold text-ink-900">Ringkasan Butir Belum Terpenuhi ({{ count($butirBelumLengkap) }})</h2>
                <p class="text-xs text-muted-600 mt-0.5">Daftar objektif butir instrumen yang belum memiliki bukti fisik terunggah maupun catatan sistem aktual.</p>
            </div>
            <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.butir') }}" varian="secondary" ukuran="sm" ikon="eye" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                Lihat Semua 72 Butir
            </x-komponen.ui.tombol>
        </div>

        @if(empty($butirBelumLengkap))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 flex items-center gap-3 text-emerald-900 text-xs sm:text-sm">
                <x-komponen.ikon nama="check-circle" kelas="w-5 h-5 text-emerald-600 shrink-0" />
                <span>Seluruh 72 butir instrumen 8 Standar Akreditasi BAN-PDM telah terpenuhi secara objektif.</span>
            </div>
        @else
            {{-- Tampilan Desktop --}}
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-muted-500 bg-slate-50/70">
                            <th class="py-3 px-3">Butir</th>
                            <th class="py-3 px-3">Standar &amp; Indikator</th>
                            <th class="py-3 px-3">Jenis Bukti</th>
                            <th class="py-3 px-3">Catatan Kekurangan</th>
                            <th class="py-3 px-3 text-right">Rujukan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach(array_slice($butirBelumLengkap, 0, 10) as $item)
                            <tr class="hover:bg-slate-50/60">
                                <td class="py-3 px-3 font-mono font-bold text-ink-900 whitespace-nowrap">#{{ $item['butir'] }}</td>
                                <td class="py-3 px-3">
                                    <div class="font-bold text-ink-900">{{ $item['judul'] }}</div>
                                    <div class="text-[11px] text-muted-500">Standar {{ $item['standar'] }}: {{ $item['nama_standar'] }}</div>
                                </td>
                                <td class="py-3 px-3 whitespace-nowrap">
                                    @if($item['perlu_upload'])
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">Bukti Fisik Upload</span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-700 border border-slate-200">Data Sistem</span>
                                    @endif
                                </td>
                                <td class="py-3 px-3 text-muted-600 max-w-md">{{ $item['syarat'] }}</td>
                                <td class="py-3 px-3 text-right whitespace-nowrap">
                                    @if(!empty($item['sub_modul']['url']))
                                        <x-komponen.ui.tombol tipe="link" href="{{ $item['sub_modul']['url'] }}" varian="action-view" ukuran="xs" ikon="eye">
                                            Periksa
                                        </x-komponen.ui.tombol>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Tampilan Kartu Mobile --}}
            <div class="block md:hidden space-y-3">
                @foreach(array_slice($butirBelumLengkap, 0, 10) as $item)
                    <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4 space-y-2.5">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <span class="font-mono text-xs font-bold text-indigo-700">Butir #{{ $item['butir'] }}</span>
                                <h3 class="text-sm font-bold text-ink-900 mt-0.5">{{ $item['judul'] }}</h3>
                                <div class="text-[11px] text-muted-500">Standar {{ $item['standar'] }}: {{ $item['nama_standar'] }}</div>
                            </div>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold shrink-0 {{ $item['perlu_upload'] ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-slate-100 text-slate-700 border border-slate-200' }}">
                                {{ $item['perlu_upload'] ? 'Upload' : 'Sistem' }}
                            </span>
                        </div>
                        <p class="text-xs text-muted-600 leading-relaxed">{{ $item['syarat'] }}</p>
                        @if(!empty($item['sub_modul']['url']))
                            <x-komponen.ui.tombol tipe="link" href="{{ $item['sub_modul']['url'] }}" varian="secondary" ukuran="sm" ikon="eye" kelas="w-full justify-center min-h-[44px]">
                                Periksa {{ $item['sub_modul']['nama'] ?? 'Sub-Modul' }}
                            </x-komponen.ui.tombol>
                        @endif
                    </div>
                @endforeach
            </div>

            @if(count($butirBelumLengkap) > 10)
                <p class="text-xs text-muted-500 mt-4">
                    Menampilkan 10 dari {{ count($butirBelumLengkap) }} butir yang belum terpenuhi. Buka menu <strong>Matriks 72 Butir</strong> untuk peninjauan dan penyaringan lengkap.
                </p>
            @endif
        @endif
    </div>
</div>
@endsection
