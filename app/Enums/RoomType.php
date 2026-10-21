<?php

declare(strict_types=1);

namespace App\Enums;

enum RoomType: string
{
    case KELAS = 'Kelas';
    case LABORATORIUM = 'Laboratorium';
    case AUDITORIUM = 'Auditorium';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function label(): string
    {
        return match ($this) {
            self::KELAS => 'Kelas',
            self::LABORATORIUM => 'Laboratorium',
            self::AUDITORIUM => 'Auditorium',
        };
    }
}