<?php

namespace App\Services\School;

use App\Models\AcademicSession;
use App\Models\LessonPlan;
use App\Models\TimetableEntry;
use App\Repositories\LessonPlanRepository;
use App\Repositories\TimetableEntryRepository;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class SchoolTimetableService
{
    private const WEEK_DAYS = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];

    public function __construct(
        protected TimetableEntryRepository $entries,
        protected LessonPlanRepository $lessonPlans,
    ) {
    }

    /**
     * @param  array{q?: string|null, class?: int|null, section?: int|null, teacher?: int|null}  $filters
     */
    public function manageIndex(int $schoolId, array $filters = []): array
    {
        $items = $this->entries->filteredList($schoolId, [
            'q' => $filters['q'] ?? null,
            'school_class_id' => $filters['class'] ?? null,
            'section_id' => $filters['section'] ?? null,
            'teacher_id' => $filters['teacher'] ?? null,
        ]);

        $allForStats = $this->entries->listForSchool($schoolId);

        return [
            'entries' => $this->formatEntries($items),
            'stats' => $this->stats($schoolId, $allForStats),
            'filters' => [
                'q' => $filters['q'] ?? '',
                'class' => $filters['class'] ?? '',
                'section' => $filters['section'] ?? '',
                'teacher' => $filters['teacher'] ?? '',
            ],
        ];
    }

    public function findEntryModel(int $schoolId, int $id): TimetableEntry
    {
        return $this->entries->findOrFailForSchool($schoolId, $id, [
            'teacher:id,name',
            'schoolClass:id,name',
            'section:id,name',
            'subject:id,name',
        ]);
    }

    public function findEntry(int $schoolId, int $id): ?array
    {
        $entry = $this->entries->findForSchool($schoolId, $id, [
            'teacher:id,name',
            'schoolClass:id,name',
            'section:id,name',
            'subject:id,name',
        ]);

        if (! $entry instanceof TimetableEntry) {
            return null;
        }

        return $this->formatEntry($entry);
    }

    public function storeEntry(int $schoolId, array $data): TimetableEntry
    {
        $payload = $this->entryPayload($schoolId, $data);
        $this->assertNoConflicts($schoolId, $payload);

        return $this->entries->create($payload);
    }

    public function updateEntry(TimetableEntry $entry, array $data): TimetableEntry
    {
        $payload = $this->entryPayload((int) $entry->school_id, $data, false);
        $this->assertNoConflicts((int) $entry->school_id, $payload, $entry->id);

        return $this->entries->update($entry, $payload);
    }

    public function deleteEntry(TimetableEntry $entry): void
    {
        $this->entries->delete($entry);
    }

    public function publishEntry(TimetableEntry $entry): TimetableEntry
    {
        return $this->entries->update($entry, ['status' => 'active']);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function exportRows(int $schoolId, array $filters = []): array
    {
        $items = $this->entries->filteredList($schoolId, [
            'q' => $filters['q'] ?? null,
            'school_class_id' => $filters['class'] ?? null,
            'section_id' => $filters['section'] ?? null,
            'teacher_id' => $filters['teacher'] ?? null,
        ]);

        return $this->formatEntries($items);
    }

    public function dailyIndex(int $schoolId, ?string $day = null, array $filters = []): array
    {
        $day = $day ?: ucfirst(strtolower(now()->englishDayOfWeek));
        $dayKey = strtolower($day);

        $items = $this->entries->filteredList($schoolId, array_merge($filters, ['day' => $dayKey]));

        return [
            'entries' => $this->formatEntries($items),
            'currentDay' => $day,
            'days' => array_merge(self::WEEK_DAYS, ['Saturday']),
            'filters' => [
                'class' => $filters['class'] ?? '',
            ],
        ];
    }

    public function weeklyIndex(int $schoolId, array $filters = []): array
    {
        $items = $this->entries->filteredList($schoolId, [
            'school_class_id' => $filters['class'] ?? null,
            'section_id' => $filters['section'] ?? null,
        ]);

        return [
            'days' => self::WEEK_DAYS,
            'timeSlots' => $this->timeSlots($items),
            'grid' => $this->weeklyGrid($items),
            'filters' => [
                'class' => $filters['class'] ?? '',
                'section' => $filters['section'] ?? '',
            ],
        ];
    }

    public function monthlyIndex(int $schoolId, ?Carbon $month = null, array $filters = []): array
    {
        $month = $month ?? now();
        $items = $this->entries->filteredList($schoolId, [
            'school_class_id' => $filters['class'] ?? null,
        ]);

        $slotsPerDay = [];

        foreach ($items as $entry) {
            $dayKey = strtolower($entry->day_of_week);
            $slotsPerDay[$dayKey] = ($slotsPerDay[$dayKey] ?? 0) + 1;
        }

        $calendar = [];
        $cursor = $month->copy()->startOfMonth();
        $end = $month->copy()->endOfMonth();

        while ($cursor->lte($end)) {
            $dayKey = strtolower($cursor->englishDayOfWeek);
            $slots = $slotsPerDay[$dayKey] ?? 0;

            if ($slots > 0) {
                $calendar[] = [
                    'date' => $cursor->toDateString(),
                    'label' => $cursor->format('d M'),
                    'slots' => $slots,
                ];
            }

            $cursor->addDay();
        }

        return [
            'monthLabel' => $month->format('F Y'),
            'calendar' => $calendar,
            'filters' => [
                'class' => $filters['class'] ?? '',
            ],
        ];
    }

    public function lessonPlansIndex(int $schoolId): array
    {
        $items = $this->lessonPlans->listForSchool($schoolId);

        return [
            'plans' => $items->map(fn (LessonPlan $plan) => $this->formatPlanSummary($plan))->all(),
            'stats' => $this->lessonPlanStats($items),
        ];
    }

    public function lessonPlanShow(int $schoolId, int $id): ?array
    {
        $plan = $this->lessonPlans->findForSchoolWithRelations($schoolId, $id);

        return $plan ? $this->formatPlanDetail($plan) : null;
    }

    public function findLessonPlan(int $schoolId, int $id): LessonPlan
    {
        $plan = $this->lessonPlans->findForSchoolWithRelations($schoolId, $id);

        if (! $plan) {
            abort(404);
        }

        return $plan;
    }

    public function approveLessonPlan(LessonPlan $plan, ?string $comment = null): LessonPlan
    {
        $content = $this->decodeContent($plan->content);
        if ($comment) {
            $content['admin_comment'] = $comment;
        }

        return $this->lessonPlans->update($plan, [
            'status' => 'reviewed',
            'content' => json_encode($content),
        ]);
    }

    public function rejectLessonPlan(LessonPlan $plan, string $comment): LessonPlan
    {
        $content = $this->decodeContent($plan->content);
        $content['admin_comment'] = $comment;

        return $this->lessonPlans->update($plan, [
            'status' => 'archived',
            'content' => json_encode($content),
        ]);
    }

    public function requestLessonPlanChanges(LessonPlan $plan, string $comment): LessonPlan
    {
        $content = $this->decodeContent($plan->content);
        $content['admin_comment'] = $comment;
        $content['changes_requested'] = true;

        return $this->lessonPlans->update($plan, [
            'status' => 'archived',
            'content' => json_encode($content),
        ]);
    }

    protected function entryPayload(int $schoolId, array $data, bool $includeSchool = true): array
    {
        $status = ($data['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active';

        $payload = [
            'academic_session_id' => $this->activeSessionId($schoolId),
            'school_class_id' => (int) $data['school_class_id'],
            'section_id' => ! empty($data['section_id']) ? (int) $data['section_id'] : null,
            'subject_id' => (int) $data['subject_id'],
            'teacher_id' => (int) $data['teacher_id'],
            'day_of_week' => strtolower($data['day_of_week']),
            'period_number' => max(1, (int) $data['period_number']),
            'starts_at' => $data['starts_at'],
            'ends_at' => $data['ends_at'],
            'room' => $data['room'],
            'status' => $status,
        ];

        if ($includeSchool) {
            $payload['school_id'] = $schoolId;
        }

        return $payload;
    }

    protected function activeSessionId(int $schoolId): ?int
    {
        return AcademicSession::query()
            ->where('school_id', $schoolId)
            ->where('is_active', true)
            ->value('id');
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    protected function assertNoConflicts(int $schoolId, array $payload, ?int $ignoreId = null): void
    {
        if ($payload['starts_at'] && $payload['ends_at'] && $payload['starts_at'] >= $payload['ends_at']) {
            throw ValidationException::withMessages([
                'ends_at' => __('school.timetable.validation.timeslot'),
            ]);
        }

        $day = $payload['day_of_week'];
        $query = TimetableEntry::query()->where('school_id', $schoolId)->where('day_of_week', $day);

        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        $existing = $query->get();

        foreach ($existing as $entry) {
            if ((int) $entry->teacher_id === (int) $payload['teacher_id'] && $this->timesOverlap($entry, $payload)) {
                throw ValidationException::withMessages([
                    'teacher_id' => __('school.timetable.validation.teacher'),
                ]);
            }

            if ($payload['room'] && $entry->room === $payload['room'] && $this->timesOverlap($entry, $payload)) {
                throw ValidationException::withMessages([
                    'room' => __('school.timetable.validation.room'),
                ]);
            }

            if ((int) $entry->school_class_id === (int) $payload['school_class_id']
                && (int) $entry->section_id === (int) ($payload['section_id'] ?? 0)
                && (int) $entry->period_number === (int) $payload['period_number']) {
                throw ValidationException::withMessages([
                    'period_number' => __('school.timetable.validation.class_section'),
                ]);
            }
        }
    }

    /**
     * @param  array{starts_at?: string|null, ends_at?: string|null}  $payload
     */
    protected function timesOverlap(TimetableEntry $entry, array $payload): bool
    {
        if (! $entry->starts_at || ! $entry->ends_at || empty($payload['starts_at']) || empty($payload['ends_at'])) {
            return (int) $entry->period_number === (int) ($payload['period_number'] ?? 0);
        }

        $startA = Carbon::parse($entry->starts_at);
        $endA = Carbon::parse($entry->ends_at);
        $startB = Carbon::parse($payload['starts_at']);
        $endB = Carbon::parse($payload['ends_at']);

        return $startA->lt($endB) && $startB->lt($endA);
    }

    protected function stats(int $schoolId, Collection $entries): array
    {
        $classIds = $entries->pluck('school_class_id')->unique()->filter();
        $teacherIds = $entries->pluck('teacher_id')->unique()->filter();
        $published = $entries->where('status', 'active')->count();
        $draft = $entries->where('status', 'inactive')->count();

        return [
            'classes' => $classIds->count(),
            'slots' => $entries->count(),
            'teachers' => $teacherIds->count(),
            'published' => $published,
            'draft' => $draft,
        ];
    }

    protected function lessonPlanStats(Collection $plans): array
    {
        $counts = ['pending' => 0, 'under_review' => 0, 'approved' => 0];

        foreach ($plans as $plan) {
            $status = $this->mapPlanStatus($plan);
            match ($status) {
                'submitted' => $counts['pending']++,
                'under_review', 'changes_requested' => $counts['under_review']++,
                'approved' => $counts['approved']++,
                default => null,
            };
        }

        return $counts;
    }

    protected function formatEntries(Collection $items): array
    {
        return $items->map(fn (TimetableEntry $entry) => $this->formatEntry($entry))->values()->all();
    }

    protected function formatEntry(TimetableEntry $entry): array
    {
        return [
            'id' => $entry->id,
            'teacher_id' => $entry->teacher_id,
            'school_class_id' => $entry->school_class_id,
            'section_id' => $entry->section_id,
            'subject_id' => $entry->subject_id,
            'teacher' => $entry->teacher?->name ?? '—',
            'class' => $entry->schoolClass?->name ?? '—',
            'section' => $entry->section?->name ?? '—',
            'subject' => $entry->subject?->name ?? '—',
            'day' => ucfirst($entry->day_of_week),
            'day_of_week' => strtolower($entry->day_of_week),
            'period' => (int) $entry->period_number,
            'period_number' => (int) $entry->period_number,
            'start' => $entry->starts_at ? Carbon::parse($entry->starts_at)->format('H:i') : '—',
            'end' => $entry->ends_at ? Carbon::parse($entry->ends_at)->format('H:i') : '—',
            'starts_at' => $entry->starts_at ? Carbon::parse($entry->starts_at)->format('H:i') : '',
            'ends_at' => $entry->ends_at ? Carbon::parse($entry->ends_at)->format('H:i') : '',
            'room' => $entry->room ? (str_starts_with($entry->room, 'Room') ? $entry->room : 'Room '.$entry->room) : '—',
            'room_raw' => $entry->room ?? '',
            'status' => $entry->status === 'active' ? 'published' : 'draft',
            'status_raw' => $entry->status,
        ];
    }

    protected function timeSlots(Collection $entries): array
    {
        $slots = $entries
            ->filter(fn (TimetableEntry $e) => $e->starts_at)
            ->map(fn (TimetableEntry $e) => Carbon::parse($e->starts_at)->format('h:i A'))
            ->unique()
            ->sort()
            ->values()
            ->all();

        return $slots ?: ['08:00 AM', '09:00 AM', '10:00 AM', '11:00 AM', '12:00 PM', '01:00 PM'];
    }

    protected function weeklyGrid(Collection $entries): array
    {
        $grid = array_fill_keys(self::WEEK_DAYS, []);

        foreach ($entries as $entry) {
            $day = ucfirst($entry->day_of_week);
            if (! isset($grid[$day])) {
                continue;
            }

            $timeKey = $entry->starts_at
                ? Carbon::parse($entry->starts_at)->format('h:i A')
                : 'Period '.$entry->period_number;

            $class = $entry->schoolClass?->name ?? '—';
            $section = $entry->section?->name;
            $classLabel = $section ? "{$class}{$section}" : $class;

            $grid[$day][$timeKey] = [
                'subject' => $entry->subject?->name ?? '—',
                'class' => $classLabel,
                'teacher' => $entry->teacher?->name ?? '—',
                'room' => $entry->room ?? '—',
            ];
        }

        return $grid;
    }

    protected function formatPlanSummary(LessonPlan $plan): array
    {
        $class = $plan->schoolClass?->name ?? '—';
        $section = $plan->section?->name;

        return [
            'id' => $plan->id,
            'teacher' => $plan->teacher?->name ?? '—',
            'class' => $section ? "{$class}{$section}" : $class,
            'subject' => $plan->subject?->name ?? '—',
            'topic' => $plan->title,
            'chapter' => $plan->resources ?: '—',
            'date' => $plan->plan_date?->format('d M Y') ?? '—',
            'status' => $this->mapPlanStatus($plan),
            'submitted_at' => $plan->updated_at?->format('d M Y'),
            'admin_comment' => $this->decodeContent($plan->content)['admin_comment'] ?? null,
        ];
    }

    protected function formatPlanDetail(LessonPlan $plan): array
    {
        $summary = $this->formatPlanSummary($plan);
        $content = $this->decodeContent($plan->content);

        return array_merge($summary, [
            'objectives' => $plan->objectives,
            'method' => $content['method'] ?? null,
            'activities' => $content['activities'] ?? null,
        ]);
    }

    protected function mapPlanStatus(LessonPlan $plan): string
    {
        $content = $this->decodeContent($plan->content);

        if (! empty($content['changes_requested'])) {
            return 'changes_requested';
        }

        return match ($plan->status) {
            'published' => 'submitted',
            'reviewed' => 'approved',
            'archived' => ! empty($content['admin_comment']) ? 'rejected' : 'rejected',
            default => 'draft',
        };
    }

    protected function decodeContent(?string $content): array
    {
        if (! $content) {
            return [];
        }

        $decoded = json_decode($content, true);

        return is_array($decoded) ? $decoded : ['method' => $content];
    }
}
