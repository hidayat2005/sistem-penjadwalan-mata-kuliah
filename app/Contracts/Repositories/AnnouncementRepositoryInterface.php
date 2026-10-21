<?php

declare(strict_types=1);

namespace App\Contracts\Repositories;

use App\Models\Announcement;
use Illuminate\Database\Eloquent\Collection;

interface AnnouncementRepositoryInterface
{
    public function findById(int $id): ?Announcement;
    public function getPublished(int $limit = 10): Collection;
    public function getAll(): Collection;
    public function create(array $data): Announcement;
    public function update(int $id, array $data): Announcement;
    public function delete(int $id): bool;
}