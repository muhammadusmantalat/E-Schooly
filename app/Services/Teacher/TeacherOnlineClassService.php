<?php

namespace App\Services\Teacher;

use App\Models\OnlineClass;
use App\Models\Teacher;
use App\Models\TimetableEntry;
use Illuminate\Support\Carbon;

class TeacherOnlineClassService
{
    public function listForTeacher(Teacher $teacher): array
    {
        $classes = OnlineClass::query()
            ->where('school_id', $teacher->school_id)
            ->where('teacher_id', $teacher->id)
            ->with(['schoolClass:id,name', 'section:id,name', 'subject:id,name'])
            ->latest('scheduled_at')
            ->limit(500)
            ->get();

        return [
            'sessions' => $classes->map(fn (OnlineClass $session) => $this->mapSession($session))->all(),
            'liveStudents' => [],
            'templates' => $this->templatesFromTimetable($teacher),
        ];
    }

    public function store(Teacher $teacher, array $data): OnlineClass
    {
        $date = $data['date'] ?? now()->toDateString();
        $time = $data['start_time'] ?? '10:00';
        $scheduledAt = Carbon::parse($date.' '.$time);
        $duration = (int) ($data['duration_minutes'] ?? 45);
        $status = ! empty($data['mark_live']) ? 'live' : 'scheduled';

        $meetingUrl = $data['meeting_url'] ?? null;
        if (empty($meetingUrl) || ! empty($data['auto_generate'])) {
            $meetingUrl = 'https://zoom.us/j/'.random_int(1000000000, 9999999999);
        }

        return OnlineClass::query()->create([
            'school_id' => $teacher->school_id,
            'teacher_id' => $teacher->id,
            'school_class_id' => (int) $data['school_class_id'],
            'section_id' => ! empty($data['section_id']) ? (int) $data['section_id'] : null,
            'subject_id' => ! empty($data['subject_id']) ? (int) $data['subject_id'] : null,
            'title' => $data['title'],
            'meeting_url' => $meetingUrl,
            'scheduled_at' => $scheduledAt,
            'duration_minutes' => max(15, $duration),
            'status' => $status,
        ]);
    }

    protected function mapSession(OnlineClass $session): array
    {
        $scheduled = $session->scheduled_at ? Carbon::parse($session->scheduled_at) : null;
        $class = $session->schoolClass?->name ?? '—';
        $section = $session->section?->name;
        $classLabel = 'Class '.($section ? "{$class}{$section}" : $class).' - '.($session->subject?->name ?? '—');
        $status = $this->mapStatus($session->status, $scheduled);
        $accents = ['red', 'blue', 'orange', 'gray'];
        $accent = $accents[$session->id % count($accents)];

        $row = [
            'id' => $session->id,
            'title' => $session->title,
            'class' => $classLabel,
            'status' => $status,
            'accent' => $accent,
            'meeting_url' => $session->meeting_url,
        ];

        if ($status === 'live') {
            $row['joined'] = '0/0';
            $row['started'] = $scheduled?->diffForHumans(short: true) ?? '—';
            $row['date'] = $scheduled?->format('M d') ?? '—';
        } elseif ($status === 'ended') {
            $row['attended'] = '0/0';
            $row['duration'] = ($session->duration_minutes ?? 0).' min';
            $row['date'] = $scheduled?->format('M d') ?? '—';
        } else {
            $row['time'] = $scheduled?->format('h:i A') ?? '—';
            $row['duration'] = ($session->duration_minutes ?? 45).' min';
            $row['zoom'] = $session->meeting_url ?: '—';
            $row['date'] = $scheduled?->format('M d') ?? '—';
            if ($scheduled && $scheduled->isTomorrow()) {
                $row['status'] = 'tomorrow';
            }
        }

        return $row;
    }

    protected function mapStatus(string $status, ?Carbon $scheduled): string
    {
        return match ($status) {
            'live', 'active' => 'live',
            'completed', 'ended' => 'ended',
            default => $scheduled && $scheduled->isPast() ? 'ended' : 'scheduled',
        };
    }

    protected function templatesFromTimetable(Teacher $teacher): array
    {
        return TimetableEntry::query()
            ->where('school_id', $teacher->school_id)
            ->where('teacher_id', $teacher->id)
            ->where('status', 'active')
            ->with(['schoolClass:id,name', 'subject:id,name'])
            ->limit(5)
            ->get()
            ->map(function (TimetableEntry $slot) {
                $mins = 45;
                if ($slot->starts_at && $slot->ends_at) {
                    $mins = max(15, (int) ((strtotime($slot->ends_at) - strtotime($slot->starts_at)) / 60));
                }

                return [
                    'name' => ($slot->subject?->name ?? 'Class').' - '.$mins.' min',
                    'desc' => 'Class '.($slot->schoolClass?->name ?? '—').' · '.$slot->day_of_week,
                    'school_class_id' => $slot->school_class_id,
                    'subject_id' => $slot->subject_id,
                    'duration_minutes' => $mins,
                ];
            })
            ->values()
            ->all();
    }
}
