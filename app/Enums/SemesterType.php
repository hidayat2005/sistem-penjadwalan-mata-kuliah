<?php

declare(strict_types=1);

namespace App\Enums;

enum SemesterType: string
{
    case GANJIL = 'Ganjil';
    case GENAP = 'Genap';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function number(): int
    {
        return match ($this) {
            self::GANJIL => 1,
            self::GENAP => 2,
        };
    }
}
