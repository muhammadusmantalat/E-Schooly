<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\StoreBranchRequest;
use App\Http\Requests\UpdateSchoolProfileRequest;
use App\Models\Branch;
use Illuminate\Http\Request;

class SettingsController extends AdminController
{
    protected function settingsBreadcrumb(array $extra = []): array
    {
        return array_merge([
            ['label' => __('admin.students.overview'), 'url' => route('admin.dashboard')],
            ['label' => __('admin.menu.settings'), 'url' => route('admin.settings.index')],
        ], $extra);
    }

    public function index()
    {
        return $this->adminView('settings.index', [
            'pageTitle' => __('admin.menu.settings'),
            'breadcrumb' => $this->settingsBreadcrumb(),
        ]);
    }

    public function schoolInfo()
    {
        $admin = auth('admin')->user();
        $school = $admin->school;

        return $this->adminView('settings.school-info', [
            'pageTitle' => __('admin.settings_pages.school_information'),
            'breadcrumb' => $this->settingsBreadcrumb([
                ['label' => __('admin.settings_pages.school_information')],
            ]),
            'school' => $school,
            'grades' => [
                ['grade' => 'A+', 'min' => 90],
                ['grade' => 'A', 'min' => 80],
                ['grade' => 'B', 'min' => 70],
                ['grade' => 'C', 'min' => 60],
                ['grade' => 'D', 'min' => 50],
                ['grade' => 'F', 'min' => 0],
            ],
        ]);
    }

    public function sessions()
    {
        return $this->adminView('settings.sessions.index', [
            'pageTitle' => __('admin.settings_cards.sessions'),
            'breadcrumb' => $this->settingsBreadcrumb([
                ['label' => __('admin.settings_cards.sessions')],
            ]),
            'total' => 10,
            'rows' => collect([
                ['class' => 'Nursery', 'sections' => 2, 'started' => '03 Sep 2023 01:20 PM', 'ended' => '—', 'status' => 'current', 'results' => 0],
                ['class' => 'Prep', 'sections' => 2, 'started' => '03 Sep 2022 10:00 AM', 'ended' => '02 Sep 2023', 'status' => 'current', 'results' => 0],
                ['class' => 'Class 1', 'sections' => 2, 'started' => '01 Sep 2021 09:00 AM', 'ended' => '—', 'status' => 'current', 'results' => 0],
                ['class' => 'Class 2', 'sections' => 2, 'started' => '01 Sep 2020 09:00 AM', 'ended' => '—', 'status' => 'current', 'results' => 0],
            ]),
        ]);
    }

    public function sessionSections()
    {
        return $this->adminView('settings.sessions.sections', [
            'pageTitle' => __('admin.settings_pages.sections'),
            'breadcrumb' => $this->settingsBreadcrumb([
                ['label' => __('admin.settings_cards.sessions'), 'url' => route('admin.settings.sessions')],
                ['label' => __('admin.settings_pages.sections')],
            ]),
            'stats' => ['total' => 21, 'passed' => 11, 'failed' => 0, 'pending' => 10],
            'sections' => [
                ['name' => 'A', 'students' => 11, 'results' => 100],
                ['name' => 'B', 'students' => 10, 'results' => 0],
            ],
        ]);
    }

    public function sessionStudents()
    {
        return $this->adminView('settings.sessions.students', [
            'pageTitle' => __('admin.settings_pages.students'),
            'breadcrumb' => $this->settingsBreadcrumb([
                ['label' => __('admin.settings_cards.sessions'), 'url' => route('admin.settings.sessions')],
                ['label' => __('admin.settings_pages.sections'), 'url' => route('admin.settings.sessions.sections')],
                ['label' => __('admin.settings_pages.students')],
            ]),
            'context' => ['class' => 'Nursery', 'section' => 'A', 'date' => '03 Sep 2025'],
            'stats' => ['total' => 21, 'passed' => 11, 'failed' => 0, 'pending' => 10],
            'students' => collect([
                ['roll' => '0007', 'name' => 'Alina Bajwa', 'initial' => 'AB', 'tone' => 'blue', 'email' => 'arslan.bajwa12@yahoo.com', 'phone' => '+923469336394', 'status' => 'pass'],
                ['roll' => '0005', 'name' => 'Amina Javed', 'initial' => 'AJ', 'tone' => 'red', 'email' => 'amina@gmail.com', 'phone' => '+923012345678', 'status' => 'pass'],
                ['roll' => '0002', 'name' => 'Hassan Ali', 'initial' => 'HA', 'tone' => 'orange', 'email' => 'hassan@gmail.com', 'phone' => '+933154224612', 'status' => 'pending'],
                ['roll' => '0010', 'name' => 'Fatima Khan', 'initial' => 'FK', 'tone' => 'violet', 'email' => 'fatima@gmail.com', 'phone' => '+933477338043', 'status' => 'pending'],
            ]),
        ]);
    }

