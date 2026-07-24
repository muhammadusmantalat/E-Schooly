<?php

namespace App\Services\School;

use App\Models\FeeCharge;
use App\Models\Student;
use Illuminate\Support\Carbon;

class ReportService
{
    /**
     * @param  array{q?: string|null, class?: string|null, section?: string|null, period?: string|null, status?: string|null}  $filters
     */
    public function studentsReport(int $schoolId, ?string $search = null, array $filters = []): array
    {
        $search = $search ?? ($filters['q'] ?? null);
        $classFilter = $filters['class'] ?? null;
        $sectionFilter = $filters['section'] ?? null;
        $period = $filters['period'] ?? 'all_time';
        $status = $filters['status'] ?? 'all';

        $chargeQuery = FeeCharge::query()->where('school_id', $schoolId);
        $this->applyPeriodFilter($chargeQuery, $period);

        $charges = $chargeQuery
            ->select('student_id')
            ->selectRaw('SUM(amount_due - amount_paid) as remaining')
            ->groupBy('student_id')
            ->havingRaw('SUM(amount_due - amount_paid) > 0')
            ->get()
            ->keyBy('student_id');

        $students = Student::query()
            ->where('school_id', $schoolId)
            ->with('family')
            ->when($charges->isNotEmpty(), fn ($q) => $q->whereIn('id', $charges->keys()))
            ->when($charges->isEmpty(), fn ($q) => $q->whereRaw('1 = 0'))
            ->when($classFilter, fn ($q) => $q->where('class', $classFilter))
            ->when($sectionFilter, fn ($q) => $q->where('section', $sectionFilter))
            ->limit(500)
            ->get();

        $rows = $students->map(function (Student $student) use ($charges) {
            $remaining = max(0, (float) ($charges->get($student->id)?->remaining ?? 0));
            $classSection = trim(($student->class ?? '').($student->section ? '-'.$student->section : ''));

            return [
                'student_no' => $student->roll_no ?: str_pad((string) $student->id, 4, '0', STR_PAD_LEFT),
                'family_no' => $student->family?->family_code ?? ('FAM-'.str_pad((string) ($student->family_id ?? $student->id), 4, '0', STR_PAD_LEFT)),
                'student_name' => $student->name,
                'family_name' => $student->family?->guardian_name ?? $student->guardian_name ?? '—',
                'phone' => $student->family?->phone ?? '—',
                'class' => $student->class ?? '',
                'section' => $student->section ?? '',
                'class_section' => $classSection ?: '—',
                'remaining' => (int) round($remaining),
            ];
        });

        if ($search) {
            $term = mb_strtolower($search);
            $rows = $rows->filter(function (array $row) use ($term) {
                return str_contains(mb_strtolower($row['student_name']), $term)
                    || str_contains(mb_strtolower($row['family_name']), $term)
                    || str_contains(mb_strtolower((string) $row['student_no']), $term)
                    || str_contains(mb_strtolower((string) $row['family_no']), $term);
            })->values();
        }

        if ($status === 'unpaid') {
            $rows = $rows->filter(fn (array $row) => $row['remaining'] > 0)->values();
        } elseif ($status === 'high') {
            $rows = $rows->filter(fn (array $row) => $row['remaining'] >= 5000)->values();
        }

        $totalAmount = (int) $rows->sum('remaining');

        $classes = Student::query()
            ->where('school_id', $schoolId)
            ->whereNotNull('class')
            ->distinct()
            ->orderBy('class')
            ->pluck('class')
            ->filter()
            ->values();

        $sections = Student::query()
            ->where('school_id', $schoolId)
            ->whereNotNull('section')
            ->distinct()
            ->orderBy('section')
            ->pluck('section')
            ->filter()
            ->values();

        return [
            'total' => ['amount' => $totalAmount, 'count' => $rows->count()],
            'rows' => $rows,
            'classes' => $classes->isNotEmpty()
                ? $classes
                : app(SchoolOptionsService::class)->classNames($schoolId),
            'sections' => $sections->isNotEmpty()
                ? $sections->all()
                : app(SchoolOptionsService::class)->sectionNames($schoolId)->all(),
            'filters' => [
                'q' => $search ?? '',
                'class' => $classFilter ?? '',
                'section' => $sectionFilter ?? '',
                'period' => $period,
                'status' => $status,
            ],
        ];
    }

    /**
     * @param  array{q?: string|null, period?: string|null}  $filters
     */
    public function familiesReport(int $schoolId, ?string $search = null, array $filters = []): array
    {
        $search = $search ?? ($filters['q'] ?? null);
        $period = $filters['period'] ?? 'all_time';

        $chargeQuery = FeeCharge::query()
            ->where('school_id', $schoolId)
            ->with(['family.students', 'student']);
        $this->applyPeriodFilter($chargeQuery, $period);
        $charges = $chargeQuery->get();

        $grouped = $charges->groupBy(fn (FeeCharge $c) => $c->family_id ?? ('student_'.$c->student_id));

        $rows = $grouped->map(function ($group) {
            $first = $group->first();
            $family = $first->family;
            $students = $family?->students ?? collect([$first->student])->filter();
            $remaining = (int) round((float) $group->sum(fn (FeeCharge $c) => max(0, (float) $c->amount_due - (float) $c->amount_paid)));

            if ($remaining <= 0) {
                return null;
            }

            $studentNames = $students->pluck('name')->filter()->unique();
            $studentsLabel = $studentNames->count() > 2
                ? ($studentNames->count().'+ students')
                : $studentNames->join(', ');

            return [
                'family_id' => $family?->family_code ?? ('FAM-'.str_pad((string) ($family?->id ?? $first->student_id), 4, '0', STR_PAD_LEFT)),
                'family_name' => $family?->guardian_name ?? $first->student?->guardian_name ?? '—',
                'phone' => $family?->phone ?? '—',
                'remaining' => $remaining,
                'students' => $studentsLabel ?: '—',
            ];
        })->filter()->values();

        if ($search) {
            $term = mb_strtolower($search);
            $rows = $rows->filter(function (array $row) use ($term) {
                return str_contains(mb_strtolower($row['family_name']), $term)
                    || str_contains(mb_strtolower((string) $row['family_id']), $term)
                    || str_contains(mb_strtolower((string) $row['phone']), $term);
            })->values();
        }

        return [
            'total' => ['amount' => (int) $rows->sum('remaining'), 'count' => $rows->count()],
            'rows' => $rows,
            'filters' => [
                'q' => $search ?? '',
                'period' => $period,
            ],
        ];
    }

    protected function applyPeriodFilter($query, ?string $period): void
    {
        $period = $period ?: 'all_time';

        if ($period === 'this_month') {
            $query->whereBetween('due_date', [
                Carbon::now()->startOfMonth()->toDateString(),
                Carbon::now()->endOfMonth()->toDateString(),
            ]);
        } elseif ($period === 'this_year') {
            $query->whereYear('due_date', Carbon::now()->year);
        }
    }
}
