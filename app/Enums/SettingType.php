<?php

declare(strict_types=1);

namespace App\Enums;

enum SettingType: string
{
    case STRING = 'string';
    case INTEGER = 'integer';
    case BOOLEAN = 'boolean';
    case JSON = 'json';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}