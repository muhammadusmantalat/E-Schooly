<?php

namespace App\Http\Controllers\Admin;

class StaffController extends AdminController
{
    protected function mockStaff(): array
    {
        return [
            1 => [
                'id' => 1,
                'name' => 'Hamza',
                'initial' => 'H',
                'father' => 'Ahmed',
                'phone' => '0354354663',
                'email' => 'hamza@gmail.com',
                'subject' => 'N/A',
                'pay' => 698,
                'role' => 'teacher',
                'cnic' => '1234567891234',
                'status' => 'active',
                'address' => 'House#22, St#4, Housing Colony#1, S...',
                'whatsapp' => '3014761147',
                'note' => 'N/A',
                'class_teacher' => '9th',
                'subjects' => 'English, Science',
                'balance' => 0,
            ],
            2 => [
                'id' => 2,
                'name' => 'Muzamil',
                'initial' => 'M',
                'father' => 'Ahmed',
                'phone' => '03314828649',
                'email' => 'muzamil@gmail.com',
                'subject' => 'Mathematics',
                'pay' => 690,
                'role' => 'teacher',
                'cnic' => '3810322345678',
                'status' => 'active',
                'address' => 'Bhakkar Lodhran',
                'whatsapp' => '3314828649',
                'note' => 'N/A',
                'class_teacher' => '8th',
                'subjects' => 'Math, Physics',
                'balance' => 0,
            ],
        ];
    }

    public function index()
    {
        $staff = collect(array_values($this->mockStaff()));

        return $this->adminView('staff.index', [
            'pageTitle' => __('admin.menu.staff'),
            'breadcrumb' => [
                ['label' => __('admin.students.overview'), 'url' => route('admin.dashboard')],
                ['label' => __('admin.menu.staff')],
            ],
            'staff' => $staff,
            'stats' => [
                'total' => $staff->count(),
                'active' => $staff->where('status', 'active')->count(),
                'newly_hired' => 0,
                'terminated' => 0,
            ],
        ]);
    }

    public function create()
    {
        return $this->adminView('staff.create', [
            'pageTitle' => __('admin.staff.add_title'),
            'breadcrumb' => [
                ['label' => __('admin.students.overview'), 'url' => route('admin.dashboard')],
                ['label' => __('admin.menu.staff'), 'url' => route('admin.staff.index')],
                ['label' => __('admin.students.add_short')],
            ],
            'roles' => ['teacher' => 'Teacher', 'admin' => 'Admin', 'accountant' => 'Accountant'],
            'classes' => collect(range(1, 12))->map(fn ($n) => (string) $n),
            'subjects' => ['English', 'Science', 'Pak Study', 'Mathematics', 'Physics', 'Chemistry'],
        ]);
    }

    public function show(int $staff)
    {
        $all = $this->mockStaff();
        abort_unless(isset($all[$staff]), 404);
        $member = (object) $all[$staff];

        return $this->adminView('staff.show', [
            'pageTitle' => __('admin.staff.detail_title'),
            'breadcrumb' => [
                ['label' => __('admin.students.overview'), 'url' => route('admin.dashboard')],
                ['label' => __('admin.menu.staff'), 'url' => route('admin.staff.index')],
                ['label' => $member->name],
            ],
            'staff' => $member,
            'transactions' => [
                ['created_by' => 'eSchool', 'amount' => '0 AFN', 'amount_tone' => 'success', 'reason' => 'Paid loan', 'type' => 'Loan', 'document' => 'No Document'],
                ['created_by' => 'eSchool', 'amount' => '698 / 698 AFN', 'amount_tone' => 'success', 'reason' => 'Salary', 'type' => 'Transaction', 'document' => 'No Document'],
            ],
        ]);
    }
}
