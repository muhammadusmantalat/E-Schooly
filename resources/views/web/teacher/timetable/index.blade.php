@extends('web.layouts.teacher')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ @filemtime(public_path('web/css/admin-students.css')) ?: time() }}" rel="stylesheet">
    <link href="{{ asset('web/css/teacher-modules.css') }}?v={{ @filemtime(public_path('web/css/teacher-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="teacher-module-page school-module-page students-page">
        @php
            $statCards = [
                ['label' => __('teacher.timetable.assigned_classes'), 'value' => $stats['classes'], 'icon' => 'fa-chalkboard', 'tone' => 'blue'],
                ['label' => __('teacher.timetable.total_students'), 'value' => $stats['students'], 'icon' => 'fa-user-graduate', 'tone' => 'orange'],
                ['label' => __('teacher.timetable.pending_tasks'), 'value' => $stats['tasks'], 'icon' => 'fa-list-check', 'tone' => 'purple'],
            ];
        @endphp

        @include('web.components.students-stat-cards', ['cards' => $statCards, 'columns' => 3, 'class' => 'school-reveal'])

        <div class="row g-4 school-reveal" data-delay="80">
            <div class="col-lg-8">
                <div class="teacher-form-card">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                        <div>
                            <h5 class="mb-1">{{ __('teacher.timetable.today_schedule') }}</h5>
                            <p class="text-muted small mb-0">Monday, October 14 — 5 classes</p>
                        </div>
                        <button type="button" class="btn btn-outline-secondary btn-sm"><i class="fa-regular fa-calendar me-1"></i>{{ __('teacher.timetable.full_week') }}</button>
                    </div>
                    @foreach ($schedule as $item)
                        <div class="teacher-schedule-item teacher-schedule-item--{{ $item['tone'] }}">
                            <div class="fw-semibold" style="min-width:80px">{{ $item['time'] }}</div>
                            <div class="flex-grow-1">
                                <div class="fw-semibold">{{ $item['label'] }}</div>
                                <div class="text-muted small">{{ $item['room'] }}</div>
                            </div>
                            <a href="#" class="small text-decoration-none">{{ __('teacher.timetable.start_class') }}</a>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-4">
                <div class="teacher-form-card">
                    <h5 class="mb-1">{{ __('teacher.timetable.tasks_title') }}</h5>
                    <p class="text-muted small mb-3">{{ __('teacher.timetable.items_complete', ['count' => count($tasks)]) }}</p>
                    @foreach ($tasks as $task)
                        <div class="d-flex align-items-start gap-2 py-2 border-bottom">
                            <input type="checkbox" class="form-check-input mt-1">
                            <div class="flex-grow-1">
                                <div class="small fw-semibold">{{ $task['text'] }}</div>
                                <div class="text-muted small">{{ $task['due'] }}</div>
                            </div>
                            <span class="rounded-circle d-inline-block {{ $task['tone'] === 'red' ? 'bg-danger' : ($task['tone'] === 'amber' ? 'bg-warning' : 'bg-primary') }}" style="width:8px;height:8px;margin-top:6px;flex-shrink:0"></span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="teacher-form-card school-reveal" data-delay="120">
            <h5 class="mb-1">{{ __('teacher.timetable.quick_actions') }}</h5>
            <p class="text-muted small mb-3">{{ __('teacher.timetable.quick_desc') }}</p>
            <div class="teacher-quick-actions">
                @php
                    $actions = [
                        ['label' => __('teacher.timetable.upload_notes'), 'icon' => 'fa-upload', 'bg' => '#EFF6FF', 'color' => '#2563EB'],
                        ['label' => __('teacher.timetable.create_exam'), 'icon' => 'fa-file-pen', 'bg' => '#F5F3FF', 'color' => '#7C3AED'],
                        ['label' => __('teacher.timetable.enter_marks'), 'icon' => 'fa-chart-column', 'bg' => '#ECFDF5', 'color' => '#059669'],
                        ['label' => __('teacher.timetable.view_syllabus'), 'icon' => 'fa-book-open', 'bg' => '#FFF7ED', 'color' => '#EA580C'],
                    ];
                @endphp
                @foreach ($actions as $action)
                    <a href="#" class="teacher-quick-action">
                        <div class="teacher-quick-action__icon" style="background:{{ $action['bg'] }};color:{{ $action['color'] }}"><i class="fa-solid {{ $action['icon'] }}"></i></div>
                        <div class="small fw-semibold">{{ $action['label'] }}</div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('web/js/teacher-modules.js') }}?v={{ @filemtime(public_path('web/js/teacher-modules.js')) ?: time() }}"></script>
@endpush
