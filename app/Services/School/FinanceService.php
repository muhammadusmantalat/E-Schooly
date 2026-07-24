<?php

namespace App\Services\School;

use App\Models\FeeCharge;
use App\Models\FeePayment;

class FinanceService
{
    public function indexData(int $schoolId): array
    {
        $feeStats = FeeCharge::query()
            ->where('school_id', $schoolId)
            ->selectRaw('COALESCE(SUM(amount_due - amount_paid), 0) as remaining')
            ->selectRaw('COALESCE(SUM(amount_paid), 0) as collected')
            ->first();

        $remaining = (float) ($feeStats->remaining ?? 0);
        $collected = (float) ($feeStats->collected ?? 0);

        $finePending = FeeCharge::query()
            ->where('school_id', $schoolId)
            ->where('status', 'overdue')
            ->count();

        $months = $this->monthlyAggregates($schoolId);

        $sessions = \App\Models\AcademicSession::query()
            ->where('school_id', $schoolId)
            ->orderByDesc('is_active')
            ->orderByDesc('start_date')
            ->get(['id', 'title', 'is_active']);

        return [
            'stats' => [
                'remaining' => (int) round($remaining),
                'collected' => (int) round($collected),
                'fine_pending' => $finePending >= 1000 ? '1k' : $finePending,
            ],
            'months' => $months,
            'sessions' => $sessions,
        ];
    }

    public function reportOverviewData(int $schoolId): array
    {
        $feeStats = FeeCharge::query()
            ->where('school_id', $schoolId)
            ->selectRaw('COALESCE(SUM(amount_due - amount_paid), 0) as remaining')
            ->selectRaw('COALESCE(SUM(amount_paid), 0) as collected')
            ->first();

        $remaining = (float) ($feeStats->remaining ?? 0);
        $collected = (float) ($feeStats->collected ?? 0);

        $collectedLabel = $collected >= 1000
            ? number_format($collected / 1000, 1).'k'
            : (string) (int) round($collected);

        $months = $this->monthlyAggregates($schoolId);

        return [
            'stats' => [
                'remaining' => (int) round($remaining),
                'collected' => $collectedLabel,
                'fine_pending' => FeeCharge::query()
                    ->where('school_id', $schoolId)
                    ->where('status', 'overdue')
                    ->count(),
            ],
            'months' => $months,
        ];
    }

    protected function monthlyAggregates(int $schoolId): array
    {
        $feeByMonth = FeeCharge::query()
            ->where('school_id', $schoolId)
            ->whereNotNull('month')
            ->select('month')
            ->selectRaw('SUM(amount_paid) as paid')
            ->selectRaw('SUM(amount_due - amount_paid) as remaining')
            ->groupBy('month')
            ->orderByDesc('month')
            ->limit(12)
            ->get();

        if ($feeByMonth->isEmpty()) {
            $payments = FeePayment::query()
                ->whereHas('feeCharge', fn ($q) => $q->where('school_id', $schoolId))
                ->get(['amount', 'paid_at']);

            return $payments
                ->groupBy(fn (FeePayment $payment) => $payment->paid_at?->format('Y-m') ?? now()->format('Y-m'))
                ->sortKeysDesc()
                ->take(12)
                ->map(function ($group, $ym) {
                    $paid = (float) $group->sum('amount');
                    $monthName = \Carbon\Carbon::createFromFormat('Y-m', $ym)->format('F');

                    return [
                        'month' => $monthName,
                        'status' => 100,
                        'paid' => (int) round($paid),
                        'remaining' => 0,
                    ];
                })
                ->values()
                ->all();
        }

        return $feeByMonth->map(function ($row) {
            $paid = (float) $row->paid;
            $remaining = max(0, (float) $row->remaining);
            $due = $paid + $remaining;
            $status = $due > 0 ? (int) round(($paid / $due) * 100) : 100;

            $rawMonth = (string) $row->month;
            $monthLabel = $rawMonth;
            try {
                if (preg_match('/^\d{4}-\d{2}$/', $rawMonth)) {
                    $monthLabel = \Carbon\Carbon::createFromFormat('Y-m', $rawMonth)->format('F Y');
                }
            } catch (\Throwable) {
                $monthLabel = explode(' ', $rawMonth)[0] ?? $rawMonth;
            }

            return [
                'month' => $monthLabel,
                'status' => min(100, max(0, $status)),
                'paid' => (int) round($paid),
                'remaining' => (int) round($remaining),
            ];
        })->all();
    }
}
