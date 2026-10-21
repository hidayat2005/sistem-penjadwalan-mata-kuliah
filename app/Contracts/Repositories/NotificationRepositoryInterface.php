<?php

declare(strict_types=1);

namespace App\Contracts\Repositories;

use App\Models\Notification;
use Illuminate\Database\Eloquent\Collection;

interface NotificationRepositoryInterface
{
    public function findById(int $id): ?Notification;
    public function findByUser(int $userId): Collection;
    public function getUnread(int $userId): Collection;
    public function markAsRead(int $userId, int $id): bool;
    public function markAllAsRead(int $userId): int;
    public function create(array $data): Notification;
    public function delete(int $id): bool;
}