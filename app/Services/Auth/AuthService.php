<?php

declare(strict_types=1);

namespace App\Services\Auth;

use App\Contracts\Repositories\UserRepositoryInterface;
use App\Contracts\Services\AuthServiceInterface;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthService implements AuthServiceInterface
{
    public function __construct(
        protected UserRepositoryInterface $userRepository,
    ) {}

    public function login(string $email, string $password, bool $remember = false): bool
    {
        $user = $this->userRepository->findByEmail($email);

        if (! $user) {
            return false;
        }

        if (! $user->isActive()) {
            return false;
        }

        if (! Hash::check($password, $user->password)) {
            return false;
        }

        Auth::login($user, $remember);

        // Update last login
        $this->userRepository->update($user->id, [
            'last_login_at' => now(),
        ]);

        return true;
    }

    public function logout(): void
    {
        Auth::logout();
    }

    public function currentUser(): ?User
    {
        return Auth::user();
    }

    public function check(): bool
    {
        return Auth::check();
    }

    public function attempt(array $credentials, bool $remember = false): bool
    {
        return Auth::attempt($credentials, $remember);
    }

    public function guard(): string
    {
        return Auth::guard()->getName();
    }
}