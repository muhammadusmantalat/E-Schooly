<?php

namespace App\Contracts\Repositories;

use App\Models\PlatformAdmin;

interface PlatformAdminRepositoryInterface extends BaseRepositoryInterface
{
    public function findActiveByEmail(string $email, array $columns = ['*']): ?PlatformAdmin;
}
