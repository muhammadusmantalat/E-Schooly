@extends('web.layouts.teacher')

@push('styles')
    <link href="{{ asset('web/css/teacher-modules.css') }}?v={{ @filemtime(public_path('web/css/teacher-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="teacher-module-page school-module-page">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 school-reveal mb-4">
            <div>
                <h5 class="mb-1">{{ __('teacher.online_classes.sessions_title') }}</h5>
                <p class="text-muted small mb-0">{{ __('teacher.online_classes.sessions_desc') }}</p>
            </div>
            @include('web.components.button', [
                'href' => route('teacher.online-classes.create'),
                'text' => __('teacher.online_classes.create_title'),
                'icon' => 'fa-plus',
                'variant' => 'navy',
            ])
        </div>

        <div class="row g-4 school-reveal" data-delay="60">
            <div class="col-lg-8">
                <div class="teacher-form-card p-0 overflow-hidden">
                    <div class="teacher-session-toolbar">
                        <div class="teacher-session-filters">
                            @foreach (['all', 'live', 'upcoming', 'ended'] as $filter)
                                <button type="button" class="teacher-session-filter{{ $filter === 'all' ? ' is-active' : '' }}" data-session-filter="{{ $filter }}">
                                    {{ __('teacher.online_classes.filter_' . $filter) }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    @foreach ($sessions as $session)
                        <div class="teacher-session-card teacher-session-card--{{ $session['accent'] }}" data-session-status="{{ $session['status'] }}">
                            <div class="teacher-session-card__left">
                                @if ($session['status'] === 'live')
                                    <div class="teacher-session-live-icon"><i class="fa-solid fa-tower-broadcast"></i></div>
                                @else
                                    <div class="teacher-session-date teacher-session-date--{{ $session['accent'] }}">{{ $session['date'] }}</div>
                                @endif
                            </div>
                            <div class="teacher-session-card__body">
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                    <h6 class="mb-0 fw-bold">{{ $session['title'] }}</h6>
                                    @if ($session['status'] === 'live')
                                        <span class="teacher-live-badge">{{ __('teacher.online_classes.filter_live') }}</span>
                                    @elseif ($session['status'] === 'tomorrow')
                                        <span class="badge rounded-pill text-bg-primary">{{ __('teacher.online_classes.tomorrow') }}</span>
                                    @elseif ($session['status'] === 'scheduled')
                                        <span class="badge rounded-pill text-bg-warning">{{ __('teacher.online_classes.scheduled') }}</span>
                                    @elseif ($session['status'] === 'ended')
                                        <span class="badge rounded-pill text-bg-secondary">{{ __('teacher.online_classes.filter_ended') }}</span>
                                    @endif
                                </div>
                                <div class="teacher-session-card__meta">
                                    <span><i class="fa-solid fa-book-open me-1"></i>{{ $session['class'] }}</span>
                                    @if ($session['status'] === 'live')
                                        <span><i class="fa-solid fa-users me-1"></i>{{ $session['joined'] }} {{ __('teacher.online_classes.joined') }}</span>
                                        <span><i class="fa-regular fa-clock me-1"></i>{{ __('teacher.online_classes.started_ago', ['time' => $session['started']]) }}</span>
                                    @elseif ($session['status'] === 'ended')
                                        <span><i class="fa-solid fa-users me-1"></i>{{ $session['attended'] }} {{ __('teacher.online_classes.attended') }}</span>
                                        <span><i class="fa-regular fa-clock me-1"></i>{{ $session['duration'] }} · {{ __('teacher.online_classes.recorded') }}</span>
                                    @else
                                        <span><i class="fa-regular fa-clock me-1"></i>{{ $session['time'] }} · {{ $session['duration'] }}</span>
                                        @if (!empty($session['zoom']))
                                            <span class="teacher-session-zoom"><i class="fa-solid fa-link me-1"></i>{{ $session['zoom'] }} <button type="button" class="btn btn-link btn-sm p-0 ms-1"><i class="fa-solid fa-pen"></i></button></span>
                                        @endif
                                    @endif
                                </div>
                            </div>
                            <div class="teacher-session-card__actions">
                                @if ($session['status'] === 'live')
                                    <button type="button" class="btn btn-danger btn-sm"><i class="fa-solid fa-video me-1"></i>{{ __('teacher.online_classes.open_zoom') }}</button>
                                @elseif ($session['status'] === 'ended')
                                    <button type="button" class="btn btn-link btn-sm"><i class="fa-solid fa-play me-1"></i>{{ __('teacher.online_classes.watch') }}</button>
                                    <button type="button" class="btn btn-link btn-sm"><i class="fa-solid fa-download me-1"></i>{{ __('teacher.online_classes.download') }}</button>
                                @else
                                    <button type="button" class="btn btn-outline-dark btn-sm"><i class="fa-solid fa-play me-1"></i>{{ __('teacher.online_classes.start_class') }}</button>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="col-lg-4">
                <div class="teacher-widget-card teacher-live-panel">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="teacher-widget-card__title mb-0">{{ __('teacher.online_classes.live_attendance') }}</div>
                        <span class="teacher-live-badge">{{ __('teacher.online_classes.filter_live') }}</span>
                    </div>
                    <p class="small fw-semibold mb-1">Algebra — Linear Equations</p>
                    <div class="d-flex justify-content-between small mb-1"><span>28 / 32 {{ __('teacher.online_classes.joined') }}</span><span>87%</span></div>
                    <div class="teacher-rate-bar__track mb-3"><div class="teacher-rate-bar__fill" style="width:87%"></div></div>
                    @foreach ($liveStudents as $student)
                        <div class="teacher-live-student">
                            <div class="d-flex align-items-center gap-2">
                                <span class="teacher-student-share__avatar">{{ $student['initial'] }}</span>
                                <span class="small">{{ $student['name'] }}</span>
                            </div>
                            <i class="fa-solid {{ $student['present'] ? 'fa-circle-check text-success' : 'fa-circle-xmark text-danger' }}"></i>
                        </div>
                    @endforeach
                    <button type="button" class="btn btn-outline-dark btn-sm w-100 mt-3"><i class="fa-regular fa-clipboard me-1"></i>{{ __('teacher.online_classes.view_full') }}</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('web/js/teacher-modules.js') }}?v={{ @filemtime(public_path('web/js/teacher-modules.js')) ?: time() }}"></script>
@endpush
