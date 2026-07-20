@php
    $title = $title ?? null;
    $subtitle = $subtitle ?? null;
    $class = $class ?? '';
@endphp

<div class="card es-card {{ $class }}">
    @if ($title || $subtitle)
        <div class="card-header bg-transparent border-0 pb-0">
            @if ($title)
                <h5 class="card-title mb-1">{{ $title }}</h5>
            @endif
            @if ($subtitle)
                <p class="card-subtitle text-muted small mb-0">{{ $subtitle }}</p>
            @endif
        </div>
    @endif

    <div class="card-body">
        {{ $slot ?? '' }}
    </div>
</div>
