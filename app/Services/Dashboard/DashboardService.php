<?php

declare(strict_types=1);

namespace App\Services\Dashboard;

use App\Contracts\Services\DashboardServiceInterface;
use App\Models\Announcement;
use App\Models\AuditLog;
use App\Models\Building;
use App\Models\Course;
use App\Models\Faculty;
use App\Models\Lecturer;
use App\Models\Room;
use App\Models\Schedule;
use App\Models\Semester;
use App\Models\Student;
use App\Models\AcademicYear;
use Illuminate\Support\Facades\DB;

class DashboardService implements DashboardServiceInterface
{
    public function getStatistics(): array
    {
        $totalCourses = Course::where('status', 'Aktif')->count();
        $totalLecturers = Lecturer::where('is_active', true)->count();
        $totalStudents = Student::where('is_active', true)->count();
        $totalRooms = Room::where('is_active', true)->count();

        $previousStudentCount = Student::where('is_active', true)
            ->where('created_at', '<', now()->subMonths(6))
            ->count();
        $growthPct = $previousStudentCount > 0
            ? round(($totalStudents - $previousStudentCount) / $previousStudentCount * 100, 1)
            : 0;

        return [
            'total_courses' => $totalCourses,
            'total_lecturers' => $totalLecturers,
            'total_students' => $totalStudents,
            'total_rooms' => $totalRooms,
            'rooms_in_maintenance' => Room::where('status', 'Maintenance')->count(),
            'student_growth' => $growthPct,
        ];
    }

    public function getActiveSemesterInfo(): array
    {
        $semester = Semester::where('is_active', true)
            ->with('academicYear')
            ->first();

        if (!$semester) {
            return [
                'label' => now()->translatedFormat('Y'),
                'name' => now()->month >= 7 ? 'Ganjil' : 'Genap',
                'week' => 1,
                'total_weeks' => 16,
                'progress_pct' => 6.25,
                'start_date' => now(),
                'end_date' => now()->addMonths(6),
                'is_available' => false,
            ];
        }

        $start = $semester->start_date;
        $end = $semester->end_date;
        $totalWeeks = max(1, ceil($start->diffInDays($end) / 7));
        $elapsedWeeks = max(0, min($totalWeeks, ceil($start->diffInDays(now()) / 7)));
        $week = min($elapsedWeeks + 1, $totalWeeks);
        $progress = $totalWeeks > 0 ? round($week / $totalWeeks * 100, 1) : 0;

        $semesterName = $semester->name;
        if ($semester->number == 1) $semesterName = 'Ganjil';
        elseif ($semester->number == 2) $semesterName = 'Genap';
        $yearLabel = $semester->academicYear?->name
            ?? $semester->start_date->format('Y') . '/' . $semester->end_date->format('Y');

        return [
            'label' => $semesterName . ' ' . $yearLabel,
            'name' => $semesterName,
            'year' => $yearLabel,
            'week' => $week,
            'total_weeks' => $totalWeeks,
            'progress_pct' => $progress,
            'start_date' => $start,
            'end_date' => $end,
            'is_available' => true,
        ];
    }

    public function getRoomStatusSummary(): array
    {
        return [
            'empty' => Room::where('status', 'Tersedia')->count(),
            'occupied' => Room::where('status', 'Dipakai')->count(),
            'maintenance' => Room::where('status', 'Maintenance')->count(),
        ];
    }

    public function getTodaySchedule(int $userId = null): array
    {
        $day = now()->locale('id')->dayName;
        $dayMap = [
            'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu',
        ];

        $dayName = $dayMap[now()->format('l')] ?? 'Senin';

        $schedules = Schedule::where('day', $dayName)
            ->whereHas('semester', fn($q) => $q->where('is_active', true))
            ->with(['course', 'lecturer', 'room'])
            ->get()
            ->map(fn($s) => [
                'id' => $s->id,
                'course_name' => $s->course?->name,
                'lecturer_name' => $s->lecturer?->name,
                'room_name' => $s->room?->name,
                'time' => $s->start_time->format('H:i') . ' - ' . $s->end_time->format('H:i'),
                'status' => $this->getScheduleStatus($s->start_time->format('H:i'), $s->end_time->format('H:i')),
            ])
            ->take(3)
            ->toArray();

        return $schedules;
    }

    public function getAcademicActivities(): array
    {
        return [
            ['time' => '08:00', 'title' => 'Perkuliahan dimulai - Sesi Pagi', 'description' => '12 ruangan aktif'],
            ['time' => '12:00', 'title' => 'Istirahat & Sholat Dzuhur', 'description' => ''],
            ['time' => '13:00', 'title' => 'Perkuliahan Sesi Siang Dimulai', 'description' => '8 ruangan aktif'],
        ];
    }

    public function getWeeklyRoomUsage(): array
    {
        $totalRooms = Room::where('is_active', true)->count();
        $days = [
            'Sen' => 'Senin', 'Sel' => 'Selasa', 'Rab' => 'Rabu',
            'Kam' => 'Kamis', 'Jum' => 'Jumat', 'Sab' => 'Sabtu',
        ];
        $usage = [];

        foreach ($days as $short => $full) {
            $totalSchedules = Schedule::where('day', $full)->count();
            $usage[] = [
                'day' => $short,
                'percentage' => $totalRooms > 0 ? min(round($totalSchedules / $totalRooms * 100), 100) : 0,
            ];
        }

        return $usage;
    }

    public function getLatestAnnouncements(int $limit = 3): array
    {
        return Announcement::where('status', 'Published')
            ->with('creator')
            ->latest('published_at')
            ->take($limit)
            ->get()
            ->map(fn($a) => [
                'id' => $a->id,
                'title' => $a->title,
                'category' => $a->category,
                'priority' => $a->priority,
                'date' => $a->published_at?->format('d M Y') ?? $a->created_at->format('d M Y'),
                'time_ago' => $a->published_at?->diffForHumans() ?? $a->created_at->diffForHumans(),
                'excerpt' => str()->limit($a->content, 80),
            ])
            ->toArray();
    }

