<?php

namespace App\Contracts\Repositories;

use App\Models\Admin;

interface SchoolAdminRepositoryInterface extends BaseRepositoryInterface
{
    public function findByEmail(string $email, array $columns = ['*']): ?Admin;

    public function findActiveByEmail(string $email): ?Admin;

    public function findWithSchool(int $id): ?Admin;
}
