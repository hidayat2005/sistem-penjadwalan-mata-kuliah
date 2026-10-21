<?php

declare(strict_types=1);

namespace App\Services\Announcement;

use App\Contracts\Repositories\AnnouncementRepositoryInterface;
use App\Contracts\Services\AnnouncementServiceInterface;
use App\Models\Announcement;
use Illuminate\Database\Eloquent\Collection;

class AnnouncementService implements AnnouncementServiceInterface
{
    public function __construct(protected AnnouncementRepositoryInterface $repository) {}

    public function getAll(): Collection
    {
        return $this->repository->getAll();
    }

    public function getPublished(int $limit = 10): Collection
    {
        return $this->repository->getPublished($limit);
    }

    public function findById(int $id): ?Announcement
    {
        return $this->repository->findById($id);
    }

    public function create(array $data): Announcement
    {
        return $this->repository->create($data);
    }

    public function update(int $id, array $data): Announcement
    {
        return $this->repository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }
}