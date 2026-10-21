<?php

declare(strict_types=1);

namespace App\Enums;

enum AnnouncementCategory: string
{
    case PERUBAHAN_JADWAL = 'Perubahan Jadwal';
    case PERUBAHAN_RUANGAN = 'Perubahan Ruangan';
    case LIBUR = 'Libur';
    case AGENDA = 'Agenda';
    case AKADEMIK = 'Akademik';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function color(): string
    {
        return match ($this) {
            self::PERUBAHAN_JADWAL => 'info',
            self::PERUBAHAN_RUANGAN => 'warning',
            self::LIBUR => 'success',
            self::AGENDA => 'primary',
            self::AKADEMIK => 'secondary',
        };
    }
}