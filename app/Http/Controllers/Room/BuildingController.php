<?php

declare(strict_types=1);

namespace App\Http\Controllers\Room;

use App\Contracts\Services\BuildingServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Building\StoreBuildingRequest;
use App\Http\Requests\Building\UpdateBuildingRequest;

class BuildingController extends Controller
{
    public function __construct(
        protected BuildingServiceInterface $buildingService,
    ) {}

    public function index()
    {
        $buildings = $this->buildingService->getAllBuildings();
        return view('building.index', compact('buildings'));
    }

    public function create()
    {
        return view('building.create');
    }

    public function store(StoreBuildingRequest $request)
    {
        $this->buildingService->create($request->validated());
        return redirect()->route('buildings.index')
            ->with('success', 'Gedung berhasil ditambahkan');
    }

    public function edit(int $id)
    {
        $building = $this->buildingService->findById($id);
        abort_if(!$building, 404);
        return view('building.edit', compact('building'));
    }

    public function update(UpdateBuildingRequest $request, int $id)
    {
        $this->buildingService->update($id, $request->validated());
        return redirect()->route('buildings.index')
            ->with('success', 'Gedung berhasil diperbarui');
    }

    public function destroy(int $id)
    {
        $this->buildingService->delete($id);
        return redirect()->route('buildings.index')
            ->with('success', 'Gedung berhasil dihapus');
    }
}