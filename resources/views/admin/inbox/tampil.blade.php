@extends('layouts.admin')

@section('judul_halaman', 'Detail Pesan — ' . $pesan->nama_pengirim)

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-[#787774]">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-[#111111] transition-colors">Admin</a>
        <span>/</span>
        <a href="{{ route('admin.inbox.index') }}" class="hover:text-[#111111] transition-colors">Inbox</a>
        <span>/</span>
        <span class="font-semibold text-[#111111]">Detail Pesan</span>
    </nav>
@endsection

@section('konten')
    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl sm:text-4xl font-serif italic text-[#111111] tracking-tight">
                Pesan dari {{ $pesan->nama_pengirim }}
            </h1>
            <p class="text-xs sm:text-sm text-[#787774] font-medium mt-1">
                {{ $pesan->created_at->translatedFormat('d F Y, H:i') }} WIB ·
                <span class="{{ $pesan->kelas_lencana }} text-[10px] font-bold uppercase tracking-wider">{{ $pesan->label_status }}</span>
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('admin.inbox.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-transparent hover:bg-[#F5F5F4] border border-[#EAEAEA] rounded-lg text-xs font-semibold uppercase tracking-wider text-[#787774] hover:text-[#111111] transition-all duration-200">
                ← Kembali ke Inbox
            </a>
            <a href="{{ route('admin.inbox.balas_wa', $pesan->id) }}" target="_blank"
               class="inline-flex items-center gap-2 px-4 py-2 bg-[#EDF3EC] hover:bg-[#D5EAD5] text-[#346538] border border-[#A7F3D0] rounded-lg text-xs font-semibold uppercase tracking-wider transition-all duration-200">
                Balas via WhatsApp ↗
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Detail Pesan --}}
        <div class="lg:col-span-2 bg-white rounded-lg border border-[#EAEAEA] overflow-hidden">
            <div class="px-6 py-5 border-b border-[#EAEAEA]">
                <h3 class="font-bold text-[#111111] text-base">Isi Pesan & Informasi</h3>
            </div>
            <div class="p-6 space-y-5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <p class="text-[10px] font-bold text-[#A09F9C] uppercase tracking-wider mb-1">Nama Pengirim</p>
                        <p class="font-semibold text-[#111111]">{{ $pesan->nama_pengirim }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-[#A09F9C] uppercase tracking-wider mb-1">Nomor WhatsApp</p>
                        <p class="font-mono font-semibold text-[#111111]">{{ $pesan->nomor_wa }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-[#A09F9C] uppercase tracking-wider mb-1">Kategori</p>
                        <div>
                            <span class="lencana lencana-biru text-[10px] font-bold uppercase tracking-wider bg-[#E1F3FE] text-[#1F6C9F] border border-[#BFDBFE] rounded-full px-2 py-0.5">{{ $pesan->label_kategori }}</span>
                        </div>
                    </div>
                    @if($pesan->tujuan_program)
                    <div>
                        <p class="text-[10px] font-bold text-[#A09F9C] uppercase tracking-wider mb-1">Program Tujuan</p>
                        <p class="font-semibold text-[#1F6C9F]">{{ $pesan->tujuan_program }}</p>
                    </div>
                    @endif
                    @if($pesan->daerah_asal)
                    <div>
                        <p class="text-[10px] font-bold text-[#A09F9C] uppercase tracking-wider mb-1">Daerah Asal</p>
                        <p class="font-medium text-[#787774]">{{ $pesan->daerah_asal }}</p>
                    </div>
                    @endif
                    @if($pesan->domisili_saat_ini)
                    <div>
                        <p class="text-[10px] font-bold text-[#A09F9C] uppercase tracking-wider mb-1">Domisili Saat Ini</p>
                        <p class="font-medium text-[#787774]">{{ $pesan->domisili_saat_ini }}</p>
                    </div>
                    @endif
                </div>

                @if($pesan->isi_pesan)
                <div>
                    <p class="text-[10px] font-bold text-[#A09F9C] uppercase tracking-wider mb-2">Isi Pesan</p>
                    <div class="bg-[#FBFBFA] rounded-lg p-4 text-xs sm:text-sm text-[#787774] leading-relaxed border border-[#EAEAEA]">
                        {{ $pesan->isi_pesan }}
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- Panel Aksi --}}
        <div class="space-y-6">
            {{-- Update Status --}}
            <div class="bg-white rounded-lg border border-[#EAEAEA] overflow-hidden">
                <div class="px-6 py-5 border-b border-[#EAEAEA]">
                    <h3 class="font-bold text-[#111111] text-base">Ubah Status</h3>
                </div>
                <div class="p-6">
                    <form method="POST" action="{{ route('admin.inbox.status', $pesan->id) }}">
                        @csrf
                        @method('PATCH')
                        <div class="mb-4">
                            <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider block mb-2">Status Pesan</label>
                            <select name="status" class="w-full px-3 py-2 border border-[#EAEAEA] rounded-lg text-xs focus:outline-none focus:border-[#111111] focus:ring-1 focus:ring-[#111111] bg-white text-[#111111]">
                                <option value="belum_dibalas" {{ $pesan->status === 'belum_dibalas' ? 'selected' : '' }}>Belum Dibalas</option>
                                <option value="sudah_dibalas" {{ $pesan->status === 'sudah_dibalas' ? 'selected' : '' }}>Sudah Dibalas</option>
                                <option value="diarsipkan" {{ $pesan->status === 'diarsipkan' ? 'selected' : '' }}>Diarsipkan</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider block mb-2">Catatan Admin</label>
                            <textarea name="catatan_admin" rows="3"
                                      class="w-full px-3 py-2 border border-[#EAEAEA] rounded-lg text-xs focus:outline-none focus:border-[#111111] focus:ring-1 focus:ring-[#111111] bg-white text-[#111111] resize-none"
                                      placeholder="Catatan internal admin...">{{ $pesan->catatan_admin }}</textarea>
                        </div>
                        <button type="submit"
                                class="w-full px-4 py-2 bg-[#111111] hover:bg-[#333333] text-white rounded-lg text-xs font-semibold uppercase tracking-wider transition-all duration-200">
                            Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>

            {{-- Konversi ke PMB --}}
            @if(in_array($pesan->kategori, ['calon_siswa', 'orang_tua']))
            <div class="bg-white rounded-lg border border-[#EAEAEA] overflow-hidden">
                <div class="px-6 py-5 border-b border-[#EAEAEA] bg-[#FAFDF9]">
                    <h3 class="font-bold text-[#346538] text-base">Konversi ke PMB</h3>
                    <p class="text-[10px] text-[#787774] mt-0.5">Buat data Pendaftaran PMB otomatis dari pesan ini.</p>
                </div>
                <div class="p-6">
                    @if($pesan->status === 'dikonversi_pmb')
                        <div class="flex items-center gap-2 p-3 bg-[#EDF3EC] border border-[#A7F3D0] rounded-lg">
                            <span class="text-sm">✅</span>
                            <p class="text-xs text-[#346538] font-semibold">Pesan ini sudah dikonversi ke PMB.</p>
                        </div>
                    @else
                        <p class="text-xs text-[#787774] mb-4 leading-relaxed">
                            Data berikut akan disalin ke formulir Pendaftaran PMB:<br>
                            <strong class="text-[#111111]">Nama:</strong> {{ $pesan->nama_pengirim }}<br>
                            <strong class="text-[#111111]">No. WA:</strong> {{ $pesan->nomor_wa }}<br>
                            @if($pesan->tujuan_program)<strong class="text-[#111111]">Program:</strong> {{ $pesan->tujuan_program }}<br>@endif
                            @if($pesan->daerah_asal)<strong class="text-[#111111]">Daerah:</strong> {{ $pesan->daerah_asal }}@endif
                        </p>
                        <form method="POST" action="{{ route('admin.inbox.konversi_pmb', $pesan->id) }}"
                              onsubmit="return confirm('Konversi pesan ini menjadi data Pendaftaran PMB?')">
                            @csrf
                            <button type="submit"
                                    class="w-full px-4 py-2 bg-[#EDF3EC] hover:bg-[#D5EAD5] text-[#346538] border border-[#A7F3D0] rounded-lg text-xs font-semibold uppercase tracking-wider transition-all duration-200">
                                ✦ Konversi ke PMB
                            </button>
                        </form>
                    @endif
                </div>
            </div>
            @endif

            {{-- Hapus Pesan --}}
            <div class="bg-white rounded-lg border border-[#FDEBEC] overflow-hidden">
                <div class="px-6 py-5 border-b border-[#FDEBEC] bg-[#FFF8F8]">
                    <h3 class="font-bold text-[#9F2F2D] text-base">Zona Bahaya</h3>
                </div>
                <div class="p-6">
                    <form method="POST" action="{{ route('admin.inbox.hapus', $pesan->id) }}"
                          onsubmit="return confirm('Hapus pesan ini secara permanen?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="w-full px-4 py-2 bg-[#FDEBEC] hover:bg-[#FCD2D4] text-[#9F2F2D] border border-[#FCD2D4] rounded-lg text-xs font-semibold uppercase tracking-wider transition-all duration-200">
                            Hapus Pesan Permanen
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
