<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Course;
use App\Models\ExamSchedule;
use App\Models\Lecturer;
use App\Models\Room;
use App\Models\Semester;
use Illuminate\Database\Eloquent\Factories\Factory;

class ExamScheduleFactory extends Factory
{
    protected $model = ExamSchedule::class;

    public function definition(): array
    {
        return [
            'course_id' => Course::factory(),
            'lecturer_id' => Lecturer::factory(),
            'room_id' => Room::factory(),
            'semester_id' => Semester::factory(),
            'exam_type' => fake()->randomElement(['UTS', 'UAS']),
            'period' => fake()->randomElement(['Ganjil', 'Genap']),
            'date' => fake()->date(),
            'start_time' => '08:00',
            'end_time' => '10:00',
            'class_name' => fake()->randomElement(['A', 'B']),
            'participants' => fake()->numberBetween(20, 60),
            'status' => 'Terjadwal',
        ];
    }
}