<?php

declare(strict_types=1);

namespace App\Contracts\Services;

use App\Models\Room;
use Illuminate\Database\Eloquent\Collection;

interface RoomServiceInterface
{
    public function getAllRooms(): Collection;
    public function getAvailableRooms(): Collection;
    public function findById(int $id): ?Room;
    public function create(array $data): Room;
    public function update(int $id, array $data): Room;
    public function delete(int $id): bool;
}