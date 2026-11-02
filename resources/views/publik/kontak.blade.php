@extends('layouts.publik')

@section('judul', 'Hubungi Kami - ' . setting('nama_lembaga', 'PKBM Pintar Berbakat'))
@section('deskripsi', 'Kirim pesan atau pertanyaan Anda kepada tim ' . setting('nama_lembaga', 'PKBM Pintar Berbakat') . '. Kami akan merespon melalui WhatsApp dalam waktu cepat.')

@section('konten')

{{-- Header Section --}}
<section class="py-8 md:py-10 border-b border-surface-border relative overflow-hidden" aria-label="Header Halaman Kontak">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_50%_-20%,rgba(30,58,138,0.02)_0%,transparent_60%)] z-1 pointer-events-none"></div>
    <div class="wadah relative z-2">
        <div class="max-w-[42rem]">
            <h1 class="h-hero aniamsi-masuk delay-100 text-ink-900 font-extrabold tracking-tight">
                Ada Pertanyaan? <span class="font-serif text-muted-600 italic font-normal tracking-normal">Kami Siap Membantu</span>
            </h1>
        </div>
    </div>
</section>

<section class="py-10 md:py-12" aria-label="Formulir dan Info Kontak">
    <div class="wadah">
        <div class="grid grid-cols-1 lg:grid-cols-[1.5fr_1fr] gap-8 lg:gap-10 items-start">

            {{-- ========= FORMULIR KONTAK ========= --}}
            <div class="aniamsi-masuk kartu p-4.5 sm:p-6 md:p-8">
                <h2 class="text-xl font-bold text-ink-900 mb-5 tracking-tight">
                    Kirim Pesan
                </h2>

                {{-- Notifikasi --}}
                <div id="notifikasi-kontak" class="notifikasi hidden mb-5" aria-live="polite"></div>

                @if(session('sukses'))
                    <div class="mb-6 p-4 sm:p-5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs shadow-xs flex items-start gap-3.5">
                        <div class="p-2 rounded-xl bg-emerald-100 text-emerald-700 shrink-0 mt-0.5">
                            <x-komponen.ikon nama="check-circle" kelas="w-5 h-5" />
                        </div>
                        <div class="space-y-2 flex-1">
                            <p class="font-bold text-sm leading-snug">{{ session('sukses') }}</p>
                            @if(session('url_wa'))
                                <div class="pt-1">
                                    <a href="{{ session('url_wa') }}" target="_blank" rel="noopener noreferrer"
                                       class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition-all shadow-xs">
                                        <x-komponen.ikon nama="whatsapp" kelas="w-4 h-4" />
                                        <span>Lanjut ke WhatsApp Admin</span>
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                <form
                    id="form-kontak-publik"
                    method="POST"
                    action="{{ route('kontak.kirim') }}"
                    novalidate
                >
                    @csrf

                    {{-- Kategori --}}
                    <div class="mb-4">
                        <label for="kategori" class="label-form">Saya adalah <span class="text-rose-700">*</span></label>
                        <select id="kategori" name="kategori"
                                class="input-form {{ $errors->has('kategori') ? 'error' : '' }}"
                                required>
                            <option value="">- Pilih kategori -</option>
                            <option value="calon_murid" {{ (old('kategori') === 'calon_murid' || old('kategori') === 'calon_siswa') ? 'selected' : '' }}>Calon Murid</option>
                            <option value="orang_tua"   {{ old('kategori') === 'orang_tua'   ? 'selected' : '' }}>Orang Tua / Wali</option>
                            <option value="lembaga"     {{ old('kategori') === 'lembaga'     ? 'selected' : '' }}>Lembaga / Mitra</option>
                            <option value="umum"        {{ old('kategori') === 'umum'        ? 'selected' : '' }}>Informasi Umum</option>
                        </select>
                        @error('kategori') <p class="teks-error">{{ $message }}</p> @enderror
                    </div>

                    {{-- Nama --}}
                    <div class="mb-4">
                        <label for="nama_pengirim" class="label-form">Nama Lengkap <span class="text-rose-700">*</span></label>
                        <input type="text" id="nama_pengirim" name="nama_pengirim"
                               class="input-form {{ $errors->has('nama_pengirim') ? 'error' : '' }}"
                               value="{{ old('nama_pengirim') }}"
                               placeholder="Masukkan nama lengkap Anda"
                               required>
                        @error('nama_pengirim') <p class="teks-error">{{ $message }}</p> @enderror
                    </div>

                    {{-- Nomor WA --}}
                    <div class="mb-4">
                        <label for="nomor_wa" class="label-form">Nomor WhatsApp <span class="text-rose-700">*</span></label>
                        <div class="grup-input">
                            <span class="ikon-input">
                                <x-komponen.ikon nama="phone" kelas="w-4 h-4" />
                            </span>
                            <input type="tel" id="nomor_wa" name="nomor_wa"
                                   class="input-form {{ $errors->has('nomor_wa') ? 'error' : '' }}"
                                   value="{{ old('nomor_wa') }}"
                                   placeholder="Contoh: 0812-3456-7890"
                                   required>
                        </div>
                        <p class="teks-bantuan text-muted-600">Admin akan menghubungi Anda melalui nomor ini.</p>
                        @error('nomor_wa') <p class="teks-error">{{ $message }}</p> @enderror
                    </div>

                    {{-- Field Calon Murid / Orang Tua --}}
                    <div id="grup-daerah-asal" class="mb-4">
                        <label for="daerah_asal" class="label-form">Asal Daerah</label>
                        <input type="text" id="daerah_asal" name="daerah_asal"
                               class="input-form" value="{{ old('daerah_asal') }}"
                               placeholder="Contoh: Jakarta Selatan, Jawa Tengah">
                    </div>

                    <div id="grup-domisili" class="mb-4">
                        <label for="domisili_saat_ini" class="label-form">Domisili Saat Ini</label>
                        <input type="text" id="domisili_saat_ini" name="domisili_saat_ini"
                               class="input-form" value="{{ old('domisili_saat_ini') }}"
                               placeholder="Kota/Kabupaten tempat tinggal sekarang">
                    </div>

                    <div id="grup-tanggal-lahir" class="mb-4">
                        <label for="tanggal_lahir" class="label-form">Tanggal Lahir</label>
                        <input type="date" id="tanggal_lahir" name="tanggal_lahir"
                               class="input-form" value="{{ old('tanggal_lahir') }}"
                               max="{{ now()->subYear()->format('Y-m-d') }}">
                        @error('tanggal_lahir') <p class="teks-error">{{ $message }}</p> @enderror
                    </div>

                    <div id="grup-luar-negeri" class="mb-4">
                        <div class="flex items-center gap-2.5 p-3.5 bg-surface-subtle border border-surface-border rounded-lg">
                            <input type="checkbox" id="apakah_luar_negeri" name="apakah_luar_negeri"
                                   class="kotak-centang" value="1"
                                   {{ old('apakah_luar_negeri') ? 'checked' : '' }}>
                            <label for="apakah_luar_negeri" class="text-[13px] text-muted-600 cursor-pointer leading-snug">
                                Saya adalah WNI yang tinggal / bekerja di <strong class="text-ink-900 font-semibold">luar negeri</strong>
                            </label>
                        </div>
                    </div>

                    <div id="grup-program" class="mb-4">
                        <label for="tujuan_program" class="label-form">Program yang Dituju <span class="text-rose-700">*</span></label>
                        <select id="tujuan_program" name="tujuan_program"
                                class="input-form" data-wajib>
                            <option value="">- Pilih program -</option>
                            <option value="Paket A" {{ old('tujuan_program') === 'Paket A' ? 'selected' : '' }}>Paket A (Setara SD)</option>
                            <option value="Paket B" {{ old('tujuan_program') === 'Paket B' ? 'selected' : '' }}>Paket B (Setara SMP)</option>
                            <option value="Paket C" {{ old('tujuan_program') === 'Paket C' ? 'selected' : '' }}>Paket C (Setara SMA)</option>
                            <option value="Kursus Vokasi" {{ old('tujuan_program') === 'Kursus Vokasi' ? 'selected' : '' }}>Kursus Vokasi</option>
                            <option value="Lainnya" {{ old('tujuan_program') === 'Lainnya' ? 'selected' : '' }}>Lainnya / Belum Tahu</option>
                        </select>
                        @error('tujuan_program') <p class="teks-error">{{ $message }}</p> @enderror
                    </div>

                    {{-- Field Lembaga / Umum --}}
                    <div id="grup-nama-instansi" class="mb-4 hidden">
                        <label for="nama_instansi" class="label-form">Nama Instansi / Organisasi</label>
                        <input type="text" id="nama_instansi" name="nama_instansi"
                               class="input-form" value="{{ old('nama_instansi') }}"
                               placeholder="Nama perusahaan, sekolah, atau organisasi">
                    </div>

                    {{-- Pesan --}}
                    <div id="grup-isi-pesan" class="mb-4">
                        <label for="isi_pesan" class="label-form">Pesan / Pertanyaan</label>
                        <textarea id="isi_pesan" name="isi_pesan" rows="4"
                                  class="input-form"
                                  placeholder="Tulis pertanyaan atau pesan Anda di sini...">{{ old('isi_pesan') }}</textarea>
                        @error('isi_pesan') <p class="teks-error">{{ $message }}</p> @enderror
                    </div>

                    {{-- Submit --}}
                    <button type="submit" id="btn-kirim-kontak" class="btn btn-primer btn-lg w-full justify-center" data-btn-kirim>
                        <x-komponen.ikon nama="mail" kelas="w-4.5 h-4.5" />
                        <span data-teks-btn>Kirim Pesan</span>
                        <span data-spinner-btn class="hidden w-4 h-4 border-2 border-[rgba(255,255,255,0.3)] border-t-white rounded-full animate-spin" aria-hidden="true"></span>
                    </button>

                    <p class="text-xs text-muted-400 text-center mt-3.5">
                        Setelah mengirim, Anda akan diarahkan ke WhatsApp untuk melanjutkan percakapan.
                    </p>
                </form>
            </div>

            {{-- ========= INFO KONTAK ========= --}}
            <div class="flex flex-col gap-5">
                {{-- Kontak Card --}}
                <div class="kartu p-4.5 sm:p-6 md:p-7">
                    <h3 class="text-base font-bold text-ink-900 mb-5">Informasi Kontak</h3>
                    <div class="flex flex-col gap-5">
                        @if(setting('alamat_lembaga'))
                        <div class="flex gap-3.5 items-start">
                            <div class="text-ink-900 shrink-0 mt-0.5">
                                <x-komponen.ikon nama="location" kelas="w-4.5 h-4.5" strokeWidth="1.75" />
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-muted-400 tracking-widest uppercase mb-1">Alamat</p>
                                <p class="text-sm text-muted-600 leading-relaxed">{{ setting('alamat_lembaga') }}</p>
                            </div>
                        </div>
                        @endif

                        @if(setting('jam_operasional'))
                        <div class="flex gap-3.5 items-start">
                            <div class="text-ink-900 shrink-0 mt-0.5">
                                <x-komponen.ikon nama="clock" kelas="w-4.5 h-4.5" strokeWidth="1.75" />
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-muted-400 tracking-widest uppercase mb-1">Jam Operasional</p>
                                <p class="text-sm text-muted-600">{{ setting('jam_operasional') }}</p>
                            </div>
                        </div>
                        @endif

                        @if(setting('telepon_lembaga'))
                        <div class="flex gap-3.5 items-start">
                            <div class="text-ink-900 shrink-0 mt-0.5">
                                <x-komponen.ikon nama="phone" kelas="w-4.5 h-4.5" strokeWidth="1.75" />
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-muted-400 tracking-widest uppercase mb-1">Telepon</p>
                                <a href="tel:{{ setting('telepon_lembaga') }}" class="text-sm text-ink-900 font-semibold border-b border-dotted border-ink-900">{{ setting('telepon_lembaga') }}</a>
                            </div>
                        </div>
                        @endif

                        @if(setting('email_lembaga'))
                        <div class="flex gap-3.5 items-start">
                            <div class="text-ink-900 shrink-0 mt-0.5">
                                <x-komponen.ikon nama="mail" kelas="w-4.5 h-4.5" strokeWidth="1.75" />
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-muted-400 tracking-widest uppercase mb-1">Email</p>
                                <a href="mailto:{{ setting('email_lembaga') }}" class="text-sm text-ink-900 font-semibold border-b border-dotted border-ink-900">{{ setting('email_lembaga') }}</a>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                {{-- WhatsApp Direct --}}
                <div class="kartu p-4.5 sm:p-6 md:p-7 bg-[rgba(52,101,56,0.02)] border-[rgba(52,101,56,0.15)]">
                    <div class="flex items-start gap-3.5">
                        <div class="text-status-success shrink-0 mt-0.5">
                            <x-komponen.ikon nama="whatsapp" kelas="w-6 h-6 text-emerald-600" />
                        </div>
                        <div>
                            <h3 class="text-[15px] font-bold text-ink-900 mb-1">Chat Langsung via WA</h3>
                            <p class="text-xs text-muted-600 leading-relaxed mb-4">Untuk pertanyaan mendesak, hubungi kami langsung melalui WhatsApp.</p>
                            <a href="https://api.whatsapp.com/send?phone={{ setting('wa_admin_phone', '6281234567890') }}&text={{ urlencode(setting('wa_message_template', 'Halo Admin PKBM, saya ingin bertanya.')) }}"
                               target="_blank" rel="noopener noreferrer"
                               class="btn btn-emerald btn-sm w-full sm:w-auto justify-center">
                                Buka WhatsApp →
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Response Time --}}
                <div class="kartu p-4.5 flex items-center gap-3.5">
                    <div class="w-8 h-8 rounded-lg bg-surface-base border border-surface-border text-ink-900 flex items-center justify-center shrink-0">
                        <x-komponen.ikon nama="bolt" kelas="w-4 h-4" />
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-ink-900">Respons Cepat</p>
                        <p class="text-[11px] text-muted-600">Kami merespons dalam 1×24 jam hari kerja</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- ========= PETA LOKASI GOOGLE MAPS ========= --}}
        <div class="mt-8 md:mt-10 aniamsi-masuk">
            <div class="kartu p-4 sm:p-5 md:p-7">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4 mb-4 sm:mb-5 pb-4 border-b border-surface-border">
                    <div>
                        <h2 class="text-lg font-bold text-ink-900 flex items-center gap-2">
                            <x-komponen.ikon nama="location" kelas="w-5 h-5 text-status-crimson shrink-0" />
                            Lokasi & Peta Belajar {{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}
                        </h2>
                        <p class="text-xs text-muted-600 mt-1">
                            {{ setting('alamat_lembaga', 'Kunjungi kantor dan sekretariat pembelajaran kami secara langsung.') }}
                        </p>
                    </div>
                    @if(setting('alamat_lembaga'))
                        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode(setting('nama_lembaga', 'PKBM Pintar Berbakat') . ' ' . setting('alamat_lembaga')) }}" 
                           target="_blank" rel="noopener noreferrer"
                           class="btn btn-kaca btn-sm w-full sm:w-auto justify-center shrink-0">
                            Buka di Google Maps ↗
                        </a>
                    @endif
                </div>

                <div class="w-full h-64 sm:h-80 md:h-96 rounded-xl overflow-hidden border border-surface-border bg-surface-subtle relative peta-lokasi-wrapper">
                    @if(setting('peta_iframe'))
                        @if(str_contains(setting('peta_iframe'), '<iframe'))
                            {!! setting('peta_iframe') !!}
                        @else
                            <iframe src="{{ setting('peta_iframe') }}" 
                                    class="w-full h-full border-0" 
                                    allowfullscreen="" 
                                    loading="lazy" 
                                    referrerpolicy="no-referrer-when-downgrade"></iframe>
                        @endif
                    @else
                        {{-- Default Google Maps Fallback Embed --}}
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.521260322283!2d106.81956135000001!3d-6.194741399999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f5390cbe2b7d%3A0x401576d14fed9b0!2sJakarta!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid" 
                                class="w-full h-full border-0" 
                                allowfullscreen="" 
                                loading="lazy" 
                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
