<?php

namespace App\Services\Teacher;

use App\Contracts\Repositories\TeacherRepositoryInterface;
use App\Models\Attendance;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class TeacherAttendanceService
{
    public function __construct(
        private readonly TeacherRepositoryInterface $teacherRepository,
    ) {}

    public function indexData(
        Teacher $teacher,
        ?string $date = null,
        ?int $classId = null,
        ?int $sectionId = null,
        ?string $search = null,
    ): array {
        $date = $date ? Carbon::parse($date) : today();
        $students = $this->teacherRepository->studentsForTeacher($teacher, $search);

        if ($classId) {
            $students = $students->where('school_class_id', $classId);
        }

        if ($sectionId) {
            $students = $students->where('section_id', $sectionId);
        }

        $attendanceRecords = Attendance::query()
            ->where('school_id', $teacher->school_id)
            ->whereDate('attendance_date', $date)
            ->whereIn('student_id', $students->pluck('id'))
            ->get()
            ->keyBy('student_id');

        $rows = $students->map(function (Student $student) use ($attendanceRecords) {
            $record = $attendanceRecords->get($student->id);

            return [
                'student_id' => $student->id,
                'name' => $student->name,
                'id' => 'STU-'.str_pad((string) $student->id, 5, '0', STR_PAD_LEFT),
                'roll' => $student->roll_no ?: str_pad((string) $student->id, 4, '0', STR_PAD_LEFT),
                'father' => $student->guardian_name ?: ($student->family?->guardian_name ?? '—'),
                'father_id' => $student->family?->family_code ?? ('FAM-'.str_pad((string) ($student->family_id ?? 0), 4, '0', STR_PAD_LEFT)),
                'phone' => $student->family?->phone ?? '—',
                'class' => $student->schoolClass?->name ?? ($student->class ?: '—'),
                'section' => $student->sectionModel?->name ?? ($student->section ?: '—'),
                'status' => $record?->status ?? 'not_marked',
                'remarks' => $record?->remarks,
            ];
        });

        return [
            'stats' => $this->buildStats($rows),
            'rows' => $rows,
            'date' => $date->toDateString(),
        ];
    }

    public function saveAttendance(Teacher $teacher, string $date, array $statuses, array $remarks = []): int
    {
        $date = Carbon::parse($date)->toDateString();
        $allowedStudentIds = $this->teacherRepository
            ->studentsForTeacher($teacher)
            ->pluck('id')
            ->all();

        $saved = 0;

        foreach ($statuses as $studentId => $status) {
            $studentId = (int) $studentId;

            if (! in_array($studentId, $allowedStudentIds, true)) {
                continue;
            }

            if (! in_array($status, ['present', 'absent', 'leave', 'late'], true)) {
                continue;
            }

            $student = Student::query()
                ->where('school_id', $teacher->school_id)
                ->find($studentId);

            if (! $student) {
                continue;
            }

            Attendance::query()->updateOrCreate(
                [
                    'student_id' => $studentId,
                    'attendance_date' => $date,
                ],
                [
                    'school_id' => $teacher->school_id,
                    'school_class_id' => $student->school_class_id,
                    'section_id' => $student->section_id,
                    'marked_by' => $teacher->id,
                    'status' => $status,
                    'remarks' => isset($remarks[$studentId]) ? (string) $remarks[$studentId] : null,
                ]
            );

            $saved++;
        }

        return $saved;
    }

    private function buildStats(Collection $rows): array
    {
        $marked = $rows->where('status', '!=', 'not_marked');
        $total = $rows->count();
        $present = $marked->where('status', 'present')->count();
        $absent = $marked->where('status', 'absent')->count();
        $leave = $marked->where('status', 'leave')->count();
        $rate = $total > 0 ? round(($present / $total) * 100, 1) : 0.0;

        return [
            'total' => $total,
            'present' => $present,
            'absent' => $absent,
            'leave' => $leave,
            'rate' => $rate,
        ];
    }
}
