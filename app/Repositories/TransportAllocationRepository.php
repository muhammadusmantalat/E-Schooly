<?php

namespace App\Repositories;

use App\Models\TransportAllocation;
use Illuminate\Database\Eloquent\Collection;

class TransportAllocationRepository extends SchoolScopedRepository
{
    public function __construct(TransportAllocation $model)
    {
        parent::__construct($model);
    }

    public function listForSchool(int $schoolId, ?string $search = null): Collection
    {
        return parent::searchForSchool(
            $schoolId,
            [
                'student:id,name',
                'route:id,name,transport_vehicle_id',
                'route.vehicle:id,plate_number,name',
                'destination:id,name',
            ],
            $search,
            ['status'],
            500
        );
    }
}
