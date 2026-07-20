<?php

namespace App\Http\Controllers\Admin;

class TimetableController extends AdminController
{
    public function index()
    {
        return redirect()->route('admin.timetable.manage.index');
    }

    public function manageIndex()
    {
        return $this->adminView('timetable.manage.index', [
            'pageTitle' => __('admin.timetable.manage.title'),
            'breadcrumb' => $this->breadcrumb(__('admin.timetable.manage.title')),
            'entries' => $this->entries(),
            'stats' => $this->stats(),
        ]);
    }

    public function create()
    {
        return $this->adminView('timetable.create', [
            'pageTitle' => __('admin.timetable.create.title'),
            'breadcrumb' => $this->breadcrumb(__('admin.timetable.manage.title'), route('admin.timetable.manage.index'), __('admin.timetable.create.title')),
        ]);
    }

    public function edit($entry)
    {
        return $this->adminView('timetable.edit', [
            'pageTitle' => __('admin.timetable.edit.title'),
            'breadcrumb' => $this->breadcrumb(__('admin.timetable.manage.title'), route('admin.timetable.manage.index'), __('admin.timetable.edit.title')),
            'entry' => $this->entries()[(int) $entry - 1] ?? $this->entries()[0],
        ]);
    }

    public function dailyIndex()
    {
        return $this->adminView('timetable.daily.index', [
            'pageTitle' => __('admin.timetable.views.daily'),
            'breadcrumb' => $this->breadcrumb(__('admin.timetable.views.daily')),
            'entries' => $this->entriesForDay('Monday'),
            'currentDay' => 'Monday',
            'days' => $this->weekDays(),
        ]);
    }

    public function weeklyIndex()
    {
        return $this->adminView('timetable.weekly.index', [
            'pageTitle' => __('admin.timetable.views.weekly'),
            'breadcrumb' => $this->breadcrumb(__('admin.timetable.views.weekly')),
            'days' => $this->weekDays(),
            'timeSlots' => $this->timeSlots(),
            'grid' => $this->weeklyGrid(),
        ]);
    }

    public function monthlyIndex()
    {
        return $this->adminView('timetable.monthly.index', [
            'pageTitle' => __('admin.timetable.views.monthly'),
            'breadcrumb' => $this->breadcrumb(__('admin.timetable.views.monthly')),
            'monthLabel' => 'March 2026',
            'calendar' => $this->monthCalendar(),
        ]);
    }

    public function lessonPlansIndex()
    {
        return $this->adminView('timetable.lesson-plans.index', [
            'pageTitle' => __('admin.timetable.lesson_plans.title'),
            'breadcrumb' => $this->breadcrumb(__('admin.timetable.lesson_plans.title')),
            'plans' => $this->lessonPlans(),
            'stats' => ['pending' => 5, 'under_review' => 3, 'approved' => 12],
        ]);
    }

    public function lessonPlansShow($plan)
    {
        $planData = collect($this->lessonPlansFull())->firstWhere('id', (int) $plan) ?? $this->lessonPlansFull()[0];

        return $this->adminView('timetable.lesson-plans.show', [
            'pageTitle' => __('admin.timetable.lesson_plans.review_title'),
            'breadcrumb' => $this->breadcrumb(__('admin.timetable.lesson_plans.title'), route('admin.timetable.lesson-plans.index'), $planData['topic']),
            'plan' => $planData,
        ]);
    }

    private function breadcrumb(string $section, ?string $sectionUrl = null, ?string $current = null): array
    {
        $items = [
            ['label' => __('admin.students.overview'), 'url' => route('admin.dashboard')],
            ['label' => __('admin.timetable.menu_title')],
        ];

        if ($current) {
            $items[] = ['label' => $section, 'url' => $sectionUrl];
            $items[] = ['label' => $current];
        } else {
            $items[] = ['label' => $section];
        }

        return $items;
    }

    private function stats(): array
    {
        return ['classes' => 42, 'slots' => 186, 'teachers' => 28, 'published' => 164, 'draft' => 22];
    }

    private function weekDays(): array
    {
        return ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
    }

    private function timeSlots(): array
    {
        return ['08:00 AM', '09:00 AM', '10:00 AM', '11:00 AM', '12:00 PM', '01:00 PM'];
    }

