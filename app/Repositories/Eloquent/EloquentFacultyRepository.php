<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Contracts\Repositories\FacultyRepositoryInterface;
use App\Models\Faculty;
use Illuminate\Database\Eloquent\Collection;

class EloquentFacultyRepository implements FacultyRepositoryInterface
{
    public function __construct(
        protected Faculty $model,
    ) {}

    public function findById(int $id): ?Faculty
    {
        return $this->model->find($id);
    }

    public function findByCode(string $code): ?Faculty
    {
        return $this->model->where('code', $code)->first();
    }

    public function create(array $data): Faculty
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): Faculty
    {
        $faculty = $this->model->findOrFail($id);
        $faculty->update($data);
        return $faculty;
    }

    public function delete(int $id): bool
    {
        $faculty = $this->model->findOrFail($id);
        return $faculty->delete();
    }

    public function getActiveFaculties(): Collection
    {
        return $this->model->where('is_active', true)->get();
    }

    public function getAllFaculties(): Collection
    {
        return $this->model->all();
    }
}