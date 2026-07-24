<?php

namespace App\Http\Controllers\School;

use App\Models\Branch;
use App\Models\FeePayment;

class DashboardController extends SchoolController
{
    public function index()
    {
        $admin = auth('school')->user();
        $school = $admin->school;
        $branches = $school ? $school->branches()->latest()->get() : collect();
        $sessions = $school
            ? $school->academicSessions()->orderByDesc('is_active')->orderByDesc('start_date')->get()
            : collect();
        $subscription = $school?->subscription?->load('plan');

        $stats = [
            'students' => $school ? $school->students()->count() : 0,
            'teachers' => $school ? $school->teachers()->count() : 0,
            'branches' => $branches->count(),
            'monthly_revenue' => $school ? $this->monthlyRevenue((int) $school->id) : 0,
        ];

        return $this->schoolView('dashboard.index', [
            'pageTitle' => '',
            'breadcrumb' => [],
            'hideSidebar' => true,
            'school' => $school,
            'branches' => $branches,
            'sessions' => $sessions,
            'subscription' => $subscription,
            'stats' => $stats,
        ]);
    }

    public function branch(Branch $branch)
    {
        $this->authorizeBranch($branch);

        return $this->schoolView('dashboard.branch', [
            'pageTitle' => '',
            'breadcrumb' => [],
            'hidePageHead' => true,
            'branch' => $branch,
        ]);
    }

    protected function authorizeBranch(Branch $branch): void
    {
        abort_unless(
            auth('school')->user()->school_id === $branch->school_id,
            403
        );
    }

    protected function monthlyRevenue(int $schoolId): float
    {
        return (float) FeePayment::query()
            ->whereHas('feeCharge', fn ($q) => $q->where('school_id', $schoolId))
            ->whereMonth('paid_at', now()->month)
            ->whereYear('paid_at', now()->year)
            ->sum('amount');
    }
}
