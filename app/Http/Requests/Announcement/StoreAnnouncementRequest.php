<?php

declare(strict_types=1);

namespace App\Http\Requests\Announcement;

use Illuminate\Foundation\Http\FormRequest;

class StoreAnnouncementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'category' => ['required', 'in:Perubahan Jadwal,Perubahan Ruangan,Libur,Agenda,Akademik'],
            'priority' => ['required', 'in:Normal,Penting,Mendesak'],
            'target_audience' => ['required', 'array', 'min:1'],
            'target_audience.*' => ['in:mahasiswa,dosen,admin'],
            'status' => ['required', 'in:Draft,Published'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul pengumuman wajib diisi',
            'content.required' => 'Isi pengumuman wajib diisi',
            'category.required' => 'Kategori wajib dipilih',
            'priority.required' => 'Prioritas wajib dipilih',
            'target_audience.required' => 'Target audiens wajib dipilih minimal 1',
        ];
    }
}