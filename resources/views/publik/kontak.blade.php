@extends('layouts.publik')

@section('judul', 'Hubungi Kami — ' . setting('nama_lembaga', 'PKBM Pintar Berbakat'))
@section('deskripsi', 'Kirim pesan atau pertanyaan Anda kepada tim ' . setting('nama_lembaga', 'PKBM Pintar Berbakat') . '. Kami akan merespon melalui WhatsApp dalam waktu cepat.')

@section('konten')

{{-- Header Section --}}
<section class="seksi-xl" style="padding-bottom:3rem;" aria-label="Header Halaman Kontak">
    <div class="orb orb-biru" aria-hidden="true"></div>
    <div class="wadah" style="position:relative; z-index:2;">
        <div style="max-width:42rem;">
            <div class="aniamsi-masuk" style="margin-bottom:1rem;">
                <span class="eyebrow">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    Kontak
                </span>
            </div>
            <h1 class="h-hero aniamsi-masuk delay-100" style="margin-bottom:1.25rem;">
                Ada Pertanyaan? <span class="gradient-text-navy font-serif" style="font-style:italic; font-weight:400;">Kami Siap Membantu</span>
            </h1>
            <p class="aniamsi-masuk delay-200" style="font-size:1.0625rem; color:var(--text-secondary); line-height:1.7;">
                Isi formulir di bawah ini, dan tim kami akan menghubungi Anda melalui WhatsApp dalam waktu singkat. Konsultasi pertama <strong style="color:var(--text-primary);">gratis dan tanpa komitmen</strong>.
            </p>
        </div>
    </div>
</section>

