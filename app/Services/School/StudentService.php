<?php

namespace App\Services\School;

use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Models\Student;
use App\Repositories\StudentRepository;
use App\Support\SchoolContext;
use Illuminate\Support\Facades\Storage;

class StudentService
{
    public function __construct(protected StudentRepository $students)
    {
    }

    public function indexData(int $schoolId, ?string $search = null): array
    {
        $students = $this->students->listForSchool($schoolId, $search);

        $families = $students
            ->groupBy(fn (Student $student) => $student->guardian_name ?: $student->name.' Family')
            ->map(function ($group, $familyName) {
                $first = $group->first();

                return [
                    'name' => $familyName,
                    'initial' => mb_strtoupper(mb_substr($familyName, 0, 1)),
                    'guardian' => $first->guardian_name ?? '—',
                    'cnic' => $first->cnic ?? '—',
                    'phone' => $first->family?->phone ?? '—',
                    'members' => $group->count(),
                    'city' => $first->branch?->city ?? '—',
                    'status' => $first->status,
                ];
            })
            ->values();

        return [
            'students' => $students,
            'families' => $families,
            'stats' => $this->students->statsForSchool($schoolId),
            'classOptions' => $this->students->classOptionsForSchool($schoolId)
                ->merge(app(SchoolOptionsService::class)->classNames($schoolId))
                ->unique()
                ->sort()
                ->values(),
        ];
    }

    public function persist(StoreStudentRequest|UpdateStudentRequest $request, ?Student $student = null): Student
    {
        $admin = SchoolContext::admin();
        $school = $admin?->school;
        abort_unless($school, 403);

        if ($request->filled('branch_id')) {
            abort_unless(
                $school->branches()->whereKey($request->branch_id)->exists(),
                403
            );
        }

        $data = $request->safe()->except(['photo', 'documents', 'paid_amount']);
        $data['school_id'] = $school->id;

        if (! isset($data['status'])) {
            $data['status'] = $student?->status ?? 'active';
        }

        if ($request->hasFile('photo')) {
            if ($student?->photo) {
                Storage::disk('public')->delete($student->photo);
            }
            $data['photo'] = $request->file('photo')->store('students/photos', 'public');
        }

        if ($student) {
            $student->update($data);
        } else {
            $student = Student::create($data);
        }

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

        return $student->fresh(['branch']);
    }

    public function delete(Student $student): void
    {
        $student->load('documents');

        if ($student->photo) {
            Storage::disk('public')->delete($student->photo);
        }

        $student->documents->each(function ($doc) {
            if ($doc->file_path) {
                Storage::disk('public')->delete($doc->file_path);
            }
        });

        $student->delete();
    }
}
