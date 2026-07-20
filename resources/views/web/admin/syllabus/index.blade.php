@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-tools-modules.css') }}?v={{ @filemtime(public_path('web/css/admin-tools-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="tools-module-page admin-module-page">
        <div class="tools-module-page__top admin-reveal">
            @include('web.components.button', ['href' => '#', 'text' => __('admin.syllabus.export'), 'icon' => 'fa-download', 'variant' => 'outline'])
            @include('web.components.button', ['href' => '#', 'text' => __('admin.syllabus.create'), 'icon' => 'fa-plus', 'variant' => 'navy'])
        </div>

        <div class="tools-stats admin-reveal">
            <div class="tools-stat"><span class="tools-stat__icon tools-stat__icon--blue"><i class="fa-solid fa-book"></i></span><div><span class="tools-stat__value">{{ $stats['total'] }}</span><span class="tools-stat__label">{{ __('admin.syllabus.total') }}</span><span class="tools-stat__sub">{{ __('admin.syllabus.across_grades') }}</span></div></div>
            <div class="tools-stat"><span class="tools-stat__icon tools-stat__icon--green"><i class="fa-solid fa-circle-check"></i></span><div><span class="tools-stat__value">{{ $stats['published'] }}</span><span class="tools-stat__label">{{ __('admin.syllabus.published') }}</span><span class="tools-stat__badge tools-stat__badge--green">{{ __('admin.syllabus.complete_pct', ['pct' => $stats['pct']]) }}</span></div></div>
            <div class="tools-stat"><span class="tools-stat__icon tools-stat__icon--amber"><i class="fa-solid fa-pen"></i></span><div><span class="tools-stat__value">{{ $stats['draft'] }}</span><span class="tools-stat__label">{{ __('admin.syllabus.in_draft') }}</span><span class="tools-stat__sub">{{ __('admin.syllabus.awaiting_review') }}</span></div></div>
            <div class="tools-stat"><span class="tools-stat__icon tools-stat__icon--orange"><i class="fa-solid fa-bell"></i></span><div><span class="tools-stat__value">{{ $stats['needs_update'] }}</span><span class="tools-stat__label">{{ __('admin.syllabus.needs_update') }}</span><span class="tools-stat__sub">{{ __('admin.syllabus.out_of_date') }}</span></div></div>
        </div>

        <div class="syllabus-layout admin-reveal" data-delay="80">
            <div>
                <div class="syllabus-form-card">
                    <div class="syllabus-form-card__head">
                        <div>
                            <h3 class="mb-1">{{ __('admin.syllabus.create_new') }}</h3>
                            <p class="text-muted small mb-0">{{ __('admin.syllabus.create_sub') }}</p>
                        </div>
                        <span class="syllabus-year-badge">{{ __('admin.syllabus.academic_year') }}</span>
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6"><label class="form-label">{{ __('admin.syllabus.class_grade') }}</label><select class="form-select"><option>Select class</option><option>10</option></select></div>
                        <div class="col-md-6"><label class="form-label">{{ __('admin.syllabus.section') }}</label><select class="form-select"><option>All Sections</option><option>A</option></select></div>
                        <div class="col-md-6"><label class="form-label">{{ __('admin.syllabus.subject') }}</label><select class="form-select"><option>Mathematics</option></select></div>
                        <div class="col-md-6"><label class="form-label">{{ __('admin.syllabus.assigned_teacher') }}</label><select class="form-select"><option>Mr. Imran Khan</option></select></div>
                        <div class="col-md-6"><label class="form-label">{{ __('admin.syllabus.start_date') }}</label><input type="date" class="form-control" value="2024-08-15"></div>
                        <div class="col-md-6"><label class="form-label">{{ __('admin.syllabus.end_date') }}</label><input type="date" class="form-control" value="2025-05-30"></div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="h6 mb-0">{{ __('admin.syllabus.units') }}</h4>
                        <button type="button" class="btn btn-link btn-sm" id="addSyllabusUnit">+ {{ __('admin.syllabus.add_unit') }}</button>
                    </div>
                    <div id="syllabusUnitsList">
                        @foreach ($units as $unit)
                            <div class="syllabus-unit">
                                <span class="syllabus-unit__no">{{ $unit['no'] }}</span>
                                <div class="syllabus-unit__body">
                                    <div class="syllabus-unit__name">{{ $unit['name'] }}</div>
                                    <div class="syllabus-unit__meta">{{ $unit['meta'] }}</div>
                                </div>
                                <span class="syllabus-unit__status syllabus-unit__status--{{ $unit['status'] === 'completed' ? 'completed' : ($unit['status'] === 'progress' ? 'progress' : 'scheduled') }}">
                                    {{ $unit['status'] === 'completed' ? __('admin.syllabus.status_completed') : ($unit['status'] === 'progress' ? __('admin.syllabus.status_progress') : __('admin.syllabus.status_scheduled')) }}
                                </span>
                                <i class="fa-solid fa-grip-vertical text-muted"></i>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div>
                <div class="syllabus-side-card text-center">
                    <h4 class="h6">{{ __('admin.syllabus.curriculum_progress') }}</h4>
                    <p class="text-muted small">Class 10 - Mathematics</p>
                    <div class="syllabus-donut"><span>42%</span></div>
                    <p class="small text-muted mb-0">{{ __('admin.syllabus.overall_completion') }}</p>
                </div>
                <div class="syllabus-side-card">
                    <h4 class="h6">{{ __('admin.syllabus.quick_templates') }}</h4>
                    <p class="text-muted small">{{ __('admin.syllabus.templates_sub') }}</p>
                    @foreach ($templates as $tpl)
                        <div class="syllabus-template"><i class="fa-solid fa-book text-primary"></i>{{ $tpl }}</div>
                    @endforeach
                </div>
                <div class="syllabus-side-card">
                    <h4 class="h6">{{ __('admin.syllabus.recent_activity') }}</h4>
                    @foreach ($activities as $act)
                        <div class="syllabus-activity">{{ $act }}</div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('web/js/admin-syllabus.js') }}?v={{ @filemtime(public_path('web/js/admin-syllabus.js')) ?: time() }}"></script>
@endpush
