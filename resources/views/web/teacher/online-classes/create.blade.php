@extends('web.layouts.teacher')

@push('styles')
    <link href="{{ asset('web/css/teacher-modules.css') }}?v={{ @filemtime(public_path('web/css/teacher-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="teacher-module-page school-module-page">
        @if ($errors->any())
            <div class="alert alert-danger school-reveal">
                <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <form method="POST" action="{{ route('teacher.online-classes.store') }}" class="row g-4 school-reveal">
            @csrf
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
                            <label class="form-label" for="school_class_id">{{ __('teacher.classes.class') }}</label>
                            <select class="form-select" id="school_class_id" name="school_class_id" required>
                                <option value="">Select class</option>
                                @foreach ($schoolClasses as $class)
                                    <option value="{{ $class->id }}" @selected((string) old('school_class_id') === (string) $class->id)>{{ $class->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="subject_id">{{ __('teacher.classes.subject') }}</label>
                            <select class="form-select" id="subject_id" name="subject_id">
                                <option value="">Select subject</option>
                                @foreach ($subjectModels as $subject)
                                    <option value="{{ $subject->id }}" @selected((string) old('subject_id') === (string) $subject->id)>{{ $subject->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="title">{{ __('teacher.online_classes.topic') }}</label>
                            <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="date">{{ __('teacher.lesson_plan.date') }}</label>
                            <input type="date" class="form-control" id="date" name="date" value="{{ old('date', now()->toDateString()) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="start_time">{{ __('teacher.online_classes.start_time') }}</label>
                            <input type="time" class="form-control" id="start_time" name="start_time" value="{{ old('start_time', '10:00') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="duration_minutes">{{ __('teacher.lesson_plan.duration') }}</label>
                            <select class="form-select" id="duration_minutes" name="duration_minutes">
                                @foreach ([30, 45, 60, 90] as $mins)
                                    <option value="{{ $mins }}" @selected((int) old('duration_minutes', 45) === $mins)>{{ $mins }} minutes</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="teacher-zoom-box mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-uppercase text-muted small fw-semibold">{{ __('teacher.online_classes.zoom_meeting') }}</span>
                            <div class="form-check form-switch mb-0">
                                <input type="hidden" name="auto_generate" value="0">
                                <input class="form-check-input" type="checkbox" id="autoZoom" name="auto_generate" value="1" @checked(old('auto_generate', true))>
                                <label class="form-check-label small" for="autoZoom">{{ __('teacher.online_classes.auto_generate') }}</label>
                            </div>
                        </div>
                        <input type="url" class="form-control" name="meeting_url" value="{{ old('meeting_url') }}" placeholder="https://zoom.us/j/...">
                    </div>

                    <div class="teacher-zoom-options mb-3">
                        <label class="teacher-zoom-option">
                            <input type="hidden" name="mark_live" value="0">
                            <input class="form-check-input" type="checkbox" id="mark_live" name="mark_live" value="1" @checked(old('mark_live'))>
                            <span>{{ __('teacher.online_classes.mark_live') }}</span>
                        </label>
                    </div>

                    <label class="form-label" for="notes">{{ __('teacher.online_classes.notes_students') }}</label>
                    <textarea class="form-control mb-3" id="notes" name="notes" rows="3">{{ old('notes') }}</textarea>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('teacher.online-classes.index') }}" class="btn btn-outline-secondary">{{ __('teacher.lesson_plan.cancel') }}</a>
                        <button type="submit" class="btn btn-dark">{{ __('teacher.online_classes.schedule_class') }}</button>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="teacher-widget-card">
                    <div class="teacher-widget-card__title">{{ __('teacher.online_classes.quick_templates') }}</div>
                    <p class="text-muted small mb-3">{{ __('teacher.online_classes.reuse_settings') }}</p>
                    @forelse ($templates as $tpl)
                        <button type="button" class="teacher-template-item w-100 text-start border-0 bg-transparent"
                                data-class-id="{{ $tpl['school_class_id'] ?? '' }}"
                                data-subject-id="{{ $tpl['subject_id'] ?? '' }}"
                                data-duration="{{ $tpl['duration_minutes'] ?? 45 }}"
                                data-title="{{ $tpl['name'] }}">
                            <div class="fw-semibold small">{{ $tpl['name'] }}</div>
                            <div class="text-muted small">{{ $tpl['desc'] }}</div>
                        </button>
                    @empty
                        <p class="text-muted small mb-0">No timetable templates yet.</p>
                    @endforelse
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('.teacher-template-item').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var classId = btn.getAttribute('data-class-id');
                var subjectId = btn.getAttribute('data-subject-id');
                var duration = btn.getAttribute('data-duration');
                var title = btn.getAttribute('data-title');
                if (classId) document.getElementById('school_class_id').value = classId;
                if (subjectId) document.getElementById('subject_id').value = subjectId;
                if (duration) document.getElementById('duration_minutes').value = duration;
                if (title) document.getElementById('title').value = title;
            });
        });
    </script>
@endpush
