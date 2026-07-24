<?php

namespace App\Http\Controllers\School;

use App\Models\Exam;
use App\Models\GradingScale;
use App\Models\QuestionBank;
use App\Services\School\SchoolExamService;
use App\Support\SchoolContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExamController extends SchoolController
{
    public function __construct(protected SchoolExamService $examService)
    {
    }

    public function index()
    {
        return redirect()->route('school.exams.questions.index');
    }

    public function questionsIndex(Request $request)
    {
        $data = $this->examService->questionsIndex(
            SchoolContext::requireSchoolId(),
            $request->only(['q', 'class', 'subject', 'type'])
        );

        return $this->schoolView('exams.questions.index', array_merge([
            'pageTitle' => __('school.exams.questions.title'),
            'breadcrumb' => $this->breadcrumb(__('school.exams.questions.title')),
        ], $data));
    }

    public function questionsCreate()
    {
        return $this->schoolView('exams.questions.create', [
            'pageTitle' => __('school.exams.questions.add_title'),
            'breadcrumb' => $this->breadcrumb(__('school.exams.questions.title'), route('school.exams.questions.index'), __('school.exams.questions.add_title')),
            'question' => null,
        ]);
    }

    public function questionsStore(Request $request): RedirectResponse
    {
        $data = $this->validateQuestion($request);

        $this->examService->storeQuestion(SchoolContext::requireSchoolId(), $data);

        return redirect()
            ->route('school.exams.questions.index')
            ->with('success', __('school.exams.saved'));
    }

    public function questionsEdit(int $question)
    {
        $model = $this->examService->findQuestion(SchoolContext::requireSchoolId(), $question);

        return $this->schoolView('exams.questions.edit', [
            'pageTitle' => __('school.exams.questions.edit_title'),
            'breadcrumb' => $this->breadcrumb(__('school.exams.questions.title'), route('school.exams.questions.index'), __('school.exams.questions.edit_title')),
            'question' => $model,
        ]);
    }

    public function questionsUpdate(Request $request, int $question): RedirectResponse
    {
        $model = $this->examService->findQuestion(SchoolContext::requireSchoolId(), $question);
        $data = $this->validateQuestion($request);

        $this->examService->updateQuestion($model, $data);

        return redirect()
            ->route('school.exams.questions.index')
            ->with('success', __('school.exams.updated'));
    }

    public function questionsDestroy(int $question): RedirectResponse
    {
        $model = $this->examService->findQuestion(SchoolContext::requireSchoolId(), $question);
        $this->examService->deleteQuestion($model);

        return redirect()
            ->route('school.exams.questions.index')
            ->with('success', __('school.exams.deleted'));
    }

    public function questionBankIndex(Request $request)
    {
        $data = $this->examService->questionBankIndex(
            SchoolContext::requireSchoolId(),
            $request->query('q')
        );

        return $this->schoolView('exams.question-bank.index', array_merge([
            'pageTitle' => __('school.exams.question_bank.title'),
            'breadcrumb' => $this->breadcrumb(__('school.exams.question_bank.title')),
        ], $data));
    }

    public function questionBankCreate()
    {
        return $this->schoolView('exams.question-bank.create', [
            'pageTitle' => __('school.exams.question_bank.add_title'),
            'breadcrumb' => $this->breadcrumb(__('school.exams.question_bank.title'), route('school.exams.question-bank.index'), __('school.exams.question_bank.add_title')),
        ]);
    }

    public function questionBankStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'school_class_id' => ['required', 'integer', 'exists:school_classes,id'],
            'subject_id' => ['required', 'integer', 'exists:subjects,id'],
            'description' => ['nullable', 'string'],
        ]);

        $this->examService->storeQuestionBank(SchoolContext::requireSchoolId(), $data);

        return redirect()
            ->route('school.exams.question-bank.index')
            ->with('success', __('school.exams.saved'));
    }

    public function questionBankDestroy(int $bank): RedirectResponse
    {
        $model = $this->banksForSchool($bank);
        $this->examService->deleteQuestionBank($model);

        return redirect()
            ->route('school.exams.question-bank.index')
            ->with('success', __('school.exams.deleted'));
    }

    public function importIndex()
    {
        return $this->schoolView('exams.import.index', [
            'pageTitle' => __('school.exams.import.title'),
            'breadcrumb' => $this->breadcrumb(__('school.exams.import.title')),
        ]);
    }

    public function importSample(): StreamedResponse
    {
        $headers = ['Type', 'Question', 'Class', 'Section', 'Chapter', 'Subject', 'Marks', 'Answer', 'Option A', 'Option B', 'Option C', 'Option D'];
        $sample = [
            ['MCQ', 'What is 2+2?', '1', 'A', 'Numbers', 'Mathematics', '2', '4', '3', '4', '5', '6'],
        ];

        return response()->streamDownload(function () use ($headers, $sample) {
            $out = fopen('php://output', 'w');
            fputcsv($out, $headers);
            foreach ($sample as $row) {
                fputcsv($out, $row);
            }
            fclose($out);
        }, 'exam-questions-sample.csv', ['Content-Type' => 'text/csv']);
    }

    public function importStore(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:10240'],
        ]);

        $count = $this->examService->importQuestions(
            SchoolContext::requireSchoolId(),
            $request->file('file')
        );

        return redirect()
            ->route('school.exams.import.index')
            ->with('success', __('school.exams.imported', ['count' => $count]));
    }

    public function generatorIndex()
    {
        $data = $this->examService->generatorIndex(SchoolContext::requireSchoolId());

        return $this->schoolView('exams.generator.index', array_merge([
            'pageTitle' => __('school.exams.generator.title'),
            'breadcrumb' => $this->breadcrumb(__('school.exams.generator.title')),
        ], $data));
    }

    public function generatorCreate()
    {
        return $this->schoolView('exams.generator.create', [
            'pageTitle' => __('school.exams.generator.add_title'),
            'breadcrumb' => $this->breadcrumb(__('school.exams.generator.title'), route('school.exams.generator.index'), __('school.exams.generator.add_title')),
        ]);
    }

    public function generatorStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'school_class_id' => ['required', 'integer', 'exists:school_classes,id'],
            'subject_id' => ['required', 'integer', 'exists:subjects,id'],
            'num_questions' => ['required', 'integer', 'min:1', 'max:200'],
            'total_marks' => ['nullable', 'integer', 'min:1'],
        ]);

        $this->examService->storeGeneratedPaper(SchoolContext::requireSchoolId(), $data);

        return redirect()
            ->route('school.exams.generator.index')
            ->with('success', __('school.exams.generated'));
    }

    public function generatorDestroy(int $exam): RedirectResponse
    {
        $model = $this->examForSchool($exam);
        abort_unless($model->type === 'generated', 404);
        $this->examService->deleteExam($model);

        return redirect()
            ->route('school.exams.generator.index')
            ->with('success', __('school.exams.deleted'));
    }

    public function onlineIndex()
    {
        $data = $this->examService->onlineIndex(SchoolContext::requireSchoolId());

        return $this->schoolView('exams.online.index', array_merge([
            'pageTitle' => __('school.exams.online.title'),
            'breadcrumb' => $this->breadcrumb(__('school.exams.online.title')),
        ], $data));
    }

    public function onlineCreate()
    {
        return $this->schoolView('exams.online.create', [
            'pageTitle' => __('school.exams.online.add_title'),
            'breadcrumb' => $this->breadcrumb(__('school.exams.online.title'), route('school.exams.online.index'), __('school.exams.online.add_title')),
        ]);
    }

    public function onlineStore(Request $request): RedirectResponse
    {
        $data = $this->validateExam($request, true);

        $this->examService->storeOnlineExam(SchoolContext::requireSchoolId(), $data);

        return redirect()
            ->route('school.exams.online.index')
            ->with('success', __('school.exams.saved'));
    }

    public function onlineDestroy(int $exam): RedirectResponse
    {
        $model = $this->examForSchool($exam);
        abort_unless($model->type === 'online', 404);
        $this->examService->deleteExam($model);

        return redirect()
            ->route('school.exams.online.index')
            ->with('success', __('school.exams.deleted'));
    }

    public function internalIndex()
    {
        $data = $this->examService->internalIndex(SchoolContext::requireSchoolId());

        return $this->schoolView('exams.internal.index', array_merge([
            'pageTitle' => __('school.exams.internal.title'),
            'breadcrumb' => $this->breadcrumb(__('school.exams.internal.title')),
        ], $data));
    }

    public function internalCreate()
    {
        return $this->schoolView('exams.internal.create', [
            'pageTitle' => __('school.exams.internal.add_title'),
            'breadcrumb' => $this->breadcrumb(__('school.exams.internal.title'), route('school.exams.internal.index'), __('school.exams.internal.add_title')),
        ]);
    }

    public function internalStore(Request $request): RedirectResponse
    {
        $data = $this->validateExam($request, false);

        $this->examService->storeInternalExam(SchoolContext::requireSchoolId(), $data);

        return redirect()
            ->route('school.exams.internal.index')
            ->with('success', __('school.exams.saved'));
    }

    public function internalDestroy(int $exam): RedirectResponse
    {
        $model = $this->examForSchool($exam);
        abort_unless($model->type === 'internal', 404);
        $this->examService->deleteExam($model);

        return redirect()
            ->route('school.exams.internal.index')
            ->with('success', __('school.exams.deleted'));
    }

    public function resultsIndex(Request $request)
    {
        $data = $this->examService->resultsIndex(
            SchoolContext::requireSchoolId(),
            $request->only(['exam', 'class', 'section'])
        );

        return $this->schoolView('exams.results.index', array_merge([
            'pageTitle' => __('school.exams.results.title'),
            'breadcrumb' => $this->breadcrumb(__('school.exams.results.title')),
        ], $data));
    }

    public function resultsExport(Request $request): StreamedResponse
    {
        $filters = $request->only(['exam', 'class', 'section']);
        $rows = $this->examService->resultsExportRows(SchoolContext::requireSchoolId(), $filters);
        $filename = 'exam-results-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Student', 'Exam', 'Class', 'Section', 'Status', 'Result', 'Grade']);
            foreach ($rows as $row) {
                fputcsv($out, [
                    $row['student'],
                    $row['exam'],
                    $row['class'],
                    $row['section'],
                    $row['status'],
                    $row['result'],
                    $row['grade'] ?? '',
                ]);
            }
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function resultsStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'exam_id' => ['required', 'integer', 'exists:exams,id'],
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'marks_obtained' => ['required', 'numeric', 'min:0'],
            'remarks' => ['nullable', 'string', 'max:500'],
        ]);

        $this->examService->recordResult(SchoolContext::requireSchoolId(), $data);

        return redirect()
            ->route('school.exams.results.index')
            ->with('success', __('school.exams.saved'));
    }

    public function reportIndex(Request $request)
    {
        $data = $this->examService->reportIndex(
            SchoolContext::requireSchoolId(),
            $request->filled('student_id') ? (int) $request->query('student_id') : null,
            $request->filled('exam_id') ? (int) $request->query('exam_id') : null
        );

        return $this->schoolView('exams.report.index', array_merge([
            'pageTitle' => __('school.exams.report.title'),
            'breadcrumb' => $this->breadcrumb(__('school.exams.report.title')),
        ], $data));
    }

    public function reportPrint(Request $request)
    {
        $data = $this->examService->reportIndex(
            SchoolContext::requireSchoolId(),
            $request->filled('student_id') ? (int) $request->query('student_id') : null,
            $request->filled('exam_id') ? (int) $request->query('exam_id') : null
        );

        $admin = auth('school')->user();
        $school = $admin?->school;

        return response()->view('web.school.exams.report.print', array_merge($data, [
            'schoolName' => $school?->name ?? 'E-School',
            'schoolAddress' => $school?->address ?? '',
            'autoPrint' => true,
        ]));
    }

    public function gradingIndex(Request $request)
    {
        $data = $this->examService->gradingIndex(
            SchoolContext::requireSchoolId(),
            $request->filled('subject') ? (int) $request->query('subject') : null
        );

        return $this->schoolView('exams.grading.index', array_merge([
            'pageTitle' => __('school.exams.grading.title'),
            'breadcrumb' => $this->breadcrumb(__('school.exams.grading.title')),
        ], $data));
    }

    public function gradingCreate()
    {
        return $this->schoolView('exams.grading.create', [
            'pageTitle' => __('school.exams.grading.add_title'),
            'breadcrumb' => $this->breadcrumb(__('school.exams.grading.title'), route('school.exams.grading.index'), __('school.exams.grading.add_title')),
        ]);
    }

    public function gradingStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'subject_id' => ['required', 'integer', 'exists:subjects,id'],
            'grade' => ['required', 'string', 'max:10'],
            'min_marks' => ['required', 'numeric', 'min:0', 'max:100'],
            'max_marks' => ['required', 'numeric', 'min:0', 'max:100', 'gte:min_marks'],
            'remarks' => ['nullable', 'string', 'max:255'],
        ]);

        $this->examService->storeGradingScale(SchoolContext::requireSchoolId(), $data);

        return redirect()
            ->route('school.exams.grading.index')
            ->with('success', __('school.exams.saved'));
    }

    public function gradingDestroy(int $grading): RedirectResponse
    {
        $model = $this->examService->findGradingScale(SchoolContext::requireSchoolId(), $grading);
        $this->examService->deleteGradingScale($model);

        return redirect()
            ->route('school.exams.grading.index')
            ->with('success', __('school.exams.deleted'));
    }

    protected function validateQuestion(Request $request): array
    {
        return $request->validate([
            'type' => ['required', 'string', 'max:50'],
            'school_class_id' => ['required', 'integer', 'exists:school_classes,id'],
            'section' => ['nullable', 'string', 'max:50'],
            'subject_id' => ['required', 'integer', 'exists:subjects,id'],
            'chapter' => ['nullable', 'string', 'max:255'],
            'marks' => ['required', 'integer', 'min:1'],
            'question' => ['required', 'string'],
            'option_a' => ['nullable', 'string', 'max:500'],
            'option_b' => ['nullable', 'string', 'max:500'],
            'option_c' => ['nullable', 'string', 'max:500'],
            'option_d' => ['nullable', 'string', 'max:500'],
            'answer' => ['nullable', 'string', 'max:500'],
            'explanation' => ['nullable', 'string'],
        ]);
    }

    protected function validateExam(Request $request, bool $online): array
    {
        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'school_class_id' => ['required', 'integer', 'exists:school_classes,id'],
            'section' => ['nullable', 'string', 'max:50'],
            'subject_id' => ['nullable', 'integer', 'exists:subjects,id'],
            'date' => ['required', 'date'],
            'start_time' => ['nullable', 'date_format:H:i'],
            'total_marks' => ['nullable', 'integer', 'min:1'],
            'passing_marks' => ['nullable', 'integer', 'min:1'],
        ];

        if ($online) {
            $rules['duration_minutes'] = ['nullable', 'integer', 'min:1'];
            $rules['end_time'] = ['nullable', 'date_format:H:i'];
        } else {
            $rules['exam_subtype'] = ['nullable', 'string', 'max:50'];
        }

        return $request->validate($rules);
    }

    protected function examForSchool(int $id): Exam
    {
        return $this->examService->findExam(SchoolContext::requireSchoolId(), $id);
    }

    protected function banksForSchool(int $id): QuestionBank
    {
        return QuestionBank::query()
            ->where('school_id', SchoolContext::requireSchoolId())
            ->whereKey($id)
            ->firstOrFail();
    }

    private function breadcrumb(string $section, ?string $sectionUrl = null, ?string $current = null): array
    {
        $items = [
            ['label' => __('school.students.overview'), 'url' => route('school.dashboard')],
            ['label' => __('school.exams.menu_title')],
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