<section class="seksi" style="padding-top:0;" aria-label="Formulir dan Info Kontak">
    <div class="wadah">
        <div style="display:grid; grid-template-columns:3fr 2fr; gap:3rem; align-items:flex-start;">

            {{-- ========= FORMULIR KONTAK ========= --}}
            <div class="aniamsi-masuk">
                <div class="kartu-shell">
                    <div class="kartu-inti" style="padding:2.5rem;">
                        <h2 style="font-size:1.25rem; font-weight:700; color:var(--text-primary); margin-bottom:1.75rem; letter-spacing:-0.015em;">
                            Kirim Pesan
                        </h2>

                        {{-- Notifikasi --}}
                        <div id="notifikasi-kontak" class="notifikasi" style="display:none; margin-bottom:1.5rem;" aria-live="polite"></div>

                        @if(session('sukses'))
                            <div class="notifikasi notifikasi-sukses" style="margin-bottom:1.5rem;">
                                <span>✓</span>
                                <div>
                                    <p>{{ session('sukses') }}</p>
                                    @if(session('url_wa'))
                                        <a href="{{ session('url_wa') }}" target="_blank" rel="noopener noreferrer"
                                           class="btn btn-emerald btn-sm" style="margin-top:0.75rem;">
                                            Lanjut ke WhatsApp →
                                        </a>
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
                            <div style="margin-bottom:1.25rem;">
                                <label for="kategori" class="label-form">Saya adalah <span style="color:var(--color-rose-500);">*</span></label>
                                <select id="kategori" name="kategori"
                                        class="input-form {{ $errors->has('kategori') ? 'error' : '' }}"
                                        required>
                                    <option value="">— Pilih kategori —</option>
                                    <option value="calon_siswa" {{ old('kategori') === 'calon_siswa' ? 'selected' : '' }}>Calon Warga Belajar</option>
                                    <option value="orang_tua"   {{ old('kategori') === 'orang_tua'   ? 'selected' : '' }}>Orang Tua / Wali</option>
                                    <option value="lembaga"     {{ old('kategori') === 'lembaga'     ? 'selected' : '' }}>Lembaga / Mitra</option>
                                    <option value="umum"        {{ old('kategori') === 'umum'        ? 'selected' : '' }}>Informasi Umum</option>
                                </select>
                                @error('kategori') <p class="teks-error">{{ $message }}</p> @enderror
                            </div>

                            {{-- Nama --}}
                            <div style="margin-bottom:1.25rem;">
                                <label for="nama_pengirim" class="label-form">Nama Lengkap <span style="color:var(--color-rose-500);">*</span></label>
                                <input type="text" id="nama_pengirim" name="nama_pengirim"
                                       class="input-form {{ $errors->has('nama_pengirim') ? 'error' : '' }}"
                                       value="{{ old('nama_pengirim') }}"
                                       placeholder="Masukkan nama lengkap Anda"
                                       required>
                                @error('nama_pengirim') <p class="teks-error">{{ $message }}</p> @enderror
                            </div>

                            {{-- Nomor WA --}}
                            <div style="margin-bottom:1.25rem;">
                                <label for="nomor_wa" class="label-form">Nomor WhatsApp <span style="color:var(--color-rose-500);">*</span></label>
                                <div class="grup-input">
                                    <span class="ikon-input">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                    </span>
                                    <input type="tel" id="nomor_wa" name="nomor_wa"
                                           class="input-form {{ $errors->has('nomor_wa') ? 'error' : '' }}"
                                           value="{{ old('nomor_wa') }}"
                                           placeholder="Contoh: 0812-3456-7890"
                                           required>
                                </div>
                                <p class="teks-bantuan">Admin akan menghubungi Anda melalui nomor ini.</p>
                                @error('nomor_wa') <p class="teks-error">{{ $message }}</p> @enderror
                            </div>

                            {{-- Field Calon Siswa / Orang Tua --}}
                            <div id="grup-daerah-asal" style="margin-bottom:1.25rem;">
                                <label for="daerah_asal" class="label-form">Asal Daerah</label>
                                <input type="text" id="daerah_asal" name="daerah_asal"
                                       class="input-form" value="{{ old('daerah_asal') }}"
                                       placeholder="Contoh: Jakarta Selatan, Jawa Tengah">
                            </div>

                            <div id="grup-domisili" style="margin-bottom:1.25rem;">
                                <label for="domisili_saat_ini" class="label-form">Domisili Saat Ini</label>
                                <input type="text" id="domisili_saat_ini" name="domisili_saat_ini"
                                       class="input-form" value="{{ old('domisili_saat_ini') }}"
                                       placeholder="Kota/Kabupaten tempat tinggal sekarang">
                            </div>

                            <div id="grup-tanggal-lahir" style="margin-bottom:1.25rem;">
                                <label for="tanggal_lahir" class="label-form">Tanggal Lahir</label>
                                <input type="date" id="tanggal_lahir" name="tanggal_lahir"
                                       class="input-form" value="{{ old('tanggal_lahir') }}"
                                       max="{{ now()->subYear()->format('Y-m-d') }}">
                                @error('tanggal_lahir') <p class="teks-error">{{ $message }}</p> @enderror
                            </div>

                            <div id="grup-luar-negeri" style="margin-bottom:1.25rem;">
                                <div style="display:flex; align-items:center; gap:0.625rem; padding:1rem; background:var(--surface-input); border:1px solid var(--border-input); border-radius:0.75rem;">
                                    <input type="checkbox" id="apakah_luar_negeri" name="apakah_luar_negeri"
                                           class="kotak-centang" value="1"
                                           {{ old('apakah_luar_negeri') ? 'checked' : '' }}>
                                    <label for="apakah_luar_negeri" style="font-size:0.9rem; color:var(--text-secondary); cursor:pointer; line-height:1.4;">
                                        Saya adalah WNI yang tinggal / bekerja di <strong style="color:var(--text-primary);">luar negeri</strong>
                                    </label>
                                </div>
                            </div>

                            <div id="grup-program" style="margin-bottom:1.25rem;">
                                <label for="tujuan_program" class="label-form">Program yang Dituju <span style="color:var(--color-rose-500);">*</span></label>
                                <select id="tujuan_program" name="tujuan_program"
                                        class="input-form" data-wajib>
                                    <option value="">— Pilih program —</option>
                                    <option value="Paket A" {{ old('tujuan_program') === 'Paket A' ? 'selected' : '' }}>Paket A (Setara SD)</option>
                                    <option value="Paket B" {{ old('tujuan_program') === 'Paket B' ? 'selected' : '' }}>Paket B (Setara SMP)</option>
                                    <option value="Paket C" {{ old('tujuan_program') === 'Paket C' ? 'selected' : '' }}>Paket C (Setara SMA)</option>
                                    <option value="Kursus Vokasi" {{ old('tujuan_program') === 'Kursus Vokasi' ? 'selected' : '' }}>Kursus Vokasi</option>
                                    <option value="Lainnya" {{ old('tujuan_program') === 'Lainnya' ? 'selected' : '' }}>Lainnya / Belum Tahu</option>
                                </select>
                                @error('tujuan_program') <p class="teks-error">{{ $message }}</p> @enderror
                            </div>

                            {{-- Field Lembaga / Umum --}}
                            <div id="grup-nama-instansi" style="margin-bottom:1.25rem; display:none;">
                                <label for="nama_instansi" class="label-form">Nama Instansi / Organisasi</label>
                                <input type="text" id="nama_instansi" name="nama_instansi"
                                       class="input-form" value="{{ old('nama_instansi') }}"
                                       placeholder="Nama perusahaan, sekolah, atau organisasi">
                            </div>

                            {{-- Pesan --}}
                            <div id="grup-isi-pesan" style="margin-bottom:1.25rem;">
                                <label for="isi_pesan" class="label-form">Pesan / Pertanyaan</label>
                                <textarea id="isi_pesan" name="isi_pesan" rows="4"
                                          class="input-form"
                                          placeholder="Tulis pertanyaan atau pesan Anda di sini...">{{ old('isi_pesan') }}</textarea>
                                @error('isi_pesan') <p class="teks-error">{{ $message }}</p> @enderror
                            </div>

                            {{-- Submit --}}
                            <button type="submit" id="btn-kirim-kontak" class="btn btn-primer btn-lg" style="width:100%; justify-content:center;" data-btn-kirim>
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                                <span data-teks-btn>Kirim Pesan</span>
                                <span data-spinner-btn style="display:none; width:1rem; height:1rem; border:2px solid rgba(255,255,255,0.3); border-top-color:white; border-radius:50%; animation:putar 0.7s linear infinite;" aria-hidden="true"></span>
                            </button>

                            <p style="font-size:0.75rem; color:var(--text-muted); text-align:center; margin-top:1rem;">
                                Setelah mengirim, Anda akan diarahkan ke WhatsApp untuk melanjutkan percakapan.
                            </p>
                        </form>
                    </div>
                </div>
            </div>

            {{-- ========= INFO KONTAK ========= --}}
            <div style="display:flex; flex-direction:column; gap:1rem;">
                {{-- Kontak Card --}}
                <div class="kartu animasi-masuk-kanan" style="padding:1.75rem;">
                    <h3 style="font-size:1rem; font-weight:600; color:var(--text-primary); margin-bottom:1.25rem;">Informasi Kontak</h3>
                    <div style="display:flex; flex-direction:column; gap:1rem;">
                        @if(setting('alamat_lembaga'))
                        <div style="display:flex; gap:0.875rem; align-items:flex-start;">
                            <div style="color:var(--text-accent); flex-shrink:0; margin-top:0.125rem;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <div>
                                <p style="font-size:0.75rem; font-weight:600; color:var(--text-muted); letter-spacing:0.06em; text-transform:uppercase; margin-bottom:0.25rem;">Alamat</p>
                                <p style="font-size:0.875rem; color:var(--text-secondary); line-height:1.6;">{{ setting('alamat_lembaga') }}</p>
                            </div>
                        </div>
                        @endif

                        @if(setting('jam_operasional'))
                        <div style="display:flex; gap:0.875rem; align-items:flex-start;">
                            <div style="color:var(--text-accent); flex-shrink:0; margin-top:0.125rem;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <p style="font-size:0.75rem; font-weight:600; color:var(--text-muted); letter-spacing:0.06em; text-transform:uppercase; margin-bottom:0.25rem;">Jam Operasional</p>
                                <p style="font-size:0.875rem; color:var(--text-secondary);">{{ setting('jam_operasional') }}</p>
                            </div>
                        </div>
                        @endif

                        @if(setting('telepon_lembaga'))
                        <div style="display:flex; gap:0.875rem; align-items:flex-start;">
                            <div style="color:var(--text-accent); flex-shrink:0; margin-top:0.125rem;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            </div>
                            <div>
                                <p style="font-size:0.75rem; font-weight:600; color:var(--text-muted); letter-spacing:0.06em; text-transform:uppercase; margin-bottom:0.25rem;">Telepon</p>
                                <a href="tel:{{ setting('telepon_lembaga') }}" style="font-size:0.875rem; color:var(--text-accent); text-decoration:none;">{{ setting('telepon_lembaga') }}</a>
                            </div>
                        </div>
                        @endif

                        @if(setting('email_lembaga'))
                        <div style="display:flex; gap:0.875rem; align-items:flex-start;">
                            <div style="color:var(--text-accent); flex-shrink:0; margin-top:0.125rem;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                            <div>
                                <p style="font-size:0.75rem; font-weight:600; color:var(--text-muted); letter-spacing:0.06em; text-transform:uppercase; margin-bottom:0.25rem;">Email</p>
                                <a href="mailto:{{ setting('email_lembaga') }}" style="font-size:0.875rem; color:var(--text-accent); text-decoration:none;">{{ setting('email_lembaga') }}</a>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                {{-- WhatsApp Direct --}}
                <div class="kartu animasi-masuk-kanan delay-200" style="padding:1.75rem; background:rgba(16,185,129,0.05); border-color:rgba(16,185,129,0.15);">
                    <div style="display:flex; align-items:flex-start; gap:0.875rem;">
                        <div style="color:var(--text-emerald); flex-shrink:0; margin-top:0.125rem;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.116.553 4.104 1.523 5.825L0 24l6.335-1.652A11.954 11.954 0 0 0 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 22c-1.893 0-3.668-.516-5.194-1.416l-.372-.22-3.854 1.006 1.03-3.745-.243-.386A9.937 9.937 0 0 1 2 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z"/></svg>
                        </div>
                        <div>
                            <h3 style="font-size:0.9375rem; font-weight:600; color:var(--text-primary); margin-bottom:0.375rem;">Chat Langsung via WA</h3>
                            <p style="font-size:0.8125rem; color:var(--text-secondary); line-height:1.6; margin-bottom:1rem;">Untuk pertanyaan mendesak, hubungi kami langsung melalui WhatsApp.</p>
                            <a href="https://api.whatsapp.com/send?phone={{ setting('wa_admin_phone', '6281234567890') }}&text={{ urlencode(setting('wa_message_template', 'Halo, saya ingin bertanya.')) }}"
                               target="_blank" rel="noopener noreferrer"
                               class="btn btn-emerald btn-sm">
                                Buka WhatsApp →
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Response Time --}}
                <div class="kartu animasi-masuk-kanan delay-300" style="padding:1.25rem 1.5rem; display:flex; align-items:center; gap:1rem;">
                    <div style="width:2.5rem; height:2.5rem; border-radius:50%; background:rgba(59,130,246,0.1); border:1px solid rgba(59,130,246,0.2); color:var(--text-accent); display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <div>
                        <p style="font-size:0.875rem; font-weight:600; color:var(--text-primary);">Respons Cepat</p>
                        <p style="font-size:0.8125rem; color:var(--text-muted);">Kami merespons dalam 1×24 jam hari kerja</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<style>
    @keyframes putar {
        to { transform: rotate(360deg); }
    }
    @media (max-width: 768px) {
        .grid-kontak { grid-template-columns: 1fr !important; }
    }
</style>
@endpush

@endsection
