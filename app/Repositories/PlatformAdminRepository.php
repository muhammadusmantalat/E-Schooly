<?php

namespace App\Repositories;

use App\Contracts\Repositories\PlatformAdminRepositoryInterface;
use App\Models\PlatformAdmin;

class PlatformAdminRepository extends BaseRepository implements PlatformAdminRepositoryInterface
{
    public function __construct(PlatformAdmin $model)
    {
        parent::__construct($model);
    }

    public function findActiveByEmail(string $email, array $columns = ['*']): ?PlatformAdmin
    {
        /** @var PlatformAdmin|null $admin */
        $admin = $this->model->newQuery()
            ->select($columns)
            ->where('email', strtolower(trim($email)))
            ->where('is_active', true)
            ->first();

        return $admin;
    }
}
