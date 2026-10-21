<?php

declare(strict_types=1);

namespace App\Contracts\Services;

use App\Models\AcademicYear;
use Illuminate\Database\Eloquent\Collection;

interface AcademicYearServiceInterface
{
    public function getAllYears(): Collection;
    public function getActiveYear(): ?AcademicYear;
    public function findById(int $id): ?AcademicYear;
    public function create(array $data): AcademicYear;
    public function update(int $id, array $data): AcademicYear;
    public function delete(int $id): bool;
}