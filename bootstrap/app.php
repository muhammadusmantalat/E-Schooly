<?php

use App\Http\Middleware\AdminAuth;
use App\Http\Middleware\RedirectIfAdminAuthenticated;
use App\Http\Middleware\RedirectIfTeacherAuthenticated;
use App\Http\Middleware\SetLocale;
use App\Http\Middleware\TeacherAuth;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            SetLocale::class,
        ]);

        $middleware->alias([
            'auth.admin' => AdminAuth::class,
            'auth.teacher' => TeacherAuth::class,
            'guest.admin' => RedirectIfAdminAuthenticated::class,
            'guest.teacher' => RedirectIfTeacherAuthenticated::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
