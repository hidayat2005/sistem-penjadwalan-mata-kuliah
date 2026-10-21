<?php

declare(strict_types=1);

namespace App\Http\Controllers\Room;

use App\Contracts\Services\BuildingServiceInterface;
use App\Contracts\Services\RoomServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Room\StoreRoomRequest;
use App\Http\Requests\Room\UpdateRoomRequest;

class RoomController extends Controller
{
    public function __construct(
        protected RoomServiceInterface $roomService,
        protected BuildingServiceInterface $buildingService,
    ) {}

    public function index()
    {
        $rooms = $this->roomService->getAllRooms();
        return view('room.index', compact('rooms'));
    }

    public function create()
    {
        $buildings = $this->buildingService->getAllBuildings();
        return view('room.create', compact('buildings'));
    }

    public function store(StoreRoomRequest $request)
    {
        $this->roomService->create($request->validated());
        return redirect()->route('rooms.index')
            ->with('success', 'Ruangan berhasil ditambahkan');
    }

    public function edit(int $id)
    {
        $room = $this->roomService->findById($id);
        $buildings = $this->buildingService->getAllBuildings();
        abort_if(!$room, 404);
        return view('room.edit', compact('room', 'buildings'));
    }

    public function update(UpdateRoomRequest $request, int $id)
    {
        $this->roomService->update($id, $request->validated());
        return redirect()->route('rooms.index')
            ->with('success', 'Ruangan berhasil diperbarui');
    }

    public function destroy(int $id)
    {
        $this->roomService->delete($id);
        return redirect()->route('rooms.index')
            ->with('success', 'Ruangan berhasil dihapus');
    }
}