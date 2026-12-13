<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class EksekusiImporBukuIndukRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'staging_token' => ['required', 'uuid'],
            'buat_akun_murid' => ['nullable', 'boolean'],
            'buat_akun_wali' => ['nullable', 'boolean'],
            'kelompokkan_wali_keluarga' => ['nullable', 'boolean'],
            'tempatkan_rombel' => ['nullable', 'boolean'],
            'kebijakan_sandi' => ['required', 'string', 'in:tanggal_lahir,acak,default_seragam'],
            'sandi_default' => ['nullable', 'required_if:kebijakan_sandi,default_seragam', 'string', 'min:6', 'max:50'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'staging_token.required' => 'Token sesi pratinjau tidak ditemukan. Silakan unggah ulang berkas.',
            'staging_token.uuid' => 'Token sesi pratinjau tidak valid.',
            'kebijakan_sandi.required' => 'Silakan pilih kebijakan kata sandi awal akun baru.',
            'kebijakan_sandi.in' => 'Kebijakan kata sandi awal tidak dikenali.',
            'sandi_default.required_if' => 'Kata sandi default wajib diisi jika memilih mode kata sandi seragam.',
            'sandi_default.min' => 'Kata sandi default minimal 6 karakter.',
        ];
    }
}
