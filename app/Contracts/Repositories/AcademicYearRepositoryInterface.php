<?php

declare(strict_types=1);

namespace App\Contracts\Repositories;

use App\Models\AcademicYear;
use Illuminate\Database\Eloquent\Collection;

interface AcademicYearRepositoryInterface
{
    public function findById(int $id): ?AcademicYear;
    public function getActiveYear(): ?AcademicYear;
    public function create(array $data): AcademicYear;
    public function update(int $id, array $data): AcademicYear;
    public function delete(int $id): bool;
    public function getAllYears(): Collection;
}