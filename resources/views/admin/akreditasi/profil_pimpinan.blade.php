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
            <p class="text-xs text-muted-600 mt-1">Butir 30 & 31 - Latar belakang & diklat kepemimpinan</p>
        </div>
        <x-komponen.ui.tombol tipe="button" onclick="document.getElementById('modal-tambah').showModal()" varian="primary" ukuran="sm" ikon="plus" label="Tambah Pimpinan" />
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
                            <x-komponen.ikon nama="user" kelas="w-6 h-6 text-muted-400" />
                        </div>
                    @endif
                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-bold text-ink-900">{{ $p->nama }}</div>
                        <div class="text-xs text-muted-600">{{ $p->jabatan }}</div>
                        @if($p->gelar_akademik)
                            <div class="text-[10px] text-muted-400 mt-0.5">{{ $p->gelar_akademik }} - {{ $p->institusi_pendidikan }}</div>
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
                    <x-komponen.ui.tombol tipe="button" onclick="editPimpinan({{ $p->toJson() }})" varian="action-edit" ukuran="xs" ikon="edit" label="Edit" class="flex-1 justify-center" />
                    <form action="{{ route('admin.akreditasi.profil_pimpinan.hapus', $p) }}" method="POST"
                          onsubmit="return confirm('Hapus profil pimpinan ini?')">
                        @csrf @method('DELETE')
                        <x-komponen.ui.tombol tipe="submit" varian="action-delete" ukuran="xs" ikon="trash" label="Hapus" />
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white border border-dashed border-surface-border rounded-lg p-10 text-center text-muted-400">
                <p class="text-sm font-medium">Belum ada data profil pimpinan.</p>
                <p class="text-xs mt-1">Klik tombol "Tambah Pimpinan" untuk menambahkan.</p>
            </div>
        @endforelse
    </div>

    {{-- Modal Tambah --}}
    <dialog id="modal-tambah" onclick="if (event.target === this) this.close()" class="modal-sheet-mobile p-0 w-full max-w-full sm:max-w-lg bg-white shadow-2xl backdrop:bg-black/60 border-t sm:border border-slate-200 m-0 mt-auto sm:m-auto rounded-t-[28px] sm:rounded-3xl max-h-[92vh] sm:max-h-[88vh] overflow-y-auto overflow-x-hidden">
        <div class="block sm:hidden pt-3 pb-1 shrink-0 bg-slate-50 border-b border-slate-100/60 rounded-t-[28px]"><div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto"></div></div>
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
                            <option value="">- Pilih -</option>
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
                        <input type="number" name="urutan" value="{{ old('urutan', ($data->max('urutan') ?? 0) + 1) }}" min="1" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-ink-900">
                    </div>
                </div>
                <div>
                    @include('komponen.ui.drag-drop-upload', [
                        'name' => 'foto',
                        'label' => 'Foto (Opsional)',
                        'accept' => 'image/*',
                        'aspectRatio' => '1:1',
                        'hint' => 'Rasio 1:1 (Kotak). Format: JPG, PNG, WebP (Maks. 2MB)',
                        'height' => 'h-28'
                    ])
                </div>
                <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-2 pt-3 border-t border-slate-100 mt-4">
                    <x-komponen.ui.tombol tipe="button" onclick="document.getElementById('modal-tambah').close()" varian="ghost" ukuran="sm" label="Batal" />
                    <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" label="Simpan" />
                </div>
            </form>
        </div>
    </dialog>

    {{-- Modal Edit (diisi via JS) --}}
    <dialog id="modal-edit" onclick="if (event.target === this) this.close()" class="modal-sheet-mobile p-0 w-full max-w-full sm:max-w-lg bg-white shadow-2xl backdrop:bg-black/60 border-t sm:border border-slate-200 m-0 mt-auto sm:m-auto rounded-t-[28px] sm:rounded-3xl max-h-[92vh] sm:max-h-[88vh] overflow-y-auto overflow-x-hidden">
        <div class="block sm:hidden pt-3 pb-1 shrink-0 bg-slate-50 border-b border-slate-100/60 rounded-t-[28px]"><div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto"></div></div>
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
                            <option value="">- Pilih -</option>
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
                    @include('komponen.ui.drag-drop-upload', [
                        'name' => 'foto',
                        'label' => 'Ganti Foto (Opsional)',
                        'accept' => 'image/*',
                        'aspectRatio' => '1:1',
                        'hint' => 'Rasio 1:1 (Kotak). Format: JPG, PNG, WebP (Maks. 2MB)',
                        'height' => 'h-28'
                    ])
                </div>
                <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-2 pt-3 border-t border-slate-100 mt-4">
                    <x-komponen.ui.tombol tipe="button" onclick="document.getElementById('modal-edit').close()" varian="ghost" ukuran="sm" label="Batal" />
                    <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" label="Perbarui" />
                </div>
            </form>
        </div>
    </dialog>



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
