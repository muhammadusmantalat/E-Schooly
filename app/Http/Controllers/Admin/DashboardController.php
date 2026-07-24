<?php

namespace App\Http\Controllers\Admin;

use App\Models\ContactMessage;
use App\Models\Plan;
use App\Models\School;
use App\Models\Subscription;

class DashboardController extends AdminController
{
    public function index()
    {
        $stats = [
            'schools' => School::query()->count(),
            'plans' => Plan::query()->count(),
            'earnings' => (float) Subscription::query()->sum('amount_paid'),
        ];

        $recentSchools = School::query()
            ->with('subscription.plan')
            ->latest()
            ->limit(5)
            ->get();

        $recentContacts = ContactMessage::query()
            ->latest()
            ->limit(5)
            ->get();

        return $this->adminView('dashboard.index', [
            'pageTitle' => __('admin.dashboard.title'),
            'breadcrumb' => [
                ['label' => __('admin.menu.dashboard')],
            ],
            'stats' => $stats,
            'recentSchools' => $recentSchools,
            'recentContacts' => $recentContacts,
        ]);
    }
}
