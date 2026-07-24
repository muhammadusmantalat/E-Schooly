<?php

namespace App\Http\Controllers\Teacher;

use App\Services\Teacher\TeacherAttendanceService;
use App\Support\SchoolContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AttendanceController extends TeacherBaseController
{
    public function __construct(
        private readonly TeacherAttendanceService $attendanceService,
    ) {}

    public function index(Request $request)
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        $data = $this->attendanceService->indexData(
            $teacher,
            $request->query('date'),
            $request->integer('class_id') ?: null,
            $request->integer('section_id') ?: null,
            $request->query('search'),
        );

        return $this->teacherView('attendance.index', [
            'pageTitle' => __('teacher.attendance.title'),
            'breadcrumb' => $this->teacherBreadcrumb([
                ['label' => __('teacher.attendance.title')],
            ]),
            'stats' => $data['stats'],
            'rows' => $data['rows'],
            'attendanceDate' => $data['date'],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        $validated = $request->validate([
            'date' => ['required', 'date'],
            'attendance' => ['nullable', 'array'],
            'attendance.*' => ['required', 'in:present,absent,leave,late'],
            'remarks' => ['nullable', 'array'],
            'remarks.*' => ['nullable', 'string', 'max:255'],
        ]);

        $saved = $this->attendanceService->saveAttendance(
            $teacher,
            $validated['date'],
            $validated['attendance'] ?? [],
            $validated['remarks'] ?? [],
        );

        return redirect()
            ->route('teacher.attendance.index', ['date' => $validated['date']])
            ->with('success', __('teacher.attendance.saved', ['count' => $saved]));
    }
}
