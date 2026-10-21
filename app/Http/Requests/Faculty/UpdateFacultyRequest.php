<?php

declare(strict_types=1);

namespace App\Http\Requests\Faculty;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFacultyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:10', Rule::unique('faculties', 'code')->ignore($this->route('faculty'))],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Kode fakultas wajib diisi',
            'code.unique' => 'Kode fakultas sudah digunakan',
            'name.required' => 'Nama fakultas wajib diisi',
        ];
    }
}