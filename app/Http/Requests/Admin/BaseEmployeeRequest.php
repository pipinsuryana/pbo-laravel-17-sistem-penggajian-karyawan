<?php

namespace App\Http\Requests\Admin;

use App\Models\Employee;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class BaseEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    protected function currentEmployee(): ?Employee
    {
        $employee = $this->route('employee');

        return $employee instanceof Employee ? $employee : null;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $employee = $this->currentEmployee();

        return [
            'user_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where('role', 'user'),
                Rule::unique('employees', 'user_id')->ignore($employee),
            ],
            'position_id' => ['required', 'integer', Rule::exists('positions', 'id')],
            'employee_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('employees', 'employee_number')->ignore($employee),
            ],
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('employees', 'email')->ignore($employee),
            ],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:1000'],
            'employment_type' => ['required', Rule::in(['permanent', 'contract'])],
            'hire_date' => ['required', 'date'],
            'bank_account' => ['nullable', 'string', 'max:100'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'user_id.exists' => 'Akun pengguna tidak valid atau bukan akun user.',
            'user_id.unique' => 'Akun pengguna ini sudah ditautkan ke karyawan lain.',
            'position_id.required' => 'Jabatan wajib dipilih.',
            'position_id.exists' => 'Jabatan yang dipilih tidak valid.',
            'employee_number.required' => 'NIP / Nomor karyawan wajib diisi.',
            'employee_number.unique' => 'Nomor karyawan sudah terdaftar.',
            'name.required' => 'Nama karyawan wajib diisi.',
            'email.required' => 'Email karyawan wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email karyawan sudah digunakan.',
            'employment_type.required' => 'Tipe kepegawaian wajib dipilih.',
            'employment_type.in' => 'Tipe kepegawaian harus tetap atau kontrak.',
            'hire_date.required' => 'Tanggal masuk wajib diisi.',
            'hire_date.date' => 'Format tanggal masuk tidak valid.',
            'status.required' => 'Status karyawan wajib dipilih.',
            'status.in' => 'Status karyawan harus aktif atau nonaktif.',
        ];
    }
}
