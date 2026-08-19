@extends('layouts.admin')
@section('judul_halaman', 'Profil Pimpinan')
@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('admin.akreditasi.dashboard') }}" class="hover:text-ink-900">Akreditasi</a>
        <span>/</span><span class="font-medium text-ink-900">Profil Pimpinan</span>
    </nav>
@endsection
@section('konten')
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-serif italic text-ink-900">Profil Pimpinan</h1>
            <p class="text-xs text-muted-600 mt-1">Butir 30 & 31 — Latar belakang & diklat kepemimpinan</p>
        </div>
        <button onclick="document.getElementById('modal-tambah').showModal()"
            class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah Pimpinan</span>
        </button>
    </div>

    {{-- Daftar --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5 mb-6">
        @forelse($data as $p)
            <div class="bg-white border border-surface-border rounded-lg p-5 hover:border-surface-border-strong transition-all">
                <div class="flex items-start gap-4 mb-3">
                    @if($p->foto_url)
                        <img src="{{ asset('storage/'.$p->foto_url) }}" alt="{{ $p->nama }}"
                             class="w-12 h-12 rounded-full object-cover border border-surface-border flex-shrink-0">
                    @else
                        <div class="w-12 h-12 rounded-full bg-surface-alt flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-muted-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                    @endif
                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-bold text-ink-900">{{ $p->nama }}</div>
                        <div class="text-xs text-muted-600">{{ $p->jabatan }}</div>
                        @if($p->gelar_akademik)
                            <div class="text-[10px] text-muted-400 mt-0.5">{{ $p->gelar_akademik }} — {{ $p->institusi_pendidikan }}</div>
                        @endif
                    </div>
                </div>
                <div class="space-y-1 text-[10px] text-muted-600 border-t border-surface-alt pt-3">
                    @if($p->pendidikan_terakhir)
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-ink-900">Pendidikan:</span>
                            <span>{{ $p->pendidikan_terakhir }}</span>
                            @if($p->tahun_lulus)<span class="text-muted-400">({{ $p->tahun_lulus }})</span>@endif
                        </div>
                    @endif
                    @if($p->riwayat_diklat)
                        <div><span class="font-bold text-ink-900">Diklat:</span> {{ count($p->riwayat_diklat) }} kegiatan</div>
                    @endif
                </div>
                <div class="flex gap-2 mt-4">
                    <button onclick="editPimpinan({{ $p->toJson() }})"
                        class="btn-action-edit flex-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        <span>Edit</span>
                    </button>
                    <form action="{{ route('admin.akreditasi.profil_pimpinan.hapus', $p) }}" method="POST"
                          onsubmit="return confirm('Hapus profil pimpinan ini?')">
                        @csrf @method('DELETE')
                        <button type="submit"
                            class="btn-action-delete">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            <span>Hapus</span>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white border border-dashed border-surface-border rounded-lg p-10 text-center text-muted-400">
                <p class="text-sm font-medium">Belum ada data profil pimpinan.</p>
                <p class="text-xs mt-1">Klik tombol "+ Tambah Pimpinan" untuk menambahkan.</p>
            </div>
        @endforelse
    </div>

    {{-- Modal Tambah --}}
    <dialog id="modal-tambah" class="rounded-xl shadow-2xl border border-surface-border p-0 backdrop:bg-black/30 max-w-lg w-full">
        <div class="p-6 max-h-[80vh] overflow-y-auto">
            <h3 class="font-bold text-ink-900 mb-4">Tambah Profil Pimpinan</h3>
            <form action="{{ route('admin.akreditasi.profil_pimpinan.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase tracking-wider">Nama Lengkap *</label>
                        <input type="text" name="nama" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-ink-900">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase tracking-wider">Jabatan *</label>
                        <input type="text" name="jabatan" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-ink-900">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase tracking-wider">Pendidikan Terakhir</label>
                        <select name="pendidikan_terakhir" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-ink-900">
                            <option value="">— Pilih —</option>
                            @foreach(['SD','SLTP','SLTA','D1','D2','D3','S1','S2','S3'] as $jenjang)
                                <option value="{{ $jenjang }}">{{ $jenjang }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase tracking-wider">Gelar Akademik</label>
                        <input type="text" name="gelar_akademik" placeholder="Contoh: S.Pd., M.M." class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-ink-900">
                    </div>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase tracking-wider">Institusi Pendidikan</label>
                    <input type="text" name="institusi_pendidikan" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-ink-900">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase tracking-wider">Tahun Lulus</label>
                        <input type="number" name="tahun_lulus" min="1950" max="{{ date('Y') }}" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-ink-900">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase tracking-wider">Urutan Tampil</label>
                        <input type="number" name="urutan" value="1" min="1" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-ink-900">
                    </div>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase tracking-wider">Foto (opsional)</label>
                    <input type="file" name="foto" accept="image/*" class="mt-1 w-full text-xs text-muted-600 file:mr-3 file:py-1.5 file:px-3 file:border file:border-surface-border file:rounded file:text-xs file:font-semibold file:bg-surface-subtle file:text-ink-900">
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-ink-900 text-white text-xs font-bold py-2.5 rounded-lg hover:bg-ink-700 transition-colors">Simpan</button>
                    <button type="button" onclick="document.getElementById('modal-tambah').close()"
                        class="px-4 py-2.5 border border-surface-border rounded-lg text-xs font-semibold text-muted-600 hover:bg-surface-muted transition-colors">Batal</button>
                </div>
            </form>
        </div>
    </dialog>

    {{-- Modal Edit (diisi via JS) --}}
    <dialog id="modal-edit" class="rounded-xl shadow-2xl border border-surface-border p-0 backdrop:bg-black/30 max-w-lg w-full">
        <div class="p-6 max-h-[80vh] overflow-y-auto">
            <h3 class="font-bold text-ink-900 mb-4">Edit Profil Pimpinan</h3>
            <form id="form-edit" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf @method('PUT')
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase tracking-wider">Nama Lengkap *</label>
                        <input type="text" id="edit-nama" name="nama" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-ink-900">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase tracking-wider">Jabatan *</label>
                        <input type="text" id="edit-jabatan" name="jabatan" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-ink-900">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase tracking-wider">Pendidikan Terakhir</label>
                        <select id="edit-pendidikan" name="pendidikan_terakhir" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-ink-900">
                            <option value="">— Pilih —</option>
                            @foreach(['SD','SLTP','SLTA','D1','D2','D3','S1','S2','S3'] as $jenjang)
                                <option value="{{ $jenjang }}">{{ $jenjang }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase tracking-wider">Gelar Akademik</label>
                        <input type="text" id="edit-gelar" name="gelar_akademik" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-ink-900">
                    </div>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase tracking-wider">Institusi Pendidikan</label>
                    <input type="text" id="edit-institusi" name="institusi_pendidikan" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-ink-900">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase tracking-wider">Ganti Foto (opsional)</label>
                    <input type="file" name="foto" accept="image/*" class="mt-1 w-full text-xs text-muted-600 file:mr-3 file:py-1.5 file:px-3 file:border file:border-surface-border file:rounded file:text-xs file:font-semibold file:bg-surface-subtle file:text-ink-900">
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-ink-900 text-white text-xs font-bold py-2.5 rounded-lg hover:bg-ink-700 transition-colors">Perbarui</button>
                    <button type="button" onclick="document.getElementById('modal-edit').close()"
                        class="px-4 py-2.5 border border-surface-border rounded-lg text-xs font-semibold text-muted-600 hover:bg-surface-muted transition-colors">Batal</button>
                </div>
            </form>
        </div>
    </dialog>

    @if(session('sukses'))
        <div x-data="{ tampil: true }" x-show="tampil" x-init="setTimeout(() => tampil = false, 4000)"
             class="fixed bottom-6 right-6 z-50 bg-ink-900 text-white text-sm font-semibold px-5 py-3 rounded-lg shadow-xl">
            {{ session('sukses') }}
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
