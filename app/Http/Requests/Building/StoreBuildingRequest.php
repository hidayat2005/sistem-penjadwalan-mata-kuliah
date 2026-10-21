<?php

declare(strict_types=1);

namespace App\Http\Requests\Building;

use Illuminate\Foundation\Http\FormRequest;

class StoreBuildingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100', 'unique:buildings,name'],
            'code' => ['required', 'string', 'max:10', 'unique:buildings,code'],
            'address' => ['nullable', 'string'],
            'floors' => ['required', 'integer', 'min:1'],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama gedung wajib diisi',
            'name.unique' => 'Nama gedung sudah ada',
            'code.required' => 'Kode gedung wajib diisi',
            'code.unique' => 'Kode gedung sudah ada',
            'floors.required' => 'Jumlah lantai wajib diisi',
            'floors.min' => 'Jumlah lantai minimal 1',
        ];
    }
}