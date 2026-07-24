<?php

namespace App\Services\School;

use App\Models\LedgerEntry;
use App\Repositories\LedgerRepository;
use App\Support\SchoolContext;
use Illuminate\Support\Collection;

class LedgerService
{
    public function __construct(protected LedgerRepository $ledger)
    {
    }

    public function indexData(int $schoolId, ?string $search = null, ?int $year = null): array
    {
        $year = $year ?: (int) now()->year;
        $entries = $this->ledger->listForSchool($schoolId, $search);
        $summary = $this->ledger->summaryForSchool($schoolId, $year);
        $series = $this->ledger->monthlySeriesForSchool($schoolId, $year);

        $years = $this->ledger->availableYearsForSchool($schoolId);

        return [
            'summary' => $summary,
            'transactions' => $this->formatTransactions($entries),
            'counts' => $this->ledger->countsForSchool($schoolId),
            'chartYears' => $years,
            'charts' => [
                'year' => $series['year'],
                'labels' => $series['labels'],
                'expense' => [
                    'values' => $series['expense'],
                    'total' => $series['expense_total'],
                    'path' => $this->areaPath($series['expense']),
                    'line' => $this->linePath($series['expense']),
                    'points' => $this->chartPoints($series['expense']),
                    'y_ticks' => $this->axisTicks($series['expense']),
                ],
                'income' => [
                    'values' => $series['income'],
                    'total' => $series['income_total'],
                    'path' => $this->areaPath($series['income']),
                    'line' => $this->linePath($series['income']),
                    'points' => $this->chartPoints($series['income']),
                    'y_ticks' => $this->axisTicks($series['income']),
                ],
                'donut' => $this->donutStops(
                    (float) $summary['income'],
                    (float) $summary['expenses'],
                    (float) $summary['profit_total']
                ),
            ],
        ];
    }

    public function store(int $schoolId, array $data): LedgerEntry
    {
        $admin = SchoolContext::admin();
        $type = in_array($data['type'] ?? '', ['outgoing', 'expense'], true) ? 'expense' : 'income';

        return $this->ledger->create([
            'school_id' => $schoolId,
            'branch_id' => $admin?->branch_id,
            'type' => $type,
            'category' => $data['payment_type'] ?? 'cash',
            'title' => $data['reason'] ?? ($type === 'income' ? 'Income' : 'Expense'),
            'amount' => $data['amount'],
            'entry_date' => now()->toDateString(),
            'created_by' => $admin?->id,
            'note' => $data['note'] ?? null,
        ]);
    }

    public function find(int $schoolId, int $id): LedgerEntry
    {
        return $this->ledger->findOrFailForSchool($schoolId, $id, ['creator']);
    }

    public function update(int $schoolId, int $id, array $data): LedgerEntry
    {
        $entry = $this->find($schoolId, $id);
        $type = in_array($data['type'] ?? '', ['outgoing', 'expense'], true) ? 'expense' : 'income';

        $this->ledger->update($entry, [
            'type' => $type,
            'category' => $data['payment_type'] ?? $entry->category,
            'title' => $data['reason'] ?? $entry->title,
            'amount' => $data['amount'] ?? $entry->amount,
            'note' => $data['note'] ?? $entry->note,
        ]);

        return $entry->fresh(['creator']);
    }

    public function destroy(int $schoolId, int $id): void
    {
        $entry = $this->find($schoolId, $id);
        $this->ledger->delete($entry);
    }

