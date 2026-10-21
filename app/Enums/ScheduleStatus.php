<?php

declare(strict_types=1);

namespace App\Enums;

enum ScheduleStatus: string
{
    case AKTIF = 'Aktif';
    case DIPESAN = 'Dipesan';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function color(): string
    {
        return match ($this) {
            self::AKTIF => 'success',
            self::DIPESAN => 'warning',
        };
    }
}