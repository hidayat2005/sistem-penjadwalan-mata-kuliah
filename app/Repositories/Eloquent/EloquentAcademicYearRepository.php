<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Contracts\Repositories\AcademicYearRepositoryInterface;
use App\Models\AcademicYear;
use Illuminate\Database\Eloquent\Collection;

class EloquentAcademicYearRepository implements AcademicYearRepositoryInterface
{
    public function __construct(
        protected AcademicYear $model,
    ) {}

    public function findById(int $id): ?AcademicYear
    {
        return $this->model->find($id);
    }

    public function getActiveYear(): ?AcademicYear
    {
        return $this->model->where('is_active', true)->first();
    }

    public function create(array $data): AcademicYear
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): AcademicYear
    {
        $academicYear = $this->model->findOrFail($id);
        $academicYear->update($data);
        return $academicYear;
    }

    public function delete(int $id): bool
    {
        $academicYear = $this->model->findOrFail($id);
        return $academicYear->delete();
    }

    public function getAllYears(): Collection
    {
        return $this->model->all();
    }
}