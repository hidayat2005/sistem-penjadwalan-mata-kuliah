<?php

declare(strict_types=1);

namespace App\Services\Notification;

use App\Contracts\Repositories\NotificationRepositoryInterface;
use App\Contracts\Services\NotificationServiceInterface;
use App\Models\Notification;
use Illuminate\Database\Eloquent\Collection;

class NotificationService implements NotificationServiceInterface
{
    public function __construct(protected NotificationRepositoryInterface $repository) {}

    public function getUserNotifications(int $userId): Collection
    {
        return $this->repository->findByUser($userId);
    }

    public function getUnreadCount(int $userId): int
    {
        return $this->repository->getUnread($userId)->count();
    }

    public function markAsRead(int $userId, int $id): bool
    {
        return $this->repository->markAsRead($userId, $id);
    }

    public function markAllAsRead(int $userId): int
    {
        return $this->repository->markAllAsRead($userId);
    }

    public function create(array $data): Notification
    {
        return $this->repository->create($data);
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }
}