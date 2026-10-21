<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Faculty;
use App\Models\Student;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudentFactory extends Factory
{
    protected $model = Student::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'nim' => fake()->unique()->numerify('##########'),
            'name' => fake()->name(),
            'faculty_id' => Faculty::factory(),
            'study_program_id' => StudyProgram::factory(),
            'semester' => fake()->numberBetween(1, 8),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->numerify('08##########'),
            'address' => fake()->address(),
            'is_active' => true,
        ];
    }
}