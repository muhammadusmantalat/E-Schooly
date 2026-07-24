<?php

namespace App\Repositories;

use App\Models\LessonPlan;
use Illuminate\Database\Eloquent\Collection;

class LessonPlanRepository extends SchoolScopedRepository
{
    public function __construct(LessonPlan $model)
    {
        parent::__construct($model);
    }

    public function listForSchool(int $schoolId, ?string $search = null): Collection
    {
        return parent::searchForSchool(
            $schoolId,
            ['teacher:id,name', 'schoolClass:id,name', 'section:id,name', 'subject:id,name'],
            $search,
            ['title', 'objectives'],
            500
        );
    }

    public function findForSchoolWithRelations(int $schoolId, int $id): ?LessonPlan
    {
        return $this->findForSchool($schoolId, $id, [
            'teacher:id,name',
            'schoolClass:id,name',
            'section:id,name',
            'subject:id,name',
        ]);
    }
}
