@php
    $code = strtolower($code ?? 'af');
    $class = $class ?? '';
@endphp

<span class="fi fi-{{ $code }} es-flag {{ $class }}" aria-hidden="true"></span>
