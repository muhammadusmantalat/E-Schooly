<?php

namespace App\Repositories;

use App\Models\SchoolClass;
use Illuminate\Database\Eloquent\Collection;

class SchoolClassRepository extends SchoolScopedRepository
{
    public function __construct(SchoolClass $model)
    {
        parent::__construct($model);
    }

    public function listForSchool(int $schoolId, ?string $search = null): Collection
    {
        $query = $this->schoolQuery($schoolId)
            ->with([
                'sections' => fn ($q) => $q->withCount('students'),
                'creator',
            ])
            ->withCount('students')
            ->orderBy('numeric_order')
            ->orderBy('name');

        if ($search) {
            $term = '%'.str_replace(['%', '_'], ['\\%', '\\_'], $search).'%';
            $query->where('name', 'like', $term);
        }

        return $query->limit(500)->get();
    }
}
