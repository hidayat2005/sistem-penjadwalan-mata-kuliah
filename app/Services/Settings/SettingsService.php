<?php

declare(strict_types=1);

namespace App\Services\Settings;

use App\Contracts\Services\SettingsServiceInterface;
use App\Models\SystemSetting;
use Illuminate\Database\Eloquent\Collection;

class SettingsService implements SettingsServiceInterface
{
    public function getAll(): Collection
    {
        return SystemSetting::all();
    }

    public function getByKey(string $key): ?SystemSetting
    {
        return SystemSetting::where('key', $key)->first();
    }

    public function set(string $key, mixed $value, string $type = 'string', string $group = 'general'): SystemSetting
    {
        return SystemSetting::updateOrCreate(
            ['key' => $key],
            ['value' => (string) $value, 'type' => $type, 'group' => $group]
        );
    }

    public function updateOrCreate(array $settings): void
    {
        foreach ($settings as $key => $data) {
            SystemSetting::updateOrCreate(
                ['key' => $key],
                [
                    'value' => (string) ($data['value'] ?? ''),
                    'type' => $data['type'] ?? 'string',
                    'group' => $data['group'] ?? 'general',
                    'description' => $data['description'] ?? '',
                ]
            );
        }
    }
}