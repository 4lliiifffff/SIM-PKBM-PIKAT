<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SimpanAkunKeuanganRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $akunId = $this->route('akun')?->id;

        return [
            'kode_akun'    => ['required', 'string', 'max:30', 'unique:akun_keuangan,kode_akun,' . ($akunId ?? 'NULL') . ',id'],
            'nama_akun'    => ['required', 'string', 'max:150'],
            'kategori'     => ['required', 'in:aset,kewajiban,ekuitas,pendapatan,beban'],
            'saldo_normal' => ['required', 'in:debit,kredit'],
            'saldo_awal'   => ['nullable', 'numeric', 'min:0'],
            'deskripsi'    => ['nullable', 'string'],
            'is_aktif'     => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'kode_akun.required' => 'Kode akun wajib diisi.',
            'kode_akun.unique'   => 'Kode akun sudah digunakan oleh akun lain.',
            'nama_akun.required' => 'Nama akun perkiraan wajib diisi.',
            'kategori.required'  => 'Kategori akun wajib dipilih.',
        ];
    }
}
