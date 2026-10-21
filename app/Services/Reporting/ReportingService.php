<?php

declare(strict_types=1);

namespace App\Services\Reporting;

use App\Contracts\Services\ReportingServiceInterface;
use App\Models\Course;
use App\Models\Lecturer;
use App\Models\Room;
use App\Models\Schedule;
use App\Models\Student;
use Illuminate\Support\Facades\DB;

class ReportingService implements ReportingServiceInterface
{
    public function getStatistics(): array
    {
        return [
            'total_lecturers' => Lecturer::where('is_active', true)->count(),
            'total_students' => Student::where('is_active', true)->count(),
            'total_courses' => Course::where('status', 'Aktif')->count(),
            'total_schedules' => Schedule::where('status', 'Aktif')->count(),
        ];
    }

    public function getScheduleStatistics(): array
    {
        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $statistics = [];

        foreach ($days as $day) {
            $count = Schedule::where('day', $day)->count();
            $statistics[] = [
                'day' => $day,
                'count' => $count,
                'percentage' => $count > 0 ? round($count / max(Schedule::count(), 1) * 100) : 0,
            ];
        }

        return $statistics;
    }

    public function getRoomUsageStatistics(): array
    {
        $totalRooms = Room::where('is_active', true)->count();

        return [
            'total_rooms' => $totalRooms,
            'available' => Room::where('status', 'Tersedia')->count(),
            'in_use' => Room::where('status', 'Dipakai')->count(),
            'maintenance' => Room::where('status', 'Maintenance')->count(),
            'available_percentage' => $totalRooms > 0 ? round(Room::where('status', 'Tersedia')->count() / $totalRooms * 100) : 0,
        ];
    }

    public function getTeachingLoadStatistics(): array
    {
        $totalCourses = Course::count();
        $totalSchedules = Schedule::count();

        return [
            'total_courses' => $totalCourses,
            'total_schedules' => $totalSchedules,
            'total_lecturers' => Lecturer::distinct('id')->count(),
            'total_students' => Student::where('is_active', true)->count(),
        ];
    }
}