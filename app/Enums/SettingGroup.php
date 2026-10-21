<?php

declare(strict_types=1);

namespace App\Enums;

enum SettingGroup: string
{
    case GENERAL = 'general';
    case NOTIFICATION = 'notification';
    case SCHEDULE = 'schedule';
    case ROOM = 'room';
    case SECURITY = 'security';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function label(): string
    {
        return match ($this) {
            self::GENERAL => 'Umum',
            self::NOTIFICATION => 'Notifikasi',
            self::SCHEDULE => 'Jadwal',
            self::ROOM => 'Ruangan',
            self::SECURITY => 'Keamanan',
        };
    }
}