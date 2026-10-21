<?php

declare(strict_types=1);

namespace App\Enums;

enum ExamType: string
{
    case UTS = 'UTS';
    case UAS = 'UAS';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function label(): string
    {
        return match ($this) {
            self::UTS => 'Ujian Tengah Semester',
            self::UAS => 'Ujian Akhir Semester',
        };
    }
}