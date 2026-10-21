<?php

declare(strict_types=1);

namespace App\Contracts\Repositories;

use App\Models\Semester;
use Illuminate\Database\Eloquent\Collection;

interface SemesterRepositoryInterface
{
    public function findById(int $id): ?Semester;
    public function getActiveSemester(): ?Semester;
    public function findByYear(int $yearId): Collection;
    public function create(array $data): Semester;
    public function update(int $id, array $data): Semester;
    public function delete(int $id): bool;
}