<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Course;
use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CourseFactory extends Factory
{
    protected $model = Course::class;

    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);

        return [
            'code' => strtoupper(Str::random(6)),
            'name' => ucfirst($name),
            'study_program_id' => StudyProgram::factory(),
            'semester_number' => fake()->numberBetween(1, 8),
            'credit' => fake()->numberBetween(1, 6),
            'description' => fake()->sentence(),
            'status' => 'Aktif',
        ];
    }
}