<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SimpanJurnalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    protected function prepareForValidation(): void
    {
        $bersihkanArray = static function (mixed $arr): array {
            if (! is_array($arr)) {
                return [];
            }

            return array_map(static function ($v): float {
                if (is_numeric($v)) {
                    return (float) $v;
                }
                $digit = preg_replace('/[^0-9]/', '', (string) $v);

                return $digit === '' ? 0.0 : (float) $digit;
            }, $arr);
        };

        $merge = [];
        if ($this->has('debit')) {
            $merge['debit'] = $bersihkanArray($this->input('debit'));
        }
        if ($this->has('kredit')) {
            $merge['kredit'] = $bersihkanArray($this->input('kredit'));
        }
        if (! empty($merge)) {
            $this->merge($merge);
        }
    }

    public function rules(): array
    {
        return [
            'tanggal' => ['required', 'date'],
            'uraian' => ['required', 'string', 'max:255'],
            'nomor_referensi' => ['nullable', 'string', 'max:100'],
            'dokumen_bukti' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
            'akun_id' => ['required', 'array', 'min:2'],
            'akun_id.*' => ['required', 'exists:akun_keuangan,id'],
            'debit' => ['required', 'array', 'min:2'],
            'debit.*' => ['required', 'numeric', 'min:0'],
            'kredit' => ['required', 'array', 'min:2'],
            'kredit.*' => ['required', 'numeric', 'min:0'],
            'keterangan_baris' => ['nullable', 'array'],
        ];
    }

    /**
     * Validasi tambahan: Total Debit WAJIB SAMA DENGAN Total Kredit (Berimbang).
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $totalDebit = array_sum(array_map('floatval', $this->input('debit', [])));
            $totalKredit = array_sum(array_map('floatval', $this->input('kredit', [])));

            if ($totalDebit <= 0 && $totalKredit <= 0) {
                $validator->errors()->add('debit', 'Total transaksi tidak boleh nol.');
            }

            if (abs($totalDebit - $totalKredit) > 0.01) {
                $validator->errors()->add(
                    'debit',
                    'Jurnal tidak berimbang (Balance Error)! Total Debit: Rp '.number_format($totalDebit, 0, ',', '.').' ≠ Total Kredit: Rp '.number_format($totalKredit, 0, ',', '.')
                );
            }
        });
    }

    public function messages(): array
    {
        return [
            'tanggal.required' => 'Tanggal transaksi jurnal wajib diisi.',
            'uraian.required' => 'Uraian atau deskripsi transaksi wajib diisi.',
            'akun_id.required' => 'Minimal pilih 2 akun perkiraan untuk transaksi debit & kredit.',
            'akun_id.min' => 'Transaksi jurnal berimbang membutuhkan minimal 2 baris akun.',
            'dokumen_bukti.max' => 'Ukuran berkas bukti transaksi maksimal 5MB.',
        ];
    }
}
