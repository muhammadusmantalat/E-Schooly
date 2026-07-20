<?php

use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\ChatController as AdminChatController;
use App\Http\Controllers\Admin\ClassController as AdminClassController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DigitalLibraryController;
use App\Http\Controllers\Admin\ExamController as AdminExamController;
use App\Http\Controllers\Admin\FeeController;
use App\Http\Controllers\Admin\FinanceController;
use App\Http\Controllers\Admin\LedgerController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ScheduleController as AdminScheduleController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\StaffIdController;
use App\Http\Controllers\Admin\StudentController as AdminStudentController;
use App\Http\Controllers\Admin\StudentIdController;
use App\Http\Controllers\Admin\SyllabusController as AdminSyllabusController;
use App\Http\Controllers\Admin\TimetableController;
use App\Http\Controllers\Admin\TodoController;
use App\Http\Controllers\Admin\TransportController;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\TeacherLoginController;
use App\Http\Controllers\Teacher\AcademicYearController;
use App\Http\Controllers\Teacher\AttendanceController;
use App\Http\Controllers\Teacher\ClassController as TeacherClassController;
use App\Http\Controllers\Teacher\DashboardController as TeacherDashboardController;
use App\Http\Controllers\Teacher\DiaryController;
use App\Http\Controllers\Teacher\ExamController as TeacherExamController;
use App\Http\Controllers\Teacher\IdCardController;
use App\Http\Controllers\Teacher\LessonPlanController;
use App\Http\Controllers\Teacher\ModulePageController;
use App\Http\Controllers\Teacher\ResultController as TeacherResultController;
use App\Http\Controllers\Teacher\TimetableController as TeacherTimetableController;
use App\Http\Controllers\Teacher\StudentController as TeacherStudentController;
use App\Http\Controllers\Teacher\SyllabusController as TeacherSyllabusController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\LocaleController;
use App\Http\Controllers\Web\PricingController;
use Illuminate\Support\Facades\Route;

Route::get('/locale/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/features', [HomeController::class, 'features'])->name('features');
Route::get('/pricing', [PricingController::class, 'index'])->name('pricing');

