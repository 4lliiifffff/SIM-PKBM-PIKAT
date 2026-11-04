@extends('layouts.admin')

@section('judul_halaman', 'Buku Induk - ' . $murid->nama_lengkap)

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-ink-900 transition-colors">Admin</a>
        <span>/</span>
        <a href="{{ route('admin.buku_induk.index') }}" class="hover:text-ink-900 transition-colors">Buku Induk</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">Profil Murid</span>
    </nav>
@endsection

@section('konten')
    <div x-data="{ tab: '{{ request('tab', 'buku_induk') }}' }">
        {{-- Flash Info Kredensial Baru Diterbitkan --}}
        @if(session('kredensial_dibuat'))
            @php $kred = session('kredensial_dibuat'); @endphp
            <div class="mb-6 p-6 rounded-2xl bg-white border border-surface-border shadow-xs flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                <div class="space-y-2">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <h3 class="text-sm font-bold text-ink-900 uppercase tracking-wider">
                            Akun SIMPIKAT Otomatis Diterbitkan
                        </h3>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div class="p-3 rounded-xl bg-surface-base border border-surface-border">
                            <p class="font-bold text-ink-900 mb-1 flex items-center gap-1.5"><x-komponen.ikon nama="academic" kelas="w-4 h-4 text-navy-800" /> Akun Murid</p>
                            <p class="text-muted-600">Username: <span class="font-mono font-bold text-ink-900">{{ $kred['murid']['username'] }}</span></p>
                            <p class="text-muted-600">Password: <span class="font-mono font-bold text-ink-900">{{ $kred['murid']['password'] }}</span></p>
                        </div>
                        @if(!empty($kred['wali']))
                            <div class="p-3 rounded-xl bg-surface-base border border-surface-border">
                                <p class="font-bold text-ink-900 mb-1 flex items-center gap-1.5"><x-komponen.ikon nama="users" kelas="w-3.5 h-3.5" /> Akun Orang Tua / Wali</p>
                                <p class="text-muted-600">Username: <span class="font-mono font-bold text-ink-900">{{ $kred['wali']['username'] }}</span></p>
                                @if(isset($kred['wali']['password']))
                                    <p class="text-muted-600">Password: <span class="font-mono font-bold text-ink-900">{{ $kred['wali']['password'] }}</span></p>
                                @endif
                                <p class="text-[10px] text-emerald-600 font-semibold mt-0.5">{{ $kred['wali']['tipe'] ?? 'Tertaut ke Murid' }}</p>
                            </div>
                        @endif
                    </div>
                </div>
                <div>
                    @php
                        $pesanWa = "Halo! Berikut informasi akun login resmi SIMPIKAT PKBM Pintar Berbakat:\n\n"
                            . "🎓 *AKUN MURID*\nNama: {$kred['murid']['nama']}\nUsername: {$kred['murid']['username']}\nPassword: {$kred['murid']['password']}\nPortal: " . url('/portal/masuk');
                        if (!empty($kred['wali']) && isset($kred['wali']['password'])) {
                            $pesanWa .= "\n\n👨‍👩‍👧 *AKUN ORANG TUA / WALI*\nUsername: {$kred['wali']['username']}\nPassword: {$kred['wali']['password']}\nPortal: " . url('/portal/masuk');
                        }
                    @endphp
                    <button type="button"
                            onclick="navigator.clipboard.writeText(`{{ addslashes($pesanWa) }}`).then(() => window.notifikasi.sukses('Teks informasi akun berhasil disalin ke clipboard! Siap dikirim ke WhatsApp orang tua/murid.', 'Berhasil Disalin'))"
                            class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl text-xs font-bold uppercase tracking-wider transition-colors shadow-2xs">
                        <x-komponen.ikon nama="whatsapp" kelas="w-4 h-4" /> Salin Info Akun ke WA
                    </button>
                </div>
            </div>
        @endif

        {{-- Banner Notifikasi Khusus Murid Pindahan & Konfirmasi Dapodik --}}
        @if($murid->is_pindahan)
            @if($murid->is_pindahan_belum_dikonfirmasi)
                <div class="mb-6 p-5 sm:p-6 rounded-2xl bg-amber-50/90 border border-amber-200 shadow-xs flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div class="flex items-start gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center shrink-0 border border-amber-200 mt-0.5">
                            <x-komponen.ikon nama="exclamation" kelas="w-5 h-5" />
                        </div>
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="text-xs sm:text-sm font-bold text-amber-900 uppercase tracking-wider">
                                    Murid Pindahan Belum Dikonfirmasi ke Dapodik
                                </h3>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-amber-200 text-amber-800">
                                    Kelas {{ $murid->tingkat_kelas }} (Sesuai Rombel)
                                </span>
                            </div>
                            <p class="text-xs text-amber-800 leading-relaxed">
                                Murid ini pindahan dari <span class="font-bold text-amber-950">{{ $murid->pindahan_dari_sekolah }}</span> dan ditempatkan aktif di <span class="font-bold text-amber-950">Kelas {{ $murid->tingkat_kelas }}</span> sesuai rombelnya. Status verifikasi mutasi Dapodik berstatus belum dikonfirmasi sambil menunggu verifikasi berkas mutasi dan rapor dari dinas.
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <button type="button"
                                @click="tab = 'dapodik'"
                                class="inline-flex items-center gap-2 px-4 py-2.5 bg-amber-700 hover:bg-amber-800 text-white rounded-xl text-xs font-bold uppercase tracking-wider transition-colors shadow-2xs cursor-pointer">
                            <x-komponen.ikon nama="clipboard-document-check" kelas="w-4 h-4" /> Kelola Konfirmasi Dapodik
                        </button>
                    </div>
                </div>
            @else
                <div class="mb-6 p-5 sm:p-6 rounded-2xl bg-emerald-50/90 border border-emerald-200 shadow-xs flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div class="flex items-start gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0 border border-emerald-200 mt-0.5">
                            <x-komponen.ikon nama="check" kelas="w-5 h-5" />
                        </div>
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="text-xs sm:text-sm font-bold text-emerald-900 uppercase tracking-wider">
                                    Status Mutasi Dapodik: Terkonfirmasi Sah
                                </h3>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-emerald-200 text-emerald-900">
                                    Resmi Kelas {{ $murid->tingkat_kelas }}
                                </span>
                            </div>
                            <p class="text-xs text-emerald-800 leading-relaxed">
                                Mutasi dari <span class="font-bold text-emerald-950">{{ $murid->pindahan_dari_sekolah }}</span> telah diverifikasi dan disahkan ke Dapodik dengan Nomor Surat: <span class="font-mono font-bold text-emerald-950">{{ $murid->nomor_surat_konfirmasi_dapodik ?? '-' }}</span> pada tanggal {{ $murid->tanggal_konfirmasi_dapodik ? $murid->tanggal_konfirmasi_dapodik->translatedFormat('d F Y') : '-' }}.
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <button type="button"
                                @click="tab = 'dapodik'"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl text-xs font-bold tracking-wider transition-colors shadow-2xs cursor-pointer">
                            <x-komponen.ikon nama="document-text" kelas="w-4 h-4" /> Detail Dokumen
                        </button>
                    </div>
                </div>
            @endif
        @endif

        {{-- Header Halaman --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
            <div class="flex items-center gap-4">
                @if($murid->pasfoto_url)
                    <img src="{{ asset('storage/' . $murid->pasfoto_url) }}" alt="Pasfoto" class="w-16 h-16 object-cover rounded-xl border border-surface-border shadow-sm flex-shrink-0">
                @else
                    <div class="w-16 h-16 rounded-xl border border-surface-border bg-surface-muted flex items-center justify-center text-2xl flex-shrink-0">
                        <x-komponen.ikon nama="user" kelas="w-8 h-8 text-muted-400" />
                    </div>
                @endif
                <div>
                    <div class="flex items-center gap-2">
                        <span class="font-mono text-xs text-muted-600 font-semibold">{{ $murid->nomor_register }}</span>
                        @if($murid->is_dikunci)
                            <span class="px-2 py-0.5 rounded-full text-[9px] font-bold uppercase bg-status-success-bg text-status-success border border-status-success-border">
                                <span class="inline-flex items-center gap-1"><x-komponen.ikon nama="lock" kelas="w-3.5 h-3.5" /> Sah & Dikunci</span>
                            </span>
                        @else
                            <span class="px-2 py-0.5 rounded-full text-[9px] font-bold uppercase bg-status-warning-bg text-status-warning border border-status-warning-border">
                                <span class="inline-flex items-center gap-1"><x-komponen.ikon nama="edit" kelas="w-3 h-3" /> Draft / Terbuka</span>
                            </span>
                        @endif
                        @if($murid->is_pindahan)
                            @if($murid->is_pindahan_belum_dikonfirmasi)
                                <span class="px-2 py-0.5 rounded-full text-[9px] font-bold uppercase bg-amber-100 text-amber-800 border border-amber-300">
                                    Pindahan (Menunggu Konfirmasi Dapodik)
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-[9px] font-bold uppercase bg-emerald-100 text-emerald-800 border border-emerald-300">
                                    Pindahan Sah (Dapodik Terverifikasi)
                                </span>
                            @endif
                        @endif
                    </div>
                    <h1 class="text-3xl sm:text-4xl font-serif italic text-ink-900 tracking-tight mt-1">
                        {{ $murid->nama_lengkap }}
                    </h1>
                    <p class="text-xs sm:text-sm text-muted-600 font-medium mt-0.5">
                        Terdaftar pada program <span class="font-semibold text-ink-900">{{ $murid->program_pendidikan }}</span> (Kelas {{ $murid->tingkat_kelas }}).
                    </p>
                    <div class="flex flex-wrap items-center gap-2 mt-2.5 text-xs">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-surface-muted border border-surface-border font-mono text-ink-900 font-semibold" title="Nomor Induk Murid (NIS Lokal)">
                            <span class="text-muted-500 font-sans text-[10px] uppercase font-bold">NIS:</span> {{ $murid->nomor_induk ?: '-' }}
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-surface-muted border border-surface-border font-mono text-ink-900 font-semibold" title="Nomor Induk Kependudukan (NIK)">
                            <span class="text-muted-500 font-sans text-[10px] uppercase font-bold">NIK:</span> {{ $murid->nik ?: '-' }}
                        </span>
                        @if($murid->nisn)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-50 border border-emerald-200 font-mono text-emerald-800 font-semibold" title="Nomor Induk Murid Nasional (NISN)">
                                <span class="text-emerald-700 font-sans text-[10px] uppercase font-bold">NISN:</span> {{ $murid->nisn }}
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-amber-50 border border-amber-200 text-amber-800 font-semibold text-[11px]" title="Antrean Approval Murid Baru">
                                <span class="text-amber-700 font-sans text-[10px] uppercase font-bold">NISN:</span> Belum Terbit (Antrean Approval)
                            </span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <x-komponen.ui.tombol tautan="{{ route('admin.buku_induk.cetak', $murid->id) }}" target="_blank" varian="primary" ukuran="sm" ikon="printer">
                    Cetak Buku Induk
                </x-komponen.ui.tombol>
                <x-komponen.ui.tombol tautan="{{ route('admin.buku_induk.edit', $murid->id) }}" varian="secondary" ukuran="sm" ikon="edit">
                    Edit Data
                </x-komponen.ui.tombol>
                <form method="POST" action="{{ route('admin.buku_induk.kunci', $murid->id) }}" class="inline">
                    @csrf
                    <x-komponen.ui.tombol tipe="submit" varian="{{ $murid->is_dikunci ? 'amber' : 'emerald' }}" ukuran="sm" ikon="{{ $murid->is_dikunci ? 'unlock' : 'lock' }}">
                        {{ $murid->is_dikunci ? 'Buka Kunci Berkas' : 'Kunci Berkas & Sahkan' }}
                    </x-komponen.ui.tombol>
                </form>
                <x-komponen.ui.tombol tautan="{{ route('admin.buku_induk.index') }}" varian="ghost" ukuran="sm" ikon="arrow-left">
                    Kembali
                </x-komponen.ui.tombol>
            </div>
        </div>

        {{-- Tab Switcher --}}
        <div class="flex border-b border-surface-border gap-2 mb-6 overflow-x-auto">
            <button type="button" @click="tab = 'buku_induk'" :class="tab === 'buku_induk' ? 'border-ink-900 text-ink-900' : 'border-transparent text-muted-600 hover:text-ink-900'"
                    class="px-4 py-2.5 text-xs font-bold uppercase tracking-wider border-b-2 transition-all whitespace-nowrap cursor-pointer">
                Identitas Buku Induk (A-L)
            </button>
            <button type="button" @click="tab = 'dapodik'" :class="tab === 'dapodik' ? 'border-ink-900 text-ink-900' : 'border-transparent text-muted-600 hover:text-ink-900'"
                    class="px-4 py-2.5 text-xs font-bold uppercase tracking-wider border-b-2 transition-all whitespace-nowrap cursor-pointer flex items-center gap-1.5">
                <span>Konfirmasi Dapodik & Mutasi</span>
                @if($murid->is_pindahan)
                    @if($murid->is_pindahan_belum_dikonfirmasi)
                        <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                    @else
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    @endif
                @endif
            </button>
            <button type="button" @click="tab = 'rapor'" :class="tab === 'rapor' ? 'border-ink-900 text-ink-900' : 'border-transparent text-muted-600 hover:text-ink-900'"
                    class="px-4 py-2.5 text-xs font-bold uppercase tracking-wider border-b-2 transition-all whitespace-nowrap cursor-pointer">
                Data Nilai / e-Raport
            </button>
            <button type="button" @click="tab = 'inspeksi'" :class="tab === 'inspeksi' ? 'border-ink-900 text-ink-900' : 'border-transparent text-muted-600 hover:text-ink-900'"
                    class="px-4 py-2.5 text-xs font-bold uppercase tracking-wider border-b-2 transition-all whitespace-nowrap cursor-pointer">
                Log Inspeksi & Berkas
            </button>
        </div>

        {{-- TAB 1: IDENTITAS LENGKAP BUKU INDUK (A-L) --}}
        <div x-show="tab === 'buku_induk'" class="space-y-6" x-cloak>
            {{-- Bagian A, B, C, D --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                {{-- A. Diri Murid --}}
                <div class="bg-white rounded-xl border border-surface-border p-6 shadow-2xs">
                    <h3 class="text-xs font-bold text-ink-900 uppercase tracking-wider border-b border-surface-border pb-3.5 mb-4">
                        A. Keterangan Tentang Diri Murid
                    </h3>
                    <table class="w-full text-xs text-muted-600 divide-y divide-surface-muted">
                        <tr class="py-2.5 flex justify-between gap-4">
                            <td class="font-semibold text-ink-900">1. Nama Lengkap (Panggilan)</td>
                            <td class="text-right font-medium">{{ $murid->nama_lengkap }} ({{ $murid->nama_panggilan ?? '-' }})</td>
                        </tr>
                        <tr class="py-2.5 flex justify-between gap-4">
                            <td class="font-semibold text-ink-900">2. Nomor Induk Murid (NIS)</td>
                            <td class="text-right font-mono font-bold text-ink-900">{{ $murid->nomor_induk ?: '-' }}</td>
                        </tr>
                        <tr class="py-2.5 flex justify-between gap-4">
                            <td class="font-semibold text-ink-900">3. Nomor Induk Kependudukan (NIK)</td>
                            <td class="text-right font-mono font-bold text-ink-900">{{ $murid->nik ?: '-' }}</td>
                        </tr>
                        <tr class="py-2.5 flex justify-between gap-4">
                            <td class="font-semibold text-ink-900">4. Nomor Induk Murid Nasional (NISN)</td>
                            <td class="text-right font-mono font-bold {{ $murid->nisn ? 'text-emerald-700' : 'text-amber-700' }}">
                                {{ $murid->nisn ?: 'Belum Terbit (Antrean Approval)' }}
                            </td>
                        </tr>
                        <tr class="py-2.5 flex justify-between gap-4">
                            <td class="font-semibold text-ink-900">5. Nomor Register Abadi</td>
                            <td class="text-right font-mono font-bold text-ink-900">{{ $murid->nomor_register }}</td>
                        </tr>
                        <tr class="py-2.5 flex justify-between gap-4">
                            <td class="font-semibold text-ink-900">6. Jenis Kelamin</td>
                            <td class="text-right font-medium">{{ $murid->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                        </tr>
                        <tr class="py-2.5 flex justify-between gap-4">
                            <td class="font-semibold text-ink-900">7. Tempat & Tanggal Lahir</td>
                            <td class="text-right font-medium">{{ $murid->tempat_lahir }}, {{ $murid->tanggal_lahir ? $murid->tanggal_lahir->translatedFormat('d F Y') : '-' }}</td>
                        </tr>
                        <tr class="py-2.5 flex justify-between gap-4">
                            <td class="font-semibold text-ink-900">8. Agama</td>
                            <td class="text-right font-medium">{{ $murid->agama }}</td>
                        </tr>
                        <tr class="py-2.5 flex justify-between gap-4">
                            <td class="font-semibold text-ink-900">9. Kewarganegaraan</td>
                            <td class="text-right font-medium">{{ $murid->kewarganegaraan }}</td>
                        </tr>
                        <tr class="py-2.5 flex justify-between gap-4">
                            <td class="font-semibold text-ink-900">6. Anak Keberapa</td>
                            <td class="text-right font-medium">{{ $murid->anak_keberapa ?? '-' }}</td>
                        </tr>
                        <tr class="py-2.5 flex justify-between gap-4">
                            <td class="font-semibold text-ink-900">7. Jumlah Saudara Kandung</td>
                            <td class="text-right font-medium">{{ $murid->jumlah_saudara_kandung }} orang</td>
                        </tr>
                        <tr class="py-2.5 flex justify-between gap-4">
                            <td class="font-semibold text-ink-900">8. Jumlah Saudara Tiri</td>
                            <td class="text-right font-medium">{{ $murid->jumlah_saudara_tiri }} orang</td>
                        </tr>
                        <tr class="py-2.5 flex justify-between gap-4">
                            <td class="font-semibold text-ink-900">9. Jumlah Saudara Angkat</td>
                            <td class="text-right font-medium">{{ $murid->jumlah_saudara_angkat }} orang</td>
                        </tr>
                        <tr class="py-2.5 flex justify-between gap-4">
                            <td class="font-semibold text-ink-900">10. Anak Yatim / Yatim Piatu</td>
                            <td class="text-right font-medium">{{ $murid->status_yatim ?? 'Tidak' }}</td>
                        </tr>
                        <tr class="py-2.5 flex justify-between gap-4">
                            <td class="font-semibold text-ink-900">11. Bahasa Sehari-hari</td>
                            <td class="text-right font-medium">{{ $murid->bahasa_harian ?? '-' }}</td>
                        </tr>
                    </table>
                </div>

                {{-- B. Tempat Tinggal & C. Kesehatan --}}
                <div class="space-y-6">
                    <div class="bg-white rounded-xl border border-surface-border p-6 shadow-2xs">
                        <h3 class="text-xs font-bold text-ink-900 uppercase tracking-wider border-b border-surface-border pb-3.5 mb-4">
                            B. Keterangan Tempat Tinggal
                        </h3>
                        <table class="w-full text-xs text-muted-600 divide-y divide-surface-muted">
                            <tr class="py-2.5 flex justify-between gap-4">
                                <td class="font-semibold text-ink-900">12. Alamat Rumah</td>
                                <td class="text-right font-medium w-2/3">{{ $murid->alamat_lengkap }}</td>
                            </tr>
                            <tr class="py-2.5 flex justify-between gap-4">
                                <td class="font-semibold text-ink-900">13. Nomor Telepon / WA</td>
                                <td class="text-right font-medium font-mono">{{ $murid->nomor_wa }}</td>
                            </tr>
                            <tr class="py-2.5 flex justify-between gap-4">
                                <td class="font-semibold text-ink-900">14. Tinggal / Kost</td>
                                <td class="text-right font-medium">{{ $murid->tinggal_dengan ?? '-' }}</td>
                            </tr>
                            <tr class="py-2.5 flex justify-between gap-4">
                                <td class="font-semibold text-ink-900">15. Jarak ke Sekolah</td>
                                <td class="text-right font-medium">{{ $murid->jarak_sekolah ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>

                    <div class="bg-white rounded-xl border border-surface-border p-6 shadow-2xs">
                        <h3 class="text-xs font-bold text-ink-900 uppercase tracking-wider border-b border-surface-border pb-3.5 mb-4">
                            C. Keterangan Kesehatan
                        </h3>
                        <table class="w-full text-xs text-muted-600 divide-y divide-surface-muted">
                            <tr class="py-2.5 flex justify-between gap-4">
                                <td class="font-semibold text-ink-900">16. Golongan Darah</td>
                                <td class="text-right font-medium font-bold text-rose-600">{{ $murid->golongan_darah ?? '-' }}</td>
                            </tr>
                            <tr class="py-2.5 flex justify-between gap-4">
                                <td class="font-semibold text-ink-900">17. Penyakit Pernah Diderita</td>
                                <td class="text-right font-medium">{{ $murid->penyakit_diderita ?? '-' }}</td>
                            </tr>
                            <tr class="py-2.5 flex justify-between gap-4">
                                <td class="font-semibold text-ink-900">18. Kelainan Jasmani</td>
                                <td class="text-right font-medium">{{ $murid->kelainan_jasmani ?? '-' }}</td>
                            </tr>
                            <tr class="py-2.5 flex justify-between gap-4">
                                <td class="font-semibold text-ink-900">19. Tinggi & Berat Badan</td>
                                <td class="text-right font-medium">
                                    @if($murid->tinggi_badan) {{ $murid->tinggi_badan }} cm @else - @endif /
                                    @if($murid->berat_badan) {{ $murid->berat_badan }} kg @else - @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            {{-- D. Pendidikan Sebelumnya & Penempatan --}}
            <div class="bg-white rounded-xl border border-surface-border p-6 shadow-2xs">
                <h3 class="text-xs font-bold text-ink-900 uppercase tracking-wider border-b border-surface-border pb-3.5 mb-4">
                    D. Keterangan Pendidikan
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-xs text-muted-600">
                    <div>
                        <h4 class="font-bold text-ink-900 uppercase mb-2">20. Pendidikan Sebelumnya</h4>
                        <p class="py-1"><span class="font-medium text-ink-900">Lulusan Dari:</span> {{ $murid->pendidikan_sebelumnya_lulusan ?? '-' }}</p>
                        <p class="py-1"><span class="font-medium text-ink-900">Tanggal STTB:</span> {{ $murid->pendidikan_sebelumnya_tanggal_sttb ? $murid->pendidikan_sebelumnya_tanggal_sttb->translatedFormat('d F Y') : '-' }}</p>
                        <p class="py-1"><span class="font-medium text-ink-900">Nomor STTB:</span> {{ $murid->pendidikan_sebelumnya_nomor_sttb ?? '-' }}</p>
                        <p class="py-1"><span class="font-medium text-ink-900">Lama Belajar:</span> {{ $murid->pendidikan_sebelumnya_lama_belajar ?? '-' }}</p>
                    </div>
                    <div>
                        <h4 class="font-bold text-ink-900 uppercase mb-2">21. Pindahan</h4>
                        <p class="py-1"><span class="font-medium text-ink-900">Dari Sekolah:</span> {{ $murid->pindahan_dari_sekolah ?? '-' }}</p>
                        <p class="py-1"><span class="font-medium text-ink-900">Alasan Pindah:</span> {{ $murid->pindahan_alasan ?? '-' }}</p>
                    </div>
                    <div>
                        <h4 class="font-bold text-ink-900 uppercase mb-2">22. Diterima Di Sekolah Ini</h4>
                        <p class="py-1"><span class="font-medium text-ink-900">Tingkat/Rombel:</span> Kelas {{ $murid->tingkat_kelas }} ({{ $murid->diterima_di_kelompok ?? '-' }})</p>
                        <p class="py-1"><span class="font-medium text-ink-900">Program:</span> {{ $murid->program_pendidikan }}</p>
                        <p class="py-1"><span class="font-medium text-ink-900">Jurusan:</span> {{ $murid->diterima_di_jurusan ?? 'Umum' }}</p>
                        <p class="py-1"><span class="font-medium text-ink-900">Tanggal Diterima:</span> {{ $murid->diterima_di_tanggal ? $murid->diterima_di_tanggal->translatedFormat('d F Y') : '-' }}</p>
                        <p class="py-1">
                            <span class="font-medium text-ink-900">Tutor Pembimbing:</span>
                            @if($murid->tutorPembimbing)
                                <span class="font-bold text-emerald-800 bg-emerald-50 border border-emerald-200 px-1.5 py-0.5 rounded text-[11px] inline-flex items-center gap-1">
                                    <x-komponen.ikon nama="academic-cap" kelas="w-3 h-3 text-emerald-600" />
                                    {{ $murid->tutorPembimbing->nama }}
                                </span>
                            @else
                                <span class="text-muted-400 italic">Belum Ditentukan</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            {{-- E, F, G. Orang Tua & Wali --}}
            <div class="bg-white rounded-xl border border-surface-border p-6 shadow-2xs">
                <h3 class="text-xs font-bold text-ink-900 uppercase tracking-wider border-b border-surface-border pb-3.5 mb-6">
                    E, F, G. Keterangan Orang Tua & Wali
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-xs text-muted-600">
                    {{-- Ayah --}}
                    <div class="space-y-2">
                        <h4 class="font-bold text-ink-900 uppercase border-b pb-1 mb-2">E. Ayah Kandung</h4>
                        <p><span class="font-semibold text-ink-900">Nama:</span> {{ $murid->nama_ayah ?? '-' }}</p>
                        <p><span class="font-semibold text-ink-900">Lahir:</span> {{ $murid->tempat_lahir_ayah ?? '-' }}, {{ $murid->tanggal_lahir_ayah ? $murid->tanggal_lahir_ayah->translatedFormat('d F Y') : '-' }}</p>
                        <p><span class="font-semibold text-ink-900">Agama/WNI:</span> {{ $murid->agama_ayah ?? '-' }} / {{ $murid->kewarganegaraan_ayah ?? '-' }}</p>
                        <p><span class="font-semibold text-ink-900">Didik/Kerja:</span> {{ $murid->pendidikan_ayah ?? '-' }} / {{ $murid->pekerjaan_ayah ?? '-' }}</p>
                        <p><span class="font-semibold text-ink-900">Penghasilan:</span> {{ $murid->penghasilan_ayah ?? '-' }}</p>
                        <p><span class="font-semibold text-ink-900">Telepon:</span> {{ $murid->telepon_ayah ?? '-' }}</p>
                        <p><span class="font-semibold text-ink-900">Alamat:</span> {{ $murid->alamat_ayah ?? '-' }}</p>
                        <p><span class="font-semibold text-ink-900">Status:</span> {{ $murid->status_hidup_ayah ?? 'Masih Hidup' }}</p>
                    </div>

                    {{-- Ibu --}}
                    <div class="space-y-2">
                        <h4 class="font-bold text-ink-900 uppercase border-b pb-1 mb-2">F. Ibu Kandung</h4>
                        <p><span class="font-semibold text-ink-900">Nama:</span> {{ $murid->nama_ibu ?? '-' }}</p>
                        <p><span class="font-semibold text-ink-900">Lahir:</span> {{ $murid->tempat_lahir_ibu ?? '-' }}, {{ $murid->tanggal_lahir_ibu ? $murid->tanggal_lahir_ibu->translatedFormat('d F Y') : '-' }}</p>
                        <p><span class="font-semibold text-ink-900">Agama/WNI:</span> {{ $murid->agama_ibu ?? '-' }} / {{ $murid->kewarganegaraan_ibu ?? '-' }}</p>
                        <p><span class="font-semibold text-ink-900">Didik/Kerja:</span> {{ $murid->pendidikan_ibu ?? '-' }} / {{ $murid->pekerjaan_ibu ?? '-' }}</p>
                        <p><span class="font-semibold text-ink-900">Penghasilan:</span> {{ $murid->penghasilan_ibu ?? '-' }}</p>
                        <p><span class="font-semibold text-ink-900">Telepon:</span> {{ $murid->telepon_ibu ?? '-' }}</p>
                        <p><span class="font-semibold text-ink-900">Alamat:</span> {{ $murid->alamat_ibu ?? '-' }}</p>
                        <p><span class="font-semibold text-ink-900">Status:</span> {{ $murid->status_hidup_ibu ?? 'Masih Hidup' }}</p>
                    </div>

                    {{-- Wali --}}
                    <div class="space-y-2">
                        <h4 class="font-bold text-ink-900 uppercase border-b pb-1 mb-2">G. Wali</h4>
                        <p><span class="font-semibold text-ink-900">Nama:</span> {{ $murid->nama_wali ?? '-' }}</p>
                        <p><span class="font-semibold text-ink-900">Lahir:</span> {{ $murid->tempat_lahir_wali ?? '-' }}, {{ $murid->tanggal_lahir_wali ? $murid->tanggal_lahir_wali->translatedFormat('d F Y') : '-' }}</p>
                        <p><span class="font-semibold text-ink-900">Agama/WNI:</span> {{ $murid->agama_wali ?? '-' }} / {{ $murid->kewarganegaraan_wali ?? '-' }}</p>
                        <p><span class="font-semibold text-ink-900">Didik/Kerja:</span> {{ $murid->pendidikan_wali ?? '-' }} / {{ $murid->pekerjaan_wali ?? '-' }}</p>
                        <p><span class="font-semibold text-ink-900">Penghasilan:</span> {{ $murid->penghasilan_wali ?? '-' }}</p>
                        <p><span class="font-semibold text-ink-900">Telepon:</span> {{ $murid->telepon_wali ?? '-' }}</p>
                        <p><span class="font-semibold text-ink-900">Alamat:</span> {{ $murid->alamat_wali ?? '-' }}</p>

                        {{-- Akun Portal Orang Tua Terkait --}}
                        <div class="mt-4 pt-3 border-t border-surface-border">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-muted-600 block mb-1.5">
                                Akun Portal Orang Tua / Wali
                            </span>
                            @if($murid->wali)
                                <div class="p-3 rounded-xl bg-surface-subtle border border-surface-border space-y-1 text-xs">
                                    <div class="flex items-center justify-between">
                                        <span class="font-bold text-ink-900 flex items-center gap-1.5">
                                            <x-komponen.ikon nama="users" kelas="w-3.5 h-3.5 text-navy-800" />
                                            {{ $murid->wali->nama }}
                                        </span>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            Aktif
                                        </span>
                                    </div>
                                    <p class="text-muted-600">Username: <span class="font-mono font-bold text-ink-900">{{ $murid->wali->nama_pengguna }}</span></p>
                                    @if($murid->wali->email)
                                        <p class="text-muted-600">Email: <span class="text-ink-900">{{ $murid->wali->email }}</span></p>
                                    @endif
                                    <form method="POST" action="{{ route('admin.buku_induk.reset_password_wali', $murid->id) }}" class="pt-2"
                                          onsubmit="return confirm('Reset kata sandi akun orang tua ini menjadi password default (password123)?')">
                                        @csrf
                                        <x-komponen.ui.tombol tipe="submit" varian="secondary" ukuran="sm" ikon="refresh" label="Reset Sandi Wali" kelas="w-full justify-center text-[11px]" />
                                    </form>
                                </div>
                            @else
                                <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs">
                                    <p class="text-amber-800 font-medium mb-2.5">
                                        Belum memiliki akun orang tua tertaut.
                                    </p>
                                    <form method="POST" action="{{ route('admin.buku_induk.terbitkan_wali', $murid->id) }}">
                                        @csrf
                                        <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="plus" label="Terbitkan Akun Orang Tua" kelas="w-full justify-center text-[11px]" />
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- H, I, J, K, L. Hobi, Perkembangan & Prestasi --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                {{-- H, I, J --}}
                <div class="space-y-6">
                    {{-- Hobi --}}
                    <div class="bg-white rounded-xl border border-surface-border p-6 shadow-2xs">
                        <h3 class="text-xs font-bold text-ink-900 uppercase tracking-wider border-b border-surface-border pb-3 mb-4">
                            H. Kegemaran Murid
                        </h3>
                        <table class="w-full text-xs text-muted-600 divide-y divide-surface-muted">
                            <tr class="py-2 flex justify-between gap-4">
                                <td class="font-semibold text-ink-900">49. Kesenian</td>
                                <td class="text-right font-medium">{{ $murid->hobi_kesenian ?? '-' }}</td>
                            </tr>
                            <tr class="py-2 flex justify-between gap-4">
                                <td class="font-semibold text-ink-900">50. Olah Raga</td>
                                <td class="text-right font-medium">{{ $murid->hobi_olahraga ?? '-' }}</td>
                            </tr>
                            <tr class="py-2 flex justify-between gap-4">
                                <td class="font-semibold text-ink-900">51. Organisasi / Sosial</td>
                                <td class="text-right font-medium">{{ $murid->hobi_organisasi ?? '-' }}</td>
                            </tr>
                            <tr class="py-2 flex justify-between gap-4">
                                <td class="font-semibold text-ink-900">52. Lain-lain</td>
                                <td class="text-right font-medium">{{ $murid->hobi_lainnya ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>

                    {{-- Perkembangan & Keluar --}}
                    <div class="bg-white rounded-xl border border-surface-border p-6 shadow-2xs">
                        <h3 class="text-xs font-bold text-ink-900 uppercase tracking-wider border-b border-surface-border pb-3 mb-4">
                            I. Perkembangan Murid
                        </h3>
                        <table class="w-full text-xs text-muted-600 divide-y divide-surface-muted">
                            <tr class="py-2 flex justify-between gap-4">
                                <td class="font-semibold text-ink-900">53. Beasiswa</td>
                                <td class="text-right font-medium">{{ $murid->perkembangan_beasiswa ?? '-' }}</td>
                            </tr>
                            <tr class="py-2 flex justify-between gap-4">
                                <td class="font-semibold text-ink-900">54. Meninggalkan Sekolah</td>
                                <td class="text-right font-medium">
                                    @if($murid->meninggalkan_sekolah_tanggal)
                                        Tgl {{ $murid->meninggalkan_sekolah_tanggal->translatedFormat('d/m/Y') }} ({{ $murid->meninggalkan_sekolah_alasan }})
                                    @else - @endif
                                </td>
                            </tr>
                            <tr class="py-2 flex justify-between gap-4">
                                <td class="font-semibold text-ink-900">55. Tamat Belajar / STTB</td>
                                <td class="text-right font-medium">
                                    @if($murid->akhir_pendidikan_tamat)
                                        {{ $murid->akhir_pendidikan_tamat }} (No. STTB: {{ $murid->akhir_pendidikan_nomor_sttb ?? '-' }})
                                    @else - @endif
                                </td>
                            </tr>
                        </table>
                    </div>

                    {{-- Selesai Didik --}}
                    <div class="bg-white rounded-xl border border-surface-border p-6 shadow-2xs">
                        <h3 class="text-xs font-bold text-ink-900 uppercase tracking-wider border-b border-surface-border pb-3 mb-4">
                            J. Rencana Setelah Selesai Pendidikan
                        </h3>
                        <table class="w-full text-xs text-muted-600 divide-y divide-surface-muted">
                            <tr class="py-2 flex justify-between gap-4">
                                <td class="font-semibold text-ink-900">56. Melanjutkan Di</td>
                                <td class="text-right font-medium">{{ $murid->selesai_melanjutkan_di ?? '-' }}</td>
                            </tr>
                            <tr class="py-2 flex justify-between gap-4">
                                <td class="font-semibold text-ink-900">57. Bekerja</td>
                                <td class="text-right font-medium">
                                    @if($murid->selesai_bekerja_perusahaan)
                                        Di {{ $murid->selesai_bekerja_perusahaan }} @if($murid->selesai_bekerja_tanggal) (Mulai {{ $murid->selesai_bekerja_tanggal->translatedFormat('d/m/Y') }}) @endif
                                    @else - @endif
                                </td>
                            </tr>
                            <tr class="py-2 flex justify-between gap-4">
                                <td class="font-semibold text-ink-900">58. Penghasilan</td>
                                <td class="text-right font-medium">{{ $murid->selesai_bekerja_penghasilan ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                {{-- K & L: Prestasi & Lainnya --}}
                <div class="space-y-6">
                    <div class="bg-white rounded-xl border border-surface-border p-6 shadow-2xs">
                        <h3 class="text-xs font-bold text-ink-900 uppercase tracking-wider border-b border-surface-border pb-3 mb-4">
                            K. Catatan Prestasi Murid
                        </h3>
                        @if($murid->catatan_prestasi && is_array($murid->catatan_prestasi) && count($murid->catatan_prestasi) > 0)
                            <div class="divide-y divide-surface-muted">
                                @foreach($murid->catatan_prestasi as $idx => $pres)
                                    <div class="py-3 text-xs text-muted-600">
                                        <div class="flex items-center justify-between font-semibold text-ink-900">
                                            <span>{{ $idx + 1 }}. {{ $pres['nama'] }}</span>
                                            <span class="text-[10px] text-muted-400 font-mono">{{ $pres['tahun'] ?? '' }}</span>
                                        </div>
                                        @if($pres['keterangan'])
                                            <p class="mt-1 text-[11px] leading-relaxed text-muted-600">{{ $pres['keterangan'] }}</p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-xs text-muted-400 font-medium py-4 text-center">Belum ada catatan prestasi.</p>
                        @endif
                    </div>

                    <div class="bg-white rounded-xl border border-surface-border p-6 shadow-2xs">
                        <h3 class="text-xs font-bold text-ink-900 uppercase tracking-wider border-b border-surface-border pb-3 mb-4">
                            L. Lain-lain
                        </h3>
                        <p class="text-xs text-muted-600 leading-relaxed font-medium">
                            {{ $murid->lain_lain ?? 'Tidak ada catatan tambahan.' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- TAB: KONFIRMASI DAPODIK & MUTASI KELAS --}}
        <div x-show="tab === 'dapodik'" class="space-y-6" x-cloak>
            @if(!$murid->is_pindahan)
                <div class="bg-white rounded-xl border border-surface-border p-6 shadow-2xs text-center py-12">
                    <div class="w-12 h-12 rounded-2xl bg-surface-base border border-surface-border flex items-center justify-center mx-auto mb-3 text-muted-400">
                        <x-komponen.ikon nama="academic" kelas="w-6 h-6" />
                    </div>
                    <h3 class="text-sm font-bold text-ink-900 uppercase tracking-wider">Bukan Murid Pindahan</h3>
                    <p class="text-xs text-muted-600 max-w-md mx-auto mt-1 leading-relaxed">
                        Murid ini terdaftar sebagai murid baru reguler yang memulai pendidikan dari tingkat awal program ({{ $murid->program_pendidikan }} - Kelas {{ $murid->tingkat_kelas }}). Jika murid ini merupakan pindahan dari sekolah lain, silakan perbarui pada menu Edit Data.
                    </p>
                    <div class="mt-4">
                        <x-komponen.ui.tombol tautan="{{ route('admin.buku_induk.edit', $murid->id) }}" varian="secondary" ukuran="sm" ikon="edit" label="Ubah Menjadi Murid Pindahan" />
                    </div>
                </div>
            @else
                {{-- Banner Status Utama Mutasi --}}
                <div class="bg-white rounded-xl border border-surface-border p-6 shadow-2xs">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 border-b border-surface-border pb-6">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-bold uppercase tracking-wider text-muted-600">Alur Mutasi Murid & Dapodik</span>
                                @if($murid->is_pindahan_terkonfirmasi)
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-emerald-100 text-emerald-800 border border-emerald-300">
                                        Terkonfirmasi Sah ke Dapodik
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-amber-100 text-amber-800 border border-amber-300">
                                        Menunggu Konfirmasi Dapodik
                                    </span>
                                @endif
                            </div>
                            <h2 class="text-xl sm:text-2xl font-serif italic text-ink-900 mt-1">
                                Verifikasi Penyetaraan Kelas & Rapor Pindahan
                            </h2>
                            <p class="text-xs text-muted-600 mt-1 max-w-2xl leading-relaxed">
                                Sesuai ketentuan: Murid pindahan ditempatkan langsung di kelas rombel yang sesuai (Kelas {{ $murid->tingkat_kelas }}). Menu ini mencatat verifikasi surat pernyataan mutasi dan pengesahan Dapodik dari dinas pendidikan.
                            </p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 shrink-0">
                            @if($murid->is_pindahan_belum_dikonfirmasi)
                                <button type="button"
                                        onclick="document.getElementById('modal-konfirmasi-dapodik').showModal()"
                                        class="px-4 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl text-xs font-bold tracking-wider transition-colors shadow-2xs flex items-center gap-2 cursor-pointer">
                                    <x-komponen.ikon nama="check" kelas="w-4 h-4" /> Konfirmasi Kesesuaian Dapodik
                                </button>
                            @else
                                <button type="button"
                                        onclick="document.getElementById('modal-konfirmasi-dapodik').showModal()"
                                        class="px-3.5 py-2 bg-surface-muted hover:bg-surface-border text-ink-900 border border-surface-border rounded-xl text-xs font-bold tracking-wider transition-colors cursor-pointer flex items-center gap-1.5">
                                    <x-komponen.ikon nama="edit" kelas="w-4 h-4" /> Perbarui Data Konfirmasi
                                </button>
                                <form method="POST" action="{{ route('admin.buku_induk.batalkan_konfirmasi_dapodik', $murid->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan konfirmasi Dapodik? Status verifikasi murid akan dikembalikan ke Belum Terverifikasi.')">
                                    @csrf
                                    <button type="submit"
                                            class="px-3.5 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 rounded-xl text-xs font-bold tracking-wider transition-colors cursor-pointer flex items-center gap-1.5">
                                        <x-komponen.ikon nama="x" kelas="w-4 h-4" /> Batalkan Konfirmasi
                                    </button>
                                </form>
                            @endif

                            <a href="{{ route('admin.pengajuan_dapodik.index', ['q' => $murid->nama_lengkap]) }}"
                               class="px-3.5 py-2 bg-navy-50 hover:bg-navy-100 text-navy-800 border border-navy-200 rounded-xl text-xs font-bold tracking-wider transition-colors inline-flex items-center gap-1.5 shadow-2xs min-h-[44px] sm:min-h-0">
                                <x-komponen.ikon nama="arrow-path" kelas="w-4 h-4 text-navy-800" />
                                <span>Pelacakan Dapodik Disdik</span>
                            </a>
                        </div>
                    </div>

                    {{-- Komparasi Tingkat Kelas: Kelas Rombel vs Kelas Pengajuan --}}
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-6">
                        {{-- Kartu 1: Kelas Efektif Saat Ini --}}
                        <div class="p-4 rounded-xl border {{ $murid->is_pindahan_terkonfirmasi ? 'bg-emerald-50/50 border-emerald-200' : 'bg-amber-50/60 border-amber-200' }}">
                            <span class="text-[10px] font-bold uppercase tracking-wider {{ $murid->is_pindahan_terkonfirmasi ? 'text-emerald-800' : 'text-amber-800' }}">
                                Kelas Tercatat Saat Ini (Sesuai Rombel)
                            </span>
                            <div class="flex items-baseline gap-2 mt-1">
                                <span class="text-2xl font-bold font-mono text-ink-900">Kelas {{ $murid->tingkat_kelas }}</span>
                                <span class="text-xs text-muted-600">({{ $murid->program_pendidikan }})</span>
                            </div>
                            <p class="text-[11px] text-muted-600 mt-1 leading-relaxed">
                                @if($murid->is_pindahan_terkonfirmasi)
                                    Kelas telah disahkan dan diakui secara definitif di Dapodik.
                                @else
                                    Tercatat aktif di rombel kelas {{ $murid->tingkat_kelas }} dengan status belum terverifikasi Dapodik.
                                @endif
                            </p>
                        </div>

                        {{-- Kartu 2: Kelas Pengajuan / Tujuan --}}
                        <div class="p-4 rounded-xl border border-surface-border bg-surface-base">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-muted-600">
                                Kelas Pengajuan Sesuai Rapor Asal
                            </span>
                            <div class="flex items-baseline gap-2 mt-1">
                                <span class="text-2xl font-bold font-mono text-navy-800">
                                    Kelas {{ $murid->tingkat_kelas_pengajuan ?? $murid->tingkat_kelas }}
                                </span>
                                <span class="text-xs text-muted-600">({{ $murid->pindahan_dari_sekolah }})</span>
                            </div>
                            <p class="text-[11px] text-muted-600 mt-1 leading-relaxed">
                                Tingkat kelas riil berdasarkan transkrip rapor terakhir dari sekolah asal.
                            </p>
                        </div>

                        {{-- Kartu 3: Kelas Awal Referensi Program --}}
                        <div class="p-4 rounded-xl border border-surface-border bg-surface-base">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-muted-600">
                                Kelas Awal Standar Program
                            </span>
                            <div class="flex items-baseline gap-2 mt-1">
                                <span class="text-2xl font-bold font-mono text-slate-700">
                                    Kelas {{ \App\Models\Murid::getKelasAwalProgram($murid->program_pendidikan) }}
                                </span>
                            </div>
                            <p class="text-[11px] text-muted-600 mt-1 leading-relaxed">
                                Standar penempatan awal: Paket A (Kelas 1), Paket B (Kelas 7), Paket C (Kelas 10).
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Detail Berkas & Informasi Verifikasi --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    {{-- Informasi Sekolah Asal & Surat Pernyataan --}}
                    <div class="bg-white rounded-xl border border-surface-border p-6 shadow-2xs space-y-4">
                        <h3 class="text-xs font-bold text-ink-900 uppercase tracking-wider border-b border-surface-border pb-3 flex items-center justify-between">
                            <span>1. Data Sekolah Asal & Pernyataan Murid</span>
                            <x-komponen.ikon nama="document-text" kelas="w-4 h-4 text-muted-400" />
                        </h3>
                        <table class="w-full text-xs text-muted-600 divide-y divide-surface-muted">
                            <tr class="py-2.5 flex justify-between gap-4">
                                <td class="font-semibold text-ink-900">Sekolah Asal</td>
                                <td class="text-right font-medium">{{ $murid->pindahan_dari_sekolah ?? '-' }}</td>
                            </tr>
                            <tr class="py-2.5 flex justify-between gap-4">
                                <td class="font-semibold text-ink-900">Alasan Pindah</td>
                                <td class="text-right font-medium">{{ $murid->pindahan_alasan ?? '-' }}</td>
                            </tr>
                            <tr class="py-2.5 flex justify-between gap-4">
                                <td class="font-semibold text-ink-900">Nomor Surat Pernyataan</td>
                                <td class="text-right font-mono font-medium text-ink-900">{{ $murid->nomor_surat_pernyataan ?? 'Belum dicatat' }}</td>
                            </tr>
                            <tr class="py-2.5 flex justify-between gap-4">
                                <td class="font-semibold text-ink-900">Berkas Surat & Rapor</td>
                                <td class="text-right font-medium">
                                    @if($murid->berkas_surat_pernyataan_url)
                                        <a href="{{ $murid->berkas_surat_pernyataan_url }}" target="_blank"
                                           class="inline-flex items-center gap-1 text-navy-800 hover:text-navy-900 font-semibold underline">
                                            <x-komponen.ikon nama="arrow-down-tray" kelas="w-3.5 h-3.5" /> Lihat / Unduh Berkas
                                        </a>
                                    @else
                                        <span class="text-amber-700 italic">Belum ada lampiran berkas</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>

                    {{-- Informasi Pengesahan Dapodik --}}
                    <div class="bg-white rounded-xl border border-surface-border p-6 shadow-2xs space-y-4">
                        <h3 class="text-xs font-bold text-ink-900 uppercase tracking-wider border-b border-surface-border pb-3 flex items-center justify-between">
                            <span>2. Pengesahan Konfirmasi Dapodik</span>
                            <x-komponen.ikon nama="clipboard-document-check" kelas="w-4 h-4 text-emerald-600" />
                        </h3>
                        <table class="w-full text-xs text-muted-600 divide-y divide-surface-muted">
                            <tr class="py-2.5 flex justify-between gap-4">
                                <td class="font-semibold text-ink-900">Status Konfirmasi</td>
                                <td class="text-right font-medium">
                                    @if($murid->is_pindahan_terkonfirmasi)
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-emerald-100 text-emerald-800">Terkonfirmasi</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-amber-100 text-amber-800">Belum Dikonfirmasi</span>
                                    @endif
                                </td>
                            </tr>
                            <tr class="py-2.5 flex justify-between gap-4">
                                <td class="font-semibold text-ink-900">Nomor Surat Konfirmasi</td>
                                <td class="text-right font-mono font-medium text-ink-900">{{ $murid->nomor_surat_konfirmasi_dapodik ?? 'Menunggu konfirmasi TU' }}</td>
                            </tr>
                            <tr class="py-2.5 flex justify-between gap-4">
                                <td class="font-semibold text-ink-900">Tanggal Pengesahan</td>
                                <td class="text-right font-medium">
                                    {{ $murid->tanggal_konfirmasi_dapodik ? $murid->tanggal_konfirmasi_dapodik->translatedFormat('d F Y') : '-' }}
                                </td>
                            </tr>
                            <tr class="py-2.5 flex justify-between gap-4">
                                <td class="font-semibold text-ink-900">Catatan Verifikator</td>
                                <td class="text-right font-medium text-slate-700 italic max-w-xs">{{ $murid->catatan_konfirmasi_dapodik ?? 'Tidak ada catatan khusus.' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                {{-- Dokumen Terkait di Arsip Murid (Table-to-Card Pattern) --}}
                <div class="bg-white rounded-xl border border-surface-border p-6 shadow-2xs">
                    <h3 class="text-xs font-bold text-ink-900 uppercase tracking-wider border-b border-surface-border pb-3 mb-4 flex items-center justify-between">
                        <span>Berkas Pendukung Mutasi & Persyaratan di SIMPIKAT</span>
                        <span class="text-[10px] text-muted-400 font-normal">Arsip Berkas Digital</span>
                    </h3>

                    @php
                        $dokumenTerkait = $murid->dokumen->filter(function($d) {
                            return in_array($d->jenis_dokumen, ['surat_mutasi', 'rapor_sebelumnya', 'ijazah_terakhir', 'lainnya']);
                        });
                    @endphp

                    @if($dokumenTerkait->isNotEmpty())
                        {{-- Desktop Table View --}}
                        <div class="hidden md:block overflow-x-auto">
                            <table class="w-full text-left text-xs text-muted-600">
                                <thead class="bg-surface-base text-[10px] font-bold uppercase tracking-wider border-b border-surface-border">
                                    <tr>
                                        <th class="px-4 py-2.5">Jenis Dokumen</th>
                                        <th class="px-4 py-2.5">Nama Berkas</th>
                                        <th class="px-4 py-2.5">Format</th>
                                        <th class="px-4 py-2.5">Tanggal Unggah</th>
                                        <th class="px-4 py-2.5 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-surface-border">
                                    @foreach($dokumenTerkait as $dok)
                                        <tr class="hover:bg-surface-subtle transition-colors">
                                            <td class="px-4 py-3 font-semibold text-ink-900">{{ $dok->label_jenis_dokumen }}</td>
                                            <td class="px-4 py-3">{{ $dok->nama_berkas }}</td>
                                            <td class="px-4 py-3 font-mono uppercase text-[10px]">{{ $dok->format_berkas }}</td>
                                            <td class="px-4 py-3">{{ $dok->created_at ? $dok->created_at->translatedFormat('d M Y H:i') : '-' }}</td>
                                            <td class="px-4 py-3 text-right">
                                                <a href="{{ asset('storage/' . $dok->path_berkas) }}" target="_blank"
                                                   class="px-2.5 py-1 bg-surface-muted hover:bg-surface-border text-ink-900 border border-surface-border rounded-md font-semibold text-[11px] transition-colors">
                                                    Unduh / Buka
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{-- Mobile Card View (Mandatory Table-to-Card) --}}
                        <div class="block md:hidden flex flex-col gap-3">
                            @foreach($dokumenTerkait as $dok)
                                <div class="p-3.5 rounded-xl border border-surface-border bg-surface-base space-y-2">
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs font-bold text-ink-900">{{ $dok->label_jenis_dokumen }}</span>
                                        <span class="px-2 py-0.5 rounded text-[10px] font-mono uppercase bg-surface-muted text-muted-600 border border-surface-border">
                                            {{ $dok->format_berkas }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-muted-600 truncate">{{ $dok->nama_berkas }}</p>
                                    <div class="flex items-center justify-between pt-2 border-t border-surface-border/60">
                                        <span class="text-[10px] text-muted-400">{{ $dok->created_at ? $dok->created_at->translatedFormat('d M Y') : '-' }}</span>
                                        <a href="{{ asset('storage/' . $dok->path_berkas) }}" target="_blank"
                                           class="min-h-[44px] px-3 py-2 bg-white text-ink-900 border border-surface-border rounded-lg text-xs font-semibold flex items-center gap-1.5 shadow-2xs">
                                            <x-komponen.ikon nama="arrow-down-tray" kelas="w-3.5 h-3.5" /> Unduh Berkas
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-6">
                            <p class="text-xs text-muted-400">Belum ada berkas surat mutasi atau rapor yang diarsipkan ke dokumen murid.</p>
                        </div>
                    @endif
                </div>
            @endif
        </div>

        {{-- MODAL OPERASIONAL: KONFIRMASI KESESUAIAN DAPODIK --}}
        <x-komponen.ui.modal-operasional
            id="modal-konfirmasi-dapodik"
            judul="Konfirmasi Kesesuaian Kelas Dapodik"
            subjudul="Pengesahan mutasi murid pindahan dari sekolah asal"
            ikon="clipboard-document-check"
            warnaIkon="emerald"
            lebar="lg"
            formAction="{{ route('admin.buku_induk.konfirmasi_dapodik', $murid->id) }}"
            formMethod="POST"
            enctype="multipart/form-data"
            teksSubmit="Konfirmasi & Sahkan Kelas"
            varianSubmit="emerald">

            <div class="space-y-4">
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 space-y-1">
                    <p class="font-bold text-slate-900 flex items-center gap-1.5">
                        <x-komponen.ikon nama="information-circle" kelas="w-4 h-4 text-navy-800" />
                        SOP Mutasi Dapodik
                    </p>
                    <p class="text-[11px] leading-relaxed">
                        Pengesahan ini memvalidasi dan mengesahkan status kesiswaan pada rombel (Kelas {{ $murid->tingkat_kelas }}) secara resmi di Dapodik berdasarkan hasil verifikasi berkas mutasi dan rapor sekolah asal ({{ $murid->pindahan_dari_sekolah }}).
                    </p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Nomor Surat Konfirmasi Dapodik / Dinas*
                    </label>
                    <input type="text"
                           name="nomor_surat_konfirmasi_dapodik"
                           value="{{ old('nomor_surat_konfirmasi_dapodik', $murid->nomor_surat_konfirmasi_dapodik ?? 'DPD/MUTASI/' . date('Y') . '/' . str_pad((string)$murid->id, 4, '0', STR_PAD_LEFT)) }}"
                           placeholder="Contoh: 421.9/120/DISDIK/2026 atau DPD/MUTASI/2026/001"
                           required
                           class="w-full px-3.5 py-2.5 text-xs font-medium border border-slate-200 rounded-xl bg-white text-slate-900 focus:outline-none focus:border-navy-800">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Tanggal Pengesahan Dapodik*
                        </label>
                        <input type="date"
                               name="tanggal_konfirmasi_dapodik"
                               value="{{ old('tanggal_konfirmasi_dapodik', $murid->tanggal_konfirmasi_dapodik ? $murid->tanggal_konfirmasi_dapodik->toDateString() : date('Y-m-d')) }}"
                               required
                               class="w-full px-3.5 py-2.5 text-xs font-medium border border-slate-200 rounded-xl bg-white text-slate-900 focus:outline-none focus:border-navy-800">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Tingkat Kelas Tujuan Resmi*
                        </label>
                        <input type="text"
                               name="tingkat_kelas_tujuan"
                               value="{{ old('tingkat_kelas_tujuan', $murid->tingkat_kelas_pengajuan ?? $murid->tingkat_kelas) }}"
                               placeholder="Contoh: 12"
                               required
                               class="w-full px-3.5 py-2.5 text-xs font-medium border border-slate-200 rounded-xl bg-white text-slate-900 focus:outline-none focus:border-navy-800">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Nomor Surat Pernyataan Murid / Orang Tua
                    </label>
                    <input type="text"
                           name="nomor_surat_pernyataan"
                           value="{{ old('nomor_surat_pernyataan', $murid->nomor_surat_pernyataan) }}"
                           placeholder="Contoh: SP-MUTASI/ORTU/2026/04"
                           class="w-full px-3.5 py-2.5 text-xs font-medium border border-slate-200 rounded-xl bg-white text-slate-900 focus:outline-none focus:border-navy-800">
                </div>

                <div>
                    @include('komponen.ui.drag-drop-upload', [
                        'name' => 'berkas_surat_pernyataan',
                        'label' => 'Unggah Bukti Surat Pernyataan & Rapor Asal (PDF / JPG / PNG)',
                        'accept' => 'application/pdf,image/*',
                        'hint' => 'Maksimal 5MB. Gabungkan surat pernyataan dan transkrip rapor sebelumnya.',
                        'height' => 'h-28'
                    ])
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Catatan Verifikasi Admin TU
                    </label>
                    <textarea name="catatan_konfirmasi_dapodik"
                              rows="3"
                              placeholder="Contoh: Berkas surat mutasi dan transkrip rapor semester 1-4 telah diverifikasi cocok dengan data NISN di Dapodik..."
                              class="w-full px-3.5 py-2.5 text-xs font-medium border border-slate-200 rounded-xl bg-white text-slate-900 focus:outline-none focus:border-navy-800 resize-none">{{ old('catatan_konfirmasi_dapodik', $murid->catatan_konfirmasi_dapodik) }}</textarea>
                </div>
            </div>
        </x-komponen.ui.modal-operasional>

        {{-- TAB 2: DATA NILAI / E-RAPORT --}}
        <div x-show="tab === 'rapor'" class="space-y-6" x-cloak>
            <div class="bg-white rounded-xl border border-surface-border p-6 shadow-2xs">
                <div class="flex items-center justify-between border-b border-surface-border pb-4 mb-6">
                    <div>
                        <h3 class="text-base font-bold text-ink-900">Riwayat e-Raport / Lembar Hasil Belajar</h3>
                        <p class="text-xs text-muted-600 mt-0.5">Daftar lembar nilai yang telah diterbitkan atau draf untuk murid ini.</p>
                    </div>
                    <x-komponen.ui.tombol tautan="{{ route('admin.buku_induk.rapor.buat', $murid->id) }}" varian="primary" ukuran="sm" ikon="plus" label="Buat Rapor Baru" />
                </div>

                {{-- Desktop Table View --}}
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left text-xs text-muted-600">
                        <thead class="bg-surface-base text-[10px] font-bold uppercase tracking-wider border-b border-surface-border">
                            <tr>
                                <th class="px-5 py-3">Tahun Ajaran</th>
                                <th class="px-5 py-3">Rombel / Kelas</th>
                                <th class="px-5 py-3">Sakit/Izin/Alpa</th>
                                <th class="px-5 py-3">Status Terbit</th>
                                <th class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface-border">
                            @forelse($murid->rapor as $r)
                                <tr class="hover:bg-surface-subtle transition-colors">
                                    <td class="px-5 py-4 font-semibold text-ink-900">
                                        T.A. {{ $r->tahunAjaran->kode ?? '-' }}
                                    </td>
                                    <td class="px-5 py-4 font-medium text-status-info">{{ $r->rombel->nama_rombel ?? '-' }}</td>
                                    <td class="px-5 py-4 font-mono text-muted-600">
                                        S: {{ $r->sakit }} | I: {{ $r->izin }} | A: {{ $r->alpa }}
                                    </td>
                                    <td class="px-5 py-4">
                                        @if($r->status_rapor === 'terbit')
                                            <span class="px-2 py-0.5 rounded-full text-[9px] font-bold uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">Terbit</span>
                                        @elseif($r->status_rapor === 'semester_berjalan')
                                            <span class="px-2 py-0.5 rounded-full text-[9px] font-bold uppercase bg-sky-50 text-sky-800 border border-sky-200" title="Murid baru / semester aktif berjalan belum mengikuti UAS">Semester Berjalan</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-full text-[9px] font-bold uppercase bg-amber-50 text-amber-700 border border-amber-200">Draf</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 text-right flex justify-end gap-2">
                                        <a href="{{ route('admin.buku_induk.rapor.tampil', [$murid->id, $r->id]) }}"
                                           class="px-2.5 py-1.5 bg-surface-muted hover:bg-surface-border text-ink-900 border border-surface-border rounded-md font-semibold transition-colors">
                                            Buka Rapor
                                        </a>
                                        <a href="{{ route('admin.buku_induk.rapor.edit', [$murid->id, $r->id]) }}"
                                           class="px-2.5 py-1.5 bg-white hover:bg-surface-muted text-muted-600 border border-surface-border rounded-md font-semibold transition-colors">
                                            Edit Nilai
                                        </a>
                                        <form method="POST" action="{{ route('admin.buku_induk.rapor.hapus', [$murid->id, $r->id]) }}"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus lembar rapor beserta seluruh nilainya secara permanen?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-100 rounded-md font-semibold transition-colors">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-8 text-center text-muted-400 font-medium">Belum ada lembar rapor yang dibuat untuk murid ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Mobile Card View --}}
                <div class="block md:hidden divide-y divide-surface-border">
                    @forelse($murid->rapor as $r)
                        <div class="py-4 space-y-3">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <span class="font-bold text-ink-900 text-sm">T.A. {{ $r->tahunAjaran->kode ?? '-' }}</span>
                                    <p class="text-xs font-semibold text-status-info mt-0.5">{{ $r->rombel->nama_rombel ?? '-' }}</p>
                                </div>
                                @if($r->status_rapor === 'terbit')
                                    <span class="px-2.5 py-0.5 rounded-full text-[9px] font-bold uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">Terbit</span>
                                @elseif($r->status_rapor === 'semester_berjalan')
                                    <span class="px-2.5 py-0.5 rounded-full text-[9px] font-bold uppercase bg-sky-50 text-sky-800 border border-sky-200">Semester Berjalan</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[9px] font-bold uppercase bg-amber-50 text-amber-700 border border-amber-200">Draf</span>
                                @endif
                            </div>

                            <div class="text-xs bg-surface-base p-2.5 rounded-xl border border-surface-border/60">
                                <span class="text-[10px] text-muted-400 block uppercase font-bold">Rekap Presensi</span>
                                <span class="font-mono text-ink-900 font-bold text-[11px]">Sakit: {{ $r->sakit }} · Izin: {{ $r->izin }} · Alpa: {{ $r->alpa }}</span>
                            </div>

                            <div class="flex items-center gap-2 pt-1">
                                <a href="{{ route('admin.buku_induk.rapor.tampil', [$murid->id, $r->id]) }}"
                                   class="flex-1 inline-flex items-center justify-center px-3 py-2 bg-surface-muted hover:bg-surface-border text-ink-900 border border-surface-border rounded-lg text-xs font-semibold transition-colors min-h-[44px]">
                                    Buka Rapor
                                </a>
                                <a href="{{ route('admin.buku_induk.rapor.edit', [$murid->id, $r->id]) }}"
                                   class="flex-1 inline-flex items-center justify-center px-3 py-2 bg-white hover:bg-surface-muted text-muted-600 border border-surface-border rounded-lg text-xs font-semibold transition-colors min-h-[44px]">
                                    Edit Nilai
                                </a>
                                <form method="POST" action="{{ route('admin.buku_induk.rapor.hapus', [$murid->id, $r->id]) }}"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus lembar rapor beserta seluruh nilainya secara permanen?')" class="flex-1">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full inline-flex items-center justify-center px-3 py-2 bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-100 rounded-lg text-xs font-semibold transition-colors min-h-[44px]">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="py-8 text-center text-muted-400 text-xs font-medium">
                            Belum ada lembar rapor yang dibuat untuk murid ini.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- TAB 3: LOG INSPEKSI & BERKAS --}}
        <div x-show="tab === 'inspeksi'" class="grid grid-cols-1 lg:grid-cols-2 gap-6" x-cloak>
            {{-- Dokumen Pendukung --}}
            <div class="space-y-6">
                <div class="bg-white rounded-xl border border-surface-border p-6 shadow-2xs">
                    <div class="flex items-center justify-between border-b border-surface-border pb-3 mb-4">
                        <h3 class="text-xs font-bold text-ink-900 uppercase tracking-wider flex items-center gap-2">
                            <x-komponen.ikon nama="document" kelas="w-4 h-4 text-navy-800" />
                            Berkas / Dokumen Pendukung Terunggah ({{ $murid->dokumen ? count($murid->dokumen) : 0 }})
                        </h3>
                    </div>

                    @if($murid->dokumen && count($murid->dokumen) > 0)
                        <div class="space-y-3">
                            @foreach($murid->dokumen as $dok)
                                <div class="flex items-center justify-between border border-surface-border p-3.5 rounded-xl bg-surface-base hover:bg-slate-50 transition-colors">
                                    <div class="min-w-0 pr-3">
                                        <div class="flex items-center gap-2">
                                            <span class="px-2 py-0.5 rounded text-[9px] font-bold uppercase tracking-wider bg-navy-50 text-navy-800 border border-navy-100">
                                                {{ strtoupper($dok->format_berkas ?? 'FILE') }}
                                            </span>
                                            <p class="text-xs font-bold text-ink-900 truncate">{{ $dok->label_jenis_dokumen }}</p>
                                        </div>
                                        <p class="text-[11px] text-muted-500 font-mono mt-1 truncate max-w-xs">{{ $dok->nama_berkas }}</p>
                                    </div>
                                    <div class="flex items-center gap-2 shrink-0">
                                        <a href="{{ asset('storage/' . $dok->path_berkas) }}" target="_blank"
                                           class="px-3 py-1.5 bg-white border border-surface-border hover:border-navy-800 text-ink-900 hover:text-navy-800 rounded-lg text-[10px] font-bold uppercase transition-colors inline-flex items-center gap-1 shadow-2xs">
                                            <x-komponen.ikon nama="arrow-down-tray" kelas="w-3.5 h-3.5" /> Lihat / Unduh
                                        </a>
                                        <form action="{{ route('admin.buku_induk.hapus_dokumen', [$murid->id, $dok->id]) }}" method="POST"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus berkas dokumen ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <x-komponen.ui.tombol tipe="submit" varian="action-delete" ukuran="xs" ikon="trash" label="Hapus" />
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="p-6 text-center border-2 border-dashed border-slate-200 rounded-xl bg-slate-50/50">
                            <p class="text-xs text-muted-500 font-medium">Belum ada berkas KK, KTP, Akta, atau Surat Psikolog yang diunggah untuk murid ini.</p>
                        </div>
                    @endif
                </div>

                {{-- Form Tambah / Unggah Dokumen Baru (Admin TU) --}}
                <div class="bg-white rounded-xl border border-surface-border p-6 shadow-2xs">
                    <h3 class="font-bold text-ink-900 text-xs uppercase tracking-wider border-b border-surface-border pb-3 mb-4 flex items-center gap-2">
                        <x-komponen.ikon nama="plus" kelas="w-4 h-4 text-emerald-600" />
                        Unggah Berkas Dokumen Susulan
                    </h3>
                    <form method="POST" action="{{ route('admin.buku_induk.unggah_dokumen', $murid->id) }}" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1.5">Jenis Dokumen Persyaratan</label>
                            <select name="jenis_dokumen" required class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base text-ink-900 focus:outline-none focus:border-navy-800">
                                <optgroup label="Identitas & Kependudukan">
                                    <option value="kk">Kartu Keluarga (KK)</option>
                                    <option value="akta">Akta Kelahiran</option>
                                    <option value="ktp_murid">KTP / KIA Murid (Opsional jika belum punya)</option>
                                    <option value="ktp_ayah">KTP Ayah Kandung</option>
                                    <option value="ktp_ibu">KTP Ibu Kandung</option>
                                    <option value="ktp_wali">KTP Wali Murid</option>
                                </optgroup>
                                <optgroup label="Akademik & Layanan Khusus">
                                    <option value="pasfoto">Pasfoto Resmi (3x4 / 4x6)</option>
                                    <option value="ijazah_terakhir">Ijazah Terakhir / SKL</option>
                                    <option value="rapor_sebelumnya">Rapor / Transkrip Nilai Terakhir</option>
                                    <option value="surat_mutasi">Surat Keterangan Pindah / Mutasi</option>
                                    <option value="surat_psikolog">Surat Keterangan / Asesmen Psikolog (ABK)</option>
                                    <option value="keterangan_medis">Surat Keterangan Riwayat Medis</option>
                                    <option value="kartu_bantuan">Kartu Bantuan Pendidikan (KIP / PKH / KKS / SKTM)</option>
                                    <option value="paspor_visa">Paspor / Dokumen Domisili Luar Negeri</option>
                                    <option value="lainnya">Dokumen Pendukung Lainnya</option>
                                </optgroup>
                            </select>
                        </div>
                        <div>
                            @include('komponen.ui.drag-drop-upload', [
                                'name' => 'berkas',
                                'label' => 'Pilih File Berkas (PDF, JPG, PNG, WebP)',
                                'accept' => 'image/*,application/pdf',
                                'hint' => 'Ukuran maksimal 5MB (Format: PDF, JPG, PNG, WebP)',
                                'height' => 'h-28'
                            ])
                        </div>
                        <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="upload" label="Simpan & Unggah Dokumen" class="w-full justify-center" />
                    </form>
                </div>
            </div>

            {{-- Form Log Pemeriksaan & Histori --}}
            <div class="space-y-6">
                {{-- Form Catat Inspeksi --}}
                <div class="bg-white rounded-xl border border-surface-border p-6 shadow-2xs">
                    <h3 class="font-bold text-ink-900 text-xs uppercase tracking-wider border-b border-surface-border pb-3 mb-4">
                        Catat Log Inspeksi / Pemeriksaan Berkas
                    </h3>
                    <form method="POST" action="{{ route('admin.buku_induk.inspek', $murid->id) }}">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1.5">Jabatan Pemeriksa</label>
                            <input type="text" name="jabatan_pemeriksa" value="Petugas Admin PKBM"
                                   class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base text-ink-900 focus:outline-none" required>
                        </div>
                        <div class="mb-5">
                            <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1.5">Catatan Inspeksi</label>
                            <textarea name="catatan_pemeriksaan" rows="3"
                                      class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base text-ink-900 focus:outline-none resize-none"
                                      placeholder="Contoh: Berkas KK, Ijazah Terakhir, dan Akta Lahir sesuai..." required></textarea>
                        </div>
                        <button type="submit"
                                class="px-4 py-2 bg-ink-900 hover:bg-ink-700 text-white rounded-lg text-xs font-semibold uppercase tracking-wider transition-colors shadow-2xs">
                            Simpan Log Inspeksi
                        </button>
                    </form>
                </div>

                {{-- Riwayat Inspeksi --}}
                <div class="bg-white rounded-xl border border-surface-border p-6 shadow-2xs">
                    <h3 class="text-xs font-bold text-ink-900 uppercase tracking-wider border-b border-surface-border pb-3 mb-4">
                        Riwayat Pemeriksaan Buku Induk
                    </h3>
                    @if($murid->pemeriksaanBukuInduk && count($murid->pemeriksaanBukuInduk) > 0)
                        <div class="space-y-4">
                            @foreach($murid->pemeriksaanBukuInduk as $insp)
                                <div class="text-xs border-l-2 border-ink-900 pl-3.5 py-1">
                                    <div class="flex items-center justify-between text-muted-600 font-medium">
                                        <span class="font-bold text-ink-900">{{ $insp->pemeriksa->nama ?? 'Pemeriksa' }}</span>
                                        <span>{{ \Carbon\Carbon::parse($insp->tanggal_pemeriksaan)->translatedFormat('d M Y') }}</span>
                                    </div>
                                    <p class="text-[10px] text-muted-400 mt-0.5">{{ $insp->jabatan_pemeriksa }}</p>
                                    <p class="mt-1.5 leading-relaxed text-slate-600 italic">"{{ $insp->catatan_pemeriksaan }}"</p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-xs text-muted-400 font-medium py-6 text-center">Belum ada riwayat pemeriksaan berkas.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
