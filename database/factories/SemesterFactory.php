<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\AcademicYear;
use App\Models\Semester;
use Illuminate\Database\Eloquent\Factories\Factory;

class SemesterFactory extends Factory
{
    protected $model = Semester::class;

    public function definition(): array
    {
        $number = fake()->randomElement([1, 2]);
        $name = $number === 1 ? 'Ganjil' : 'Genap';

        return [
            'academic_year_id' => AcademicYear::factory(),
            'name' => $name,
            'number' => $number,
            'start_date' => fake()->date(),
            'end_date' => fake()->date(),
            'is_active' => false,
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => true,
        ]);
    }
}