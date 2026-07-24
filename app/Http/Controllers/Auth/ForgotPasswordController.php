<?php

namespace App\Http\Controllers\Auth;

use App\Contracts\Services\PasswordResetServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\ForgotPasswordRequest;
use App\Http\Requests\ResetPasswordRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class ForgotPasswordController extends Controller
{
    private const GUARDS = ['school', 'teacher', 'admin'];

    public function __construct(
        private readonly PasswordResetServiceInterface $passwords,
    ) {
    }

    public function showForgotForm(Request $request, string $guard): View
    {
        $this->assertGuard($guard);

        return view('web.auth.forgot-password', compact('guard'));
    }

    public function sendResetLink(ForgotPasswordRequest $request, string $guard): RedirectResponse
    {
        $this->assertGuard($guard);

        $status = $this->passwords->sendResetLink($guard, $request->string('email')->toString());

        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', __($status))
            : back()->withErrors(['email' => __($status)]);
    }

    public function showResetForm(Request $request, string $guard, string $token): View
    {
        $this->assertGuard($guard);

        return view('web.auth.reset-password', [
            'guard' => $guard,
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function resetPassword(ResetPasswordRequest $request, string $guard): RedirectResponse
    {
        $this->assertGuard($guard);

        $status = $this->passwords->reset(
            $guard,
            $request->only('email', 'password', 'password_confirmation', 'token')
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route("{$guard}.login")->with('success', __('auth.password_reset_success'))
            : back()->withErrors(['email' => __($status)]);
    }

    private function assertGuard(string $guard): void
    {
        abort_unless(in_array($guard, self::GUARDS, true), 404);
    }
}
