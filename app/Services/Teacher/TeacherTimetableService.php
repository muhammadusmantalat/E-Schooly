<?php

namespace App\Services\Teacher;

use App\Contracts\Repositories\TeacherRepositoryInterface;
use App\Models\LessonPlan;
use App\Models\Teacher;
use App\Models\TimetableEntry;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class TeacherTimetableService
{
    private const TONES = ['blue', 'green', 'amber', 'navy', 'red'];
    private const WEEK_DAYS = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];

    public function __construct(
        private readonly TeacherRepositoryInterface $teacherRepository,
        private readonly TeacherLessonPlanService $lessonPlanService,
    ) {}

    public function stats(Teacher $teacher): array
    {
        $entries = $this->teacherEntries($teacher);
        $classIds = $entries->pluck('school_class_id')->unique();
        $students = $this->teacherRepository->studentsForTeacher($teacher);

        $pendingPlans = LessonPlan::query()
            ->where('school_id', $teacher->school_id)
            ->where('teacher_id', $teacher->id)
            ->where('status', 'published')
            ->count();

        return [
            'classes' => $classIds->count(),
            'students' => $students->where('status', 'active')->count(),
            'lesson_plans' => LessonPlan::query()
                ->where('school_id', $teacher->school_id)
                ->where('teacher_id', $teacher->id)
                ->count(),
            'pending_approval' => $pendingPlans,
        ];
    }

    public function dailyData(Teacher $teacher, ?string $day = null): array
    {
        $day = $day ?: ucfirst(strtolower(now()->englishDayOfWeek));
        $dayKey = strtolower($day);
        $entries = $this->teacherEntries($teacher)
            ->where('day_of_week', $dayKey)
            ->values();

        return [
            'activeView' => 'daily',
            'entries' => $this->mapDailyEntries($entries, $teacher),
            'currentDay' => $day,
            'days' => self::WEEK_DAYS,
            'stats' => $this->stats($teacher),
        ];
    }

    public function weeklyData(Teacher $teacher): array
    {
        $entries = $this->teacherEntries($teacher);

        return [
            'activeView' => 'weekly',
            'days' => self::WEEK_DAYS,
            'timeSlots' => $this->timeSlots($entries),
            'grid' => $this->weeklyGrid($entries, $teacher),
            'stats' => $this->stats($teacher),
        ];
    }

    public function monthlyData(Teacher $teacher, ?Carbon $month = null): array
    {
        $month = $month ?? now();
        $entries = $this->teacherEntries($teacher);
        $planDates = LessonPlan::query()
            ->where('school_id', $teacher->school_id)
            ->where('teacher_id', $teacher->id)
            ->whereBetween('plan_date', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()])
            ->pluck('plan_date')
            ->map(fn ($d) => Carbon::parse($d)->toDateString())
            ->flip();

        $calendar = [];
        $cursor = $month->copy()->startOfMonth();
        $end = $month->copy()->endOfMonth();

        while ($cursor->lte($end)) {
            $dayKey = strtolower($cursor->englishDayOfWeek);
            $classes = $entries->where('day_of_week', $dayKey)->count();

            if ($classes > 0) {
                $dateStr = $cursor->toDateString();
                $calendar[] = [
                    'date' => $dateStr,
                    'classes' => $classes,
                    'has_plan' => isset($planDates[$dateStr]),
                ];
            }

            $cursor->addDay();
        }

        return [
            'activeView' => 'monthly',
            'monthLabel' => $month->format('F Y'),
            'calendar' => $calendar,
            'stats' => $this->stats($teacher),
        ];
    }

    private function teacherEntries(Teacher $teacher): Collection
    {
        return TimetableEntry::query()
            ->where('school_id', $teacher->school_id)
            ->where('teacher_id', $teacher->id)
            ->where('status', 'active')
            ->with([
                'schoolClass:id,name',
                'section:id,name',
                'subject:id,name',
                'lessonPlans' => fn ($q) => $q->where('teacher_id', $teacher->id)->latest('plan_date')->limit(1),
            ])
            ->orderBy('period_number')
            ->orderBy('starts_at')
            ->get();
    }

    private function mapDailyEntries(Collection $entries, Teacher $teacher): array
    {
        return $entries->values()->map(function (TimetableEntry $entry, int $index) use ($teacher) {
            $class = $entry->schoolClass?->name ?? '—';
            $section = $entry->section?->name;
            $classLabel = $section ? "{$class}{$section}" : $class;
            $latestPlan = $entry->lessonPlans->first();
            $lessonStatus = $latestPlan
                ? ($this->lessonPlanService->findPlan($teacher, $latestPlan->id)['status'] ?? null)
                : null;

            return [
                'id' => $entry->id,
                'time' => $this->formatTimeRange($entry),
                'class' => $classLabel,
                'subject' => $entry->subject?->name ?? '—',
                'room' => $entry->room ? 'Room '.$entry->room : '—',
                'day' => ucfirst($entry->day_of_week),
                'period' => $entry->period_number,
                'lesson_plan_id' => $latestPlan?->id,
                'lesson_status' => $lessonStatus,
                'tone' => self::TONES[$index % count(self::TONES)],
            ];
        })->all();
    }

    private function timeSlots(Collection $entries): array
    {
        $slots = $entries
            ->filter(fn (TimetableEntry $e) => $e->starts_at)
            ->map(fn (TimetableEntry $e) => Carbon::parse($e->starts_at)->format('h:i A'))
            ->unique()
            ->sort()
            ->values()
            ->all();

        return $slots ?: ['08:00 AM', '09:00 AM', '10:00 AM', '11:00 AM', '12:00 PM'];
    }

    private function weeklyGrid(Collection $entries, Teacher $teacher): array
    {
        $grid = [];

        foreach (self::WEEK_DAYS as $day) {
            $grid[$day] = [];
        }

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

            $latestPlan = $entry->lessonPlans->first();
            $lessonStatus = null;
            if ($latestPlan) {
                $planData = $this->lessonPlanService->findPlan($teacher, $latestPlan->id);
                $lessonStatus = $planData['status'] ?? null;
            }

            $grid[$day][$timeKey] = [
                'subject' => $entry->subject?->name ?? '—',
                'class' => $classLabel,
                'room' => $entry->room ?? '—',
                'slot_id' => $entry->id,
                'lesson_status' => $lessonStatus,
            ];
        }

        return $grid;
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
}
