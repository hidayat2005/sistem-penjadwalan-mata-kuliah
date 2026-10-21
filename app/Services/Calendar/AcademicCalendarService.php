<?php

declare(strict_types=1);

namespace App\Services\Calendar;

use App\Contracts\Repositories\AcademicCalendarRepositoryInterface;
use App\Contracts\Services\AcademicCalendarServiceInterface;
use App\Models\AcademicCalendar;
use Illuminate\Database\Eloquent\Collection;

class AcademicCalendarService implements AcademicCalendarServiceInterface
{
    public function __construct(protected AcademicCalendarRepositoryInterface $repository) {}

    public function getAll(): Collection
    {
        return $this->repository->getAll();
    }

    public function findByYear(int $academicYearId): Collection
    {
        return $this->repository->findByYear($academicYearId);
    }

    public function findById(int $id): ?AcademicCalendar
    {
        return $this->repository->findById($id);
    }

    public function create(array $data): AcademicCalendar
    {
        return $this->repository->create($data);
    }

    public function update(int $id, array $data): AcademicCalendar
    {
        return $this->repository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }
}
