<?php

declare(strict_types=1);

namespace App\Contracts\Repositories;

use App\Models\Schedule;
use Illuminate\Database\Eloquent\Collection;

interface ScheduleRepositoryInterface
{
    public function findById(int $id): ?Schedule;
    public function findBySemester(int $semesterId): Collection;
    public function findByLecturer(int $lecturerId): Collection;
    public function findByRoom(int $roomId): Collection;
    public function findByStudent(int $studentId): Collection;
    public function checkConflict(array $data, ?int $excludeId = null): ?Schedule;
    public function create(array $data): Schedule;
    public function update(int $id, array $data): Schedule;
    public function delete(int $id): bool;
    public function getAllSchedules(): Collection;
}