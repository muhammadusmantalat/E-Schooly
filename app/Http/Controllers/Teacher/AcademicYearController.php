<?php

namespace App\Http\Controllers\Teacher;

class AcademicYearController extends TeacherBaseController
{
    public function index()
    {
        return $this->teacherView('academic-year.index', [
            'pageTitle' => __('teacher.menu.academic_year'),
            'breadcrumb' => [
                ['label' => __('teacher.menu.dashboard'), 'url' => route('teacher.dashboard')],
                ['label' => __('teacher.menu.academic_year')],
            ],
        ]);
    }
}
