<?php

namespace App\Repositories;

use App\Models\ExamQuestion;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class ExamQuestionRepository extends SchoolScopedRepository
{
    public function __construct(ExamQuestion $model)
    {
        parent::__construct($model);
    }

    public function listForSchool(int $schoolId, ?string $search = null): Collection
    {
        return $this->filteredList($schoolId, ['q' => $search]);
    }

    /**
     * @param  array{q?: string|null, school_class_id?: int|null, subject_id?: int|null, type?: string|null}  $filters
     */
    public function filteredList(int $schoolId, array $filters = []): Collection
    {
        $query = $this->schoolQuery($schoolId)
            ->with(['schoolClass:id,name', 'subject:id,name', 'creator:id,name'])
            ->latest('id');

        if (! empty($filters['school_class_id'])) {
            $query->where('school_class_id', (int) $filters['school_class_id']);
        }

        if (! empty($filters['subject_id'])) {
            $query->where('subject_id', (int) $filters['subject_id']);
        }

        if (! empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (! empty($filters['q'])) {
            $term = '%'.str_replace(['%', '_'], ['\\%', '\\_'], $filters['q']).'%';
            $query->where(function (Builder $q) use ($term) {
                $q->where('question', 'like', $term)
                    ->orWhere('chapter', 'like', $term)
                    ->orWhere('type', 'like', $term);
            });
        }

        return $query->limit(500)->get();
    }
}
