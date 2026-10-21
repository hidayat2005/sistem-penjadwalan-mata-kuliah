<?php

declare(strict_types=1);

namespace App\Enums;

enum AcademicEventType: string
{
    case AWAL_SEMESTER = 'Awal Semester';
    case AKHIR_SEMESTER = 'Akhir Semester';
    case UTS = 'UTS';
    case UAS = 'UAS';
    case WISUDA = 'Wisuda';
    case LIBUR = 'Libur';
    case UMUM = 'Umum';
    case REGISTRASI = 'Registrasi';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function color(): string
    {
        return match ($this) {
            self::AWAL_SEMESTER => 'primary',
            self::AKHIR_SEMESTER => 'primary',
            self::UTS => 'info',
            self::UAS => 'warning',
            self::WISUDA => 'success',
            self::LIBUR => 'danger',
            self::UMUM => 'secondary',
            self::REGISTRASI => 'info',
        };
    }
}