<?php

declare(strict_types=1);

namespace App\Services\Academic;

use App\Contracts\Repositories\ScheduleRepositoryInterface;
use App\Contracts\Services\ScheduleServiceInterface;
use App\Models\Schedule;
use Illuminate\Database\Eloquent\Collection;

class ScheduleService implements ScheduleServiceInterface
{
    public function __construct(protected ScheduleRepositoryInterface $scheduleRepository) {}

    public function getAllSchedules(): Collection
    {
        return $this->scheduleRepository->getAllSchedules();
    }

    public function findBySemester(int $semesterId): Collection
    {
        return $this->scheduleRepository->findBySemester($semesterId);
    }

    public function findByLecturer(int $lecturerId): Collection
    {
        return $this->scheduleRepository->findByLecturer($lecturerId);
    }

    public function findById(int $id): ?Schedule
    {
        return $this->scheduleRepository->findById($id);
    }

    public function getTodaySchedule(): Collection
    {
        $dayMap = ['Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu',
                   'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'];
        $dayName = $dayMap[now()->format('l')] ?? 'Senin';

        return \App\Models\Schedule::where('day', $dayName)
            ->whereHas('semester', fn($q) => $q->where('is_active', true))
            ->with(['course', 'lecturer', 'room'])
            ->get();
    }

    public function create(array $data): Schedule
    {
        return $this->scheduleRepository->create($data);
    }

    public function update(int $id, array $data): Schedule
    {
        return $this->scheduleRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->scheduleRepository->delete($id);
    }

    public function checkConflict(array $data, ?int $excludeId = null): ?Schedule
    {
        return $this->scheduleRepository->checkConflict($data, $excludeId);
    }
}