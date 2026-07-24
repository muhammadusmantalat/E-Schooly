<?php

namespace App\Repositories;

use App\Models\SyllabusUnit;
use Illuminate\Database\Eloquent\Collection;

class SyllabusUnitRepository extends SchoolScopedRepository
{
    public function __construct(SyllabusUnit $model)
    {
        parent::__construct($model);
    }

    public function listForSchool(int $schoolId, ?string $search = null): Collection
    {
        return parent::searchForSchool(
            $schoolId,
            [
                'subject:id,name',
                'schoolClass:id,name',
                'academicSession:id,title',
                'topics:id,syllabus_unit_id,title,is_completed,sort_order',
            ],
            $search,
            ['title'],
            500
        );
    }
}
