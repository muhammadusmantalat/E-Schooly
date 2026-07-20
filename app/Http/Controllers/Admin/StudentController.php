<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\StoreStudentRequest;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends AdminController
{
    public function index()
    {
        $school = auth('admin')->user()->school;

        $students = $school
            ? $school->students()->with('branch')->latest()->get()
            : collect();

        $families = $students
            ->groupBy(fn (Student $student) => $student->guardian_name ?: $student->name.' Family')
            ->map(function ($group, $familyName) {
                $first = $group->first();

                return [
                    'name' => $familyName,
                    'initial' => mb_strtoupper(mb_substr($familyName, 0, 1)),
                    'guardian' => $first->guardian_name ?? '—',
                    'cnic' => $first->cnic ?? '—',
                    'phone' => '—',
                    'members' => $group->count(),
                    'city' => $first->branch?->city ?? '—',
                    'status' => $first->status,
                ];
            })
            ->values();

        return $this->adminView('students.index', [
            'pageTitle' => __('admin.students.title'),
            'breadcrumb' => [
                ['label' => __('admin.menu.dashboard'), 'url' => route('admin.dashboard')],
                ['label' => __('admin.menu.students')],
            ],
            'students' => $students,
            'families' => $families,
            'stats' => [
                'active_students' => $students->where('status', 'active')->count(),
                'active_families' => $families->count(),
                'new_admissions' => $students->where('created_at', '>=', now()->startOfMonth())->count(),
                'terminated' => $students->where('status', 'inactive')->count(),
            ],
        ]);
    }

    public function create()
    {
        $school = auth('admin')->user()->school;
        $branches = $school ? $school->branches()->where('status', 'active')->get() : collect();

        return $this->adminView('students.create', [
            'pageTitle' => __('admin.students.add_title'),
            'breadcrumb' => [
                ['label' => __('admin.students.overview'), 'url' => route('admin.dashboard')],
                ['label' => __('admin.menu.students'), 'url' => route('admin.students.index')],
                ['label' => __('admin.students.add_short')],
            ],
            'branches' => $branches,
            'discountTypes' => [
                '' => __('admin.students.select_discount'),
                'none' => __('admin.students.discount_none'),
                'sibling' => __('admin.students.discount_sibling'),
                'staff' => __('admin.students.discount_staff'),
                'scholarship' => __('admin.students.discount_scholarship'),
            ],
            'religions' => ['Islam', 'Christianity', 'Hinduism', 'Other'],
            'classes' => collect(range(1, 12))->map(fn ($n) => (string) $n),
        ]);
    }

    public function store(StoreStudentRequest $request)
    {
        $admin = auth('admin')->user();
        $school = $admin->school;

        abort_unless($school, 403);

        if ($request->filled('branch_id')) {
            abort_unless(
                $school->branches()->whereKey($request->branch_id)->exists(),
                403
            );
        }

        $data = $request->safe()->except(['photo', 'documents']);
        $data['school_id'] = $school->id;
        $data['status'] = 'active';

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('students/photos', 'public');
        }

        $student = Student::create($data);

        $documents = $request->input('documents', []);
        foreach ($documents as $index => $document) {
            $name = trim($document['name'] ?? '');
            if ($name === '') {
                continue;
            }

            $filePath = null;
            if ($request->hasFile("documents.{$index}.file")) {
                $filePath = $request->file("documents.{$index}.file")->store('students/documents', 'public');
            }

            $student->documents()->create([
                'name' => $name,
                'file_path' => $filePath,
            ]);
        }

        return redirect()
            ->route('admin.students.index')
            ->with('success', __('admin.students.created'));
    }

    public function show(Student $student)
    {
        $school = auth('admin')->user()->school;

        abort_unless($school && $student->school_id === $school->id, 403);

        $student->load(['branch', 'documents']);

        $familyOptions = $school->students()
            ->get()
            ->map(fn (Student $s) => ($s->guardian_name ?: $s->name).' Family')
            ->unique()
            ->values()
            ->push('Imran Rehman Family', 'Ali Ahmad Family')
            ->unique()
            ->values();

        $totalPaid = (float) ($student->admission_fee ?? 0)
            + (float) ($student->fund ?? 0)
            + (float) ($student->security ?? 0);
        $totalDue = (float) ($student->pending_dues ?? 0);
        $totalBalance = $totalPaid + $totalDue;

        $fines = collect();
        if ($totalDue > 0) {
            $fines->push([
                'amount' => $totalDue,
                'reason' => __('admin.students.fine_reason_admission'),
                'created_by' => auth('admin')->user()->name ?? 'Admin',
                'created_at' => $student->created_at,
                'status' => 'paid',
            ]);
        }

        return $this->adminView('students.show', [
            'pageTitle' => __('admin.students.detail_title'),
            'breadcrumb' => [
                ['label' => __('admin.students.overview'), 'url' => route('admin.dashboard')],
                ['label' => __('admin.menu.students'), 'url' => route('admin.students.index')],
                ['label' => $student->name],
            ],
            'student' => $student,
            'finance' => [
                'total_due' => $totalDue,
                'total_paid' => $totalPaid,
                'total_balance' => $totalBalance,
            ],
            'fines' => $fines,
            'transactions' => collect(),
            'activities' => collect([
                [
                    'action' => __('admin.students.activity_admitted'),
                    'user' => auth('admin')->user()->name ?? 'Admin',
                    'date' => $student->created_at,
                ],
            ]),
            'certificates' => collect(),
            'familyOptions' => $familyOptions,
        ]);
    }
}
