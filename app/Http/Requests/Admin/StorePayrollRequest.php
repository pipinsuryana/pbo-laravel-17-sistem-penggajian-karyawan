<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePayrollRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'employee_id' => [
                'required',
                'exists:employees,id',
                Rule::unique('payrolls')->where(function ($query) {
                    return $query->where('period', $this->period);
                }),
            ],
            'period' => ['required', 'date_format:Y-m'],
        ];
    }

    public function messages(): array
    {
        return [
            'employee_id.required' => 'Karyawan wajib dipilih.',
            'employee_id.exists' => 'Karyawan tidak ditemukan.',
            'employee_id.unique' => 'Penggajian untuk karyawan ini pada periode tersebut sudah dibuat.',
            'period.required' => 'Periode wajib diisi.',
            'period.date_format' => 'Format periode tidak valid (gunakan Y-m, contoh: 2026-12).',
        ];
    }
}