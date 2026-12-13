<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class PratinjauImporBukuIndukRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'berkas_excel' => ['required', 'file', 'max:5120', function (string $attribute, mixed $value, \Closure $fail): void {
                if (! $value instanceof \Illuminate\Http\UploadedFile) {
                    $fail('Berkas spreadsheet tidak valid.');

                    return;
                }
                $ext = strtolower((string) $value->getClientOriginalExtension());
                if ($ext === 'xls') {
                    $fail('Format Excel lama (.xls) tidak didukung. Simpan ulang berkas sebagai .xlsx atau .csv di Microsoft Excel.');

                    return;
                }
                if (! in_array($ext, ['xlsx', 'csv', 'txt'], true)) {
                    $fail('Format berkas harus Excel (.xlsx) atau CSV (.csv).');
                }
            }],
            'mode_impor' => ['required', 'string', 'in:lewati_duplikat,upsert_draft,update_saja'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'berkas_excel.required' => 'Silakan pilih berkas Excel (.xlsx) atau CSV (.csv) terlebih dahulu.',
            'berkas_excel.file' => 'Berkas unggahan tidak valid.',
            'berkas_excel.max' => 'Ukuran berkas tidak boleh melebihi 5 MB.',
            'mode_impor.required' => 'Silakan pilih mode penanganan data duplikat.',
            'mode_impor.in' => 'Mode penanganan duplikat tidak dikenali.',
        ];
    }
}
