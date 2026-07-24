@extends('web.layouts.teacher')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ @filemtime(public_path('web/css/admin-students.css')) ?: time() }}" rel="stylesheet">
    <link href="{{ asset('web/css/teacher-modules.css') }}?v={{ @filemtime(public_path('web/css/teacher-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="teacher-module-page school-module-page students-page">
        @if (session('success'))
            <div class="alert alert-success school-reveal">{{ session('success') }}</div>
        @endif

        <form method="get" action="{{ route('teacher.syllabus.index') }}" class="teacher-form-card school-reveal mb-4">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label" for="class_id"><i class="fa-solid fa-graduation-cap me-1 text-muted"></i>{{ __('teacher.syllabus.class') }}</label>
                    <select class="form-select" id="class_id" name="class_id">
                        <option value="">{{ __('teacher.syllabus.all_classes') }}</option>
                        @foreach (($schoolClasses ?? []) as $class)
                            <option value="{{ $class->id }}" @selected((int) ($filters['school_class_id'] ?? 0) === (int) $class->id)>{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="subject_id"><i class="fa-solid fa-book me-1 text-muted"></i>{{ __('teacher.syllabus.subject') }}</label>
                    <select class="form-select" id="subject_id" name="subject_id">
                        <option value="">{{ __('teacher.syllabus.all_subjects') }}</option>
                        @foreach (($subjectModels ?? []) as $subject)
                            <option value="{{ $subject->id }}" @selected((int) ($filters['subject_id'] ?? 0) === (int) $subject->id)>{{ $subject->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-dark w-100"><i class="fa-solid fa-rotate me-1"></i>{{ __('teacher.syllabus.load_syllabus') }}</button>
                </div>
            </div>
        </form>

        <div class="teacher-syllabus-layout school-reveal" data-delay="60">
            <div>
                <div class="teacher-syllabus-head card card--flat mb-3">
                    <div class="card__body">
                        <h5 class="mb-1">{{ __('teacher.syllabus.topics_title') }}</h5>
                        <p class="text-muted small mb-0">{{ $heading }}</p>
                    </div>
                </div>

                @forelse ($chapters as $chapter)
                    <div class="teacher-chapter-card {{ $loop->first ? 'is-open' : '' }}">
                        <div class="teacher-chapter-card__head" data-chapter-toggle role="button" tabindex="0">
                            <span class="teacher-chapter-num">{{ $chapter['num'] }}</span>
                            <div class="flex-grow-1 min-w-0">
                                <div class="fw-bold">{{ $chapter['title'] }}</div>
                                <div class="text-muted small">
                                    {{ __('teacher.syllabus.class') }} {{ $chapter['class'] }}
                                    · {{ $chapter['subject'] }}
                                    · {{ __('teacher.syllabus.topics_hours', ['topics' => $chapter['topics'], 'hours' => $chapter['hours']]) }}
                                </div>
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
                                            <form method="POST" action="{{ route('teacher.syllabus.topic.toggle', $item['id']) }}" class="d-inline">
                                                @csrf
                                                @if (!empty($filters['school_class_id']))
                                                    <input type="hidden" name="class_id" value="{{ $filters['school_class_id'] }}">
                                                @endif
                                                @if (!empty($filters['subject_id']))
                                                    <input type="hidden" name="subject_id" value="{{ $filters['subject_id'] }}">
                                                @endif
                                                <input class="form-check-input m-0" type="checkbox" onchange="this.form.submit()" @checked(!empty($item['completed'])) title="{{ __('teacher.syllabus.toggle_hint') }}">
                                            </form>
                                            <span class="{{ !empty($item['completed']) ? 'text-decoration-line-through text-muted' : '' }}">{{ $item['name'] }}</span>
                                            <span class="text-muted small"><i class="fa-regular fa-clock me-1"></i>{{ $item['hours'] }}</span>
                                        </div>
                                        <span class="teacher-topic-badge teacher-topic-badge--{{ $item['status'] }}">{{ __('teacher.syllabus.' . $item['status']) }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="card card--flat">
                        <div class="card__body text-muted">{{ __('teacher.syllabus.no_syllabus') }}</div>
                    </div>
                @endforelse
            </div>

            <div>
                <div class="teacher-widget-card mb-3">
                    <div class="teacher-widget-card__title mb-1">{{ __('teacher.syllabus.progress_overview') }}</div>
                    <p class="text-muted small mb-3">{{ __('teacher.syllabus.overall_completion') }}</p>
                    <div class="teacher-donut" style="{{ $donut_style }}">
                        <div class="teacher-donut__inner">
                            <span>{{ $overview['rate'] }}%</span>
                            <small class="text-muted fw-normal">{{ __('teacher.syllabus.overall') }}</small>
                        </div>
                    </div>
                    <div class="teacher-syllabus-legend">
                        <div><span class="teacher-syllabus-legend__dot teacher-syllabus-legend__dot--blue"></span>{{ __('teacher.syllabus.completed') }} <strong>{{ $overview['completed'] }}</strong></div>
                        <div><span class="teacher-syllabus-legend__dot teacher-syllabus-legend__dot--amber"></span>{{ __('teacher.syllabus.in_progress') }} <strong>{{ $overview['in_progress'] }}</strong></div>
                        <div><span class="teacher-syllabus-legend__dot teacher-syllabus-legend__dot--gray"></span>{{ __('teacher.syllabus.pending') }} <strong>{{ $overview['pending'] }}</strong></div>
                    </div>
                </div>

                <div class="teacher-widget-card">
                    <div class="teacher-widget-card__title mb-1">{{ __('teacher.syllabus.syllabus_summary') }}</div>
                    <p class="text-muted small mb-3">{{ $heading }}</p>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted small">{{ __('teacher.syllabus.total_topics') }}</span>
                        <strong>{{ $overview['total'] }}</strong>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted small">{{ __('teacher.syllabus.completion_rate') }}</span>
                        <strong>{{ $overview['rate'] }}%</strong>
                    </div>
                    <div class="d-flex justify-content-between py-2">
                        <span class="text-muted small">{{ __('teacher.syllabus.units') }}</span>
                        <strong>{{ count($chapters) }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('web/js/teacher-modules.js') }}?v={{ @filemtime(public_path('web/js/teacher-modules.js')) ?: time() }}"></script>
@endpush
