<?php

namespace App\Http\Controllers\Teacher;

class StudentController extends TeacherBaseController
{
    public function index()
    {
        return $this->teacherView('students.index', [
            'pageTitle' => __('teacher.students.my_students'),
            'breadcrumb' => $this->teacherBreadcrumb([
                ['label' => __('teacher.students.my_students')],
            ]),
            'stats' => [
                'active_students' => 1,
                'active_families' => 0,
                'new_admissions' => 0,
                'terminated' => 0,
            ],
            'students' => collect([
                [
                    'name' => 'Muzamil S',
                    'initial' => 'M',
                    'roll' => '5',
                    'father' => 'Ahmed',
                    'cnic' => 'N/A',
                    'class' => '8',
                    'section' => 'B',
                    'dob' => '27 Feb 2026',
                    'religion' => 'Muslim',
                    'admission' => '17 Feb 2026',
                    'status' => 'active',
                ],
            ]),
        ]);
    }
}
