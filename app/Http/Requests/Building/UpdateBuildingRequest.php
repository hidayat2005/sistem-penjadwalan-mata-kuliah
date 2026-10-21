<?php

declare(strict_types=1);

namespace App\Http\Requests\Building;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBuildingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100', Rule::unique('buildings', 'name')->ignore($this->route('building'))],
            'code' => ['required', 'string', 'max:10', Rule::unique('buildings', 'code')->ignore($this->route('building'))],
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