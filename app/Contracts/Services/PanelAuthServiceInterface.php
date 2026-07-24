<?php

namespace App\Contracts\Services;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

interface PanelAuthServiceInterface
{
    public function attempt(string $guard, array $credentials, bool $remember = false): bool;

    /**
     * @throws ValidationException
     */
    public function attemptOrFail(string $guard, array $credentials, bool $remember = false): Authenticatable;

    public function logout(string $guard, Request $request): void;

    public function user(string $guard): ?Authenticatable;

    public function check(string $guard): bool;

    public function regenerateSession(Request $request): void;

    public function dashboardRoute(string $guard): string;

    public function loginRoute(string $guard): string;
}
