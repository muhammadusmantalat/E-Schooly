<?php

namespace App\Http\Controllers\Teacher;

class ExamController extends TeacherBaseController
{
    public function index()
    {
        return redirect()->route('teacher.exams.questions.index');
    }

    public function questionsIndex()
    {
        return $this->teacherView('exams.questions.index', [
            'pageTitle' => __('teacher.exams.questions.title'),
            'breadcrumb' => $this->examBreadcrumb(__('teacher.exams.questions.title')),
            'questions' => $this->questions(),
        ]);
    }

    public function questionsCreate()
    {
        return $this->teacherView('exams.questions.create', [
            'pageTitle' => __('teacher.exams.questions.add_title'),
            'breadcrumb' => $this->examBreadcrumb(__('teacher.exams.questions.title'), route('teacher.exams.questions.index'), __('teacher.exams.questions.add_title')),
        ]);
    }

    public function questionBankIndex()
    {
        return $this->teacherView('exams.question-bank.index', [
            'pageTitle' => __('teacher.exams.question_bank.title'),
            'breadcrumb' => $this->examBreadcrumb(__('teacher.exams.question_bank.title')),
            'banks' => $this->questionBanks(),
        ]);
    }

    public function questionBankCreate()
    {
        return $this->teacherView('exams.question-bank.create', [
            'pageTitle' => __('teacher.exams.question_bank.add_title'),
            'breadcrumb' => $this->examBreadcrumb(__('teacher.exams.question_bank.title'), route('teacher.exams.question-bank.index'), __('teacher.exams.question_bank.add_title')),
        ]);
    }

    public function generatorIndex()
    {
        return $this->teacherView('exams.generator.index', [
            'pageTitle' => __('teacher.exams.generator.title'),
            'breadcrumb' => $this->examBreadcrumb(__('teacher.exams.generator.title')),
            'papers' => $this->generatedPapers(),
        ]);
    }

    public function generatorCreate()
    {
        return $this->teacherView('exams.generator.create', [
            'pageTitle' => __('teacher.exams.generator.add_title'),
            'breadcrumb' => $this->examBreadcrumb(__('teacher.exams.generator.title'), route('teacher.exams.generator.index'), __('teacher.exams.generator.add_title')),
        ]);
    }

    public function onlineIndex()
    {
        return $this->teacherView('exams.online.index', [
            'pageTitle' => __('teacher.exams.online.title'),
            'breadcrumb' => $this->examBreadcrumb(__('teacher.exams.online.title')),
            'exams' => $this->onlineExams(),
        ]);
    }

    public function onlineCreate()
    {
        return $this->teacherView('exams.online.create', [
            'pageTitle' => __('teacher.exams.online.add_title'),
            'breadcrumb' => $this->examBreadcrumb(__('teacher.exams.online.title'), route('teacher.exams.online.index'), __('teacher.exams.online.add_title')),
        ]);
    }

    public function internalIndex()
    {
        return $this->teacherView('exams.internal.index', [
            'pageTitle' => __('teacher.exams.internal.title'),
            'breadcrumb' => $this->examBreadcrumb(__('teacher.exams.internal.title')),
            'exams' => $this->internalExams(),
        ]);
    }

    public function internalCreate()
    {
        return $this->teacherView('exams.internal.create', [
            'pageTitle' => __('teacher.exams.internal.add_title'),
            'breadcrumb' => $this->examBreadcrumb(__('teacher.exams.internal.title'), route('teacher.exams.internal.index'), __('teacher.exams.internal.add_title')),
        ]);
    }

    public function resultsIndex()
    {
        return $this->teacherView('exams.results.index', [
            'pageTitle' => __('teacher.exams.results.title'),
            'breadcrumb' => $this->examBreadcrumb(__('teacher.exams.results.title')),
            'stats' => ['total' => 45, 'uploaded' => 38, 'pending' => 7],
            'results' => $this->examResults(),
        ]);
    }