    public function getRecentActivity(int $limit = 3): array
    {
        $logs = AuditLog::with('user')
            ->latest()
            ->take($limit)
            ->get()
            ->map(function ($log) {
                $name = $log->new_values['name'] ?? '';
                $action = $log->action . ' ' . $log->entity_type;
                if ($name) {
                    $action .= ': ' . $name;
                }
                $user = $log->user;
                return [
                    'user' => $user?->name ?? 'Sistem',
                    'action' => $action,
                    'time' => $log->created_at->diffForHumans(),
                    'avatar' => $user?->profile_photo_url,
                    'initials' => $user ? strtoupper(substr(trim($user->name), 0, 1)) : 'S',
                ];
            })
            ->toArray();

        if (empty($logs)) {
            $logs = [
                ['user' => 'Admin Akademik', 'action' => 'menambahkan jadwal', 'time' => '2 jam yang lalu', 'initials' => 'A'],
                ['user' => 'Sistem', 'action' => 'mendeteksi bentrok jadwal', 'time' => '5 jam yang lalu', 'initials' => 'S'],
                ['user' => 'Dr. Andi', 'action' => 'mengubah ruangan', 'time' => 'Kemarin, 14:30', 'initials' => 'D'],
            ];
        }

        return $logs;
    }

    public function getSemesterStatistics(): array
    {
        $sksDistribution = [];
        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];

        foreach ($days as $day) {
            $totalCredit = Schedule::where('day', $day)
                ->join('courses', 'schedules.course_id', '=', 'courses.id')
                ->sum('courses.credit');

            $sksDistribution[] = [
                'day' => substr($day, 0, 3),
                'total_sks' => $totalCredit,
                'percentage' => min($totalCredit * 20, 100),
            ];
        }

        // Teaching load per faculty (real data)
        $totalSchedules = Schedule::count();
        $teachingLoad = Faculty::withCount('studyPrograms')
            ->get()
            ->map(function ($faculty) use ($totalSchedules) {
                $count = Schedule::whereHas('course.studyProgram', fn($q) => $q->where('faculty_id', $faculty->id))->count();
                return [
                    'faculty' => $faculty->code,
                    'percentage' => $totalSchedules > 0 ? round($count / $totalSchedules * 100) : 0,
                ];
            })
            ->filter(fn($item) => $item['percentage'] > 0)
            ->values()
            ->toArray();

        // Building usage (real data)
        $buildingUsage = Building::all()
            ->map(function ($building) {
                $roomCount = $building->rooms()->count();
                $usedCount = $building->rooms()->where('status', 'Dipakai')->count();
                return [
                    'building' => $building->name,
                    'percentage' => $roomCount > 0 ? round($usedCount / $roomCount * 100) : 0,
                ];
            })
            ->toArray();

        return [
            'sks_distribution' => $sksDistribution,
            'teaching_load' => $teachingLoad,
            'building_usage' => $buildingUsage,
        ];
    }

    public function getMiniCalendar(): array
    {
        $now = now();
        $month = $now->month;
        $year = $now->year;
        $daysInMonth = $now->daysInMonth;

        return [
            'month' => $now->translatedFormat('F Y'),
            'current_day' => $now->day,
            'days_in_month' => $daysInMonth,
            'start_day_of_week' => now()->startOfMonth()->dayOfWeek,
        ];
    }

    public function getRoomPulses(): array
    {
        $dayMap = [
            'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu',
        ];
        $dayName = $dayMap[now()->format('l')] ?? 'Senin';

        $schedules = Schedule::where('day', $dayName)
            ->whereHas('semester', fn($q) => $q->where('is_active', true))
            ->with(['room', 'course', 'lecturer'])
            ->orderBy('start_time')
            ->get()
            ->groupBy('room_id');

        $nowHour = now()->format('H') + now()->format('i') / 60;
        $dayStart = 7;
        $dayEnd = 21;

        $pulses = [];
        foreach ($schedules as $roomId => $roomSchedules) {
            $room = $roomSchedules->first()->room;
            if (!$room) continue;

            $blocks = [];
            foreach ($roomSchedules as $schedule) {
                $start = (int) $schedule->start_time->format('H') + (int) $schedule->start_time->format('i') / 60;
                $end = (int) $schedule->end_time->format('H') + (int) $schedule->end_time->format('i') / 60;
                $blocks[] = [
                    'start' => max($start, $dayStart),
                    'end' => min($end, $dayEnd),
                    'type' => 'busy',
                    'course' => $schedule->course?->name,
                    'lecturer' => $schedule->lecturer?->name,
                ];
            }

            $pulses[] = [
                'name' => $room->name,
                'blocks' => $blocks,
            ];
        }

        // Add empty rooms
        $emptyRooms = Room::where('status', 'Tersedia')
            ->whereNotIn('id', $schedules->keys())
            ->get(['id', 'name'])
            ->map(fn($r) => ['name' => $r->name, 'blocks' => []])
            ->toArray();

        return [
            'pulses' => array_merge($pulses, $emptyRooms),
            'day_start' => $dayStart,
            'day_end' => $dayEnd,
            'now_hour' => $nowHour,
        ];
    }

    private function getScheduleStatus($startTime, $endTime): string
    {
        $now = now()->format('H:i');

        if ($now >= $startTime && $now <= $endTime) {
            return 'Berlangsung';
        }

        if ($now < $startTime) {
            return 'Akan Datang';
        }

        return 'Selesai';
    }
}