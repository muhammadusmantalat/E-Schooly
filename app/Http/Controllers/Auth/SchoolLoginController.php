<?php

namespace App\Http\Controllers\Auth;

use App\Contracts\Services\PanelAuthServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\SchoolLoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SchoolLoginController extends Controller
{
    private const GUARD = 'school';

    public function __construct(
        private readonly PanelAuthServiceInterface $auth,
    ) {
    }

    public function showLoginForm(): View
    {
        return view('web.auth.school-login', ['role' => self::GUARD]);
    }

    public function login(SchoolLoginRequest $request): RedirectResponse
    {
        $this->auth->attemptOrFail(
            self::GUARD,
            $request->only('email', 'password'),
            $request->boolean('remember')
        );

        $this->auth->regenerateSession($request);

        return redirect()
            ->intended(route($this->auth->dashboardRoute(self::GUARD)))
            ->with('success', __('auth.login_success'));
    }

    public function logout(Request $request): RedirectResponse
    {
        $this->auth->logout(self::GUARD, $request);

        return redirect()
            ->route($this->auth->loginRoute(self::GUARD))
            ->with('success', __('auth.logout_success'));
    }
}
