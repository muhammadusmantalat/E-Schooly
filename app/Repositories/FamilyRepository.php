<?php

namespace App\Repositories;

use App\Models\Family;
use Illuminate\Database\Eloquent\Collection;

class FamilyRepository extends SchoolScopedRepository
{
    public function __construct(Family $model)
    {
        parent::__construct($model);
    }

    public function listForSchool(int $schoolId, ?string $search = null): Collection
    {
        return parent::searchForSchool(
            $schoolId,
            ['students', 'branch'],
            $search,
            ['guardian_name', 'family_code', 'phone', 'cnic', 'email'],
            500
        )->loadCount('students');
    }

    /**
     * @param  array<int, string>  $with
     */
    public function findForSchool(int $schoolId, int $id, array $with = []): ?\App\Models\Family
    {
        $with = array_merge(['students'], $with);

        /** @var \App\Models\Family|null $family */
        $family = parent::findForSchool($schoolId, $id, $with);

        return $family;
    }
}
