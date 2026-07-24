@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-tools-modules.css') }}?v={{ @filemtime(public_path('web/css/admin-tools-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="tools-module-page school-module-page">
        <div class="syllabus-layout school-reveal">
            <div>
                <div class="syllabus-form-card">
                    <form method="POST" action="{{ route('school.syllabus.update', $unit->id) }}">
                        @csrf
                        @method('PUT')
                        <div class="syllabus-form-card__head">
                            <h3 class="mb-1">{{ __('school.syllabus.edit_title') }}</h3>
                        </div>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">{{ __('school.syllabus.unit_title') }} <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $unit->title) }}">
                                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">{{ __('school.syllabus.class_grade') }}</label>
                                <select name="school_class_id" class="form-select">
                                    <option value="">{{ __('school.students.select_class') }}</option>
                                    @foreach (($schoolClasses ?? collect()) as $classOption)
                                        <option value="{{ $classOption->id }}" @selected(old('school_class_id', $unit->school_class_id) == $classOption->id)>{{ $classOption->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">{{ __('school.syllabus.subject') }}</label>
                                <select name="subject_id" class="form-select">
                                    <option value="">{{ __('school.exams.common.select_subject') }}</option>
                                    @foreach (($subjectModels ?? collect()) as $subject)
                                        <option value="{{ $subject->id }}" @selected(old('subject_id', $unit->subject_id) == $subject->id)>{{ $subject->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="active" @selected(old('status', $unit->status) === 'active')>{{ __('school.syllabus.published') }}</option>
                                    <option value="inactive" @selected(old('status', $unit->status) === 'inactive')>{{ __('school.syllabus.in_draft') }}</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="h6 mb-0">{{ __('school.syllabus.topics_label') }}</h4>
                            <button type="button" class="btn btn-link btn-sm" id="addSyllabusTopic">+ {{ __('school.syllabus.add_topic') }}</button>
                        </div>
                        <div id="syllabusTopicsList">
                            @foreach ($unit->topics->sortBy('sort_order') as $topic)
                                <div class="input-group mb-2 syllabus-topic-row">
                                    <input type="text" name="topics[]" class="form-control" value="{{ $topic->title }}">
                                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="this.closest('.syllabus-topic-row').remove()"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            @endforeach
                            @if ($unit->topics->isEmpty())
                                <div class="input-group mb-2 syllabus-topic-row">
                                    <input type="text" name="topics[]" class="form-control" placeholder="Topic title">
                                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="this.closest('.syllabus-topic-row').remove()"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            @endif
                        </div>

                        <div class="mt-3 d-flex gap-2">
                            <button type="submit" class="btn btn-navy"><i class="fa-solid fa-floppy-disk me-1"></i>{{ __('school.syllabus.update_unit') }}</button>
                            <a href="{{ route('school.syllabus.index') }}" class="btn btn-outline-secondary">{{ __('common.buttons.cancel') }}</a>
                        </div>
                    </form>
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
