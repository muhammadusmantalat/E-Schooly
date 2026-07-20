<?php

namespace App\Http\Controllers\Admin;

class ReportController extends AdminController
{
    public function index()
    {
        return $this->adminView('reports.index', [
            'pageTitle' => __('admin.menu.reports'),
            'breadcrumb' => [
                ['label' => __('admin.students.overview'), 'url' => route('admin.dashboard')],
                ['label' => __('admin.menu.reports')],
            ],
            'stats' => [
                'remaining' => 0,
                'collected' => '1.5k',
                'fine_pending' => 0,
            ],
            'months' => [
                ['month' => 'February', 'status' => 100, 'paid' => 1500, 'remaining' => 0],
            ],
        ]);
    }

    public function students()
    {
        return $this->adminView('reports.students', [
            'pageTitle' => __('admin.reports.student_remaining'),
            'breadcrumb' => [
                ['label' => __('admin.students.overview'), 'url' => route('admin.dashboard')],
                ['label' => __('admin.menu.reports'), 'url' => route('admin.reports.index')],
                ['label' => __('admin.students.title')],
            ],
            'total' => ['amount' => 6115433, 'count' => 196],
            'rows' => collect([
                ['student_no' => '0198', 'family_no' => 'FAM-0085', 'student_name' => 'Hira Malik', 'family_name' => 'Sead Javed', 'phone' => '+933154224612', 'class_section' => '8-B', 'remaining' => 46197],
                ['student_no' => '0142', 'family_no' => 'FAM-0142', 'student_name' => 'Adeel Abbasi', 'family_name' => 'Adeel Abbasi', 'phone' => '+933477338043', 'class_section' => '0-B', 'remaining' => 39585],
                ['student_no' => '0357', 'family_no' => 'FAM-0357', 'student_name' => 'Alina Mirza', 'family_name' => 'Adeel Abbasi', 'phone' => '+933477338043', 'class_section' => '7-A', 'remaining' => 3500],
            ]),
            'classes' => collect(range(0, 12))->map(fn ($n) => (string) $n),
            'sections' => ['A', 'B', 'C'],
        ]);
    }

    public function families()
    {
        return $this->adminView('reports.families', [
            'pageTitle' => __('admin.reports.family_remaining'),
            'breadcrumb' => [
                ['label' => __('admin.students.overview'), 'url' => route('admin.dashboard')],
                ['label' => __('admin.menu.reports'), 'url' => route('admin.reports.index')],
                ['label' => __('admin.families.title')],
            ],
            'total' => ['amount' => 6115433, 'count' => 154],
            'rows' => collect([
                ['family_id' => 'FAM-0001', 'family_name' => 'Ibrahim Qureshi', 'phone' => '+933012345678', 'remaining' => 39434, 'students' => 'Ibrahim Qureshi, Kamran Dar'],
                ['family_id' => 'FAM-0085', 'family_name' => 'Sead Javed', 'phone' => '+933154224612', 'remaining' => 46197, 'students' => 'Hira Malik'],
                ['family_id' => 'FAM-0357', 'family_name' => 'Adeel Abbasi', 'phone' => '+933477338043', 'remaining' => 3500, 'students' => 'Alina Mirza'],
                ['family_id' => 'FAM-0142', 'family_name' => 'Adeel Abbasi', 'phone' => '+933477338043', 'remaining' => 39585, 'students' => '3+ students'],
            ]),
        ]);
    }
}
