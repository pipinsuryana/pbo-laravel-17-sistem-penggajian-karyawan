<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class SalaryComponentRequest extends FormRequest
{
    abstract protected function tableName(): string;

    abstract protected function routeParam(): string;

    abstract protected function componentLabel(): string;

    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    protected function currentModel(): ?Model
    {
        $model = $this->route($this->routeParam());

        return $model instanceof Model ? $model : null;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique($this->tableName(), 'name')->ignore($this->currentModel()),
            ],
            'description' => ['nullable', 'string', 'max:1000'],
            'type' => ['required', Rule::in(['fixed', 'percentage'])],
            'amount' => [
                'required',
                'numeric',
                'min:0',
                Rule::when(
                    $this->input('type') === 'percentage',
                    ['max:100'],
                    ['max:999999999999.99'],
                ),
            ],
            'is_active' => ['required', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        $label = $this->componentLabel();

        return [
            'name.required' => "Nama {$label} wajib diisi.",
            'name.unique' => "Nama {$label} sudah terdaftar.",
            'type.required' => "Jenis {$label} wajib dipilih.",
            'type.in' => "Jenis {$label} harus fixed atau percentage.",
            'amount.required' => "Nominal {$label} wajib diisi.",
            'amount.numeric' => "Nominal {$label} harus berupa angka.",
            'amount.min' => "Nominal {$label} tidak boleh bernilai negatif.",
            'amount.max' => $this->input('type') === 'percentage'
                ? 'Persentase maksimal adalah 100%.'
                : "Nominal {$label} melebihi batas maksimum.",
        ];
    }
}
