<?php

namespace App\Repositories;

use App\Models\GradingScale;
use Illuminate\Database\Eloquent\Collection;

class GradingScaleRepository extends SchoolScopedRepository
{
    public function __construct(GradingScale $model)
    {
        parent::__construct($model);
    }

    public function listForSchool(int $schoolId, ?string $search = null): Collection
    {
        return parent::searchForSchool(
            $schoolId,
            ['subject:id,name'],
            $search,
            ['grade', 'remarks'],
            500
        );
    }
}