    public function reportIndex()
    {
        return $this->teacherView('exams.report.index', [
            'pageTitle' => __('teacher.exams.report.title'),
            'breadcrumb' => $this->examBreadcrumb(__('teacher.exams.report.title')),
            'subjects' => $this->reportSubjects(),
            'summary' => ['percentage' => '82.5%', 'grade' => 'A', 'result' => __('teacher.exams.report.pass')],
            'classLabel' => 'Class 8A — Mathematics',
        ]);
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

    private function questions(): array
    {
        return [
            ['type' => 'MCQ', 'question' => 'Solve: 5x + 3 = 18', 'class' => '8A', 'section' => 'A', 'chapter' => 'Algebra', 'marks' => 2],
            ['type' => 'Short Question', 'question' => 'Define quadratic equation.', 'class' => '8A', 'section' => 'A', 'chapter' => 'Algebra', 'marks' => 5],
            ['type' => 'MCQ', 'question' => 'Area of circle formula?', 'class' => '9B', 'section' => 'B', 'chapter' => 'Geometry', 'marks' => 2],
        ];
    }

    private function questionBanks(): array
    {
        return [
            ['class' => 'Class 8A', 'subject' => 'Mathematics'],
            ['class' => 'Class 9B', 'subject' => 'Algebra'],
        ];
    }

    private function generatedPapers(): array
    {
        return [
            ['class' => 'Class 8A', 'subject' => 'Mathematics'],
            ['class' => 'Class 9B', 'subject' => 'Algebra'],
        ];
    }

    private function onlineExams(): array
    {
        return [
            ['name' => 'Mathematics Quiz', 'code' => 'T-EXM-01', 'class' => '8A', 'subject' => 'Mathematics', 'date' => '20 Mar 2026', 'start' => '09:00 AM', 'end' => '10:30 AM', 'marks' => 50, 'passing' => 20, 'status' => 'scheduled'],
            ['name' => 'Algebra Test', 'code' => 'T-EXM-02', 'class' => '9B', 'subject' => 'Algebra', 'date' => '12 Mar 2026', 'start' => '10:00 AM', 'end' => '11:00 AM', 'marks' => 40, 'passing' => 16, 'status' => 'completed'],
        ];
    }

    private function internalExams(): array
    {
        return [
            ['name' => 'Class Test — Math', 'code' => 'T-INT-01', 'class' => '8A', 'subject' => 'Mathematics', 'date' => '25 Mar 2026', 'status' => 'scheduled'],
            ['name' => 'Monthly Test', 'code' => 'T-INT-02', 'class' => '9B', 'subject' => 'Algebra', 'date' => '08 Mar 2026', 'status' => 'completed'],
        ];
    }

    private function examResults(): array
    {
        return [
            ['name' => 'John Smith', 'class' => '8A', 'subject' => 'Mathematics', 'obtained' => 85, 'total' => 100, 'grade' => 'A', 'status' => 'uploaded'],
            ['name' => 'Emma Johnson', 'class' => '8A', 'subject' => 'Mathematics', 'obtained' => 92, 'total' => 100, 'grade' => 'A+', 'status' => 'uploaded'],
            ['name' => 'Michael Brown', 'class' => '9B', 'subject' => 'Algebra', 'obtained' => 0, 'total' => 100, 'grade' => '—', 'status' => 'pending'],
        ];
    }

    private function reportSubjects(): array
    {
        return [
            ['subject' => 'Algebra', 'obtained' => 42, 'total' => 50, 'percentage' => '84%', 'grade' => 'A', 'status' => 'pass'],
            ['subject' => 'Geometry', 'obtained' => 38, 'total' => 50, 'percentage' => '76%', 'grade' => 'B+', 'status' => 'pass'],
            ['subject' => 'Statistics', 'obtained' => 44, 'total' => 50, 'percentage' => '88%', 'grade' => 'A', 'status' => 'pass'],
        ];
    }
}
