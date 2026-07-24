<?php

namespace App\Services\School;

use App\Models\SyllabusTopic;
use App\Models\SyllabusUnit;
use App\Repositories\SyllabusUnitRepository;
use Illuminate\Support\Collection;

class SchoolSyllabusService
{
    public function __construct(protected SyllabusUnitRepository $units)
    {
    }

    public function index(int $schoolId, ?string $search = null): array
    {
        $items = $this->units->listForSchool($schoolId, $search);

        $totalTopics = $items->sum(fn (SyllabusUnit $u) => $u->topics->count());
        $completedTopics = $items->sum(fn (SyllabusUnit $u) => $u->topics->where('is_completed', true)->count());
        $published = $items->where('status', 'active')->count();
        $draft = $items->where('status', 'inactive')->count();
        $pct = $totalTopics > 0 ? (int) round(($completedTopics / $totalTopics) * 100) : 0;

        return [
            'stats' => [
                'total' => $items->count(),
                'published' => $published,
                'draft' => $draft,
                'needs_update' => max(0, $items->count() - $published - $draft),
                'pct' => $pct,
            ],
            'units' => $items->values()->map(function (SyllabusUnit $unit, int $index) {
                $topicCount = $unit->topics->count();
                $completed = $unit->topics->where('is_completed', true)->count();

                return [
                    'id' => $unit->id,
                    'no' => str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT),
                    'name' => $unit->title,
                    'class' => $unit->schoolClass?->name ?? '—',
                    'subject' => $unit->subject?->name ?? '—',
                    'meta' => $topicCount.' topics · '.($unit->subject?->name ?? '—'),
                    'status' => $this->unitStatus($unit, $completed, $topicCount),
                    'topics' => $unit->topics->sortBy('sort_order')->map(fn (SyllabusTopic $t) => [
                        'id' => $t->id,
                        'title' => $t->title,
                        'is_completed' => $t->is_completed,
                    ])->values()->all(),
                ];
            })->all(),
            'templates' => $items->map(fn (SyllabusUnit $u) => trim(($u->schoolClass?->name ?? '').' '.($u->subject?->name ?? '')))
                ->filter()
                ->unique()
                ->values()
                ->take(5)
                ->all(),
            'activities' => [],
        ];
    }

    public function storeUnit(int $schoolId, array $data): SyllabusUnit
    {
        $maxOrder = SyllabusUnit::query()
            ->where('school_id', $schoolId)
            ->max('sort_order') ?? 0;

        $unit = $this->units->create([
            'school_id' => $schoolId,
            'title' => $data['title'],
            'subject_id' => ! empty($data['subject_id']) ? (int) $data['subject_id'] : null,
            'school_class_id' => ! empty($data['school_class_id']) ? (int) $data['school_class_id'] : null,
            'academic_session_id' => ! empty($data['academic_session_id']) ? (int) $data['academic_session_id'] : null,
            'sort_order' => $maxOrder + 1,
            'status' => $data['status'] ?? 'active',
        ]);

        if (! empty($data['topics'])) {
            foreach ($data['topics'] as $i => $topicTitle) {
                if (empty(trim($topicTitle))) {
                    continue;
                }

                SyllabusTopic::query()->create([
                    'syllabus_unit_id' => $unit->id,
                    'title' => trim($topicTitle),
                    'sort_order' => $i + 1,
                    'is_completed' => false,
                ]);
            }
        }

        return $unit;
    }

    public function findUnit(int $schoolId, int $id): SyllabusUnit
    {
        return $this->units->findOrFailForSchool($schoolId, $id, ['topics', 'subject:id,name', 'schoolClass:id,name']);
    }

    public function updateUnit(SyllabusUnit $unit, array $data): SyllabusUnit
    {
        $this->units->update($unit, [
            'title' => $data['title'],
            'subject_id' => ! empty($data['subject_id']) ? (int) $data['subject_id'] : null,
            'school_class_id' => ! empty($data['school_class_id']) ? (int) $data['school_class_id'] : null,
            'status' => $data['status'] ?? $unit->status,
        ]);

        if (isset($data['topics'])) {
            $unit->topics()->delete();

            foreach ($data['topics'] as $i => $topicTitle) {
                if (empty(trim($topicTitle))) {
                    continue;
                }

                SyllabusTopic::query()->create([
                    'syllabus_unit_id' => $unit->id,
                    'title' => trim($topicTitle),
                    'sort_order' => $i + 1,
                    'is_completed' => false,
                ]);
            }
        }

        return $unit;
    }

    public function deleteUnit(SyllabusUnit $unit): void
    {
        $unit->topics()->delete();
        $this->units->delete($unit);
    }

    public function toggleTopic(int $schoolId, int $topicId): SyllabusTopic
    {
        $topic = SyllabusTopic::query()
            ->whereHas('unit', fn ($q) => $q->where('school_id', $schoolId))
            ->whereKey($topicId)
            ->firstOrFail();

        $topic->is_completed = ! $topic->is_completed;
        $topic->save();

        return $topic->fresh();
    }

    /**
     * Teacher syllabus view: units/topics from DB, scoped to the teacher's assignments when available.
     *
     * @return array{
     *   overview: array,
     *   chapters: list<array>,
     *   summary: array,
     *   filters: array{school_class_id:?int, subject_id:?int},
     *   schoolClasses: \Illuminate\Support\Collection,
     *   subjectModels: \Illuminate\Support\Collection,
     *   heading: string,
     *   donut_style: string
     * }
     */
    public function teacherIndex(
        int $schoolId,
        ?int $classId = null,
        ?int $subjectId = null,
        ?array $assignmentPairs = null,
    ): array {
        $allUnits = $this->units->listForSchool($schoolId);

        $scoped = $allUnits;
        if ($assignmentPairs) {
            $scoped = $allUnits->filter(function (SyllabusUnit $unit) use ($assignmentPairs) {
                $key = ((int) $unit->school_class_id).':'.((int) $unit->subject_id);

                return in_array($key, $assignmentPairs, true);
            })->values();

            // If teacher has assignments but no matching syllabus yet, still show school units
            // so the page is usable until admin creates units.
            if ($scoped->isEmpty()) {
                $scoped = $allUnits;
            }
        }

        $optionUnits = $scoped;

        $items = $scoped;
        if ($classId) {
            $items = $items->where('school_class_id', $classId);
        }
        if ($subjectId) {
            $items = $items->where('subject_id', $subjectId);
        }
        $items = $items->values();

        $chapters = $items->values()->map(function (SyllabusUnit $unit, int $index) {
            $topics = $unit->topics->sortBy('sort_order')->values();
            $completedCount = $topics->where('is_completed', true)->count();
            $total = $topics->count();
            $progress = $total > 0 ? (int) round(($completedCount / $total) * 100) : 0;

            return [
                'id' => $unit->id,
                'num' => str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT),
                'title' => $unit->title,
                'class' => $unit->schoolClass?->name ?? '—',
                'subject' => $unit->subject?->name ?? '—',
                'session' => $unit->academicSession?->title ?? '',
                'topics' => $total,
                'hours' => max(1, $total * 2),
                'progress' => $progress,
                'items' => $topics->map(function (SyllabusTopic $topic) use ($completedCount, $total) {
                    if ($topic->is_completed) {
                        $status = 'completed';
                    } elseif ($completedCount > 0 && $completedCount < $total) {
                        $status = 'in_progress';
                    } else {
                        $status = 'pending';
                    }

                    return [
                        'id' => $topic->id,
                        'name' => $topic->title,
                        'hours' => '2h',
                        'status' => $status,
                        'completed' => (bool) $topic->is_completed,
                    ];
                })->values()->all(),
            ];
        })->all();

        $summary = $this->teacherSummary($items);
        $heading = $this->teacherHeading($items, $classId, $subjectId, $optionUnits);

        return [
            'overview' => $summary,
            'chapters' => $chapters,
            'summary' => $summary,
            'filters' => [
                'school_class_id' => $classId,
                'subject_id' => $subjectId,
            ],
            'schoolClasses' => $optionUnits->pluck('schoolClass')->filter()->unique('id')->sortBy('name')->values(),
            'subjectModels' => $optionUnits->pluck('subject')->filter()->unique('id')->sortBy('name')->values(),
            'heading' => $heading,
            'donut_style' => $this->donutStyle($summary),
        ];
    }

    protected function teacherHeading($items, ?int $classId, ?int $subjectId, $optionUnits): string
    {
        if ($items->isEmpty()) {
            return __('teacher.syllabus.no_syllabus');
        }

        $classes = $items->pluck('schoolClass.name')->filter()->unique()->values();
        $subjects = $items->pluck('subject.name')->filter()->unique()->values();
        $session = $items->first()?->academicSession?->title;

        $classLabel = $classId
            ? ($items->first()?->schoolClass?->name ?? $classes->first())
            : ($classes->count() === 1 ? $classes->first() : __('teacher.syllabus.all_classes'));

        $subjectLabel = $subjectId
            ? ($items->first()?->subject?->name ?? $subjects->first())
            : ($subjects->count() === 1 ? $subjects->first() : __('teacher.syllabus.all_subjects'));

        $parts = array_filter([
            $classLabel ? 'Class '.$classLabel : null,
            $subjectLabel,
            $session,
        ]);

        return implode(' — ', $parts) ?: __('teacher.syllabus.topics_title');
    }

    /**
     * @param  array{completed:int,in_progress:int,pending:int,rate:int,total:int}  $summary
     */
    protected function donutStyle(array $summary): string
    {
        $total = max(1, (int) ($summary['total'] ?? 0));
        $completedPct = round(((int) $summary['completed'] / $total) * 100, 2);
        $inProgressPct = round(((int) $summary['in_progress'] / $total) * 100, 2);
        $pendingPct = max(0, 100 - $completedPct - $inProgressPct);

        $c1 = $completedPct;
        $c2 = $completedPct + $inProgressPct;

        if ((int) $summary['total'] === 0) {
            return 'background: conic-gradient(#E2E8F0 0 100%)';
        }

        return sprintf(
            'background: conic-gradient(#2563EB 0 %.2f%%, #F59E0B %.2f%% %.2f%%, #94A3B8 %.2f%% 100%%)',
            $c1,
            $c1,
            $c2,
            $c2
        );
    }

    protected function teacherSummary(Collection $items): array
    {
        $completed = 0;
        $inProgress = 0;
        $pending = 0;

        foreach ($items as $unit) {
            $unitCompleted = $unit->topics->where('is_completed', true)->count();

            foreach ($unit->topics as $topic) {
                if ($topic->is_completed) {
                    $completed++;
                } elseif ($unitCompleted > 0) {
                    $inProgress++;
                } else {
                    $pending++;
                }
            }
        }

        $total = $completed + $inProgress + $pending;
        $rate = $total > 0 ? (int) round(($completed / $total) * 100) : 0;

        return [
            'completed' => $completed,
            'in_progress' => $inProgress,
            'pending' => $pending,
            'rate' => $rate,
            'total' => $total,
        ];
    }

    protected function unitStatus(SyllabusUnit $unit, int $completed, int $total): string
    {
        if ($total === 0) {
            return $unit->status === 'active' ? 'scheduled' : 'progress';
        }

        if ($completed >= $total) {
            return 'completed';
        }

        if ($completed > 0) {
            return 'progress';
        }

        return 'scheduled';
    }
}
