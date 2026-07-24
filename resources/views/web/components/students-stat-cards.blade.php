@php
    $cards = $cards ?? [];
    $class = $class ?? '';
    $columns = $columns ?? count($cards);
    $colsClass = in_array($columns, [3, 5], true) ? " students-stats--{$columns}" : '';
@endphp

<div class="students-stats{{ $colsClass }} {{ $class }}">
    @foreach ($cards as $stat)
        @php
            $tone = $stat['tone'] ?? 'blue';
            $tone = match ($tone) {
                'default', 'violet' => 'purple',
                default => $tone,
            };
            $value = $stat['value'] ?? 0;
            $useCounter = array_key_exists('counter', $stat) ? (bool) $stat['counter'] : is_numeric($value);
        @endphp
        <div class="students-stat students-stat--{{ $tone }} school-reveal" data-delay="{{ $loop->index * 80 }}">
            <span class="students-stat__blob" aria-hidden="true"></span>
            <span class="students-stat__icon"><i class="fa-solid {{ $stat['icon'] ?? 'fa-chart-line' }}"></i></span>
            <div class="students-stat__content">
                <span class="students-stat__label">{{ $stat['label'] }}</span>
                <span class="students-stat__value">
                    @if ($useCounter)
                        <span data-counter="{{ $value }}">0</span>
                    @else
                        {{ $value }}
                    @endif
                </span>
                @if (!empty($stat['sub']))
                    <span class="students-stat__sub">{{ $stat['sub'] }}</span>
                @endif
                @if (!empty($stat['badge']))
                    <span class="students-stat__badge">{{ $stat['badge'] }}</span>
                @endif
            </div>
        </div>
    @endforeach
</div>
