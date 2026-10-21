<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AnnouncementFactory extends Factory
{
    protected $model = Announcement::class;

    public function definition(): array
    {
        return [
            'title' => fake()->sentence(5),
            'content' => fake()->paragraph(3),
            'category' => fake()->randomElement(['Perubahan Jadwal', 'Perubahan Ruangan', 'Libur', 'Agenda', 'Akademik']),
            'priority' => fake()->randomElement(['Normal', 'Penting', 'Mendesak']),
            'target_audience' => ['mahasiswa', 'dosen'],
            'status' => 'Published',
            'published_at' => fake()->dateTime(),
            'created_by' => User::factory(),
        ];
    }
}