    public function subAdmins()
    {
        return $this->adminView('settings.sub-admins.index', [
            'pageTitle' => __('admin.settings_pages.sub_admins'),
            'breadcrumb' => $this->settingsBreadcrumb([
                ['label' => __('admin.settings_pages.sub_admins')],
            ]),
            'admins' => collect([
                ['name' => 'Ali Yousaf', 'initial' => 'AY', 'tone' => 'pink', 'email' => 'ali@gmail.com', 'phone' => '03001234567', 'role' => 'accountant'],
                ['name' => 'Muhammad Asif', 'initial' => 'MA', 'tone' => 'red', 'email' => 'asif@gmail.com', 'phone' => '03111234567', 'role' => 'teacher'],
                ['name' => 'Sara Ahmed', 'initial' => 'SA', 'tone' => 'blue', 'email' => 'sara@gmail.com', 'phone' => '03221234567', 'role' => 'Staff'],
            ]),
        ]);
    }

    public function createSubAdmin()
    {
        return $this->adminView('settings.sub-admins.create', [
            'pageTitle' => __('admin.settings_pages.create_sub_admin'),
            'breadcrumb' => $this->settingsBreadcrumb([
                ['label' => __('admin.settings_pages.sub_admins'), 'url' => route('admin.settings.sub-admins')],
                ['label' => __('admin.students.add_short')],
            ]),
            'modules' => [
                ['name' => 'Students', 'perms' => ['full', 'view', 'add_edit_delete']],
                ['name' => 'Staff', 'perms' => ['full', 'view', 'add_edit_delete']],
                ['name' => 'Classes', 'perms' => ['full', 'view', 'add_edit']],
                ['name' => 'Attendance', 'perms' => ['full', 'view', 'add_edit']],
                ['name' => 'Ledger', 'perms' => ['full', 'view']],
                ['name' => 'Fees', 'perms' => ['full', 'view', 'stats']],
                ['name' => 'Reports', 'perms' => ['full', 'view']],
                ['name' => 'Exams', 'perms' => ['full', 'view', 'add_edit_delete']],
                ['name' => 'Chat', 'perms' => ['full', 'view']],
                ['name' => 'Announcements', 'perms' => ['full', 'view', 'add', 'delete']],
                ['name' => 'School Info', 'perms' => ['full', 'view', 'edit']],
                ['name' => 'Employees', 'perms' => ['full', 'view', 'add_edit']],
                ['name' => 'Sessions', 'perms' => ['full', 'view']],
            ],
        ]);
    }

    public function updateProfile(UpdateSchoolProfileRequest $request)
    {
        $admin = auth('admin')->user();
        $school = $admin->school;

        if ($school) {
            $school->update($request->validated());
        }

        return back()->with('success', __('admin.settings.profile_saved'));
    }

    public function storeBranch(StoreBranchRequest $request)
    {
        $admin = auth('admin')->user();
        $admin->school?->branches()->create($request->validated());

        return back()->with('success', __('admin.settings.branch_created'));
    }

    public function destroyBranch(Branch $branch)
    {
        $this->authorizeBranch($branch);
        $branch->delete();

        return back()->with('success', __('admin.settings.branch_deleted'));
    }

    public function storeSession(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
        ]);

        $school = auth('admin')->user()->school;
        $school?->academicSessions()->create(array_merge($data, ['is_active' => false]));

        return back()->with('success', __('admin.settings.session_created'));
    }

    protected function authorizeBranch(Branch $branch): void
    {
        abort_unless(
            auth('admin')->user()->school_id === $branch->school_id,
            403
        );
    }
}
