<?php

declare(strict_types=1);

namespace App\Enums;

enum AutoScheduleItemStatus: string
{
    case TERJADWAL = 'Terjadwal';
    case GAGAL = 'Gagal';

    /**
     * @return array<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function label(): string
    {
        return $this->value;
    }

    public function color(): string
    {
        return match ($this) {
            self::TERJADWAL => 'success',
            self::GAGAL => 'danger',
        };
    }
}
