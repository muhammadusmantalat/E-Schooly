<?php

namespace App\Http\Controllers\Teacher;

use App\Services\Teacher\TeacherClassService;
use App\Services\Teacher\TeacherDiaryService;
use App\Support\SchoolContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DiaryController extends TeacherBaseController
{
    public function __construct(
        private readonly TeacherDiaryService $diaryService,
        private readonly TeacherClassService $classService,
    ) {}

    public function index(Request $request)
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        $filters = $request->only(['school_class_id', 'section_id', 'diary_date', 'q']);

        return $this->teacherView('diary.index', [
            'pageTitle' => __('teacher.diary.title'),
            'breadcrumb' => $this->teacherBreadcrumb([['label' => __('teacher.diary.title')]]),
            'entries' => $this->diaryService->listEntries($teacher, $filters),
            'filters' => $filters,
            ...$this->classService->formOptions($teacher),
        ]);
    }

    public function show($diary)
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        $data = $this->diaryService->showEntry($teacher, (int) $diary);
        abort_unless($data, 404);

        return $this->teacherView('diary.show', [
            'pageTitle' => __('teacher.diary.detail_title'),
            'breadcrumb' => $this->teacherBreadcrumb([
                ['label' => __('teacher.diary.title'), 'url' => route('teacher.diary.index')],
                ['label' => __('teacher.diary.detail_title')],
            ]),
            ...$data,
            ...$this->classService->formOptions($teacher),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        $validated = $this->validatedDiary($request);
        $this->diaryService->store($teacher, $validated, $request->file('attachment'));

        return redirect()
            ->route('teacher.diary.index')
            ->with('success', __('teacher.diary.saved'));
    }

    public function update(Request $request, int $diary): RedirectResponse
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        $validated = $this->validatedDiary($request);
        $this->diaryService->update($teacher, $diary, $validated, $request->file('attachment'));

        return redirect()
            ->route('teacher.diary.show', $diary)
            ->with('success', __('teacher.diary.updated'));
    }

    public function destroy(int $diary): RedirectResponse
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        $this->diaryService->delete($teacher, $diary);

        return redirect()
            ->route('teacher.diary.index')
            ->with('success', __('teacher.diary.deleted'));
    }

    private function validatedDiary(Request $request): array
    {
        $validated = $request->validate([
            'school_class_id' => ['required', 'integer', 'exists:school_classes,id'],
            'section_id' => ['nullable', 'integer', 'exists:sections,id'],
            'title' => ['nullable', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'diary_date' => ['nullable', 'date'],
            'publish' => ['nullable', 'boolean'],
            'attachment' => ['nullable', 'file', 'max:10240', 'mimes:pdf,doc,docx,jpg,jpeg,png,webp'],
        ]);

        $validated['publish'] = $request->boolean('publish');

        return $validated;
    }
}
