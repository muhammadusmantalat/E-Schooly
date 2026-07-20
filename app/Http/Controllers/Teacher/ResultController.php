<?php

namespace App\Http\Controllers\Teacher;

class ResultController extends TeacherBaseController
{
    public function index()
    {
        return $this->teacherView('result.index', [
            'pageTitle' => __('teacher.result.title'),
            'breadcrumb' => $this->teacherBreadcrumb([['label' => __('teacher.result.title')]]),
            'stats' => ['total' => 320, 'uploaded' => 280, 'pending' => 40],
            'results' => [
                ['name' => 'John Smith', 'class' => '8th', 'subject' => 'Mathematics', 'obtained' => 85, 'total' => 100, 'grade' => 'A', 'remarks' => 'Excellent performance!'],
                ['name' => 'Emma Johnson', 'class' => '9th', 'subject' => 'Science', 'obtained' => 92, 'total' => 100, 'grade' => 'A+', 'remarks' => 'Outstanding work.'],
                ['name' => 'Michael Brown', 'class' => '7th', 'subject' => 'English', 'obtained' => 78, 'total' => 100, 'grade' => 'B+', 'remarks' => 'Good effort.'],
            ],
        ]);
    }

    public function create()
    {
        return $this->teacherView('result.create', [
            'pageTitle' => __('teacher.result.add_result'),
            'breadcrumb' => $this->teacherBreadcrumb([
                ['label' => __('teacher.result.title'), 'url' => route('teacher.result.index')],
                ['label' => __('teacher.result.add_result')],
            ]),
        ]);
    }
}
