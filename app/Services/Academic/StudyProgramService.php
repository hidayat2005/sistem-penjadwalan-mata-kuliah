<?php

declare(strict_types=1);

namespace App\Services\Academic;

use App\Contracts\Repositories\StudyProgramRepositoryInterface;
use App\Contracts\Services\StudyProgramServiceInterface;
use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Collection;

class StudyProgramService implements StudyProgramServiceInterface
{
    public function __construct(
        protected StudyProgramRepositoryInterface $studyProgramRepository,
    ) {}

    public function getAllStudyPrograms(): Collection
    {
        return $this->studyProgramRepository->getActiveStudyPrograms();
    }

    public function getByFaculty(int $facultyId): Collection
    {
        return $this->studyProgramRepository->getByFaculty($facultyId);
    }

    public function findById(int $id): ?StudyProgram
    {
        return $this->studyProgramRepository->findById($id);
    }

    public function create(array $data): StudyProgram
    {
        return $this->studyProgramRepository->create($data);
    }

    public function update(int $id, array $data): StudyProgram
    {
        return $this->studyProgramRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->studyProgramRepository->delete($id);
    }
}