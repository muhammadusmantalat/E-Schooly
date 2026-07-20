<?php

namespace App\Http\Controllers\Teacher;

class LessonPlanController extends TeacherBaseController
{
    public function index()
    {
        return $this->teacherView('lesson-plan.index', [
            'pageTitle' => __('teacher.lesson_plan.title'),
            'breadcrumb' => $this->teacherBreadcrumb([
                ['label' => __('teacher.lesson_plan.title')],
            ]),
            'plans' => $this->plans(),
        ]);
    }

    public function create($slot = null)
    {
        $slotData = $slot ? $this->slotById((int) $slot) : null;

        return $this->teacherView('lesson-plan.create', [
            'pageTitle' => __('teacher.lesson_plan.create_title'),
            'breadcrumb' => $this->teacherBreadcrumb([
                ['label' => __('teacher.timetable.title'), 'url' => route('teacher.timetable.index')],
                ['label' => __('teacher.lesson_plan.create_title')],
            ]),
            'slot' => $slotData,
            'editable' => true,
        ]);
    }

    public function edit($plan)
    {
        $planData = $this->planById((int) $plan);
        $editable = in_array($planData['status'], ['draft', 'rejected', 'changes_requested'], true);

        return $this->teacherView('lesson-plan.create', [
            'pageTitle' => __('teacher.lesson_plan.edit_title'),
            'breadcrumb' => $this->teacherBreadcrumb([
                ['label' => __('teacher.lesson_plan.title'), 'url' => route('teacher.lesson-plan.index')],
                ['label' => __('teacher.lesson_plan.edit_title')],
            ]),
            'slot' => $planData['slot'] ?? null,
            'plan' => $planData,
            'editable' => $editable,
        ]);
    }

    public function show($plan = null)
    {
        $planData = $this->planById((int) $plan);
        $editable = in_array($planData['status'], ['draft', 'rejected', 'changes_requested'], true);

        return $this->teacherView('lesson-plan.show', [
            'pageTitle' => $planData['topic'],
            'breadcrumb' => $this->teacherBreadcrumb([
                ['label' => __('teacher.lesson_plan.title'), 'url' => route('teacher.lesson-plan.index')],
                ['label' => $planData['topic']],
            ]),
            'plan' => $planData,
            'editable' => $editable,
        ]);
    }

    private function slotById(int $id): ?array
    {
        $slots = [
            101 => ['id' => 101, 'class' => '8A', 'subject' => 'Mathematics', 'day' => 'Monday', 'time' => '08:00 – 08:45', 'room' => 'Room 204'],
            102 => ['id' => 102, 'class' => '9B', 'subject' => 'Algebra', 'day' => 'Monday', 'time' => '09:00 – 09:45', 'room' => 'Room 112'],
            103 => ['id' => 103, 'class' => '10A', 'subject' => 'Mathematics', 'day' => 'Tuesday', 'time' => '10:00 – 10:45', 'room' => 'Room 204'],
        ];

        return $slots[$id] ?? null;
    }

    private function planById(int $id): array
    {
        return collect($this->plans())->firstWhere('id', $id) ?? $this->plans()[0];
    }

    private function plans(): array
    {
        return [
            [
                'id' => 1,
                'topic' => 'Quadratic Equations',
                'chapter' => 'Chapter 5 — Algebra',
                'class' => '8A',
                'subject' => 'Mathematics',
                'date' => '18 Mar 2026',
                'status' => 'approved',
                'objectives' => 'Students will solve quadratic equations using factorization and the quadratic formula.',
                'method' => 'Interactive lecture with guided practice',
                'activities' => 'Group problem-solving, board work, peer review',
                'homework' => 'Exercise 5.2 — Questions 1–10',
                'notes' => 'Prepare extra examples for struggling students.',
                'files' => ['Quadratic_Worksheet.pdf'],
                'admin_comment' => null,
                'slot' => ['class' => '8A', 'subject' => 'Mathematics', 'time' => '08:00 – 08:45'],
            ],
            [
                'id' => 2,
                'topic' => 'Linear Functions',
                'chapter' => 'Chapter 2 — Functions',
                'class' => '10A',
                'subject' => 'Mathematics',
                'date' => '17 Mar 2026',
                'status' => 'submitted',
                'objectives' => 'Understand slope-intercept form and graph linear functions.',
                'method' => 'Demonstration + pair work',
                'activities' => 'Graph plotting on whiteboard, worksheet practice',
                'homework' => '',
                'notes' => '',
                'files' => [],
                'admin_comment' => null,
                'slot' => ['class' => '10A', 'subject' => 'Mathematics', 'time' => '10:00 – 10:45'],
            ],
            [
                'id' => 3,
                'topic' => 'Introduction to Geometry',
                'chapter' => 'Chapter 1 — Basics',
                'class' => '8A',
                'subject' => 'Geometry',
                'date' => '20 Mar 2026',
                'status' => 'draft',
                'objectives' => 'Identify basic geometric shapes and properties.',
                'method' => 'Visual presentation',
                'activities' => 'Shape identification game',
                'homework' => 'Draw and label 5 shapes',
                'notes' => '',
                'files' => [],
                'admin_comment' => null,
                'slot' => ['class' => '8A', 'subject' => 'Geometry', 'time' => '11:00 – 11:45'],
            ],
            [
                'id' => 4,
                'topic' => 'Algebra Review',
                'chapter' => 'Chapter 4 — Review',
                'class' => '9B',
                'subject' => 'Mathematics',
                'date' => '21 Mar 2026',
                'status' => 'changes_requested',
                'objectives' => 'Review key algebra concepts before unit test.',
                'method' => 'Q&A session',
                'activities' => 'Quick quiz',
                'homework' => 'Revision sheet',
                'notes' => '',
                'files' => [],
                'admin_comment' => 'Please add more classroom activities and a clear assessment section.',
                'slot' => ['class' => '9B', 'subject' => 'Mathematics', 'time' => '09:00 – 09:45'],
            ],
        ];
    }
}
