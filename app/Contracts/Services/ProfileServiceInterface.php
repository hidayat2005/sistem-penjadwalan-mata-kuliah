<?php

declare(strict_types=1);

namespace App\Contracts\Services;

use App\Models\User;

interface ProfileServiceInterface
{
    public function findById(int $id): ?User;
    public function update(int $id, array $data): User;
    public function changePassword(int $id, string $currentPassword, string $newPassword): bool;
}