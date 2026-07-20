<?php

namespace App\Http\Controllers\Teacher;

class SyllabusController extends TeacherBaseController
{
    public function index()
    {
        return $this->teacherView('syllabus.index', [
            'pageTitle' => __('teacher.syllabus.management_title'),
            'breadcrumb' => $this->teacherBreadcrumb([['label' => __('teacher.syllabus.management_title')]]),
            'overview' => ['completed' => 33, 'in_progress' => 6, 'pending' => 9, 'rate' => 68],
            'chapters' => [
                [
                    'num' => '01', 'title' => 'Chapter 1 — Algebra', 'topics' => 8, 'hours' => 12, 'progress' => 87,
                    'items' => [
                        ['name' => 'Linear Equations in Two Variables', 'hours' => '3h', 'status' => 'completed'],
                        ['name' => 'Quadratic Equations', 'hours' => '4h', 'status' => 'in_progress'],
                    ],
                ],
                [
                    'num' => '02', 'title' => 'Chapter 2 — Geometry', 'topics' => 6, 'hours' => 10, 'progress' => 72,
                    'items' => [
                        ['name' => 'Triangles & Congruence', 'hours' => '3h', 'status' => 'completed'],
                        ['name' => 'Circles & Tangents', 'hours' => '4h', 'status' => 'pending'],
                    ],
                ],
                ['num' => '03', 'title' => 'Chapter 3 — Trigonometry', 'topics' => 5, 'hours' => 8, 'progress' => 55, 'items' => []],
                ['num' => '04', 'title' => 'Chapter 4 — Statistics & Probability', 'topics' => 4, 'hours' => 6, 'progress' => 42, 'items' => []],
                ['num' => '05', 'title' => 'Chapter 5 — Coordinate Geometry', 'topics' => 5, 'hours' => 7, 'progress' => 30, 'items' => []],
            ],
            'summary' => ['total' => 48, 'completed' => 33, 'in_progress' => 6, 'pending' => 9, 'rate' => 68],
        ]);
    }
}
