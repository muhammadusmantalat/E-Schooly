<?php

namespace App\Http\Controllers\Teacher;

use App\Services\Teacher\TeacherTimetableService;
use App\Support\SchoolContext;
use Illuminate\Http\Request;

class TimetableController extends TeacherBaseController
{
    public function __construct(
        private readonly TeacherTimetableService $timetableService,
    ) {}

    public function index(Request $request)
    {
        return $this->dailyIndex($request);
    }

    public function dailyIndex(Request $request)
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        $data = $this->timetableService->dailyData($teacher, $request->query('day'));

        return $this->teacherView('timetable.daily', [
            'pageTitle' => __('teacher.timetable.title'),
            'breadcrumb' => $this->teacherBreadcrumb([['label' => __('teacher.timetable.title')]]),
            ...$data,
        ]);
    }

    public function weeklyIndex()
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        $data = $this->timetableService->weeklyData($teacher);

        return $this->teacherView('timetable.weekly', [
            'pageTitle' => __('teacher.timetable.weekly_view'),
            'breadcrumb' => $this->teacherBreadcrumb([
                ['label' => __('teacher.timetable.title'), 'url' => route('teacher.timetable.index')],
                ['label' => __('teacher.timetable.weekly_view')],
            ]),
            ...$data,
        ]);
    }

    public function monthlyIndex()
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        $data = $this->timetableService->monthlyData($teacher);

        return $this->teacherView('timetable.monthly', [
            'pageTitle' => __('teacher.timetable.monthly_view'),
            'breadcrumb' => $this->teacherBreadcrumb([
                ['label' => __('teacher.timetable.title'), 'url' => route('teacher.timetable.index')],
                ['label' => __('teacher.timetable.monthly_view')],
            ]),
            ...$data,
        ]);
    }
}
