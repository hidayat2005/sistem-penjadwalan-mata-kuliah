<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Contracts\Repositories\StudyProgramRepositoryInterface;
use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Collection;

class EloquentStudyProgramRepository implements StudyProgramRepositoryInterface
{
    public function __construct(
        protected StudyProgram $model,
    ) {}

    public function findById(int $id): ?StudyProgram
    {
        return $this->model->with('faculty')->find($id);
    }

    public function findByCode(string $code): ?StudyProgram
    {
        return $this->model->where('code', $code)->first();
    }

    public function create(array $data): StudyProgram
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): StudyProgram
    {
        $studyProgram = $this->model->findOrFail($id);
        $studyProgram->update($data);
        return $studyProgram;
    }

    public function delete(int $id): bool
    {
        $studyProgram = $this->model->findOrFail($id);
        return $studyProgram->delete();
    }

    public function getActiveStudyPrograms(): Collection
    {
        return $this->model->where('is_active', true)->with('faculty')->get();
    }

    public function getByFaculty(int $facultyId): Collection
    {
        return $this->model->where('faculty_id', $facultyId)->get();
    }
}