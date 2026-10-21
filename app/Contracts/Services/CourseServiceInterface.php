<?php

declare(strict_types=1);

namespace App\Contracts\Services;

use App\Models\Course;
use Illuminate\Database\Eloquent\Collection;

interface CourseServiceInterface
{
    public function getAllCourses(): Collection;
    public function getActiveCourses(): Collection;
    public function findById(int $id): ?Course;
    public function findByCode(string $code): ?Course;
    public function create(array $data): Course;
    public function update(int $id, array $data): Course;
    public function delete(int $id): bool;
}