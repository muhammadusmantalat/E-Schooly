<?php

namespace App\Http\Controllers\Teacher;

use App\Services\Teacher\TeacherLessonPlanService;
use App\Support\SchoolContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LessonPlanController extends TeacherBaseController
{
    public function __construct(
        private readonly TeacherLessonPlanService $lessonPlanService,
    ) {}

    public function index()
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        return $this->teacherView('lesson-plan.index', [
            'pageTitle' => __('teacher.lesson_plan.title'),
            'breadcrumb' => $this->teacherBreadcrumb([
                ['label' => __('teacher.lesson_plan.title')],
            ]),
            'plans' => $this->lessonPlanService->listPlans($teacher),
        ]);
    }

    public function create($slot = null)
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        $slotData = $slot ? $this->lessonPlanService->findSlot($teacher, (int) $slot) : null;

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
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        $planData = $this->lessonPlanService->findPlan($teacher, (int) $plan);
        abort_unless($planData, 404);

        $editable = $this->lessonPlanService->isEditable($planData);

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
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        $planData = $this->lessonPlanService->findPlan($teacher, (int) $plan);
        abort_unless($planData, 404);

        $editable = $this->lessonPlanService->isEditable($planData);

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

    public function store(Request $request): RedirectResponse
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        $validated = $this->validatedPlanData($request);
        $validated = $this->resolvePlanContext($teacher, $validated);
        $status = $request->input('submit_action') === 'submit' ? 'submitted' : 'draft';

        $this->lessonPlanService->createPlan($teacher, $validated, $status);

        return redirect()
            ->route('teacher.lesson-plan.index')
            ->with('success', __('teacher.lesson_plan.saved'));
    }

    public function update(Request $request, $plan): RedirectResponse
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        $validated = $this->validatedPlanData($request);
        $validated = $this->resolvePlanContext($teacher, $validated);
        $status = $request->input('submit_action') === 'submit' ? 'submitted' : null;

        $updated = $this->lessonPlanService->updatePlan($teacher, (int) $plan, $validated, $status);
        abort_unless($updated, 404);

        return redirect()
            ->route('teacher.lesson-plan.show', $plan)
            ->with('success', __('teacher.lesson_plan.updated'));
    }

    private function validatedPlanData(Request $request): array
    {
        return $request->validate([
            'topic' => ['required', 'string', 'max:255'],
            'chapter' => ['nullable', 'string', 'max:255'],
            'objectives' => ['nullable', 'string'],
            'method' => ['nullable', 'string'],
            'activities' => ['nullable', 'string'],
            'homework' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
            'plan_date' => ['nullable', 'date'],
            'school_class_id' => ['nullable', 'integer'],
            'section_id' => ['nullable', 'integer'],
            'subject_id' => ['nullable', 'integer'],
            'timetable_entry_id' => ['nullable', 'integer'],
        ]);
    }

    private function resolvePlanContext(\App\Models\Teacher $teacher, array $validated): array
    {
        if (! empty($validated['timetable_entry_id'])) {
            $slot = $this->lessonPlanService->findSlot($teacher, (int) $validated['timetable_entry_id']);
            if ($slot) {
                $validated['school_class_id'] = $validated['school_class_id'] ?? $slot['school_class_id'];
                $validated['section_id'] = $validated['section_id'] ?? $slot['section_id'];
                $validated['subject_id'] = $validated['subject_id'] ?? $slot['subject_id'];
            }
        }

        if (empty($validated['school_class_id'])) {
            abort(422, __('teacher.lesson_plan.validation.required'));
        }

        return $validated;
    }
}
