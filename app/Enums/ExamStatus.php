<?php

declare(strict_types=1);

namespace App\Enums;

enum ExamStatus: string
{
    case TERJADWAL = 'Terjadwal';
    case SELESAI = 'Selesai';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function color(): string
    {
        return match ($this) {
            self::TERJADWAL => 'info',
            self::SELESAI => 'success',
        };
    }
}