<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Contracts\Repositories\RoomRepositoryInterface;
use App\Models\Room;
use Illuminate\Database\Eloquent\Collection;

class EloquentRoomRepository implements RoomRepositoryInterface
{
    public function __construct(protected Room $model) {}

    public function findById(int $id): ?Room
    {
        return $this->model->with('building')->find($id);
    }

    public function getAllRooms(): Collection
    {
        return $this->model->with('building')->get();
    }

    public function getAvailableRooms(): Collection
    {
        return $this->model->where('status', 'Tersedia')
            ->where('is_active', true)
            ->with('building')
            ->get();
    }

    public function create(array $data): Room
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): Room
    {
        $room = $this->model->findOrFail($id);
        $room->update($data);
        return $room;
    }

    public function delete(int $id): bool
    {
        $room = $this->model->findOrFail($id);
        return $room->delete();
    }
}