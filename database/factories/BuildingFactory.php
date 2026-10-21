<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Building;
use Illuminate\Database\Eloquent\Factories\Factory;

class BuildingFactory extends Factory
{
    protected $model = Building::class;

    public function definition(): array
    {
        $number = fake()->unique()->numberBetween(1, 9999);

        return [
            'name' => 'Gedung ' . fake()->unique()->bothify('##??'),
            'code' => "GD{$number}",
            'address' => fake()->address(),
            'floors' => fake()->numberBetween(1, 5),
            'is_active' => true,
        ];
    }
}