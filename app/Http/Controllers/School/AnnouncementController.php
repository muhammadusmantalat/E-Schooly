<?php

namespace App\Http\Controllers\School;

use App\Models\Announcement;
use App\Services\School\AnnouncementService;
use App\Support\SchoolContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AnnouncementController extends SchoolController
{
    public function __construct(protected AnnouncementService $announcementService)
    {
    }

    public function index(Request $request)
    {
        $data = $this->announcementService->indexData(
            SchoolContext::requireSchoolId(),
            $request->query('q')
        );

        return $this->schoolView('announcements.index', array_merge([
            'pageTitle' => __('school.menu.announcements'),
            'breadcrumb' => [
                ['label' => __('school.students.overview'), 'url' => route('school.dashboard')],
                ['label' => __('school.menu.announcements')],
            ],
        ], $data));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'type' => ['nullable', 'string', 'max:50'],
        ]);

        $this->announcementService->store(SchoolContext::requireSchoolId(), [
            'title' => $data['title'],
            'body' => $data['body'],
            'type' => $this->normalizeType($data['type'] ?? 'general'),
        ]);

        return redirect()
            ->route('school.announcements.index')
            ->with('success', __('school.announcements.sent_preview'));
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        abort_unless((int) $announcement->school_id === SchoolContext::requireSchoolId(), 403);

        $this->announcementService->delete($announcement);

        return redirect()
            ->route('school.announcements.index')
            ->with('success', __('school.announcements.sent_preview'));
    }

    protected function normalizeType(string $type): string
    {
        $type = strtolower(trim($type));
        $allowed = ['general', 'fee', 'exam', 'event', 'urgent'];

        if (in_array($type, $allowed, true)) {
            return $type;
        }

        if (str_contains($type, 'fee')) {
            return 'fee';
        }
        if (str_contains($type, 'exam')) {
            return 'exam';
        }

        return 'general';
    }
}
