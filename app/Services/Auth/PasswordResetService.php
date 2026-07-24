<?php

namespace App\Services\Auth;

use App\Contracts\Services\PasswordResetServiceInterface;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class PasswordResetService implements PasswordResetServiceInterface
{
    public function sendResetLink(string $guard, string $email): string
    {
        return Password::broker($this->brokerName($guard))->sendResetLink([
            'email' => $email,
        ]);
    }

    public function reset(string $guard, array $credentials): string
    {
        return Password::broker($this->brokerName($guard))->reset(
            $credentials,
            function (CanResetPassword $user, string $password): void {
                // Models cast password as 'hashed' — pass plain value only (no bcrypt() here).
                $user->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );
    }

    public function brokerName(string $guard): string
    {
        return match ($guard) {
            'school' => 'admins',
            'teacher' => 'teachers',
            'admin' => 'platform_admins',
            default => 'admins',
        };
    }
}
