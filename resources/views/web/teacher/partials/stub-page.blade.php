@extends('web.layouts.teacher')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ @filemtime(public_path('web/css/admin-students.css')) ?: time() }}" rel="stylesheet">
    <link href="{{ asset('web/css/teacher-modules.css') }}?v={{ @filemtime(public_path('web/css/teacher-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="teacher-module-page school-module-page students-page">
        <div class="students-panel card card--flat school-reveal">
            <div class="card__body text-center py-5 px-4">
                <div class="students-stat students-stat--blue d-inline-flex flex-column align-items-center mb-4" style="width:auto;padding:1.25rem 1.5rem;border-radius:1rem;">
                    <span class="students-stat__icon"><i class="fa-solid fa-layer-group"></i></span>
                </div>
                <h3 class="students-panel__title mb-2">{{ $pageTitle }}</h3>
                <p class="mb-1 fw-semibold">{{ __('teacher.stub.coming_soon') }}</p>
                <p class="text-muted small mb-0">{{ __('teacher.stub.description') }}</p>
            </div>
        </div>
    </div>
@endsection
