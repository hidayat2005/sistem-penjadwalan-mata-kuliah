<?php

declare(strict_types=1);

namespace App\Contracts\Repositories;

use App\Models\Faculty;
use Illuminate\Database\Eloquent\Collection;

interface FacultyRepositoryInterface
{
    public function findById(int $id): ?Faculty;
    public function findByCode(string $code): ?Faculty;
    public function create(array $data): Faculty;
    public function update(int $id, array $data): Faculty;
    public function delete(int $id): bool;
    public function getActiveFaculties(): Collection;
    public function getAllFaculties(): Collection;
}