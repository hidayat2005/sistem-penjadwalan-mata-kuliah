<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Faculty;
use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudyProgramFactory extends Factory
{
    protected $model = StudyProgram::class;

    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'faculty_id' => Faculty::factory(),
            'code' => strtoupper(fake()->unique()->bothify('P###??')),
            'name' => ucfirst($name),
            'degree' => fake()->randomElement(['S1', 'S2', 'S3']),
            'description' => fake()->sentence(),
            'is_active' => true,
        ];
    }
}