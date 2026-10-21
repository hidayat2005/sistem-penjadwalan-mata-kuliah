<?php

declare(strict_types=1);

namespace App\Http\Requests\Room;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'building_id' => ['required', 'exists:buildings,id'],
            'name' => ['required', 'string', 'max:50'],
            'code' => ['required', 'string', 'max:20', Rule::unique('rooms', 'code')->ignore($this->route('room'))],
            'floor' => ['required', 'integer', 'min:1'],
            'capacity' => ['required', 'integer', 'min:1'],
            'type' => ['required', 'in:Kelas,Laboratorium,Auditorium'],
            'facilities' => ['nullable', 'array'],
            'status' => ['required', 'in:Tersedia,Dipakai,Maintenance'],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'building_id.required' => 'Gedung wajib dipilih',
            'name.required' => 'Nama ruangan wajib diisi',
            'code.required' => 'Kode ruangan wajib diisi',
            'code.unique' => 'Kode ruangan sudah ada',
            'capacity.required' => 'Kapasitas wajib diisi',
            'type.required' => 'Tipe ruangan wajib dipilih',
        ];
    }
}