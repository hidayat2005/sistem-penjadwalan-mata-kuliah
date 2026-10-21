<?php

declare(strict_types=1);

namespace App\Services\Room;

use App\Contracts\Repositories\RoomRepositoryInterface;
use App\Contracts\Services\RoomServiceInterface;
use App\Models\Room;
use Illuminate\Database\Eloquent\Collection;

class RoomService implements RoomServiceInterface
{
    public function __construct(protected RoomRepositoryInterface $repository) {}

    public function getAllRooms(): Collection
    {
        return $this->repository->getAllRooms();
    }

    public function getAvailableRooms(): Collection
    {
        return $this->repository->getAvailableRooms();
    }

    public function findById(int $id): ?Room
    {
        return $this->repository->findById($id);
    }

    public function create(array $data): Room
    {
        return $this->repository->create($data);
    }

    public function update(int $id, array $data): Room
    {
        return $this->repository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }
}