<?php

declare(strict_types=1);

namespace App\Contracts\Services;

use App\Models\User;

interface AuthServiceInterface
{
    public function login(string $email, string $password, bool $remember = false): bool;

    public function logout(): void;

    public function currentUser(): ?User;

    public function check(): bool;

    public function attempt(array $credentials, bool $remember = false): bool;

    public function guard(): string;
}