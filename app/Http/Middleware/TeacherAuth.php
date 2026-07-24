<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TeacherAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! auth('teacher')->check()) {
            return redirect()->route('teacher.login');
        }

        $teacher = auth('teacher')->user();

        if (! $teacher?->school_id || ($teacher->status ?? 'active') !== 'active') {
            auth('teacher')->logout();

            return redirect()
                ->route('teacher.login')
                ->withErrors(['email' => __('auth.failed')]);
        }

        return $next($request);
    }
}