require __DIR__.'/auth.php';

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest.admin')->group(function () {
        Route::get('login', [AdminLoginController::class, 'showLoginForm'])->name('login');
        Route::post('login', [AdminLoginController::class, 'login'])->name('login.submit');
    });

    Route::middleware('auth.admin')->group(function () {
        Route::post('logout', [AdminLoginController::class, 'logout'])->name('logout');
        Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('dashboard/branch/{branch}', [AdminDashboardController::class, 'branch'])->name('dashboard.branch');
        Route::get('students', [AdminStudentController::class, 'index'])->name('students.index');
        Route::get('students/create', [AdminStudentController::class, 'create'])->name('students.create');
        Route::post('students', [AdminStudentController::class, 'store'])->name('students.store');
        Route::get('students/{student}', [AdminStudentController::class, 'show'])->name('students.show');
        Route::get('families/create', [\App\Http\Controllers\Admin\FamilyController::class, 'create'])->name('families.create');
        Route::get('staff', [StaffController::class, 'index'])->name('staff.index');
        Route::get('staff/create', [StaffController::class, 'create'])->name('staff.create');
        Route::get('staff/{staff}', [StaffController::class, 'show'])->name('staff.show')->where('staff', '[0-9]+');
        Route::get('classes', [AdminClassController::class, 'index'])->name('classes.index');
        Route::get('classes/create', [AdminClassController::class, 'create'])->name('classes.create');
        Route::get('ledger', [LedgerController::class, 'index'])->name('ledger.index');
        Route::get('finance', [FinanceController::class, 'index'])->name('finance.index');
        Route::get('fees', [FeeController::class, 'index'])->name('fees.index');
        Route::get('fees/families', [FeeController::class, 'families'])->name('fees.families');
        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/students', [ReportController::class, 'students'])->name('reports.students');
        Route::get('reports/families', [ReportController::class, 'families'])->name('reports.families');
        Route::prefix('exams')->name('exams.')->group(function () {
            Route::get('/', [AdminExamController::class, 'index'])->name('index');
            Route::get('questions', [AdminExamController::class, 'questionsIndex'])->name('questions.index');
            Route::get('questions/create', [AdminExamController::class, 'questionsCreate'])->name('questions.create');
            Route::get('question-bank', [AdminExamController::class, 'questionBankIndex'])->name('question-bank.index');
            Route::get('question-bank/create', [AdminExamController::class, 'questionBankCreate'])->name('question-bank.create');
            Route::get('import', [AdminExamController::class, 'importIndex'])->name('import.index');
            Route::get('generator', [AdminExamController::class, 'generatorIndex'])->name('generator.index');
            Route::get('generator/create', [AdminExamController::class, 'generatorCreate'])->name('generator.create');
            Route::get('online', [AdminExamController::class, 'onlineIndex'])->name('online.index');
            Route::get('online/create', [AdminExamController::class, 'onlineCreate'])->name('online.create');
            Route::get('internal', [AdminExamController::class, 'internalIndex'])->name('internal.index');
            Route::get('internal/create', [AdminExamController::class, 'internalCreate'])->name('internal.create');
            Route::get('results', [AdminExamController::class, 'resultsIndex'])->name('results.index');
            Route::get('report', [AdminExamController::class, 'reportIndex'])->name('report.index');
            Route::get('grading', [AdminExamController::class, 'gradingIndex'])->name('grading.index');
        });
        Route::get('chat', [AdminChatController::class, 'index'])->name('chat.index');
        Route::get('announcements', [AdminAnnouncementController::class, 'index'])->name('announcements.index');
        Route::get('todos', [TodoController::class, 'index'])->name('todos.index');
        Route::get('student-ids', [StudentIdController::class, 'index'])->name('student-ids.index');
        Route::get('staff-ids', [StaffIdController::class, 'index'])->name('staff-ids.index');
        Route::get('syllabus', [AdminSyllabusController::class, 'index'])->name('syllabus.index');
        Route::redirect('schedule', '/admin/timetable/manage');
        Route::prefix('timetable')->name('timetable.')->group(function () {
            Route::get('/', [TimetableController::class, 'index'])->name('index');
            Route::get('manage', [TimetableController::class, 'manageIndex'])->name('manage.index');
            Route::get('create', [TimetableController::class, 'create'])->name('create');
            Route::get('{entry}/edit', [TimetableController::class, 'edit'])->name('edit')->where('entry', '[0-9]+');
            Route::get('daily', [TimetableController::class, 'dailyIndex'])->name('daily.index');
            Route::get('weekly', [TimetableController::class, 'weeklyIndex'])->name('weekly.index');
            Route::get('monthly', [TimetableController::class, 'monthlyIndex'])->name('monthly.index');
            Route::get('lesson-plans', [TimetableController::class, 'lessonPlansIndex'])->name('lesson-plans.index');
            Route::get('lesson-plans/{plan}', [TimetableController::class, 'lessonPlansShow'])->name('lesson-plans.show')->where('plan', '[0-9]+');
        });
        Route::get('digital-library', [DigitalLibraryController::class, 'index'])->name('digital-library.index');
        Route::prefix('transport')->name('transport.')->group(function () {
            Route::get('vehicles', [TransportController::class, 'vehiclesIndex'])->name('vehicles.index');
            Route::get('vehicles/create', [TransportController::class, 'vehiclesCreate'])->name('vehicles.create');
            Route::get('drivers', [TransportController::class, 'driversIndex'])->name('drivers.index');
            Route::get('drivers/create', [TransportController::class, 'driversCreate'])->name('drivers.create');
            Route::get('routes', [TransportController::class, 'routesIndex'])->name('routes.index');
            Route::get('routes/create', [TransportController::class, 'routesCreate'])->name('routes.create');
            Route::get('destinations', [TransportController::class, 'destinationsIndex'])->name('destinations.index');
            Route::get('destinations/create', [TransportController::class, 'destinationsCreate'])->name('destinations.create');
            Route::get('allocations', [TransportController::class, 'allocationsIndex'])->name('allocations.index');
            Route::get('allocations/create', [TransportController::class, 'allocationsCreate'])->name('allocations.create');
            Route::get('settings', [TransportController::class, 'settingsIndex'])->name('settings.index');
            Route::get('settings/create', [TransportController::class, 'settingsCreate'])->name('settings.create');
            Route::get('tracking', [TransportController::class, 'trackingIndex'])->name('tracking.index');
        });
        Route::get('settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::get('settings/school-info', [SettingsController::class, 'schoolInfo'])->name('settings.school-info');
        Route::get('settings/sessions', [SettingsController::class, 'sessions'])->name('settings.sessions');
        Route::get('settings/sessions/sections', [SettingsController::class, 'sessionSections'])->name('settings.sessions.sections');
        Route::get('settings/sessions/students', [SettingsController::class, 'sessionStudents'])->name('settings.sessions.students');
        Route::get('settings/sub-admins', [SettingsController::class, 'subAdmins'])->name('settings.sub-admins');
        Route::get('settings/sub-admins/create', [SettingsController::class, 'createSubAdmin'])->name('settings.sub-admins.create');
        Route::put('settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.profile.update');
        Route::post('settings/branches', [SettingsController::class, 'storeBranch'])->name('settings.branches.store');
        Route::delete('settings/branches/{branch}', [SettingsController::class, 'destroyBranch'])->name('settings.branches.destroy');
        Route::post('settings/sessions', [SettingsController::class, 'storeSession'])->name('settings.sessions.store');
    });
});

