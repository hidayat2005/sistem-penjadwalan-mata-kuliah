<?php

declare(strict_types=1);

namespace App\Enums;

enum NotificationType: string
{
    case JADWAL = 'Jadwal';
    case RUANGAN = 'Ruangan';
    case PENGINGAT = 'Pengingat';
    case UMUM = 'Umum';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function color(): string
    {
        return match ($this) {
            self::JADWAL => 'info',
            self::RUANGAN => 'warning',
            self::PENGINGAT => 'danger',
            self::UMUM => 'secondary',
        };
    }
}