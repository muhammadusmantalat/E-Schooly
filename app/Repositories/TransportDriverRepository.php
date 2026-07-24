<?php

namespace App\Repositories;

use App\Models\TransportDriver;
use Illuminate\Database\Eloquent\Collection;

class TransportDriverRepository extends SchoolScopedRepository
{
    public function __construct(TransportDriver $model)
    {
        parent::__construct($model);
    }

    public function listForSchool(int $schoolId, ?string $search = null): Collection
    {
        return parent::searchForSchool(
            $schoolId,
            ['vehicle:id,plate_number,name'],
            $search,
            ['name', 'phone', 'license_number'],
            500
        );
    }
}
