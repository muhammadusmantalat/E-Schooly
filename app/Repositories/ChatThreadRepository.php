<?php

namespace App\Repositories;

use App\Models\ChatThread;
use Illuminate\Database\Eloquent\Collection;

class ChatThreadRepository extends SchoolScopedRepository
{
    public function __construct(ChatThread $model)
    {
        parent::__construct($model);
    }

    public function listForSchool(int $schoolId, ?string $search = null): Collection
    {
        $query = $this->schoolQuery($schoolId)
            ->with(['messages' => fn ($q) => $q->latest('id')->limit(1)])
            ->orderByDesc('last_message_at')
            ->orderByDesc('id');

        if ($search) {
            $term = '%'.str_replace(['%', '_'], ['\\%', '\\_'], $search).'%';
            $query->where(function ($q) use ($term) {
                $q->where('participant_name', 'like', $term)
                    ->orWhere('participant_phone', 'like', $term);
            });
        }

        return $query->limit(500)->get();
    }
}
