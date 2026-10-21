<?php

declare(strict_types=1);

namespace App\Enums;

enum AutoScheduleStatus: string
{
    case PREVIEW = 'Preview';
    case SAVED = 'Saved';
    case DISCARDED = 'Discarded';

    /**
     * @return array<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function label(): string
    {
        return match ($this) {
            self::PREVIEW => 'Menunggu Persetujuan',
            self::SAVED => 'Tersimpan',
            self::DISCARDED => 'Dibatalkan',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::PREVIEW => 'warning',
            self::SAVED => 'success',
            self::DISCARDED => 'secondary',
        };
    }
}
