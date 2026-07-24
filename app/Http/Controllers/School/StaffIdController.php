<?php

namespace App\Http\Controllers\School;

use App\Services\School\IdCardService;
use App\Support\SchoolContext;
use Illuminate\Http\Request;

class StaffIdController extends SchoolController
{
    public function __construct(protected IdCardService $idCardService)
    {
    }

    public function index(Request $request)
    {
        $data = $this->idCardService->staffData(
            SchoolContext::requireSchoolId(),
            $request->query('q')
        );

        return $this->schoolView('staff-ids.index', array_merge([
            'pageTitle' => __('school.staff_ids.title'),
            'breadcrumb' => [
                ['label' => __('school.students.overview'), 'url' => route('school.dashboard')],
                ['label' => __('school.staff_ids.title')],
            ],
        ], $data));
    }
}
