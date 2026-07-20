@extends('web.layouts.teacher')

@section('title', $pageTitle)

@section('content')
@php
    $sessions = [
        ['title' => __('teacher.class_plan.sample_session_1'), 'time' => '09:00', 'status' => 'live', 'action' => 'join'],
        ['title' => __('teacher.class_plan.sample_session_2'), 'time' => '11:00', 'status' => 'upcoming', 'action' => 'start'],
        ['title' => __('teacher.class_plan.sample_session_3'), 'time' => '14:00', 'status' => 'upcoming', 'action' => 'view'],
    ];
    $templates = [
        __('teacher.class_plan.template_revision'),
        __('teacher.class_plan.template_lecture'),
        __('teacher.class_plan.template_quiz'),
    ];
@endphp

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card es-card border-0 mb-4">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-1">{{ __('teacher.class_plan.live_class_details') }}</h5>
                <p class="text-muted small mb-0">{{ __('teacher.class_plan.subtitle') }}</p>
            </div>
            <div class="card-body">
                <form>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small">{{ __('teacher.class_plan.select_class') }}</label>
                            <select class="form-select bg-secondary border-secondary text-white">
                                <option value="">10A</option>
                                <option value="">9B</option>
                                <option value="">8C</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small">{{ __('teacher.class_plan.subject') }}</label>
                            <input type="text" class="form-control bg-secondary border-secondary text-white" placeholder="{{ __('teacher.class_plan.subject') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label text-muted small">{{ __('teacher.class_plan.topic') }}</label>
                            <input type="text" class="form-control bg-secondary border-secondary text-white" placeholder="{{ __('teacher.class_plan.topic') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small">{{ __('teacher.class_plan.date') }}</label>
                            <input type="date" class="form-control bg-secondary border-secondary text-white">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small">{{ __('teacher.class_plan.time') }}</label>
                            <input type="time" class="form-control bg-secondary border-secondary text-white">
                        </div>
                        <div class="col-md-6">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="waitingRoom" checked>
                                <label class="form-check-label text-secondary" for="waitingRoom">{{ __('teacher.class_plan.waiting_room') }}</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="recordSession">
                                <label class="form-check-label text-secondary" for="recordSession">{{ __('teacher.class_plan.record_session') }}</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label text-muted small">{{ __('teacher.class_plan.zoom_link') }}</label>
                            <div class="input-group">
                                <span class="input-group-text bg-secondary border-secondary text-muted">
                                    <i class="fa-solid fa-video"></i>
                                </span>
                                <input type="url" class="form-control bg-secondary border-secondary text-white" placeholder="https://zoom.us/j/...">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card es-card border-0">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0">{{ __('teacher.class_plan.upcoming_live_sessions') }}</h5>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    @foreach ($sessions as $session)
                        <div class="list-group-item bg-transparent border-secondary-subtle px-0 py-3 d-flex flex-wrap align-items-center gap-3">
                            <div class="flex-grow-1 min-w-0">
                                <div class="fw-medium text-white">{{ $session['title'] }}</div>
                                <div class="text-muted small">{{ $session['time'] }}</div>
                            </div>
                            @if ($session['status'] === 'live')
                                @include('web.components.badge', ['type' => 'danger', 'text' => __('teacher.class_plan.live')])
                            @else
                                @include('web.components.badge', ['type' => 'info', 'text' => __('teacher.class_plan.upcoming')])
                            @endif
                            @if ($session['action'] === 'join')
                                <button type="button" class="btn btn-primary btn-sm">{{ __('teacher.class_plan.join') }}</button>
                            @elseif ($session['action'] === 'start')
                                <button type="button" class="btn btn-success btn-sm">{{ __('teacher.class_plan.start') }}</button>
                            @else
                                <button type="button" class="btn btn-outline-light btn-sm">{{ __('teacher.class_plan.view') }}</button>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card es-card border-0 mb-4">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0">{{ __('teacher.class_plan.zoom_account') }}</h5>
            </div>
            <div class="card-body text-center">
                <div class="stat-card__icon stat-card__icon--blue mx-auto mb-3">
                    <i class="fa-solid fa-video"></i>
                </div>
                <p class="text-white fw-semibold mb-1">teacher@eschooly.com</p>
                @include('web.components.badge', ['type' => 'success', 'text' => __('teacher.class_plan.connected')])
            </div>
        </div>

        <div class="card es-card border-0 mb-4">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0">{{ __('teacher.class_plan.quick_templates') }}</h5>
            </div>
            <div class="card-body d-grid gap-2">
                @foreach ($templates as $template)
                    <button type="button" class="btn btn-outline-light btn-sm text-start">
                        <i class="fa-solid fa-file-lines me-2"></i>{{ $template }}
                    </button>
                @endforeach
            </div>
        </div>

        <div class="card es-card border-0">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0">{{ __('teacher.class_plan.live_attendance') }}</h5>
            </div>
            <div class="card-body text-center">
                <div class="display-5 fw-bold text-white mb-1">28/30</div>
                <div class="progress mb-2" style="height: 8px;">
                    <div class="progress-bar bg-success" style="width: 93%;"></div>
                </div>
                <p class="text-muted small mb-0">{{ __('teacher.attendance.present_count') }}: 28</p>
            </div>
        </div>
    </div>
</div>
@endsection
