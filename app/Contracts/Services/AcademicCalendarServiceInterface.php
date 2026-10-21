<?php

declare(strict_types=1);

namespace App\Contracts\Services;

use App\Models\AcademicCalendar;
use Illuminate\Database\Eloquent\Collection;

interface AcademicCalendarServiceInterface
{
    public function getAll(): Collection;
    public function findByYear(int $academicYearId): Collection;
    public function findById(int $id): ?AcademicCalendar;
    public function create(array $data): AcademicCalendar;
    public function update(int $id, array $data): AcademicCalendar;
    public function delete(int $id): bool;
}
