<?php

namespace App\Http\Controllers\Teacher;

use App\Services\Teacher\TeacherDashboardService;
use App\Support\SchoolContext;

class DashboardController extends TeacherBaseController
{
    public function __construct(
        private readonly TeacherDashboardService $dashboardService,
    ) {}

    public function index()
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        $data = $this->dashboardService->indexData($teacher);

        return $this->teacherView('dashboard.index', [
            'pageTitle' => __('teacher.dashboard.title'),
            'breadcrumb' => $this->teacherBreadcrumb([
                ['label' => __('teacher.dashboard.title')],
            ]),
            ...$data,
        ]);
    }
}
