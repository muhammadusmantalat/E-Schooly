<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ __('teacher.id_card.my_digital_id') }}</title>
    <style>
        body { font-family: "Segoe UI", Tahoma, sans-serif; background: #e8edf3; margin: 0; color: #1a2332; }
        .toolbar { max-width: 420px; margin: 16px auto 0; text-align: right; }
        .toolbar button, .toolbar a { appearance: none; border: 1px solid #d7dee8; background: #1e5bb8; color: #fff; padding: 8px 14px; border-radius: 6px; text-decoration: none; cursor: pointer; }
        .card { max-width: 420px; margin: 16px auto 24px; background: #fff; border-radius: 16px; overflow: hidden; border: 1px solid #d7dee8; }
        .head { background: #1e5bb8; color: #fff; padding: 16px 18px; display: flex; justify-content: space-between; }
        .body { padding: 18px; display: grid; grid-template-columns: 88px 1fr; gap: 14px; align-items: center; }
        .photo { width: 88px; height: 88px; border-radius: 12px; background: #eef3fb; display: grid; place-items: center; font-size: 28px; color: #64748b; }
        .meta { font-size: 13px; color: #64748b; }
        .badge { display: inline-block; margin-top: 8px; padding: 3px 10px; border-radius: 999px; background: #e8f7ee; color: #15803d; font-size: 11px; font-weight: 700; }
        .foot { border-top: 1px solid #e2e8f0; padding: 12px 18px; display: flex; justify-content: space-between; font-size: 12px; color: #64748b; }
        .back .body { grid-template-columns: 1fr; }
        .row { display: flex; justify-content: space-between; gap: 12px; padding: 8px 0; border-bottom: 1px solid #eef2f7; font-size: 13px; }
        .row span { color: #64748b; }
        @media print { body { background: #fff; } .toolbar { display: none !important; } .card { border: 0; margin: 0 auto 18px; } }
    </style>
</head>
<body>
    <div class="toolbar">
        <button type="button" onclick="window.print()">{{ __('teacher.id_card.print') }}</button>
    </div>

    <div class="card">
        <div class="head">
            <div>
                <strong>{{ $card['school_name'] }}</strong>
                <div style="opacity:.85;font-size:12px">{{ __('teacher.id_card.empowering') }}</div>
            </div>
            <div style="text-align:right;font-size:12px">
                <div>ID CARD</div>
                <div>{{ $card['session'] }}</div>
            </div>
        </div>
        <div class="body">
            <div class="photo">👤</div>
            <div>
                <div style="font-size:20px;font-weight:700">{{ $card['name'] }}</div>
                <div class="meta">{{ $card['role'] }} · {{ $card['department'] }}</div>
                <div class="meta">{{ $card['employee_id'] }}</div>
                <span class="badge">{{ $card['status'] }}</span>
            </div>
        </div>
        <div class="foot">
            <span>{{ $card['address'] }}</span>
            <span>{{ __('teacher.id_card.scan_verify') }}</span>
        </div>
    </div>

    <div class="card back">
        <div class="head">
            <strong>{{ $card['school_name'] }} — {{ __('teacher.id_card.back') }}</strong>
        </div>
        <div class="body">
            <div class="row"><span>{{ __('teacher.id_card.blood_group') }}</span><strong>{{ $card['blood_group'] }}</strong></div>
            <div class="row"><span>{{ __('teacher.id_card.emergency_contact') }}</span><strong>{{ $card['emergency'] }}</strong></div>
            <div class="row"><span>{{ __('teacher.id_card.date_of_issue') }}</span><strong>{{ $card['issue_date'] }}</strong></div>
            <div class="row"><span>{{ __('teacher.id_card.valid_until') }}</span><strong>{{ $card['valid_until'] }}</strong></div>
            <div class="row"><span>Phone</span><strong>{{ $card['phone'] }}</strong></div>
        </div>
        <div class="foot">
            <span>{{ $card['address'] }}</span>
            <span>If found, return to school office.</span>
        </div>
    </div>

    @if (!empty($autoPrint))
        <script>window.addEventListener('load', function () { setTimeout(function () { window.print(); }, 250); });</script>
    @endif
</body>
</html>
