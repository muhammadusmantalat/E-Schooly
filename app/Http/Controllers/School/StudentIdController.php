<?php

namespace App\Http\Controllers\School;

use App\Services\School\IdCardService;
use App\Support\SchoolContext;
use Illuminate\Http\Request;

class StudentIdController extends SchoolController
{
    public function __construct(protected IdCardService $idCardService)
    {
    }

    public function index(Request $request)
    {
        $data = $this->idCardService->studentsData(
            SchoolContext::requireSchoolId(),
            $request->query('q')
        );

        return $this->schoolView('student-ids.index', array_merge([
            'pageTitle' => __('school.student_ids.title'),
            'breadcrumb' => [
                ['label' => __('school.students.overview'), 'url' => route('school.dashboard')],
                ['label' => __('school.student_ids.title')],
            ],
        ], $data));
    }
}
