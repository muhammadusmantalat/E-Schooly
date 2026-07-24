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
        @if (session('error'))
            <div class="alert alert-danger school-reveal">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger school-reveal">
                <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 school-reveal mb-3">
            <form method="GET" action="{{ route('teacher.diary.index') }}" class="d-flex flex-wrap gap-2 align-items-end" id="diaryFilterForm">
                <div>
                    <label class="form-label small mb-1" for="diaryFilterClass">{{ __('teacher.diary.filter_class') }}</label>
                    <select class="form-select form-select-sm" id="diaryFilterClass" name="school_class_id">
                        <option value="">{{ __('teacher.diary.select_class') }}</option>
                        @foreach ($schoolClasses as $class)
                            <option value="{{ $class->id }}" @selected((string) ($filters['school_class_id'] ?? '') === (string) $class->id)>{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label small mb-1" for="diaryFilterSection">{{ __('teacher.diary.filter_section') }}</label>
                    <select class="form-select form-select-sm" id="diaryFilterSection" name="section_id">
                        <option value="">{{ __('teacher.diary.select_section') }}</option>
                        @foreach ($sectionsByClassId as $classId => $sections)
                            @foreach ($sections as $section)
                                <option value="{{ $section['id'] }}" data-class-id="{{ $classId }}" @selected((string) ($filters['section_id'] ?? '') === (string) $section['id'])>{{ $section['name'] }}</option>
                            @endforeach
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label small mb-1" for="diaryFilterDate">{{ __('teacher.diary.diary_date') }}</label>
                    <input type="date" class="form-control form-control-sm" id="diaryFilterDate" name="diary_date" value="{{ $filters['diary_date'] ?? '' }}">
                </div>
                <div>
                    <label class="form-label small mb-1" for="diaryFilterQ">{{ __('teacher.digital_library.search') }}</label>
                    <input type="search" class="form-control form-control-sm" id="diaryFilterQ" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="{{ __('teacher.diary.content') }}">
                </div>
                <button type="submit" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-filter me-1"></i>{{ __('teacher.dashboard.filter') }}</button>
                <a href="{{ route('teacher.diary.index') }}" class="btn btn-sm btn-link text-muted" id="diaryClearFilters">{{ __('teacher.diary.clear_filters') }}</a>
            </form>

            <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#assignDiaryModal">
                <i class="fa-solid fa-plus me-1"></i>{{ __('teacher.diary.add_diary') }}
            </button>
        </div>

        <div class="students-panel card card--flat school-reveal" data-delay="80">
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0 school-table" id="diaryTable">
                        <thead>
                            <tr>
                                <th>{{ __('teacher.classes.class') }}</th>
                                <th>{{ __('teacher.diary.section') }}</th>
                                <th>{{ __('teacher.diary.diary_date') }}</th>
                                <th>{{ __('teacher.diary.last_edit_by') }}</th>
                                <th>{{ __('teacher.diary.status') }}</th>
                                <th class="text-end">{{ __('teacher.students.table.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($entries as $row)
                                <tr class="teacher-diary-row" data-href="{{ route('teacher.diary.show', $row['id']) }}" style="cursor:pointer">
                                    <td class="fw-semibold">{{ $row['class'] }}</td>
                                    <td><span class="teacher-section-badge">{{ $row['section'] }}</span></td>
                                    <td>{{ $row['date'] }}</td>
                                    <td><span class="teacher-diary-editor">{{ $row['edited_by'] }}</span></td>
                                    <td>
                                        <span class="badge text-bg-{{ $row['status'] === 'published' ? 'success' : 'warning' }}">
                                            {{ $row['status'] === 'published' ? __('teacher.diary.send') : __('teacher.diary.status_draft') }}
                                        </span>
                                    </td>
                                    <td class="text-end" onclick="event.stopPropagation()">
                                        <a href="{{ route('teacher.diary.show', $row['id']) }}" class="btn btn-sm btn-light" title="{{ __('common.buttons.view') }}"><i class="fa-regular fa-eye"></i></a>
                                        @if (!empty($row['can_manage']))
                                            <button type="button"
                                                class="btn btn-sm btn-light text-danger"
                                                data-delete-confirm
                                                data-delete-url="{{ route('teacher.diary.destroy', $row['id']) }}"
                                                title="{{ __('common.buttons.delete') }}">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">{{ __('teacher.diary.no_entries') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('modals')
    <div class="modal fade" id="assignDiaryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" action="{{ route('teacher.diary.store') }}" id="assignDiaryForm" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="publish" value="1">
                    <div class="modal-header">
                        <h5 class="modal-title">{{ __('teacher.diary.assign_title') }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label" for="diary_school_class_id">{{ __('teacher.classes.class') }}</label>
                                <select class="form-select" id="diary_school_class_id" name="school_class_id" required data-diary-class-select data-section-target="#diary_section_id">
                                    <option value="">{{ __('teacher.diary.select_class') }}</option>
                                    @foreach ($schoolClasses as $class)
                                        <option value="{{ $class->id }}" @selected(old('school_class_id') == $class->id)>{{ $class->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="diary_section_id">{{ __('teacher.diary.section') }}</label>
                                <select class="form-select" id="diary_section_id" name="section_id" data-diary-section-select>
                                    <option value="">{{ __('teacher.diary.select_section') }}</option>
                                    @foreach ($sectionsByClassId as $classId => $sections)
                                        @foreach ($sections as $section)
                                            <option value="{{ $section['id'] }}" data-class-id="{{ $classId }}" @selected(old('section_id') == $section['id'])>{{ $section['name'] }}</option>
                                        @endforeach
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="diary_date">{{ __('teacher.diary.date_of_diary') }}</label>
                                <input type="date" class="form-control" id="diary_date" name="diary_date" value="{{ old('diary_date', now()->toDateString()) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="diary_title">{{ __('teacher.diary.title_label') }}</label>
                                <input type="text" class="form-control" id="diary_title" name="title" value="{{ old('title') }}" placeholder="{{ __('teacher.diary.default_title') }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="diary_attachment">{{ __('teacher.diary.upload_optional') }}</label>
                                <input type="file" class="form-control" id="diary_attachment" name="attachment" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.webp">
                            </div>
                        </div>
                        <label class="form-label fw-semibold" for="diary_body">{{ __('teacher.diary.content') }}</label>
                        <textarea class="form-control" id="diary_body" name="body" rows="6" required placeholder="{{ __('teacher.diary.sample_content') }}">{{ old('body') }}</textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-link text-muted" data-bs-dismiss="modal">{{ __('teacher.lesson_plan.cancel') }}</button>
                        <button type="submit" class="btn btn-dark" data-diary-publish>{{ __('teacher.diary.publish') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endpush

@push('scripts')
    <script src="{{ asset('web/js/teacher-modules.js') }}?v={{ @filemtime(public_path('web/js/teacher-modules.js')) ?: time() }}"></script>
@endpush
