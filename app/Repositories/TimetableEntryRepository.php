<?php

namespace App\Repositories;

use App\Models\TimetableEntry;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class TimetableEntryRepository extends SchoolScopedRepository
{
    public function __construct(TimetableEntry $model)
    {
        parent::__construct($model);
    }

    public function listForSchool(int $schoolId, ?string $search = null): Collection
    {
        return $this->filteredList($schoolId, ['q' => $search]);
    }

    /**
     * @param  array{q?: string|null, school_class_id?: int|null, section_id?: int|null, teacher_id?: int|null, day?: string|null}  $filters
     */
    public function filteredList(int $schoolId, array $filters = []): Collection
    {
        $query = $this->schoolQuery($schoolId)
            ->with(['teacher:id,name', 'schoolClass:id,name', 'section:id,name', 'subject:id,name'])
            ->orderBy('day_of_week')
            ->orderBy('period_number')
            ->orderBy('starts_at');

        if (! empty($filters['school_class_id'])) {
            $query->where('school_class_id', (int) $filters['school_class_id']);
        }

        if (! empty($filters['section_id'])) {
            $query->where('section_id', (int) $filters['section_id']);
        }

        if (! empty($filters['teacher_id'])) {
            $query->where('teacher_id', (int) $filters['teacher_id']);
        }

        if (! empty($filters['day'])) {
            $query->where('day_of_week', strtolower($filters['day']));
        }

        if (! empty($filters['q'])) {
            $term = '%'.str_replace(['%', '_'], ['\\%', '\\_'], $filters['q']).'%';
            $query->where(function (Builder $q) use ($term) {
                $q->where('room', 'like', $term)
                    ->orWhere('day_of_week', 'like', $term)
                    ->orWhereHas('teacher', fn (Builder $tq) => $tq->where('name', 'like', $term))
                    ->orWhereHas('schoolClass', fn (Builder $cq) => $cq->where('name', 'like', $term))
                    ->orWhereHas('subject', fn (Builder $sq) => $sq->where('name', 'like', $term));
            });
        }

        return $query->limit(500)->get();
    }
}
