<?php

namespace App\Repositories;

use App\Models\DigitalLibraryCategory;
use Illuminate\Database\Eloquent\Collection;

class DigitalLibraryCategoryRepository extends SchoolScopedRepository
{
    public function __construct(DigitalLibraryCategory $model)
    {
        parent::__construct($model);
    }

    public function listForSchool(int $schoolId, ?string $search = null): Collection
    {
        return parent::searchForSchool(
            $schoolId,
            ['resources:id,digital_library_category_id,status'],
            $search,
            ['name'],
            500
        );
    }
}
