<?php

declare(strict_types=1);

namespace App\Contracts\Repositories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Collection;

interface CourseRepositoryInterface
{
    public function findById(int $id): ?Course;
    public function findByCode(string $code): ?Course;
    public function create(array $data): Course;
    public function update(int $id, array $data): Course;
    public function delete(int $id): bool;
    public function getActiveCourses(): Collection;
    public function getAllCourses(): Collection;
}