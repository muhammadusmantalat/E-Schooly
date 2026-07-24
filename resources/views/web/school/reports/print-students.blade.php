<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ __('school.reports.student_remaining') }}</title>
    <style>
        body { font-family: "Segoe UI", Tahoma, sans-serif; color: #1a2332; margin: 24px; }
        h1 { color: #1e5bb8; margin: 0 0 4px; font-size: 22px; }
        .muted { color: #5b6b7c; font-size: 13px; margin-bottom: 18px; }
        .summary { background: #f4f7fb; border: 1px solid #d7dee8; border-radius: 8px; padding: 14px 16px; margin-bottom: 18px; }
        .summary strong { font-size: 20px; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th, td { border: 1px solid #d7dee8; padding: 8px 10px; text-align: left; }
        th { background: #1e5bb8; color: #fff; }
        td.num { text-align: right; color: #b91c1c; font-weight: 600; }
        @media print { body { margin: 0; } }
    </style>
</head>
<body>
    <h1>{{ $schoolName }}</h1>
    @if (!empty($schoolAddress))<div class="muted">{{ $schoolAddress }}</div>@endif
    <div class="muted">{{ __('school.reports.student_remaining') }} · {{ ($generatedAt ?? now())->format('d M Y, h:i A') }}</div>
    <div class="summary">
        <strong>{{ number_format($total['amount'], 0) }} {{ $schoolCurrency ?? 'AFN' }}</strong>
        <div>{{ __('school.reports.total_student_remaining', ['count' => $total['count']]) }}</div>
    </div>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>{{ __('school.reports.student_no') }}</th>
                <th>{{ __('school.reports.family_no') }}</th>
                <th>{{ __('school.reports.student_name') }}</th>
                <th>{{ __('school.reports.family_name') }}</th>
                <th>{{ __('school.reports.phone') }}</th>
                <th>{{ __('school.reports.class_section') }}</th>
                <th>{{ __('school.reports.remaining_col') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $i => $row)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $row['student_no'] }}</td>
                    <td>{{ $row['family_no'] }}</td>
                    <td>{{ $row['student_name'] }}</td>
                    <td>{{ $row['family_name'] }}</td>
                    <td>{{ $row['phone'] }}</td>
                    <td>{{ $row['class_section'] }}</td>
                    <td class="num">{{ number_format($row['remaining'], 0) }} {{ $schoolCurrency ?? 'AFN' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <script>window.addEventListener('load', function () { setTimeout(function () { window.print(); }, 200); });</script>
</body>
</html>
