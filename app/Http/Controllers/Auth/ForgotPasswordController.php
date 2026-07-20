<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\ForgotPasswordRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class ForgotPasswordController extends Controller
{
    public function showForgotForm(Request $request, string $guard)
    {
        abort_unless(in_array($guard, ['admin', 'teacher'], true), 404);

        return view('web.auth.forgot-password', compact('guard'));
    }

    public function sendResetLink(ForgotPasswordRequest $request, string $guard)
    {
        $status = Password::broker($guard === 'admin' ? 'admins' : 'teachers')->sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', __($status))
            : back()->withErrors(['email' => __($status)]);
    }

    public function showResetForm(Request $request, string $guard, string $token)
    {
        abort_unless(in_array($guard, ['admin', 'teacher'], true), 404);

        return view('web.auth.reset-password', [
            'guard' => $guard,
            'token' => $token,
            'email' => $request->email,
        ]);
    }

    public function resetPassword(\App\Http\Requests\ResetPasswordRequest $request, string $guard)
    {
        $broker = $guard === 'admin' ? 'admins' : 'teachers';

        $status = Password::broker($broker)->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill(['password' => bcrypt($password)])->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route("{$guard}.login")->with('status', __($status))
            : back()->withErrors(['email' => __($status)]);
    }
}
