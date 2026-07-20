@php
    $variant = $variant ?? 'primary';
    $type = $type ?? 'button';
    $icon = $icon ?? null;
    $href = $href ?? null;
    $text = $text ?? ($slot ?? '');
    $class = $class ?? '';
    $disabled = $disabled ?? false;
    $attrs = $attrs ?? [];

    $variantClasses = [
        'primary' => 'btn-primary',
        'secondary' => 'btn-secondary',
        'outline' => 'btn-outline-light',
        'navy' => 'btn-navy',
    ];

    $btnClass = 'btn ' . ($variantClasses[$variant] ?? $variantClasses['primary']) . ' ' . $class;

    if ($href && str_starts_with($href, '#')) {
        $attrs['data-bs-toggle'] = $attrs['data-bs-toggle'] ?? 'modal';
        $attrs['data-bs-target'] = $attrs['data-bs-target'] ?? $href;
        $href = null;
    }

    $attrString = collect($attrs)->map(fn ($v, $k) => $k . '="' . e($v) . '"')->join(' ');
@endphp

@if ($href)
    <a href="{{ $href }}" class="{{ $btnClass }} {{ $disabled ? 'disabled' : '' }}" {!! $attrString !!}>
        @if ($icon)
            <i class="fa-solid {{ $icon }} me-2"></i>
        @endif
        {{ $text }}
    </a>
@else
    <button type="{{ $type }}" class="{{ $btnClass }}" @disabled($disabled) {!! $attrString !!}>
        @if ($icon)
            <i class="fa-solid {{ $icon }} me-2"></i>
        @endif
        {{ $text }}
    </button>
@endif
