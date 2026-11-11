<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateBukuIndukRequest extends FormRequest
{
    /**
     * Tentukan apakah pengguna memiliki hak akses untuk memperbarui Buku Induk.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * Aturan validasi untuk pembaruan data Buku Induk (mendukung pembaruan penuh maupun parsial per tab).
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        if ($this->filled('bagian_parsial')) {
            return [
                'bagian_parsial' => ['required', 'string', 'in:A,B,C,D,E,F,G,H,I,J,K,L'],
                'nama_lengkap' => ['sometimes', 'required', 'string', 'max:255'],
                'jenis_kelamin' => ['sometimes', 'required', 'in:L,P'],
                'tempat_lahir' => ['sometimes', 'required', 'string', 'max:255'],
                'tanggal_lahir' => ['sometimes', 'required', 'date'],
                'nomor_wa' => ['sometimes', 'required', 'string', 'max:50'],
                'program_pendidikan' => ['sometimes', 'required', 'string'],
                'tingkat_kelas' => ['sometimes', 'required', 'string'],
                'pasfoto' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:2048'],
                'anak_keberapa' => ['nullable', 'integer', 'min:1'],
                'jumlah_saudara_kandung' => ['nullable', 'integer', 'min:0'],
                'jumlah_saudara_tiri' => ['nullable', 'integer', 'min:0'],
                'jumlah_saudara_angkat' => ['nullable', 'integer', 'min:0'],
                'tinggi_badan' => ['nullable', 'integer', 'min:0', 'max:300'],
                'berat_badan' => ['nullable', 'integer', 'min:0', 'max:500'],
                'wali_id' => ['nullable', 'exists:pengguna,id'],
                'tutor_id' => ['nullable', 'exists:pengguna,id'],
            ];
        }

        return [
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'tempat_lahir' => ['required', 'string', 'max:255'],
            'tanggal_lahir' => ['required', 'date'],
            'nomor_wa' => ['required', 'string', 'max:50'],
            'program_pendidikan' => ['required', 'string'],
            'tingkat_kelas' => ['required', 'string'],
            'pasfoto' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:2048'],
            'anak_keberapa' => ['nullable', 'integer', 'min:1'],
            'jumlah_saudara_kandung' => ['nullable', 'integer', 'min:0'],
            'jumlah_saudara_tiri' => ['nullable', 'integer', 'min:0'],
            'jumlah_saudara_angkat' => ['nullable', 'integer', 'min:0'],
            'tinggi_badan' => ['nullable', 'integer', 'min:0', 'max:300'],
            'berat_badan' => ['nullable', 'integer', 'min:0', 'max:500'],
            'wali_id' => ['nullable', 'exists:pengguna,id'],
            'tutor_id' => ['nullable', 'exists:pengguna,id'],
        ];
    }

    /**
     * Pesan kesalahan validasi berbahasa Indonesia.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama_lengkap.required' => 'Nama lengkap murid wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih (L / P).',
            'tempat_lahir.required' => 'Tempat lahir wajib diisi.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'nomor_wa.required' => 'Nomor WhatsApp wajib diisi.',
            'program_pendidikan.required' => 'Program pendidikan wajib dipilih.',
            'tingkat_kelas.required' => 'Tingkat kelas wajib dipilih.',
            'pasfoto.image' => 'Berkas pasfoto harus berupa gambar.',
            'pasfoto.mimes' => 'Format pasfoto harus JPG, PNG, atau WebP.',
            'pasfoto.max' => 'Ukuran pasfoto tidak boleh melebihi 2MB.',
        ];
    }
}
