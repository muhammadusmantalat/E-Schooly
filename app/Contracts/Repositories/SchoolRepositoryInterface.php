<?php

namespace App\Contracts\Repositories;

use App\Models\School;

interface SchoolRepositoryInterface extends BaseRepositoryInterface
{
    public function createSchool(array $data): School;

    public function findByEmail(string $email): ?School;
}
