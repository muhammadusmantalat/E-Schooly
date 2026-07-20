<?php

namespace App\Http\Controllers\Admin;

class StudentIdController extends AdminController
{
    public function index()
    {
        $students = collect([
            ['id' => 1, 'name' => 'Ayesha Khan', 'initial' => 'AK', 'class' => '10', 'section' => 'A', 'roll' => '001', 'student_id' => 'STU-2024-047', 'status' => 'generated', 'active' => true],
            ['id' => 2, 'name' => 'Bilal Hassan', 'initial' => 'BH', 'class' => '9', 'section' => 'B', 'roll' => '012', 'student_id' => 'STU-2024-048', 'status' => 'pending'],
            ['id' => 3, 'name' => 'Fatima Malik', 'initial' => 'FM', 'class' => '8', 'section' => 'A', 'roll' => '023', 'student_id' => 'STU-2024-049', 'status' => 'generated'],
            ['id' => 4, 'name' => 'Omar Sheikh', 'initial' => 'OS', 'class' => '10', 'section' => 'B', 'roll' => '034', 'student_id' => 'STU-2024-050', 'status' => 'pending'],
            ['id' => 5, 'name' => 'Zara Ahmed', 'initial' => 'ZA', 'class' => '7', 'section' => 'C', 'roll' => '045', 'student_id' => 'STU-2024-051', 'status' => 'generated'],
        ]);

        return $this->adminView('student-ids.index', [
            'pageTitle' => __('admin.student_ids.title'),
            'breadcrumb' => [
                ['label' => __('admin.students.overview'), 'url' => route('admin.dashboard')],
                ['label' => __('admin.student_ids.title')],
            ],
            'stats' => ['total' => 1240, 'generated' => 1180, 'pending' => 60, 'pct' => 95],
            'students' => $students,
            'activeStudent' => $students->first(),
        ]);
    }
}
