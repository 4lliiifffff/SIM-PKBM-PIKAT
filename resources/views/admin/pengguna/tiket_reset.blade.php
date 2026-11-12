@extends('layouts.admin')

@section('judul_halaman', 'Bantuan & Tiket Pengajuan Lupa Kata Sandi')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-ink-900 transition-colors">Admin</a>
        <span>/</span>
        <a href="{{ route('admin.pengguna.index') }}" class="hover:text-ink-900 transition-colors">SDM & Pengguna</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">Tiket Lupa Kata Sandi</span>
    </nav>
@endsection

@section('konten')
    @php
        $opsiPenggunaTautan = [];
        foreach ($daftarPenggunaAktif as $u) {
            $opsiPenggunaTautan[$u->id] = [
                'value' => (string) $u->id,
                'label' => $u->nama . ' (@' . $u->nama_pengguna . ')',
                'subtext' => strtoupper($u->peran) . ($u->email ? ' • ' . $u->email : ''),
            ];
        }

        $opsiStatusTiket = [
            '' => 'Semua Status Tiket',
            'menunggu' => 'Menunggu Verifikasi',
            'diselesaikan' => 'Selesai Diproses',
            'ditolak' => 'Ditolak',
        ];
    @endphp

    {{-- Header Halaman --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-ink-900 tracking-tight">
                Bantuan Pengajuan Lupa Kata Sandi
            </h1>
            <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
                Kelola permohonan pemulihan kata sandi, tautkan akun pemohon, terbitkan sandi sementara, dan kirim instruksi WhatsApp.
            </p>
        </div>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 w-full sm:w-auto">
            <x-komponen.ui.tombol tautan="{{ route('admin.pengguna.index') }}" varian="secondary" ukuran="sm" ikon="users" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                Kembali ke SDM & Pengguna
            </x-komponen.ui.tombol>
            <x-komponen.ui.tombol tautan="{{ route('auth.lupa-kata-sandi.status') }}" target="_blank" varian="primary" ukuran="sm" ikon="external-link" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                Halaman Cek Status Publik
            </x-komponen.ui.tombol>
        </div>
    </div>

    {{-- Panel Kredensial Sementara Baru Diterbitkan --}}
    @if(session('kredensial_sementara_dibuat'))
        @php
            $kred = session('kredensial_sementara_dibuat');
            $waPemohon = preg_replace('/[^0-9]/', '', (string) ($kred['nomor_wa'] ?? ''));
            if (str_starts_with($waPemohon, '0')) {
                $waPemohon = '62' . substr($waPemohon, 1);
            }
            $teksWaKred = "Halo {$kred['nama']},\n\n"
                . "Permohonan reset kata sandi akun SIMPIKAT Anda telah disetujui oleh Admin:\n"
                . "• Username: {$kred['nama_pengguna']}\n"
                . "• Kata Sandi Sementara: {$kred['kata_sandi_sementara']}\n\n"
                . "Silakan masuk ke portal dan segera ganti kata sandi sementara tersebut. Terima kasih.";
        @endphp
        <div class="mb-6 bg-emerald-50 border border-emerald-200 rounded-2xl p-5 shadow-xs">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="space-y-1">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-600 text-white">
                        Kredensial Sementara Diterbitkan
                    </span>
                    <h2 class="text-sm font-bold text-emerald-950">
                        {{ $kred['nama'] }} ({{ $kred['peran'] }})
                    </h2>
                    <div class="flex flex-wrap items-center gap-4 text-xs text-emerald-900 pt-1">
                        <span>Username: <strong class="font-mono">{{ $kred['nama_pengguna'] }}</strong></span>
                        <span>Kata Sandi Sementara: <strong class="font-mono px-2 py-0.5 bg-white rounded border border-emerald-300">{{ $kred['kata_sandi_sementara'] }}</strong></span>
                    </div>
                </div>
                @if($waPemohon !== '')
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full sm:w-auto">
                        <a href="https://api.whatsapp.com/send?phone={{ $waPemohon }}&text={{ urlencode($teksWaKred) }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold min-h-[44px] w-full sm:w-auto">
                            <x-komponen.ikon nama="whatsapp" kelas="w-4 h-4" />
                            <span>Kirim Sandi via WhatsApp Pemohon</span>
                        </a>
                    </div>
                @endif
            </div>
        </div>
    @endif

    {{-- Kartu Statistik Ringkasan Tiket --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 sm:gap-4 mb-6">
        <x-komponen.ui.kartu-statistik
            judul="Total Pengajuan"
            :nilai="number_format($statistikTiket['total'])"
            subteks="Seluruh tiket masuk"
            warna="slate"
        />
        <x-komponen.ui.kartu-statistik
            judul="Menunggu Verifikasi"
            :nilai="number_format($statistikTiket['menunggu'])"
            subteks="Perlu tindak lanjut"
            warna="amber"
        />
        <x-komponen.ui.kartu-statistik
            judul="Perlu Tautan Akun"
            :nilai="number_format($statistikTiket['tanpa_akun'])"
            subteks="Identitas belum cocok"
            warna="rose"
        />
        <x-komponen.ui.kartu-statistik
            judul="Selesai Diproses"
            :nilai="number_format($statistikTiket['diselesaikan'])"
            subteks="Sandi sementara terbit"
            warna="emerald"
        />
        <x-komponen.ui.kartu-statistik
            judul="Ditolak"
            :nilai="number_format($statistikTiket['ditolak'])"
            subteks="Tidak terverifikasi"
            warna="indigo"
        />
    </div>

    {{-- Filter & Pencarian --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 mb-6 shadow-xs">
        <form method="GET" action="{{ route('admin.pengguna.tiket_reset.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-3 items-end">
            <div>
                <label class="block text-[10px] font-bold text-slate-700 uppercase tracking-wider mb-1">Pencarian Pemohon / Identitas</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-slate-400">
                        <x-komponen.ikon nama="search" kelas="w-4 h-4" />
                    </span>
                    <input type="text"
                           name="q"
                           value="{{ $cari }}"
                           placeholder="Nama, Username, NISN, Email, atau WA..."
                           class="w-full pl-9 pr-3 py-2 text-xs border border-slate-200 rounded-xl bg-white text-slate-900 min-h-[44px]">
                </div>
            </div>

            <div>
                <x-komponen.ui.dropdown-searchable
                    name="status"
                    label="Status Pengajuan"
                    :value="$statusFilter"
                    placeholder="Semua Status Tiket"
                    :opsi="$opsiStatusTiket"
                    :clearable="true"
                    ukuran="md"
                />
            </div>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 w-full">
                <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="search" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                    Terapkan Filter
                </x-komponen.ui.tombol>
                @if($cari !== '' || $statusFilter !== '')
                    <x-komponen.ui.tombol tautan="{{ route('admin.pengguna.tiket_reset.index') }}" varian="secondary" ukuran="sm" ikon="rotate-ccw" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                        Reset
                    </x-komponen.ui.tombol>
                @endif
            </div>
        </form>
    </div>

    {{-- Daftar Tiket (Desktop Tabel & Mobile Card) --}}
    <div class="bg-white rounded-2xl border border-surface-border overflow-hidden shadow-xs">
        {{-- Tampilan Desktop --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left text-sm text-muted-600">
                <thead class="bg-surface-base text-[10px] font-bold uppercase tracking-wider text-muted-600 border-b border-surface-border">
                    <tr>
                        <th class="px-5 py-3.5">Tiket & Waktu</th>
                        <th class="px-5 py-3.5">Pemohon & Identitas Input</th>
                        <th class="px-5 py-3.5">Akun Tertaut</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Tindak Lanjut Bantuan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    @forelse($daftarTiket as $tiket)
                        <tr class="hover:bg-surface-subtle transition-colors align-top">
                            <td class="px-5 py-4 text-xs">
                                <span class="font-mono font-bold text-ink-900 block">#RST-{{ $tiket->id }}</span>
                                <span class="text-[11px] text-muted-500 block mt-0.5">{{ $tiket->created_at?->translatedFormat('d M Y, H:i') }}</span>
                                @if($tiket->ip_address)
                                    <span class="text-[10px] font-mono text-slate-400">IP: {{ $tiket->ip_address }}</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-xs">
                                <div class="font-bold text-ink-900">{{ $tiket->nama_pemohon ?: 'Tanpa Nama' }}</div>
                                <div class="text-[11px] text-slate-600 mt-0.5">
                                    Identitas: <span class="font-mono font-semibold text-slate-900">{{ $tiket->identitas_input }}</span>
                                    @if($tiket->peran_pemohon)
                                        • <span class="uppercase font-semibold">{{ $tiket->peran_pemohon }}</span>
                                    @endif
                                </div>
                                @if($tiket->nomor_wa)
                                    <div class="text-[11px] font-mono text-emerald-700 mt-0.5">WA: {{ $tiket->nomor_wa }}</div>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-xs">
                                @if($tiket->pengguna)
                                    <div class="p-2.5 rounded-xl bg-emerald-50/70 border border-emerald-200">
                                        <span class="font-bold text-emerald-950 block">{{ $tiket->pengguna->nama }}</span>
                                        <span class="text-[11px] font-mono text-emerald-800">@{{ $tiket->pengguna->nama_pengguna }} • {{ $tiket->pengguna->label_peran }}</span>
                                    </div>
                                @elseif($tiket->status === 'menunggu')
                                    <form action="{{ route('admin.pengguna.tiket_reset.tautkan', $tiket->id) }}" method="POST" class="space-y-2 max-w-xs">
                                        @csrf
                                        <x-komponen.ui.dropdown-searchable
                                            name="pengguna_id"
                                            placeholder="Pilih akun pengguna..."
                                            :opsi="$opsiPenggunaTautan"
                                            ukuran="xs"
                                            required
                                        />
                                        <x-komponen.ui.tombol tipe="submit" varian="secondary" ukuran="xs" ikon="check" kelas="w-full justify-center">
                                            Tautkan Akun
                                        </x-komponen.ui.tombol>
                                    </form>
                                @else
                                    <span class="text-xs text-rose-600 font-semibold">Akun tidak tertaut</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-xs">
                                @if($tiket->status === 'menunggu')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-amber-50 text-amber-800 border border-amber-200">
                                        Menunggu
                                    </span>
                                @elseif($tiket->status === 'diselesaikan')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-800 border border-emerald-200">
                                        Diselesaikan
                                    </span>
                                    <span class="block text-[10px] text-slate-500 mt-1">
                                        Oleh {{ $tiket->pemroses?->nama ?? 'Admin' }} ({{ $tiket->diproses_pada?->format('d/m/Y H:i') }})
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-rose-50 text-rose-800 border border-rose-200">
                                        Ditolak
                                    </span>
                                @endif
                                @if($tiket->catatan_admin)
                                    <p class="text-[11px] text-slate-500 mt-1 max-w-xs">{{ $tiket->catatan_admin }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right">
                                @if($tiket->status === 'menunggu')
                                    <div class="flex items-center justify-end gap-2">
                                        @if($tiket->pengguna)
                                            <form action="{{ route('admin.pengguna.tiket_reset.selesaikan', $tiket->id) }}" method="POST">
                                                @csrf
                                                <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="xs" ikon="key">
                                                    Terbitkan Sandi Sementara
                                                </x-komponen.ui.tombol>
                                            </form>
                                        @endif
                                        <form action="{{ route('admin.pengguna.tiket_reset.tolak', $tiket->id) }}" method="POST">
                                            @csrf
                                            <x-komponen.ui.tombol tipe="submit" varian="danger" ukuran="xs" ikon="x">
                                                Tolak
                                            </x-komponen.ui.tombol>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-xs text-slate-400 font-medium">Telah diproses</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-muted-400 font-medium">
                                Belum ada pengajuan lupa kata sandi yang sesuai kriteria.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Tampilan Mobile (Card) --}}
        <div class="block md:hidden divide-y divide-surface-border">
            @forelse($daftarTiket as $tiket)
                <div class="p-4 flex flex-col gap-3">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <span class="text-[11px] font-mono font-bold text-slate-500">#RST-{{ $tiket->id }} • {{ $tiket->created_at?->translatedFormat('d M Y, H:i') }}</span>
                            <h3 class="text-sm font-bold text-ink-900 mt-0.5">{{ $tiket->nama_pemohon ?: 'Tanpa Nama' }}</h3>
                            <p class="text-xs text-slate-600 font-mono">Identitas: {{ $tiket->identitas_input }}</p>
                        </div>
                        @if($tiket->status === 'menunggu')
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-amber-50 text-amber-800 border border-amber-200">Menunggu</span>
                        @elseif($tiket->status === 'diselesaikan')
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-emerald-50 text-emerald-800 border border-emerald-200">Selesai</span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-rose-50 text-rose-800 border border-rose-200">Ditolak</span>
                        @endif
                    </div>

                    @if($tiket->pengguna)
                        <div class="p-2.5 rounded-xl bg-emerald-50/70 border border-emerald-200 text-xs">
                            <span class="font-bold text-emerald-950 block">Akun Tertaut: {{ $tiket->pengguna->nama }}</span>
                            <span class="text-[11px] font-mono text-emerald-800">@{{ $tiket->pengguna->nama_pengguna }} ({{ $tiket->pengguna->label_peran }})</span>
                        </div>
                    @elseif($tiket->status === 'menunggu')
                        <form action="{{ route('admin.pengguna.tiket_reset.tautkan', $tiket->id) }}" method="POST" class="space-y-2 bg-slate-50 p-3 rounded-xl border border-slate-200">
                            @csrf
                            <x-komponen.ui.dropdown-searchable
                                name="pengguna_id"
                                label="Tautkan ke Akun Pengguna"
                                placeholder="Pilih akun..."
                                :opsi="$opsiPenggunaTautan"
                                ukuran="md"
                                required
                            />
                            <x-komponen.ui.tombol tipe="submit" varian="secondary" ukuran="sm" ikon="check" kelas="w-full justify-center min-h-[44px]">
                                Tautkan Akun
                            </x-komponen.ui.tombol>
                        </form>
                    @endif

                    @if($tiket->status === 'menunggu')
                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 w-full pt-1">
                            @if($tiket->pengguna)
                                <form action="{{ route('admin.pengguna.tiket_reset.selesaikan', $tiket->id) }}" method="POST" class="w-full sm:w-auto flex-1">
                                    @csrf
                                    <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="key" kelas="w-full justify-center min-h-[44px]">
                                        Terbitkan Sandi Sementara
                                    </x-komponen.ui.tombol>
                                </form>
                            @endif
                            <form action="{{ route('admin.pengguna.tiket_reset.tolak', $tiket->id) }}" method="POST" class="w-full sm:w-auto">
                                @csrf
                                <x-komponen.ui.tombol tipe="submit" varian="danger" ukuran="sm" ikon="x" kelas="w-full justify-center min-h-[44px]">
                                    Tolak Tiket
                                </x-komponen.ui.tombol>
                            </form>
                        </div>
                    @endif
                </div>
            @empty
                <div class="p-8 text-center text-xs text-muted-400 font-medium">
                    Belum ada pengajuan lupa kata sandi.
                </div>
            @endforelse
        </div>

        @if($daftarTiket->hasPages())
            <div class="px-6 py-4 border-t border-surface-border bg-surface-base">
                {{ $daftarTiket->links() }}
            </div>
        @endif
    </div>
@endsection
