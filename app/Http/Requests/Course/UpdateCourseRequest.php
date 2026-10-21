<?php

declare(strict_types=1);

namespace App\Http\Requests\Course;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:10', Rule::unique('courses', 'code')->ignore($this->route('course'))],
            'name' => ['required', 'string', 'max:255'],
            'study_program_id' => ['required', 'exists:study_programs,id'],
            'semester_number' => ['required', 'integer', 'min:1', 'max:8'],
            'credit' => ['required', 'integer', 'min:1', 'max:6'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:Aktif,Nonaktif'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Kode mata kuliah wajib diisi',
            'code.unique' => 'Kode mata kuliah sudah ada',
            'name.required' => 'Nama mata kuliah wajib diisi',
            'study_program_id.required' => 'Program studi wajib dipilih',
            'semester_number.required' => 'Semester wajib diisi',
            'credit.required' => 'SKS wajib diisi',
        ];
    }
}