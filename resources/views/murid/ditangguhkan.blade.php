<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akses Akun Belajar Ditangguhkan - SIMPIKAT</title>
    @include('komponen.meta-favicon')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-900 antialiased flex flex-col justify-center py-8 px-4">
    @php
        $namaLembaga = setting('nama_lembaga', 'PKBM Pintar Berbakat');
        $waAdminRaw = preg_replace('/[^0-9]/', '', (string) setting('whatsapp_admin', setting('no_telepon', '')));
        if ($waAdminRaw !== '' && str_starts_with($waAdminRaw, '0')) {
            $waAdminRaw = '62' . substr($waAdminRaw, 1);
        }
        $waTautan = $waAdminRaw !== ''
            ? 'https://wa.me/' . $waAdminRaw . '?text=' . urlencode("Halo Tata Usaha {$namaLembaga}, saya {$murid->nama_lengkap} (NISN: " . ($murid->nisn ?? '-') . ') ingin mengonfirmasi penyelesaian tagihan semester untuk pengaktifan kembali akun SIMPIKAT.')
            : null;
    @endphp

    <main class="w-full max-w-xl mx-auto">
        <div class="bg-white border border-slate-200 rounded-3xl shadow-sm overflow-hidden">
            {{-- Header Status --}}
            <div class="bg-rose-600 px-6 py-6 sm:px-8 text-white">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-11 h-11 rounded-2xl bg-white/15 border border-white/25 flex items-center justify-center shrink-0">
                        <x-komponen.ikon nama="lock" kelas="w-6 h-6 text-white" />
                    </div>
                    <div>
                        <span class="inline-block text-[10px] font-bold uppercase tracking-widest bg-white/20 px-2.5 py-0.5 rounded-full">
                            Pemberitahuan Administrasi
                        </span>
                        <h1 class="text-lg sm:text-xl font-black tracking-tight mt-0.5">
                            Akses Akun Belajar Ditangguhkan Sementara
                        </h1>
                    </div>
                </div>
                <p class="text-xs sm:text-sm text-rose-100 leading-relaxed">
                    @if($paketPemicu && $paketPemicu->isTagihanSemester())
                        Sistem mendeteksi Tagihan Semester (skema angsuran 3 bulan: 50% / 25% / 25%) belum lunas hingga melewati batas jatuh tempo angsuran bulan ketiga.
                    @else
                        Sistem mendeteksi tagihan pendidikan melewati batas pembayaran yang ditetapkan tanpa pelunasan terverifikasi.
                    @endif
                </p>
            </div>

            {{-- Isi Detail --}}
            <div class="p-6 sm:p-8 space-y-5">
                @if(session('error'))
                    <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-800 font-medium">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- Identitas Murid --}}
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2 text-xs">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-slate-500">Nama Murid</span>
                        <span class="font-bold text-slate-900 text-right">{{ $murid->nama_lengkap }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-slate-500">Program &amp; Kelas</span>
                        <span class="font-semibold text-slate-800 text-right">{{ $murid->program_pendidikan }} (Kelas {{ $murid->tingkat_kelas ?? '-' }})</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-slate-500">NISN / No. Induk</span>
                        <span class="font-mono font-semibold text-slate-800 text-right">{{ $murid->nisn ?? $murid->nomor_induk ?? '-' }}</span>
                    </div>
                    @if($murid->wali)
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-slate-500">Orang Tua / Wali</span>
                            <span class="font-semibold text-slate-800 text-right">{{ $murid->wali->nama }}</span>
                        </div>
                    @endif
                </div>

                {{-- Rincian Alasan & Paket Pemicu --}}
                <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 space-y-2">
                    <div class="flex items-center gap-2 text-amber-900 font-bold text-xs">
                        <x-komponen.ikon nama="alert" kelas="w-4 h-4 text-amber-600 shrink-0" />
                        <span>Rincian Penangguhan</span>
                    </div>
                    <p class="text-xs text-amber-900 leading-relaxed">
                        {{ $murid->alasan_penangguhan ?: 'Terdapat tunggakan tagihan pendidikan yang belum diselesaikan hingga melewati batas jatuh tempo.' }}
                    </p>
                    @if($paketPemicu)
                        <div class="pt-2 mt-2 border-t border-amber-200/80 grid grid-cols-2 gap-2 text-xs">
                            <div>
                                <span class="text-[10px] uppercase font-bold text-amber-700 block">{{ $paketPemicu->label_jenis_paket }}</span>
                                <span class="font-bold text-amber-950">{{ $paketPemicu->label_semester }}</span>
                            </div>
                            <div class="text-right">
                                <span class="text-[10px] uppercase font-bold text-amber-700 block">Sisa Belum Lunas</span>
                                <span class="font-mono font-black text-rose-700">Rp {{ number_format((float) $paketPemicu->sisa_kewajiban, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Langkah Aktivasi Ulang --}}
                <div class="p-4 rounded-2xl bg-sky-50 border border-sky-200 space-y-2 text-xs text-sky-950">
                    <div class="font-bold flex items-center gap-1.5 text-sky-900">
                        <x-komponen.ikon nama="info" kelas="w-4 h-4 text-sky-600 shrink-0" />
                        <span>Cara Mengaktifkan Kembali Akun Belajar</span>
                    </div>
                    <ol class="list-decimal list-inside space-y-1 text-sky-900 leading-relaxed">
                        <li>Sampaikan informasi ini kepada Orang Tua/Wali untuk masuk ke <strong>Portal Orang Tua SIMPIKAT</strong> pada menu <strong>Tagihan &amp; Pembayaran</strong>.</li>
                        <li>Lakukan pembayaran tagihan semester tertunggak dan unggah bukti transfer melalui portal.</li>
                        <li>Segera setelah Tata Usaha memverifikasi pembayaran, akun belajar Anda <strong>kembali aktif secara otomatis</strong>.</li>
                    </ol>
                    <p class="text-[11px] text-sky-800 pt-1">
                        Catatan: Seluruh data Buku Induk, keanggotaan rombel, dan riwayat e-Rapor Anda tetap tersimpan aman dan tidak dihapus.
                    </p>
                </div>

                {{-- Tombol Aksi Responsif --}}
                <div class="pt-2 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2.5">
                    @if($waTautan)
                        <x-komponen.ui.tombol tautan="{{ $waTautan }}" target="_blank" varian="emerald" ukuran="md" ikon="whatsapp" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                            Hubungi Tata Usaha
                        </x-komponen.ui.tombol>
                    @else
                        <div class="text-xs text-slate-500">Hubungi Tata Usaha {{ $namaLembaga }} untuk bantuan.</div>
                    @endif

                    <form action="{{ route('auth.keluar') }}" method="POST" class="w-full sm:w-auto">
                        @csrf
                        <x-komponen.ui.tombol tipe="submit" varian="secondary" ukuran="md" ikon="logout" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                            Keluar Akun
                        </x-komponen.ui.tombol>
                    </form>
                </div>
            </div>
        </div>

        <p class="text-center text-[11px] text-slate-500 mt-4">
            {{ $namaLembaga }} | Sistem Informasi Manajemen PKBM Pintar Berbakat (SIMPIKAT)
        </p>
    </main>
</body>
</html>
