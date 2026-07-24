<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\Services\PlatformSchoolServiceInterface;
use App\Http\Requests\Admin\StoreSchoolRequest;
use App\Http\Requests\Admin\UpdateSchoolRequest;
use App\Models\Plan;
use App\Models\School;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SchoolController extends AdminController
{
    public function __construct(
        private readonly PlatformSchoolServiceInterface $schools,
    ) {
    }

    public function index(Request $request)
    {
        $schools = $this->schools->paginate([
            'search' => $request->string('q')->toString(),
            'country' => $request->string('country')->toString(),
        ]);

        return $this->adminView('schools.index', [
            'pageTitle' => __('admin.schools.title'),
            'breadcrumb' => [
                ['label' => __('admin.menu.dashboard'), 'url' => route('admin.dashboard')],
                ['label' => __('admin.menu.schools')],
            ],
            'schools' => $schools,
            'filters' => [
                'q' => $request->string('q')->toString(),
                'country' => $request->string('country')->toString(),
            ],
        ]);
    }

    public function create()
    {
        return $this->adminView('schools.create', [
            'pageTitle' => __('admin.schools.create'),
            'breadcrumb' => [
                ['label' => __('admin.menu.dashboard'), 'url' => route('admin.dashboard')],
                ['label' => __('admin.menu.schools'), 'url' => route('admin.schools.index')],
                ['label' => __('admin.schools.create')],
            ],
            'plans' => Plan::query()->orderBy('price_afn')->get(),
        ]);
    }

    public function store(StoreSchoolRequest $request): RedirectResponse
    {
        $school = $this->schools->create($request->validated());

        return redirect()
            ->route('admin.schools.show', $school)
            ->with('success', __('admin.schools.created'));
    }

    public function show(School $school)
    {
        $school->load(['subscription.plan', 'branches', 'admins', 'activeSession']);
        $school->loadCount(['branches', 'admins', 'students', 'teachers']);

        return $this->adminView('schools.show', [
            'pageTitle' => $school->name,
            'breadcrumb' => [
                ['label' => __('admin.menu.dashboard'), 'url' => route('admin.dashboard')],
                ['label' => __('admin.menu.schools'), 'url' => route('admin.schools.index')],
                ['label' => $school->name],
            ],
            'school' => $school,
        ]);
    }

    public function edit(School $school)
    {
        $school->load('subscription');

        return $this->adminView('schools.edit', [
            'pageTitle' => __('admin.schools.edit'),
            'breadcrumb' => [
                ['label' => __('admin.menu.dashboard'), 'url' => route('admin.dashboard')],
                ['label' => __('admin.menu.schools'), 'url' => route('admin.schools.index')],
                ['label' => $school->name, 'url' => route('admin.schools.show', $school)],
                ['label' => __('admin.schools.edit')],
            ],
            'school' => $school,
            'plans' => Plan::query()->orderBy('price_afn')->get(),
        ]);
    }

    public function update(UpdateSchoolRequest $request, School $school): RedirectResponse
    {
        $this->schools->update($school, $request->validated());

        return redirect()
            ->route('admin.schools.show', $school)
            ->with('success', __('admin.schools.updated'));
    }

    public function destroy(School $school): RedirectResponse
    {
        $this->schools->delete($school);

        return redirect()
            ->route('admin.schools.index')
            ->with('success', __('admin.schools.deleted'));
    }
}
