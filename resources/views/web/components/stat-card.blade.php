@php
    $icon = $icon ?? 'fa-chart-line';
    $color = $color ?? 'primary';
    $value = $value ?? '0';
    $label = $label ?? '';
    $subtext = $subtext ?? null;
    $class = $class ?? '';
@endphp

<div class="card stat-card border-0 shadow-sm {{ $class }}">
    <div class="card-body d-flex align-items-start gap-3">
        <div class="stat-card-icon bg-{{ $color }}-subtle text-{{ $color }} rounded d-flex align-items-center justify-content-center flex-shrink-0">
            <i class="fa-solid {{ $icon }}"></i>
        </div>

        <div class="stat-card-content min-w-0">
            <div class="stat-card-value h4 mb-1 fw-bold">{{ $value }}</div>
            <div class="stat-card-label text-muted small">{{ $label }}</div>
            @if ($subtext)
                <div class="stat-card-subtext text-muted small mt-1">{{ $subtext }}</div>
            @endif
        </div>
    </div>
</div>
