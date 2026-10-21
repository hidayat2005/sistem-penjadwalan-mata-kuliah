<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Contracts\Repositories\NotificationRepositoryInterface;
use App\Models\Notification;
use Illuminate\Database\Eloquent\Collection;

class EloquentNotificationRepository implements NotificationRepositoryInterface
{
    public function __construct(protected Notification $model) {}

    public function findById(int $id): ?Notification
    {
        return $this->model->find($id);
    }

    public function findByUser(int $userId): Collection
    {
        return $this->model->where('user_id', $userId)->latest()->get();
    }

    public function getUnread(int $userId): Collection
    {
        return $this->model->where('user_id', $userId)
            ->whereNull('read_at')
            ->latest()
            ->get();
    }

    public function markAsRead(int $userId, int $id): bool
    {
        $notification = $this->model->where('user_id', $userId)->find($id);
        if (!$notification) {
            return false;
        }
        $notification->update(['read_at' => now()]);
        return true;
    }

    public function markAllAsRead(int $userId): int
    {
        return $this->model->where('user_id', $userId)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }

    public function create(array $data): Notification
    {
        return $this->model->create($data);
    }

    public function delete(int $id): bool
    {
        $notification = $this->model->find($id);
        if (!$notification) {
            return false;
        }
        return $notification->delete();
    }
}