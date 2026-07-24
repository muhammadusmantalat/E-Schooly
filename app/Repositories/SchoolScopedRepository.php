<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * School-tenant scoped repository helpers.
 */
abstract class SchoolScopedRepository extends BaseRepository
{
    protected function schoolQuery(int $schoolId): Builder
    {
        return $this->model->newQuery()->where($this->model->getTable().'.school_id', $schoolId);
    }

    public function findForSchool(int $schoolId, int $id, array $with = []): ?Model
    {
        $query = $this->schoolQuery($schoolId)->whereKey($id);
        if ($with) {
            $query->with($with);
        }

        return $query->first();
    }

    public function findOrFailForSchool(int $schoolId, int $id, array $with = []): Model
    {
        $query = $this->schoolQuery($schoolId)->whereKey($id);
        if ($with) {
            $query->with($with);
        }

        return $query->firstOrFail();
    }

    public function searchForSchool(int $schoolId, array $with = [], ?string $search = null, array $searchColumns = [], int $limit = 500): Collection
    {
        $query = $this->schoolQuery($schoolId)->latest('id');

        if ($with) {
            $query->with($with);
        }

        if ($search && $searchColumns) {
            $term = '%'.str_replace(['%', '_'], ['\\%', '\\_'], $search).'%';
            $query->where(function (Builder $q) use ($searchColumns, $term) {
                foreach ($searchColumns as $column) {
                    $q->orWhere($column, 'like', $term);
                }
            });
        }

        return $query->limit($limit)->get();
    }

    public function countForSchool(int $schoolId, array $where = []): int
    {
        $query = $this->schoolQuery($schoolId);
        foreach ($where as $column => $value) {
            $query->where($column, $value);
        }

        return (int) $query->count();
    }
}