Route::prefix('teacher')->name('teacher.')->group(function () {
    Route::middleware('guest.teacher')->group(function () {
        Route::get('login', [TeacherLoginController::class, 'showLoginForm'])->name('login');
        Route::post('login', [TeacherLoginController::class, 'login'])->name('login.submit');
    });

    Route::middleware('auth.teacher')->group(function () {
        Route::post('logout', [TeacherLoginController::class, 'logout'])->name('logout');
        Route::get('dashboard', [TeacherDashboardController::class, 'index'])->name('dashboard');
        Route::get('students', [TeacherStudentController::class, 'index'])->name('students.index');
        Route::get('attendance', [AttendanceController::class, 'index'])->name('attendance.index');
        Route::get('lesson-plan', [LessonPlanController::class, 'index'])->name('lesson-plan.index');
        Route::get('lesson-plan/create', [LessonPlanController::class, 'create'])->name('lesson-plan.create');
        Route::get('lesson-plan/create-from-slot/{slot}', [LessonPlanController::class, 'create'])->name('lesson-plan.create-from-slot')->where('slot', '[0-9]+');
        Route::get('lesson-plan/{plan}/edit', [LessonPlanController::class, 'edit'])->name('lesson-plan.edit')->where('plan', '[0-9]+');
        Route::get('lesson-plan/{plan}', [LessonPlanController::class, 'show'])->name('lesson-plan.show')->where('plan', '[0-9]+');
        Route::redirect('class-plan', '/teacher/lesson-plan');
        Route::get('classes', [TeacherClassController::class, 'index'])->name('classes.index');
        Route::get('online-classes', [ModulePageController::class, 'onlineClasses'])->name('online-classes.index');
        Route::get('online-classes/create', [ModulePageController::class, 'createOnlineClass'])->name('online-classes.create');
        Route::get('exams', [TeacherExamController::class, 'index'])->name('exams.index');
        Route::prefix('exams')->name('exams.')->group(function () {
            Route::get('questions', [TeacherExamController::class, 'questionsIndex'])->name('questions.index');
            Route::get('questions/create', [TeacherExamController::class, 'questionsCreate'])->name('questions.create');
            Route::get('question-bank', [TeacherExamController::class, 'questionBankIndex'])->name('question-bank.index');
            Route::get('question-bank/create', [TeacherExamController::class, 'questionBankCreate'])->name('question-bank.create');
            Route::get('generator', [TeacherExamController::class, 'generatorIndex'])->name('generator.index');
            Route::get('generator/create', [TeacherExamController::class, 'generatorCreate'])->name('generator.create');
            Route::get('online', [TeacherExamController::class, 'onlineIndex'])->name('online.index');
            Route::get('online/create', [TeacherExamController::class, 'onlineCreate'])->name('online.create');
            Route::get('internal', [TeacherExamController::class, 'internalIndex'])->name('internal.index');
            Route::get('internal/create', [TeacherExamController::class, 'internalCreate'])->name('internal.create');
            Route::get('results', [TeacherExamController::class, 'resultsIndex'])->name('results.index');
            Route::get('report', [TeacherExamController::class, 'reportIndex'])->name('report.index');
        });
        Route::redirect('result', '/teacher/exams/results');
        Route::redirect('result/create', '/teacher/exams/results');
        Route::get('id-card', [IdCardController::class, 'index'])->name('id-card.index');
        Route::prefix('timetable')->name('timetable.')->group(function () {
            Route::get('/', [TeacherTimetableController::class, 'index'])->name('index');
            Route::get('daily', [TeacherTimetableController::class, 'dailyIndex'])->name('daily.index');
            Route::get('weekly', [TeacherTimetableController::class, 'weeklyIndex'])->name('weekly.index');
            Route::get('monthly', [TeacherTimetableController::class, 'monthlyIndex'])->name('monthly.index');
        });
        Route::get('syllabus', [TeacherSyllabusController::class, 'index'])->name('syllabus.index');
        Route::get('digital-library', [ModulePageController::class, 'digitalLibrary'])->name('digital-library.index');
        Route::get('diary', [DiaryController::class, 'index'])->name('diary.index');
        Route::get('diary/{diary}', [DiaryController::class, 'show'])->name('diary.show')->where('diary', '[0-9]+');
        Route::get('chat', [ModulePageController::class, 'chat'])->name('chat.index');
        Route::get('chat/ai', [ModulePageController::class, 'aiChat'])->name('chat.ai');
        Route::get('academic-year', [AcademicYearController::class, 'index'])->name('academic-year.index');
    });
});
