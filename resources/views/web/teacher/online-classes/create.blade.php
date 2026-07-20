@extends('web.layouts.teacher')

@push('styles')
    <link href="{{ asset('web/css/teacher-modules.css') }}?v={{ @filemtime(public_path('web/css/teacher-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="teacher-module-page admin-module-page">
        <div class="row g-4 admin-reveal">
            <div class="col-lg-8">
                <div class="teacher-form-card">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                        <div>
                            <h5 class="mb-1">{{ __('teacher.online_classes.new_live_class') }}</h5>
                            <span class="badge rounded-pill text-bg-primary"><i class="fa-solid fa-video me-1"></i>{{ __('teacher.online_classes.zoom_integrated') }}</span>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ __('teacher.classes.class') }}</label>
                            <select class="form-select"><option>Class 10A</option></select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('teacher.classes.subject') }}</label>
                            <select class="form-select"><option>Mathematics</option></select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">{{ __('teacher.online_classes.topic') }}</label>
                            <input type="text" class="form-control" value="Algebra — Quadratic Equations">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('teacher.lesson_plan.date') }}</label>
                            <input type="date" class="form-control" value="2025-08-15">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('teacher.online_classes.start_time') }}</label>
                            <input type="time" class="form-control" value="10:00">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('teacher.lesson_plan.duration') }}</label>
                            <select class="form-select"><option>45 minutes</option></select>
                        </div>
                    </div>

                    <div class="teacher-zoom-box mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-uppercase text-muted small fw-semibold">{{ __('teacher.online_classes.zoom_meeting') }}</span>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" id="autoZoom" checked>
                                <label class="form-check-label small" for="autoZoom">{{ __('teacher.online_classes.auto_generate') }}</label>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap align-items-center gap-2 p-3 bg-white rounded border">
                            <code class="small flex-grow-1">zoom.us/j/8473921045</code>
                            <button type="button" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-rotate me-1"></i>{{ __('teacher.online_classes.regenerate') }}</button>
                        </div>
                        <div class="text-muted small mt-2">Meeting ID: 847 392 1045 · Passcode: ESC2025</div>
                    </div>

                    <div class="teacher-zoom-options mb-3">
                        @foreach (['waiting_room', 'record_auto', 'mute_join', 'mark_live'] as $opt)
                            <label class="teacher-zoom-option">
                                <input class="form-check-input" type="checkbox" id="{{ $opt }}" {{ in_array($opt, ['waiting_room', 'record_auto', 'mark_live']) ? 'checked' : '' }}>
                                <span>{{ __('teacher.online_classes.' . $opt) }}</span>
                            </label>
                        @endforeach
                    </div>

                    <label class="form-label">{{ __('teacher.online_classes.notes_students') }}</label>
                    <textarea class="form-control mb-3" rows="3" placeholder="Please review Chapter 4 before joining..."></textarea>

                    <p class="text-muted small">{{ __('teacher.online_classes.notify_count') }}</p>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('teacher.online-classes.index') }}" class="btn btn-outline-secondary">{{ __('teacher.lesson_plan.cancel') }}</a>
                        <button type="button" class="btn btn-outline-secondary">{{ __('teacher.online_classes.save_draft') }}</button>
                        <button type="button" class="btn btn-dark" data-teacher-save>{{ __('teacher.online_classes.schedule_class') }}</button>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="teacher-widget-card">
                    <div class="teacher-widget-card__title">{{ __('teacher.online_classes.zoom_account') }}</div>
                    <p class="text-muted small mb-2">{{ __('teacher.online_classes.connected_ready') }}</p>
                    <div class="fw-semibold">sara.ahmed@eschool.edu</div>
                    <span class="badge rounded-pill text-bg-success mt-2">Licensed - Pro Account</span>
                </div>
                <div class="teacher-widget-card">
                    <div class="teacher-widget-card__title">{{ __('teacher.online_classes.quick_templates') }}</div>
                    <p class="text-muted small mb-3">{{ __('teacher.online_classes.reuse_settings') }}</p>
                    @foreach ($templates as $tpl)
                        <div class="teacher-template-item">
                            <div class="fw-semibold small">{{ $tpl['name'] }}</div>
                            <div class="text-muted small">{{ $tpl['desc'] }}</div>
                        </div>
                    @endforeach
                </div>
                <div class="teacher-widget-card">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="teacher-widget-card__title mb-0">{{ __('teacher.online_classes.live_attendance') }}</div>
                        <span class="teacher-live-badge">{{ __('teacher.online_classes.filter_live') }}</span>
                    </div>
                    <p class="small mb-2">28 / 32 {{ __('teacher.online_classes.joined') }}</p>
                    <div class="teacher-rate-bar__track mb-3"><div class="teacher-rate-bar__fill" style="width:87%"></div></div>
                    @foreach ($liveStudents as $s)
                        <div class="d-flex align-items-center gap-2 py-1 small">
                            <span class="teacher-student-share__avatar">{{ $s['initial'] }}</span>{{ $s['name'] }}
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <div class="toast-container" id="teacherToastContainer" aria-live="polite"></div>
@endsection

@push('scripts')
    <script>window.teacherMessages = { saved: @json(__('teacher.online_classes.saved_preview')) };</script>
    <script src="{{ asset('web/js/teacher-modules.js') }}?v={{ @filemtime(public_path('web/js/teacher-modules.js')) ?: time() }}"></script>
@endpush
