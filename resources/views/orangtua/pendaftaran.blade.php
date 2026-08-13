@extends('layouts.admin')

@section('judul_halaman', 'Pendaftaran Anak Baru')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-[#787774]">
        <a href="{{ route('orangtua.dashboard') }}" class="hover:text-[#111111] transition-colors">Dashboard</a>
        <span>/</span>
        <span class="font-semibold text-[#111111]">Pendaftaran Anak</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="mb-8">
        <h1 class="text-3xl sm:text-4xl font-serif italic text-[#111111] tracking-tight">
            Pendaftaran Anak Baru
        </h1>
        <p class="text-xs sm:text-sm text-[#787774] font-medium mt-1">
            Daftarkan putra/putri Anda dan pantau status penerimaan siswa baru secara berkala.
        </p>
    </div>

    @if(session('sukses'))
        <div class="alert alert-sukses mb-6 flex items-center gap-2 p-4 rounded-2xl bg-[#EDF3EC] border border-[#A7F3D0] text-[#346538] text-sm">
            <span>✓</span>
            <p class="font-semibold">{{ session('sukses') }}</p>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        {{-- Form Pendaftaran Anak Baru --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl border border-[#EAEAEA] p-6 shadow-xs">
                <h3 class="font-bold text-[#111111] text-base mb-4 border-b border-[#EAEAEA] pb-3">Formulir Pendaftaran</h3>
                
                @if($errors->any())
                    <div class="mb-4 p-3 bg-[#FDF2F2] border border-[#FDE8E8] rounded-xl text-xs text-[#9B1C1C] space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <p class="font-bold">• {{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('orangtua.pendaftaran.simpan') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-[#787774] mb-1.5">Nama Lengkap Anak</label>
                        <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required placeholder="Nama Lengkap Anak"
                               class="w-full px-3 py-2.5 border border-[#EAEAEA] rounded-xl text-xs text-[#111111] focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none font-medium">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-[#787774] mb-1.5">WhatsApp Anak</label>
                            <input type="text" name="nomor_wa" value="{{ old('nomor_wa') }}" required placeholder="Contoh: 081234..."
                                   class="w-full px-3 py-2.5 border border-[#EAEAEA] rounded-xl text-xs text-[#111111] focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none font-medium">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-[#787774] mb-1.5">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required
                                   class="w-full px-3 py-2.5 border border-[#EAEAEA] rounded-xl text-xs text-[#111111] focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none font-medium">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-[#787774] mb-1.5">Program Pendidikan</label>
                        <select name="tujuan_program" required
                                class="w-full px-3 py-2.5 border border-[#EAEAEA] rounded-xl text-xs text-[#111111] bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none font-medium">
                            <option value="">-- Pilih Program --</option>
                            @foreach($programs as $prog)
                                <option value="{{ $prog->judul }}" {{ old('tujuan_program') == $prog->judul ? 'selected' : '' }}>
                                    {{ $prog->judul }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-[#787774] mb-1.5">Daerah Asal</label>
                            <input type="text" name="daerah_asal" value="{{ old('daerah_asal') }}" required placeholder="Kota Asal"
                                   class="w-full px-3 py-2.5 border border-[#EAEAEA] rounded-xl text-xs text-[#111111] focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none font-medium">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-[#787774] mb-1.5">Domisili Saat Ini</label>
                            <input type="text" name="domisili_saat_ini" value="{{ old('domisili_saat_ini') }}" required placeholder="Kota Domisili"
                                   class="w-full px-3 py-2.5 border border-[#EAEAEA] rounded-xl text-xs text-[#111111] focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none font-medium">
                        </div>
                    </div>

                    <div class="py-1">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="apakah_luar_negeri" value="1" {{ old('apakah_luar_negeri') ? 'checked' : '' }}
                                   class="text-navy-800 focus:ring-navy-800 rounded">
                            <span class="text-[11px] font-medium text-[#475569]">Berdomisili di luar negeri</span>
                        </label>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-[#787774] mb-1.5">Catatan (Opsional)</label>
                        <textarea name="catatan_pmb" rows="2" placeholder="Catatan tambahan..."
                                  class="w-full px-3 py-2.5 border border-[#EAEAEA] rounded-xl text-xs text-[#111111] focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none font-medium resize-none">{{ old('catatan_pmb') }}</textarea>
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-navy-800 hover:bg-navy-700 text-white font-bold uppercase tracking-wider text-[10px] rounded-xl transition-colors shadow-2xs">
                        Kirim Pendaftaran Anak
                    </button>
                </form>
            </div>
        </div>

        {{-- Status Riwayat Pendaftaran --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl border border-[#EAEAEA] overflow-hidden shadow-xs">
                <div class="px-6 py-5 border-b border-[#EAEAEA]">
                    <h3 class="font-bold text-[#111111] text-base">Riwayat Pendaftaran Calon Murid</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-[#787774] border-collapse">
                        <thead class="bg-[#FBFBFA] text-[10px] font-bold uppercase tracking-wider text-[#787774] border-b border-[#EAEAEA]">
                            <tr>
                                <th class="px-6 py-3.5">No. Pendaftaran</th>
                                <th class="px-6 py-3.5">Nama Calon Murid</th>
                                <th class="px-6 py-3.5">Program</th>
                                <th class="px-6 py-3.5">Tanggal Daftar</th>
                                <th class="px-6 py-3.5 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EAEAEA]">
                            @forelse($pmbList as $pmb)
                                <tr class="hover:bg-[#F9F9F8] transition-colors">
                                    <td class="px-6 py-4 font-mono font-bold text-[#111111]">{{ $pmb->nomor_pendaftaran }}</td>
                                    <td class="px-6 py-4 font-semibold text-[#111111]">{{ $pmb->nama_lengkap }}</td>
                                    <td class="px-6 py-4 text-xs font-semibold">{{ $pmb->tujuan_program }}</td>
                                    <td class="px-6 py-4 text-xs">
                                        {{ $pmb->created_at->format('d/m/Y') }}
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @if($pmb->status == 'baru')
                                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-blue-50 text-blue-700 border border-blue-200">Baru</span>
                                        @elseif($pmb->status == 'diproses')
                                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-amber-50 text-amber-700 border border-amber-200">Proses</span>
                                        @elseif($pmb->status == 'diterima')
                                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">Diterima</span>
                                        @else
                                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-rose-50 text-rose-700 border border-rose-200">Ditolak</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-[#A09F9C] font-medium">
                                        Belum ada riwayat pendaftaran anak yang Anda ajukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
@endsection
