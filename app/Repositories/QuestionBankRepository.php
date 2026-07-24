<?php

namespace App\Repositories;

use App\Models\QuestionBank;
use Illuminate\Database\Eloquent\Collection;

class QuestionBankRepository extends SchoolScopedRepository
{
    public function __construct(QuestionBank $model)
    {
        parent::__construct($model);
    }

    public function listForSchool(int $schoolId, ?string $search = null): Collection
    {
        return parent::searchForSchool(
            $schoolId,
            ['schoolClass:id,name', 'subject:id,name'],
            $search,
            ['title', 'description'],
            500
        );
    }
}
