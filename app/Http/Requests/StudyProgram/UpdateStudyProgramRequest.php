<?php

declare(strict_types=1);

namespace App\Http\Requests\StudyProgram;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudyProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'faculty_id' => ['required', 'exists:faculties,id'],
            'code' => ['required', 'string', 'max:10', Rule::unique('study_programs', 'code')->ignore($this->route('studyProgram'))],
            'name' => ['required', 'string', 'max:255'],
            'degree' => ['required', 'in:S1,S2,S3'],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'faculty_id.required' => 'Fakultas wajib dipilih',
            'faculty_id.exists' => 'Fakultas tidak valid',
            'code.required' => 'Kode program studi wajib diisi',
            'code.unique' => 'Kode program studi sudah digunakan',
            'name.required' => 'Nama program studi wajib diisi',
            'degree.required' => 'Jenjang wajib dipilih',
        ];
    }
}