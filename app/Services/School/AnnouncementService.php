<?php

namespace App\Services\School;

use App\Models\Announcement;
use App\Repositories\AnnouncementRepository;
use App\Support\SchoolContext;
use Illuminate\Support\Collection;

class AnnouncementService
{
    public function __construct(protected AnnouncementRepository $announcements)
    {
    }

    public function indexData(int $schoolId, ?string $search = null): array
    {
        $items = $this->announcements->listForSchool($schoolId, $search);

        return [
            'stats' => $this->announcements->statsForSchool($schoolId),
            'announcements' => $this->formatList($items),
        ];
    }

    public function store(int $schoolId, array $data): Announcement
    {
        $admin = SchoolContext::admin();

        return $this->announcements->create([
            'school_id' => $schoolId,
            'created_by' => $admin?->id,
            'title' => $data['title'],
            'body' => $data['body'],
            'type' => $data['type'] ?? 'general',
            'channels' => $data['channels'] ?? ['app'],
            'recipients_count' => $data['recipients_count'] ?? 1,
            'emails_sent' => 0,
            'whatsapp_sent' => 0,
            'sent_at' => now(),
            'status' => 'sent',
        ]);
    }

    public function delete(Announcement $announcement): void
    {
        $this->announcements->delete($announcement);
    }

    protected function formatList(Collection $items): Collection
    {
        return $items->map(function (Announcement $item) {
            $recipients = max(1, (int) $item->recipients_count);
            $appSent = min($recipients, max(0, (int) $item->recipients_count));
            $waSent = (int) $item->whatsapp_sent;

            return [
                'id' => $item->id,
                'title' => $item->title,
                'type' => ucfirst(str_replace('_', ' ', $item->type)),
                'app_status' => $appSent.'/'.$recipients,
                'whatsapp_status' => $waSent.'/'.max(1, $recipients),
                'description' => $item->body,
                'date' => $item->sent_at?->format('d M Y') ?? $item->created_at?->format('d M Y'),
            ];
        });
    }
}
