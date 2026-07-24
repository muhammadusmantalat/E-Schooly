@php
    $breadcrumb = $breadcrumb ?? [];
    $pageTitle = $pageTitle ?? '';
@endphp

@if (!empty($pageTitle) || count($breadcrumb))
    <div class="admin-page-head school-reveal">
        @if (count($breadcrumb))
            @include('web.components.breadcrumb', ['items' => $breadcrumb])
        @endif
        @if ($pageTitle)
            <h1 class="admin-page-head__title mb-0">{{ $pageTitle }}</h1>
        @endif
    </div>
@endif
