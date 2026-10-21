<?php

declare(strict_types=1);

namespace App\Contracts\Services;

use App\Models\Notification;
use Illuminate\Database\Eloquent\Collection;

interface NotificationServiceInterface
{
    public function getUserNotifications(int $userId): Collection;
    public function getUnreadCount(int $userId): int;
    public function markAsRead(int $userId, int $id): bool;
    public function markAllAsRead(int $userId): int;
    public function create(array $data): Notification;
    public function delete(int $id): bool;
}