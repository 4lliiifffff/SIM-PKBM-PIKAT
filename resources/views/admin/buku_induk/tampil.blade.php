@extends('layouts.admin')

@section('judul_halaman', 'Buku Induk — ' . $siswa->nama_lengkap)

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-[#787774]">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-[#111111] transition-colors">Admin</a>
        <span>/</span>
        <a href="{{ route('admin.buku_induk.index') }}" class="hover:text-[#111111] transition-colors">Buku Induk</a>
        <span>/</span>
        <span class="font-semibold text-[#111111]">Profil Siswa</span>
    </nav>
@endsection

@section('konten')
    <div x-data="{ tab: '{{ request('tab', 'buku_induk') }}' }">
        {{-- Flash Info Kredensial Baru Diterbitkan --}}
        @if(session('kredensial_dibuat'))
            @php $kred = session('kredensial_dibuat'); @endphp
            <div class="mb-6 p-6 rounded-2xl bg-white border border-[#EAEAEA] shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-6"
                 style="background: linear-gradient(135deg, rgba(16,185,129,0.06) 0%, transparent 80%);">
                <div class="space-y-2">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <h3 class="text-sm font-bold text-[#111111] uppercase tracking-wider">
                            Akun SIMPIKAT Otomatis Diterbitkan
                        </h3>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div class="p-3 rounded-xl bg-[#FBFBFA] border border-[#EAEAEA]">
                            <p class="font-bold text-[#111111] mb-1">🎓 Akun Peserta Didik</p>
                            <p class="text-[#787774]">Username: <span class="font-mono font-bold text-[#111111]">{{ $kred['siswa']['username'] }}</span></p>
                            <p class="text-[#787774]">Password: <span class="font-mono font-bold text-[#111111]">{{ $kred['siswa']['password'] }}</span></p>
                        </div>
                        @if(!empty($kred['wali']))
                            <div class="p-3 rounded-xl bg-[#FBFBFA] border border-[#EAEAEA]">
                                <p class="font-bold text-[#111111] mb-1">👨‍👩‍👧 Akun Orang Tua / Wali</p>
                                <p class="text-[#787774]">Username: <span class="font-mono font-bold text-[#111111]">{{ $kred['wali']['username'] }}</span></p>
                                @if(isset($kred['wali']['password']))
                                    <p class="text-[#787774]">Password: <span class="font-mono font-bold text-[#111111]">{{ $kred['wali']['password'] }}</span></p>
                                @endif
                                <p class="text-[10px] text-emerald-600 font-semibold mt-0.5">{{ $kred['wali']['tipe'] ?? 'Tertaut ke Murid' }}</p>
                            </div>
                        @endif
                    </div>
                </div>
                <div>
                    @php
                        $pesanWa = "Halo! Berikut informasi akun login resmi SIMPIKAT PKBM Pintar Berbakat:\n\n"
                            . "🎓 *AKUN SISWA*\nNama: {$kred['siswa']['nama']}\nUsername: {$kred['siswa']['username']}\nPassword: {$kred['siswa']['password']}\nPortal: " . url('/portal/masuk');
                        if (!empty($kred['wali']) && isset($kred['wali']['password'])) {
                            $pesanWa .= "\n\n👨‍👩‍👧 *AKUN ORANG TUA / WALI*\nUsername: {$kred['wali']['username']}\nPassword: {$kred['wali']['password']}\nPortal: " . url('/portal/masuk');
                        }
                    @endphp
                    <button type="button"
                            onclick="navigator.clipboard.writeText(`{{ addslashes($pesanWa) }}`).then(() => alert('Teks informasi akun berhasil disalin ke clipboard! Siap dikirim ke WhatsApp orang tua/siswa.'))"
                            class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl text-xs font-bold uppercase tracking-wider transition-colors shadow-2xs">
                        📋 Salin Info Akun ke WA
                    </button>
                </div>
            </div>
        @endif

        {{-- Header Halaman --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
            <div class="flex items-center gap-4">
                @if($siswa->pasfoto_url)
                    <img src="{{ asset('storage/' . $siswa->pasfoto_url) }}" alt="Pasfoto" class="w-16 h-16 object-cover rounded-xl border border-[#EAEAEA] shadow-sm flex-shrink-0">
                @else
                    <div class="w-16 h-16 rounded-xl border border-[#EAEAEA] bg-[#F5F5F4] flex items-center justify-center text-2xl flex-shrink-0">
                        👤
                    </div>
                @endif
                <div>
                    <div class="flex items-center gap-2">
                        <span class="font-mono text-xs text-[#787774] font-semibold">{{ $siswa->nomor_register }}</span>
                        @if($siswa->is_dikunci)
                            <span class="px-2 py-0.5 rounded-full text-[9px] font-bold uppercase bg-[#EDF3EC] text-[#346538] border border-[#A7F3D0]">
                                🔒 Sah & Dikunci
                            </span>
                        @else
                            <span class="px-2 py-0.5 rounded-full text-[9px] font-bold uppercase bg-[#FBF3DB] text-[#956400] border border-[#FDE68A]">
                                ✏️ Draft / Terbuka
                            </span>
                        @endif
                    </div>
                    <h1 class="text-3xl sm:text-4xl font-serif italic text-[#111111] tracking-tight mt-1">
                        {{ $siswa->nama_lengkap }}
                    </h1>
                    <p class="text-xs sm:text-sm text-[#787774] font-medium mt-0.5">
                        Terdaftar pada program <span class="font-semibold text-[#111111]">{{ $siswa->program_pendidikan }}</span> (Kelas {{ $siswa->tingkat_kelas }}).
                    </p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('admin.buku_induk.edit', $siswa->id) }}"
                   class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-white hover:bg-[#F5F5F4] border border-[#EAEAEA] rounded-lg text-xs font-semibold uppercase tracking-wider text-[#787774] hover:text-[#111111] transition-all duration-200">
                    Edit Buku Induk
                </a>
                <form method="POST" action="{{ route('admin.buku_induk.kunci', $siswa->id) }}">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-[#111111] hover:bg-[#222222] text-white rounded-lg text-xs font-semibold uppercase tracking-wider transition-all duration-200">
                        {{ $siswa->is_dikunci ? '🔓 Buka Kunci Berkas' : '🔒 Kunci Berkas & Sahkan' }}
                    </button>
                </form>
                <a href="{{ route('admin.buku_induk.index') }}"
                   class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-transparent hover:bg-[#F5F5F4] border border-[#EAEAEA] rounded-lg text-xs font-semibold uppercase tracking-wider text-[#787774] hover:text-[#111111] transition-all duration-200">
                    ← Kembali
                </a>
            </div>
        </div>

        {{-- Tab Switcher --}}
        <div class="flex border-b border-[#EAEAEA] gap-2 mb-6">
            <button type="button" @click="tab = 'buku_induk'" :class="tab === 'buku_induk' ? 'border-[#111111] text-[#111111]' : 'border-transparent text-[#787774] hover:text-[#111111]'"
                    class="px-4 py-2.5 text-xs font-bold uppercase tracking-wider border-b-2 transition-all">
                Identitas Buku Induk (A-L)
            </button>
            <button type="button" @click="tab = 'rapor'" :class="tab === 'rapor' ? 'border-[#111111] text-[#111111]' : 'border-transparent text-[#787774] hover:text-[#111111]'"
                    class="px-4 py-2.5 text-xs font-bold uppercase tracking-wider border-b-2 transition-all">
                Data Nilai / e-Raport
            </button>
            <button type="button" @click="tab = 'inspeksi'" :class="tab === 'inspeksi' ? 'border-[#111111] text-[#111111]' : 'border-transparent text-[#787774] hover:text-[#111111]'"
                    class="px-4 py-2.5 text-xs font-bold uppercase tracking-wider border-b-2 transition-all">
                Log Inspeksi & Berkas
            </button>
        </div>

        {{-- TAB 1: IDENTITAS LENGKAP BUKU INDUK (A-L) --}}
        <div x-show="tab === 'buku_induk'" class="space-y-6" x-cloak>
            {{-- Bagian A, B, C, D --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                {{-- A. Diri Siswa --}}
                <div class="bg-white rounded-xl border border-[#EAEAEA] p-6 shadow-2xs">
                    <h3 class="text-xs font-bold text-[#111111] uppercase tracking-wider border-b border-[#EAEAEA] pb-3.5 mb-4">
                        A. Keterangan Tentang Diri Siswa
                    </h3>
                    <table class="w-full text-xs text-[#787774] divide-y divide-[#F5F5F4]">
                        <tr class="py-2.5 flex justify-between gap-4">
                            <td class="font-semibold text-[#111111]">1. Nama Lengkap (Panggilan)</td>
                            <td class="text-right font-medium">{{ $siswa->nama_lengkap }} ({{ $siswa->nama_panggilan ?? '-' }})</td>
                        </tr>
                        <tr class="py-2.5 flex justify-between gap-4">
                            <td class="font-semibold text-[#111111]">2. Jenis Kelamin</td>
                            <td class="text-right font-medium">{{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                        </tr>
                        <tr class="py-2.5 flex justify-between gap-4">
                            <td class="font-semibold text-[#111111]">3. Tempat & Tanggal Lahir</td>
                            <td class="text-right font-medium">{{ $siswa->tempat_lahir }}, {{ $siswa->tanggal_lahir ? $siswa->tanggal_lahir->translatedFormat('d F Y') : '-' }}</td>
                        </tr>
                        <tr class="py-2.5 flex justify-between gap-4">
                            <td class="font-semibold text-[#111111]">4. Agama</td>
                            <td class="text-right font-medium">{{ $siswa->agama }}</td>
                        </tr>
                        <tr class="py-2.5 flex justify-between gap-4">
                            <td class="font-semibold text-[#111111]">5. Kewarganegaraan</td>
                            <td class="text-right font-medium">{{ $siswa->kewarganegaraan }}</td>
                        </tr>
                        <tr class="py-2.5 flex justify-between gap-4">
                            <td class="font-semibold text-[#111111]">6. Anak Keberapa</td>
                            <td class="text-right font-medium">{{ $siswa->anak_keberapa ?? '-' }}</td>
                        </tr>
                        <tr class="py-2.5 flex justify-between gap-4">
                            <td class="font-semibold text-[#111111]">7. Jumlah Saudara Kandung</td>
                            <td class="text-right font-medium">{{ $siswa->jumlah_saudara_kandung }} orang</td>
                        </tr>
                        <tr class="py-2.5 flex justify-between gap-4">
                            <td class="font-semibold text-[#111111]">8. Jumlah Saudara Tiri</td>
                            <td class="text-right font-medium">{{ $siswa->jumlah_saudara_tiri }} orang</td>
                        </tr>
                        <tr class="py-2.5 flex justify-between gap-4">
                            <td class="font-semibold text-[#111111]">9. Jumlah Saudara Angkat</td>
                            <td class="text-right font-medium">{{ $siswa->jumlah_saudara_angkat }} orang</td>
                        </tr>
                        <tr class="py-2.5 flex justify-between gap-4">
                            <td class="font-semibold text-[#111111]">10. Anak Yatim / Yatim Piatu</td>
                            <td class="text-right font-medium">{{ $siswa->status_yatim ?? 'Tidak' }}</td>
                        </tr>
                        <tr class="py-2.5 flex justify-between gap-4">
                            <td class="font-semibold text-[#111111]">11. Bahasa Sehari-hari</td>
                            <td class="text-right font-medium">{{ $siswa->bahasa_harian ?? '-' }}</td>
                        </tr>
                    </table>
                </div>

                {{-- B. Tempat Tinggal & C. Kesehatan --}}
                <div class="space-y-6">
                    <div class="bg-white rounded-xl border border-[#EAEAEA] p-6 shadow-2xs">
                        <h3 class="text-xs font-bold text-[#111111] uppercase tracking-wider border-b border-[#EAEAEA] pb-3.5 mb-4">
                            B. Keterangan Tempat Tinggal
                        </h3>
                        <table class="w-full text-xs text-[#787774] divide-y divide-[#F5F5F4]">
                            <tr class="py-2.5 flex justify-between gap-4">
                                <td class="font-semibold text-[#111111]">12. Alamat Rumah</td>
                                <td class="text-right font-medium w-2/3">{{ $siswa->alamat_lengkap }}</td>
                            </tr>
                            <tr class="py-2.5 flex justify-between gap-4">
                                <td class="font-semibold text-[#111111]">13. Nomor Telepon / WA</td>
                                <td class="text-right font-medium font-mono">{{ $siswa->nomor_wa }}</td>
                            </tr>
                            <tr class="py-2.5 flex justify-between gap-4">
                                <td class="font-semibold text-[#111111]">14. Tinggal / Kost</td>
                                <td class="text-right font-medium">{{ $siswa->tinggal_dengan ?? '-' }}</td>
                            </tr>
                            <tr class="py-2.5 flex justify-between gap-4">
                                <td class="font-semibold text-[#111111]">15. Jarak ke Sekolah</td>
                                <td class="text-right font-medium">{{ $siswa->jarak_sekolah ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>

                    <div class="bg-white rounded-xl border border-[#EAEAEA] p-6 shadow-2xs">
                        <h3 class="text-xs font-bold text-[#111111] uppercase tracking-wider border-b border-[#EAEAEA] pb-3.5 mb-4">
                            C. Keterangan Kesehatan
                        </h3>
                        <table class="w-full text-xs text-[#787774] divide-y divide-[#F5F5F4]">
                            <tr class="py-2.5 flex justify-between gap-4">
                                <td class="font-semibold text-[#111111]">16. Golongan Darah</td>
                                <td class="text-right font-medium font-bold text-rose-600">{{ $siswa->golongan_darah ?? '-' }}</td>
                            </tr>
                            <tr class="py-2.5 flex justify-between gap-4">
                                <td class="font-semibold text-[#111111]">17. Penyakit Pernah Diderita</td>
                                <td class="text-right font-medium">{{ $siswa->penyakit_diderita ?? '-' }}</td>
                            </tr>
                            <tr class="py-2.5 flex justify-between gap-4">
                                <td class="font-semibold text-[#111111]">18. Kelainan Jasmani</td>
                                <td class="text-right font-medium">{{ $siswa->kelainan_jasmani ?? '-' }}</td>
                            </tr>
                            <tr class="py-2.5 flex justify-between gap-4">
                                <td class="font-semibold text-[#111111]">19. Tinggi & Berat Badan</td>
                                <td class="text-right font-medium">
                                    @if($siswa->tinggi_badan) {{ $siswa->tinggi_badan }} cm @else - @endif /
                                    @if($siswa->berat_badan) {{ $siswa->berat_badan }} kg @else - @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            {{-- D. Pendidikan Sebelumnya & Penempatan --}}
            <div class="bg-white rounded-xl border border-[#EAEAEA] p-6 shadow-2xs">
                <h3 class="text-xs font-bold text-[#111111] uppercase tracking-wider border-b border-[#EAEAEA] pb-3.5 mb-4">
                    D. Keterangan Pendidikan
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-xs text-[#787774]">
                    <div>
                        <h4 class="font-bold text-[#111111] uppercase mb-2">20. Pendidikan Sebelumnya</h4>
                        <p class="py-1"><span class="font-medium text-[#111111]">Lulusan Dari:</span> {{ $siswa->pendidikan_sebelumnya_lulusan ?? '-' }}</p>
                        <p class="py-1"><span class="font-medium text-[#111111]">Tanggal STTB:</span> {{ $siswa->pendidikan_sebelumnya_tanggal_sttb ? $siswa->pendidikan_sebelumnya_tanggal_sttb->translatedFormat('d F Y') : '-' }}</p>
                        <p class="py-1"><span class="font-medium text-[#111111]">Nomor STTB:</span> {{ $siswa->pendidikan_sebelumnya_nomor_sttb ?? '-' }}</p>
                        <p class="py-1"><span class="font-medium text-[#111111]">Lama Belajar:</span> {{ $siswa->pendidikan_sebelumnya_lama_belajar ?? '-' }}</p>
                    </div>
                    <div>
                        <h4 class="font-bold text-[#111111] uppercase mb-2">21. Pindahan</h4>
                        <p class="py-1"><span class="font-medium text-[#111111]">Dari Sekolah:</span> {{ $siswa->pindahan_dari_sekolah ?? '-' }}</p>
                        <p class="py-1"><span class="font-medium text-[#111111]">Alasan Pindah:</span> {{ $siswa->pindahan_alasan ?? '-' }}</p>
                    </div>
                    <div>
                        <h4 class="font-bold text-[#111111] uppercase mb-2">22. Diterima Di Sekolah Ini</h4>
                        <p class="py-1"><span class="font-medium text-[#111111]">Tingkat/Rombel:</span> Kelas {{ $siswa->tingkat_kelas }} ({{ $siswa->diterima_di_kelompok ?? '-' }})</p>
                        <p class="py-1"><span class="font-medium text-[#111111]">Program:</span> {{ $siswa->program_pendidikan }}</p>
                        <p class="py-1"><span class="font-medium text-[#111111]">Jurusan:</span> {{ $siswa->diterima_di_jurusan ?? 'Umum' }}</p>
                        <p class="py-1"><span class="font-medium text-[#111111]">Tanggal Diterima:</span> {{ $siswa->diterima_di_tanggal ? $siswa->diterima_di_tanggal->translatedFormat('d F Y') : '-' }}</p>
                    </div>
                </div>
            </div>

            {{-- E, F, G. Orang Tua & Wali --}}
            <div class="bg-white rounded-xl border border-[#EAEAEA] p-6 shadow-2xs">
                <h3 class="text-xs font-bold text-[#111111] uppercase tracking-wider border-b border-[#EAEAEA] pb-3.5 mb-6">
                    E, F, G. Keterangan Orang Tua & Wali
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-xs text-[#787774]">
                    {{-- Ayah --}}
                    <div class="space-y-2">
                        <h4 class="font-bold text-[#111111] uppercase border-b pb-1 mb-2">E. Ayah Kandung</h4>
                        <p><span class="font-semibold text-[#111111]">Nama:</span> {{ $siswa->nama_ayah ?? '-' }}</p>
                        <p><span class="font-semibold text-[#111111]">Lahir:</span> {{ $siswa->tempat_lahir_ayah ?? '-' }}, {{ $siswa->tanggal_lahir_ayah ? $siswa->tanggal_lahir_ayah->translatedFormat('d F Y') : '-' }}</p>
                        <p><span class="font-semibold text-[#111111]">Agama/WNI:</span> {{ $siswa->agama_ayah ?? '-' }} / {{ $siswa->kewarganegaraan_ayah ?? '-' }}</p>
                        <p><span class="font-semibold text-[#111111]">Didik/Kerja:</span> {{ $siswa->pendidikan_ayah ?? '-' }} / {{ $siswa->pekerjaan_ayah ?? '-' }}</p>
                        <p><span class="font-semibold text-[#111111]">Penghasilan:</span> {{ $siswa->penghasilan_ayah ?? '-' }}</p>
                        <p><span class="font-semibold text-[#111111]">Telepon:</span> {{ $siswa->telepon_ayah ?? '-' }}</p>
                        <p><span class="font-semibold text-[#111111]">Alamat:</span> {{ $siswa->alamat_ayah ?? '-' }}</p>
                        <p><span class="font-semibold text-[#111111]">Status:</span> {{ $siswa->status_hidup_ayah ?? 'Masih Hidup' }}</p>
                    </div>

                    {{-- Ibu --}}
                    <div class="space-y-2">
                        <h4 class="font-bold text-[#111111] uppercase border-b pb-1 mb-2">F. Ibu Kandung</h4>
                        <p><span class="font-semibold text-[#111111]">Nama:</span> {{ $siswa->nama_ibu ?? '-' }}</p>
                        <p><span class="font-semibold text-[#111111]">Lahir:</span> {{ $siswa->tempat_lahir_ibu ?? '-' }}, {{ $siswa->tanggal_lahir_ibu ? $siswa->tanggal_lahir_ibu->translatedFormat('d F Y') : '-' }}</p>
                        <p><span class="font-semibold text-[#111111]">Agama/WNI:</span> {{ $siswa->agama_ibu ?? '-' }} / {{ $siswa->kewarganegaraan_ibu ?? '-' }}</p>
                        <p><span class="font-semibold text-[#111111]">Didik/Kerja:</span> {{ $siswa->pendidikan_ibu ?? '-' }} / {{ $siswa->pekerjaan_ibu ?? '-' }}</p>
                        <p><span class="font-semibold text-[#111111]">Penghasilan:</span> {{ $siswa->penghasilan_ibu ?? '-' }}</p>
                        <p><span class="font-semibold text-[#111111]">Telepon:</span> {{ $siswa->telepon_ibu ?? '-' }}</p>
                        <p><span class="font-semibold text-[#111111]">Alamat:</span> {{ $siswa->alamat_ibu ?? '-' }}</p>
                        <p><span class="font-semibold text-[#111111]">Status:</span> {{ $siswa->status_hidup_ibu ?? 'Masih Hidup' }}</p>
                    </div>

                    {{-- Wali --}}
                    <div class="space-y-2">
                        <h4 class="font-bold text-[#111111] uppercase border-b pb-1 mb-2">G. Wali</h4>
                        <p><span class="font-semibold text-[#111111]">Nama:</span> {{ $siswa->nama_wali ?? '-' }}</p>
                        <p><span class="font-semibold text-[#111111]">Lahir:</span> {{ $siswa->tempat_lahir_wali ?? '-' }}, {{ $siswa->tanggal_lahir_wali ? $siswa->tanggal_lahir_wali->translatedFormat('d F Y') : '-' }}</p>
                        <p><span class="font-semibold text-[#111111]">Agama/WNI:</span> {{ $siswa->agama_wali ?? '-' }} / {{ $siswa->kewarganegaraan_wali ?? '-' }}</p>
                        <p><span class="font-semibold text-[#111111]">Didik/Kerja:</span> {{ $siswa->pendidikan_wali ?? '-' }} / {{ $siswa->pekerjaan_wali ?? '-' }}</p>
                        <p><span class="font-semibold text-[#111111]">Penghasilan:</span> {{ $siswa->penghasilan_wali ?? '-' }}</p>
                        <p><span class="font-semibold text-[#111111]">Telepon:</span> {{ $siswa->telepon_wali ?? '-' }}</p>
                        <p><span class="font-semibold text-[#111111]">Alamat:</span> {{ $siswa->alamat_wali ?? '-' }}</p>
                    </div>
                </div>
            </div>

            {{-- H, I, J, K, L. Hobi, Perkembangan & Prestasi --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                {{-- H, I, J --}}
                <div class="space-y-6">
                    {{-- Hobi --}}
                    <div class="bg-white rounded-xl border border-[#EAEAEA] p-6 shadow-2xs">
                        <h3 class="text-xs font-bold text-[#111111] uppercase tracking-wider border-b border-[#EAEAEA] pb-3 mb-4">
                            H. Kegemaran Siswa
                        </h3>
                        <table class="w-full text-xs text-[#787774] divide-y divide-[#F5F5F4]">
                            <tr class="py-2 flex justify-between gap-4">
                                <td class="font-semibold text-[#111111]">49. Kesenian</td>
                                <td class="text-right font-medium">{{ $siswa->hobi_kesenian ?? '-' }}</td>
                            </tr>
                            <tr class="py-2 flex justify-between gap-4">
                                <td class="font-semibold text-[#111111]">50. Olah Raga</td>
                                <td class="text-right font-medium">{{ $siswa->hobi_olahraga ?? '-' }}</td>
                            </tr>
                            <tr class="py-2 flex justify-between gap-4">
                                <td class="font-semibold text-[#111111]">51. Organisasi / Sosial</td>
                                <td class="text-right font-medium">{{ $siswa->hobi_organisasi ?? '-' }}</td>
                            </tr>
                            <tr class="py-2 flex justify-between gap-4">
                                <td class="font-semibold text-[#111111]">52. Lain-lain</td>
                                <td class="text-right font-medium">{{ $siswa->hobi_lainnya ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>

                    {{-- Perkembangan & Keluar --}}
                    <div class="bg-white rounded-xl border border-[#EAEAEA] p-6 shadow-2xs">
                        <h3 class="text-xs font-bold text-[#111111] uppercase tracking-wider border-b border-[#EAEAEA] pb-3 mb-4">
                            I. Perkembangan Siswa
                        </h3>
                        <table class="w-full text-xs text-[#787774] divide-y divide-[#F5F5F4]">
                            <tr class="py-2 flex justify-between gap-4">
                                <td class="font-semibold text-[#111111]">53. Beasiswa</td>
                                <td class="text-right font-medium">{{ $siswa->perkembangan_beasiswa ?? '-' }}</td>
                            </tr>
                            <tr class="py-2 flex justify-between gap-4">
                                <td class="font-semibold text-[#111111]">54. Meninggalkan Sekolah</td>
                                <td class="text-right font-medium">
                                    @if($siswa->meninggalkan_sekolah_tanggal)
                                        Tgl {{ $siswa->meninggalkan_sekolah_tanggal->translatedFormat('d/m/Y') }} ({{ $siswa->meninggalkan_sekolah_alasan }})
                                    @else - @endif
                                </td>
                            </tr>
                            <tr class="py-2 flex justify-between gap-4">
                                <td class="font-semibold text-[#111111]">55. Tamat Belajar / STTB</td>
                                <td class="text-right font-medium">
                                    @if($siswa->akhir_pendidikan_tamat)
                                        {{ $siswa->akhir_pendidikan_tamat }} (No. STTB: {{ $siswa->akhir_pendidikan_nomor_sttb ?? '-' }})
                                    @else - @endif
                                </td>
                            </tr>
                        </table>
                    </div>

                    {{-- Selesai Didik --}}
                    <div class="bg-white rounded-xl border border-[#EAEAEA] p-6 shadow-2xs">
                        <h3 class="text-xs font-bold text-[#111111] uppercase tracking-wider border-b border-[#EAEAEA] pb-3 mb-4">
                            J. Rencana Setelah Selesai Pendidikan
                        </h3>
                        <table class="w-full text-xs text-[#787774] divide-y divide-[#F5F5F4]">
                            <tr class="py-2 flex justify-between gap-4">
                                <td class="font-semibold text-[#111111]">56. Melanjutkan Di</td>
                                <td class="text-right font-medium">{{ $siswa->selesai_melanjutkan_di ?? '-' }}</td>
                            </tr>
                            <tr class="py-2 flex justify-between gap-4">
                                <td class="font-semibold text-[#111111]">57. Bekerja</td>
                                <td class="text-right font-medium">
                                    @if($siswa->selesai_bekerja_perusahaan)
                                        Di {{ $siswa->selesai_bekerja_perusahaan }} @if($siswa->selesai_bekerja_tanggal) (Mulai {{ $siswa->selesai_bekerja_tanggal->translatedFormat('d/m/Y') }}) @endif
                                    @else - @endif
                                </td>
                            </tr>
                            <tr class="py-2 flex justify-between gap-4">
                                <td class="font-semibold text-[#111111]">58. Penghasilan</td>
                                <td class="text-right font-medium">{{ $siswa->selesai_bekerja_penghasilan ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                {{-- K & L: Prestasi & Lainnya --}}
                <div class="space-y-6">
                    <div class="bg-white rounded-xl border border-[#EAEAEA] p-6 shadow-2xs">
                        <h3 class="text-xs font-bold text-[#111111] uppercase tracking-wider border-b border-[#EAEAEA] pb-3 mb-4">
                            K. Catatan Prestasi Siswa
                        </h3>
                        @if($siswa->catatan_prestasi && is_array($siswa->catatan_prestasi) && count($siswa->catatan_prestasi) > 0)
                            <div class="divide-y divide-[#F5F5F4]">
                                @foreach($siswa->catatan_prestasi as $idx => $pres)
                                    <div class="py-3 text-xs text-[#787774]">
                                        <div class="flex items-center justify-between font-semibold text-[#111111]">
                                            <span>{{ $idx + 1 }}. {{ $pres['nama'] }}</span>
                                            <span class="text-[10px] text-[#A09F9C] font-mono">{{ $pres['tahun'] ?? '' }}</span>
                                        </div>
                                        @if($pres['keterangan'])
                                            <p class="mt-1 text-[11px] leading-relaxed text-[#787774]">{{ $pres['keterangan'] }}</p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-xs text-[#A09F9C] font-medium py-4 text-center">Belum ada catatan prestasi.</p>
                        @endif
                    </div>

                    <div class="bg-white rounded-xl border border-[#EAEAEA] p-6 shadow-2xs">
                        <h3 class="text-xs font-bold text-[#111111] uppercase tracking-wider border-b border-[#EAEAEA] pb-3 mb-4">
                            L. Lain-lain
                        </h3>
                        <p class="text-xs text-[#787774] leading-relaxed font-medium">
                            {{ $siswa->lain_lain ?? 'Tidak ada catatan tambahan.' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- TAB 2: DATA NILAI / E-RAPORT --}}
        <div x-show="tab === 'rapor'" class="space-y-6" x-cloak>
            <div class="bg-white rounded-xl border border-[#EAEAEA] p-6 shadow-2xs">
                <div class="flex items-center justify-between border-b border-[#EAEAEA] pb-4 mb-6">
                    <div>
                        <h3 class="text-base font-bold text-[#111111]">Riwayat e-Raport / Lembar Hasil Belajar</h3>
                        <p class="text-xs text-[#787774] mt-0.5">Daftar lembar nilai yang telah diterbitkan atau draf untuk peserta didik ini.</p>
                    </div>
                    <a href="{{ route('admin.buku_induk.rapor.buat', $siswa->id) }}"
                       class="px-4 py-2 bg-[#111111] hover:bg-[#222222] text-white rounded-lg text-xs font-semibold uppercase tracking-wider transition-colors">
                        + Buat Rapor Baru
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-[#787774]">
                        <thead class="bg-[#FBFBFA] text-[10px] font-bold uppercase tracking-wider border-b border-[#EAEAEA]">
                            <tr>
                                <th class="px-5 py-3">Tahun Ajaran</th>
                                <th class="px-5 py-3">Rombel / Kelas</th>
                                <th class="px-5 py-3">Sakit/Izin/Alpa</th>
                                <th class="px-5 py-3">Status Terbit</th>
                                <th class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EAEAEA]">
                            @forelse($siswa->rapor as $r)
                                <tr class="hover:bg-[#F9F9F8] transition-colors">
                                    <td class="px-5 py-4 font-semibold text-[#111111]">
                                        T.A. {{ $r->tahunAjaran->kode ?? '-' }}
                                    </td>
                                    <td class="px-5 py-4 font-medium text-[#1F6C9F]">{{ $r->rombel->nama_rombel ?? '-' }}</td>
                                    <td class="px-5 py-4 font-mono text-[#787774]">
                                        S: {{ $r->sakit }} | I: {{ $r->izin }} | A: {{ $r->alpa }}
                                    </td>
                                    <td class="px-5 py-4">
                                        @if($r->is_terbit)
                                            <span class="px-2 py-0.5 rounded-full text-[9px] font-bold uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">Terbit</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-full text-[9px] font-bold uppercase bg-amber-50 text-amber-700 border border-amber-200">Draf</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 text-right flex justify-end gap-2">
                                        <a href="{{ route('admin.buku_induk.rapor.tampil', [$siswa->id, $r->id]) }}"
                                           class="px-2.5 py-1.5 bg-[#F5F5F4] hover:bg-[#EAEAEA] text-[#111111] border border-[#EAEAEA] rounded-md font-semibold transition-colors">
                                            Buka Rapor
                                        </a>
                                        <a href="{{ route('admin.buku_induk.rapor.edit', [$siswa->id, $r->id]) }}"
                                           class="px-2.5 py-1.5 bg-white hover:bg-[#F5F5F4] text-[#787774] border border-[#EAEAEA] rounded-md font-semibold transition-colors">
                                            Edit Nilai
                                        </a>
                                        <form method="POST" action="{{ route('admin.buku_induk.rapor.hapus', [$siswa->id, $r->id]) }}"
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
                                    <td colspan="5" class="px-5 py-8 text-center text-[#A09F9C] font-medium">Belum ada lembar rapor yang dibuat untuk siswa ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- TAB 3: LOG INSPEKSI & BERKAS --}}
        <div x-show="tab === 'inspeksi'" class="grid grid-cols-1 lg:grid-cols-2 gap-6" x-cloak>
            {{-- Dokumen Pendukung --}}
            <div class="bg-white rounded-xl border border-[#EAEAEA] p-6 shadow-2xs">
                <h3 class="text-xs font-bold text-[#111111] uppercase tracking-wider border-b border-[#EAEAEA] pb-3 mb-4">
                    Berkas / Dokumen Pendukung
                </h3>
                @if($siswa->dokumen && count($siswa->dokumen) > 0)
                    <div class="space-y-3">
                        @foreach($siswa->dokumen as $dok)
                            <div class="flex items-center justify-between border border-[#EAEAEA] p-3 rounded-lg bg-[#FBFBFA]">
                                <div>
                                    <p class="text-xs font-bold text-[#111111] capitalize">{{ str_replace('_', ' ', $dok->jenis_dokumen) }}</p>
                                    <p class="text-[10px] text-[#A09F9C] font-mono mt-0.5">{{ $dok->nama_berkas }}</p>
                                </div>
                                <a href="{{ asset('storage/' . $dok->path_berkas) }}" target="_blank"
                                   class="px-3 py-1.5 bg-white border border-[#EAEAEA] text-[#787774] hover:text-[#111111] rounded-md text-[10px] font-bold uppercase transition-colors">
                                    Unduh WebP
                                </a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-xs text-[#A09F9C] font-medium py-6 text-center">Belum ada dokumen yang diunggah.</p>
                @endif
            </div>

            {{-- Form Log Pemeriksaan & Histori --}}
            <div class="space-y-6">
                {{-- Form Catat Inspeksi --}}
                <div class="bg-white rounded-xl border border-[#EAEAEA] p-6 shadow-2xs">
                    <h3 class="font-bold text-[#111111] text-xs uppercase tracking-wider border-b border-[#EAEAEA] pb-3 mb-4">
                        Catat Log Inspeksi / Pemeriksaan Berkas
                    </h3>
                    <form method="POST" action="{{ route('admin.buku_induk.inspek', $siswa->id) }}">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-[10px] font-bold text-[#787774] uppercase tracking-wider mb-1.5">Jabatan Pemeriksa</label>
                            <input type="text" name="jabatan_pemeriksa" value="Petugas Admin PKBM"
                                   class="w-full px-3 py-2 text-xs border border-[#EAEAEA] rounded-lg bg-[#FBFBFA] text-[#111111] focus:outline-none" required>
                        </div>
                        <div class="mb-5">
                            <label class="block text-[10px] font-bold text-[#787774] uppercase tracking-wider mb-1.5">Catatan Inspeksi</label>
                            <textarea name="catatan_pemeriksaan" rows="3"
                                      class="w-full px-3 py-2 text-xs border border-[#EAEAEA] rounded-lg bg-[#FBFBFA] text-[#111111] focus:outline-none resize-none"
                                      placeholder="Contoh: Berkas KK, Ijazah Terakhir, dan Akta Lahir sesuai..." required></textarea>
                        </div>
                        <button type="submit"
                                class="px-4 py-2 bg-[#111111] hover:bg-[#333333] text-white rounded-lg text-xs font-semibold uppercase tracking-wider transition-colors shadow-2xs">
                            Simpan Log Inspeksi
                        </button>
                    </form>
                </div>

                {{-- Riwayat Inspeksi --}}
                <div class="bg-white rounded-xl border border-[#EAEAEA] p-6 shadow-2xs">
                    <h3 class="text-xs font-bold text-[#111111] uppercase tracking-wider border-b border-[#EAEAEA] pb-3 mb-4">
                        Riwayat Pemeriksaan Buku Induk
                    </h3>
                    @if($siswa->pemeriksaanBukuInduk && count($siswa->pemeriksaanBukuInduk) > 0)
                        <div class="space-y-4">
                            @foreach($siswa->pemeriksaanBukuInduk as $insp)
                                <div class="text-xs border-l-2 border-[#111111] pl-3.5 py-1">
                                    <div class="flex items-center justify-between text-[#787774] font-medium">
                                        <span class="font-bold text-[#111111]">{{ $insp->pemeriksa->nama ?? 'Pemeriksa' }}</span>
                                        <span>{{ \Carbon\Carbon::parse($insp->tanggal_pemeriksaan)->translatedFormat('d M Y') }}</span>
                                    </div>
                                    <p class="text-[10px] text-[#A09F9C] mt-0.5">{{ $insp->jabatan_pemeriksa }}</p>
                                    <p class="mt-1.5 leading-relaxed text-[#475569] italic">"{{ $insp->catatan_pemeriksaan }}"</p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-xs text-[#A09F9C] font-medium py-6 text-center">Belum ada riwayat pemeriksaan berkas.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
