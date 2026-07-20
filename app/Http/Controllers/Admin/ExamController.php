<?php

namespace App\Http\Controllers\Admin;

class ExamController extends AdminController
{
    public function index()
    {
        return redirect()->route('admin.exams.questions.index');
    }

    public function questionsIndex()
    {
        return $this->adminView('exams.questions.index', [
            'pageTitle' => __('admin.exams.questions.title'),
            'breadcrumb' => $this->breadcrumb(__('admin.exams.questions.title')),
            'questions' => $this->questions(),
        ]);
    }

    public function questionsCreate()
    {
        return $this->adminView('exams.questions.create', [
            'pageTitle' => __('admin.exams.questions.add_title'),
            'breadcrumb' => $this->breadcrumb(__('admin.exams.questions.title'), route('admin.exams.questions.index'), __('admin.exams.questions.add_title')),
        ]);
    }

    public function questionBankIndex()
    {
        return $this->adminView('exams.question-bank.index', [
            'pageTitle' => __('admin.exams.question_bank.title'),
            'breadcrumb' => $this->breadcrumb(__('admin.exams.question_bank.title')),
            'banks' => $this->questionBanks(),
        ]);
    }

    public function questionBankCreate()
    {
        return $this->adminView('exams.question-bank.create', [
            'pageTitle' => __('admin.exams.question_bank.add_title'),
            'breadcrumb' => $this->breadcrumb(__('admin.exams.question_bank.title'), route('admin.exams.question-bank.index'), __('admin.exams.question_bank.add_title')),
        ]);
    }

    public function importIndex()
    {
        return $this->adminView('exams.import.index', [
            'pageTitle' => __('admin.exams.import.title'),
            'breadcrumb' => $this->breadcrumb(__('admin.exams.import.title')),
        ]);
    }

    public function generatorIndex()
    {
        return $this->adminView('exams.generator.index', [
            'pageTitle' => __('admin.exams.generator.title'),
            'breadcrumb' => $this->breadcrumb(__('admin.exams.generator.title')),
            'papers' => $this->generatedPapers(),
        ]);
    }

    public function generatorCreate()
    {
        return $this->adminView('exams.generator.create', [
            'pageTitle' => __('admin.exams.generator.add_title'),
            'breadcrumb' => $this->breadcrumb(__('admin.exams.generator.title'), route('admin.exams.generator.index'), __('admin.exams.generator.add_title')),
        ]);
    }

    public function onlineIndex()
    {
        return $this->adminView('exams.online.index', [
            'pageTitle' => __('admin.exams.online.title'),
            'breadcrumb' => $this->breadcrumb(__('admin.exams.online.title')),
            'exams' => $this->onlineExams(),
        ]);
    }

    public function onlineCreate()
    {
        return $this->adminView('exams.online.create', [
            'pageTitle' => __('admin.exams.online.add_title'),
            'breadcrumb' => $this->breadcrumb(__('admin.exams.online.title'), route('admin.exams.online.index'), __('admin.exams.online.add_title')),
        ]);
    }

    public function internalIndex()
    {
        return $this->adminView('exams.internal.index', [
            'pageTitle' => __('admin.exams.internal.title'),
            'breadcrumb' => $this->breadcrumb(__('admin.exams.internal.title')),
            'exams' => $this->internalExams(),
        ]);
    }

    public function internalCreate()
    {
        return $this->adminView('exams.internal.create', [
            'pageTitle' => __('admin.exams.internal.add_title'),
            'breadcrumb' => $this->breadcrumb(__('admin.exams.internal.title'), route('admin.exams.internal.index'), __('admin.exams.internal.add_title')),
        ]);
    }

    public function resultsIndex()
    {
        return $this->adminView('exams.results.index', [
            'pageTitle' => __('admin.exams.results.title'),
            'breadcrumb' => $this->breadcrumb(__('admin.exams.results.title')),
            'results' => $this->examResults(),
        ]);
    }

