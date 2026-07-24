<?php

namespace App\Services\School;

use App\Models\FeeCharge;
use App\Repositories\FeeRepository;

class FeeService
{
    public function __construct(protected FeeRepository $fees)
    {
    }

    public function indexData(int $schoolId, ?string $search = null): array
    {
        $fees = $this->fees->studentRowsForSchool($schoolId, $search);
        $classes = $fees->pluck('class')->filter()->unique()->sort()->values();

        return [
            'stats' => $this->fees->statsForSchool($schoolId),
            'fees' => $fees,
            'classes' => $classes->isNotEmpty() ? $classes : collect(),
        ];
    }

    public function familiesData(int $schoolId, ?string $search = null): array
    {
        $result = $this->fees->familyRowsForSchool($schoolId, $search);

        return [
            'counts' => $result['counts'],
            'month' => now()->format('F'),
            'families' => $result['rows'],
        ];
    }

    public function storeCharge(int $schoolId, array $data): FeeCharge
    {
        return $this->fees->create([
            'school_id' => $schoolId,
            'student_id' => $data['student_id'],
            'family_id' => $data['family_id'] ?? null,
            'title' => $data['title'],
            'month' => $data['month'] ?? now()->format('F Y'),
            'amount_due' => $data['amount_due'],
            'amount_paid' => $data['amount_paid'] ?? 0,
            'due_date' => $data['due_date'] ?? null,
            'status' => $data['status'] ?? 'pending',
            'challan_no' => $data['challan_no'] ?? null,
        ]);
    }

    public function invoiceData(int $schoolId, int $studentId): ?array
    {
        return $this->fees->invoiceForStudent($schoolId, $studentId);
    }
}
