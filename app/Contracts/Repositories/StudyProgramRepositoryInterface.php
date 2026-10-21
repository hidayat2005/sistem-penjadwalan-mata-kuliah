<?php

declare(strict_types=1);

namespace App\Contracts\Repositories;

use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Collection;

interface StudyProgramRepositoryInterface
{
    public function findById(int $id): ?StudyProgram;
    public function findByCode(string $code): ?StudyProgram;
    public function create(array $data): StudyProgram;
    public function update(int $id, array $data): StudyProgram;
    public function delete(int $id): bool;
    public function getActiveStudyPrograms(): Collection;
    public function getByFaculty(int $facultyId): Collection;
}