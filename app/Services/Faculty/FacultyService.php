<?php

declare(strict_types=1);

namespace App\Services\Faculty;

use App\Contracts\Repositories\FacultyRepositoryInterface;
use App\Contracts\Services\FacultyServiceInterface;
use App\Models\Faculty;
use Illuminate\Database\Eloquent\Collection;

class FacultyService implements FacultyServiceInterface
{
    public function __construct(
        protected FacultyRepositoryInterface $facultyRepository,
    ) {}

    public function getAllFaculties(): Collection
    {
        return $this->facultyRepository->getAllFaculties();
    }

    public function getActiveFaculties(): Collection
    {
        return $this->facultyRepository->getActiveFaculties();
    }

    public function findById(int $id): ?Faculty
    {
        return $this->facultyRepository->findById($id);
    }

    public function create(array $data): Faculty
    {
        return $this->facultyRepository->create($data);
    }

    public function update(int $id, array $data): Faculty
    {
        return $this->facultyRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->facultyRepository->delete($id);
    }
}