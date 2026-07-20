@php
    $name = $name ?? '';
    $label = $label ?? null;
    $type = $type ?? 'text';
    $icon = $icon ?? null;
    $placeholder = $placeholder ?? '';
    $value = $value ?? old($name);
    $required = $required ?? false;
    $class = $class ?? '';
    $id = $id ?? $name;
@endphp

<div class="mb-3 es-input-group {{ $class }}">
    @if ($label)
        <label for="{{ $id }}" class="form-label">{{ $label }}</label>
    @endif

    <div class="input-group">
        @if ($icon)
            <span class="input-group-text">
                <i class="fa-solid {{ $icon }}"></i>
            </span>
        @endif

        <input type="{{ $type }}"
               name="{{ $name }}"
               id="{{ $id }}"
               class="form-control @error($name) is-invalid @enderror"
               placeholder="{{ $placeholder }}"
               value="{{ $value }}"
               @if($required) required @endif>

        @error($name)
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
