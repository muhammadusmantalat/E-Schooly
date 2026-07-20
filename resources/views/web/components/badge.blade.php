@php
    $type = $type ?? 'info';
    $text = $text ?? '';

    $typeClasses = [
        'success' => 'bg-success-subtle text-success-emphasis',
        'warning' => 'bg-warning-subtle text-warning-emphasis',
        'danger' => 'bg-danger-subtle text-danger-emphasis',
        'info' => 'bg-info-subtle text-info-emphasis',
    ];

    $badgeClass = 'badge rounded-pill ' . ($typeClasses[$type] ?? $typeClasses['info']);
@endphp

<span class="{{ $badgeClass }}">{{ $text }}</span>
