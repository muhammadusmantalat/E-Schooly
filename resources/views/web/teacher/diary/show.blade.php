@extends('web.layouts.teacher')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ @filemtime(public_path('web/css/admin-students.css')) ?: time() }}" rel="stylesheet">
    <link href="{{ asset('web/css/teacher-modules.css') }}?v={{ @filemtime(public_path('web/css/teacher-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="teacher-module-page school-module-page">
        @if (session('success'))
            <div class="alert alert-success school-reveal">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger school-reveal">
                <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 school-reveal mb-3">
            <a href="{{ route('teacher.diary.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fa-solid fa-arrow-left me-1"></i>{{ __('teacher.diary.title') }}
            </a>
            <div class="d-flex flex-wrap gap-2">
                @if (!empty($diary['can_manage']))
                    <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#editDiaryModal">
                        <i class="fa-solid fa-pen me-1"></i>{{ __('teacher.diary.edit_diary') }}
                    </button>
                    <button type="button"
                        class="btn btn-outline-danger"
                        data-delete-confirm
                        data-delete-url="{{ route('teacher.diary.destroy', $diary['id']) }}">
                        <i class="fa-solid fa-trash-can me-1"></i>{{ __('common.buttons.delete') }}
                    </button>
                @endif
            </div>
        </div>

        <div class="row g-4 school-reveal">
            <div class="col-lg-8">
                <div class="teacher-diary-detail-card card card--flat">
                    <div class="teacher-diary-class-bar">
                        <span>{{ $diary['class'] }} - {{ $diary['section'] }}</span>
                        <span>{{ __('teacher.diary.total_students') }}: {{ $diary['total_students'] }}</span>
                    </div>
                    <div class="card__body">
                        <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
                            <span class="text-muted">{{ $diary['date'] }}</span>
                            <span class="badge bg-{{ $diary['status'] === 'published' ? 'success' : 'warning' }}">
                                {{ $diary['status'] === 'published' ? __('teacher.diary.send') : __('teacher.diary.status_draft') }}
                            </span>
                            <span class="text-muted small">{{ __('teacher.diary.send_by') }}: {{ $diary['sent_by'] }}</span>
                        </div>

                        <div class="teacher-diary-search mb-3">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="search" class="form-control" id="diaryStudentSearch" placeholder="{{ __('teacher.diary.search_students') }}">
                        </div>

                        <div class="table-wrapper border-0">
                            <table class="table table-hover mb-0" id="diaryStudentsTable">
                                <thead>
                                    <tr>
                                        <th>{{ __('teacher.students.table.name') }}</th>
                                        <th>{{ __('teacher.diary.family_name') }}</th>
                                        <th>{{ __('teacher.diary.status') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($students as $student)
                                        <tr>
                                            <td class="fw-semibold">{{ $student['name'] }}</td>
                                            <td>{{ $student['family'] }}</td>
                                            <td>
                                                <span class="teacher-diary-status teacher-diary-status--{{ $student['status'] === 'draft' ? 'unread' : $student['status'] }}">
                                                    {{ $student['status'] === 'draft' ? __('teacher.diary.status_draft') : __('teacher.diary.status_' . $student['status']) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-muted py-4">{{ __('teacher.students.no_students') }}</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="teacher-diary-side-card card card--flat mb-4">
                    <div class="card__body">
                        <h6 class="fw-semibold mb-3">{{ __('teacher.diary.attachment') }}</h6>
                        @if (!empty($diary['attachment_url']))
                            <a href="{{ $diary['attachment_url'] }}" target="_blank" rel="noopener" class="btn btn-outline-secondary btn-sm w-100" data-skip-preview>
                                <i class="fa-solid fa-paperclip me-1"></i>{{ $diary['attachment_name'] ?? __('common.buttons.download') }}
                            </a>
                        @else
                            <p class="text-muted mb-0 small">{{ __('teacher.diary.no_attachments') }}</p>
                        @endif
                    </div>
                </div>
                <div class="teacher-diary-side-card card card--flat">
                    <div class="card__body">
                        <h6 class="fw-semibold mb-2">{{ $diary['title'] ?: __('teacher.diary.title') }}</h6>
                        <p class="text-muted mb-0" style="white-space:pre-wrap">{{ $diary['content'] ?: '—' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('modals')
    @if (!empty($diary['can_manage']))
        <div class="modal fade" id="editDiaryModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <form method="POST" action="{{ route('teacher.diary.update', $diary['id']) }}" id="editDiaryForm" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="publish" value="1">
                        <div class="modal-header">
                            <h5 class="modal-title">{{ __('teacher.diary.edit_diary') }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="edit_diary_school_class_id">{{ __('teacher.classes.class') }}</label>
                                    <select class="form-select" id="edit_diary_school_class_id" name="school_class_id" required data-diary-class-select data-section-target="#edit_diary_section_id">
                                        <option value="">{{ __('teacher.diary.select_class') }}</option>
                                        @foreach ($schoolClasses as $class)
                                            <option value="{{ $class->id }}" @selected((string) old('school_class_id', $diary['school_class_id']) === (string) $class->id)>{{ $class->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="edit_diary_section_id">{{ __('teacher.diary.section') }}</label>
                                    <select class="form-select" id="edit_diary_section_id" name="section_id" data-diary-section-select>
                                        <option value="">{{ __('teacher.diary.select_section') }}</option>
                                        @foreach ($sectionsByClassId as $classId => $sections)
                                            @foreach ($sections as $section)
                                                <option value="{{ $section['id'] }}" data-class-id="{{ $classId }}" @selected((string) old('section_id', $diary['section_id']) === (string) $section['id'])>{{ $section['name'] }}</option>
                                            @endforeach
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="edit_diary_date">{{ __('teacher.diary.date_of_diary') }}</label>
                                    <input type="date" class="form-control" id="edit_diary_date" name="diary_date" value="{{ old('diary_date', $diary['date']) }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="edit_diary_title">{{ __('teacher.diary.title_label') }}</label>
                                    <input type="text" class="form-control" id="edit_diary_title" name="title" value="{{ old('title', $diary['title']) }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="edit_diary_attachment">{{ __('teacher.diary.upload_optional') }}</label>
                                    <input type="file" class="form-control" id="edit_diary_attachment" name="attachment" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.webp">
                                    @if (!empty($diary['attachment_name']))
                                        <div class="form-text">{{ __('teacher.diary.current_attachment') }}: {{ $diary['attachment_name'] }}</div>
                                    @endif
                                </div>
                            </div>
                            <label class="form-label fw-semibold" for="edit_diary_body">{{ __('teacher.diary.content') }}</label>
                            <textarea class="form-control" id="edit_diary_body" name="body" rows="6" required>{{ old('body', $diary['content']) }}</textarea>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-link text-muted" data-bs-dismiss="modal">{{ __('teacher.lesson_plan.cancel') }}</button>
                            <button type="submit" class="btn btn-dark">{{ __('teacher.diary.publish') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endpush

@push('scripts')
    <script src="{{ asset('web/js/teacher-modules.js') }}?v={{ @filemtime(public_path('web/js/teacher-modules.js')) ?: time() }}"></script>
@endpush
