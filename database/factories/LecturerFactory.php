<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Faculty;
use App\Models\Lecturer;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class LecturerFactory extends Factory
{
    protected $model = Lecturer::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'nidn' => fake()->unique()->numerify('##########'),
            'name' => fake()->name(),
            'faculty_id' => Faculty::factory(),
            'study_program_id' => StudyProgram::factory(),
            'position' => fake()->randomElement(['Lektor', 'Lektor Kepala', 'Profesor', 'Asisten Ahli']),
            'education' => fake()->randomElement(['S2', 'S3']),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->numerify('08##########'),
            'address' => fake()->address(),
            'is_active' => true,
        ];
    }
}