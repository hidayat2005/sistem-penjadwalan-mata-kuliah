<?php

declare(strict_types=1);

namespace App\Contracts\Services;

use App\Models\Building;
use Illuminate\Database\Eloquent\Collection;

interface BuildingServiceInterface
{
    public function getAllBuildings(): Collection;
    public function findById(int $id): ?Building;
    public function create(array $data): Building;
    public function update(int $id, array $data): Building;
    public function delete(int $id): bool;
}