<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfSchoolAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth('school')->check()) {
            return redirect()->route('school.dashboard');
        }

        return $next($request);
    }
}
