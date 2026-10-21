<?php

declare(strict_types=1);

namespace App\Http\Requests\Schedule;

use Illuminate\Foundation\Http\FormRequest;

class RunAutoScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'semester_id' => ['required', 'exists:semesters,id'],
            'semester_numbers' => ['nullable', 'array'],
            'semester_numbers.*' => ['integer', 'min:1', 'max:8'],
            'replace_existing' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'semester_id.required' => 'Semester wajib dipilih',
            'semester_id.exists' => 'Semester tidak ditemukan',
            'semester_numbers.*.integer' => 'Tingkat semester harus berupa angka',
            'semester_numbers.*.min' => 'Tingkat semester minimal 1',
            'semester_numbers.*.max' => 'Tingkat semester maksimal 8',
        ];
    }
}
