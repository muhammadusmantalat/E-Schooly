<?php

use App\Http\Controllers\Admin\BranchController as AdminBranchController;
use App\Http\Controllers\Admin\ContactMessageController as AdminContactController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PlanController as AdminPlanController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\SchoolController as AdminSchoolController;
use App\Http\Controllers\Admin\SitePageController as AdminSitePageController;
use App\Http\Controllers\Auth\PlatformAdminLoginController;
use App\Http\Controllers\School\AnnouncementController as SchoolAnnouncementController;
use App\Http\Controllers\School\ChatController as SchoolChatController;
use App\Http\Controllers\School\ClassController as SchoolClassController;
use App\Http\Controllers\School\DashboardController as SchoolDashboardController;
use App\Http\Controllers\School\DigitalLibraryController;
use App\Http\Controllers\School\ExamController as SchoolExamController;
use App\Http\Controllers\School\FeeController;
use App\Http\Controllers\School\FinanceController;
use App\Http\Controllers\School\LedgerController;
use App\Http\Controllers\School\ReportController;
use App\Http\Controllers\School\ScheduleController as SchoolScheduleController;
use App\Http\Controllers\School\SettingsController;
use App\Http\Controllers\School\StaffController;
use App\Http\Controllers\School\StaffIdController;
use App\Http\Controllers\School\StudentController as SchoolStudentController;
use App\Http\Controllers\School\StudentIdController;
use App\Http\Controllers\School\SyllabusController as SchoolSyllabusController;
use App\Http\Controllers\School\TimetableController;
use App\Http\Controllers\School\TodoController;
use App\Http\Controllers\School\TransportController;
use App\Http\Controllers\Auth\SchoolLoginController;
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
Route::get('/privacy-policy', [HomeController::class, 'privacy'])->name('privacy');
Route::get('/terms-and-conditions', [HomeController::class, 'terms'])->name('terms');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'storeContact'])
    ->middleware('throttle:5,1')
    ->name('contact.store');

require __DIR__.'/auth.php';

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest.admin')->group(function () {
        Route::get('login', [PlatformAdminLoginController::class, 'showLoginForm'])->name('login');
        Route::post('login', [PlatformAdminLoginController::class, 'login'])
            ->middleware('throttle:5,1')
            ->name('login.submit');
    });

    Route::middleware('auth.admin')->group(function () {
        Route::post('logout', [PlatformAdminLoginController::class, 'logout'])->name('logout');
        Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('schools', AdminSchoolController::class);
        Route::get('branches', [AdminBranchController::class, 'index'])->name('branches.index');
        Route::resource('plans', AdminPlanController::class)->except(['show']);
        Route::resource('reviews', AdminReviewController::class)->except(['show']);

        Route::get('pages/{slug}', [AdminSitePageController::class, 'edit'])->name('pages.edit');
        Route::put('pages/{slug}', [AdminSitePageController::class, 'update'])->name('pages.update');

        Route::get('contacts', [AdminContactController::class, 'index'])->name('contacts.index');
        Route::get('contacts/{contact}', [AdminContactController::class, 'show'])->name('contacts.show');
        Route::put('contacts/{contact}', [AdminContactController::class, 'update'])->name('contacts.update');
        Route::delete('contacts/{contact}', [AdminContactController::class, 'destroy'])->name('contacts.destroy');
    });
});