    public function reportIndex()
    {
        return $this->adminView('exams.report.index', [
            'pageTitle' => __('admin.exams.report.title'),
            'breadcrumb' => $this->breadcrumb(__('admin.exams.report.title')),
            'subjects' => $this->reportSubjects(),
            'summary' => ['percentage' => '84.1%', 'grade' => 'A', 'result' => __('admin.exams.report.pass')],
        ]);
    }

    public function gradingIndex()
    {
        return $this->adminView('exams.grading.index', [
            'pageTitle' => __('admin.exams.grading.title'),
            'breadcrumb' => $this->breadcrumb(__('admin.exams.grading.title')),
            'grades' => $this->gradingRows(),
        ]);
    }

    private function breadcrumb(string $section, ?string $sectionUrl = null, ?string $current = null): array
    {
        $items = [
            ['label' => __('admin.students.overview'), 'url' => route('admin.dashboard')],
            ['label' => __('admin.exams.menu_title')],
        ];

        if ($current) {
            $items[] = ['label' => $section, 'url' => $sectionUrl];
            $items[] = ['label' => $current];
        } else {
            $items[] = ['label' => $section];
        }

        return $items;
    }

    private function questions(): array
    {
        return [
            ['type' => 'MCQ', 'question' => 'What is the capital of Pakistan?', 'class' => '8', 'section' => 'A', 'chapter' => 'Geography', 'marks' => 2],
            ['type' => 'Short Question', 'question' => 'Define photosynthesis.', 'class' => '7', 'section' => 'B', 'chapter' => 'Biology', 'marks' => 5],
            ['type' => 'True/False', 'question' => 'The sun rises in the west.', 'class' => '6', 'section' => 'A', 'chapter' => 'General', 'marks' => 1],
            ['type' => 'Fill in the Blanks', 'question' => 'Water boils at ___ degrees Celsius.', 'class' => '9', 'section' => 'C', 'chapter' => 'Physics', 'marks' => 2],
            ['type' => 'MCQ', 'question' => 'Solve: 12 × 8 = ?', 'class' => '8', 'section' => 'A', 'chapter' => 'Algebra', 'marks' => 2],
            ['type' => 'Short Question', 'question' => 'Explain the water cycle.', 'class' => '7', 'section' => 'A', 'chapter' => 'Science', 'marks' => 5],
            ['type' => 'MCQ', 'question' => 'Who wrote Romeo and Juliet?', 'class' => '10', 'section' => 'B', 'chapter' => 'Literature', 'marks' => 2],
            ['type' => 'True/False', 'question' => 'Pakistan became independent in 1947.', 'class' => '8', 'section' => 'B', 'chapter' => 'History', 'marks' => 1],
        ];
    }

    private function questionBanks(): array
    {
        return [
            ['class' => 'Class 7', 'subject' => 'Biology'],
            ['class' => 'Class 8', 'subject' => 'Science'],
            ['class' => 'Class 8', 'subject' => 'General Knowledge'],
            ['class' => 'Class 9', 'subject' => 'Pakistan Studies'],
            ['class' => 'Class 9', 'subject' => 'Geography'],
        ];
    }

    private function generatedPapers(): array
    {
        return [
            ['class' => 'Class 7', 'subject' => 'Biology'],
            ['class' => 'Class 8', 'subject' => 'Science'],
            ['class' => 'Class 9', 'subject' => 'Geography'],
        ];
    }

