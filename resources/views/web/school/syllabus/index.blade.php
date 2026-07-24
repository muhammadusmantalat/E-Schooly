@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-tools-modules.css') }}?v={{ @filemtime(public_path('web/css/admin-tools-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="tools-module-page school-module-page">
        <div class="tools-module-page__top school-reveal">
            @include('web.components.button', ['href' => '#', 'text' => __('school.syllabus.export'), 'icon' => 'fa-download', 'variant' => 'outline'])
            @include('web.components.button', ['href' => '#createSyllabusForm', 'text' => __('school.syllabus.create'), 'icon' => 'fa-plus', 'variant' => 'navy'])
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="tools-stats school-reveal">
            <div class="tools-stat"><span class="tools-stat__icon tools-stat__icon--blue"><i class="fa-solid fa-book"></i></span><div><span class="tools-stat__value">{{ $stats['total'] }}</span><span class="tools-stat__label">{{ __('school.syllabus.total') }}</span><span class="tools-stat__sub">{{ __('school.syllabus.across_grades') }}</span></div></div>
            <div class="tools-stat"><span class="tools-stat__icon tools-stat__icon--green"><i class="fa-solid fa-circle-check"></i></span><div><span class="tools-stat__value">{{ $stats['published'] }}</span><span class="tools-stat__label">{{ __('school.syllabus.published') }}</span><span class="tools-stat__badge tools-stat__badge--green">{{ __('school.syllabus.complete_pct', ['pct' => $stats['pct']]) }}</span></div></div>
            <div class="tools-stat"><span class="tools-stat__icon tools-stat__icon--amber"><i class="fa-solid fa-pen"></i></span><div><span class="tools-stat__value">{{ $stats['draft'] }}</span><span class="tools-stat__label">{{ __('school.syllabus.in_draft') }}</span><span class="tools-stat__sub">{{ __('school.syllabus.awaiting_review') }}</span></div></div>
            <div class="tools-stat"><span class="tools-stat__icon tools-stat__icon--orange"><i class="fa-solid fa-bell"></i></span><div><span class="tools-stat__value">{{ $stats['needs_update'] }}</span><span class="tools-stat__label">{{ __('school.syllabus.needs_update') }}</span><span class="tools-stat__sub">{{ __('school.syllabus.out_of_date') }}</span></div></div>
        </div>

        <div class="syllabus-layout school-reveal" data-delay="80">
            <div>
                {{-- Create Form --}}
                <div class="syllabus-form-card" id="createSyllabusForm">
                    <form method="POST" action="{{ route('school.syllabus.store') }}">
                        @csrf
                        <div class="syllabus-form-card__head">
                            <div>
                                <h3 class="mb-1">{{ __('school.syllabus.create_new') }}</h3>
                                <p class="text-muted small mb-0">{{ __('school.syllabus.create_sub') }}</p>
                            </div>
                            <span class="syllabus-year-badge">{{ $sessions->firstWhere('is_active', true)?->title ?? __('school.syllabus.academic_year') }}</span>
                        </div>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">{{ __('school.syllabus.unit_title') }} <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" placeholder="{{ __('school.syllabus.unit_title') }}">
                                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">{{ __('school.syllabus.class_grade') }}</label>
                                <select name="school_class_id" class="form-select">
                                    <option value="">{{ __('school.students.select_class') }}</option>
                                    @foreach (($schoolClasses ?? collect()) as $classOption)
                                        <option value="{{ $classOption->id }}" @selected(old('school_class_id') == $classOption->id)>{{ $classOption->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">{{ __('school.syllabus.subject') }}</label>
                                <select name="subject_id" class="form-select">
                                    <option value="">{{ __('school.exams.common.select_subject') }}</option>
                                    @foreach (($subjectModels ?? collect()) as $subject)
                                        <option value="{{ $subject->id }}" @selected(old('subject_id') == $subject->id)>{{ $subject->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="active" @selected(old('status', 'active') === 'active')>{{ __('school.syllabus.published') }}</option>
                                    <option value="inactive" @selected(old('status') === 'inactive')>{{ __('school.syllabus.in_draft') }}</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="h6 mb-0">{{ __('school.syllabus.topics_label') }}</h4>
                            <button type="button" class="btn btn-link btn-sm" id="addSyllabusTopic">+ {{ __('school.syllabus.add_topic') }}</button>
                        </div>
                        <div id="syllabusTopicsList">
                            <div class="input-group mb-2 syllabus-topic-row">
                                <input type="text" name="topics[]" class="form-control" placeholder="Topic title">
                                <button type="button" class="btn btn-outline-danger btn-sm" onclick="this.closest('.syllabus-topic-row').remove()"><i class="fa-solid fa-trash"></i></button>
                            </div>
                        </div>

                        <div class="mt-3">
                            <button type="submit" class="btn btn-navy"><i class="fa-solid fa-floppy-disk me-1"></i>{{ __('school.syllabus.save_unit') }}</button>
                        </div>
                    </form>
                </div>

                {{-- Existing Units --}}
                <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
                    <h4 class="h6 mb-0">{{ __('school.syllabus.units') }}</h4>
                </div>
                <div id="syllabusUnitsList">
                    @forelse ($units as $unit)
                        <div class="syllabus-unit">
                            <span class="syllabus-unit__no">{{ $unit['no'] }}</span>
                            <div class="syllabus-unit__body">
                                <div class="syllabus-unit__name">{{ $unit['name'] }}</div>
                                <div class="syllabus-unit__meta">{{ $unit['meta'] }}</div>
                                @if (!empty($unit['topics']))
                                    <div class="mt-2">
                                        @foreach ($unit['topics'] as $topic)
                                            <div class="d-flex align-items-center gap-2 mb-1">
                                                <form method="POST" action="{{ route('school.syllabus.topic.toggle', $topic['id']) }}" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm p-0 border-0 bg-transparent" title="Toggle">
                                                        <i class="fa-solid {{ $topic['is_completed'] ? 'fa-circle-check text-success' : 'fa-circle text-muted' }}"></i>
                                                    </button>
                                                </form>
                                                <span class="small {{ $topic['is_completed'] ? 'text-decoration-line-through text-muted' : '' }}">{{ $topic['title'] }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                            <span class="syllabus-unit__status syllabus-unit__status--{{ $unit['status'] === 'completed' ? 'completed' : ($unit['status'] === 'progress' ? 'progress' : 'scheduled') }}">
                                {{ $unit['status'] === 'completed' ? __('school.syllabus.status_completed') : ($unit['status'] === 'progress' ? __('school.syllabus.status_progress') : __('school.syllabus.status_scheduled')) }}
                            </span>
                            <div class="d-flex gap-1">
                                <a href="{{ route('school.syllabus.edit', $unit['id']) }}" class="btn btn-sm btn-outline-primary" title="{{ __('common.buttons.edit') }}"><i class="fa-solid fa-pen-to-square"></i></a>
                                <form method="POST" action="{{ route('school.syllabus.destroy', $unit['id']) }}" class="d-inline" onsubmit="return confirm('Delete this unit and all its topics?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="{{ __('common.buttons.delete') }}"><i class="fa-solid fa-trash-can"></i></button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted text-center py-4">{{ __('school.dashboard.no_data') }}</p>
                    @endforelse
                </div>
            </div>
            <div>
                <div class="syllabus-side-card text-center">
                    <h4 class="h6">{{ __('school.syllabus.curriculum_progress') }}</h4>
                    <p class="text-muted small">{{ __('school.syllabus.overall_completion') }}</p>
                    <div class="syllabus-donut"><span>{{ $stats['pct'] ?? 0 }}%</span></div>
                    <p class="small text-muted mb-0">{{ __('school.syllabus.overall_completion') }}</p>
                </div>
                <div class="syllabus-side-card">
                    <h4 class="h6">{{ __('school.syllabus.quick_templates') }}</h4>
                    <p class="text-muted small">{{ __('school.syllabus.templates_sub') }}</p>
                    @foreach ($templates as $tpl)
                        <div class="syllabus-template"><i class="fa-solid fa-book text-primary"></i>{{ $tpl }}</div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.getElementById('addSyllabusTopic')?.addEventListener('click', function () {
            var list = document.getElementById('syllabusTopicsList');
            var row = document.createElement('div');
            row.className = 'input-group mb-2 syllabus-topic-row';
            row.innerHTML = '<input type="text" name="topics[]" class="form-control" placeholder="Topic title">' +
                '<button type="button" class="btn btn-outline-danger btn-sm" onclick="this.closest(\'.syllabus-topic-row\').remove()"><i class="fa-solid fa-trash"></i></button>';
            list.appendChild(row);
        });
    </script>
@endpush
