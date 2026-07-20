@php
    $class = $class ?? 'table-hover';
    $responsive = $responsive ?? true;
@endphp

@if ($responsive)
    <div class="table-responsive">
@endif

<table class="table {{ $class }}">
    {!! $thead ?? '' !!}
    {!! $tbody ?? '' !!}
</table>

@if ($responsive)
    </div>
@endif
