@extends('web.layouts.public')

@section('title', $page?->title ?? $fallbackTitle)

@section('content')
    <section class="landing-hero landing-hero--compact py-5">
        <div class="container">
            <div class="text-center mb-4">
                <h1 class="landing-section-title">{{ $page?->title ?? $fallbackTitle }}</h1>
            </div>
            <div class="students-panel card card--flat p-4 p-md-5 mx-auto" style="max-width:900px">
                @if ($page && $page->is_published && filled($page->content))
                    <div class="public-page-content">
                        {!! $page->content !!}
                    </div>
                @else
                    <p class="text-muted mb-0">{{ __('public.pages.empty') }}</p>
                @endif
            </div>
        </div>
    </section>
@endsection
