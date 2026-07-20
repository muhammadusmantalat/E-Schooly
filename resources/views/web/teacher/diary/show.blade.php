@extends('web.layouts.teacher')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ @filemtime(public_path('web/css/admin-students.css')) ?: time() }}" rel="stylesheet">
    <link href="{{ asset('web/css/teacher-modules.css') }}?v={{ @filemtime(public_path('web/css/teacher-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="teacher-module-page admin-module-page">
        <div class="d-flex flex-wrap justify-content-end gap-2 admin-reveal mb-3">
            <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#assignDiaryModal">
                <i class="fa-solid fa-plus me-1"></i>{{ __('teacher.diary.edit_diary') }}
            </button>
        </div>

        <div class="row g-4 admin-reveal">
            <div class="col-lg-8">
                <div class="teacher-diary-detail-card card card--flat">
                    <div class="teacher-diary-class-bar">
                        <span>{{ $diary['class'] }} - {{ $diary['section'] }}</span>
                        <span>{{ __('teacher.diary.total_students') }}: {{ $diary['total_students'] }}</span>
                    </div>
                    <div class="card__body">
                        <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
                            <span class="text-muted">{{ $diary['date'] }}</span>
                            <span class="badge bg-success">{{ __('teacher.diary.send') }}</span>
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
                                    @foreach ($students as $student)
                                        <tr>
                                            <td class="fw-semibold">{{ $student['name'] }}</td>
                                            <td>{{ $student['family'] }}</td>
                                            <td><span class="teacher-diary-status teacher-diary-status--{{ $student['status'] }}">{{ __('teacher.diary.status_' . $student['status']) }}</span></td>
                                        </tr>
                                    @endforeach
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
                        <p class="text-muted mb-0 small">{{ __('teacher.diary.no_attachments') }}</p>
                    </div>
                </div>
                <div class="teacher-diary-side-card card card--flat">
                    <div class="card__body">
                        <h6 class="fw-semibold mb-3">{{ __('teacher.diary.title') }}</h6>
                        <p class="text-muted mb-0">{{ $diary['content'] }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('modals')
    @include('web.components.modal', [
        'id' => 'assignDiaryModal',
        'title' => __('teacher.diary.assign_title'),
        'size' => 'lg',
        'body' => '
            <div class="teacher-rich-editor">
                <div class="teacher-rich-editor__area" contenteditable="true">' . e($diary['content']) . '</div>
            </div>
        ',
        'footer' => '
            <button type="button" class="btn btn-link text-muted" data-bs-dismiss="modal">' . e(__('teacher.lesson_plan.cancel')) . '</button>
            <button type="button" class="btn btn-dark" data-teacher-save>' . e(__('teacher.diary.publish')) . '</button>
        ',
    ])
@endpush

@push('scripts')
    <script src="{{ asset('web/js/teacher-modules.js') }}?v={{ @filemtime(public_path('web/js/teacher-modules.js')) ?: time() }}"></script>
@endpush
