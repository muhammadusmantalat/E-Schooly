<?php

namespace App\Http\Controllers\Teacher;

class IdCardController extends TeacherBaseController
{
    public function index()
    {
        return $this->teacherView('id-card.index', [
            'pageTitle' => __('teacher.id_card.my_digital_id'),
            'breadcrumb' => $this->teacherBreadcrumb([['label' => __('teacher.id_card.my_digital_id')]]),
            'card' => [
                'name' => __('teacher.id_card.sample_name'),
                'role' => __('teacher.id_card.sample_role'),
                'department' => 'Department of Sciences',
                'employee_id' => 'EMP-2024-012',
                'issue_date' => 'Jan 15, 2024',
                'valid_until' => 'Dec 31, 2025',
                'blood_group' => 'O+',
                'emergency' => '+92 300 1234567',
                'address' => '123 Education Street, Lahore',
                'session' => '2024 - 2025',
                'status' => 'ACTIVE',
            ],
        ]);
    }
}
