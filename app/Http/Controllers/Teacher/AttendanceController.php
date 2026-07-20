<?php

namespace App\Http\Controllers\Teacher;

class AttendanceController extends TeacherBaseController
{
    public function index()
    {
        return $this->teacherView('attendance.index', [
            'pageTitle' => __('teacher.attendance.title'),
            'breadcrumb' => $this->teacherBreadcrumb([
                ['label' => __('teacher.attendance.title')],
            ]),
            'stats' => ['total' => 2, 'present' => 2, 'absent' => 0, 'leave' => 0, 'rate' => 89.8],
            'rows' => collect([
                [
                    'name' => 'Abdul Abbasi',
                    'id' => 'STU-00043',
                    'roll' => '0043',
                    'father' => 'Hassan Abbasi',
                    'father_id' => 'FAM-0012',
                    'phone' => '+923001234567',
                    'class' => 'Class 1',
                    'section' => 'A',
                    'status' => 'not_marked',
                ],
                [
                    'name' => 'Amina Javed',
                    'id' => 'STU-00044',
                    'roll' => '0044',
                    'father' => 'Javed Iqbal',
                    'father_id' => 'FAM-0013',
                    'phone' => '+923112345678',
                    'class' => 'Class 1',
                    'section' => 'A',
                    'status' => 'not_marked',
                ],
            ]),
        ]);
    }
}
