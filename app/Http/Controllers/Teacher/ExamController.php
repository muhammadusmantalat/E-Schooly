<?php

namespace App\Http\Controllers\Teacher;

use App\Services\Teacher\TeacherClassService;
use App\Services\Teacher\TeacherExamService;
use App\Support\SchoolContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ExamController extends TeacherBaseController
{
    public function __construct(
        private readonly TeacherExamService $examService,
        private readonly TeacherClassService $classService,
    ) {}

    public function index()
    {
        return redirect()->route('teacher.exams.questions.index');
    }

    public function questionsIndex()
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        return $this->teacherView('exams.questions.index', [
            'pageTitle' => __('teacher.exams.questions.title'),
            'breadcrumb' => $this->examBreadcrumb(__('teacher.exams.questions.title')),
            ...$this->examService->questionsIndex($teacher),
        ]);
    }

    public function questionsCreate()
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        return $this->teacherView('exams.questions.create', [
            'pageTitle' => __('teacher.exams.questions.add_title'),
            'breadcrumb' => $this->examBreadcrumb(__('teacher.exams.questions.title'), route('teacher.exams.questions.index'), __('teacher.exams.questions.add_title')),
            ...$this->classService->formOptions($teacher),
        ]);
    }

    public function questionsStore(Request $request): RedirectResponse
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        $data = $request->validate([
            'type' => ['required', 'string', 'max:50'],
            'school_class_id' => ['required', 'integer', 'exists:school_classes,id'],
            'subject_id' => ['required', 'integer', 'exists:subjects,id'],
            'section' => ['nullable', 'string', 'max:50'],
            'chapter' => ['nullable', 'string', 'max:255'],
            'marks' => ['required', 'integer', 'min:1'],
            'question' => ['required', 'string'],
            'option_a' => ['nullable', 'string', 'max:500'],
            'option_b' => ['nullable', 'string', 'max:500'],
            'option_c' => ['nullable', 'string', 'max:500'],
            'option_d' => ['nullable', 'string', 'max:500'],
            'answer' => ['nullable', 'string', 'max:500'],
            'explanation' => ['nullable', 'string', 'max:2000'],
        ]);

        $this->examService->storeQuestion($teacher, $data);

        return redirect()
            ->route('teacher.exams.questions.index')
            ->with('success', __('teacher.exams.saved'));
    }

    public function questionsEdit(int $question)
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);
        $model = $this->examService->findQuestion($teacher, $question);

        return $this->teacherView('exams.questions.edit', [
            'pageTitle' => __('teacher.exams.questions.edit_title') ?? 'Edit Question',
            'breadcrumb' => $this->examBreadcrumb(__('teacher.exams.questions.title'), route('teacher.exams.questions.index'), __('common.buttons.edit')),
            'question' => $model,
            ...$this->classService->formOptions($teacher),
        ]);
    }

    public function questionsUpdate(Request $request, int $question): RedirectResponse
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        $data = $request->validate([
            'type' => ['required', 'string', 'max:50'],
            'school_class_id' => ['required', 'integer', 'exists:school_classes,id'],
            'subject_id' => ['required', 'integer', 'exists:subjects,id'],
            'section' => ['nullable', 'string', 'max:50'],
            'chapter' => ['nullable', 'string', 'max:255'],
            'marks' => ['required', 'integer', 'min:1'],
            'question' => ['required', 'string'],
            'option_a' => ['nullable', 'string', 'max:500'],
            'option_b' => ['nullable', 'string', 'max:500'],
            'option_c' => ['nullable', 'string', 'max:500'],
            'option_d' => ['nullable', 'string', 'max:500'],
            'answer' => ['nullable', 'string', 'max:500'],
            'explanation' => ['nullable', 'string', 'max:2000'],
        ]);

        $this->examService->updateQuestion($teacher, $question, $data);

        return redirect()
            ->route('teacher.exams.questions.index')
            ->with('success', __('teacher.exams.saved'));
    }

    public function questionsDestroy(int $question): RedirectResponse
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);
        $this->examService->deleteQuestion($teacher, $question);

        return redirect()
            ->route('teacher.exams.questions.index')
            ->with('success', __('teacher.exams.deleted') ?? 'Deleted successfully.');
    }

    public function questionBankIndex()
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        return $this->teacherView('exams.question-bank.index', [
            'pageTitle' => __('teacher.exams.question_bank.title'),
            'breadcrumb' => $this->examBreadcrumb(__('teacher.exams.question_bank.title')),
            ...$this->examService->questionBankIndex($teacher),
        ]);
    }

    public function questionBankCreate()
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        return $this->teacherView('exams.question-bank.create', [
            'pageTitle' => __('teacher.exams.question_bank.add_title'),
            'breadcrumb' => $this->examBreadcrumb(__('teacher.exams.question_bank.title'), route('teacher.exams.question-bank.index'), __('teacher.exams.question_bank.add_title')),
            ...$this->classService->formOptions($teacher),
        ]);
    }

    public function questionBankStore(Request $request): RedirectResponse
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'school_class_id' => ['required', 'integer', 'exists:school_classes,id'],
            'subject_id' => ['required', 'integer', 'exists:subjects,id'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $this->examService->storeQuestionBank($teacher, $data);

        return redirect()
            ->route('teacher.exams.question-bank.index')
            ->with('success', __('teacher.exams.saved'));
    }

    public function questionBankDestroy(int $bank): RedirectResponse
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);
        $this->examService->deleteQuestionBank($teacher, $bank);

        return redirect()
            ->route('teacher.exams.question-bank.index')
            ->with('success', __('teacher.exams.deleted') ?? 'Deleted successfully.');
    }

    public function generatorIndex()
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        return $this->teacherView('exams.generator.index', [
            'pageTitle' => __('teacher.exams.generator.title'),
            'breadcrumb' => $this->examBreadcrumb(__('teacher.exams.generator.title')),
            ...$this->examService->generatorIndex($teacher),
        ]);
    }

    public function generatorCreate()
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        return $this->teacherView('exams.generator.create', [
            'pageTitle' => __('teacher.exams.generator.add_title'),
            'breadcrumb' => $this->examBreadcrumb(__('teacher.exams.generator.title'), route('teacher.exams.generator.index'), __('teacher.exams.generator.add_title')),
            ...$this->classService->formOptions($teacher),
        ]);
    }

    public function generatorStore(Request $request): RedirectResponse
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'school_class_id' => ['required', 'integer', 'exists:school_classes,id'],
            'subject_id' => ['required', 'integer', 'exists:subjects,id'],
            'num_questions' => ['nullable', 'integer', 'min:1', 'max:100'],
            'total_marks' => ['nullable', 'integer', 'min:1'],
        ]);

        $this->examService->storeGeneratedPaper($teacher, $data);

        return redirect()
            ->route('teacher.exams.generator.index')
            ->with('success', __('teacher.exams.saved'));
    }

    public function generatorDestroy(int $exam): RedirectResponse
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);
        $this->examService->deleteExam($teacher, $exam);

        return redirect()
            ->route('teacher.exams.generator.index')
            ->with('success', __('teacher.exams.deleted') ?? 'Deleted successfully.');
    }

    public function onlineIndex()
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        return $this->teacherView('exams.online.index', [
            'pageTitle' => __('teacher.exams.online.title'),
            'breadcrumb' => $this->examBreadcrumb(__('teacher.exams.online.title')),
            ...$this->examService->onlineIndex($teacher),
        ]);
    }

    public function onlineCreate()
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        return $this->teacherView('exams.online.create', [
            'pageTitle' => __('teacher.exams.online.add_title'),
            'breadcrumb' => $this->examBreadcrumb(__('teacher.exams.online.title'), route('teacher.exams.online.index'), __('teacher.exams.online.add_title')),
            ...$this->classService->formOptions($teacher),
        ]);
    }

    public function onlineStore(Request $request): RedirectResponse
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'school_class_id' => ['required', 'integer', 'exists:school_classes,id'],
            'section_id' => ['nullable', 'integer', 'exists:sections,id'],
            'subject_id' => ['nullable', 'integer', 'exists:subjects,id'],
            'date' => ['nullable', 'date'],
            'start_time' => ['nullable', 'date_format:H:i'],
            'duration_minutes' => ['nullable', 'integer', 'min:15', 'max:300'],
            'total_marks' => ['nullable', 'integer', 'min:1'],
            'passing_marks' => ['nullable', 'integer', 'min:1'],
        ]);

        $this->examService->storeOnlineExam($teacher, $data);

        return redirect()
            ->route('teacher.exams.online.index')
            ->with('success', __('teacher.exams.saved'));
    }

    public function onlineDestroy(int $exam): RedirectResponse
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);
        $this->examService->deleteExam($teacher, $exam);

        return redirect()
            ->route('teacher.exams.online.index')
            ->with('success', __('teacher.exams.deleted') ?? 'Deleted successfully.');
    }

    public function internalIndex()
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        return $this->teacherView('exams.internal.index', [
            'pageTitle' => __('teacher.exams.internal.title'),
            'breadcrumb' => $this->examBreadcrumb(__('teacher.exams.internal.title')),
            ...$this->examService->internalIndex($teacher),
        ]);
    }

    public function internalCreate()
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        return $this->teacherView('exams.internal.create', [
            'pageTitle' => __('teacher.exams.internal.add_title'),
            'breadcrumb' => $this->examBreadcrumb(__('teacher.exams.internal.title'), route('teacher.exams.internal.index'), __('teacher.exams.internal.add_title')),
            ...$this->classService->formOptions($teacher),
        ]);
    }

    public function internalStore(Request $request): RedirectResponse
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'exam_subtype' => ['nullable', 'string', 'max:100'],
            'school_class_id' => ['required', 'integer', 'exists:school_classes,id'],
            'section_id' => ['nullable', 'integer', 'exists:sections,id'],
            'subject_id' => ['nullable', 'integer', 'exists:subjects,id'],
            'date' => ['nullable', 'date'],
            'total_marks' => ['nullable', 'integer', 'min:1'],
            'passing_marks' => ['nullable', 'integer', 'min:1'],
        ]);

        $this->examService->storeInternalExam($teacher, $data);

        return redirect()
            ->route('teacher.exams.internal.index')
            ->with('success', __('teacher.exams.saved'));
    }

    public function internalDestroy(int $exam): RedirectResponse
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);
        $this->examService->deleteExam($teacher, $exam);

        return redirect()
            ->route('teacher.exams.internal.index')
            ->with('success', __('teacher.exams.deleted') ?? 'Deleted successfully.');
    }

    public function resultsIndex()
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        return $this->teacherView('exams.results.index', [
            'pageTitle' => __('teacher.exams.results.title'),
            'breadcrumb' => $this->examBreadcrumb(__('teacher.exams.results.title')),
            ...$this->examService->resultsIndex($teacher),
        ]);
    }

    public function resultsExport()
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        return $this->examService->exportResultsCsv($teacher);
    }

    public function resultsStore(Request $request): RedirectResponse
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        $data = $request->validate([
            'exam_id' => ['required', 'integer', 'exists:exams,id'],
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'marks_obtained' => ['required', 'numeric', 'min:0'],
            'remarks' => ['nullable', 'string', 'max:500'],
        ]);

        $this->examService->recordResult($teacher, $data);

        return redirect()
            ->route('teacher.exams.results.index')
            ->with('success', __('teacher.exams.saved'));
    }

    public function reportIndex(Request $request)
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);

        return $this->teacherView('exams.report.index', [
            'pageTitle' => __('teacher.exams.report.title'),
            'breadcrumb' => $this->examBreadcrumb(__('teacher.exams.report.title')),
            ...$this->examService->reportIndex(
                $teacher,
                $request->filled('student_id') ? (int) $request->query('student_id') : null,
                $request->filled('exam_id') ? (int) $request->query('exam_id') : null
            ),
        ]);
    }

    public function reportPrint(Request $request)
    {
        $teacher = SchoolContext::teacher();
        abort_unless($teacher, 403);
        $teacher->loadMissing('school:id,name,address');

        $data = $this->examService->reportIndex(
            $teacher,
            $request->filled('student_id') ? (int) $request->query('student_id') : null,
            $request->filled('exam_id') ? (int) $request->query('exam_id') : null
        );

        return response()->view('web.school.exams.report.print', array_merge($data, [
            'schoolName' => $teacher->school?->name ?? 'E-School',
            'schoolAddress' => $teacher->school?->address ?? '',
            'autoPrint' => true,
            'backUrl' => route('teacher.exams.report.index', array_filter([
                'student_id' => $request->query('student_id'),
                'exam_id' => $request->query('exam_id'),
            ])),
        ]));
    }

    private function examBreadcrumb(string $section, ?string $sectionUrl = null, ?string $current = null): array
    {
        $items = [
            ['label' => __('teacher.exams.menu_title')],
        ];

        if ($current) {
            $items[] = ['label' => $section, 'url' => $sectionUrl];
            $items[] = ['label' => $current];
        } else {
            $items[] = ['label' => $section];
        }

        return $this->teacherBreadcrumb($items);
    }
}
