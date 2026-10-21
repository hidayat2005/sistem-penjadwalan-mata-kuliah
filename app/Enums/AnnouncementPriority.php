<?php

declare(strict_types=1);

namespace App\Enums;

enum AnnouncementPriority: string
{
    case NORMAL = 'Normal';
    case PENTING = 'Penting';
    case MENDESAK = 'Mendesak';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function color(): string
    {
        return match ($this) {
            self::NORMAL => 'secondary',
            self::PENTING => 'warning',
            self::MENDESAK => 'danger',
        };
    }
}