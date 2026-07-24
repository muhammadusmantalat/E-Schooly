<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SchoolAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! auth('school')->check()) {
            return redirect()->route('school.login');
        }

        $admin = auth('school')->user();

        if (! $admin?->school_id) {
            auth('school')->logout();

            return redirect()
                ->route('school.login')
                ->withErrors(['email' => __('auth.failed')]);
        }

        if (method_exists($admin, 'isActive') && ! $admin->isActive()) {
            auth('school')->logout();

            return redirect()
                ->route('school.login')
                ->withErrors(['email' => __('school.settings_pages.account_inactive')]);
        }

        return $next($request);
    }
}
