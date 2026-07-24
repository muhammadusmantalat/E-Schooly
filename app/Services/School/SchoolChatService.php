<?php

namespace App\Services\School;

use App\Models\ChatThread;
use App\Repositories\ChatThreadRepository;
use Illuminate\Support\Collection;

class SchoolChatService
{
    public function __construct(protected ChatThreadRepository $threads)
    {
    }

    public function index(int $schoolId, ?string $search = null): array
    {
        $items = $this->threads->listForSchool($schoolId, $search);
        $contacts = $this->formatContacts($items);

        return [
            'contacts' => $contacts,
            'activeContact' => $contacts->first() ?? [
                'name' => '—',
                'phone' => '—',
            ],
        ];
    }

    protected function formatContacts(Collection $items): Collection
    {
        return $items->values()->map(function (ChatThread $thread, int $index) {
            $latest = $thread->messages->first();
            $preview = $latest?->body
                ? \Illuminate\Support\Str::limit(strip_tags($latest->body), 40)
                : '—';

            return [
                'id' => $thread->id,
                'name' => $thread->participant_name,
                'initial' => mb_strtoupper(mb_substr($thread->participant_name, 0, 1)),
                'preview' => $preview,
                'time' => $thread->last_message_at?->diffForHumans() ?? '—',
                'phone' => $thread->participant_phone ?? '—',
                'active' => $index === 0,
            ];
        });
    }
}
