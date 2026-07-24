<?php

namespace App\Repositories;

use App\Models\Exam;
use Illuminate\Database\Eloquent\Collection;

class ExamRepository extends SchoolScopedRepository
{
    public function __construct(Exam $model)
    {
        parent::__construct($model);
    }

    public function listForSchool(int $schoolId, ?string $type = null, ?string $search = null): Collection
    {
        $query = $this->schoolQuery($schoolId)
            ->with(['schoolClass:id,name', 'section:id,name', 'subject:id,name'])
            ->latest('id');

        if ($type) {
            $query->where('type', $type);
        }

        if ($search) {
            $term = '%'.str_replace(['%', '_'], ['\\%', '\\_'], $search).'%';
            $query->where('title', 'like', $term);
        }

        return $query->limit(500)->get();
    }
}
