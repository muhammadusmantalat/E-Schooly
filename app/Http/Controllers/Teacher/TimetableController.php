<?php

namespace App\Http\Controllers\Teacher;

class TimetableController extends TeacherBaseController
{
    public function index()
    {
        return $this->dailyIndex();
    }

    public function dailyIndex()
    {
        return $this->teacherView('timetable.daily', [
            'pageTitle' => __('teacher.timetable.title'),
            'breadcrumb' => $this->teacherBreadcrumb([['label' => __('teacher.timetable.title')]]),
            'activeView' => 'daily',
            'entries' => $this->entriesForDay('Monday'),
            'currentDay' => 'Monday',
            'days' => $this->weekDays(),
            'stats' => $this->stats(),
        ]);
    }

    public function weeklyIndex()
    {
        return $this->teacherView('timetable.weekly', [
            'pageTitle' => __('teacher.timetable.weekly_view'),
            'breadcrumb' => $this->teacherBreadcrumb([
                ['label' => __('teacher.timetable.title'), 'url' => route('teacher.timetable.index')],
                ['label' => __('teacher.timetable.weekly_view')],
            ]),
            'activeView' => 'weekly',
            'days' => $this->weekDays(),
            'timeSlots' => $this->timeSlots(),
            'grid' => $this->weeklyGrid(),
            'stats' => $this->stats(),
        ]);
    }

    public function monthlyIndex()
    {
        return $this->teacherView('timetable.monthly', [
            'pageTitle' => __('teacher.timetable.monthly_view'),
            'breadcrumb' => $this->teacherBreadcrumb([
                ['label' => __('teacher.timetable.title'), 'url' => route('teacher.timetable.index')],
                ['label' => __('teacher.timetable.monthly_view')],
            ]),
            'activeView' => 'monthly',
            'monthLabel' => 'March 2026',
            'calendar' => $this->monthCalendar(),
            'stats' => $this->stats(),
        ]);
    }

    private function stats(): array
    {
        return ['classes' => 6, 'students' => 148, 'lesson_plans' => 4, 'pending_approval' => 2];
    }

    private function weekDays(): array
    {
        return ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
    }

    private function timeSlots(): array
    {
        return ['08:00 AM', '09:00 AM', '10:00 AM', '11:00 AM', '12:00 PM'];
    }

    private function entries(): array
    {
        return [
            ['id' => 101, 'time' => '08:00 – 08:45', 'class' => '8A', 'subject' => 'Mathematics', 'room' => 'Room 204', 'day' => 'Monday', 'period' => 1, 'lesson_plan_id' => 1, 'lesson_status' => 'approved', 'tone' => 'blue'],
            ['id' => 102, 'time' => '09:00 – 09:45', 'class' => '9B', 'subject' => 'Algebra', 'room' => 'Room 112', 'day' => 'Monday', 'period' => 2, 'lesson_plan_id' => null, 'lesson_status' => null, 'tone' => 'green'],
            ['id' => 103, 'time' => '10:00 – 10:45', 'class' => '10A', 'subject' => 'Mathematics', 'room' => 'Room 204', 'day' => 'Tuesday', 'period' => 3, 'lesson_plan_id' => 2, 'lesson_status' => 'submitted', 'tone' => 'amber'],
            ['id' => 104, 'time' => '11:00 – 11:45', 'class' => '8A', 'subject' => 'Geometry', 'room' => 'Room 305', 'day' => 'Wednesday', 'period' => 4, 'lesson_plan_id' => 3, 'lesson_status' => 'draft', 'tone' => 'navy'],
            ['id' => 105, 'time' => '09:00 – 09:45', 'class' => '9B', 'subject' => 'Mathematics', 'room' => 'Room 204', 'day' => 'Friday', 'period' => 2, 'lesson_plan_id' => 4, 'lesson_status' => 'changes_requested', 'tone' => 'red'],
        ];
    }

    private function entriesForDay(string $day): array
    {
        return array_values(array_filter($this->entries(), fn ($e) => $e['day'] === $day));
    }

    private function weeklyGrid(): array
    {
        return [
            'Monday' => [
                '08:00 AM' => ['subject' => 'Mathematics', 'class' => '8A', 'room' => '204', 'slot_id' => 101, 'lesson_status' => 'approved'],
                '09:00 AM' => ['subject' => 'Algebra', 'class' => '9B', 'room' => '112', 'slot_id' => 102, 'lesson_status' => null],
            ],
            'Tuesday' => [
                '10:00 AM' => ['subject' => 'Mathematics', 'class' => '10A', 'room' => '204', 'slot_id' => 103, 'lesson_status' => 'submitted'],
            ],
            'Wednesday' => [
                '11:00 AM' => ['subject' => 'Geometry', 'class' => '8A', 'room' => '305', 'slot_id' => 104, 'lesson_status' => 'draft'],
            ],
            'Friday' => [
                '09:00 AM' => ['subject' => 'Mathematics', 'class' => '9B', 'room' => '204', 'slot_id' => 105, 'lesson_status' => 'changes_requested'],
            ],
        ];
    }

    private function monthCalendar(): array
    {
        return [
            ['date' => '2026-03-17', 'classes' => 5, 'has_plan' => true],
            ['date' => '2026-03-18', 'classes' => 4, 'has_plan' => false],
            ['date' => '2026-03-19', 'classes' => 6, 'has_plan' => true],
            ['date' => '2026-03-20', 'classes' => 5, 'has_plan' => true],
            ['date' => '2026-03-21', 'classes' => 4, 'has_plan' => false],
        ];
    }
}
