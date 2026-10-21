<?php

declare(strict_types=1);

namespace App\Contracts\Services;

use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Collection;

interface StudyProgramServiceInterface
{
    public function getAllStudyPrograms(): Collection;
    public function getByFaculty(int $facultyId): Collection;
    public function findById(int $id): ?StudyProgram;
    public function create(array $data): StudyProgram;
    public function update(int $id, array $data): StudyProgram;
    public function delete(int $id): bool;
}