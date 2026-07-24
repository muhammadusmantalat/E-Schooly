<?php

namespace App\Repositories;

use App\Models\DigitalLibraryResource;
use Illuminate\Database\Eloquent\Collection;

class DigitalLibraryResourceRepository extends SchoolScopedRepository
{
    public function __construct(DigitalLibraryResource $model)
    {
        parent::__construct($model);
    }

    public function listForSchool(int $schoolId, ?string $search = null): Collection
    {
        return parent::searchForSchool(
            $schoolId,
            ['category:id,name', 'uploader:id,name', 'schoolClass:id,name', 'subject:id,name'],
            $search,
            ['title'],
            500
        );
    }
}
