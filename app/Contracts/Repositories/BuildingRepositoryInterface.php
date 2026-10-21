<?php

declare(strict_types=1);

namespace App\Contracts\Repositories;

use App\Models\Building;
use Illuminate\Database\Eloquent\Collection;

interface BuildingRepositoryInterface
{
    public function findById(int $id): ?Building;
    public function getAllBuildings(): Collection;
    public function create(array $data): Building;
    public function update(int $id, array $data): Building;
    public function delete(int $id): bool;
}