    private function onlineExams(): array
    {
        return [
            ['name' => 'Mid Term Exam 2024', 'code' => 'EXM-001', 'class' => '8', 'subject' => 'Mathematics', 'date' => '15 Mar 2026', 'start' => '09:00 AM', 'end' => '11:00 AM', 'marks' => 100, 'passing' => 40, 'status' => 'active'],
            ['name' => 'Science Quiz 2024', 'code' => 'EXM-002', 'class' => '9', 'subject' => 'Science', 'date' => '18 Mar 2026', 'start' => '10:00 AM', 'end' => '11:30 AM', 'marks' => 50, 'passing' => 25, 'status' => 'scheduled'],
            ['name' => 'English Test', 'code' => 'EXM-003', 'class' => '7', 'subject' => 'English', 'date' => '10 Mar 2026', 'start' => '08:30 AM', 'end' => '10:00 AM', 'marks' => 75, 'passing' => 30, 'status' => 'completed'],
            ['name' => 'Urdu Assessment', 'code' => 'EXM-004', 'class' => '8', 'subject' => 'Urdu', 'date' => '22 Mar 2026', 'start' => '09:00 AM', 'end' => '10:30 AM', 'marks' => 60, 'passing' => 24, 'status' => 'scheduled'],
            ['name' => 'Physics Unit Test', 'code' => 'EXM-005', 'class' => '10', 'subject' => 'Physics', 'date' => '05 Mar 2026', 'start' => '11:00 AM', 'end' => '12:30 PM', 'marks' => 40, 'passing' => 16, 'status' => 'completed'],
        ];
    }

    private function internalExams(): array
    {
        return [
            ['name' => 'Annual Examination 2024', 'code' => 'INT-001', 'class' => '10', 'subject' => 'All Subjects', 'date' => '01 Apr 2026', 'status' => 'scheduled'],
            ['name' => 'Class Test — Mathematics', 'code' => 'INT-002', 'class' => '8', 'subject' => 'Mathematics', 'date' => '20 Mar 2026', 'status' => 'active'],
            ['name' => 'Monthly Test — Science', 'code' => 'INT-003', 'class' => '9', 'subject' => 'Science', 'date' => '12 Mar 2026', 'status' => 'completed'],
        ];
    }

    private function examResults(): array
    {
        return [
            ['student' => 'Ayan Khan', 'exam' => 'Mid Term Examination 2024', 'class' => '8', 'section' => 'A', 'status' => 'completed', 'result' => '86%'],
            ['student' => 'Zara Ali', 'exam' => 'Science Final Exam 2024', 'class' => '9', 'section' => 'B', 'status' => 'completed', 'result' => '78%'],
            ['student' => 'Hamza Raza', 'exam' => 'English Assessment', 'class' => '8', 'section' => 'A', 'status' => 'in_progress', 'result' => '—'],
            ['student' => 'Fatima Noor', 'exam' => 'Mathematics Quiz', 'class' => '7', 'section' => 'C', 'status' => 'not_started', 'result' => '—'],
            ['student' => 'Usman Tariq', 'exam' => 'Physics Unit Test', 'class' => '10', 'section' => 'A', 'status' => 'completed', 'result' => '92%'],
        ];
    }

    private function reportSubjects(): array
    {
        return [
            ['subject' => 'English', 'obtained' => 78, 'total' => 100, 'percentage' => '78%', 'grade' => 'B+', 'status' => 'pass'],
            ['subject' => 'Urdu', 'obtained' => 82, 'total' => 100, 'percentage' => '82%', 'grade' => 'A', 'status' => 'pass'],
            ['subject' => 'Mathematics', 'obtained' => 88, 'total' => 100, 'percentage' => '88%', 'grade' => 'A', 'status' => 'pass'],
            ['subject' => 'Science', 'obtained' => 85, 'total' => 100, 'percentage' => '85%', 'grade' => 'A', 'status' => 'pass'],
            ['subject' => 'Islamiat', 'obtained' => 90, 'total' => 100, 'percentage' => '90%', 'grade' => 'A+', 'status' => 'pass'],
            ['subject' => 'Pakistan Studies', 'obtained' => 76, 'total' => 100, 'percentage' => '76%', 'grade' => 'B+', 'status' => 'pass'],
        ];
    }

    private function gradingRows(): array
    {
        return [
            ['subject' => 'Mathematics', 'grade' => 'A+', 'max' => 100, 'min' => 90],
            ['subject' => 'Mathematics', 'grade' => 'A', 'max' => 89, 'min' => 80],
            ['subject' => 'Mathematics', 'grade' => 'B', 'max' => 79, 'min' => 70],
        ];
    }
}
