<?php

declare(strict_types=1);

namespace App\Services\Room;

use App\Contracts\Repositories\BuildingRepositoryInterface;
use App\Contracts\Services\BuildingServiceInterface;
use App\Models\Building;
use Illuminate\Database\Eloquent\Collection;

class BuildingService implements BuildingServiceInterface
{
    public function __construct(protected BuildingRepositoryInterface $repository) {}

    public function getAllBuildings(): Collection
    {
        return $this->repository->getAllBuildings();
    }

    public function findById(int $id): ?Building
    {
        return $this->repository->findById($id);
    }

    public function create(array $data): Building
    {
        return $this->repository->create($data);
    }

    public function update(int $id, array $data): Building
    {
        return $this->repository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }
}