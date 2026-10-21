<?php

declare(strict_types=1);

namespace App\Enums;

enum CourseStatus: string
{
    case AKTIF = 'Aktif';
    case NONAKTIF = 'Nonaktif';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function color(): string
    {
        return match ($this) {
            self::AKTIF => 'success',
            self::NONAKTIF => 'danger',
        };
    }
}