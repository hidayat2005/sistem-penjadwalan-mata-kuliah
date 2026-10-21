<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Building;
use App\Models\Room;
use Illuminate\Database\Eloquent\Factories\Factory;

class RoomFactory extends Factory
{
    protected $model = Room::class;

    public function definition(): array
    {
        $number = fake()->unique()->numberBetween(1, 9999);

        return [
            'building_id' => Building::factory(),
            'name' => "R. {$number}",
            'code' => "R{$number}",
            'floor' => fake()->numberBetween(1, 5),
            'capacity' => fake()->numberBetween(20, 50),
            'type' => fake()->randomElement(['Kelas', 'Laboratorium', 'Auditorium']),
            'facilities' => ['AC', 'Proyektor'],
            'status' => 'Tersedia',
            'is_active' => true,
        ];
    }
}