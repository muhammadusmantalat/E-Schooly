<?php

namespace App\Services\Teacher;

use App\Models\Exam;
use App\Models\ExamQuestion;
use App\Models\ExamResult;
use App\Models\QuestionBank;
use App\Models\Student;
use App\Models\Teacher;
use App\Services\School\SchoolExamService;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TeacherExamService
{
    public function __construct(
        private readonly SchoolExamService $schoolExamService,
    ) {}

    public function questionsIndex(Teacher $teacher): array
    {
        $questions = ExamQuestion::query()
            ->where('school_id', $teacher->school_id)
            ->where('created_by', $teacher->id)
            ->with(['schoolClass:id,name', 'subject:id,name'])
            ->latest('id')
            ->limit(200)
            ->get();

        return [
            'questions' => $questions->map(fn (ExamQuestion $q) => [
                'id' => $q->id,
                'type' => ucfirst(str_replace('_', ' ', $q->type)),
                'question' => $q->question,
                'class' => $q->schoolClass?->name ?? '—',
                'section' => $q->section ?: '—',
                'chapter' => $q->chapter ?: ($q->subject?->name ?? '—'),
                'marks' => (int) $q->marks,
            ])->all(),
        ];
    }

    public function findQuestion(Teacher $teacher, int $id): ExamQuestion
    {
        return ExamQuestion::query()
            ->where('school_id', $teacher->school_id)
            ->where('created_by', $teacher->id)
            ->whereKey($id)
            ->firstOrFail();
    }

    public function storeQuestion(Teacher $teacher, array $data): ExamQuestion
    {
        $question = $this->schoolExamService->storeQuestion((int) $teacher->school_id, $data);
        $question->update(['created_by' => $teacher->id]);

        return $question->fresh();
    }

    public function updateQuestion(Teacher $teacher, int $id, array $data): ExamQuestion
    {
        $question = $this->findQuestion($teacher, $id);

        return $this->schoolExamService->updateQuestion($question, $data);
    }

    public function deleteQuestion(Teacher $teacher, int $id): void
    {
        $this->schoolExamService->deleteQuestion($this->findQuestion($teacher, $id));
    }

    public function questionBankIndex(Teacher $teacher): array
    {
        $banks = QuestionBank::query()
            ->where('school_id', $teacher->school_id)
            ->where('created_by', $teacher->id)
            ->with(['schoolClass:id,name', 'subject:id,name'])
            ->latest('id')
            ->limit(200)
            ->get();

        return [
            'banks' => $banks->map(fn (QuestionBank $b) => [
                'id' => $b->id,
                'class' => 'Class '.($b->schoolClass?->name ?? '—'),
                'subject' => $b->subject?->name ?? '—',
                'title' => $b->title,
            ])->all(),
        ];
    }

    public function storeQuestionBank(Teacher $teacher, array $data): QuestionBank
    {
        $bank = $this->schoolExamService->storeQuestionBank((int) $teacher->school_id, $data);
        $bank->update(['created_by' => $teacher->id]);

        return $bank->fresh();
    }

    public function deleteQuestionBank(Teacher $teacher, int $id): void
    {
        $bank = QuestionBank::query()
            ->where('school_id', $teacher->school_id)
            ->where('created_by', $teacher->id)
            ->whereKey($id)
            ->firstOrFail();

        $this->schoolExamService->deleteQuestionBank($bank);
    }

    public function generatorIndex(Teacher $teacher): array
    {
        return [
            'papers' => $this->examsByType($teacher, 'generated'),
        ];
    }

    public function storeGeneratedPaper(Teacher $teacher, array $data): Exam
    {
        $exam = $this->schoolExamService->storeGeneratedPaper((int) $teacher->school_id, $data);
        $exam->update(['teacher_id' => $teacher->id]);

        return $exam->fresh();
    }

    public function onlineIndex(Teacher $teacher): array
    {
        return [
            'exams' => $this->mapExams($this->queryExams($teacher, 'online')),
        ];
    }

    public function storeOnlineExam(Teacher $teacher, array $data): Exam
    {
        $exam = $this->schoolExamService->storeOnlineExam((int) $teacher->school_id, $data);
        $exam->update(['teacher_id' => $teacher->id]);

        return $exam->fresh();
    }

    public function internalIndex(Teacher $teacher): array
    {
        return [
            'exams' => $this->mapInternalExams($this->queryExams($teacher, 'internal')),
        ];
    }

    public function storeInternalExam(Teacher $teacher, array $data): Exam
    {
        $exam = $this->schoolExamService->storeInternalExam((int) $teacher->school_id, $data);
        $exam->update(['teacher_id' => $teacher->id]);

        return $exam->fresh();
    }

    public function deleteExam(Teacher $teacher, int $id): void
    {
        $exam = Exam::query()
            ->where('school_id', $teacher->school_id)
            ->where(function ($q) use ($teacher) {
                $q->where('teacher_id', $teacher->id)->orWhereNull('teacher_id');
            })
            ->whereKey($id)
            ->firstOrFail();

        $this->schoolExamService->deleteExam($exam);
    }

    public function resultsIndex(Teacher $teacher): array
    {
        $examIds = Exam::query()
            ->where('school_id', $teacher->school_id)
            ->where(function ($q) use ($teacher) {
                $q->where('teacher_id', $teacher->id)->orWhereNull('teacher_id');
            })
            ->pluck('id');

        $results = ExamResult::query()
            ->whereIn('exam_id', $examIds)
            ->with(['student:id,name,school_class_id', 'student.schoolClass:id,name', 'exam:id,title,total_marks,subject_id', 'exam.subject:id,name'])
            ->latest('id')
            ->limit(200)
            ->get();

        $uploaded = $results->where('status', '!=', 'pending')->count();
        $pending = $results->where('status', 'pending')->count();

        $exams = Exam::query()
            ->where('school_id', $teacher->school_id)
            ->where(function ($q) use ($teacher) {
                $q->where('teacher_id', $teacher->id)->orWhereNull('teacher_id');
            })
            ->orderByDesc('id')
            ->get(['id', 'title'])
            ->map(fn (Exam $e) => ['id' => $e->id, 'name' => $e->title])
            ->all();

        $students = Student::query()
            ->where('school_id', $teacher->school_id)
            ->where('status', 'active')
            ->orderBy('name')
            ->limit(500)
            ->get(['id', 'name', 'class', 'section'])
            ->map(fn (Student $s) => [
                'id' => $s->id,
                'label' => trim($s->name.' — '.($s->class ?? '').($s->section ? '-'.$s->section : '')),
            ])
            ->all();

        return [
            'stats' => [
                'total' => $results->count(),
                'uploaded' => $uploaded,
                'pending' => $pending,
            ],
            'results' => $results->map(fn (ExamResult $r) => [
                'id' => $r->id,
                'name' => $r->student?->name ?? '—',
                'class' => $r->student?->schoolClass?->name ?? '—',
                'subject' => $r->exam?->subject?->name ?? '—',
                'exam' => $r->exam?->title ?? '—',
                'obtained' => (float) $r->marks_obtained,
                'total' => (int) ($r->exam?->total_marks ?? 100),
                'grade' => $r->grade ?: '—',
                'status' => $r->status === 'pending' ? 'pending' : 'uploaded',
            ])->all(),
            'exams' => $exams,
            'students' => $students,
        ];
    }

    public function exportResultsCsv(Teacher $teacher): StreamedResponse
    {
        $rows = $this->resultsIndex($teacher)['results'];

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Student', 'Class', 'Subject', 'Exam', 'Obtained', 'Total', 'Grade', 'Status']);
            foreach ($rows as $row) {
                fputcsv($out, [
                    $row['name'], $row['class'], $row['subject'], $row['exam'],
                    $row['obtained'], $row['total'], $row['grade'], $row['status'],
                ]);
            }
            fclose($out);
        }, 'teacher-exam-results-'.now()->format('Ymd').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function recordResult(Teacher $teacher, array $data): ExamResult
    {
        return $this->schoolExamService->recordResult((int) $teacher->school_id, $data);
    }

    public function reportIndex(Teacher $teacher, ?int $studentId = null, ?int $examId = null): array
    {
        $query = ExamResult::query()
            ->whereHas('exam', function ($q) use ($teacher) {
                $q->where('school_id', $teacher->school_id)
                    ->where(function ($inner) use ($teacher) {
                        $inner->where('teacher_id', $teacher->id)->orWhereNull('teacher_id');
                    });
            })
            ->with(['exam.subject:id,name', 'student:id,name,class,section'])
            ->where('status', '!=', 'pending');

        if ($studentId) {
            $query->where('student_id', $studentId);
        }
        if ($examId) {
            $query->where('exam_id', $examId);
        }

        $results = $query->get();
        $grouped = $results->groupBy(fn (ExamResult $r) => $r->exam?->subject?->name ?? 'General');

        $subjects = $grouped->map(function ($group, $subject) {
            $obtained = $group->sum('marks_obtained');
            $total = $group->sum(fn (ExamResult $r) => $r->exam?->total_marks ?? 100);
            $pct = $total > 0 ? round(($obtained / $total) * 100, 1) : 0;

            return [
                'subject' => $subject,
                'obtained' => (int) $obtained,
                'total' => (int) $total,
                'percentage' => $pct.'%',
                'grade' => $this->gradeFromPercentage($pct),
                'status' => $pct >= 33 ? 'pass' : 'fail',
            ];
        })->values()->all();

        $overallPct = collect($subjects)->avg(fn ($s) => (float) rtrim($s['percentage'], '%')) ?: 0;
        $hasResults = count($subjects) > 0;

        $exams = Exam::query()
            ->where('school_id', $teacher->school_id)
            ->where(function ($q) use ($teacher) {
                $q->where('teacher_id', $teacher->id)->orWhereNull('teacher_id');
            })
            ->orderByDesc('id')
            ->get(['id', 'title'])
            ->map(fn (Exam $e) => ['id' => $e->id, 'name' => $e->title])
            ->all();

        $students = Student::query()
            ->where('school_id', $teacher->school_id)
            ->where('status', 'active')
            ->orderBy('name')
            ->limit(500)
            ->get(['id', 'name', 'class', 'section'])
            ->map(fn (Student $s) => [
                'id' => $s->id,
                'label' => trim($s->name.' — '.($s->class ?? '').($s->section ? '-'.$s->section : '')),
            ])
            ->all();

        return [
            'subjects' => $subjects,
            'summary' => [
                'percentage' => $hasResults ? number_format($overallPct, 1).'%' : '—',
                'grade' => $hasResults ? $this->gradeFromPercentage($overallPct) : '—',
                'result' => $hasResults
                    ? ($overallPct >= 33 ? __('teacher.exams.report.pass') : __('teacher.exams.report.fail'))
                    : '—',
                'is_pass' => $hasResults && $overallPct >= 33,
            ],
            'classLabel' => $teacher->class_teacher ?: __('teacher.exams.report.class_label'),
            'exams' => $exams,
            'students' => $students,
            'filters' => [
                'student_id' => $studentId,
                'exam_id' => $examId,
            ],
            'selectedStudent' => $studentId ? collect($students)->firstWhere('id', $studentId) : null,
            'selectedExam' => $examId ? collect($exams)->firstWhere('id', $examId) : null,
        ];
    }

    private function queryExams(Teacher $teacher, string $type)
    {
        return Exam::query()
            ->where('school_id', $teacher->school_id)
            ->where('type', $type)
            ->where(function ($q) use ($teacher) {
                $q->where('teacher_id', $teacher->id)->orWhereNull('teacher_id');
            })
            ->with(['schoolClass:id,name', 'section:id,name', 'subject:id,name'])
            ->latest('scheduled_at')
            ->limit(200)
            ->get();
    }

    private function mapExams($exams): array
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
                'code' => 'T-EXM-'.str_pad((string) $exam->id, 2, '0', STR_PAD_LEFT),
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

    private function mapInternalExams($exams): array
    {
        return $exams->map(function (Exam $exam) {
            $class = $exam->schoolClass?->name ?? '—';
            $section = $exam->section?->name;

            return [
                'id' => $exam->id,
                'name' => $exam->title,
                'code' => 'T-INT-'.str_pad((string) $exam->id, 2, '0', STR_PAD_LEFT),
                'class' => $section ? "{$class}{$section}" : $class,
                'subject' => $exam->subject?->name ?? '—',
                'date' => $exam->scheduled_at?->format('d M Y') ?? '—',
                'status' => $this->mapExamStatus($exam->status),
            ];
        })->all();
    }

    private function examsByType(Teacher $teacher, string $type): array
    {
        return $this->queryExams($teacher, $type)
            ->map(fn (Exam $exam) => [
                'id' => $exam->id,
                'class' => 'Class '.($exam->schoolClass?->name ?? '—'),
                'subject' => $exam->subject?->name ?? '—',
                'title' => $exam->title,
            ])
            ->all();
    }

    private function mapExamStatus(string $status): string
    {
        return match ($status) {
            'completed' => 'completed',
            'active', 'scheduled' => 'scheduled',
            'cancelled' => 'cancelled',
            default => 'scheduled',
        };
    }

    private function gradeFromPercentage(float $pct): string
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
}
