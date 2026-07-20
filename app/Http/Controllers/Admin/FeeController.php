<?php

namespace App\Http\Controllers\Admin;

class FeeController extends AdminController
{
    protected function mockFeeRows(): array
    {
        return [
            ['name' => 'Adeel Abbasi', 'family_id' => 'FAM-0142', 'phone' => '+933477338043', 'class' => 'Class 0-B', 'due' => 39585, 'paid' => 0, 'remaining' => 39585, 'challan' => 'pending'],
            ['name' => 'Hira Malik', 'family_id' => 'FAM-0085', 'phone' => '+933154224612', 'class' => '8-B', 'due' => 46197, 'paid' => 15000, 'remaining' => 31197, 'challan' => 'pending'],
            ['name' => 'Alina Mirza', 'family_id' => 'FAM-0357', 'phone' => '+933477338043', 'class' => '7-A', 'due' => 3500, 'paid' => 0, 'remaining' => 3500, 'challan' => 'pending'],
        ];
    }

    public function index()
    {
        return $this->adminView('fees.index', [
            'pageTitle' => __('admin.menu.fees'),
            'breadcrumb' => [
                ['label' => __('admin.students.overview'), 'url' => route('admin.dashboard')],
                ['label' => __('admin.menu.fees')],
            ],
            'stats' => [
                'total' => 2387,
                'paid' => 1733,
                'remaining' => 654,
                'total_pct' => 100,
                'paid_pct' => 72,
                'remaining_pct' => 27,
            ],
            'fees' => collect($this->mockFeeRows()),
            'classes' => ['Class 0-B', 'Class 7-A', 'Class 8-B', 'Class 9-A'],
        ]);
    }

    public function families()
    {
        return $this->adminView('fees.families', [
            'pageTitle' => __('admin.fees.fee_families'),
            'breadcrumb' => [
                ['label' => __('admin.students.overview'), 'url' => route('admin.dashboard')],
                ['label' => __('admin.menu.fees'), 'url' => route('admin.fees.index')],
                ['label' => __('admin.families.title')],
            ],
            'counts' => ['all' => 164, 'paid' => 0, 'unpaid' => 164],
            'month' => 'February',
            'families' => collect([
                ['name' => 'Adeel Abbasi', 'family_id' => 'FAM-0357', 'phone' => '+933477338043', 'cnic' => '58584-1001005-8', 'collection' => 0, 'remaining' => 3500, 'status' => 'unpaid', 'students' => 'Alina Mirza', 'created_by' => 'Admin'],
                ['name' => 'Sead Javed', 'family_id' => 'FAM-0085', 'phone' => '+933154224612', 'cnic' => '38103-2234567-8', 'collection' => 0, 'remaining' => 46197, 'status' => 'unpaid', 'students' => 'Hira Malik', 'created_by' => 'Admin'],
                ['name' => 'Ibrahim Qureshi', 'family_id' => 'FAM-0001', 'phone' => '+933012345678', 'cnic' => '12345-6789012-3', 'collection' => 0, 'remaining' => 39434, 'status' => 'unpaid', 'students' => '3 students', 'created_by' => 'eSchool'],
            ]),
        ]);
    }
}
