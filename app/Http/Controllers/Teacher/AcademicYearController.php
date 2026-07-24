<?php

namespace App\Http\Controllers\Teacher;

use App\Models\AcademicSession;
use App\Support\SchoolContext;

class AcademicYearController extends TeacherBaseController
{
    public function index()
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        $sessions = AcademicSession::query()
            ->where('school_id', $teacher->school_id)
            ->orderByDesc('is_active')
            ->orderByDesc('start_date')
            ->get();

        $activeSession = $sessions->firstWhere('is_active', true) ?? $sessions->first();

        return $this->teacherView('academic-year.index', [
            'pageTitle' => __('teacher.menu.academic_year'),
            'breadcrumb' => [
                ['label' => __('teacher.menu.dashboard'), 'url' => route('teacher.dashboard')],
                ['label' => __('teacher.menu.academic_year')],
            ],
            'sessions' => $sessions,
            'activeSession' => $activeSession,
        ]);
    }
}
