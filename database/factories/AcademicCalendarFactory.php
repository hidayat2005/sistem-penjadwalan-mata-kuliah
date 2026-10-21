<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\AcademicCalendar;
use App\Models\AcademicYear;
use Illuminate\Database\Eloquent\Factories\Factory;

class AcademicCalendarFactory extends Factory
{
    protected $model = AcademicCalendar::class;

    public function definition(): array
    {
        return [
            'academic_year_id' => AcademicYear::factory(),
            'name' => fake()->sentence(3),
            'type' => fake()->randomElement(['Awal Semester', 'Akhir Semester', 'UTS', 'UAS', 'Wisuda', 'Libur', 'Umum', 'Registrasi']),
            'start_date' => fake()->date(),
            'end_date' => fake()->date(),
            'description' => fake()->sentence(),
        ];
    }
}