    /**
     * Build a filled SVG area path for monthly values (viewBox 0 0 400 120).
     *
     * @param  list<float|int>  $values
     */
    public function areaPath(array $values, int $width = 400, int $height = 120): string
    {
        $count = count($values);
        if ($count === 0) {
            return "M0,{$height} L{$width},{$height} Z";
        }

        $max = max(max($values), 1.0);
        $padTop = 12;
        $padBottom = 8;
        $usable = $height - $padTop - $padBottom;
        $step = $count > 1 ? $width / ($count - 1) : $width;

        $points = [];
        foreach ($values as $i => $value) {
            $x = round($i * $step, 2);
            $y = round($padTop + $usable - (((float) $value / $max) * $usable), 2);
            $points[] = [$x, $y];
        }

        $d = 'M'.$points[0][0].','.$points[0][1];

        for ($i = 1; $i < count($points); $i++) {
            $prev = $points[$i - 1];
            $curr = $points[$i];
            $cx = round(($prev[0] + $curr[0]) / 2, 2);
            $d .= " C{$cx},{$prev[1]} {$cx},{$curr[1]} {$curr[0]},{$curr[1]}";
        }

        $lastX = $points[count($points) - 1][0];

        return $d." L{$lastX},{$height} L0,{$height} Z";
    }

    /**
     * Straight polyline path for dotted line charts (viewBox 0 0 400 120).
     *
     * @param  list<float|int>  $values
     */
    public function linePath(array $values, int $width = 400, int $height = 120): string
    {
        return collect($this->chartPoints($values, $width, $height))
            ->map(fn (array $p) => $p['x'].','.$p['y'])
            ->implode(' ');
    }

    /**
     * @param  list<float|int>  $values
     * @return list<array{x: float, y: float, value: float}>
     */
    public function chartPoints(array $values, int $width = 400, int $height = 120): array
    {
        $count = count($values);
        if ($count === 0) {
            return [];
        }

        $max = max(max($values), 1.0);
        $padTop = 14;
        $padBottom = 10;
        $usable = $height - $padTop - $padBottom;
        $step = $count > 1 ? $width / ($count - 1) : $width;

        $points = [];
        foreach ($values as $i => $value) {
            $points[] = [
                'x' => round($i * $step, 2),
                'y' => round($padTop + $usable - (((float) $value / $max) * $usable), 2),
                'value' => (float) $value,
            ];
        }

        return $points;
    }

    /**
     * Compact Y-axis labels from max → 0 (5 ticks).
     *
     * @param  list<float|int>  $values
     * @return list<string>
     */
    public function axisTicks(array $values): array
    {
        $max = max(array_map('floatval', $values) ?: [0]);
        if ($max <= 0) {
            return ['0', '0', '0', '0', '0'];
        }

        $ticks = [];
        for ($i = 4; $i >= 0; $i--) {
            $ticks[] = $this->formatCompactAmount(($max / 4) * $i);
        }

        return $ticks;
    }

    protected function formatCompactAmount(float $amount): string
    {
        $amount = max(0, $amount);
        if ($amount >= 1000000) {
            $v = $amount / 1000000;

            return rtrim(rtrim(number_format($v, $v >= 10 ? 0 : 1, '.', ''), '0'), '.').'M';
        }
        if ($amount >= 1000) {
            $v = $amount / 1000;

            return rtrim(rtrim(number_format($v, $v >= 100 ? 0 : 1, '.', ''), '0'), '.').'k';
        }

        return (string) (int) round($amount);
    }

