<?php

namespace App\Http\Controllers\Teacher;

use App\Services\Teacher\TeacherClassService;
use App\Support\SchoolContext;

class ClassController extends TeacherBaseController
{
    public function __construct(
        private readonly TeacherClassService $classService,
    ) {}

    public function index()
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        $teacher->loadMissing('school:id,name');
        $data = $this->classService->indexData($teacher);

        return $this->teacherView('classes.index', [
            'pageTitle' => __('teacher.classes.title'),
            'breadcrumb' => $this->teacherBreadcrumb([
                ['label' => __('teacher.classes.title')],
            ]),
            ...$data,
        ]);
    }
}
