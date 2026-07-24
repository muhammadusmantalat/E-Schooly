<?php

namespace App\Contracts\Services;

use App\Models\School;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface PlatformSchoolServiceInterface
{
    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function create(array $data): School;

    public function update(School $school, array $data): School;

    public function delete(School $school): void;
}
