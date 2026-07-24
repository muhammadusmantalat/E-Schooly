<?php

namespace App\Services\Teacher;

use App\Models\LessonPlan;
use App\Models\Teacher;
use App\Models\TimetableEntry;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class TeacherLessonPlanService
{
    public function listPlans(Teacher $teacher): array
    {
        return LessonPlan::query()
            ->where('school_id', $teacher->school_id)
            ->where('teacher_id', $teacher->id)
            ->with(['schoolClass:id,name', 'section:id,name', 'subject:id,name'])
            ->latest('plan_date')
            ->limit(200)
            ->get()
            ->map(fn (LessonPlan $plan) => $this->formatPlanSummary($plan))
            ->all();
    }

    public function findPlan(Teacher $teacher, int $id): ?array
    {
        $plan = LessonPlan::query()
            ->where('school_id', $teacher->school_id)
            ->where('teacher_id', $teacher->id)
            ->with([
                'schoolClass:id,name',
                'section:id,name',
                'subject:id,name',
                'timetableEntry',
            ])
            ->find($id);

        return $plan ? $this->formatPlanDetail($plan) : null;
    }

    public function findSlot(Teacher $teacher, int $slotId): ?array
    {
        $entry = TimetableEntry::query()
            ->where('school_id', $teacher->school_id)
            ->where('teacher_id', $teacher->id)
            ->with(['schoolClass:id,name', 'section:id,name', 'subject:id,name'])
            ->find($slotId);

        return $entry ? $this->formatSlot($entry) : null;
    }

    public function createPlan(Teacher $teacher, array $data, string $status = 'draft'): LessonPlan
    {
        return LessonPlan::query()->create([
            'school_id' => $teacher->school_id,
            'teacher_id' => $teacher->id,
            'school_class_id' => $data['school_class_id'],
            'section_id' => $data['section_id'] ?? null,
            'subject_id' => $data['subject_id'] ?? null,
            'timetable_entry_id' => $data['timetable_entry_id'] ?? null,
            'title' => $data['topic'],
            'plan_date' => $data['plan_date'] ?? today()->toDateString(),
            'objectives' => $data['objectives'] ?? null,
            'content' => $this->encodeContent($data),
            'resources' => $data['chapter'] ?? null,
            'homework' => $data['homework'] ?? null,
            'status' => $this->mapStatusToDb($status),
        ]);
    }

    public function updatePlan(Teacher $teacher, int $id, array $data, ?string $status = null): ?LessonPlan
    {
        $plan = LessonPlan::query()
            ->where('school_id', $teacher->school_id)
            ->where('teacher_id', $teacher->id)
            ->find($id);

        if (! $plan) {
            return null;
        }

        $plan->fill([
            'title' => $data['topic'] ?? $plan->title,
            'objectives' => $data['objectives'] ?? $plan->objectives,
            'content' => isset($data['method']) || isset($data['activities']) || isset($data['notes'])
                ? $this->encodeContent($data)
                : $plan->content,
            'resources' => $data['chapter'] ?? $plan->resources,
            'homework' => $data['homework'] ?? $plan->homework,
            'plan_date' => $data['plan_date'] ?? $plan->plan_date,
        ]);

        if ($status !== null) {
            $plan->status = $this->mapStatusToDb($status);
        }

        $plan->save();

        return $plan->fresh(['schoolClass', 'section', 'subject', 'timetableEntry']);
    }

    public function isEditable(array $plan): bool
    {
        return in_array($plan['status'], ['draft', 'rejected', 'changes_requested'], true);
    }

    private function formatPlanSummary(LessonPlan $plan): array
    {
        return [
            'id' => $plan->id,
            'topic' => $plan->title,
            'chapter' => $plan->resources ?: '—',
            'class' => $this->classLabel($plan),
            'subject' => $plan->subject?->name ?? '—',
            'date' => $plan->plan_date?->format('d M Y') ?? '—',
            'status' => $this->mapStatusToView($plan),
        ];
    }

    private function formatPlanDetail(LessonPlan $plan): array
    {
        $content = $this->decodeContent($plan->content);
        $slot = $plan->timetableEntry ? $this->formatSlot($plan->timetableEntry) : null;

        if (! $slot && $plan->schoolClass) {
            $slot = [
                'class' => $this->classLabel($plan),
                'subject' => $plan->subject?->name ?? '—',
                'time' => '—',
            ];
        }

        $viewStatus = $this->mapStatusToView($plan);

        return [
            'id' => $plan->id,
            'topic' => $plan->title,
            'chapter' => $plan->resources ?: '—',
            'class' => $this->classLabel($plan),
            'subject' => $plan->subject?->name ?? '—',
            'date' => $plan->plan_date?->format('d M Y') ?? '—',
            'status' => $viewStatus,
            'objectives' => $plan->objectives ?: '—',
            'method' => $content['method'] ?? '—',
            'activities' => $content['activities'] ?? '—',
            'homework' => $plan->homework ?: '',
            'notes' => $content['notes'] ?? '',
            'files' => [],
            'admin_comment' => $content['admin_comment'] ?? null,
            'slot' => $slot,
            'school_class_id' => $plan->school_class_id,
            'section_id' => $plan->section_id,
            'subject_id' => $plan->subject_id,
            'timetable_entry_id' => $plan->timetable_entry_id,
        ];
    }

    private function formatSlot(TimetableEntry $entry): array
    {
        $class = $entry->schoolClass?->name ?? '—';
        $section = $entry->section?->name;
        $classLabel = $section ? "{$class}{$section}" : $class;

        return [
            'id' => $entry->id,
            'class' => $classLabel,
            'subject' => $entry->subject?->name ?? '—',
            'day' => ucfirst($entry->day_of_week),
            'time' => $this->formatTimeRange($entry),
            'room' => $entry->room ? 'Room '.$entry->room : '—',
            'school_class_id' => $entry->school_class_id,
            'section_id' => $entry->section_id,
            'subject_id' => $entry->subject_id,
        ];
    }

    private function classLabel(LessonPlan $plan): string
    {
        $class = $plan->schoolClass?->name ?? '—';
        $section = $plan->section?->name;

        return $section ? "{$class}{$section}" : $class;
    }

    private function formatTimeRange(TimetableEntry $entry): string
    {
        if (! $entry->starts_at && ! $entry->ends_at) {
            return '—';
        }

        $start = $entry->starts_at ? Carbon::parse($entry->starts_at)->format('H:i') : '';
        $end = $entry->ends_at ? Carbon::parse($entry->ends_at)->format('H:i') : '';

        return trim("{$start} – {$end}") ?: '—';
    }

    private function encodeContent(array $data): ?string
    {
        $payload = array_filter([
            'method' => $data['method'] ?? null,
            'activities' => $data['activities'] ?? null,
            'notes' => $data['notes'] ?? null,
            'admin_comment' => $data['admin_comment'] ?? null,
        ], fn ($v) => $v !== null && $v !== '');

        return $payload ? json_encode($payload) : null;
    }

    private function decodeContent(?string $content): array
    {
        if (! $content) {
            return [];
        }

        $decoded = json_decode($content, true);

        if (is_array($decoded)) {
            return $decoded;
        }

        return ['method' => $content];
    }

    private function mapStatusToView(LessonPlan $plan): string
    {
        $content = $this->decodeContent($plan->content);

        return match ($plan->status) {
            'published' => 'submitted',
            'reviewed' => 'approved',
            'archived' => ! empty($content['admin_comment']) ? 'changes_requested' : 'rejected',
            default => 'draft',
        };
    }

    private function mapStatusToDb(string $status): string
    {
        return match ($status) {
            'submitted' => 'published',
            'approved' => 'reviewed',
            'rejected', 'changes_requested' => 'archived',
            default => 'draft',
        };
    }
}
