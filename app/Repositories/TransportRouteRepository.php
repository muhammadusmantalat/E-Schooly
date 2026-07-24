<?php

namespace App\Repositories;

use App\Models\TransportRoute;
use Illuminate\Database\Eloquent\Collection;

class TransportRouteRepository extends SchoolScopedRepository
{
    public function __construct(TransportRoute $model)
    {
        parent::__construct($model);
    }

    public function listForSchool(int $schoolId, ?string $search = null): Collection
    {
        return parent::searchForSchool(
            $schoolId,
            ['vehicle:id,plate_number,name', 'driver:id,name,phone', 'destinations:id,transport_route_id,name,pickup_time,distance_km'],
            $search,
            ['name'],
            500
        );
    }
}
