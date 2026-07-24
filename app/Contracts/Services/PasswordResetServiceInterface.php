<?php

namespace App\Contracts\Services;

interface PasswordResetServiceInterface
{
    public function sendResetLink(string $guard, string $email): string;

    public function reset(string $guard, array $credentials): string;

    public function brokerName(string $guard): string;
}
