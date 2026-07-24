<?php

namespace App\Services\School;

use App\Models\Student;
use App\Models\Teacher;

class IdCardService
{
    public function studentsData(int $schoolId, ?string $search = null): array
    {
        $query = Student::query()
            ->where('school_id', $schoolId)
            ->where('status', 'active')
            ->latest('id')
            ->limit(500);

        if ($search) {
            $term = '%'.str_replace(['%', '_'], ['\\%', '\\_'], $search).'%';
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)
                    ->orWhere('roll_no', 'like', $term);
            });
        }

        $students = $query->get();
        $total = $students->count();
        $generated = $students->filter(fn (Student $s) => ! empty($s->photo))->count();
        $pending = max(0, $total - $generated);
        $pct = $total > 0 ? (int) round(($generated / $total) * 100) : 0;

        $rows = $students->map(function (Student $student, int $index) {
            $hasPhoto = ! empty($student->photo);

            return [
                'id' => $student->id,
                'name' => $student->name,
                'initial' => $student->initial,
                'class' => $student->class ?? '—',
                'section' => $student->section ?? '—',
                'roll' => $student->roll_no ?: str_pad((string) $student->id, 3, '0', STR_PAD_LEFT),
                'student_id' => $student->code,
                'status' => $hasPhoto ? 'generated' : 'pending',
                'active' => $index === 0,
            ];
        });

        return [
            'stats' => [
                'total' => $total,
                'generated' => $generated,
                'pending' => $pending,
                'pct' => $pct,
            ],
            'students' => $rows,
            'activeStudent' => $rows->first(),
        ];
    }

    public function staffData(int $schoolId, ?string $search = null): array
    {
        $query = Teacher::query()
            ->where('school_id', $schoolId)
            ->where('status', 'active')
            ->latest('id')
            ->limit(500);

        if ($search) {
            $term = '%'.str_replace(['%', '_'], ['\\%', '\\_'], $search).'%';
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)
                    ->orWhere('employee_id', 'like', $term);
            });
        }

        $staff = $query->get();
        $total = $staff->count();
        $teachers = $staff->where('staff_type', 'teacher')->count();
        $adminCount = $staff->whereIn('staff_type', ['admin', 'accountant'])->count();
        $coordinators = $staff->where('role_title', 'like', '%coordinator%')->count()
            ?: $staff->where('staff_type', 'other')->count();

        $rows = $staff->map(function (Teacher $member, int $index) {
            return [
                'id' => $member->id,
                'name' => $member->name,
                'initial' => $member->initial,
                'role' => ucfirst($member->staff_type ?? 'teacher'),
                'department' => $member->subject ?: ($member->subjects_taught ?: '—'),
                'emp_id' => $member->employee_id ?? ('EMP-'.$member->id),
                'active' => $index === 2,
            ];
        });

        return [
            'stats' => [
                'total' => $total,
                'teachers' => $teachers,
                'admin' => $adminCount,
                'coordinators' => $coordinators,
            ],
            'staff' => $rows,
            'activeStaff' => $rows->firstWhere('active', true) ?? $rows->first(),
        ];
    }
}
