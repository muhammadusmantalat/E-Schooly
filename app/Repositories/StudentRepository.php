<?php

namespace App\Repositories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;

class StudentRepository extends SchoolScopedRepository
{
    public function __construct(Student $model)
    {
        parent::__construct($model);
    }

    public function listForSchool(int $schoolId, ?string $search = null): EloquentCollection
    {
        return parent::searchForSchool(
            $schoolId,
            ['branch', 'family'],
            $search,
            ['name', 'roll_no', 'cnic', 'guardian_name', 'class'],
            500
        );
    }

    public function statsForSchool(int $schoolId): array
    {
        $base = $this->schoolQuery($schoolId);

        $active = (clone $base)->where('status', 'active')->count();
        $terminated = (clone $base)->where('status', 'inactive')->count();
        $newAdmissions = (clone $base)->where('created_at', '>=', now()->startOfMonth())->count();

        $familyKeys = (clone $base)
            ->selectRaw("COUNT(DISTINCT COALESCE(NULLIF(guardian_name, ''), CONCAT(name, ' Family'))) as families")
            ->value('families');

        return [
            'active_students' => (int) $active,
            'active_families' => (int) $familyKeys,
            'new_admissions' => (int) $newAdmissions,
            'terminated' => (int) $terminated,
        ];
    }

    public function classOptionsForSchool(int $schoolId): Collection
    {
        return $this->schoolQuery($schoolId)
            ->whereNotNull('class')
            ->where('class', '!=', '')
            ->distinct()
            ->orderBy('class')
            ->pluck('class')
            ->filter()
            ->values();
    }
}
