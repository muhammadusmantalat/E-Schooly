<?php

namespace App\Repositories;

use App\Models\Todo;
use Illuminate\Database\Eloquent\Collection;

class TodoRepository extends SchoolScopedRepository
{
    public function __construct(Todo $model)
    {
        parent::__construct($model);
    }

    public function listForSchool(int $schoolId, ?string $search = null): Collection
    {
        return parent::searchForSchool(
            $schoolId,
            ['admin'],
            $search,
            ['title', 'description'],
            500
        );
    }

    public function countsForSchool(int $schoolId): array
    {
        $all = $this->countForSchool($schoolId);
        $pending = $this->countForSchool($schoolId, ['status' => 'pending'])
            + $this->countForSchool($schoolId, ['status' => 'in_progress']);
        $completed = $this->countForSchool($schoolId, ['status' => 'completed']);

        return [
            'all' => $all,
            'pending' => $pending,
            'completed' => $completed,
        ];
    }
}
