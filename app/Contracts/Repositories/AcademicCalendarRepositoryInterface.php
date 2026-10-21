<?php

declare(strict_types=1);

namespace App\Contracts\Repositories;

use App\Models\AcademicCalendar;
use Illuminate\Database\Eloquent\Collection;

interface AcademicCalendarRepositoryInterface
{
    public function findById(int $id): ?AcademicCalendar;
    public function findByYear(int $academicYearId): Collection;
    public function create(array $data): AcademicCalendar;
    public function update(int $id, array $data): AcademicCalendar;
    public function delete(int $id): bool;
    public function getAll(): Collection;
}