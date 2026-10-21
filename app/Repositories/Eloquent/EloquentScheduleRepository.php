<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Contracts\Repositories\ScheduleRepositoryInterface;
use App\Models\Schedule;
use Illuminate\Database\Eloquent\Collection;

class EloquentScheduleRepository implements ScheduleRepositoryInterface
{
    public function __construct(protected Schedule $model) {}

    public function findById(int $id): ?Schedule
    {
        return $this->model->with(['course', 'lecturer', 'room', 'semester'])->find($id);
    }

    public function findBySemester(int $semesterId): Collection
    {
        return $this->model->where('semester_id', $semesterId)
            ->with(['course', 'lecturer', 'room'])
            ->get();
    }

    public function findByLecturer(int $lecturerId): Collection
    {
        return $this->model->where('lecturer_id', $lecturerId)
            ->with(['course', 'room', 'semester'])
            ->get();
    }

    public function findByRoom(int $roomId): Collection
    {
        return $this->model->where('room_id', $roomId)
            ->with(['course', 'lecturer', 'semester'])
            ->get();
    }

    public function findByStudent(int $studentId): Collection
    {
        return $this->model->whereHas('students', fn($q) => $q->where('students.id', $studentId))
            ->with(['course', 'lecturer', 'room'])
            ->get();
    }

    public function checkConflict(array $data, ?int $excludeId = null): ?Schedule
    {
        $query = $this->model
            ->where('day', $data['day'])
            ->where(function ($q) use ($data) {
                $q->where('room_id', $data['room_id'])
                  ->orWhere('lecturer_id', $data['lecturer_id']);
            })
            ->where(function ($q) use ($data) {
                $q->whereBetween('start_time', [$data['start_time'], $data['end_time']])
                    ->orWhereBetween('end_time', [$data['start_time'], $data['end_time']])
                    ->orWhere(function ($q2) use ($data) {
                        $q2->where('start_time', '<=', $data['start_time'])
                            ->where('end_time', '>=', $data['end_time']);
                    });
            });

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->first();
    }

    public function create(array $data): Schedule
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): Schedule
    {
        $schedule = $this->model->findOrFail($id);
        $schedule->update($data);
        return $schedule;
    }

    public function delete(int $id): bool
    {
        $schedule = $this->model->findOrFail($id);
        return $schedule->delete();
    }

    public function getAllSchedules(): Collection
    {
        return $this->model->with(['course', 'lecturer', 'room', 'semester'])->get();
    }
}