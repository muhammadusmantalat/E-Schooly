<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckSchoolPermission
{
    public function handle(Request $request, Closure $next): Response
    {
        $admin = auth('school')->user();

        if (! $admin) {
            return redirect()->route('school.login');
        }

        // Keep role / permissions / status in sync for the whole panel
        $admin->refresh();

        if (! $admin->isActive()) {
            auth('school')->logout();

            return redirect()
                ->route('school.login')
                ->withErrors(['email' => __('school.settings_pages.account_inactive')]);
        }

        if ($admin->isSuperAdmin()) {
            return $next($request);
        }

        $routeName = $request->route()?->getName();

        if (in_array($routeName, ['school.logout', 'logout'], true)) {
            return $next($request);
        }

        if (! $admin->canAccessRoute($routeName, $request->method())) {
            if ($request->expectsJson()) {
                abort(403, __('school.settings_pages.permission_denied'));
            }

            return redirect()
                ->route('school.dashboard')
                ->with('error', __('school.settings_pages.permission_denied'));
        }

        return $next($request);
    }
}
