@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-tools-modules.css') }}?v={{ @filemtime(public_path('web/css/admin-tools-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="tools-module-page school-module-page">
        <div class="tools-module-page__top school-reveal">
            @include('web.components.button', ['href' => '#', 'text' => __('school.schedule.export'), 'icon' => 'fa-download', 'variant' => 'outline'])
            @include('web.components.button', ['href' => '#', 'text' => __('school.schedule.publish'), 'icon' => 'fa-paper-plane', 'variant' => 'navy'])
        </div>

        <div class="tools-stats school-reveal">
            <div class="tools-stat"><span class="tools-stat__icon tools-stat__icon--blue"><i class="fa-solid fa-chalkboard"></i></span><div><span class="tools-stat__value">{{ $stats['classes'] }}</span><span class="tools-stat__label">{{ __('school.schedule.total_classes') }}</span><span class="tools-stat__sub">{{ __('school.schedule.across_grades') }}</span></div></div>
            <div class="tools-stat"><span class="tools-stat__icon tools-stat__icon--green"><i class="fa-solid fa-calendar-check"></i></span><div><span class="tools-stat__value">{{ $stats['slots'] }}</span><span class="tools-stat__label">{{ __('school.schedule.scheduled_slots') }}</span><span class="tools-stat__sub">{{ __('school.schedule.this_week') }}</span></div></div>
            <div class="tools-stat"><span class="tools-stat__icon tools-stat__icon--amber"><i class="fa-solid fa-triangle-exclamation"></i></span><div><span class="tools-stat__value">{{ $stats['conflicts'] }}</span><span class="tools-stat__label">{{ __('school.schedule.conflicts') }}</span><span class="tools-stat__sub">{{ __('school.schedule.need_resolution') }}</span></div></div>
            <div class="tools-stat"><span class="tools-stat__icon tools-stat__icon--violet"><i class="fa-solid fa-chalkboard-user"></i></span><div><span class="tools-stat__value">{{ $stats['teachers'] }}</span><span class="tools-stat__label">{{ __('school.schedule.teachers_assigned') }}</span><span class="tools-stat__sub">{{ __('school.schedule.of_active') }}</span></div></div>
        </div>

        <div class="schedule-layout school-reveal" data-delay="80">
            <div>
                <div class="schedule-form-card">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <h3 class="h5 mb-1">{{ __('school.schedule.create_entry') }}</h3>
                            <p class="text-muted small mb-0">{{ __('school.schedule.create_sub') }}</p>
                        </div>
                        <span class="badge bg-light text-dark border">{{ __('school.schedule.week_label') }}</span>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ __('school.schedule.class_grade') }}</label>
                            <select class="form-select" data-cascade-class="#scheduleSection" data-sections-map='@json(($sectionsByClass ?? collect())->toArray())'>
                                <option value="">{{ __('school.students.select_class') }}</option>
                                @foreach (($classes ?? collect()) as $classOption)
                                    <option value="{{ $classOption }}">{{ $classOption }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('school.schedule.section') }}</label>
                            <select class="form-select" id="scheduleSection" data-cascade-section>
                                <option value="">{{ __('school.students.select_section') }}</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('school.schedule.subject') }}</label>
                            <select class="form-select">
                                <option value="">{{ __('school.exams.common.select_subject') }}</option>
                                @foreach (($subjects ?? collect()) as $subject)
                                    <option value="{{ $subject }}">{{ $subject }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('school.schedule.assigned_teacher') }}</label>
                            <select class="form-select">
                                <option value="">{{ __('school.timetable.all_teachers') }}</option>
                                @foreach (($teachers ?? collect()) as $teacher)
                                    <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('school.schedule.day') }}</label>
                            <select class="form-select">
                                @foreach (['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'] as $day)
                                    <option value="{{ $day }}">{{ $day }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3"><label class="form-label">{{ __('school.schedule.start_time') }}</label><input type="time" class="form-control" value="08:00"></div>
                        <div class="col-md-3"><label class="form-label">{{ __('school.schedule.end_time') }}</label><input type="time" class="form-control" value="08:45"></div>
                        <div class="col-md-6"><label class="form-label">{{ __('school.schedule.room') }}</label><input type="text" class="form-control" placeholder="Room"></div>
                        <div class="col-md-6"><label class="form-label">{{ __('school.schedule.recurrence') }}</label><select class="form-select"><option>Weekly (entire semester)</option></select></div>
                        <div class="col-12 d-flex flex-wrap gap-3">
                            <label class="form-check"><input type="checkbox" class="form-check-input" checked> {{ __('school.schedule.notify') }}</label>
                            <label class="form-check"><input type="checkbox" class="form-check-input" checked> {{ __('school.schedule.auto_conflicts') }}</label>
                            <label class="form-check"><input type="checkbox" class="form-check-input"> {{ __('school.schedule.sync_calendar') }}</label>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                        <small class="text-muted">{{ __('school.schedule.changes_note') }}</small>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-secondary">{{ __('school.schedule.save_draft') }}</button>
                            <button type="button" class="btn btn-navy" id="addScheduleBtn">{{ __('school.schedule.add_schedule') }}</button>
                        </div>
                    </div>
                </div>
                <div class="schedule-form-card mt-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h3 class="h6 mb-0">{{ __('school.schedule.weekly_preview') }}</h3>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary">Prev</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary">Next</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-print"></i></button>
                        </div>
                    </div>
                    <div class="schedule-week-grid">
                        <div class="schedule-week-grid__head"></div>
                        @foreach ($days as $day)
                            <div class="schedule-week-grid__head">{{ $day }}</div>
                        @endforeach
                        @foreach ($timeSlots as $slot)
                            <div class="schedule-week-grid__head">{{ $slot }}</div>
                            @foreach ($days as $day)
                                <div class="schedule-week-grid__cell"></div>
                            @endforeach
                        @endforeach
                    </div>
                </div>
            </div>
            <div>
                <div class="syllabus-side-card">
                    <h4 class="h6">{{ __('school.schedule.conflict_check') }}</h4>
                    <p class="text-muted small">{{ __('school.schedule.conflict_sub') }}</p>
                    <div class="schedule-alert schedule-alert--danger"><strong>{{ __('school.schedule.teacher_overlap') }}</strong><br>Sara Ahmed - 08:30 - Class 9B & 10A</div>
                    <div class="schedule-alert schedule-alert--warning"><strong>{{ __('school.schedule.room_double') }}</strong><br>Mon 01:00 PM - 10A & 10B</div>
                    <div class="schedule-alert schedule-alert--success"><strong>{{ __('school.schedule.no_conflicts') }}</strong><br>{{ __('school.schedule.clear_days') }}</div>
                </div>
                <div class="syllabus-side-card">
                    <h4 class="h6">{{ __('school.schedule.quick_templates') }}</h4>
                    <p class="text-muted small">{{ __('school.schedule.templates_sub') }}</p>
                    <div class="schedule-template"><i class="fa-solid fa-school me-2"></i>Primary Section</div>
                    <div class="schedule-template"><i class="fa-solid fa-school me-2"></i>Secondary Section</div>
                </div>
            </div>
        </div>
    </div>
    <div class="toast-container" id="scheduleToastContainer" aria-live="polite"></div>
@endsection

@push('scripts')
    <script>window.scheduleMessages = { saved: @json(__('school.schedule.saved_preview')) };</script>
    <script src="{{ asset('web/js/admin-schedule.js') }}?v={{ @filemtime(public_path('web/js/admin-schedule.js')) ?: time() }}"></script>
@endpush
