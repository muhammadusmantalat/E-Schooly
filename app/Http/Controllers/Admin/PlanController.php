<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\Services\PlanServiceInterface;
use App\Http\Requests\Admin\StorePlanRequest;
use App\Http\Requests\Admin\UpdatePlanRequest;
use App\Models\Plan;
use Illuminate\Http\RedirectResponse;

class PlanController extends AdminController
{
    public function __construct(
        private readonly PlanServiceInterface $plans,
    ) {
    }

    public function index()
    {
        return $this->adminView('plans.index', [
            'pageTitle' => __('admin.plans.title'),
            'breadcrumb' => [
                ['label' => __('admin.menu.dashboard'), 'url' => route('admin.dashboard')],
                ['label' => __('admin.menu.plans')],
            ],
            'plans' => $this->plans->all(),
        ]);
    }

    public function create()
    {
        return $this->adminView('plans.create', [
            'pageTitle' => __('admin.plans.create'),
            'breadcrumb' => [
                ['label' => __('admin.menu.dashboard'), 'url' => route('admin.dashboard')],
                ['label' => __('admin.menu.plans'), 'url' => route('admin.plans.index')],
                ['label' => __('admin.plans.create')],
            ],
        ]);
    }

    public function store(StorePlanRequest $request): RedirectResponse
    {
        $this->plans->create($request->validated());

        return redirect()
            ->route('admin.plans.index')
            ->with('success', __('admin.plans.created'));
    }

    public function edit(Plan $plan)
    {
        return $this->adminView('plans.edit', [
            'pageTitle' => __('admin.plans.edit'),
            'breadcrumb' => [
                ['label' => __('admin.menu.dashboard'), 'url' => route('admin.dashboard')],
                ['label' => __('admin.menu.plans'), 'url' => route('admin.plans.index')],
                ['label' => __('admin.plans.edit')],
            ],
            'plan' => $plan,
        ]);
    }

    public function update(UpdatePlanRequest $request, Plan $plan): RedirectResponse
    {
        $this->plans->update($plan, $request->validated());

        return redirect()
            ->route('admin.plans.index')
            ->with('success', __('admin.plans.updated'));
    }

    public function destroy(Plan $plan): RedirectResponse
    {
        $this->plans->delete($plan);

        return redirect()
            ->route('admin.plans.index')
            ->with('success', __('admin.plans.deleted'));
    }
}
