<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SimpanBukuIndukRequest extends FormRequest
{
    /**
     * Tentukan apakah pengguna memiliki hak akses untuk request ini.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * Aturan validasi untuk penyimpanan data murid baru ke Buku Induk.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'nama_pengguna' => ['required', 'string', 'max:255', 'unique:pengguna,nama_pengguna'],
            'email' => ['required', 'email', 'max:255', 'unique:pengguna,email'],
            'kata_sandi' => ['nullable', 'string', 'min:6'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'tempat_lahir' => ['required', 'string', 'max:255'],
            'tanggal_lahir' => ['required', 'date'],
            'nomor_wa' => ['required', 'string', 'max:50'],
            'program_pendidikan' => ['required', 'string'],
            'tingkat_kelas' => ['required', 'string'],
            'pasfoto' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:2048'],
            'nisn' => ['nullable', 'string', 'max:20'],
            'nik' => ['nullable', 'string', 'max:20'],
            'tutor_id' => ['nullable', 'exists:pengguna,id'],
            'buat_akun_wali' => ['nullable', 'boolean'],
            'wali_id' => ['nullable', 'exists:pengguna,id'],
            'kata_sandi_wali' => ['nullable', 'string', 'min:6'],
        ];
    }

    /**
     * Kustomisasi pesan validasi dalam Bahasa Indonesia.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama_lengkap.required' => 'Nama lengkap murid wajib diisi.',
            'nama_pengguna.required' => 'Nama pengguna wajib diisi.',
            'nama_pengguna.unique' => 'Nama pengguna sudah digunakan oleh akun lain.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Alamat email sudah terdaftar di sistem.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih (L / P).',
            'tempat_lahir.required' => 'Tempat lahir wajib diisi.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi dengan format tanggal valid.',
            'nomor_wa.required' => 'Nomor WhatsApp wajib diisi.',
            'program_pendidikan.required' => 'Program pendidikan (Paket A/B/C/Vokasi) wajib dipilih.',
            'tingkat_kelas.required' => 'Tingkat kelas wajib dipilih.',
            'pasfoto.image' => 'Berkas pasfoto harus berupa gambar.',
            'pasfoto.mimes' => 'Format pasfoto harus JPG, PNG, atau WebP.',
            'pasfoto.max' => 'Ukuran pasfoto tidak boleh melebihi 2MB.',
        ];
    }
}
