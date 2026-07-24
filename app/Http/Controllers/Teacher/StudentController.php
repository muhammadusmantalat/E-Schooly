<?php

namespace App\Http\Controllers\Teacher;

use App\Services\Teacher\TeacherStudentService;
use App\Support\SchoolContext;
use Illuminate\Http\Request;

class StudentController extends TeacherBaseController
{
    public function __construct(
        private readonly TeacherStudentService $studentService,
    ) {}

    public function index(Request $request)
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        if ($request->boolean('export')) {
            return $this->studentService->exportCsv(
                $teacher,
                $request->query('search') ?: $request->query('q'),
                $request->query('class')
            );
        }

        $data = $this->studentService->indexData(
            $teacher,
            $request->query('search') ?: $request->query('q'),
            $request->query('class')
        );

        return $this->teacherView('students.index', [
            'pageTitle' => __('teacher.students.my_students'),
            'breadcrumb' => $this->teacherBreadcrumb([
                ['label' => __('teacher.students.my_students')],
            ]),
            'activeTab' => $request->query('tab', 'students'),
            ...$data,
        ]);
    }
}
