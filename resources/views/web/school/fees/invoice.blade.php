<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('school.fees.invoice') }} — {{ $invoice['student']['name'] }}</title>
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
        .sheet {
            max-width: 820px;
            margin: 24px auto;
            background: #fff;
            border: 1px solid var(--line);
            padding: 32px 36px;
        }
        .toolbar {
            max-width: 820px;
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
        .head {
            display: flex;
            justify-content: space-between;
            gap: 24px;
            border-bottom: 2px solid var(--accent);
            padding-bottom: 18px;
            margin-bottom: 22px;
        }
        .brand h1 {
            margin: 0 0 6px;
            font-size: 22px;
            color: var(--accent);
        }
        .brand p, .meta p {
            margin: 0;
            color: var(--muted);
            font-size: 13px;
        }
        .meta {
            text-align: right;
        }
        .meta strong {
            display: block;
            font-size: 15px;
            margin-bottom: 4px;
        }
        .badge {
            display: inline-block;
            margin-top: 8px;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .03em;
        }
        .badge--pending { background: #fff4e5; color: #b86b00; border: 1px solid #f0c27a; }
        .badge--paid { background: #e8f7ee; color: #1b7a45; border: 1px solid #9fd4b3; }
        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 22px;
        }
        .box {
            background: var(--soft);
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 14px 16px;
        }
        .box h2 {
            margin: 0 0 10px;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: var(--muted);
        }
        .box dl {
            margin: 0;
            display: grid;
            grid-template-columns: 110px 1fr;
            gap: 6px 10px;
            font-size: 14px;
        }
        .box dt { color: var(--muted); }
        .box dd { margin: 0; font-weight: 600; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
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
            font-weight: 600;
        }
        td.num, th.num { text-align: right; }
        tfoot td {
            font-weight: 700;
            background: var(--soft);
        }
        .note {
            font-size: 12px;
            color: var(--muted);
            margin-top: 18px;
        }
        .signs {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-top: 48px;
        }
        .signs .line {
            border-top: 1px solid var(--ink);
            padding-top: 8px;
            font-size: 13px;
            color: var(--muted);
            text-align: center;
        }
        @media print {
            body { background: #fff; }
            .toolbar { display: none !important; }
            .sheet {
                margin: 0;
                border: 0;
                max-width: none;
                padding: 0;
            }
        }
    </style>
</head>
<body>
    @if (($mode ?? 'print') === 'print')
        <div class="toolbar">
            <button type="button" class="primary" onclick="window.print()">{{ __('school.fees.print') }}</button>
            <a href="{{ route('school.fees.index') }}">{{ __('school.menu.fees') }}</a>
        </div>
    @endif

    <div class="sheet">
        <div class="head">
            <div class="brand">
                <h1>{{ $invoice['school']['name'] }}</h1>
                @if (! empty($invoice['school']['address']))
                    <p>{{ $invoice['school']['address'] }}</p>
                @endif
                @if (! empty($invoice['school']['phone']) || ! empty($invoice['school']['email']))
                    <p>
                        {{ $invoice['school']['phone'] }}
                        @if (! empty($invoice['school']['phone']) && ! empty($invoice['school']['email'])) · @endif
                        {{ $invoice['school']['email'] }}
                    </p>
                @endif
            </div>
            <div class="meta">
                <strong>{{ __('school.fees.invoice') }} / {{ __('school.fees.challan') }}</strong>
                <p>{{ $invoice['challan_no'] }}</p>
                <p>{{ $invoice['issued_at']->format('d M Y, h:i A') }}</p>
                <span class="badge badge--{{ $invoice['status'] === 'paid' ? 'paid' : 'pending' }}">
                    {{ $invoice['status'] === 'paid' ? __('school.fees.paid') : __('school.fees.pending') }}
                </span>
            </div>
        </div>

        <div class="grid">
            <div class="box">
                <h2>{{ __('school.reports.student_name') }}</h2>
                <dl>
                    <dt>{{ __('school.table.name') }}</dt>
                    <dd>{{ $invoice['student']['name'] }}</dd>
                    <dt>{{ __('school.reports.student_no') }}</dt>
                    <dd>{{ $invoice['student']['roll_no'] }}</dd>
                    <dt>{{ __('school.table.class') }}</dt>
                    <dd>{{ $invoice['student']['class'] }}</dd>
                </dl>
            </div>
            <div class="box">
                <h2>{{ __('school.fees.family_name') }}</h2>
                <dl>
                    <dt>{{ __('school.reports.family_id') }}</dt>
                    <dd>{{ $invoice['student']['family_code'] }}</dd>
                    <dt>{{ __('school.fees.family_name') }}</dt>
                    <dd>{{ $invoice['student']['guardian'] }}</dd>
                    <dt>{{ __('school.table.phone') }}</dt>
                    <dd>{{ $invoice['student']['phone'] }}</dd>
                </dl>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ __('school.fees.invoice') }}</th>
                    <th>{{ __('school.reports.period') }}</th>
                    <th>{{ __('school.fees.due_date') }}</th>
                    <th class="num">{{ __('school.fees.due') }}</th>
                    <th class="num">{{ __('school.fees.paid') }}</th>
                    <th class="num">{{ __('school.fees.remaining') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($invoice['charges'] as $i => $charge)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $charge['title'] }}</td>
                        <td>{{ $charge['month'] ?: '—' }}</td>
                        <td>{{ $charge['due_date'] }}</td>
                        <td class="num">{{ number_format($charge['amount_due'], 0) }} {{ $schoolCurrency }}</td>
                        <td class="num">{{ number_format($charge['amount_paid'], 0) }} {{ $schoolCurrency }}</td>
                        <td class="num">{{ number_format($charge['remaining'], 0) }} {{ $schoolCurrency }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4">{{ __('school.fees.total_amount') }}</td>
                    <td class="num">{{ number_format($invoice['due'], 0) }} {{ $schoolCurrency }}</td>
                    <td class="num">{{ number_format($invoice['paid'], 0) }} {{ $schoolCurrency }}</td>
                    <td class="num">{{ number_format($invoice['remaining'], 0) }} {{ $schoolCurrency }}</td>
                </tr>
            </tfoot>
        </table>

        <p class="note">
            This fee challan / invoice was generated from the school fees module.
            Please keep a copy for your records.
        </p>

        <div class="signs">
            <div class="line">Parent / Guardian</div>
            <div class="line">Accounts Office</div>
        </div>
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
