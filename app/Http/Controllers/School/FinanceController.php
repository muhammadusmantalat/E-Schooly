<?php

namespace App\Http\Controllers\School;

use App\Services\School\FinanceService;
use App\Support\SchoolContext;

class FinanceController extends SchoolController
{
    public function __construct(protected FinanceService $financeService)
    {
    }

    public function index()
    {
        $data = $this->financeService->indexData(SchoolContext::requireSchoolId());

        return $this->schoolView('finance.index', array_merge([
            'pageTitle' => __('school.menu.finance'),
            'breadcrumb' => [
                ['label' => __('school.students.overview'), 'url' => route('school.dashboard')],
                ['label' => __('school.menu.finance')],
            ],
        ], $data));
    }
}
