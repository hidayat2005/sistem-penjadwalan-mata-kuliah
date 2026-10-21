<?php

declare(strict_types=1);

namespace App\Contracts\Repositories;

use App\Models\Room;
use Illuminate\Database\Eloquent\Collection;

interface RoomRepositoryInterface
{
    public function findById(int $id): ?Room;
    public function getAllRooms(): Collection;
    public function getAvailableRooms(): Collection;
    public function create(array $data): Room;
    public function update(int $id, array $data): Room;
    public function delete(int $id): bool;
}