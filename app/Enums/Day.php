<?php

declare(strict_types=1);

namespace App\Enums;

enum Day: string
{
    case SENIN = 'Senin';
    case SELASA = 'Selasa';
    case RABU = 'Rabu';
    case KAMIS = 'Kamis';
    case JUMAT = 'Jumat';
    case SABTU = 'Sabtu';

    /**
     * Get all day values
     *
     * @return array<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get day label
     */
    public function label(): string
    {
        return match ($this) {
            self::SENIN => 'Senin',
            self::SELASA => 'Selasa',
            self::RABU => 'Rabu',
            self::KAMIS => 'Kamis',
            self::JUMAT => 'Jumat',
            self::SABTU => 'Sabtu',
        };
    }

    /**
     * Get day abbreviation
     */
    public function abbr(): string
    {
        return match ($this) {
            self::SENIN => 'Sen',
            self::SELASA => 'Sel',
            self::RABU => 'Rab',
            self::KAMIS => 'Kam',
            self::JUMAT => 'Jum',
            self::SABTU => 'Sab',
        };
    }
}