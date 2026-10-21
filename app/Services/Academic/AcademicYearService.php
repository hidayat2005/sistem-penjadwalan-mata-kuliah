<?php

declare(strict_types=1);

namespace App\Services\Academic;

use App\Contracts\Repositories\AcademicYearRepositoryInterface;
use App\Contracts\Services\AcademicYearServiceInterface;
use App\Models\AcademicYear;
use Illuminate\Database\Eloquent\Collection;

class AcademicYearService implements AcademicYearServiceInterface
{
    public function __construct(protected AcademicYearRepositoryInterface $repository) {}

    public function getAllYears(): Collection
    {
        return $this->repository->getAllYears();
    }

    public function getActiveYear(): ?AcademicYear
    {
        return $this->repository->getActiveYear();
    }

    public function findById(int $id): ?AcademicYear
    {
        return $this->repository->findById($id);
    }

    public function create(array $data): AcademicYear
    {
        return $this->repository->create($data);
    }

    public function update(int $id, array $data): AcademicYear
    {
        return $this->repository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }
}