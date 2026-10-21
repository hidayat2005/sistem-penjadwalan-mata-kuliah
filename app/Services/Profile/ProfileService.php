<?php

declare(strict_types=1);

namespace App\Services\Profile;

use App\Contracts\Services\ProfileServiceInterface;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ProfileService implements ProfileServiceInterface
{
    public function findById(int $id): ?User
    {
        return User::with('role')->find($id);
    }

    public function update(int $id, array $data): User
    {
        $user = User::findOrFail($id);
        $user->update($data);
        return $user;
    }

    public function changePassword(int $id, string $currentPassword, string $newPassword): bool
    {
        $user = User::findOrFail($id);

        if (!Hash::check($currentPassword, $user->password)) {
            return false;
        }

        $user->update(['password' => Hash::make($newPassword)]);
        return true;
    }
}