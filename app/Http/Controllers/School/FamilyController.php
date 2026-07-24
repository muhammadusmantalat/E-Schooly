<?php

namespace App\Http\Controllers\School;

use App\Models\Family;
use App\Services\School\FamilyService;
use App\Support\SchoolContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FamilyController extends SchoolController
{
    public function __construct(protected FamilyService $familyService)
    {
    }

    public function create()
    {
        return $this->schoolView('families.create', [
            'pageTitle' => __('school.families.add_title'),
            'breadcrumb' => [
                ['label' => __('school.students.overview'), 'url' => route('school.dashboard')],
                ['label' => __('school.families.title'), 'url' => route('school.students.index')],
                ['label' => __('school.students.add_short')],
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'father_name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'cnic' => ['nullable', 'string', 'max:50'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->familyService->store(SchoolContext::requireSchoolId(), [
            'guardian_name' => $data['father_name'],
            'email' => $data['email'] ?? null,
            'cnic' => $data['cnic'] ?? null,
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
        ]);

        return redirect()
            ->route('school.students.index')
            ->with('success', __('school.families.saved_preview'));
    }

    public function update(Request $request, Family $family): RedirectResponse
    {
        abort_unless((int) $family->school_id === SchoolContext::requireSchoolId(), 403);

        $data = $request->validate([
            'guardian_name' => ['sometimes', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'cnic' => ['nullable', 'string', 'max:50'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:1000'],
            'status' => ['nullable', 'in:active,inactive'],
        ]);

        $this->familyService->update($family, $data);

        return back()->with('success', __('school.families.saved_preview'));
    }

    public function destroy(Family $family): RedirectResponse
    {
        abort_unless((int) $family->school_id === SchoolContext::requireSchoolId(), 403);

        $this->familyService->delete($family);

        return back()->with('success', __('school.families.saved_preview'));
    }
}
