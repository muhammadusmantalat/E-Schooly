<?php

namespace App\Repositories;

use App\Models\Teacher;
use Illuminate\Database\Eloquent\Collection;

class StaffRepository extends SchoolScopedRepository
{
    public function __construct(Teacher $model)
    {
        parent::__construct($model);
    }

    public function listForSchool(int $schoolId, ?string $search = null): Collection
    {
        return parent::searchForSchool(
            $schoolId,
            ['branch'],
            $search,
            ['name', 'email', 'phone', 'cnic'],
            500
        );
    }

    public function statsForSchool(int $schoolId): array
    {
        $base = $this->schoolQuery($schoolId);

        return [
            'total' => (int) (clone $base)->count(),
            'active' => (int) (clone $base)->where('status', 'active')->count(),
            'newly_hired' => (int) (clone $base)->where('created_at', '>=', now()->startOfMonth())->count(),
            'terminated' => (int) (clone $base)->where('status', 'inactive')->count(),
        ];
    }
}
