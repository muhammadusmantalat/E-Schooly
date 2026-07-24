<?php

namespace App\Http\Controllers\Teacher;

use App\Contracts\Repositories\TeacherRepositoryInterface;
use App\Services\School\SchoolSyllabusService;
use App\Support\SchoolContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SyllabusController extends TeacherBaseController
{
    public function __construct(
        protected SchoolSyllabusService $syllabusService,
        protected TeacherRepositoryInterface $teachers,
    ) {
    }

    public function index(Request $request)
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        $assignments = $this->teachers->classesForTeacher($teacher);
        $assignmentPairs = $assignments
            ->filter(fn ($a) => $a->school_class_id && $a->subject_id)
            ->map(fn ($a) => ((int) $a->school_class_id).':'.((int) $a->subject_id))
            ->unique()
            ->values()
            ->all();

        $data = $this->syllabusService->teacherIndex(
            SchoolContext::requireSchoolId(),
            $request->integer('class_id') ?: null,
            $request->integer('subject_id') ?: null,
            $assignmentPairs ?: null,
        );

        return $this->teacherView('syllabus.index', array_merge([
            'pageTitle' => __('teacher.syllabus.management_title'),
            'breadcrumb' => $this->teacherBreadcrumb([['label' => __('teacher.syllabus.management_title')]]),
        ], $data));
    }

    public function toggleTopic(Request $request, int $topic): RedirectResponse
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        $this->syllabusService->toggleTopic(SchoolContext::requireSchoolId(), $topic);

        return redirect()
            ->route('teacher.syllabus.index', array_filter([
                'class_id' => $request->integer('class_id') ?: null,
                'subject_id' => $request->integer('subject_id') ?: null,
            ]))
            ->with('success', __('teacher.syllabus.topic_toggled'));
    }
}
