<?php

declare(strict_types=1);

namespace App\Http\Requests\Settings;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasRole('admin');
    }

    public function rules(): array
    {
        return [
            'app_name' => ['nullable', 'string', 'max:100'],
            'active_semester' => ['nullable', 'string', 'max:20'],
            'session_start' => ['nullable', 'string', 'max:5'],
            'session_end' => ['nullable', 'string', 'max:5'],
        ];
    }
}