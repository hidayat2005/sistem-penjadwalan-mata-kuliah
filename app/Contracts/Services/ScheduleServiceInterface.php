<?php

declare(strict_types=1);

namespace App\Contracts\Services;

use App\Models\Schedule;
use Illuminate\Database\Eloquent\Collection;

interface ScheduleServiceInterface
{
    public function getAllSchedules(): Collection;
    public function findBySemester(int $semesterId): Collection;
    public function findByLecturer(int $lecturerId): Collection;
    public function findById(int $id): ?Schedule;
    public function getTodaySchedule(): Collection;
    public function create(array $data): Schedule;
    public function update(int $id, array $data): Schedule;
    public function delete(int $id): bool;
    public function checkConflict(array $data, ?int $excludeId = null): ?Schedule;
}