    /**
     * Donut shares of income composition: Profit + Expense = Income (100%).
     * Tiny non-zero expense gets a minimum visible slice so it stays readable.
     *
     * @return array{style: string, profit_pct: float, expense_pct: float, income_pct: float, svg: array}
     */
    protected function donutStops(float $income, float $expenses, float $profit): array
    {
        $income = max(0, $income);
        $expenses = max(0, $expenses);
        $profit = max(0, $profit);

        if ($income <= 0 && $expenses <= 0) {
            return [
                'style' => 'background: conic-gradient(#E2E8F0 0 100%)',
                'profit_pct' => 0,
                'expense_pct' => 0,
                'income_pct' => 0,
                'svg' => $this->donutSvgPaths(100, 0, 0),
            ];
        }

        // Composition of income: profit + expense ≈ income (100%)
        $base = $income > 0 ? $income : ($expenses + $profit);

        // True percentages for legend (of income)
        $trueExpensePct = $base > 0 ? round(($expenses / $base) * 100, 1) : 0;
        $trueProfitPct = $base > 0 ? round(($profit / $base) * 100, 1) : 0;

        // Visual slices: keep tiny expense visible on the ring
        $visualExpense = $trueExpensePct;
        $visualProfit = $trueProfitPct;
        if ($expenses > 0 && $visualExpense < 2.5) {
            $visualExpense = 2.5;
            $visualProfit = max(0, 100 - $visualExpense);
        } else {
            $sum = $visualProfit + $visualExpense;
            if ($sum > 0) {
                $visualProfit = ($visualProfit / $sum) * 100;
                $visualExpense = ($visualExpense / $sum) * 100;
            }
        }

        return [
            'style' => sprintf(
                'background: conic-gradient(#16A34A 0 %.2f%%, #F59E0B %.2f%% %.2f%%, #3B82F6 %.2f%% 100%%)',
                $visualProfit,
                $visualProfit,
                $visualProfit + $visualExpense,
                $visualProfit + $visualExpense
            ),
            'profit_pct' => $trueProfitPct,
            'expense_pct' => $trueExpensePct,
            'income_pct' => 100.0,
            'svg' => $this->donutSvgPaths($visualProfit, $visualExpense, 0),
        ];
    }

    /**
     * SVG arc paths for a reliable donut (viewBox 0 0 120 120, ring r=46, stroke 18).
     *
     * @return array{profit: string, expense: string, income: string}
     */
    protected function donutSvgPaths(float $profitPct, float $expensePct, float $incomePct): array
    {
        $segments = [
            'profit' => max(0, $profitPct),
            'expense' => max(0, $expensePct),
            'income' => max(0, $incomePct),
        ];

        $paths = ['profit' => '', 'expense' => '', 'income' => ''];
        $offset = -90; // start at top

        foreach ($segments as $key => $pct) {
            if ($pct <= 0) {
                continue;
            }
            $paths[$key] = $this->donutArc(60, 60, 46, $offset, $pct * 3.6);
            $offset += $pct * 3.6;
        }

        return $paths;
    }

    protected function donutArc(float $cx, float $cy, float $r, float $startDeg, float $sweepDeg): string
    {
        if ($sweepDeg >= 359.9) {
            // Full circle as two semicircles
            $mid = $startDeg + 180;
            return $this->donutArc($cx, $cy, $r, $startDeg, 180).' '.$this->donutArc($cx, $cy, $r, $mid, 180);
        }

        $start = deg2rad($startDeg);
        $end = deg2rad($startDeg + $sweepDeg);
        $x1 = $cx + $r * cos($start);
        $y1 = $cy + $r * sin($start);
        $x2 = $cx + $r * cos($end);
        $y2 = $cy + $r * sin($end);
        $large = $sweepDeg > 180 ? 1 : 0;

        return sprintf(
            'M %.3f %.3f A %.3f %.3f 0 %d 1 %.3f %.3f',
            $x1,
            $y1,
            $r,
            $r,
            $large,
            $x2,
            $y2
        );
    }

    protected function formatTransactions(Collection $entries): array
    {
        return $entries->map(function (LedgerEntry $entry) {
            $viewType = $entry->type === 'income' ? 'incoming' : 'outgoing';

            return [
                'id' => $entry->id,
                'date' => $entry->entry_date?->format('d M Y h:i A') ?? $entry->created_at?->format('d M Y h:i A'),
                'amount' => (float) $entry->amount,
                'created_by' => $entry->creator?->name ?? 'eSchool',
                'payment_type' => ucfirst($entry->category ?: 'cash'),
                'payment_type_raw' => $entry->category ?: 'cash',
                'type' => $viewType,
                'type_raw' => $entry->type,
                'reason' => $entry->title,
                'document' => $entry->reference ?: __('school.staff.no_document'),
                'note' => $entry->note ?? '',
            ];
        })->all();
    }
}
