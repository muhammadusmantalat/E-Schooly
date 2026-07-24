<?php

namespace App\Services\Teacher;

use App\Contracts\Repositories\TeacherRepositoryInterface;
use App\Models\ClassSubjectAssignment;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\TimetableEntry;
use Illuminate\Support\Collection;

class TeacherClassService
{
    public function __construct(
        private readonly TeacherRepositoryInterface $teacherRepository,
    ) {}

    public function indexData(Teacher $teacher): array
    {
        $assignments = $this->teacherRepository->classesForTeacher($teacher);

        if ($assignments->isEmpty()) {
            return ['classes' => []];
        }

        $sectionIds = $assignments->pluck('section_id')->filter()->unique();
        $studentCounts = Student::query()
            ->where('school_id', $teacher->school_id)
            ->whereIn('section_id', $sectionIds)
            ->selectRaw('section_id, count(*) as total')
            ->groupBy('section_id')
            ->pluck('total', 'section_id');

        $timetableSlots = TimetableEntry::query()
            ->where('school_id', $teacher->school_id)
            ->where('teacher_id', $teacher->id)
            ->where('status', 'active')
            ->get()
            ->groupBy(fn (TimetableEntry $e) => $e->school_class_id.'-'.($e->section_id ?? 0));

        return [
            'classes' => $assignments->map(function (ClassSubjectAssignment $assignment) use ($studentCounts, $timetableSlots, $teacher) {
                $key = $assignment->school_class_id.'-'.($assignment->section_id ?? 0);
                $slot = $timetableSlots->get($key)?->first();

                return [
                    'class' => $assignment->schoolClass?->name ?? '—',
                    'section' => $assignment->section?->name ?? '—',
                    'students' => (int) ($studentCounts[$assignment->section_id] ?? 0),
                    'time' => $this->formatSlotTime($slot),
                    'created_by' => $teacher->school?->name ?? 'eSchool',
                    'subject' => $assignment->subject?->name ?? ($teacher->subject ?? '—'),
                ];
            })->values()->all(),
        ];
    }

    /**
     * Dropdown options for teacher create forms (classes / sections / subjects).
     *
     * @return array{schoolClasses: \Illuminate\Support\Collection, subjectModels: \Illuminate\Support\Collection, sectionsByClassId: array<int, list<array{id:int,name:string}>>}
     */
    public function formOptions(Teacher $teacher): array
    {
        $assignments = $this->teacherRepository->classesForTeacher($teacher);

        $schoolClasses = $assignments
            ->pluck('schoolClass')
            ->filter()
            ->unique('id')
            ->values();

        $subjectModels = $assignments
            ->pluck('subject')
            ->filter()
            ->unique('id')
            ->values();

        $sectionsByClassId = [];
        foreach ($assignments as $assignment) {
            if (! $assignment->school_class_id || ! $assignment->section) {
                continue;
            }
            $classId = (int) $assignment->school_class_id;
            $sectionsByClassId[$classId] ??= [];
            $sectionId = (int) $assignment->section_id;
            $exists = collect($sectionsByClassId[$classId])->contains(fn ($s) => (int) $s['id'] === $sectionId);
            if (! $exists) {
                $sectionsByClassId[$classId][] = [
                    'id' => $sectionId,
                    'name' => $assignment->section->name,
                ];
            }
        }

        // Fallback to school-wide options when teacher has no assignments yet.
        if ($schoolClasses->isEmpty()) {
            $schoolClasses = \App\Models\SchoolClass::query()
                ->where('school_id', $teacher->school_id)
                ->where('status', 'active')
                ->orderBy('name')
                ->get(['id', 'name']);
        }

        if ($subjectModels->isEmpty()) {
            $subjectModels = \App\Models\Subject::query()
                ->where('school_id', $teacher->school_id)
                ->where('status', 'active')
                ->orderBy('name')
                ->get(['id', 'name']);
        }

        if ($sectionsByClassId === []) {
            $sections = \App\Models\Section::query()
                ->where('school_id', $teacher->school_id)
                ->where('status', 'active')
                ->orderBy('name')
                ->get(['id', 'name', 'school_class_id']);

            foreach ($sections as $section) {
                $classId = (int) $section->school_class_id;
                $sectionsByClassId[$classId][] = [
                    'id' => (int) $section->id,
                    'name' => $section->name,
                ];
            }
        }

        return [
            'schoolClasses' => $schoolClasses,
            'subjectModels' => $subjectModels,
            'sectionsByClassId' => $sectionsByClassId,
        ];
    }

    private function formatSlotTime(?TimetableEntry $entry): string
    {
        if (! $entry || (! $entry->starts_at && ! $entry->ends_at)) {
            return '—';
        }

        $start = $entry->starts_at ? date('g:i A', strtotime($entry->starts_at)) : '';
        $end = $entry->ends_at ? date('g:i A', strtotime($entry->ends_at)) : '';

        return trim("{$start} – {$end}") ?: '—';
    }
}
