@extends('layouts.admin')
@section('judul_halaman', 'Profil Pimpinan')
@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-[#787774]">
        <a href="{{ route('admin.akreditasi.dashboard') }}" class="hover:text-[#111111]">Akreditasi</a>
        <span>/</span><span class="font-medium text-[#111111]">Profil Pimpinan</span>
    </nav>
@endsection
@section('konten')
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-serif italic text-[#111111]">Profil Pimpinan</h1>
            <p class="text-xs text-[#787774] mt-1">Butir 30 & 31 — Latar belakang & diklat kepemimpinan</p>
        </div>
        <button onclick="document.getElementById('modal-tambah').showModal()"
            class="inline-flex items-center gap-2 px-4 py-2 bg-[#111111] text-white text-xs font-bold rounded-lg hover:bg-[#333333] transition-colors">
            + Tambah Pimpinan
        </button>
    </div>

    {{-- Daftar --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5 mb-6">
        @forelse($data as $p)
            <div class="bg-white border border-[#EAEAEA] rounded-lg p-5 hover:border-[#D5D5D5] transition-all">
                <div class="flex items-start gap-4 mb-3">
                    @if($p->foto_url)
                        <img src="{{ asset('storage/'.$p->foto_url) }}" alt="{{ $p->nama }}"
                             class="w-12 h-12 rounded-full object-cover border border-[#EAEAEA] flex-shrink-0">
                    @else
                        <div class="w-12 h-12 rounded-full bg-[#F1F1F0] flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-[#A09F9C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                    @endif
                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-bold text-[#111111]">{{ $p->nama }}</div>
                        <div class="text-xs text-[#787774]">{{ $p->jabatan }}</div>
                        @if($p->gelar_akademik)
                            <div class="text-[10px] text-[#A09F9C] mt-0.5">{{ $p->gelar_akademik }} — {{ $p->institusi_pendidikan }}</div>
                        @endif
                    </div>
                </div>
                <div class="space-y-1 text-[10px] text-[#787774] border-t border-[#F1F1F0] pt-3">
                    @if($p->pendidikan_terakhir)
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-[#111111]">Pendidikan:</span>
                            <span>{{ $p->pendidikan_terakhir }}</span>
                            @if($p->tahun_lulus)<span class="text-[#A09F9C]">({{ $p->tahun_lulus }})</span>@endif
                        </div>
                    @endif
                    @if($p->riwayat_diklat)
                        <div><span class="font-bold text-[#111111]">Diklat:</span> {{ count($p->riwayat_diklat) }} kegiatan</div>
                    @endif
                </div>
                <div class="flex gap-2 mt-4">
                    <button onclick="editPimpinan({{ $p->toJson() }})"
                        class="flex-1 text-[10px] font-bold text-[#787774] border border-[#EAEAEA] rounded-lg py-1.5 hover:bg-[#F5F5F4] hover:text-[#111111] transition-colors">
                        Edit
                    </button>
                    <form action="{{ route('admin.akreditasi.profil_pimpinan.hapus', $p) }}" method="POST"
                          onsubmit="return confirm('Hapus profil pimpinan ini?')">
                        @csrf @method('DELETE')
                        <button type="submit"
                            class="px-3 py-1.5 text-[10px] font-bold text-[#C0392B] border border-[#FECACA] rounded-lg hover:bg-[#FEE2E2] transition-colors">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white border border-dashed border-[#EAEAEA] rounded-lg p-10 text-center text-[#A09F9C]">
                <p class="text-sm font-medium">Belum ada data profil pimpinan.</p>
                <p class="text-xs mt-1">Klik tombol "+ Tambah Pimpinan" untuk menambahkan.</p>
            </div>
        @endforelse
    </div>

    {{-- Modal Tambah --}}
    <dialog id="modal-tambah" class="rounded-xl shadow-2xl border border-[#EAEAEA] p-0 backdrop:bg-black/30 max-w-lg w-full">
        <div class="p-6 max-h-[80vh] overflow-y-auto">
            <h3 class="font-bold text-[#111111] mb-4">Tambah Profil Pimpinan</h3>
            <form action="{{ route('admin.akreditasi.profil_pimpinan.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider">Nama Lengkap *</label>
                        <input type="text" name="nama" required class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#111111]">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider">Jabatan *</label>
                        <input type="text" name="jabatan" required class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#111111]">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider">Pendidikan Terakhir</label>
                        <select name="pendidikan_terakhir" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#111111]">
                            <option value="">— Pilih —</option>
                            @foreach(['SD','SLTP','SLTA','D1','D2','D3','S1','S2','S3'] as $jenjang)
                                <option value="{{ $jenjang }}">{{ $jenjang }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider">Gelar Akademik</label>
                        <input type="text" name="gelar_akademik" placeholder="Contoh: S.Pd., M.M." class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#111111]">
                    </div>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider">Institusi Pendidikan</label>
                    <input type="text" name="institusi_pendidikan" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#111111]">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider">Tahun Lulus</label>
                        <input type="number" name="tahun_lulus" min="1950" max="{{ date('Y') }}" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#111111]">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider">Urutan Tampil</label>
                        <input type="number" name="urutan" value="1" min="1" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#111111]">
                    </div>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider">Foto (opsional)</label>
                    <input type="file" name="foto" accept="image/*" class="mt-1 w-full text-xs text-[#787774] file:mr-3 file:py-1.5 file:px-3 file:border file:border-[#EAEAEA] file:rounded file:text-xs file:font-semibold file:bg-[#F9F9F8] file:text-[#111111]">
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-[#111111] text-white text-xs font-bold py-2.5 rounded-lg hover:bg-[#333333] transition-colors">Simpan</button>
                    <button type="button" onclick="document.getElementById('modal-tambah').close()"
                        class="px-4 py-2.5 border border-[#EAEAEA] rounded-lg text-xs font-semibold text-[#787774] hover:bg-[#F5F5F4] transition-colors">Batal</button>
                </div>
            </form>
        </div>
    </dialog>

    {{-- Modal Edit (diisi via JS) --}}
    <dialog id="modal-edit" class="rounded-xl shadow-2xl border border-[#EAEAEA] p-0 backdrop:bg-black/30 max-w-lg w-full">
        <div class="p-6 max-h-[80vh] overflow-y-auto">
            <h3 class="font-bold text-[#111111] mb-4">Edit Profil Pimpinan</h3>
            <form id="form-edit" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf @method('PUT')
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider">Nama Lengkap *</label>
                        <input type="text" id="edit-nama" name="nama" required class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#111111]">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider">Jabatan *</label>
                        <input type="text" id="edit-jabatan" name="jabatan" required class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#111111]">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider">Pendidikan Terakhir</label>
                        <select id="edit-pendidikan" name="pendidikan_terakhir" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#111111]">
                            <option value="">— Pilih —</option>
                            @foreach(['SD','SLTP','SLTA','D1','D2','D3','S1','S2','S3'] as $jenjang)
                                <option value="{{ $jenjang }}">{{ $jenjang }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider">Gelar Akademik</label>
                        <input type="text" id="edit-gelar" name="gelar_akademik" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#111111]">
                    </div>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider">Institusi Pendidikan</label>
                    <input type="text" id="edit-institusi" name="institusi_pendidikan" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#111111]">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider">Ganti Foto (opsional)</label>
                    <input type="file" name="foto" accept="image/*" class="mt-1 w-full text-xs text-[#787774] file:mr-3 file:py-1.5 file:px-3 file:border file:border-[#EAEAEA] file:rounded file:text-xs file:font-semibold file:bg-[#F9F9F8] file:text-[#111111]">
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-[#111111] text-white text-xs font-bold py-2.5 rounded-lg hover:bg-[#333333] transition-colors">Perbarui</button>
                    <button type="button" onclick="document.getElementById('modal-edit').close()"
                        class="px-4 py-2.5 border border-[#EAEAEA] rounded-lg text-xs font-semibold text-[#787774] hover:bg-[#F5F5F4] transition-colors">Batal</button>
                </div>
            </form>
        </div>
    </dialog>

    @if(session('sukses'))
        <div x-data="{ tampil: true }" x-show="tampil" x-init="setTimeout(() => tampil = false, 4000)"
             class="fixed bottom-6 right-6 z-50 bg-[#111111] text-white text-sm font-semibold px-5 py-3 rounded-lg shadow-xl">
            ✓ {{ session('sukses') }}
        </div>
    @endif

    <script>
        function editPimpinan(data) {
            document.getElementById('form-edit').action = '/admin/akreditasi/profil-pimpinan/' + data.id;
            document.getElementById('edit-nama').value = data.nama || '';
            document.getElementById('edit-jabatan').value = data.jabatan || '';
            document.getElementById('edit-pendidikan').value = data.pendidikan_terakhir || '';
            document.getElementById('edit-gelar').value = data.gelar_akademik || '';
            document.getElementById('edit-institusi').value = data.institusi_pendidikan || '';
            document.getElementById('modal-edit').showModal();
        }
    </script>
@endsection
