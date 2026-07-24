<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('school.exams.report.title') }}</title>
    <style>
        :root {
            --ink: #1a2332;
            --muted: #5b6b7c;
            --line: #d7dee8;
            --accent: #1e5bb8;
            --soft: #f4f7fb;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            color: var(--ink);
            background: #e8edf3;
            line-height: 1.45;
        }
        .toolbar {
            max-width: 900px;
            margin: 16px auto 0;
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }
        .toolbar button, .toolbar a {
            appearance: none;
            border: 1px solid var(--line);
            background: #fff;
            color: var(--ink);
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            cursor: pointer;
        }
        .toolbar .primary {
            background: var(--accent);
            border-color: var(--accent);
            color: #fff;
        }
        .sheet {
            max-width: 900px;
            margin: 16px auto 32px;
            background: #fff;
            border: 1px solid var(--line);
            padding: 32px 36px;
        }
        .head {
            display: flex;
            justify-content: space-between;
            gap: 24px;
            border-bottom: 2px solid var(--accent);
            padding-bottom: 16px;
            margin-bottom: 22px;
        }
        .brand h1 {
            margin: 0 0 6px;
            font-size: 22px;
            color: var(--accent);
        }
        .brand p, .meta p { margin: 0; color: var(--muted); font-size: 13px; }
        .meta { text-align: right; }
        .meta strong { display: block; font-size: 15px; margin-bottom: 4px; }
        .filters {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 20px;
        }
        .box {
            background: var(--soft);
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 12px 14px;
            font-size: 14px;
        }
        .box span { display: block; color: var(--muted); font-size: 12px; margin-bottom: 4px; }
        .summary {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 22px;
        }
        .summary__item {
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 14px;
            text-align: center;
        }
        .summary__value { font-size: 22px; font-weight: 700; }
        .summary__label { color: var(--muted); font-size: 12px; margin-top: 4px; }
        .pass { color: #15803d; }
        .fail { color: #b91c1c; }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        th, td {
            border: 1px solid var(--line);
            padding: 10px 12px;
            text-align: left;
        }
        th {
            background: var(--accent);
            color: #fff;
        }
        .empty {
            text-align: center;
            color: var(--muted);
            padding: 24px;
        }
        @media print {
            body { background: #fff; }
            .toolbar { display: none !important; }
            .sheet { margin: 0; border: 0; max-width: none; padding: 0; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <button type="button" class="primary" onclick="window.print()">{{ __('school.exams.report.print') }}</button>
        <a href="{{ $backUrl ?? route('school.exams.report.index', array_filter([
            'student_id' => $filters['student_id'] ?? null,
            'exam_id' => $filters['exam_id'] ?? null,
        ])) }}">{{ __('school.exams.menu.report') }}</a>
    </div>

    <div class="sheet">
        <div class="head">
            <div class="brand">
                <h1>{{ $schoolName }}</h1>
                @if (! empty($schoolAddress))
                    <p>{{ $schoolAddress }}</p>
                @endif
            </div>
            <div class="meta">
                <strong>{{ __('school.exams.report.title') }}</strong>
                <p>{{ now()->format('d M Y, h:i A') }}</p>
            </div>
        </div>

        <div class="filters">
            <div class="box">
                <span>{{ __('school.exams.report.select_student') }}</span>
                <strong>{{ $selectedStudent['label'] ?? __('school.exams.report.all_students') }}</strong>
            </div>
            <div class="box">
                <span>{{ __('school.exams.common.exam_name') }}</span>
                <strong>{{ $selectedExam['name'] ?? __('school.exams.report.all_exams') }}</strong>
            </div>
        </div>

        <div class="summary">
            <div class="summary__item">
                <div class="summary__value">{{ $summary['percentage'] ?? '—' }}</div>
                <div class="summary__label">{{ __('school.exams.common.percentage') }}</div>
            </div>
            <div class="summary__item">
                <div class="summary__value">{{ $summary['grade'] ?? '—' }}</div>
                <div class="summary__label">{{ __('school.exams.common.grade') }}</div>
            </div>
            <div class="summary__item">
                <div class="summary__value {{ ($summary['is_pass'] ?? false) ? 'pass' : ((($summary['result'] ?? '—') === '—') ? '' : 'fail') }}">
                    {{ $summary['result'] ?? '—' }}
                </div>
                <div class="summary__label">{{ __('school.exams.report.overall') }}</div>
            </div>
        </div>

        <h3 style="margin: 0 0 12px; font-size: 15px;">{{ __('school.exams.report.subject_wise') }}</h3>
        <table>
            <thead>
                <tr>
                    <th>{{ __('school.exams.common.subject') }}</th>
                    <th>{{ __('school.exams.common.obtained') }}</th>
                    <th>{{ __('school.exams.common.total') }}</th>
                    <th>{{ __('school.exams.common.percentage') }}</th>
                    <th>{{ __('school.exams.common.grade') }}</th>
                    <th>{{ __('school.exams.common.status') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($subjects as $row)
                    @php $status = $row['status'] ?? 'pass'; @endphp
                    <tr>
                        <td>{{ $row['subject'] }}</td>
                        <td>{{ $row['obtained'] }}</td>
                        <td>{{ $row['total'] }}</td>
                        <td>{{ $row['percentage'] }}</td>
                        <td>{{ $row['grade'] }}</td>
                        <td class="{{ $status === 'fail' ? 'fail' : 'pass' }}">
                            {{ $status === 'fail' ? __('school.exams.report.fail') : __('school.exams.status.pass') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty">{{ __('school.exams.report.no_results') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if (! empty($autoPrint))
        <script>
            window.addEventListener('load', function () {
                setTimeout(function () { window.print(); }, 250);
            });
        </script>
    @endif
</body>
</html>
