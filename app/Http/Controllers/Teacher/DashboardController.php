<?php

namespace App\Http\Controllers\Teacher;

class DashboardController extends TeacherBaseController
{
    public function index()
    {
        return $this->teacherView('dashboard.index', [
            'pageTitle' => __('teacher.dashboard.title'),
            'breadcrumb' => $this->teacherBreadcrumb([
                ['label' => __('teacher.dashboard.title')],
            ]),
            'teacher' => [
                'name' => $this->teacherName(),
                'class_label' => __('teacher.dashboard.class_of', ['class' => '8th']),
            ],
            'stats' => [
                'total_students' => 232,
                'today_classes' => 3,
                'attendance_rate' => 94.6,
                'pending_tasks' => 16,
            ],
            'students' => collect([
                ['name' => 'Alina Bajwa', 'email' => 'alina@school.edu', 'grade' => 'A+', 'performance' => 92, 'status' => 'excellent', 'avatar_tone' => 'blue'],
                ['name' => 'Hassan Ali', 'email' => 'hassan@school.edu', 'grade' => 'B+', 'performance' => 78, 'status' => 'good', 'avatar_tone' => 'green'],
                ['name' => 'Fatima Khan', 'email' => 'fatima@school.edu', 'grade' => 'B', 'performance' => 71, 'status' => 'good', 'avatar_tone' => 'orange'],
                ['name' => 'Omar Sheikh', 'email' => 'omar@school.edu', 'grade' => 'D', 'performance' => 54, 'status' => 'at_risk', 'avatar_tone' => 'red'],
                ['name' => 'Sara Ahmed', 'email' => 'sara@school.edu', 'grade' => 'C+', 'performance' => 68, 'status' => 'good', 'avatar_tone' => 'violet'],
            ]),
        ]);
    }
}
