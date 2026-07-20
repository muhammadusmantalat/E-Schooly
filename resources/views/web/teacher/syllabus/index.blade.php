@extends('web.layouts.teacher')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ @filemtime(public_path('web/css/admin-students.css')) ?: time() }}" rel="stylesheet">
    <link href="{{ asset('web/css/teacher-modules.css') }}?v={{ @filemtime(public_path('web/css/teacher-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="teacher-module-page admin-module-page students-page">
        <div class="teacher-form-card admin-reveal mb-4">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label"><i class="fa-solid fa-graduation-cap me-1 text-muted"></i>{{ __('teacher.syllabus.class') }}</label>
                    <select class="form-select"><option>Class 10A</option></select>
                </div>
                <div class="col-md-4">
                    <label class="form-label"><i class="fa-solid fa-book me-1 text-muted"></i>{{ __('teacher.syllabus.subject') }}</label>
                    <select class="form-select"><option>Mathematics</option></select>
                </div>
                <div class="col-md-4">
                    <button type="button" class="btn btn-dark w-100"><i class="fa-solid fa-rotate me-1"></i>{{ __('teacher.syllabus.load_syllabus') }}</button>
                </div>
            </div>
        </div>

        <div class="teacher-syllabus-layout admin-reveal" data-delay="60">
            <div>
                <div class="teacher-syllabus-head card card--flat mb-3">
                    <div class="card__body">
                        <h5 class="mb-1">{{ __('teacher.syllabus.topics_title') }}</h5>
                        <p class="text-muted small mb-0">{{ __('teacher.syllabus.class_subject') }}</p>
                    </div>
                </div>

                @foreach ($chapters as $chapter)
                    <div class="teacher-chapter-card {{ $loop->first ? 'is-open' : '' }}">
                        <div class="teacher-chapter-card__head" data-chapter-toggle>
                            <span class="teacher-chapter-num">{{ $chapter['num'] }}</span>
                            <div class="flex-grow-1 min-w-0">
                                <div class="fw-bold">{{ $chapter['title'] }}</div>
                                <div class="text-muted small">{{ __('teacher.syllabus.topics_hours', ['topics' => $chapter['topics'], 'hours' => $chapter['hours']]) }}</div>
                            </div>
                            <div class="teacher-chapter-progress">
                                <div class="teacher-chapter-progress__bar">
                                    <div class="teacher-chapter-progress__fill" style="width:{{ $chapter['progress'] }}%"></div>
                                </div>
                                <span class="teacher-chapter-progress__value">{{ $chapter['progress'] }}%</span>
                            </div>
                            <i class="fa-solid fa-chevron-down teacher-chapter-card__chevron"></i>
                        </div>
                        @if (!empty($chapter['items']))
                            <div class="teacher-chapter-topics">
                                @foreach ($chapter['items'] as $item)
                                    <div class="teacher-topic-row">
                                        <div class="d-flex align-items-center gap-2">
                                            <input class="form-check-input m-0" type="checkbox" {{ $item['status'] === 'completed' ? 'checked' : '' }}>
                                            <span>{{ $item['name'] }}</span>
                                            <span class="text-muted small"><i class="fa-regular fa-clock me-1"></i>{{ $item['hours'] }}</span>
                                        </div>
                                        <span class="teacher-topic-badge teacher-topic-badge--{{ $item['status'] }}">{{ __('teacher.syllabus.' . $item['status']) }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            <div>
                <div class="teacher-widget-card mb-3">
                    <div class="teacher-widget-card__title mb-1">{{ __('teacher.syllabus.progress_overview') }}</div>
                    <p class="text-muted small mb-3">{{ __('teacher.syllabus.overall_completion') }}</p>
                    <div class="teacher-donut"><div class="teacher-donut__inner">{{ $overview['rate'] }}%<small class="d-block text-muted fw-normal" style="font-size:.65rem">{{ __('teacher.syllabus.overall') }}</small></div></div>
                    <div class="teacher-syllabus-legend">
                        <div><span class="teacher-syllabus-legend__dot teacher-syllabus-legend__dot--blue"></span>{{ __('teacher.syllabus.completed') }} <strong>{{ $overview['completed'] }}</strong></div>
                        <div><span class="teacher-syllabus-legend__dot teacher-syllabus-legend__dot--amber"></span>{{ __('teacher.syllabus.in_progress') }} <strong>{{ $overview['in_progress'] }}</strong></div>
                        <div><span class="teacher-syllabus-legend__dot teacher-syllabus-legend__dot--gray"></span>{{ __('teacher.syllabus.pending') }} <strong>{{ $overview['pending'] }}</strong></div>
                    </div>
                </div>
                <div class="teacher-widget-card">
                    <div class="teacher-widget-card__title mb-3 text-uppercase" style="font-size:.75rem;letter-spacing:.04em">{{ __('teacher.syllabus.chapter_progress') }}</div>
                    @foreach ($chapters as $ch)
                        <div class="teacher-chapter-side-progress">
                            <div class="d-flex justify-content-between small mb-1">
                                <span>{{ explode(' — ', $ch['title'])[1] ?? $ch['title'] }}</span>
                                <strong>{{ $ch['progress'] }}%</strong>
                            </div>
                            <div class="teacher-chapter-progress__bar">
                                <div class="teacher-chapter-progress__fill" style="width:{{ $ch['progress'] }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="teacher-form-card admin-reveal mt-4" data-delay="120">
            <h5 class="mb-1">{{ __('teacher.syllabus.syllabus_summary') }}</h5>
            <p class="text-muted small mb-3">{{ __('teacher.syllabus.summary_desc') }}</p>
            @php
                $statCards = [
                    ['label' => __('teacher.syllabus.total_topics'), 'value' => $summary['total'], 'icon' => 'fa-list', 'tone' => 'blue'],
                    ['label' => __('teacher.syllabus.completed'), 'value' => $summary['completed'], 'icon' => 'fa-circle-check', 'tone' => 'green'],
                    ['label' => __('teacher.syllabus.in_progress'), 'value' => $summary['in_progress'], 'icon' => 'fa-spinner', 'tone' => 'amber'],
                    ['label' => __('teacher.syllabus.pending'), 'value' => $summary['pending'], 'icon' => 'fa-clock', 'tone' => 'purple'],
                    ['label' => __('teacher.syllabus.completion_rate'), 'value' => $summary['rate'] . '%', 'icon' => 'fa-chart-line', 'tone' => 'orange', 'counter' => false],
                ];
            @endphp
            @include('web.components.students-stat-cards', ['cards' => $statCards, 'columns' => 5])
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('web/js/teacher-modules.js') }}?v={{ @filemtime(public_path('web/js/teacher-modules.js')) ?: time() }}"></script>
@endpush
