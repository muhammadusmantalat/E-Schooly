<?php

namespace App\Repositories;

use App\Models\FeeCharge;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class FeeRepository extends SchoolScopedRepository
{
    public function __construct(FeeCharge $model)
    {
        parent::__construct($model);
    }

    public function listForSchool(int $schoolId, ?string $search = null): EloquentCollection
    {
        return parent::searchForSchool(
            $schoolId,
            ['student.family'],
            $search,
            ['title', 'month', 'challan_no'],
            500
        );
    }

    public function statsForSchool(int $schoolId): array
    {
        $row = $this->schoolQuery($schoolId)
            ->selectRaw('COALESCE(SUM(amount_due), 0) as total_due')
            ->selectRaw('COALESCE(SUM(amount_paid), 0) as total_paid')
            ->first();

        $total = (float) ($row->total_due ?? 0);
        $paid = (float) ($row->total_paid ?? 0);
        $remaining = max(0, $total - $paid);

        $totalPct = $total > 0 ? 100 : 0;
        $paidPct = $total > 0 ? (int) round(($paid / $total) * 100) : 0;
        $remainingPct = $total > 0 ? (int) round(($remaining / $total) * 100) : 0;

        return [
            'total' => (int) round($total),
            'paid' => (int) round($paid),
            'remaining' => (int) round($remaining),
            'total_pct' => $totalPct,
            'paid_pct' => $paidPct,
            'remaining_pct' => $remainingPct,
        ];
    }

    public function studentRowsForSchool(int $schoolId, ?string $search = null): Collection
    {
        $query = $this->schoolQuery($schoolId)
            ->select([
                'student_id',
                DB::raw('SUM(amount_due) as due'),
                DB::raw('SUM(amount_paid) as paid'),
                DB::raw('SUM(amount_due - amount_paid) as remaining'),
            ])
            ->groupBy('student_id')
            ->havingRaw('SUM(amount_due) > 0 OR SUM(amount_paid) > 0');

        $aggregates = $query->get()->keyBy('student_id');

        if ($aggregates->isEmpty()) {
            return collect();
        }

        $students = \App\Models\Student::query()
            ->where('school_id', $schoolId)
            ->whereIn('id', $aggregates->keys())
            ->with('family')
            ->get()
            ->keyBy('id');

        $rows = $aggregates->map(function ($row) use ($students) {
            $student = $students->get($row->student_id);
            if (! $student) {
                return null;
            }

            $classLabel = trim(($student->class ?? '').($student->section ? '-'.$student->section : ''));
            $remaining = max(0, (float) $row->remaining);

            return [
                'student_id' => (int) $student->id,
                'name' => $student->name,
                'family_id' => $student->family?->family_code ?? ('FAM-'.str_pad((string) ($student->family_id ?? $student->id), 4, '0', STR_PAD_LEFT)),
                'phone' => $student->family?->phone ?? '—',
                'class' => $classLabel ?: '—',
                'due' => (float) $row->due,
                'paid' => (float) $row->paid,
                'remaining' => $remaining,
                'challan' => $remaining > 0 ? 'pending' : 'paid',
            ];
        })->filter()->values();

        if ($search) {
            $term = mb_strtolower($search);
            $rows = $rows->filter(function (array $row) use ($term) {
                return str_contains(mb_strtolower($row['name']), $term)
                    || str_contains(mb_strtolower((string) $row['family_id']), $term)
                    || str_contains(mb_strtolower((string) $row['phone']), $term)
                    || str_contains(mb_strtolower((string) $row['class']), $term);
            })->values();
        }

        return $rows;
    }

    public function familyRowsForSchool(int $schoolId, ?string $search = null): array
    {
        $charges = $this->schoolQuery($schoolId)
            ->with(['family.students', 'student'])
            ->get();

        $grouped = $charges->groupBy(fn (FeeCharge $charge) => $charge->family_id ?? 'student_'.$charge->student_id);

        $rows = $grouped->map(function ($group) {
            $first = $group->first();
            $family = $first->family;
            $students = $family?->students ?? collect([$first->student])->filter();

            $collection = (float) $group->sum('amount_paid');
            $remaining = (float) $group->sum(fn (FeeCharge $c) => max(0, (float) $c->amount_due - (float) $c->amount_paid));

            $guardian = $family?->guardian_name ?? $first->student?->guardian_name ?? '—';
            $familyId = $family?->family_code ?? ('FAM-'.str_pad((string) ($family?->id ?? $first->student_id), 4, '0', STR_PAD_LEFT));

            $studentNames = $students->pluck('name')->filter()->unique();
            $studentsLabel = $studentNames->count() > 2
                ? ($studentNames->count().' students')
                : $studentNames->join(', ');

            return [
                'name' => $guardian,
                'family_id' => $familyId,
                'phone' => $family?->phone ?? '—',
                'cnic' => $family?->cnic ?? '—',
                'collection' => $collection,
                'remaining' => $remaining,
                'status' => $remaining <= 0 ? 'paid' : 'unpaid',
                'students' => $studentsLabel ?: '—',
                'created_by' => 'Admin',
            ];
        })->values();

        if ($search) {
            $term = mb_strtolower($search);
            $rows = $rows->filter(function (array $row) use ($term) {
                return str_contains(mb_strtolower($row['name']), $term)
                    || str_contains(mb_strtolower($row['family_id']), $term)
                    || str_contains(mb_strtolower($row['phone']), $term);
            })->values();
        }

        $all = $rows->count();
        $paid = $rows->where('status', 'paid')->count();
        $unpaid = $rows->where('status', 'unpaid')->count();

        return [
            'rows' => $rows,
            'counts' => [
                'all' => $all,
                'paid' => $paid,
                'unpaid' => $unpaid,
            ],
        ];
    }

    /**
     * Full fee invoice payload for one student (print / download).
     */
    public function invoiceForStudent(int $schoolId, int $studentId): ?array
    {
        $student = \App\Models\Student::query()
            ->where('school_id', $schoolId)
            ->with(['family', 'schoolClass:id,name', 'sectionModel:id,name', 'school:id,name,address,phone,email,currency'])
            ->find($studentId);

        if (! $student) {
            return null;
        }

        $charges = $this->schoolQuery($schoolId)
            ->where('student_id', $studentId)
            ->orderByDesc('due_date')
            ->orderByDesc('id')
            ->get();

        if ($charges->isEmpty()) {
            return null;
        }

        $due = (float) $charges->sum('amount_due');
        $paid = (float) $charges->sum('amount_paid');
        $remaining = max(0, $due - $paid);
        $classLabel = trim(
            ($student->schoolClass?->name ?? $student->class ?? '').
            ($student->sectionModel?->name ? '-'.$student->sectionModel->name : ($student->section ? '-'.$student->section : ''))
        );

        $challanNo = $charges->first(fn (FeeCharge $c) => filled($c->challan_no))?->challan_no
            ?: ('CH-'.str_pad((string) $student->id, 5, '0', STR_PAD_LEFT).'-'.now()->format('Ym'));

        return [
            'student' => [
                'id' => $student->id,
                'name' => $student->name,
                'roll_no' => $student->roll_no ?: '—',
                'class' => $classLabel ?: '—',
                'family_code' => $student->family?->family_code ?? '—',
                'guardian' => $student->family?->guardian_name ?? ($student->guardian_name ?? '—'),
                'phone' => $student->family?->phone ?? '—',
            ],
            'school' => [
                'name' => $student->school?->name ?? 'E-School',
                'address' => $student->school?->address ?? '',
                'phone' => $student->school?->phone ?? '',
                'email' => $student->school?->email ?? '',
            ],
            'challan_no' => $challanNo,
            'issued_at' => now(),
            'due' => $due,
            'paid' => $paid,
            'remaining' => $remaining,
            'status' => $remaining > 0 ? 'pending' : 'paid',
            'charges' => $charges->map(fn (FeeCharge $c) => [
                'title' => $c->title,
                'month' => $c->month,
                'due_date' => $c->due_date?->format('d M Y') ?? '—',
                'amount_due' => (float) $c->amount_due,
                'amount_paid' => (float) $c->amount_paid,
                'remaining' => max(0, (float) $c->amount_due - (float) $c->amount_paid),
                'status' => $c->status,
                'challan_no' => $c->challan_no,
            ])->values()->all(),
        ];
    }
}
