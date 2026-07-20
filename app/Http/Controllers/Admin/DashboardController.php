<?php

namespace App\Http\Controllers\Admin;

use App\Models\Branch;

class DashboardController extends AdminController
{
    public function index()
    {
        $admin = auth('admin')->user();
        $school = $admin->school;
        $branches = $school ? $school->branches()->latest()->get() : collect();
        $sessions = $school
            ? $school->academicSessions()->orderByDesc('is_active')->orderByDesc('start_date')->get()
            : collect();
        $subscription = $school?->subscription?->load('plan');

        return $this->adminView('dashboard.index', [
            'pageTitle' => '',
            'breadcrumb' => [],
            'hideSidebar' => true,
            'school' => $school,
            'branches' => $branches,
            'sessions' => $sessions,
            'subscription' => $subscription,
        ]);
    }

    public function branch(Branch $branch)
    {
        $this->authorizeBranch($branch);

        return $this->adminView('dashboard.branch', [
            'pageTitle' => '',
            'breadcrumb' => [],
            'hidePageHead' => true,
            'branch' => $branch,
        ]);
    }

    protected function authorizeBranch(Branch $branch): void
    {
        abort_unless(
            auth('admin')->user()->school_id === $branch->school_id,
            403
        );
    }
}