Route::prefix('school')->name('school.')->group(function () {
    Route::middleware('guest.school')->group(function () {
        Route::get('login', [SchoolLoginController::class, 'showLoginForm'])->name('login');
        Route::post('login', [SchoolLoginController::class, 'login'])
            ->middleware('throttle:5,1')
            ->name('login.submit');
    });

    Route::middleware(['auth.school', 'school.permission'])->group(function () {
        Route::post('logout', [SchoolLoginController::class, 'logout'])->name('logout');
        Route::get('dashboard', [SchoolDashboardController::class, 'index'])->name('dashboard');
        Route::get('dashboard/branch/{branch}', [SchoolDashboardController::class, 'branch'])->name('dashboard.branch');
        Route::get('students', [SchoolStudentController::class, 'index'])->name('students.index');
        Route::get('students/create', [SchoolStudentController::class, 'create'])->name('students.create');
        Route::post('students', [SchoolStudentController::class, 'store'])->name('students.store');
        Route::get('students/{student}', [SchoolStudentController::class, 'show'])->name('students.show');
        Route::get('students/{student}/edit', [SchoolStudentController::class, 'edit'])->name('students.edit');
        Route::put('students/{student}', [SchoolStudentController::class, 'update'])->name('students.update');
        Route::delete('students/{student}', [SchoolStudentController::class, 'destroy'])->name('students.destroy');
        Route::get('families/create', [\App\Http\Controllers\School\FamilyController::class, 'create'])->name('families.create');
        Route::post('families', [\App\Http\Controllers\School\FamilyController::class, 'store'])->name('families.store');
        Route::put('families/{family}', [\App\Http\Controllers\School\FamilyController::class, 'update'])->name('families.update')->whereNumber('family');
        Route::delete('families/{family}', [\App\Http\Controllers\School\FamilyController::class, 'destroy'])->name('families.destroy')->whereNumber('family');
        Route::get('staff', [StaffController::class, 'index'])->name('staff.index');
        Route::get('staff/create', [StaffController::class, 'create'])->name('staff.create');
        Route::post('staff', [StaffController::class, 'store'])->name('staff.store');
        Route::get('staff/{staff}', [StaffController::class, 'show'])->name('staff.show')->whereNumber('staff');
        Route::get('staff/{staff}/edit', [StaffController::class, 'edit'])->name('staff.edit')->whereNumber('staff');
        Route::put('staff/{staff}', [StaffController::class, 'update'])->name('staff.update')->whereNumber('staff');
        Route::delete('staff/{staff}', [StaffController::class, 'destroy'])->name('staff.destroy')->whereNumber('staff');
        Route::post('staff/{staff}/terminate', [StaffController::class, 'terminate'])->name('staff.terminate')->whereNumber('staff');
        Route::post('staff/{staff}/give-money', [StaffController::class, 'giveMoney'])->name('staff.give-money')->whereNumber('staff');
        Route::post('staff/{staff}/take-money', [StaffController::class, 'takeMoney'])->name('staff.take-money')->whereNumber('staff');
        Route::get('classes', [SchoolClassController::class, 'index'])->name('classes.index');
        Route::get('classes/create', [SchoolClassController::class, 'create'])->name('classes.create');
        Route::post('classes', [SchoolClassController::class, 'store'])->name('classes.store');
        Route::post('classes/reorder', [SchoolClassController::class, 'reorder'])->name('classes.reorder');
        Route::get('classes/{class}/edit', [SchoolClassController::class, 'edit'])->name('classes.edit')->whereNumber('class');
        Route::put('classes/{class}', [SchoolClassController::class, 'update'])->name('classes.update')->whereNumber('class');
        Route::delete('classes/{class}', [SchoolClassController::class, 'destroy'])->name('classes.destroy')->whereNumber('class');
        Route::delete('classes/sections/{section}', [SchoolClassController::class, 'destroySection'])->name('classes.sections.destroy')->whereNumber('section');
        Route::get('ledger', [LedgerController::class, 'index'])->name('ledger.index');
        Route::post('ledger', [LedgerController::class, 'store'])->name('ledger.store');
        Route::put('ledger/{entry}', [LedgerController::class, 'update'])->name('ledger.update')->whereNumber('entry');
        Route::delete('ledger/{entry}', [LedgerController::class, 'destroy'])->name('ledger.destroy')->whereNumber('entry');
        Route::get('finance', [FinanceController::class, 'index'])->name('finance.index');
        Route::get('fees', [FeeController::class, 'index'])->name('fees.index');
        Route::get('fees/families', [FeeController::class, 'families'])->name('fees.families');
        Route::get('fees/{student}/invoice/print', [FeeController::class, 'printInvoice'])->name('fees.invoice.print')->whereNumber('student');
        Route::get('fees/{student}/invoice/download', [FeeController::class, 'downloadInvoice'])->name('fees.invoice.download')->whereNumber('student');
        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/students', [ReportController::class, 'students'])->name('reports.students');
        Route::get('reports/students/download', [ReportController::class, 'studentsDownload'])->name('reports.students.download');
        Route::get('reports/families', [ReportController::class, 'families'])->name('reports.families');
        Route::get('reports/families/download', [ReportController::class, 'familiesDownload'])->name('reports.families.download');
        Route::prefix('exams')->name('exams.')->group(function () {
            Route::get('/', [SchoolExamController::class, 'index'])->name('index');
            Route::get('questions', [SchoolExamController::class, 'questionsIndex'])->name('questions.index');
            Route::get('questions/create', [SchoolExamController::class, 'questionsCreate'])->name('questions.create');
            Route::post('questions', [SchoolExamController::class, 'questionsStore'])->name('questions.store');
            Route::get('questions/{question}/edit', [SchoolExamController::class, 'questionsEdit'])->name('questions.edit')->whereNumber('question');
            Route::put('questions/{question}', [SchoolExamController::class, 'questionsUpdate'])->name('questions.update')->whereNumber('question');
            Route::delete('questions/{question}', [SchoolExamController::class, 'questionsDestroy'])->name('questions.destroy')->whereNumber('question');
            Route::get('question-bank', [SchoolExamController::class, 'questionBankIndex'])->name('question-bank.index');
            Route::get('question-bank/create', [SchoolExamController::class, 'questionBankCreate'])->name('question-bank.create');
            Route::post('question-bank', [SchoolExamController::class, 'questionBankStore'])->name('question-bank.store');
            Route::delete('question-bank/{bank}', [SchoolExamController::class, 'questionBankDestroy'])->name('question-bank.destroy')->whereNumber('bank');
            Route::get('import', [SchoolExamController::class, 'importIndex'])->name('import.index');
            Route::get('import/sample', [SchoolExamController::class, 'importSample'])->name('import.sample');
            Route::post('import', [SchoolExamController::class, 'importStore'])->name('import.store');
            Route::get('generator', [SchoolExamController::class, 'generatorIndex'])->name('generator.index');
            Route::get('generator/create', [SchoolExamController::class, 'generatorCreate'])->name('generator.create');
            Route::post('generator', [SchoolExamController::class, 'generatorStore'])->name('generator.store');
            Route::delete('generator/{exam}', [SchoolExamController::class, 'generatorDestroy'])->name('generator.destroy')->whereNumber('exam');
            Route::get('online', [SchoolExamController::class, 'onlineIndex'])->name('online.index');
            Route::get('online/create', [SchoolExamController::class, 'onlineCreate'])->name('online.create');
            Route::post('online', [SchoolExamController::class, 'onlineStore'])->name('online.store');
            Route::delete('online/{exam}', [SchoolExamController::class, 'onlineDestroy'])->name('online.destroy')->whereNumber('exam');
            Route::get('internal', [SchoolExamController::class, 'internalIndex'])->name('internal.index');
            Route::get('internal/create', [SchoolExamController::class, 'internalCreate'])->name('internal.create');
            Route::post('internal', [SchoolExamController::class, 'internalStore'])->name('internal.store');
            Route::delete('internal/{exam}', [SchoolExamController::class, 'internalDestroy'])->name('internal.destroy')->whereNumber('exam');
            Route::get('results', [SchoolExamController::class, 'resultsIndex'])->name('results.index');
            Route::get('results/export', [SchoolExamController::class, 'resultsExport'])->name('results.export');
            Route::post('results', [SchoolExamController::class, 'resultsStore'])->name('results.store');
            Route::get('report', [SchoolExamController::class, 'reportIndex'])->name('report.index');
            Route::get('report/print', [SchoolExamController::class, 'reportPrint'])->name('report.print');
            Route::get('grading', [SchoolExamController::class, 'gradingIndex'])->name('grading.index');
            Route::get('grading/create', [SchoolExamController::class, 'gradingCreate'])->name('grading.create');
            Route::post('grading', [SchoolExamController::class, 'gradingStore'])->name('grading.store');
            Route::delete('grading/{grading}', [SchoolExamController::class, 'gradingDestroy'])->name('grading.destroy')->whereNumber('grading');
        });
        Route::get('chat', [SchoolChatController::class, 'index'])->name('chat.index');
        Route::get('announcements', [SchoolAnnouncementController::class, 'index'])->name('announcements.index');
        Route::post('announcements', [SchoolAnnouncementController::class, 'store'])->name('announcements.store');
        Route::delete('announcements/{announcement}', [SchoolAnnouncementController::class, 'destroy'])->name('announcements.destroy')->whereNumber('announcement');
        Route::get('todos', [TodoController::class, 'index'])->name('todos.index');
        Route::post('todos', [TodoController::class, 'store'])->name('todos.store');
        Route::put('todos/{todo}', [TodoController::class, 'update'])->name('todos.update')->whereNumber('todo');
        Route::delete('todos/{todo}', [TodoController::class, 'destroy'])->name('todos.destroy')->whereNumber('todo');
        Route::get('student-ids', [StudentIdController::class, 'index'])->name('student-ids.index');
        Route::get('staff-ids', [StaffIdController::class, 'index'])->name('staff-ids.index');
        Route::get('syllabus', [SchoolSyllabusController::class, 'index'])->name('syllabus.index');
        Route::post('syllabus', [SchoolSyllabusController::class, 'store'])->name('syllabus.store');
        Route::get('syllabus/{unit}/edit', [SchoolSyllabusController::class, 'edit'])->name('syllabus.edit')->whereNumber('unit');
        Route::put('syllabus/{unit}', [SchoolSyllabusController::class, 'update'])->name('syllabus.update')->whereNumber('unit');
        Route::delete('syllabus/{unit}', [SchoolSyllabusController::class, 'destroy'])->name('syllabus.destroy')->whereNumber('unit');
        Route::post('syllabus/topics/{topic}/toggle', [SchoolSyllabusController::class, 'toggleTopic'])->name('syllabus.topic.toggle')->whereNumber('topic');
        Route::redirect('schedule', '/school/timetable/manage');
        Route::prefix('timetable')->name('timetable.')->group(function () {
            Route::get('/', [TimetableController::class, 'index'])->name('index');
            Route::get('manage', [TimetableController::class, 'manageIndex'])->name('manage.index');
            Route::get('manage/export', [TimetableController::class, 'export'])->name('manage.export');
            Route::get('create', [TimetableController::class, 'create'])->name('create');
            Route::post('entries', [TimetableController::class, 'store'])->name('store');
            Route::get('daily', [TimetableController::class, 'dailyIndex'])->name('daily.index');
            Route::get('weekly', [TimetableController::class, 'weeklyIndex'])->name('weekly.index');
            Route::get('monthly', [TimetableController::class, 'monthlyIndex'])->name('monthly.index');
            Route::get('lesson-plans', [TimetableController::class, 'lessonPlansIndex'])->name('lesson-plans.index');
            Route::get('lesson-plans/{plan}', [TimetableController::class, 'lessonPlansShow'])->name('lesson-plans.show')->whereNumber('plan');
            Route::post('lesson-plans/{plan}/approve', [TimetableController::class, 'lessonPlanApprove'])->name('lesson-plans.approve')->whereNumber('plan');
            Route::post('lesson-plans/{plan}/reject', [TimetableController::class, 'lessonPlanReject'])->name('lesson-plans.reject')->whereNumber('plan');
            Route::post('lesson-plans/{plan}/request-changes', [TimetableController::class, 'lessonPlanRequestChanges'])->name('lesson-plans.request-changes')->whereNumber('plan');
            Route::get('{entry}/edit', [TimetableController::class, 'edit'])->name('edit')->whereNumber('entry');
            Route::put('{entry}', [TimetableController::class, 'update'])->name('update')->whereNumber('entry');
            Route::delete('{entry}', [TimetableController::class, 'destroy'])->name('destroy')->whereNumber('entry');
            Route::post('{entry}/publish', [TimetableController::class, 'publish'])->name('publish')->whereNumber('entry');
        });
        Route::get('digital-library', [DigitalLibraryController::class, 'index'])->name('digital-library.index');
        Route::post('digital-library', [DigitalLibraryController::class, 'store'])->name('digital-library.store');
        Route::put('digital-library/{resource}', [DigitalLibraryController::class, 'update'])->name('digital-library.update')->whereNumber('resource');
        Route::delete('digital-library/{resource}', [DigitalLibraryController::class, 'destroy'])->name('digital-library.destroy')->whereNumber('resource');
        Route::get('digital-library/{resource}/download', [DigitalLibraryController::class, 'download'])->name('digital-library.download')->whereNumber('resource');
        Route::post('digital-library/categories', [DigitalLibraryController::class, 'storeCategory'])->name('digital-library.categories.store');
        Route::delete('digital-library/categories/{category}', [DigitalLibraryController::class, 'destroyCategory'])->name('digital-library.categories.destroy')->whereNumber('category');
        Route::prefix('transport')->name('transport.')->group(function () {
            Route::get('vehicles', [TransportController::class, 'vehiclesIndex'])->name('vehicles.index');
            Route::get('vehicles/create', [TransportController::class, 'vehiclesCreate'])->name('vehicles.create');
            Route::post('vehicles', [TransportController::class, 'vehiclesStore'])->name('vehicles.store');
            Route::delete('vehicles/{vehicle}', [TransportController::class, 'vehiclesDestroy'])->name('vehicles.destroy')->whereNumber('vehicle');
            Route::get('drivers', [TransportController::class, 'driversIndex'])->name('drivers.index');
            Route::get('drivers/create', [TransportController::class, 'driversCreate'])->name('drivers.create');
            Route::post('drivers', [TransportController::class, 'driversStore'])->name('drivers.store');
            Route::delete('drivers/{driver}', [TransportController::class, 'driversDestroy'])->name('drivers.destroy')->whereNumber('driver');
            Route::get('routes', [TransportController::class, 'routesIndex'])->name('routes.index');
            Route::get('routes/create', [TransportController::class, 'routesCreate'])->name('routes.create');
            Route::post('routes', [TransportController::class, 'routesStore'])->name('routes.store');
            Route::delete('routes/{route}', [TransportController::class, 'routesDestroy'])->name('routes.destroy')->whereNumber('route');
            Route::get('destinations', [TransportController::class, 'destinationsIndex'])->name('destinations.index');
            Route::get('destinations/create', [TransportController::class, 'destinationsCreate'])->name('destinations.create');
            Route::post('destinations', [TransportController::class, 'destinationsStore'])->name('destinations.store');
            Route::delete('destinations/{destination}', [TransportController::class, 'destinationsDestroy'])->name('destinations.destroy')->whereNumber('destination');
            Route::get('allocations', [TransportController::class, 'allocationsIndex'])->name('allocations.index');
            Route::get('allocations/create', [TransportController::class, 'allocationsCreate'])->name('allocations.create');
            Route::post('allocations', [TransportController::class, 'allocationsStore'])->name('allocations.store');
            Route::delete('allocations/{allocation}', [TransportController::class, 'allocationsDestroy'])->name('allocations.destroy')->whereNumber('allocation');
            Route::get('settings', [TransportController::class, 'settingsIndex'])->name('settings.index');
            Route::get('settings/create', [TransportController::class, 'settingsCreate'])->name('settings.create');
            Route::get('tracking', [TransportController::class, 'trackingIndex'])->name('tracking.index');
        });
        Route::get('settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::get('settings/school-info', [SettingsController::class, 'schoolInfo'])->name('settings.school-info');
        Route::put('settings/school-info', [SettingsController::class, 'updateSchoolInfo'])->name('settings.school-info.update');
        Route::put('settings/school-info/subdomain', [SettingsController::class, 'updateSubdomain'])->name('settings.school-info.subdomain');
        Route::put('settings/school-info/invoicing', [SettingsController::class, 'updateInvoicing'])->name('settings.school-info.invoicing');
        Route::put('settings/school-info/grades', [SettingsController::class, 'updateGrades'])->name('settings.school-info.grades');
        Route::get('settings/sessions', [SettingsController::class, 'sessions'])->name('settings.sessions');
        Route::get('settings/sessions/sections', [SettingsController::class, 'sessionSections'])->name('settings.sessions.sections');
        Route::get('settings/sessions/students', [SettingsController::class, 'sessionStudents'])->name('settings.sessions.students');
        Route::get('settings/sub-admins', [SettingsController::class, 'subAdmins'])->name('settings.sub-admins');
        Route::get('settings/sub-admins/create', [SettingsController::class, 'createSubAdmin'])->name('settings.sub-admins.create');
        Route::post('settings/sub-admins', [SettingsController::class, 'storeSubAdmin'])->name('settings.sub-admins.store');
        Route::get('settings/sub-admins/{admin}/edit', [SettingsController::class, 'editSubAdmin'])->name('settings.sub-admins.edit')->whereNumber('admin');
        Route::put('settings/sub-admins/{admin}', [SettingsController::class, 'updateSubAdmin'])->name('settings.sub-admins.update')->whereNumber('admin');
        Route::delete('settings/sub-admins/{admin}', [SettingsController::class, 'destroySubAdmin'])->name('settings.sub-admins.destroy')->whereNumber('admin');
        Route::put('settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.profile.update');
        Route::post('settings/branches', [SettingsController::class, 'storeBranch'])->name('settings.branches.store');
        Route::put('settings/branches/{branch}', [SettingsController::class, 'updateBranch'])->name('settings.branches.update');
        Route::delete('settings/branches/{branch}', [SettingsController::class, 'destroyBranch'])->name('settings.branches.destroy');
        Route::post('settings/sessions', [SettingsController::class, 'storeSession'])->name('settings.sessions.store');
        Route::put('settings/sessions/{session}', [SettingsController::class, 'updateSession'])->name('settings.sessions.update')->whereNumber('session');
        Route::delete('settings/sessions/{session}', [SettingsController::class, 'destroySession'])->name('settings.sessions.destroy')->whereNumber('session');
        Route::post('settings/sessions/{session}/activate', [SettingsController::class, 'activateSession'])->name('settings.sessions.activate');
    });
});

Route::prefix('teacher')->name('teacher.')->group(function () {
    Route::middleware('guest.teacher')->group(function () {
        Route::get('login', [TeacherLoginController::class, 'showLoginForm'])->name('login');
        Route::post('login', [TeacherLoginController::class, 'login'])
            ->middleware('throttle:5,1')
            ->name('login.submit');
    });

    Route::middleware('auth.teacher')->group(function () {
        Route::post('logout', [TeacherLoginController::class, 'logout'])->name('logout');
        Route::get('dashboard', [TeacherDashboardController::class, 'index'])->name('dashboard');
        Route::get('students', [TeacherStudentController::class, 'index'])->name('students.index');
        Route::get('attendance', [AttendanceController::class, 'index'])->name('attendance.index');
        Route::post('attendance', [AttendanceController::class, 'store'])->name('attendance.store');
        Route::get('lesson-plan', [LessonPlanController::class, 'index'])->name('lesson-plan.index');
        Route::get('lesson-plan/create', [LessonPlanController::class, 'create'])->name('lesson-plan.create');
        Route::post('lesson-plan', [LessonPlanController::class, 'store'])->name('lesson-plan.store');
        Route::get('lesson-plan/create-from-slot/{slot}', [LessonPlanController::class, 'create'])->name('lesson-plan.create-from-slot')->where('slot', '[0-9]+');
        Route::get('lesson-plan/{plan}/edit', [LessonPlanController::class, 'edit'])->name('lesson-plan.edit')->where('plan', '[0-9]+');
        Route::put('lesson-plan/{plan}', [LessonPlanController::class, 'update'])->name('lesson-plan.update')->where('plan', '[0-9]+');
        Route::get('lesson-plan/{plan}', [LessonPlanController::class, 'show'])->name('lesson-plan.show')->where('plan', '[0-9]+');
        Route::redirect('class-plan', '/teacher/lesson-plan');
        Route::get('classes', [TeacherClassController::class, 'index'])->name('classes.index');
        Route::get('online-classes', [ModulePageController::class, 'onlineClasses'])->name('online-classes.index');
        Route::get('online-classes/create', [ModulePageController::class, 'createOnlineClass'])->name('online-classes.create');
        Route::post('online-classes', [ModulePageController::class, 'storeOnlineClass'])->name('online-classes.store');
        Route::get('exams', [TeacherExamController::class, 'index'])->name('exams.index');
        Route::prefix('exams')->name('exams.')->group(function () {
            Route::get('questions', [TeacherExamController::class, 'questionsIndex'])->name('questions.index');
            Route::get('questions/create', [TeacherExamController::class, 'questionsCreate'])->name('questions.create');
            Route::post('questions', [TeacherExamController::class, 'questionsStore'])->name('questions.store');
            Route::get('questions/{question}/edit', [TeacherExamController::class, 'questionsEdit'])->name('questions.edit')->whereNumber('question');
            Route::put('questions/{question}', [TeacherExamController::class, 'questionsUpdate'])->name('questions.update')->whereNumber('question');
            Route::delete('questions/{question}', [TeacherExamController::class, 'questionsDestroy'])->name('questions.destroy')->whereNumber('question');
            Route::get('question-bank', [TeacherExamController::class, 'questionBankIndex'])->name('question-bank.index');
            Route::get('question-bank/create', [TeacherExamController::class, 'questionBankCreate'])->name('question-bank.create');
            Route::post('question-bank', [TeacherExamController::class, 'questionBankStore'])->name('question-bank.store');
            Route::delete('question-bank/{bank}', [TeacherExamController::class, 'questionBankDestroy'])->name('question-bank.destroy')->whereNumber('bank');
            Route::get('generator', [TeacherExamController::class, 'generatorIndex'])->name('generator.index');
            Route::get('generator/create', [TeacherExamController::class, 'generatorCreate'])->name('generator.create');
            Route::post('generator', [TeacherExamController::class, 'generatorStore'])->name('generator.store');
            Route::delete('generator/{exam}', [TeacherExamController::class, 'generatorDestroy'])->name('generator.destroy')->whereNumber('exam');
            Route::get('online', [TeacherExamController::class, 'onlineIndex'])->name('online.index');
            Route::get('online/create', [TeacherExamController::class, 'onlineCreate'])->name('online.create');
            Route::post('online', [TeacherExamController::class, 'onlineStore'])->name('online.store');
            Route::delete('online/{exam}', [TeacherExamController::class, 'onlineDestroy'])->name('online.destroy')->whereNumber('exam');
            Route::get('internal', [TeacherExamController::class, 'internalIndex'])->name('internal.index');
            Route::get('internal/create', [TeacherExamController::class, 'internalCreate'])->name('internal.create');
            Route::post('internal', [TeacherExamController::class, 'internalStore'])->name('internal.store');
            Route::delete('internal/{exam}', [TeacherExamController::class, 'internalDestroy'])->name('internal.destroy')->whereNumber('exam');
            Route::get('results', [TeacherExamController::class, 'resultsIndex'])->name('results.index');
            Route::get('results/export', [TeacherExamController::class, 'resultsExport'])->name('results.export');
            Route::post('results', [TeacherExamController::class, 'resultsStore'])->name('results.store');
            Route::get('report', [TeacherExamController::class, 'reportIndex'])->name('report.index');
            Route::get('report/print', [TeacherExamController::class, 'reportPrint'])->name('report.print');
        });
        Route::redirect('result', '/teacher/exams/results');
        Route::redirect('result/create', '/teacher/exams/results');
        Route::get('id-card', [IdCardController::class, 'index'])->name('id-card.index');
        Route::get('id-card/print', [IdCardController::class, 'print'])->name('id-card.print');
        Route::get('id-card/download', [IdCardController::class, 'download'])->name('id-card.download');
        Route::prefix('timetable')->name('timetable.')->group(function () {
            Route::get('/', [TeacherTimetableController::class, 'index'])->name('index');
            Route::get('daily', [TeacherTimetableController::class, 'dailyIndex'])->name('daily.index');
            Route::get('weekly', [TeacherTimetableController::class, 'weeklyIndex'])->name('weekly.index');
            Route::get('monthly', [TeacherTimetableController::class, 'monthlyIndex'])->name('monthly.index');
        });
        Route::get('syllabus', [TeacherSyllabusController::class, 'index'])->name('syllabus.index');
        Route::post('syllabus/topics/{topic}/toggle', [TeacherSyllabusController::class, 'toggleTopic'])->name('syllabus.topic.toggle')->whereNumber('topic');
        Route::get('digital-library', [ModulePageController::class, 'digitalLibrary'])->name('digital-library.index');
        Route::post('digital-library', [ModulePageController::class, 'storeDigitalLibrary'])->name('digital-library.store');
        Route::get('digital-library/{resource}/download', [ModulePageController::class, 'downloadDigitalLibrary'])->name('digital-library.download')->whereNumber('resource');
        Route::post('digital-library/share', [ModulePageController::class, 'shareDigitalLibrary'])->name('digital-library.share');
        Route::delete('digital-library/{resource}', [ModulePageController::class, 'destroyDigitalLibrary'])->name('digital-library.destroy')->whereNumber('resource');
        Route::get('diary', [DiaryController::class, 'index'])->name('diary.index');
        Route::post('diary', [DiaryController::class, 'store'])->name('diary.store');
        Route::get('diary/{diary}', [DiaryController::class, 'show'])->name('diary.show')->whereNumber('diary');
        Route::put('diary/{diary}', [DiaryController::class, 'update'])->name('diary.update')->whereNumber('diary');
        Route::delete('diary/{diary}', [DiaryController::class, 'destroy'])->name('diary.destroy')->whereNumber('diary');
        Route::get('chat', [ModulePageController::class, 'chat'])->name('chat.index');
        Route::get('chat/ai', [ModulePageController::class, 'aiChat'])->name('chat.ai');
        Route::get('academic-year', [AcademicYearController::class, 'index'])->name('academic-year.index');
    });
});
