<?php

use App\Http\Middleware\PlatformAdminAuth;
use App\Http\Middleware\RedirectIfPlatformAdminAuthenticated;
use App\Http\Middleware\SchoolAuth;
use App\Http\Middleware\CheckSchoolPermission;
use App\Http\Middleware\RedirectIfSchoolAuthenticated;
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
            'auth.school' => SchoolAuth::class,
            'school.permission' => CheckSchoolPermission::class,
            'auth.teacher' => TeacherAuth::class,
            'auth.admin' => PlatformAdminAuth::class,
            'guest.school' => RedirectIfSchoolAuthenticated::class,
            'guest.teacher' => RedirectIfTeacherAuthenticated::class,
            'guest.admin' => RedirectIfPlatformAdminAuthenticated::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