    private function entries(): array
    {
        return [
            ['id' => 1, 'teacher' => 'Sara Ahmed', 'class' => '8', 'section' => 'A', 'subject' => 'Mathematics', 'day' => 'Monday', 'period' => 1, 'start' => '08:00', 'end' => '08:45', 'room' => 'Room 204', 'status' => 'published'],
            ['id' => 2, 'teacher' => 'Ali Hassan', 'class' => '9', 'section' => 'B', 'subject' => 'Science', 'day' => 'Monday', 'period' => 2, 'start' => '09:00', 'end' => '09:45', 'room' => 'Lab 1', 'status' => 'published'],
            ['id' => 3, 'teacher' => 'Sara Ahmed', 'class' => '10', 'section' => 'A', 'subject' => 'Algebra', 'day' => 'Tuesday', 'period' => 1, 'start' => '08:00', 'end' => '08:45', 'room' => 'Room 112', 'status' => 'draft'],
            ['id' => 4, 'teacher' => 'Fatima Noor', 'class' => '7', 'section' => 'C', 'subject' => 'English', 'day' => 'Wednesday', 'period' => 3, 'start' => '10:00', 'end' => '10:45', 'room' => 'Room 108', 'status' => 'published'],
            ['id' => 5, 'teacher' => 'Usman Tariq', 'class' => '8', 'section' => 'B', 'subject' => 'Urdu', 'day' => 'Thursday', 'period' => 4, 'start' => '11:00', 'end' => '11:45', 'room' => 'Room 305', 'status' => 'published'],
            ['id' => 6, 'teacher' => 'Sara Ahmed', 'class' => '9', 'section' => 'B', 'subject' => 'Mathematics', 'day' => 'Friday', 'period' => 2, 'start' => '09:00', 'end' => '09:45', 'room' => 'Room 204', 'status' => 'draft'],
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
                '08:00 AM' => ['subject' => 'Mathematics', 'class' => '8A', 'teacher' => 'Sara Ahmed', 'room' => '204'],
                '09:00 AM' => ['subject' => 'Science', 'class' => '9B', 'teacher' => 'Ali Hassan', 'room' => 'Lab 1'],
            ],
            'Tuesday' => [
                '08:00 AM' => ['subject' => 'Algebra', 'class' => '10A', 'teacher' => 'Sara Ahmed', 'room' => '112'],
            ],
            'Wednesday' => [
                '10:00 AM' => ['subject' => 'English', 'class' => '7C', 'teacher' => 'Fatima Noor', 'room' => '108'],
            ],
            'Thursday' => [
                '11:00 AM' => ['subject' => 'Urdu', 'class' => '8B', 'teacher' => 'Usman Tariq', 'room' => '305'],
            ],
            'Friday' => [
                '09:00 AM' => ['subject' => 'Mathematics', 'class' => '9B', 'teacher' => 'Sara Ahmed', 'room' => '204'],
            ],
        ];
    }

    private function monthCalendar(): array
    {
        return [
            ['date' => '2026-03-02', 'slots' => 24],
            ['date' => '2026-03-03', 'slots' => 26],
            ['date' => '2026-03-04', 'slots' => 25],
            ['date' => '2026-03-05', 'slots' => 28],
            ['date' => '2026-03-06', 'slots' => 22],
        ];
    }

    private function lessonPlans(): array
    {
        return array_map(fn ($p) => array_intersect_key($p, array_flip(['id', 'teacher', 'class', 'subject', 'topic', 'chapter', 'date', 'status', 'submitted_at', 'admin_comment'])), $this->lessonPlansFull());
    }

    private function lessonPlansFull(): array
    {
        return [
            ['id' => 1, 'teacher' => 'Sara Ahmed', 'class' => '8A', 'subject' => 'Mathematics', 'topic' => 'Quadratic Equations', 'chapter' => 'Chapter 5', 'date' => '18 Mar 2026', 'status' => 'submitted', 'submitted_at' => '16 Mar 2026', 'objectives' => 'Solve quadratic equations by factorization.', 'method' => 'Interactive lecture', 'activities' => 'Board work, pair practice', 'admin_comment' => null],
            ['id' => 2, 'teacher' => 'Ali Hassan', 'class' => '9B', 'subject' => 'Science', 'topic' => 'Photosynthesis', 'chapter' => 'Chapter 3', 'date' => '19 Mar 2026', 'status' => 'under_review', 'submitted_at' => '15 Mar 2026', 'objectives' => 'Explain photosynthesis process.', 'method' => 'Demonstration', 'activities' => 'Lab observation', 'admin_comment' => null],
            ['id' => 3, 'teacher' => 'Fatima Noor', 'class' => '7C', 'subject' => 'English', 'topic' => 'Essay Writing', 'chapter' => 'Unit 4', 'date' => '20 Mar 2026', 'status' => 'changes_requested', 'submitted_at' => '14 Mar 2026', 'objectives' => 'Write structured essays.', 'method' => 'Workshop', 'activities' => 'Peer review', 'admin_comment' => 'Add more classroom activities.'],
            ['id' => 4, 'teacher' => 'Sara Ahmed', 'class' => '10A', 'subject' => 'Algebra', 'topic' => 'Linear Functions', 'chapter' => 'Chapter 2', 'date' => '17 Mar 2026', 'status' => 'approved', 'submitted_at' => '13 Mar 2026', 'objectives' => 'Graph linear functions.', 'method' => 'Guided practice', 'activities' => 'Worksheet', 'admin_comment' => null],
            ['id' => 5, 'teacher' => 'Usman Tariq', 'class' => '8B', 'subject' => 'Urdu', 'topic' => 'Poetry Analysis', 'chapter' => 'Chapter 1', 'date' => '21 Mar 2026', 'status' => 'rejected', 'submitted_at' => '12 Mar 2026', 'objectives' => 'Analyze Urdu poetry.', 'method' => 'Discussion', 'activities' => 'Reading circle', 'admin_comment' => 'Topic does not match syllabus outline.'],
        ];
    }
}
