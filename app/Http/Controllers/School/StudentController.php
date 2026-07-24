<?php

namespace App\Http\Controllers\School;

use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Models\Student;
use App\Services\School\StudentService;
use App\Support\SchoolContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StudentController extends SchoolController
{
    public function __construct(protected StudentService $studentService)
    {
    }

    public function index(Request $request)
    {
        $schoolId = SchoolContext::requireSchoolId();
        $data = $this->studentService->indexData($schoolId, $request->query('q'));

        return $this->schoolView('students.index', array_merge([
            'pageTitle' => __('school.students.title'),
            'breadcrumb' => [
                ['label' => __('school.menu.dashboard'), 'url' => route('school.dashboard')],
                ['label' => __('school.menu.students')],
            ],
        ], $data));
    }

    public function create()
    {
        return $this->schoolView('students.create', $this->formData([
            'pageTitle' => __('school.students.add_title'),
            'breadcrumb' => [
                ['label' => __('school.students.overview'), 'url' => route('school.dashboard')],
                ['label' => __('school.menu.students'), 'url' => route('school.students.index')],
                ['label' => __('school.students.add_short')],
            ],
            'student' => null,
            'formAction' => route('school.students.store'),
            'formMethod' => 'POST',
            'submitLabel' => __('school.modules.add_student'),
        ]));
    }

    public function store(StoreStudentRequest $request): RedirectResponse
    {
        $this->studentService->persist($request);

        return redirect()
            ->route('school.students.index')
            ->with('success', __('school.students.created'));
    }

    public function show(Student $student)
    {
        $this->authorizeStudent($student);
        $student->load(['branch', 'documents']);

        $school = auth('school')->user()->school;
        $familyOptions = $school->students()
            ->get()
            ->map(fn (Student $s) => ($s->guardian_name ?: $s->name).' Family')
            ->unique()
            ->values();

        $totalPaid = (float) ($student->admission_fee ?? 0)
            + (float) ($student->fund ?? 0)
            + (float) ($student->security ?? 0);
        $totalDue = (float) ($student->pending_dues ?? 0);

        return $this->schoolView('students.show', [
            'pageTitle' => __('school.students.detail_title'),
            'breadcrumb' => [
                ['label' => __('school.students.overview'), 'url' => route('school.dashboard')],
                ['label' => __('school.menu.students'), 'url' => route('school.students.index')],
                ['label' => $student->name],
            ],
            'student' => $student,
            'finance' => [
                'total_due' => $totalDue,
                'total_paid' => $totalPaid,
                'total_balance' => $totalPaid + $totalDue,
            ],
            'fines' => collect(),
            'transactions' => collect(),
            'activities' => collect([
                [
                    'action' => __('school.students.activity_admitted'),
                    'user' => auth('school')->user()->name ?? 'Admin',
                    'date' => $student->created_at,
                ],
            ]),
            'certificates' => collect(),
            'familyOptions' => $familyOptions,
        ]);
    }

    public function edit(Student $student)
    {
        $this->authorizeStudent($student);
        $student->load('documents');

        return $this->schoolView('students.create', $this->formData([
            'pageTitle' => __('school.students.edit_title'),
            'breadcrumb' => [
                ['label' => __('school.students.overview'), 'url' => route('school.dashboard')],
                ['label' => __('school.menu.students'), 'url' => route('school.students.index')],
                ['label' => __('common.buttons.edit')],
            ],
            'student' => $student,
            'formAction' => route('school.students.update', $student),
            'formMethod' => 'PUT',
            'submitLabel' => __('common.buttons.save'),
        ]));
    }

    public function update(UpdateStudentRequest $request, Student $student): RedirectResponse
    {
        $this->authorizeStudent($student);
        $this->studentService->persist($request, $student);

        return redirect()
            ->route('school.students.index')
            ->with('success', __('school.students.updated'));
    }

    public function destroy(Request $request, Student $student): RedirectResponse
    {
        $this->authorizeStudent($student);
        $this->studentService->delete($student);

        return redirect()
            ->route('school.students.index')
            ->with('success', __('school.students.deleted'));
    }

    protected function authorizeStudent(Student $student): void
    {
        $school = auth('school')->user()->school;
        abort_unless($school && $student->school_id === $school->id, 403);
    }

    protected function formData(array $extra = []): array
    {
        $schoolId = (int) (auth('school')->user()->school_id ?? 0);
        $options = $schoolId
            ? app(\App\Services\School\SchoolOptionsService::class)->forSchool($schoolId)
            : [];

        return array_merge([
            'branches' => $options['branches'] ?? collect(),
            'discountTypes' => $options['discountTypes'] ?? [],
            'religions' => $options['religions'] ?? ['Islam', 'Other'],
            'classes' => $options['classes'] ?? collect(),
            'schoolClasses' => $options['schoolClasses'] ?? collect(),
            'sectionsByClass' => $options['sectionsByClass'] ?? collect(),
            'families' => $options['families'] ?? collect(),
        ], $extra);
    }
}
