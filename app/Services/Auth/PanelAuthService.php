<?php

namespace App\Services\Auth;

use App\Contracts\Repositories\PlatformAdminRepositoryInterface;
use App\Contracts\Repositories\SchoolAdminRepositoryInterface;
use App\Contracts\Repositories\TeacherRepositoryInterface;
use App\Contracts\Services\PanelAuthServiceInterface;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class PanelAuthService implements PanelAuthServiceInterface
{
    private const GUARDS = ['school', 'teacher', 'admin'];

    public function __construct(
        private readonly SchoolAdminRepositoryInterface $admins,
        private readonly TeacherRepositoryInterface $teachers,
        private readonly PlatformAdminRepositoryInterface $platformAdmins,
    ) {
    }

    public function attempt(string $guard, array $credentials, bool $remember = false): bool
    {
        $this->assertGuard($guard);

        $email = (string) ($credentials['email'] ?? '');
        $password = (string) ($credentials['password'] ?? '');

        if ($email === '' || $password === '') {
            return false;
        }

        $user = match ($guard) {
            'school' => $this->admins->findActiveByEmail($email),
            'teacher' => $this->teachers->findActiveByEmail($email),
            'admin' => $this->platformAdmins->findActiveByEmail($email),
            default => null,
        };

        if (! $user || ! Auth::guard($guard)->getProvider()->validateCredentials($user, ['password' => $password])) {
            return false;
        }

        Auth::guard($guard)->login($user, $remember);

        return true;
    }

    /**
     * @throws ValidationException
     */
    public function attemptOrFail(string $guard, array $credentials, bool $remember = false): Authenticatable
    {
        if (! $this->attempt($guard, $credentials, $remember)) {
            throw ValidationException::withMessages([
                'email' => [__('auth.failed')],
            ]);
        }

        /** @var Authenticatable $user */
        $user = Auth::guard($guard)->user();

        return $user;
    }

    public function logout(string $guard, Request $request): void
    {
        $this->assertGuard($guard);

        Auth::guard($guard)->logout();

        if ($request->hasSession()) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }
    }

    public function user(string $guard): ?Authenticatable
    {
        $this->assertGuard($guard);

        return Auth::guard($guard)->user();
    }

    public function check(string $guard): bool
    {
        $this->assertGuard($guard);

        return Auth::guard($guard)->check();
    }

    public function dashboardRoute(string $guard): string
    {
        $this->assertGuard($guard);

        return match ($guard) {
            'school' => 'school.dashboard',
            'teacher' => 'teacher.dashboard',
            'admin' => 'admin.dashboard',
            default => 'home',
        };
    }

    public function loginRoute(string $guard): string
    {
        $this->assertGuard($guard);

        return match ($guard) {
            'school' => 'school.login',
            'teacher' => 'teacher.login',
            'admin' => 'admin.login',
            default => 'home',
        };
    }

    public function regenerateSession(Request $request): void
    {
        if ($request->hasSession()) {
            $request->session()->regenerate();
        }
    }

    private function assertGuard(string $guard): void
    {
        if (! in_array($guard, self::GUARDS, true)) {
            abort(404);
        }
    }
}
