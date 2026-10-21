<?php

declare(strict_types=1);

namespace App\Contracts\Services;

use App\Models\Faculty;
use Illuminate\Database\Eloquent\Collection;

interface FacultyServiceInterface
{
    public function getAllFaculties(): Collection;
    public function getActiveFaculties(): Collection;
    public function findById(int $id): ?Faculty;
    public function create(array $data): Faculty;
    public function update(int $id, array $data): Faculty;
    public function delete(int $id): bool;
}