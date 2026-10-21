<?php

declare(strict_types=1);

namespace App\Contracts\Services;

use App\Models\SystemSetting;
use Illuminate\Database\Eloquent\Collection;

interface SettingsServiceInterface
{
    public function getAll(): Collection;
    public function getByKey(string $key): ?SystemSetting;
    public function set(string $key, mixed $value, string $type = 'string', string $group = 'general'): SystemSetting;
    public function updateOrCreate(array $settings): void;
}