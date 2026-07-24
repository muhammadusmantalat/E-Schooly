<?php

namespace App\Services\School;

use App\Models\Exam;
use App\Models\ExamQuestion;
use App\Models\ExamResult;
use App\Models\GradingScale;
use App\Models\QuestionBank;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Models\Subject;
use App\Repositories\ExamQuestionRepository;
use App\Repositories\ExamRepository;
use App\Repositories\GradingScaleRepository;
use App\Repositories\QuestionBankRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SchoolExamService
{
    public function __construct(
        protected ExamQuestionRepository $questions,
        protected QuestionBankRepository $banks,
        protected ExamRepository $exams,
        protected GradingScaleRepository $gradingScales,
    ) {
    }

    /**
     * @param  array{q?: string|null, class?: int|null, subject?: int|null, type?: string|null}  $filters
     */
    public function questionsIndex(int $schoolId, array $filters = []): array
    {
        $type = $this->normalizeQuestionTypeFilter($filters['type'] ?? null);

        $items = $this->questions->filteredList($schoolId, [
            'q' => $filters['q'] ?? null,
            'school_class_id' => $filters['class'] ?? null,
            'subject_id' => $filters['subject'] ?? null,
            'type' => $type,
        ]);

        return [
            'questions' => $this->formatQuestions($items),
            'filters' => [
                'q' => $filters['q'] ?? '',
                'class' => $filters['class'] ?? '',
                'subject' => $filters['subject'] ?? '',
                'type' => $filters['type'] ?? '',
            ],
        ];
    }

    public function findQuestion(int $schoolId, int $id): ExamQuestion
    {
        return $this->questions->findOrFailForSchool($schoolId, $id, ['schoolClass', 'subject']);
    }

    public function storeQuestion(int $schoolId, array $data): ExamQuestion
    {
        return $this->questions->create($this->questionPayload($schoolId, $data));
    }

    public function updateQuestion(ExamQuestion $question, array $data): ExamQuestion
    {
        return $this->questions->update($question, $this->questionPayload((int) $question->school_id, $data, false));
    }

    public function deleteQuestion(ExamQuestion $question): void
    {
        $this->questions->delete($question);
    }

    public function questionBankIndex(int $schoolId, ?string $search = null): array
    {
        $items = $this->banks->listForSchool($schoolId, $search);

        return [
            'banks' => $items->map(fn (QuestionBank $bank) => [
                'id' => $bank->id,
                'title' => $bank->title,
                'class' => 'Class '.($bank->schoolClass?->name ?? '—'),
                'subject' => $bank->subject?->name ?? '—',
            ])->all(),
        ];
    }

    public function storeQuestionBank(int $schoolId, array $data): QuestionBank
    {
        return $this->banks->create([
            'school_id' => $schoolId,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'school_class_id' => (int) $data['school_class_id'],
            'subject_id' => (int) $data['subject_id'],
            'status' => 'active',
        ]);
    }

    public function deleteQuestionBank(QuestionBank $bank): void
    {
        $this->banks->delete($bank);
    }

    public function importQuestions(int $schoolId, UploadedFile $file): int
    {
        $handle = fopen($file->getRealPath(), 'r');
        if ($handle === false) {
            throw ValidationException::withMessages(['file' => 'Unable to read the uploaded file.']);
        }

        $header = fgetcsv($handle);
        if (! $header) {
            fclose($handle);
            throw ValidationException::withMessages(['file' => 'The CSV file is empty.']);
        }

        $map = $this->csvHeaderMap($header);
        $imported = 0;

        while (($row = fgetcsv($handle)) !== false) {
            if ($this->rowIsEmpty($row)) {
                continue;
            }

            $data = $this->rowFromCsv($map, $row);
            if (! $data['question']) {
                continue;
            }

            $classId = $this->resolveClassId($schoolId, $data['class']);
            $subjectId = $this->resolveSubjectId($schoolId, $data['subject']);

            $this->questions->create([
                'school_id' => $schoolId,
                'type' => $this->normalizeQuestionType($data['type'] ?? 'mcq'),
                'question' => $data['question'],
                'school_class_id' => $classId,
                'subject_id' => $subjectId,
                'section' => $data['section'] ?: null,
                'chapter' => $data['chapter'] ?: null,
                'marks' => max(1, (int) ($data['marks'] ?: 1)),
                'answer' => $data['answer'] ?: null,
                'options' => $data['options'] ?: null,
                'status' => 'active',
            ]);

            $imported++;
        }

        fclose($handle);

        return $imported;
    }

    public function generatorIndex(int $schoolId): array
    {
        return [
            'papers' => $this->formatGeneratedPapers(
                $this->exams->listForSchool($schoolId, 'generated')
            ),
        ];
    }

    public function storeGeneratedPaper(int $schoolId, array $data): Exam
    {
        $classId = (int) $data['school_class_id'];
        $subjectId = (int) $data['subject_id'];
        $count = max(1, (int) ($data['num_questions'] ?? 10));
        $totalMarks = max(1, (int) ($data['total_marks'] ?? 100));

        $pool = $this->questions->filteredList($schoolId, [
            'school_class_id' => $classId,
            'subject_id' => $subjectId,
        ]);

        if ($pool->isEmpty()) {
            throw ValidationException::withMessages([
                'school_class_id' => 'No questions found for the selected class and subject.',
            ]);
        }

        $selected = $pool->shuffle()->take(min($count, $pool->count()));

        return DB::transaction(function () use ($schoolId, $data, $classId, $subjectId, $selected, $totalMarks) {
            $bank = $this->banks->create([
                'school_id' => $schoolId,
                'title' => $data['title'],
                'description' => 'Auto-generated question paper',
                'school_class_id' => $classId,
                'subject_id' => $subjectId,
                'status' => 'active',
            ]);

            $bank->questions()->sync($selected->pluck('id')->all());

            return $this->exams->create([
                'school_id' => $schoolId,
                'type' => 'generated',
                'title' => $data['title'],
                'school_class_id' => $classId,
                'subject_id' => $subjectId,
                'question_bank_id' => $bank->id,
                'total_marks' => $totalMarks,
                'passing_marks' => (int) round($totalMarks * 0.33),
                'status' => 'draft',
            ]);
        });
    }

    public function onlineIndex(int $schoolId): array
    {
        return [
            'exams' => $this->mapExams($this->exams->listForSchool($schoolId, 'online')),
        ];
    }

    public function storeOnlineExam(int $schoolId, array $data): Exam
    {
        $exam = $this->exams->create($this->examPayload($schoolId, $data, 'online'));

        $this->seedPendingResults($exam);

        return $exam;
    }

    public function internalIndex(int $schoolId): array
    {
        return [
            'exams' => $this->mapInternalExams($this->exams->listForSchool($schoolId, 'internal')),
        ];
    }

    public function storeInternalExam(int $schoolId, array $data): Exam
    {
        $title = $data['title'];
        if (! empty($data['exam_subtype'])) {
            $title = trim($data['exam_subtype'].' — '.$title);
        }

        $payload = $this->examPayload($schoolId, array_merge($data, ['title' => $title]), 'internal');
        $exam = $this->exams->create($payload);

        $this->seedPendingResults($exam);

        return $exam;
    }

    public function findExam(int $schoolId, int $id): Exam
    {
        return $this->exams->findOrFailForSchool($schoolId, $id);
    }

    public function deleteExam(Exam $exam): void
    {
        $this->exams->delete($exam);
    }

    /**
     * @param  array{exam?: int|null, class?: string|null, section?: string|null}  $filters
     */
    public function resultsIndex(int $schoolId, array $filters = []): array
    {
        $examIds = Exam::query()->where('school_id', $schoolId)->pluck('id');

        $query = ExamResult::query()
            ->whereIn('exam_id', $examIds)
            ->with([
                'student:id,name,school_class_id,section_id,class,section',
                'student.schoolClass:id,name',
                'student.sectionModel:id,name',
                'exam:id,title,total_marks',
            ])
            ->latest('id');

        if (! empty($filters['exam'])) {
            $query->where('exam_id', (int) $filters['exam']);
        }

        if (! empty($filters['class'])) {
            $className = (string) $filters['class'];
            $query->whereHas('student', function ($q) use ($className) {
                $q->where('class', $className)
                    ->orWhereHas('schoolClass', fn ($cq) => $cq->where('name', $className));
            });
        }

        if (! empty($filters['section'])) {
            $sectionName = (string) $filters['section'];
            $query->whereHas('student', function ($q) use ($sectionName) {
                $q->where('section', $sectionName)
                    ->orWhereHas('sectionModel', fn ($sq) => $sq->where('name', $sectionName));
            });
        }

        $results = $query->limit(500)->get();

        $students = Student::query()
            ->where('school_id', $schoolId)
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name', 'class', 'section'])
            ->map(fn (Student $s) => [
                'id' => $s->id,
                'label' => trim($s->name.' — '.($s->class ?? '').($s->section ? '-'.$s->section : '')),
            ])
            ->all();

        return [
            'results' => $results->map(fn (ExamResult $r) => [
                'id' => $r->id,
                'student' => $r->student?->name ?? '—',
                'exam' => $r->exam?->title ?? '—',
                'class' => $r->student?->schoolClass?->name ?? ($r->student?->class ?? '—'),
                'section' => $r->student?->section ?: ($r->student?->sectionModel?->name ?? '—'),
                'status' => $this->mapResultStatus($r),
                'result' => $this->formatResultScore($r),
                'marks_obtained' => (float) $r->marks_obtained,
                'grade' => $r->grade,
            ])->all(),
            'students' => $students,
            'exams' => Exam::query()
                ->where('school_id', $schoolId)
                ->orderByDesc('id')
                ->get(['id', 'title'])
                ->map(fn (Exam $e) => ['id' => $e->id, 'name' => $e->title])
                ->all(),
            'filters' => [
                'exam' => $filters['exam'] ?? '',
                'class' => $filters['class'] ?? '',
                'section' => $filters['section'] ?? '',
            ],
        ];
    }

    /**
     * @param  array{exam?: int|null, class?: string|null, section?: string|null}  $filters
     * @return list<array<string, mixed>>
     */
    public function resultsExportRows(int $schoolId, array $filters = []): array
    {
        return $this->resultsIndex($schoolId, $filters)['results'];
    }

    public function recordResult(int $schoolId, array $data): ExamResult
    {
        $exam = $this->findExam($schoolId, (int) $data['exam_id']);
        $student = Student::query()
            ->where('school_id', $schoolId)
            ->whereKey((int) $data['student_id'])
            ->firstOrFail();

        $marks = (float) $data['marks_obtained'];
        $total = max(1, (int) $exam->total_marks);
        $pct = ($marks / $total) * 100;
        $grade = $this->gradeFromPercentage($pct);
        $status = $marks >= (float) $exam->passing_marks ? 'pass' : 'fail';

        return ExamResult::query()->updateOrCreate(
            ['exam_id' => $exam->id, 'student_id' => $student->id],
            [
                'marks_obtained' => $marks,
                'grade' => $grade,
                'status' => $status,
                'remarks' => $data['remarks'] ?? null,
            ]
        );
    }

    public function reportIndex(int $schoolId, ?int $studentId = null, ?int $examId = null): array
    {
        $students = Student::query()
            ->where('school_id', $schoolId)
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name', 'class', 'section'])
            ->map(fn ($s) => [
                'id' => $s->id,
                'label' => trim($s->name.' — '.($s->class ?? '').($s->section ? '-'.$s->section : '')),
                'name' => $s->name,
            ])
            ->all();

        $exams = Exam::query()
            ->where('school_id', $schoolId)
            ->orderByDesc('id')
            ->get(['id', 'title'])
            ->map(fn (Exam $e) => ['id' => $e->id, 'name' => $e->title])
            ->all();

        if ($studentId) {
            $belongs = collect($students)->contains(fn ($s) => (int) $s['id'] === $studentId);
            if (! $belongs) {
                $studentId = null;
            }
        }

        if ($examId) {
            $belongs = collect($exams)->contains(fn ($e) => (int) $e['id'] === $examId);
            if (! $belongs) {
                $examId = null;
            }
        }

        $query = ExamResult::query()
            ->whereHas('exam', fn ($q) => $q->where('school_id', $schoolId))
            ->with(['exam.subject:id,name', 'student:id,name,class,section'])
            ->where('status', '!=', 'pending');

        if ($studentId) {
            $query->where('student_id', $studentId);
        }

        if ($examId) {
            $query->where('exam_id', $examId);
        }

        $results = $query->limit(500)->get();

        $grouped = $results->groupBy(fn (ExamResult $r) => $r->exam?->subject?->name ?? 'General');

        $subjects = $grouped->map(function ($group, $subject) {
            $obtained = $group->sum('marks_obtained');
            $total = $group->sum(fn (ExamResult $r) => $r->exam?->total_marks ?? 100);
            $pct = $total > 0 ? round(($obtained / $total) * 100, 1) : 0;
            $status = $pct >= 33 ? 'pass' : 'fail';

            return [
                'subject' => $subject,
                'obtained' => (int) $obtained,
                'total' => (int) $total,
                'percentage' => $pct.'%',
                'grade' => $this->gradeFromPercentage($pct),
                'status' => $status,
            ];
        })->values()->all();

        $overallPct = collect($subjects)->avg(fn ($s) => (float) rtrim($s['percentage'], '%')) ?: 0;
        $hasResults = count($subjects) > 0;

        $selectedStudent = $studentId
            ? collect($students)->firstWhere('id', $studentId)
            : null;
        $selectedExam = $examId
            ? collect($exams)->firstWhere('id', $examId)
            : null;

        return [
            'subjects' => $subjects,
            'summary' => [
                'percentage' => $hasResults ? number_format($overallPct, 1).'%' : '—',
                'grade' => $hasResults ? $this->gradeFromPercentage($overallPct) : '—',
                'result' => $hasResults
                    ? ($overallPct >= 33 ? __('school.exams.report.pass') : __('school.exams.report.fail'))
                    : '—',
                'is_pass' => $hasResults && $overallPct >= 33,
            ],
            'students' => $students,
            'exams' => $exams,
            'filters' => [
                'student_id' => $studentId,
                'exam_id' => $examId,
            ],
            'selectedStudent' => $selectedStudent,
            'selectedExam' => $selectedExam,
            'hasResults' => $hasResults,
        ];
    }

    public function gradingIndex(int $schoolId, ?int $subjectId = null): array
    {
        $items = $this->gradingScales->listForSchool($schoolId);

        if ($subjectId) {
            $items = $items->where('subject_id', $subjectId)->values();
        }

        return [
            'grades' => $items->map(fn (GradingScale $row) => [
                'id' => $row->id,
                'subject' => $row->subject?->name ?? '—',
                'grade' => $row->grade,
                'max' => (int) $row->max_marks,
                'min' => (int) $row->min_marks,
            ])->all(),
            'filters' => ['subject' => $subjectId ?? ''],
        ];
    }

    public function storeGradingScale(int $schoolId, array $data): GradingScale
    {
        return $this->gradingScales->create([
            'school_id' => $schoolId,
            'subject_id' => (int) $data['subject_id'],
            'grade' => $data['grade'],
            'min_marks' => $data['min_marks'],
            'max_marks' => $data['max_marks'],
            'remarks' => $data['remarks'] ?? null,
        ]);
    }

    public function deleteGradingScale(GradingScale $scale): void
    {
        $this->gradingScales->delete($scale);
    }

    public function findGradingScale(int $schoolId, int $id): GradingScale
    {
        return $this->gradingScales->findOrFailForSchool($schoolId, $id, ['subject']);
    }

    protected function questionPayload(int $schoolId, array $data, bool $includeSchool = true): array
    {
        $options = $this->buildOptions($data);

        $payload = [
            'subject_id' => (int) $data['subject_id'],
            'school_class_id' => (int) $data['school_class_id'],
            'section' => $data['section'] ?? null,
            'chapter' => $data['chapter'] ?? null,
            'type' => $this->normalizeQuestionType($data['type'] ?? 'mcq'),
            'question' => $data['question'],
            'options' => $options ?: null,
            'answer' => $data['answer'] ?? null,
            'marks' => max(1, (int) ($data['marks'] ?? 1)),
            'status' => 'active',
        ];

        if ($includeSchool) {
            $payload['school_id'] = $schoolId;
        }

        return $payload;
    }

    protected function buildOptions(array $data): ?array
    {
        $options = array_values(array_filter([
            $data['option_a'] ?? null,
            $data['option_b'] ?? null,
            $data['option_c'] ?? null,
            $data['option_d'] ?? null,
        ], fn ($v) => filled($v)));

        $extra = [];
        if (! empty($data['explanation'])) {
            $extra['explanation'] = $data['explanation'];
        }

        if ($options === [] && $extra === []) {
            return null;
        }

        return array_merge(['choices' => $options], $extra);
    }

    protected function examPayload(int $schoolId, array $data, string $type): array
    {
        $scheduledAt = null;
        if (! empty($data['date'])) {
            $time = $data['start_time'] ?? '09:00';
            $scheduledAt = Carbon::parse($data['date'].' '.$time);
        }

        $sectionId = null;
        if (! empty($data['section_id'])) {
            $sectionId = (int) $data['section_id'];
        } elseif (! empty($data['section']) && ! empty($data['school_class_id'])) {
            $sectionId = $this->resolveSectionId($schoolId, (int) $data['school_class_id'], $data['section']);
        }

        return [
            'school_id' => $schoolId,
            'type' => $type,
            'title' => $data['title'],
            'school_class_id' => (int) $data['school_class_id'],
            'section_id' => $sectionId,
            'subject_id' => ! empty($data['subject_id']) ? (int) $data['subject_id'] : null,
            'total_marks' => max(1, (int) ($data['total_marks'] ?? 100)),
            'passing_marks' => max(1, (int) ($data['passing_marks'] ?? 33)),
            'scheduled_at' => $scheduledAt,
            'duration_minutes' => ! empty($data['duration_minutes']) ? (int) $data['duration_minutes'] : null,
            'status' => 'scheduled',
        ];
    }

    protected function seedPendingResults(Exam $exam): void
    {
        $students = Student::query()
            ->where('school_id', $exam->school_id)
            ->where('status', 'active')
            ->when($exam->school_class_id, function ($q) use ($exam) {
                $className = SchoolClass::query()->whereKey($exam->school_class_id)->value('name');
                $q->where(function ($inner) use ($exam, $className) {
                    $inner->where('school_class_id', $exam->school_class_id);
                    if ($className) {
                        $inner->orWhere('class', $className);
                    }
                });
            })
            ->when($exam->section_id, function ($q) use ($exam) {
                $sectionName = Section::query()->whereKey($exam->section_id)->value('name');
                $q->where(function ($inner) use ($exam, $sectionName) {
                    $inner->where('section_id', $exam->section_id);
                    if ($sectionName) {
                        $inner->orWhere('section', $sectionName);
                    }
                });
            })
            ->get(['id']);

        foreach ($students as $student) {
            ExamResult::query()->firstOrCreate(
                ['exam_id' => $exam->id, 'student_id' => $student->id],
                ['status' => 'pending', 'marks_obtained' => 0]
            );
        }
    }

    protected function resolveClassId(int $schoolId, ?string $name): ?int
    {
        if (! $name) {
            return null;
        }

        return SchoolClass::query()
            ->where('school_id', $schoolId)
            ->where('name', $name)
            ->value('id');
    }

    protected function resolveSubjectId(int $schoolId, ?string $name): ?int
    {
        if (! $name) {
            return null;
        }

        return Subject::query()
            ->where('school_id', $schoolId)
            ->where('name', $name)
            ->value('id');
    }

    protected function resolveSectionId(int $schoolId, int $classId, ?string $name): ?int
    {
        if (! $name) {
            return null;
        }

        return Section::query()
            ->where('school_id', $schoolId)
            ->where('school_class_id', $classId)
            ->where('name', $name)
            ->value('id');
    }

    protected function normalizeQuestionType(string $type): string
    {
        $type = strtolower(trim($type));

        return match ($type) {
            'mcq', 'multiple choice' => 'mcq',
            'short', 'short question' => 'short',
            'long', 'long question' => 'long',
            'true_false', 'true/false', 'true false' => 'true_false',
            'fill_blank', 'fill in the blanks', 'fill in the blanks' => 'fill_blank',
            default => in_array($type, ['mcq', 'short', 'long', 'true_false', 'fill_blank'], true) ? $type : 'mcq',
        };
    }

    protected function normalizeQuestionTypeFilter(?string $type): ?string
    {
        if (! $type) {
            return null;
        }

        return $this->normalizeQuestionType($type);
    }

    protected function formatQuestions(Collection $items): array
    {
        return $items->map(fn (ExamQuestion $q) => [
            'id' => $q->id,
            'type' => $this->formatQuestionType($q->type),
            'question' => $q->question,
            'class' => $q->schoolClass?->name ?? '—',
            'section' => $q->section ?: '—',
            'chapter' => $q->chapter ?: '—',
            'marks' => (int) $q->marks,
        ])->all();
    }

    protected function formatGeneratedPapers(Collection $exams): array
    {
        return $exams->map(fn (Exam $exam) => [
            'id' => $exam->id,
            'title' => $exam->title,
            'class' => 'Class '.($exam->schoolClass?->name ?? '—'),
            'subject' => $exam->subject?->name ?? '—',
        ])->all();
    }

    protected function mapExams(Collection $exams): array
    {
        return $exams->map(function (Exam $exam) {
            $scheduled = $exam->scheduled_at ? Carbon::parse($exam->scheduled_at) : null;
            $end = $scheduled && $exam->duration_minutes
                ? $scheduled->copy()->addMinutes($exam->duration_minutes)
                : null;

            $class = $exam->schoolClass?->name ?? '—';
            $section = $exam->section?->name;

            return [
                'id' => $exam->id,
                'name' => $exam->title,
                'code' => 'EXM-'.str_pad((string) $exam->id, 3, '0', STR_PAD_LEFT),
                'class' => $section ? "{$class}{$section}" : $class,
                'subject' => $exam->subject?->name ?? '—',
                'date' => $scheduled?->format('d M Y') ?? '—',
                'start' => $scheduled?->format('h:i A') ?? '—',
                'end' => $end?->format('h:i A') ?? '—',
                'marks' => (int) $exam->total_marks,
                'passing' => (int) $exam->passing_marks,
                'status' => $this->mapExamStatus($exam->status),
            ];
        })->all();
    }

    protected function mapInternalExams(Collection $exams): array
    {
        return $exams->map(function (Exam $exam) {
            $class = $exam->schoolClass?->name ?? '—';
            $section = $exam->section?->name;

            return [
                'id' => $exam->id,
                'name' => $exam->title,
                'code' => 'INT-'.str_pad((string) $exam->id, 3, '0', STR_PAD_LEFT),
                'class' => $section ? "{$class}{$section}" : $class,
                'subject' => $exam->subject?->name ?? '—',
                'date' => $exam->scheduled_at?->format('d M Y') ?? '—',
                'status' => $this->mapExamStatus($exam->status),
            ];
        })->all();
    }

    protected function mapExamStatus(string $status): string
    {
        return match ($status) {
            'completed' => 'completed',
            'active' => 'active',
            'scheduled', 'draft' => 'scheduled',
            default => 'scheduled',
        };
    }

    protected function mapResultStatus(ExamResult $result): string
    {
        return match ($result->status) {
            'pending' => 'not_started',
            'absent' => 'in_progress',
            default => 'completed',
        };
    }

    protected function formatResultScore(ExamResult $result): string
    {
        if ($result->status === 'pending') {
            return '—';
        }

        $total = (int) ($result->exam?->total_marks ?? 0);
        if ($total <= 0) {
            return $result->grade ?: '—';
        }

        $pct = round(((float) $result->marks_obtained / $total) * 100);

        return $pct.'%';
    }

    protected function formatQuestionType(string $type): string
    {
        return match ($type) {
            'mcq' => 'MCQ',
            'true_false' => 'True/False',
            'short' => 'Short Question',
            'long' => 'Long Question',
            'fill_blank' => 'Fill in the Blanks',
            default => ucfirst(str_replace('_', ' ', $type)),
        };
    }

    protected function gradeFromPercentage(float $pct): string
    {
        return match (true) {
            $pct >= 90 => 'A+',
            $pct >= 80 => 'A',
            $pct >= 70 => 'B+',
            $pct >= 60 => 'B',
            $pct >= 50 => 'C+',
            $pct >= 33 => 'C',
            default => 'F',
        };
    }

    /**
     * @param  array<int, string>  $header
     * @return array<string, int>
     */
    protected function csvHeaderMap(array $header): array
    {
        $map = [];
        foreach ($header as $index => $column) {
            $key = strtolower(trim(str_replace([' ', '-'], '_', $column)));
            $map[$key] = $index;
        }

        return $map;
    }

    /**
     * @param  array<string, int>  $map
     * @param  array<int, string|null>  $row
     * @return array{type: string, question: string, class: string, section: string, chapter: string, subject: string, marks: string, answer: string, options: ?array}
     */
    protected function rowFromCsv(array $map, array $row): array
    {
        $get = fn (string $key) => isset($map[$key]) ? trim((string) ($row[$map[$key]] ?? '')) : '';

        $options = array_values(array_filter([
            $get('option_a'),
            $get('option_b'),
            $get('option_c'),
            $get('option_d'),
        ]));

        return [
            'type' => $get('type'),
            'question' => $get('question'),
            'class' => $get('class'),
            'section' => $get('section'),
            'chapter' => $get('chapter'),
            'subject' => $get('subject'),
            'marks' => $get('marks'),
            'answer' => $get('answer'),
            'options' => $options ? ['choices' => $options] : null,
        ];
    }

    /**
     * @param  array<int, string|null>  $row
     */
    protected function rowIsEmpty(array $row): bool
    {
        foreach ($row as $cell) {
            if (trim((string) $cell) !== '') {
                return false;
            }
        }

        return true;
    }
}
