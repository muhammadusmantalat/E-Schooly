<?php

namespace App\View\Composers;

use Illuminate\View\View;

class AdminViewComposer
{
    public function compose(View $view): void
    {
        $admin = auth('admin')->user();
        $school = $admin?->school;
        $subscription = $school?->subscription?->load('plan');
        $sessions = $school?->academicSessions()->orderByDesc('is_active')->orderByDesc('start_date')->get() ?? collect();

        $activeSession = $sessions->firstWhere('is_active', true);

        $daysRemaining = 0;
        $daysTotal = 0;
        $daysUsed = 0;

        if ($subscription) {
            $startsAt = $subscription->starts_at->copy()->startOfDay();
            $expiresAt = $subscription->expires_at->copy()->startOfDay();
            $today = now()->startOfDay();

            $daysTotal = max(1, (int) $startsAt->diffInDays($expiresAt));
            $daysUsed = min($daysTotal, (int) $startsAt->diffInDays($today));
            $daysRemaining = max(0, (int) $today->diffInDays($expiresAt, false));
        }

        $view->with([
            'currentPlan' => $subscription?->plan?->name ?? __('admin.subscription.plan'),
            'academicYears' => $sessions->pluck('title')->all(),
            'currentAcademicYear' => $activeSession?->title ?? ($sessions->first()?->title),
            'adminUser' => $admin,
            'adminSchool' => $school,
            'adminSubscription' => $subscription,
            'subscriptionDaysRemaining' => $daysRemaining,
            'subscriptionDaysTotal' => $daysTotal,
            'subscriptionDaysUsed' => $daysUsed,
        ]);
    }
}
