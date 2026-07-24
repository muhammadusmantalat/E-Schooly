<?php

namespace App\Http\Controllers\School;

use App\Services\School\SchoolOptionsService;
use App\Services\School\SchoolSyllabusService;
use App\Support\SchoolContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SyllabusController extends SchoolController
{
    public function __construct(
        protected SchoolSyllabusService $syllabusService,
        protected SchoolOptionsService $optionsService,
    ) {
    }

    public function index(Request $request)
    {
        $schoolId = SchoolContext::requireSchoolId();
        $options = $this->optionsService->forSchool($schoolId);

        $data = $this->syllabusService->index($schoolId, $request->query('q'));

        return $this->schoolView('syllabus.index', array_merge([
            'pageTitle' => __('school.syllabus.title'),
            'breadcrumb' => [
                ['label' => __('school.students.overview'), 'url' => route('school.dashboard')],
                ['label' => __('school.syllabus.title')],
            ],
        ], $data, $options));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'school_class_id' => ['nullable', 'integer', 'exists:school_classes,id'],
            'subject_id' => ['nullable', 'integer', 'exists:subjects,id'],
            'academic_session_id' => ['nullable', 'integer', 'exists:academic_sessions,id'],
            'status' => ['nullable', 'string', 'in:active,inactive'],
            'topics' => ['nullable', 'array'],
            'topics.*' => ['nullable', 'string', 'max:255'],
        ]);

        $this->syllabusService->storeUnit(SchoolContext::requireSchoolId(), $data);

        return redirect()->route('school.syllabus.index')
            ->with('success', __('school.syllabus.saved'));
    }

    public function edit(int $unit)
    {
        $schoolId = SchoolContext::requireSchoolId();
        $model = $this->syllabusService->findUnit($schoolId, $unit);
        $options = $this->optionsService->forSchool($schoolId);

        return $this->schoolView('syllabus.edit', array_merge([
            'pageTitle' => __('school.syllabus.edit_title'),
            'breadcrumb' => [
                ['label' => __('school.students.overview'), 'url' => route('school.dashboard')],
                ['label' => __('school.syllabus.title'), 'url' => route('school.syllabus.index')],
                ['label' => __('school.syllabus.edit_title')],
            ],
            'unit' => $model,
        ], $options));
    }

    public function update(Request $request, int $unit): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'school_class_id' => ['nullable', 'integer', 'exists:school_classes,id'],
            'subject_id' => ['nullable', 'integer', 'exists:subjects,id'],
            'status' => ['nullable', 'string', 'in:active,inactive'],
            'topics' => ['nullable', 'array'],
            'topics.*' => ['nullable', 'string', 'max:255'],
        ]);

        $model = $this->syllabusService->findUnit(SchoolContext::requireSchoolId(), $unit);
        $this->syllabusService->updateUnit($model, $data);

        return redirect()->route('school.syllabus.index')
            ->with('success', __('school.syllabus.updated'));
    }

    public function destroy(int $unit): RedirectResponse
    {
        $model = $this->syllabusService->findUnit(SchoolContext::requireSchoolId(), $unit);
        $this->syllabusService->deleteUnit($model);

        return redirect()->route('school.syllabus.index')
            ->with('success', __('school.syllabus.deleted'));
    }

    public function toggleTopic(int $topic): RedirectResponse
    {
        $this->syllabusService->toggleTopic(SchoolContext::requireSchoolId(), $topic);

        return redirect()->route('school.syllabus.index')
            ->with('success', __('school.syllabus.topic_toggled'));
    }
}
