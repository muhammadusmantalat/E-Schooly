<?php

namespace App\Repositories;

use App\Models\Announcement;
use Illuminate\Database\Eloquent\Collection;

class AnnouncementRepository extends SchoolScopedRepository
{
    public function __construct(Announcement $model)
    {
        parent::__construct($model);
    }

    public function listForSchool(int $schoolId, ?string $search = null): Collection
    {
        return parent::searchForSchool(
            $schoolId,
            ['creator'],
            $search,
            ['title', 'body', 'type'],
            500
        );
    }

    public function statsForSchool(int $schoolId): array
    {
        $rows = $this->schoolQuery($schoolId)->get([
            'recipients_count',
            'emails_sent',
            'whatsapp_sent',
        ]);

        $recipients = (int) $rows->sum('recipients_count');
        $emails = (int) $rows->sum('emails_sent');
        $whatsapp = (int) $rows->sum('whatsapp_sent');
        $total = max(1, $recipients + $emails + $whatsapp);

        return [
            'recipients' => $recipients,
            'recipients_pct' => $recipients > 0 ? 100 : 0,
            'emails' => $emails,
            'emails_pct' => (int) round(($emails / $total) * 100),
            'whatsapp' => $whatsapp,
            'whatsapp_pct' => (int) round(($whatsapp / $total) * 100),
        ];
    }
}
