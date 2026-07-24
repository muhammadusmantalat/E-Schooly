<?php

namespace App\Repositories;

use App\Contracts\Repositories\SchoolAdminRepositoryInterface;
use App\Models\Admin;

class SchoolAdminRepository extends BaseRepository implements SchoolAdminRepositoryInterface
{
    public function __construct(Admin $model)
    {
        parent::__construct($model);
    }

    public function findByEmail(string $email, array $columns = ['*']): ?Admin
    {
        /** @var Admin|null $admin */
        $admin = $this->model->newQuery()
            ->select($columns)
            ->where('email', $email)
            ->first();

        return $admin;
    }

    public function findActiveByEmail(string $email): ?Admin
    {
        /** @var Admin|null $admin */
        $admin = $this->model->newQuery()
            ->where('email', $email)
            ->whereNotNull('school_id')
            ->where(function ($q) {
                $q->where('status', 'active')->orWhereNull('status');
            })
            ->first();

        return $admin;
    }

    public function findWithSchool(int $id): ?Admin
    {
        /** @var Admin|null $admin */
        $admin = $this->model->newQuery()
            ->with(['school:id,name,email,logo,currency,country'])
            ->find($id);

        return $admin;
    }
}
