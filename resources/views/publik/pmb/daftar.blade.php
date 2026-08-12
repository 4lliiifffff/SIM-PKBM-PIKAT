@extends('layouts.publik')

@section('judul', 'Pendaftaran Murid Baru (PMB) — ' . setting('nama_lembaga', 'PKBM Pintar Berbakat'))
@section('deskripsi', 'Formulir pendaftaran Penerimaan Murid Baru (PMB) kesetaraan Paket A, B, C, dan Vokasi.')

@section('konten')
<section class="py-16 bg-[#FBFBFA] border-b border-[#EAEAEA] relative overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_50%_-20%,rgba(30,58,138,0.02)_0%,transparent_60%)] z-1 pointer-events-none"></div>
    
    <div class="wadah relative z-2 max-w-2xl mx-auto">
        {{-- Header Section --}}
        <div class="text-center mb-12">
            <span class="eyebrow eyebrow-emerald">Penerimaan Murid Baru (PMB)</span>
            <h1 class="text-4xl sm:text-5xl font-serif italic text-[#111111] mt-2 tracking-tight">
                Formulir Pendaftaran
            </h1>
            <p class="text-sm sm:text-base text-[#787774] mt-3 font-medium max-w-md mx-auto leading-relaxed">
                Silakan lengkapi data diri Anda secara jujur untuk mendaftar sebagai peserta didik baru.
            </p>
        </div>

        {{-- Form Card --}}
        <div class="bg-white rounded-3xl border border-[#EAEAEA] p-6 sm:p-10 shadow-xs">
            @if($errors->any())
                <div class="mb-6 p-4 bg-[#FDF2F2] border border-[#FDE8E8] rounded-2xl text-xs text-[#9B1C1C] space-y-1">
                    @foreach ($errors->all() as $error)
                        <p class="font-bold">• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('pmb.daftar.simpan') }}" method="POST" class="space-y-6">
                @csrf

                {{-- Kategori Pendaftar --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#787774] mb-2.5">Kategori Pendaftar</label>
                    <div class="grid grid-cols-2 gap-4">
                        <label class="flex items-center gap-3 p-4 border border-[#EAEAEA] rounded-2xl cursor-pointer hover:bg-[#FBFBFA] transition-colors">
                            <input type="radio" name="kategori_pendaftar" value="calon_siswa" checked required class="text-navy-800 focus:ring-navy-800">
                            <div>
                                <span class="text-sm font-bold text-[#111111] block">Calon Murid</span>
                                <span class="text-[10px] text-[#787774] font-medium">Mendaftar sendiri</span>
                            </div>
                        </label>
                        <label class="flex items-center gap-3 p-4 border border-[#EAEAEA] rounded-2xl cursor-pointer hover:bg-[#FBFBFA] transition-colors">
                            <input type="radio" name="kategori_pendaftar" value="orang_tua" required class="text-navy-800 focus:ring-navy-800">
                            <div>
                                <span class="text-sm font-bold text-[#111111] block">Orang Tua / Wali</span>
                                <span class="text-[10px] text-[#787774] font-medium">Mendaftarkan anak</span>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- Nama Lengkap --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#787774] mb-2">Nama Lengkap Calon Murid</label>
                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required placeholder="Contoh: Budi Santoso"
                           class="w-full px-4 py-3 border border-[#EAEAEA] rounded-2xl text-sm text-[#111111] bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium">
                </div>

                {{-- Wa & Tanggal Lahir --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#787774] mb-2">Nomor WhatsApp Aktif</label>
                        <input type="text" name="nomor_wa" value="{{ old('nomor_wa') }}" required placeholder="Contoh: 08123456789"
                               class="w-full px-4 py-3 border border-[#EAEAEA] rounded-2xl text-sm text-[#111111] bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#787774] mb-2">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required
                               class="w-full px-4 py-3 border border-[#EAEAEA] rounded-2xl text-sm text-[#111111] bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium">
                    </div>
                </div>

                {{-- Program Tujuan --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#787774] mb-2">Tujuan Program Pendidikan</label>
                    <select name="tujuan_program" required
                            class="w-full px-4 py-3 border border-[#EAEAEA] rounded-2xl text-sm text-[#111111] bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium">
                        <option value="">-- Pilih Program --</option>
                        @foreach($programs as $prog)
                            <option value="{{ $prog->judul }}" {{ old('tujuan_program') == $prog->judul ? 'selected' : '' }}>
                                {{ $prog->judul }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Asal & Domisili --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#787774] mb-2">Daerah Asal</label>
                        <input type="text" name="daerah_asal" value="{{ old('daerah_asal') }}" required placeholder="Contoh: Bandung, Jawa Barat"
                               class="w-full px-4 py-3 border border-[#EAEAEA] rounded-2xl text-sm text-[#111111] bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#787774] mb-2">Domisili Saat Ini</label>
                        <input type="text" name="domisili_saat_ini" value="{{ old('domisili_saat_ini') }}" required placeholder="Contoh: Jakarta Selatan"
                               class="w-full px-4 py-3 border border-[#EAEAEA] rounded-2xl text-sm text-[#111111] bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium">
                    </div>
                </div>

                {{-- Domisili Luar Negeri --}}
                <div class="py-2">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="apakah_luar_negeri" value="1" {{ old('apakah_luar_negeri') ? 'checked' : '' }}
                               class="text-navy-800 focus:ring-navy-800 rounded">
                        <span class="text-xs sm:text-sm font-medium text-[#475569]">Saya berdomisili di luar negeri saat ini</span>
                    </label>
                </div>

                {{-- Catatan --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#787774] mb-2">Catatan Tambahan (Opsional)</label>
                    <textarea name="catatan_pmb" rows="3" placeholder="Informasi pendukung, riwayat sekolah, dll..."
                              class="w-full px-4 py-3 border border-[#EAEAEA] rounded-2xl text-sm text-[#111111] bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium resize-none">{{ old('catatan_pmb') }}</textarea>
                </div>

                <div class="pt-4 border-t border-[#EAEAEA]">
                    <button type="submit" class="w-full py-3.5 bg-navy-800 hover:bg-navy-700 text-white font-bold uppercase tracking-wider text-xs rounded-2xl transition-colors shadow-xs">
                        Kirim Pendaftaran Murid Baru
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
