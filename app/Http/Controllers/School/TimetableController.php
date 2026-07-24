<?php

namespace App\Http\Controllers\School;

use App\Services\School\SchoolTimetableService;
use App\Support\SchoolContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TimetableController extends SchoolController
{
    public function __construct(protected SchoolTimetableService $timetableService)
    {
    }

    public function index()
    {
        return redirect()->route('school.timetable.manage.index');
    }

    public function manageIndex(Request $request)
    {
        $data = $this->timetableService->manageIndex(
            SchoolContext::requireSchoolId(),
            $request->only(['q', 'class', 'section', 'teacher'])
        );

        return $this->schoolView('timetable.manage.index', array_merge([
            'pageTitle' => __('school.timetable.manage.title'),
            'breadcrumb' => $this->breadcrumb(__('school.timetable.manage.title')),
        ], $data));
    }

    public function create()
    {
        return $this->schoolView('timetable.create', [
            'pageTitle' => __('school.timetable.create.title'),
            'breadcrumb' => $this->breadcrumb(__('school.timetable.manage.title'), route('school.timetable.manage.index'), __('school.timetable.create.title')),
            'entry' => null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateEntry($request);

        $this->timetableService->storeEntry(SchoolContext::requireSchoolId(), $data);

        return redirect()
            ->route('school.timetable.manage.index')
            ->with('success', $data['status'] === 'inactive'
                ? __('school.timetable.draft_saved')
                : __('school.timetable.saved'));
    }

    public function edit(int $entry)
    {
        $entryData = $this->timetableService->findEntry(SchoolContext::requireSchoolId(), $entry);
        abort_unless($entryData, 404);

        return $this->schoolView('timetable.edit', [
            'pageTitle' => __('school.timetable.edit.title'),
            'breadcrumb' => $this->breadcrumb(__('school.timetable.manage.title'), route('school.timetable.manage.index'), __('school.timetable.edit.title')),
            'entry' => $entryData,
        ]);
    }

    public function update(Request $request, int $entry): RedirectResponse
    {
        $model = $this->timetableService->findEntryModel(SchoolContext::requireSchoolId(), $entry);
        $data = $this->validateEntry($request);

        $this->timetableService->updateEntry($model, $data);

        return redirect()
            ->route('school.timetable.manage.index')
            ->with('success', $data['status'] === 'inactive'
                ? __('school.timetable.draft_saved')
                : __('school.timetable.updated'));
    }

    public function destroy(int $entry): RedirectResponse
    {
        $model = $this->timetableService->findEntryModel(SchoolContext::requireSchoolId(), $entry);
        $this->timetableService->deleteEntry($model);

        return redirect()
            ->route('school.timetable.manage.index')
            ->with('success', __('school.timetable.deleted'));
    }

    public function publish(int $entry): RedirectResponse
    {
        $model = $this->timetableService->findEntryModel(SchoolContext::requireSchoolId(), $entry);
        $this->timetableService->publishEntry($model);

        return redirect()
            ->route('school.timetable.manage.index')
            ->with('success', __('school.timetable.published'));
    }

    public function export(Request $request): StreamedResponse
    {
        $rows = $this->timetableService->exportRows(
            SchoolContext::requireSchoolId(),
            $request->only(['q', 'class', 'section', 'teacher'])
        );

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Teacher', 'Class', 'Section', 'Subject', 'Day', 'Period', 'Start', 'End', 'Room', 'Status']);
            foreach ($rows as $row) {
                fputcsv($out, [
                    $row['teacher'],
                    $row['class'],
                    $row['section'],
                    $row['subject'],
                    $row['day'],
                    $row['period'],
                    $row['start'],
                    $row['end'],
                    $row['room'],
                    $row['status'],
                ]);
            }
            fclose($out);
        }, 'timetable-export.csv', ['Content-Type' => 'text/csv']);
    }

    public function dailyIndex(Request $request)
    {
        $filters = [];
        if ($request->filled('class')) {
            $filters['class'] = (int) $request->query('class');
        }

        $data = $this->timetableService->dailyIndex(
            SchoolContext::requireSchoolId(),
            $request->query('day'),
            $filters
        );

        return $this->schoolView('timetable.daily.index', array_merge([
            'pageTitle' => __('school.timetable.views.daily'),
            'breadcrumb' => $this->breadcrumb(__('school.timetable.views.daily')),
        ], $data));
    }

    public function weeklyIndex(Request $request)
    {
        $data = $this->timetableService->weeklyIndex(
            SchoolContext::requireSchoolId(),
            $request->only(['class', 'section'])
        );

        return $this->schoolView('timetable.weekly.index', array_merge([
            'pageTitle' => __('school.timetable.views.weekly'),
            'breadcrumb' => $this->breadcrumb(__('school.timetable.views.weekly')),
        ], $data));
    }

    public function monthlyIndex(Request $request)
    {
        $month = $request->filled('month') ? \Illuminate\Support\Carbon::parse($request->query('month').'-01') : null;

        $data = $this->timetableService->monthlyIndex(
            SchoolContext::requireSchoolId(),
            $month,
            $request->only(['class'])
        );

        return $this->schoolView('timetable.monthly.index', array_merge([
            'pageTitle' => __('school.timetable.views.monthly'),
            'breadcrumb' => $this->breadcrumb(__('school.timetable.views.monthly')),
        ], $data));
    }

    public function lessonPlansIndex()
    {
        $data = $this->timetableService->lessonPlansIndex(SchoolContext::requireSchoolId());

        return $this->schoolView('timetable.lesson-plans.index', array_merge([
            'pageTitle' => __('school.timetable.lesson_plans.title'),
            'breadcrumb' => $this->breadcrumb(__('school.timetable.lesson_plans.title')),
        ], $data));
    }

    public function lessonPlansShow(int $plan)
    {
        $planData = $this->timetableService->lessonPlanShow(SchoolContext::requireSchoolId(), $plan);
        abort_unless($planData, 404);

        return $this->schoolView('timetable.lesson-plans.show', [
            'pageTitle' => __('school.timetable.lesson_plans.review_title'),
            'breadcrumb' => $this->breadcrumb(__('school.timetable.lesson_plans.title'), route('school.timetable.lesson-plans.index'), $planData['topic']),
            'plan' => $planData,
            'planId' => $plan,
        ]);
    }

    public function lessonPlanApprove(Request $request, int $plan): RedirectResponse
    {
        $model = $this->timetableService->findLessonPlan(SchoolContext::requireSchoolId(), $plan);
        $comment = $request->input('comment');

        $this->timetableService->approveLessonPlan($model, $comment);

        return redirect()
            ->route('school.timetable.lesson-plans.index')
            ->with('success', __('school.timetable.lesson_plans.approved_msg'));
    }

    public function lessonPlanReject(Request $request, int $plan): RedirectResponse
    {
        $request->validate(['comment' => ['required', 'string', 'max:2000']]);

        $model = $this->timetableService->findLessonPlan(SchoolContext::requireSchoolId(), $plan);
        $this->timetableService->rejectLessonPlan($model, $request->input('comment'));

        return redirect()
            ->route('school.timetable.lesson-plans.index')
            ->with('success', __('school.timetable.lesson_plans.rejected_msg'));
    }

    public function lessonPlanRequestChanges(Request $request, int $plan): RedirectResponse
    {
        $request->validate(['comment' => ['required', 'string', 'max:2000']]);

        $model = $this->timetableService->findLessonPlan(SchoolContext::requireSchoolId(), $plan);
        $this->timetableService->requestLessonPlanChanges($model, $request->input('comment'));

        return redirect()
            ->route('school.timetable.lesson-plans.index')
            ->with('success', __('school.timetable.lesson_plans.changes_requested_msg'));
    }

    protected function validateEntry(Request $request): array
    {
        $validated = $request->validate([
            'teacher_id' => ['required', 'integer', 'exists:teachers,id'],
            'school_class_id' => ['required', 'integer', 'exists:school_classes,id'],
            'section_id' => ['nullable', 'integer', 'exists:sections,id'],
            'subject_id' => ['required', 'integer', 'exists:subjects,id'],
            'day_of_week' => ['required', 'string', 'max:20'],
            'period_number' => ['required', 'integer', 'min:1'],
            'starts_at' => ['required', 'date_format:H:i'],
            'ends_at' => ['required', 'date_format:H:i'],
            'room' => ['required', 'string', 'max:50'],
            'status' => ['nullable', 'in:active,inactive'],
        ]);

        $validated['status'] = $request->input('status', 'active');
        $validated['day_of_week'] = strtolower($validated['day_of_week']);
        $validated['room'] = trim(str_replace('Room ', '', $validated['room']));

        return $validated;
    }

    private function breadcrumb(string $section, ?string $sectionUrl = null, ?string $current = null): array
    {
        $items = [
            ['label' => __('school.students.overview'), 'url' => route('school.dashboard')],
            ['label' => __('school.timetable.menu_title')],
        ];

        if ($current) {
            $items[] = ['label' => $section, 'url' => $sectionUrl];
            $items[] = ['label' => $current];
        } else {
            $items[] = ['label' => $section];
        }

        return $items;
    }
}
