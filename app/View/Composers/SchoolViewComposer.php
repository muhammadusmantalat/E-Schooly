<?php

namespace App\View\Composers;

use App\Support\SchoolPermissions;
use Illuminate\View\View;

class SchoolViewComposer
{
    public function compose(View $view): void
    {
        $admin = auth('school')->user();
        $school = $admin?->school;
        $subscription = $school?->subscription?->load('plan');
        $sessions = $school?->academicSessions()->orderByDesc('is_active')->orderByDesc('start_date')->get() ?? collect();

        $activeSession = $sessions->firstWhere('is_active', true);

        $schoolCurrency = \App\Support\Currency::resolve(
            $school?->currency ?? $admin?->currency,
            $school?->country ?? $admin?->country
        );

        if ($school && $school->currency !== $schoolCurrency) {
            $school->forceFill(['currency' => $schoolCurrency])->saveQuietly();
        }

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

        $isSchoolOwner = (bool) $admin?->isSuperAdmin();
        $schoolPermUi = [
            'isOwner' => $isSchoolOwner,
            'pathModules' => SchoolPermissions::pathModules(),
            'modules' => [],
        ];

        if ($admin) {
            foreach (SchoolPermissions::modules() as $module) {
                $key = $module['key'];
                $schoolPermUi['modules'][$key] = [
                    'view' => $admin->canDo($key, 'view'),
                    'create' => $admin->canDo($key, 'create'),
                    'edit' => $admin->canDo($key, 'edit'),
                    'delete' => $admin->canDo($key, 'delete'),
                ];
            }
            $schoolPermUi['modules']['settings'] = [
                'view' => $isSchoolOwner,
                'create' => $isSchoolOwner,
                'edit' => $isSchoolOwner,
                'delete' => $isSchoolOwner,
            ];
            $schoolPermUi['modules']['dashboard'] = [
                'view' => true,
                'create' => $isSchoolOwner,
                'edit' => $isSchoolOwner,
                'delete' => $isSchoolOwner,
            ];
        }

        $view->with([
            'currentPlan' => $subscription?->plan?->name ?? __('school.subscription.plan'),
            'academicYears' => $sessions->pluck('title')->all(),
            'currentAcademicYear' => $activeSession?->title ?? ($sessions->first()?->title),
            'adminUser' => $admin,
            'adminSchool' => $school,
            'adminSubscription' => $subscription,
            'subscriptionDaysRemaining' => $daysRemaining,
            'subscriptionDaysTotal' => $daysTotal,
            'subscriptionDaysUsed' => $daysUsed,
            'schoolCurrency' => $schoolCurrency,
            'isSchoolOwner' => $isSchoolOwner,
            'schoolPermUi' => $schoolPermUi,
        ]);
    }
}
