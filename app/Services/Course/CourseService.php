<?php

declare(strict_types=1);

namespace App\Services\Course;

use App\Contracts\Repositories\CourseRepositoryInterface;
use App\Contracts\Services\CourseServiceInterface;
use App\Models\Course;
use Illuminate\Database\Eloquent\Collection;

class CourseService implements CourseServiceInterface
{
    public function __construct(protected CourseRepositoryInterface $repository) {}

    public function getAllCourses(): Collection
    {
        return $this->repository->getAllCourses();
    }

    public function getActiveCourses(): Collection
    {
        return $this->repository->getActiveCourses();
    }

    public function findById(int $id): ?Course
    {
        return $this->repository->findById($id);
    }

    public function findByCode(string $code): ?Course
    {
        return $this->repository->findByCode($code);
    }

    public function create(array $data): Course
    {
        return $this->repository->create($data);
    }

    public function update(int $id, array $data): Course
    {
        return $this->repository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }
}