<?php

namespace App\Http\Controllers\School;

use App\Http\Requests\StoreBranchRequest;
use App\Http\Requests\UpdateBranchRequest;
use App\Http\Requests\UpdateSchoolProfileRequest;
use App\Models\AcademicSession;
use App\Models\Admin;
use App\Models\Branch;
use App\Models\Section;
use App\Models\Student;
use App\Support\SchoolPermissions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class SettingsController extends SchoolController
{
    private const DEFAULT_GRADES = [
        ['grade' => 'A+', 'min' => 90],
        ['grade' => 'A', 'min' => 80],
        ['grade' => 'B', 'min' => 70],
        ['grade' => 'C', 'min' => 60],
        ['grade' => 'D', 'min' => 50],
        ['grade' => 'F', 'min' => 0],
    ];

    protected function settingsBreadcrumb(array $extra = []): array
    {
        return array_merge([
            ['label' => __('school.students.overview'), 'url' => route('school.dashboard')],
            ['label' => __('school.menu.settings'), 'url' => route('school.settings.index')],
        ], $extra);
    }

    public function index()
    {
        $this->authorizeSuperAdmin();

        return $this->schoolView('settings.index', [
            'pageTitle' => __('school.menu.settings'),
            'breadcrumb' => $this->settingsBreadcrumb(),
        ]);
    }

    public function schoolInfo()
    {
        $this->authorizeSuperAdmin();
        $school = auth('school')->user()->school;
        $settings = $school?->settings ?? [];

        return $this->schoolView('settings.school-info', [
            'pageTitle' => __('school.settings_pages.school_information'),
            'breadcrumb' => $this->settingsBreadcrumb([
                ['label' => __('school.settings_pages.school_information')],
            ]),
            'school' => $school,
            'subscription' => $school?->subscription?->loadMissing('plan'),
            'grades' => $settings['grades'] ?? self::DEFAULT_GRADES,
            'invoice' => [
                'style' => $settings['invoice_style'] ?? 'Classic',
                'fee_collection_date' => $settings['fee_collection_date'] ?? 5,
                'challan_expiry' => $settings['challan_expiry'] ?? 15,
                'show_logo' => $settings['show_logo_invoices'] ?? true,
            ],
        ]);
    }

    public function updateSchoolInfo(Request $request): RedirectResponse
    {
        $this->authorizeSuperAdmin();
        $school = auth('school')->user()->school;
        abort_unless($school, 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'whatsapp' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:500'],
            'status' => ['nullable', 'string', 'in:active,inactive'],
            'logo' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('logo')) {
            if ($school->logo) {
                Storage::disk('public')->delete($school->logo);
            }
            $data['logo'] = $request->file('logo')->store('schools/logos', 'public');
        }

        $school->update($data);

        return back()->with('success', __('school.settings.profile_saved'));
    }

    public function updateSubdomain(Request $request): RedirectResponse
    {
        $school = auth('school')->user()->school;
        abort_unless($school, 404);

        $data = $request->validate([
            'subdomain' => ['required', 'string', 'max:100', 'alpha_dash', Rule::unique('schools', 'subdomain')->ignore($school->id)],
        ]);

        $school->update(['subdomain' => strtolower($data['subdomain'])]);

        return back()->with('success', __('school.settings_pages.slug_saved'));
    }

    public function updateInvoicing(Request $request): RedirectResponse
    {
        $school = auth('school')->user()->school;
        abort_unless($school, 404);

        $data = $request->validate([
            'invoice_style' => ['required', 'string', 'in:Classic,Modern'],
            'fee_collection_date' => ['required', 'integer', 'min:1', 'max:28'],
            'challan_expiry' => ['required', 'integer', 'min:1', 'max:90'],
            'show_logo_invoices' => ['nullable', 'boolean'],
        ]);

        $settings = $school->settings ?? [];
        $settings['invoice_style'] = $data['invoice_style'];
        $settings['fee_collection_date'] = (int) $data['fee_collection_date'];
        $settings['challan_expiry'] = (int) $data['challan_expiry'];
        $settings['show_logo_invoices'] = $request->boolean('show_logo_invoices');
        $school->update(['settings' => $settings]);

        return back()->with('success', __('school.settings_pages.invoicing_saved'));
    }

    public function updateGrades(Request $request): RedirectResponse
    {
        $school = auth('school')->user()->school;
        abort_unless($school, 404);

        $data = $request->validate([
            'grades' => ['required', 'array', 'min:1'],
            'grades.*.grade' => ['required', 'string', 'max:10'],
            'grades.*.min' => ['required', 'integer', 'min:0', 'max:100'],
        ]);

        $settings = $school->settings ?? [];
        $settings['grades'] = collect($data['grades'])
            ->map(fn ($row) => ['grade' => $row['grade'], 'min' => (int) $row['min']])
            ->values()
            ->all();
        $school->update(['settings' => $settings]);

        return back()->with('success', __('school.settings_pages.grades_saved'));
    }

    public function sessions()
    {
        $this->authorizeSuperAdmin();
        $school = auth('school')->user()->school;
        $sessions = $school
            ? $school->academicSessions()->orderByDesc('is_active')->orderByDesc('start_date')->get()
            : collect();

        return $this->schoolView('settings.sessions.index', [
            'pageTitle' => __('school.settings_cards.sessions'),
            'breadcrumb' => $this->settingsBreadcrumb([
                ['label' => __('school.settings_cards.sessions')],
            ]),
            'total' => $sessions->count(),
            'sessions' => $sessions,
            'activeSession' => $sessions->firstWhere('is_active', true),
        ]);
    }

    public function sessionSections()
    {
        $schoolId = auth('school')->user()->school_id;

        $sections = Section::query()
            ->whereHas('schoolClass', fn ($q) => $q->where('school_id', $schoolId))
            ->with(['schoolClass:id,name'])
            ->withCount('students')
            ->orderBy('name')
            ->get();

        $totalStudents = (int) $sections->sum('students_count');

        return $this->schoolView('settings.sessions.sections', [
            'pageTitle' => __('school.settings_pages.sections'),
            'breadcrumb' => $this->settingsBreadcrumb([
                ['label' => __('school.settings_cards.sessions'), 'url' => route('school.settings.sessions')],
                ['label' => __('school.settings_pages.sections')],
            ]),
            'stats' => [
                'total' => $totalStudents,
                'passed' => 0,
                'failed' => 0,
                'pending' => $totalStudents,
            ],
            'sections' => $sections->map(fn (Section $section) => [
                'id' => $section->id,
                'name' => $section->name,
                'class' => $section->schoolClass?->name ?? '—',
                'students' => (int) $section->students_count,
                'results' => 0,
            ])->all(),
        ]);
    }

    public function sessionStudents(Request $request)
    {
        $schoolId = auth('school')->user()->school_id;
        $sectionId = $request->query('section');

        $sectionQuery = Section::query()
            ->whereHas('schoolClass', fn ($q) => $q->where('school_id', $schoolId))
            ->with('schoolClass')
            ->withCount('students');

        $section = $sectionId
            ? (clone $sectionQuery)->whereKey($sectionId)->first()
            : $sectionQuery->orderBy('id')->first();

        $students = $section
            ? Student::query()
                ->where('school_id', $schoolId)
                ->where('section_id', $section->id)
                ->with('family')
                ->latest('id')
                ->limit(500)
                ->get()
            : collect();

        $tones = ['blue', 'red', 'orange', 'violet', 'green', 'pink'];

        return $this->schoolView('settings.sessions.students', [
            'pageTitle' => __('school.settings_pages.students'),
            'breadcrumb' => $this->settingsBreadcrumb([
                ['label' => __('school.settings_cards.sessions'), 'url' => route('school.settings.sessions')],
                ['label' => __('school.settings_pages.sections'), 'url' => route('school.settings.sessions.sections')],
                ['label' => __('school.settings_pages.students')],
            ]),
            'context' => [
                'class' => $section?->schoolClass?->name ?? '—',
                'section' => $section?->name ?? '—',
                'date' => now()->format('d M Y'),
            ],
            'stats' => [
                'total' => $students->count(),
                'passed' => 0,
                'failed' => 0,
                'pending' => $students->count(),
            ],
            'students' => $students->values()->map(function (Student $student, int $index) use ($tones) {
                return [
                    'roll' => $student->roll_no ?: str_pad((string) $student->id, 4, '0', STR_PAD_LEFT),
                    'name' => $student->name,
                    'initial' => $student->initial,
                    'tone' => $tones[$index % count($tones)],
                    'email' => $student->family?->email ?? '—',
                    'phone' => $student->family?->phone ?? '—',
                    'status' => 'pending',
                ];
            }),
        ]);
    }

    public function updateSession(Request $request, AcademicSession $session): RedirectResponse
    {
        $school = auth('school')->user()->school;
        abort_unless($school && $session->school_id === $school->id, 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
        ]);

        $session->update($data);

        return back()->with('success', __('school.settings.session_updated'));
    }

    public function destroySession(AcademicSession $session): RedirectResponse
    {
        $school = auth('school')->user()->school;
        abort_unless($school && $session->school_id === $school->id, 403);

        if ($session->is_active) {
            return back()->with('error', __('school.settings.cannot_delete_active_session'));
        }

        $session->delete();

        return back()->with('success', __('school.settings.session_deleted'));
    }

    public function subAdmins()
    {
        $this->authorizeSuperAdmin();

        $schoolId = auth('school')->user()->school_id;
        $tones = ['pink', 'red', 'blue', 'green', 'orange', 'violet'];

        $admins = Admin::query()
            ->where('school_id', $schoolId)
            ->where('role', 'sub_admin')
            ->latest('id')
            ->limit(500)
            ->get()
            ->map(function (Admin $admin, int $index) use ($tones) {
                return [
                    'id' => $admin->id,
                    'name' => $admin->name,
                    'initial' => mb_strtoupper(mb_substr($admin->name, 0, 1)),
                    'tone' => $tones[$index % count($tones)],
                    'email' => $admin->email,
                    'phone' => $admin->phone ?? '—',
                    'role' => ucfirst(str_replace('_', ' ', $admin->role)),
                    'status' => $admin->status ?? 'active',
                ];
            });

        return $this->schoolView('settings.sub-admins.index', [
            'pageTitle' => __('school.settings_pages.sub_admins'),
            'breadcrumb' => $this->settingsBreadcrumb([
                ['label' => __('school.settings_pages.sub_admins')],
            ]),
            'admins' => $admins,
        ]);
    }

    public function createSubAdmin()
    {
        $this->authorizeSuperAdmin();

        return $this->schoolView('settings.sub-admins.create', [
            'pageTitle' => __('school.settings_pages.create_sub_admin'),
            'breadcrumb' => $this->settingsBreadcrumb([
                ['label' => __('school.settings_pages.sub_admins'), 'url' => route('school.settings.sub-admins')],
                ['label' => __('school.students.add_short')],
            ]),
            'admin' => null,
            'modules' => $this->permissionModules(),
        ]);
    }

    public function storeSubAdmin(Request $request): RedirectResponse
    {
        $this->authorizeSuperAdmin();

        $school = auth('school')->user()->school;
        abort_unless($school, 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:admins,email'],
            'phone' => ['nullable', 'string', 'max:50'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'status' => ['nullable', 'string', 'in:active,inactive'],
            'permissions' => ['nullable', 'array'],
        ]);

        Admin::query()->create([
            'school_id' => $school->id,
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => $data['password'],
            'role' => 'sub_admin',
            'status' => $data['status'] ?? 'active',
            'permissions' => $this->normalizePermissions($data['permissions'] ?? []),
            'country' => $school->country ?? 'AF',
            'currency' => $school->currency ?? 'AFN',
        ]);

        return redirect()->route('school.settings.sub-admins')
            ->with('success', __('school.settings_pages.employee_created'));
    }

    public function editSubAdmin(int $admin)
    {
        $this->authorizeSuperAdmin();
        $model = $this->findSubAdmin($admin);

        return $this->schoolView('settings.sub-admins.create', [
            'pageTitle' => __('school.settings_pages.edit_sub_admin'),
            'breadcrumb' => $this->settingsBreadcrumb([
                ['label' => __('school.settings_pages.sub_admins'), 'url' => route('school.settings.sub-admins')],
                ['label' => __('school.settings_pages.edit_sub_admin')],
            ]),
            'admin' => $model,
            'modules' => $this->permissionModules(),
        ]);
    }

    public function updateSubAdmin(Request $request, int $admin): RedirectResponse
    {
        $this->authorizeSuperAdmin();
        $model = $this->findSubAdmin($admin);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('admins', 'email')->ignore($model->id)],
            'phone' => ['nullable', 'string', 'max:50'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
            'status' => ['nullable', 'string', 'in:active,inactive'],
            'permissions' => ['nullable', 'array'],
        ]);

        $payload = [
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'status' => $data['status'] ?? $model->status,
            'permissions' => $this->normalizePermissions($data['permissions'] ?? []),
        ];

        if (! empty($data['password'])) {
            $payload['password'] = $data['password'];
        }

        $model->update($payload);

        return redirect()->route('school.settings.sub-admins')
            ->with('success', __('school.settings_pages.employee_updated'));
    }

    public function destroySubAdmin(int $admin): RedirectResponse
    {
        $this->authorizeSuperAdmin();
        $model = $this->findSubAdmin($admin);
        $model->delete();

        return redirect()->route('school.settings.sub-admins')
            ->with('success', __('school.settings_pages.employee_deleted'));
    }

    public function updateProfile(UpdateSchoolProfileRequest $request)
    {
        $this->authorizeSuperAdmin();
        $admin = auth('school')->user();
        $school = $admin->school;

        if ($school) {
            $data = $request->safe()->except('logo');

            if ($request->hasFile('logo')) {
                if ($school->logo) {
                    Storage::disk('public')->delete($school->logo);
                }

                $data['logo'] = $request->file('logo')->store('schools/logos', 'public');
            }

            $school->update($data);
        }

        return back()->with('success', __('school.settings.profile_saved'));
    }

    public function storeBranch(StoreBranchRequest $request)
    {
        $admin = auth('school')->user();
        $admin->school?->branches()->create($request->validated());

        return back()->with('success', __('school.settings.branch_created'));
    }

    public function updateBranch(UpdateBranchRequest $request, Branch $branch)
    {
        $this->authorizeBranch($branch);
        $branch->update($request->validated());

        return back()->with('success', __('school.settings.branch_updated'));
    }

    public function destroyBranch(Branch $branch)
    {
        $this->authorizeBranch($branch);
        $branch->delete();

        return back()->with('success', __('school.settings.branch_deleted'));
    }

    public function storeSession(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $school = auth('school')->user()->school;
        if (! $school) {
            return back()->with('error', __('common.messages.error'));
        }

        $isActive = $request->boolean('is_active');

        DB::transaction(function () use ($school, $data, $isActive) {
            if ($isActive) {
                $school->academicSessions()->update(['is_active' => false]);
            }

            $school->academicSessions()->create([
                'title' => $data['title'],
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
                'is_active' => $isActive,
            ]);
        });

        return back()->with('success', __('school.settings.session_created'));
    }

    public function activateSession(AcademicSession $session)
    {
        $school = auth('school')->user()->school;
        abort_unless($school && $session->school_id === $school->id, 403);

        DB::transaction(function () use ($school, $session) {
            $school->academicSessions()->update(['is_active' => false]);
            $session->update(['is_active' => true]);
        });

        return back()->with('success', __('school.settings.session_activated'));
    }

    protected function authorizeBranch(Branch $branch): void
    {
        abort_unless(
            auth('school')->user()->school_id === $branch->school_id,
            403
        );
    }

    protected function authorizeSuperAdmin(): void
    {
        abort_unless(auth('school')->user()?->isSuperAdmin(), 403, __('school.settings_pages.permission_denied'));
    }

    protected function findSubAdmin(int $id): Admin
    {
        $schoolId = auth('school')->user()->school_id;

        return Admin::query()
            ->where('school_id', $schoolId)
            ->where('role', 'sub_admin')
            ->whereKey($id)
            ->firstOrFail();
    }

    protected function permissionModules(): array
    {
        return SchoolPermissions::modules();
    }

    protected function normalizePermissions(array $permissions): array
    {
        $allowedModules = collect(SchoolPermissions::modules())->pluck('key')->all();
        $allowedByModule = collect(SchoolPermissions::modules())
            ->mapWithKeys(fn (array $m) => [$m['key'] => $m['perms']])
            ->all();

        $normalized = [];

        foreach ($permissions as $module => $perms) {
            if (! is_array($perms) || ! in_array($module, $allowedModules, true)) {
                continue;
            }

            $allowed = $allowedByModule[$module] ?? [];
            $clean = array_values(array_unique(array_filter(
                $perms,
                fn ($p) => is_string($p) && in_array($p, $allowed, true)
            )));

            if ($clean !== []) {
                $normalized[$module] = $clean;
            }
        }

        return $normalized;
    }
}
