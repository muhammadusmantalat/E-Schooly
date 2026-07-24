<?php

namespace App\Services\Teacher;

use App\Contracts\Repositories\TeacherRepositoryInterface;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TeacherStudentService
{
    public function __construct(
        private readonly TeacherRepositoryInterface $teacherRepository,
    ) {}

    public function indexData(Teacher $teacher, ?string $search = null, ?string $class = null): array
    {
        $students = $this->teacherRepository->studentsForTeacher($teacher, $search);

        if ($class) {
            $students = $students->filter(function (Student $student) use ($class) {
                $label = $student->schoolClass?->name ?? ($student->class ?: '');

                return strcasecmp((string) $label, (string) $class) === 0;
            })->values();
        }

        $classes = $this->teacherRepository->studentsForTeacher($teacher)
            ->map(fn (Student $s) => $s->schoolClass?->name ?? ($s->class ?: null))
            ->filter()
            ->unique()
            ->sort()
            ->values();

        return [
            'stats' => $this->buildStats($this->teacherRepository->studentsForTeacher($teacher)),
            'students' => $this->mapStudents($students),
            'families' => $this->mapFamilies($students),
            'classes' => $classes,
            'filters' => [
                'search' => $search ?? '',
                'class' => $class ?? '',
            ],
        ];
    }

    public function exportCsv(Teacher $teacher, ?string $search = null, ?string $class = null): StreamedResponse
    {
        $data = $this->indexData($teacher, $search, $class);
        $filename = 'teacher-students-'.now()->format('Ymd').'.csv';

        return response()->streamDownload(function () use ($data) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Name', 'Roll', 'Father', 'CNIC', 'Class', 'Section', 'DOB', 'Religion', 'Admission', 'Status']);
            foreach ($data['students'] as $row) {
                fputcsv($out, [
                    $row['name'], $row['roll'], $row['father'], $row['cnic'],
                    $row['class'], $row['section'], $row['dob'], $row['religion'],
                    $row['admission'], $row['status'],
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function buildStats(Collection $students): array
    {
        $active = $students->where('status', 'active');
        $familyIds = $active->pluck('family_id')->filter()->unique();

        return [
            'active_students' => $active->count(),
            'active_families' => $familyIds->count(),
            'new_admissions' => $students->filter(
                fn (Student $s) => $s->created_at && $s->created_at->isCurrentMonth()
            )->count(),
            'terminated' => $students->where('status', 'terminated')->count(),
        ];
    }

    private function mapStudents(Collection $students): Collection
    {
        return $students->map(function (Student $student) {
            return [
                'id' => $student->id,
                'name' => $student->name,
                'initial' => $student->initial,
                'roll' => $student->roll_no ?: '—',
                'father' => $student->guardian_name ?: ($student->family?->guardian_name ?? '—'),
                'cnic' => $student->cnic ?: ($student->family?->cnic ?? 'N/A'),
                'class' => $student->schoolClass?->name ?? ($student->class ?: '—'),
                'section' => $student->sectionModel?->name ?? ($student->section ?: '—'),
                'dob' => $student->date_of_birth?->format('d M Y') ?? '—',
                'religion' => $student->religion ?: '—',
                'admission' => $student->created_at?->format('d M Y') ?? '—',
                'status' => $student->status ?? 'active',
                'phone' => $student->family?->phone ?? '—',
                'family_code' => $student->family?->family_code ?? '—',
            ];
        });
    }

    private function mapFamilies(Collection $students): Collection
    {
        return $students
            ->groupBy(fn (Student $s) => $s->family_id ?: ('solo-'.$s->id))
            ->map(function (Collection $group) {
                /** @var Student $first */
                $first = $group->first();
                $family = $first->family;

                return [
                    'family_code' => $family?->family_code ?? ('FAM-'.str_pad((string) ($family?->id ?? $first->id), 4, '0', STR_PAD_LEFT)),
                    'guardian' => $family?->guardian_name ?? ($first->guardian_name ?: '—'),
                    'phone' => $family?->phone ?? '—',
                    'cnic' => $family?->cnic ?? ($first->cnic ?: '—'),
                    'students_count' => $group->count(),
                    'students' => $group->pluck('name')->filter()->implode(', '),
                    'class' => $group->map(fn (Student $s) => $s->schoolClass?->name ?? $s->class)->filter()->unique()->implode(', ') ?: '—',
                ];
            })
            ->values();
    }
}
