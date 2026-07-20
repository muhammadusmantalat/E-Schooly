<?php

namespace App\Http\Controllers\Admin;

class FinanceController extends AdminController
{
    public function index()
    {
        return $this->adminView('finance.index', [
            'pageTitle' => __('admin.menu.finance'),
            'breadcrumb' => [
                ['label' => __('admin.students.overview'), 'url' => route('admin.dashboard')],
                ['label' => __('admin.menu.finance')],
            ],
            'stats' => [
                'remaining' => 0,
                'collected' => 800,
                'fine_pending' => '1k',
            ],
            'months' => [
                ['month' => 'November', 'status' => 100, 'paid' => 800, 'remaining' => 0],
            ],
        ]);
    }
}
