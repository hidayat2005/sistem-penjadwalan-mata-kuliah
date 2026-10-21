<?php

declare(strict_types=1);

namespace App\Enums;

enum Degree: string
{
    case S1 = 'S1';
    case S2 = 'S2';
    case S3 = 'S3';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function label(): string
    {
        return match ($this) {
            self::S1 => 'Sarjana (S1)',
            self::S2 => 'Magister (S2)',
            self::S3 => 'Doktor (S3)',
        };
    }
}
