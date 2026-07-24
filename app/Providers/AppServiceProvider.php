<?php

namespace App\Providers;

use App\Contracts\Repositories\PlatformAdminRepositoryInterface;
use App\Contracts\Repositories\SchoolAdminRepositoryInterface;
use App\Contracts\Repositories\SchoolRepositoryInterface;
use App\Contracts\Repositories\TeacherRepositoryInterface;
use App\Contracts\Services\PanelAuthServiceInterface;
use App\Contracts\Services\PasswordResetServiceInterface;
use App\Contracts\Services\PlanServiceInterface;
use App\Contracts\Services\PlatformSchoolServiceInterface;
use App\Contracts\Services\SchoolRegistrationServiceInterface;
use App\Models\Admin;
use App\Models\PlatformAdmin;
use App\Models\Teacher;
use App\Repositories\PlatformAdminRepository;
use App\Repositories\SchoolAdminRepository;
use App\Repositories\SchoolRepository;
use App\Repositories\TeacherRepository;
use App\Services\Admin\PlanService;
use App\Services\Admin\PlatformSchoolService;
use App\Services\Auth\PanelAuthService;
use App\Services\Auth\PasswordResetService;
use App\Services\Auth\SchoolRegistrationService;
use App\Services\Teacher\TeacherAttendanceService;
use App\Services\Teacher\TeacherClassService;
use App\Services\Teacher\TeacherDashboardService;
use App\Services\Teacher\TeacherDiaryService;
use App\Services\Teacher\TeacherExamService;
use App\Services\Teacher\TeacherLessonPlanService;
use App\Services\Teacher\TeacherStudentService;
use App\Services\Teacher\TeacherTimetableService;
use App\View\Composers\SchoolViewComposer;
use App\View\Composers\TeacherViewComposer;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SchoolAdminRepositoryInterface::class, SchoolAdminRepository::class);
        $this->app->singleton(TeacherRepositoryInterface::class, TeacherRepository::class);
        $this->app->singleton(SchoolRepositoryInterface::class, SchoolRepository::class);
        $this->app->singleton(PlatformAdminRepositoryInterface::class, PlatformAdminRepository::class);
        $this->app->singleton(PanelAuthServiceInterface::class, PanelAuthService::class);
        $this->app->singleton(PasswordResetServiceInterface::class, PasswordResetService::class);
        $this->app->singleton(SchoolRegistrationServiceInterface::class, SchoolRegistrationService::class);
        $this->app->singleton(PlatformSchoolServiceInterface::class, PlatformSchoolService::class);
        $this->app->singleton(PlanServiceInterface::class, PlanService::class);

        $this->app->singleton(TeacherDashboardService::class);
        $this->app->singleton(TeacherStudentService::class);
        $this->app->singleton(TeacherAttendanceService::class);
        $this->app->singleton(TeacherClassService::class);
        $this->app->singleton(TeacherLessonPlanService::class);
        $this->app->singleton(TeacherTimetableService::class);
        $this->app->singleton(TeacherDiaryService::class);
        $this->app->singleton(TeacherExamService::class);
        $this->app->singleton(\App\Services\School\SchoolOptionsService::class);

        $this->app->singleton(\App\Repositories\StudentRepository::class);
        $this->app->singleton(\App\Repositories\StaffRepository::class);
        $this->app->singleton(\App\Repositories\SchoolClassRepository::class);
        $this->app->singleton(\App\Repositories\FamilyRepository::class);
        $this->app->singleton(\App\Repositories\FeeRepository::class);
        $this->app->singleton(\App\Repositories\LedgerRepository::class);
        $this->app->singleton(\App\Repositories\AnnouncementRepository::class);
        $this->app->singleton(\App\Repositories\TodoRepository::class);

        $this->app->singleton(\App\Repositories\ExamQuestionRepository::class);
        $this->app->singleton(\App\Repositories\QuestionBankRepository::class);
        $this->app->singleton(\App\Repositories\ExamRepository::class);
        $this->app->singleton(\App\Repositories\GradingScaleRepository::class);
        $this->app->singleton(\App\Repositories\TimetableEntryRepository::class);
        $this->app->singleton(\App\Repositories\LessonPlanRepository::class);
        $this->app->singleton(\App\Repositories\TransportVehicleRepository::class);
        $this->app->singleton(\App\Repositories\TransportDriverRepository::class);
        $this->app->singleton(\App\Repositories\TransportRouteRepository::class);
        $this->app->singleton(\App\Repositories\TransportAllocationRepository::class);
        $this->app->singleton(\App\Repositories\SyllabusUnitRepository::class);
        $this->app->singleton(\App\Repositories\DigitalLibraryCategoryRepository::class);
        $this->app->singleton(\App\Repositories\DigitalLibraryResourceRepository::class);
        $this->app->singleton(\App\Repositories\ChatThreadRepository::class);

        $this->app->singleton(\App\Services\School\StudentService::class);
        $this->app->singleton(\App\Services\School\StaffService::class);
        $this->app->singleton(\App\Services\School\ClassService::class);
        $this->app->singleton(\App\Services\School\FamilyService::class);
        $this->app->singleton(\App\Services\School\FeeService::class);
        $this->app->singleton(\App\Services\School\LedgerService::class);
        $this->app->singleton(\App\Services\School\FinanceService::class);
        $this->app->singleton(\App\Services\School\AnnouncementService::class);
        $this->app->singleton(\App\Services\School\TodoService::class);
        $this->app->singleton(\App\Services\School\ReportService::class);
        $this->app->singleton(\App\Services\School\IdCardService::class);
        $this->app->singleton(\App\Services\School\SchoolExamService::class);
        $this->app->singleton(\App\Services\School\SchoolTimetableService::class);
        $this->app->singleton(\App\Services\School\SchoolTransportService::class);
        $this->app->singleton(\App\Services\School\SchoolSyllabusService::class);
        $this->app->singleton(\App\Services\School\SchoolDigitalLibraryService::class);
        $this->app->singleton(\App\Services\School\SchoolChatService::class);
    }

    public function boot(): void
    {
        ResetPassword::createUrlUsing(function (object $notifiable, string $token) {
            $guard = match (true) {
                $notifiable instanceof PlatformAdmin => 'admin',
                $notifiable instanceof Admin => 'school',
                $notifiable instanceof Teacher => 'teacher',
                default => 'school',
            };

            return route('password.reset', [
                'guard' => $guard,
                'token' => $token,
                'email' => $notifiable->getEmailForPasswordReset(),
            ]);
        });

        Blade::if('schoolCan', function (string $module, string $ability = 'view') {
            $admin = auth('school')->user();

            return $admin && $admin->canDo($module, $ability);
        });

        Blade::if('schoolCanModule', function (string $module) {
            $admin = auth('school')->user();

            return $admin && $admin->canAccessModule($module);
        });

        Blade::if('schoolOwner', function () {
            $admin = auth('school')->user();

            return $admin && $admin->isSuperAdmin();
        });

        View::composer(
            ['web.layouts.school', 'web.partials.school.header', 'web.partials.school.header-dashboard', 'web.school.settings.index'],
            SchoolViewComposer::class
        );

        View::composer(
            ['web.layouts.teacher', 'web.partials.teacher.sidebar', 'web.partials.teacher.header-dashboard'],
            TeacherViewComposer::class
        );
    }
}
