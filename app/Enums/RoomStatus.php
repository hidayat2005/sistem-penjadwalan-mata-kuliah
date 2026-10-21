<?php

declare(strict_types=1);

namespace App\Enums;

enum RoomStatus: string
{
    case TERSEDIA = 'Tersedia';
    case DIPAKAI = 'Dipakai';
    case MAINTENANCE = 'Maintenance';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function color(): string
    {
        return match ($this) {
            self::TERSEDIA => 'success',
            self::DIPAKAI => 'danger',
            self::MAINTENANCE => 'warning',
        };
    }
}