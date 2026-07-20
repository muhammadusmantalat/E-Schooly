<?php

namespace App\Providers;

use App\Models\Admin;
use App\Models\Teacher;
use App\View\Composers\AdminViewComposer;
use App\View\Composers\TeacherViewComposer;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        ResetPassword::createUrlUsing(function (object $notifiable, string $token) {
            $guard = $notifiable instanceof Admin ? 'admin' : 'teacher';

            return route('password.reset', [
                'guard' => $guard,
                'token' => $token,
                'email' => $notifiable->getEmailForPasswordReset(),
            ]);
        });

        View::composer(
            ['web.layouts.admin', 'web.partials.admin.header', 'web.partials.admin.header-dashboard', 'web.admin.settings.index'],
            AdminViewComposer::class
        );

        View::composer(
            ['web.layouts.teacher', 'web.partials.teacher.sidebar', 'web.partials.teacher.header-dashboard'],
            TeacherViewComposer::class
        );
    }
}
