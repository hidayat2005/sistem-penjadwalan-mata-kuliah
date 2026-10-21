<?php

declare(strict_types=1);

namespace App\Http\Requests\Schedule;

use Illuminate\Foundation\Http\FormRequest;

class StoreScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'course_id' => ['required', 'exists:courses,id'],
            'lecturer_id' => ['required', 'exists:lecturers,id'],
            'room_id' => ['required', 'exists:rooms,id'],
            'semester_id' => ['required', 'exists:semesters,id'],
            'day' => ['required', 'in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'class_name' => ['required', 'string', 'max:10'],
            'status' => ['required', 'in:Aktif,Dipesan'],
            'notes' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'course_id.required' => 'Mata kuliah wajib dipilih',
            'lecturer_id.required' => 'Dosen wajib dipilih',
            'room_id.required' => 'Ruangan wajib dipilih',
            'semester_id.required' => 'Semester wajib dipilih',
            'day.required' => 'Hari wajib dipilih',
            'start_time.required' => 'Jam mulai wajib diisi',
            'end_time.required' => 'Jam selesai wajib diisi',
            'end_time.after' => 'Jam selesai harus lebih besar dari jam mulai',
            'class_name.required' => 'Nama kelas wajib diisi',
        ];
    }
}