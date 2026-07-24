@php
    $items = $items ?? [];
@endphp

@if (count($items))
    <nav aria-label="{{ $items[array_key_last($items)]['label'] ?? __('school.dashboard.title') }}">
        <ol class="breadcrumb mb-0">
            @foreach ($items as $index => $item)
                @if ($loop->last || empty($item['url']))
                    <li class="breadcrumb-item active" aria-current="page">{{ $item['label'] }}</li>
                @else
                    <li class="breadcrumb-item">
                        <a href="{{ $item['url'] }}" class="text-decoration-none">{{ $item['label'] }}</a>
                    </li>
                @endif
            @endforeach
        </ol>
    </nav>
@endif
