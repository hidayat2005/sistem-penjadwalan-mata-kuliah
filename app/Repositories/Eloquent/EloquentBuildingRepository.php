<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Contracts\Repositories\BuildingRepositoryInterface;
use App\Models\Building;
use Illuminate\Database\Eloquent\Collection;

class EloquentBuildingRepository implements BuildingRepositoryInterface
{
    public function __construct(protected Building $model) {}

    public function findById(int $id): ?Building
    {
        return $this->model->find($id);
    }

    public function getAllBuildings(): Collection
    {
        return $this->model->all();
    }

    public function create(array $data): Building
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): Building
    {
        $building = $this->model->findOrFail($id);
        $building->update($data);
        return $building;
    }

    public function delete(int $id): bool
    {
        $building = $this->model->findOrFail($id);
        return $building->delete();
    }
}