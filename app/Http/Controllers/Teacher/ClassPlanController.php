<?php

namespace App\Http\Controllers\Teacher;

class ClassPlanController extends TeacherBaseController
{
    public function index()
    {
        return $this->teacherView('class-plan.index', [
            'pageTitle' => __('teacher.menu.class_plan'),
            'breadcrumb' => [
                ['label' => __('teacher.menu.dashboard'), 'url' => route('teacher.dashboard')],
                ['label' => __('teacher.menu.class_plan')],
            ],
        ]);
    }
}
