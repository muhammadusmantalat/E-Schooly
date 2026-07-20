<?php

namespace App\Http\Controllers\Admin;

class LedgerController extends AdminController
{
    public function index()
    {
        return $this->adminView('ledger.index', [
            'pageTitle' => __('admin.menu.ledger'),
            'breadcrumb' => [
                ['label' => __('admin.students.overview'), 'url' => route('admin.dashboard')],
                ['label' => __('admin.menu.ledger')],
            ],
            'summary' => [
                'balance' => 1000,
                'income' => 1698,
                'expenses' => 698,
                'profit_total' => 2324,
            ],
            'transactions' => [
                ['date' => '17 Feb 2026 12:55 PM', 'amount' => 600, 'created_by' => 'eSchool', 'payment_type' => 'Cash', 'type' => 'outgoing', 'reason' => 'Salary (T0001)', 'document' => 'No Document'],
                ['date' => '17 Feb 2026 11:30 AM', 'amount' => 500, 'created_by' => 'eSchool', 'payment_type' => 'Cash', 'type' => 'incoming', 'reason' => 'Admission Fee (S0001)', 'document' => 'No Document'],
                ['date' => '16 Feb 2026 03:15 PM', 'amount' => 698, 'created_by' => 'eSchool', 'payment_type' => 'Cash', 'type' => 'outgoing', 'reason' => 'Staff Salary', 'document' => 'No Document'],
                ['date' => '15 Feb 2026 09:00 AM', 'amount' => 1198, 'created_by' => 'eSchool', 'payment_type' => 'Cash', 'type' => 'incoming', 'reason' => 'Fee Collection', 'document' => 'No Document'],
            ],
            'counts' => ['all' => 4, 'incoming' => 3, 'outgoing' => 1],
        ]);
    }
}
