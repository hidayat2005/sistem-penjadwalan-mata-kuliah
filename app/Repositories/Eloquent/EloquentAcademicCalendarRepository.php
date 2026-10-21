<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Contracts\Repositories\AcademicCalendarRepositoryInterface;
use App\Models\AcademicCalendar;
use Illuminate\Database\Eloquent\Collection;

class EloquentAcademicCalendarRepository implements AcademicCalendarRepositoryInterface
{
    public function __construct(protected AcademicCalendar $model) {}

    public function findById(int $id): ?AcademicCalendar
    {
        return $this->model->with('academicYear')->find($id);
    }

    public function findByYear(int $academicYearId): Collection
    {
        return $this->model->where('academic_year_id', $academicYearId)->get();
    }

    public function create(array $data): AcademicCalendar
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): AcademicCalendar
    {
        $calendar = $this->model->findOrFail($id);
        $calendar->update($data);
        return $calendar;
    }

    public function delete(int $id): bool
    {
        $calendar = $this->model->findOrFail($id);
        return $calendar->delete();
    }

    public function getAll(): Collection
    {
        return $this->model->with('academicYear')->get();
    }
}