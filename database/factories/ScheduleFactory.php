<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Course;
use App\Models\Lecturer;
use App\Models\Room;
use App\Models\Schedule;
use App\Models\Semester;
use Illuminate\Database\Eloquent\Factories\Factory;

class ScheduleFactory extends Factory
{
    protected $model = Schedule::class;

    public function definition(): array
    {
        $startTime = fake()->randomElement(['08:00', '09:00', '10:00', '13:00', '14:00']);
        $endTime = match ($startTime) {
            '08:00' => '10:00',
            '09:00' => '11:00',
            '10:00' => '12:00',
            '13:00' => '15:00',
            '14:00' => '16:00',
            default => '12:00',
        };

        return [
            'course_id' => Course::factory(),
            'lecturer_id' => Lecturer::factory(),
            'room_id' => Room::factory(),
            'semester_id' => Semester::factory(),
            'day' => fake()->randomElement(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu']),
            'start_time' => $startTime,
            'end_time' => $endTime,
            'class_name' => fake()->randomElement(['A', 'B', 'C']),
            'status' => 'Aktif',
            'notes' => null,
        ];
    }
}