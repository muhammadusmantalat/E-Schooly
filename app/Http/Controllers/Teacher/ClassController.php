<?php

namespace App\Http\Controllers\Teacher;

class ClassController extends TeacherBaseController
{
    public function index()
    {
        return $this->teacherView('classes.index', [
            'pageTitle' => __('teacher.classes.title'),
            'breadcrumb' => $this->teacherBreadcrumb([
                ['label' => __('teacher.classes.title')],
            ]),
            'classes' => [
                ['class' => '8', 'section' => 'A', 'students' => 200, 'time' => '9:00 Am', 'created_by' => 'eSchool', 'subject' => 'English'],
                ['class' => '9', 'section' => 'B', 'students' => 150, 'time' => '11:00 Am', 'created_by' => 'eSchool', 'subject' => 'English'],
            ],
        ]);
    }
}
