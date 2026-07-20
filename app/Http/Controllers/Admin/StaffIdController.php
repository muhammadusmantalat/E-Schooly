<?php

namespace App\Http\Controllers\Admin;

class StaffIdController extends AdminController
{
    public function index()
    {
        $staff = collect([
            ['id' => 1, 'name' => 'Asma Khan', 'initial' => 'AK', 'role' => 'Teacher', 'department' => 'Mathematics', 'emp_id' => 'EMP-2024-001', 'active' => false],
            ['id' => 2, 'name' => 'Rashid Hussain', 'initial' => 'RH', 'role' => 'Teacher', 'department' => 'Physics', 'emp_id' => 'EMP-2024-002', 'active' => false],
            ['id' => 3, 'name' => 'Sana Farooq', 'initial' => 'SF', 'role' => 'Teacher', 'department' => 'Mathematics', 'emp_id' => 'EMP-2024-012', 'active' => true],
            ['id' => 4, 'name' => 'Ali Che', 'initial' => 'AC', 'role' => 'Coordinator', 'department' => 'Sciences', 'emp_id' => 'EMP-2024-015', 'active' => false],
        ]);

        return $this->adminView('staff-ids.index', [
            'pageTitle' => __('admin.staff_ids.title'),
            'breadcrumb' => [
                ['label' => __('admin.students.overview'), 'url' => route('admin.dashboard')],
                ['label' => __('admin.staff_ids.title')],
            ],
            'stats' => ['total' => 86, 'teachers' => 54, 'admin' => 20, 'coordinators' => 12],
            'staff' => $staff,
            'activeStaff' => $staff->firstWhere('active', true) ?? $staff->first(),
        ]);
    }
}
