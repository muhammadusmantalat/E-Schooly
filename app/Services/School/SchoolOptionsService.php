<?php

namespace App\Services\School;

use App\Models\AcademicSession;
use App\Models\Branch;
use App\Models\Family;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Support\Collection;

class SchoolOptionsService
{
    /**
     * Shared dropdown/filter options for the school panel (scoped + cached per request).
     */
    public function forSchool(int $schoolId): array
    {
        static $cache = [];

        if (isset($cache[$schoolId])) {
            return $cache[$schoolId];
        }

        $classes = SchoolClass::query()
            ->where('school_id', $schoolId)
            ->where('status', 'active')
            ->with(['sections' => fn ($q) => $q->where('status', 'active')->orderBy('name')])
            ->orderBy('numeric_order')
            ->orderBy('name')
            ->get(['id', 'name', 'monthly_fee', 'status']);

        $classNames = $classes->pluck('name')->filter()->values();

        $sectionsByClass = $classes->mapWithKeys(function (SchoolClass $class) {
            return [
                $class->name => $class->sections->pluck('name')->values()->all(),
            ];
        });

        $sectionsByClassId = $classes->mapWithKeys(function (SchoolClass $class) {
            return [
                (string) $class->id => $class->sections->map(fn (Section $s) => [
                    'id' => $s->id,
                    'name' => $s->name,
                ])->values()->all(),
            ];
        });

        $allSections = $classes->flatMap->sections->pluck('name')->unique()->sort()->values();

        $subjectModels = Subject::query()
            ->where('school_id', $schoolId)
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name']);

        $subjects = $subjectModels->pluck('name');

        // Bootstrap common subjects once so dropdowns aren't empty for new schools
        if ($subjects->isEmpty()) {
            $defaults = ['English', 'Mathematics', 'Science', 'Urdu', 'Islamiat', 'Social Studies', 'Physics', 'Chemistry', 'Biology', 'Computer'];
            foreach ($defaults as $name) {
                Subject::query()->firstOrCreate(
                    ['school_id' => $schoolId, 'name' => $name],
                    ['status' => 'active']
                );
            }
            $subjects = collect($defaults);
            $subjectModels = Subject::query()
                ->where('school_id', $schoolId)
                ->where('status', 'active')
                ->orderBy('name')
                ->get(['id', 'name']);
        }

        $teachers = Teacher::query()
            ->where('school_id', $schoolId)
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name', 'staff_type', 'subject']);

        $branches = Branch::query()
            ->where('school_id', $schoolId)
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name', 'city']);

        $families = Family::query()
            ->where('school_id', $schoolId)
            ->where('status', 'active')
            ->orderBy('guardian_name')
            ->get(['id', 'guardian_name', 'family_code', 'phone', 'cnic']);

        $sessions = AcademicSession::query()
            ->where('school_id', $schoolId)
            ->orderByDesc('is_active')
            ->orderByDesc('start_date')
            ->get(['id', 'title', 'is_active', 'start_date', 'end_date']);

        return $cache[$schoolId] = [
            'schoolClasses' => $classes,
            'classes' => $classNames,
            'classOptions' => $classNames,
            'sections' => $allSections,
            'sectionsByClass' => $sectionsByClass,
            'sectionsByClassId' => $sectionsByClassId,
            'subjects' => $subjects,
            'subjectModels' => $subjectModels,
            'teachers' => $teachers,
            'branches' => $branches,
            'families' => $families,
            'familyOptions' => $families->map(fn (Family $f) => $f->guardian_name ?: ($f->family_code ?: 'Family #'.$f->id))->values(),
            'sessions' => $sessions,
            'academicYears' => $sessions->pluck('title')->values(),
            'roles' => [
                'teacher' => 'Teacher',
                'admin' => 'Admin',
                'accountant' => 'Accountant',
                'other' => 'Other',
            ],
            'religions' => ['Islam', 'Christianity', 'Hinduism', 'Sikhism', 'Other'],
            'discountTypes' => [
                '' => __('school.students.select_discount'),
                'none' => __('school.students.discount_none'),
                'sibling' => __('school.students.discount_sibling'),
                'staff' => __('school.students.discount_staff'),
                'scholarship' => __('school.students.discount_scholarship'),
            ],
        ];
    }

    public function classNames(int $schoolId): Collection
    {
        return collect($this->forSchool($schoolId)['classes']);
    }

    public function sectionNames(int $schoolId): Collection
    {
        return collect($this->forSchool($schoolId)['sections']);
    }
}
