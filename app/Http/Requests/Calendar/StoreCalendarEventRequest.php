<?php

declare(strict_types=1);

namespace App\Http\Requests\Calendar;

use Illuminate\Foundation\Http\FormRequest;

class StoreCalendarEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:Awal Semester,Akhir Semester,UTS,UAS,Wisuda,Libur,Umum,Registrasi'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'description' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'academic_year_id.required' => 'Tahun ajaran wajib dipilih',
            'name.required' => 'Nama event wajib diisi',
            'type.required' => 'Tipe event wajib dipilih',
            'start_date.required' => 'Tanggal mulai wajib diisi',
        ];
    }
}