<?php

namespace App\Repositories;

use App\Models\LedgerEntry;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class LedgerRepository extends SchoolScopedRepository
{
    public function __construct(LedgerEntry $model)
    {
        parent::__construct($model);
    }

    public function listForSchool(int $schoolId, ?string $search = null): Collection
    {
        $query = $this->schoolQuery($schoolId)
            ->with('creator')
            ->latest('entry_date')
            ->latest('id');

        if ($search) {
            $term = '%'.str_replace(['%', '_'], ['\\%', '\\_'], $search).'%';
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', $term)
                    ->orWhere('category', 'like', $term)
                    ->orWhere('note', 'like', $term);
            });
        }

        return $query->limit(500)->get();
    }

    public function summaryForSchool(int $schoolId, ?int $year = null): array
    {
        $year = $year ?: (int) now()->year;
        $base = $this->schoolQuery($schoolId)->whereYear('entry_date', $year);

        $income = (float) (clone $base)->where('type', 'income')->sum('amount');
        $expenses = (float) (clone $base)->where('type', 'expense')->sum('amount');
        $balance = $income - $expenses;

        $rangeStart = (clone $base)->min('entry_date');
        $rangeEnd = (clone $base)->max('entry_date');

        return [
            'balance' => $balance,
            'income' => $income,
            'expenses' => $expenses,
            'profit_total' => max(0, $balance),
            'year' => $year,
            'date_from' => $rangeStart ? Carbon::parse($rangeStart) : now()->startOfYear(),
            'date_to' => $rangeEnd ? Carbon::parse($rangeEnd) : now(),
        ];
    }

    /**
     * Monthly income/expense totals for a calendar year (Jan–Dec).
     *
     * @return array{year:int, labels: list<string>, income: list<float>, expense: list<float>, income_total: float, expense_total: float}
     */
    public function monthlySeriesForSchool(int $schoolId, ?int $year = null): array
    {
        $year = $year ?: (int) now()->year;

        $driver = DB::connection()->getDriverName();
        $monthExpr = $driver === 'sqlite'
            ? "CAST(strftime('%m', entry_date) AS INTEGER)"
            : 'MONTH(entry_date)';

        $rows = $this->schoolQuery($schoolId)
            ->whereYear('entry_date', $year)
            ->selectRaw("{$monthExpr} as month")
            ->selectRaw("SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END) as income_total")
            ->selectRaw("SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END) as expense_total")
            ->groupBy(DB::raw($monthExpr))
            ->orderBy(DB::raw($monthExpr))
            ->get()
            ->keyBy(fn ($row) => (int) $row->month);

        $income = [];
        $expense = [];
        $labels = [];

        for ($m = 1; $m <= 12; $m++) {
            $row = $rows->get($m);
            $income[] = (float) ($row->income_total ?? 0);
            $expense[] = (float) ($row->expense_total ?? 0);
            $labels[] = Carbon::create($year, $m, 1)->format('M');
        }

        return [
            'year' => $year,
            'labels' => $labels,
            'income' => $income,
            'expense' => $expense,
            'income_total' => array_sum($income),
            'expense_total' => array_sum($expense),
        ];
    }

    public function countsForSchool(int $schoolId): array
    {
        $all = $this->countForSchool($schoolId);
        $incoming = $this->countForSchool($schoolId, ['type' => 'income']);
        $outgoing = $this->countForSchool($schoolId, ['type' => 'expense']);

        return [
            'all' => $all,
            'incoming' => $incoming,
            'outgoing' => $outgoing,
        ];
    }

    /**
     * @return list<int>
     */
    public function availableYearsForSchool(int $schoolId): array
    {
        $driver = DB::connection()->getDriverName();
        $yearExpr = $driver === 'sqlite'
            ? "CAST(strftime('%Y', entry_date) AS INTEGER)"
            : 'YEAR(entry_date)';

        $years = $this->schoolQuery($schoolId)
            ->selectRaw("DISTINCT {$yearExpr} as year")
            ->orderByDesc(DB::raw($yearExpr))
            ->pluck('year')
            ->map(fn ($y) => (int) $y)
            ->filter()
            ->values()
            ->all();

        $current = (int) now()->year;
        if (! in_array($current, $years, true)) {
            array_unshift($years, $current);
        }

        return $years ?: [$current];
    }
}
