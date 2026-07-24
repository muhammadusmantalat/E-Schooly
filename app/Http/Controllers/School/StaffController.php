<?php

namespace App\Http\Controllers\School;

use App\Http\Requests\StoreStaffRequest;
use App\Http\Requests\UpdateStaffRequest;
use App\Models\Teacher;
use App\Models\TeacherTransaction;
use App\Services\School\StaffService;
use App\Support\SchoolContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StaffController extends SchoolController
{
    public function __construct(protected StaffService $staffService)
    {
    }

    public function index(Request $request)
    {
        $schoolId = SchoolContext::requireSchoolId();
        $data = $this->staffService->indexData($schoolId, $request->query('q'));

        return $this->schoolView('staff.index', array_merge([
            'pageTitle' => __('school.menu.staff'),
            'breadcrumb' => [
                ['label' => __('school.students.overview'), 'url' => route('school.dashboard')],
                ['label' => __('school.menu.staff')],
            ],
        ], $data));
    }

    public function create()
    {
        return $this->schoolView('staff.create', $this->formData([
            'pageTitle' => __('school.staff.add_title'),
            'breadcrumb' => [
                ['label' => __('school.students.overview'), 'url' => route('school.dashboard')],
                ['label' => __('school.menu.staff'), 'url' => route('school.staff.index')],
                ['label' => __('school.students.add_short')],
            ],
            'staff' => null,
            'formAction' => route('school.staff.store'),
            'formMethod' => 'POST',
            'submitLabel' => __('school.modules.add_staff'),
        ]));
    }

    public function store(StoreStaffRequest $request): RedirectResponse
    {
        $this->staffService->persist($request);

        return redirect()
            ->route('school.staff.index')
            ->with('success', __('school.staff.created'));
    }

    public function show(Teacher $staff)
    {
        $this->authorizeStaff($staff);
        $staff->load(['transactions' => fn ($q) => $q->latest()->with('creator')]);

        $admin = auth('school')->user();
        $currency = \App\Support\Currency::resolve(
            $admin?->school?->currency ?? $admin?->currency,
            $admin?->school?->country ?? $admin?->country
        );
        $transactions = $staff->transactions->map(function (TeacherTransaction $tx) use ($currency) {
            $isOut = $tx->type === 'withdrawal';
            $amount = number_format((float) $tx->amount, 0).' '.$currency;

            return [
                'created_by' => $tx->creator?->name ?? 'eSchool',
                'amount' => $isOut ? '-'.$amount : $amount,
                'amount_tone' => $isOut ? 'danger' : 'success',
                'reason' => $tx->reason ?: '—',
                'type' => ucfirst($tx->type),
                'document' => $tx->attachment ? basename($tx->attachment) : __('school.staff.no_document'),
            ];
        });

        $staff->balance = $staff->balance();

        return $this->schoolView('staff.show', [
            'pageTitle' => __('school.staff.detail_title'),
            'breadcrumb' => [
                ['label' => __('school.students.overview'), 'url' => route('school.dashboard')],
                ['label' => __('school.menu.staff'), 'url' => route('school.staff.index')],
                ['label' => $staff->name],
            ],
            'staff' => $staff,
            'transactions' => $transactions,
        ]);
    }

    public function edit(Teacher $staff)
    {
        $this->authorizeStaff($staff);

        return $this->schoolView('staff.create', $this->formData([
            'pageTitle' => __('school.staff.edit_title'),
            'breadcrumb' => [
                ['label' => __('school.students.overview'), 'url' => route('school.dashboard')],
                ['label' => __('school.menu.staff'), 'url' => route('school.staff.index')],
                ['label' => __('common.buttons.edit')],
            ],
            'staff' => $staff,
            'formAction' => route('school.staff.update', $staff),
            'formMethod' => 'PUT',
            'submitLabel' => __('common.buttons.save'),
        ]));
    }

    public function update(UpdateStaffRequest $request, Teacher $staff): RedirectResponse
    {
        $this->authorizeStaff($staff);
        $this->staffService->persist($request, $staff);

        return redirect()
            ->route('school.staff.index')
            ->with('success', __('school.staff.updated'));
    }

    public function destroy(Request $request, Teacher $staff): RedirectResponse
    {
        $this->authorizeStaff($staff);
        $this->staffService->delete($staff);

        return redirect()
            ->route('school.staff.index')
            ->with('success', __('school.staff.deleted'));
    }

    public function terminate(Request $request, Teacher $staff): RedirectResponse
    {
        $this->authorizeStaff($staff);

        $staff->update(['status' => 'inactive']);

        return redirect()
            ->route('school.staff.index')
            ->with('success', __('school.staff.terminated_msg'));
    }

    public function giveMoney(Request $request, Teacher $staff): RedirectResponse
    {
        return $this->recordTransaction($request, $staff, 'payment');
    }

    public function takeMoney(Request $request, Teacher $staff): RedirectResponse
    {
        return $this->recordTransaction($request, $staff, 'withdrawal');
    }

    protected function recordTransaction(Request $request, Teacher $staff, string $type): RedirectResponse
    {
        $this->authorizeStaff($staff);

        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
            'reason' => ['nullable', 'string', 'max:255'],
            'attachment' => ['nullable', 'file', 'max:5120', 'mimes:jpeg,jpg,png,gif,pdf'],
        ]);

        $admin = auth('school')->user();
        $path = null;

        if ($request->hasFile('attachment')) {
            $path = $request->file('attachment')->store('staff/transactions', 'public');
        }

        TeacherTransaction::create([
            'school_id' => $admin->school_id,
            'teacher_id' => $staff->id,
            'created_by' => $admin->id,
            'type' => $type,
            'amount' => $data['amount'],
            'reason' => $data['reason'] ?? ($type === 'withdrawal' ? 'Withdrawal' : 'Payment'),
            'attachment' => $path,
        ]);

        return redirect()
            ->route('school.staff.show', $staff)
            ->with('success', __('school.staff.payment_recorded'));
    }

    protected function authorizeStaff(Teacher $staff): void
    {
        abort_unless(
            (int) $staff->school_id === (int) auth('school')->user()->school_id,
            404
        );
    }

    protected function formData(array $extra = []): array
    {
        $schoolId = (int) (auth('school')->user()->school_id ?? 0);
        $options = $schoolId
            ? app(\App\Services\School\SchoolOptionsService::class)->forSchool($schoolId)
            : [];

        return array_merge([
            'roles' => $options['roles'] ?? [
                'teacher' => 'Teacher',
                'admin' => 'Admin',
                'accountant' => 'Accountant',
                'other' => 'Other',
            ],
            'classes' => $options['classes'] ?? collect(),
            'subjects' => $options['subjects'] ?? collect(),
            'schoolClasses' => $options['schoolClasses'] ?? collect(),
            'branches' => $options['branches'] ?? collect(),
        ], $extra);
    }
}
