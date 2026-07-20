<?php

namespace App\Http\Controllers\Admin;

class SyllabusController extends AdminController
{
    public function index()
    {
        return $this->adminView('syllabus.index', [
            'pageTitle' => __('admin.syllabus.title'),
            'breadcrumb' => [
                ['label' => __('admin.students.overview'), 'url' => route('admin.dashboard')],
                ['label' => __('admin.syllabus.title')],
            ],
            'stats' => ['total' => 48, 'published' => 36, 'draft' => 9, 'needs_update' => 3, 'pct' => 75],
            'units' => [
                ['no' => '01', 'name' => 'Real Numbers & Polynomials', 'meta' => '6 lessons · 4 weeks · Aug 15 - Sep 12', 'status' => 'completed'],
                ['no' => '02', 'name' => 'Linear Equations', 'meta' => '5 lessons · 3 weeks · Sep 15 - Oct 05', 'status' => 'progress'],
                ['no' => '03', 'name' => 'Quadratic Equations', 'meta' => '4 lessons · 3 weeks · Oct 08 - Oct 28', 'status' => 'scheduled'],
            ],
            'templates' => ['CBSE Mathematics', 'Science Standard', 'English Literature'],
            'activities' => ['Ms. Noor published Physics syllabus', 'Mr. Khan updated unit 02'],
        ]);
    }
}
