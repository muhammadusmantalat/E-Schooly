<?php

namespace App\Repositories;

use App\Contracts\Repositories\SchoolRepositoryInterface;
use App\Models\School;

class SchoolRepository extends BaseRepository implements SchoolRepositoryInterface
{
    public function __construct(School $model)
    {
        parent::__construct($model);
    }

    public function createSchool(array $data): School
    {
        /** @var School $school */
        $school = $this->create($data);

        return $school;
    }

    public function findByEmail(string $email): ?School
    {
        /** @var School|null $school */
        $school = $this->model->newQuery()
            ->where('email', $email)
            ->first();

        return $school;
    }
}
