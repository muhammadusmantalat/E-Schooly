@extends('web.layouts.teacher')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ @filemtime(public_path('web/css/admin-students.css')) ?: time() }}" rel="stylesheet">
    <link href="{{ asset('web/css/teacher-modules.css') }}?v={{ @filemtime(public_path('web/css/teacher-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="teacher-module-page admin-module-page students-page">
        <div class="d-flex flex-wrap justify-content-end gap-2 admin-reveal mb-3">
            <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#assignDiaryModal">
                <i class="fa-solid fa-plus me-1"></i>{{ __('teacher.diary.add_diary') }}
            </button>
        </div>

        <div class="teacher-diary-filters card card--flat admin-reveal mb-4">
            <div class="card__body">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label">{{ __('teacher.classes.class') }}</label>
                        <select class="form-select" id="diaryFilterClass">
                            <option value="">{{ __('teacher.diary.filter_class') }}</option>
                            <option>Class One</option>
                            <option>Class Two</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">{{ __('teacher.diary.section') }}</label>
                        <select class="form-select" id="diaryFilterSection">
                            <option value="">{{ __('teacher.diary.filter_section') }}</option>
                            <option>A</option>
                            <option>B</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">{{ __('teacher.diary.date') }}</label>
                        <input type="date" class="form-control" id="diaryFilterDate" value="2025-11-20">
                    </div>
                    <div class="col-md-3">
                        <button type="button" class="btn btn-outline-primary w-100" id="diaryClearFilters">{{ __('teacher.diary.clear_filters') }}</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="students-panel card card--flat admin-reveal" data-delay="80">
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0" id="diaryTable">
                        <thead>
                            <tr>
                                <th>{{ __('teacher.classes.class') }}</th>
                                <th>{{ __('teacher.diary.section') }}</th>
                                <th>{{ __('teacher.diary.diary_date') }}</th>
                                <th>{{ __('teacher.diary.last_edit_by') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($entries as $row)
                                <tr class="teacher-diary-row" data-href="{{ route('teacher.diary.show', $row['id']) }}" style="cursor:pointer">
                                    <td class="fw-semibold">{{ $row['class'] }}</td>
                                    <td><span class="teacher-section-badge">{{ $row['section'] }}</span></td>
                                    <td>{{ $row['date'] }}</td>
                                    <td><span class="teacher-diary-editor">{{ $row['edited_by'] }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="toast-container" id="teacherToastContainer" aria-live="polite"></div>
@endsection

@push('modals')
    @include('web.components.modal', [
        'id' => 'assignDiaryModal',
        'title' => __('teacher.diary.assign_title'),
        'size' => 'lg',
        'body' => '
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label">' . e(__('teacher.classes.class')) . '</label>
                    <select class="form-select"><option>' . e(__('teacher.diary.select_class')) . '</option><option>Class One</option></select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">' . e(__('teacher.diary.section')) . '</label>
                    <select class="form-select"><option>' . e(__('teacher.diary.select_section')) . '</option><option>A</option></select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">' . e(__('teacher.diary.date_of_diary')) . '</label>
                    <input type="date" class="form-control" value="2025-11-29">
                </div>
                <div class="col-md-6">
                    <label class="form-label">' . e(__('teacher.diary.upload_optional')) . '</label>
                    <label class="teacher-diary-upload-btn">
                        <i class="fa-solid fa-upload me-1"></i>' . e(__('teacher.diary.upload_optional')) . '
                        <input type="file" class="d-none">
                    </label>
                </div>
            </div>
            <label class="form-label fw-semibold">' . e(__('teacher.diary.content')) . '</label>
            <div class="teacher-rich-editor">
                <div class="teacher-rich-editor__toolbar">
                    <button type="button" class="teacher-rich-editor__btn" data-cmd="bold"><i class="fa-solid fa-bold"></i></button>
                    <button type="button" class="teacher-rich-editor__btn" data-cmd="italic"><i class="fa-solid fa-italic"></i></button>
                    <button type="button" class="teacher-rich-editor__btn" data-cmd="underline"><i class="fa-solid fa-underline"></i></button>
                    <button type="button" class="teacher-rich-editor__btn" data-cmd="insertUnorderedList"><i class="fa-solid fa-list-ul"></i></button>
                    <button type="button" class="teacher-rich-editor__btn" data-cmd="insertOrderedList"><i class="fa-solid fa-list-ol"></i></button>
                </div>
                <div class="teacher-rich-editor__area" contenteditable="true">' . e(__('teacher.diary.sample_content')) . '</div>
            </div>
        ',
        'footer' => '
            <button type="button" class="btn btn-link text-muted" data-bs-dismiss="modal">' . e(__('teacher.lesson_plan.cancel')) . '</button>
            <button type="button" class="btn btn-dark" data-diary-publish>' . e(__('teacher.diary.publish')) . '</button>
        ',
    ])
@endpush

@push('scripts')
    <script src="{{ asset('web/js/teacher-modules.js') }}?v={{ @filemtime(public_path('web/js/teacher-modules.js')) ?: time() }}"></script>
@endpush
