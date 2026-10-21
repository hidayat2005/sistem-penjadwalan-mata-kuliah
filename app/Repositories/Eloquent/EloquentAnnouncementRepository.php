<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Contracts\Repositories\AnnouncementRepositoryInterface;
use App\Models\Announcement;
use Illuminate\Database\Eloquent\Collection;

class EloquentAnnouncementRepository implements AnnouncementRepositoryInterface
{
    public function __construct(protected Announcement $model) {}

    public function findById(int $id): ?Announcement
    {
        return $this->model->with('creator')->find($id);
    }

    public function getPublished(int $limit = 10): Collection
    {
        return $this->model->where('status', 'Published')
            ->with('creator')
            ->latest('published_at')
            ->take($limit)
            ->get();
    }

    public function getAll(): Collection
    {
        return $this->model->with('creator')->get();
    }

    public function create(array $data): Announcement
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): Announcement
    {
        $announcement = $this->model->findOrFail($id);
        $announcement->update($data);
        return $announcement;
    }

    public function delete(int $id): bool
    {
        $announcement = $this->model->findOrFail($id);
        return $announcement->delete();
    }
}