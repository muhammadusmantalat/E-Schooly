<?php

namespace App\Repositories;

use App\Models\TransportVehicle;
use Illuminate\Database\Eloquent\Collection;

class TransportVehicleRepository extends SchoolScopedRepository
{
    public function __construct(TransportVehicle $model)
    {
        parent::__construct($model);
    }

    public function listForSchool(int $schoolId, ?string $search = null): Collection
    {
        return parent::searchForSchool(
            $schoolId,
            [],
            $search,
            ['name', 'plate_number', 'model'],
            500
        );
    }
}
