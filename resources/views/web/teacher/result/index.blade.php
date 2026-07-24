@extends('web.layouts.teacher')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ @filemtime(public_path('web/css/admin-students.css')) ?: time() }}" rel="stylesheet">
    <link href="{{ asset('web/css/teacher-modules.css') }}?v={{ @filemtime(public_path('web/css/teacher-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="teacher-module-page school-module-page students-page">
        <div class="d-flex flex-wrap justify-content-end gap-2 school-reveal mb-3">
            <button type="button" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-download me-1"></i>{{ __('teacher.result.export') }}</button>
            @include('web.components.button', ['href' => route('teacher.result.create'), 'text' => __('teacher.result.add_result'), 'icon' => 'fa-plus', 'variant' => 'navy'])
        </div>

        @php
            $statCards = [
                ['label' => __('teacher.result.total_students'), 'value' => $stats['total'], 'icon' => 'fa-users', 'tone' => 'blue'],
                ['label' => __('teacher.result.uploaded'), 'value' => $stats['uploaded'], 'icon' => 'fa-circle-check', 'tone' => 'green'],
                ['label' => __('teacher.result.pending'), 'value' => $stats['pending'], 'icon' => 'fa-circle-exclamation', 'tone' => 'orange'],
            ];
        @endphp

        @include('web.components.students-stat-cards', ['cards' => $statCards, 'columns' => 3, 'class' => 'school-reveal mb-4'])

        <div class="students-panel card card--flat school-reveal" data-delay="80">
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>{{ __('teacher.students.table.name') }}</th>
                                <th>{{ __('teacher.classes.class') }}</th>
                                <th>{{ __('teacher.classes.subject') }}</th>
                                <th>{{ __('teacher.result.marks') }}</th>
                                <th>{{ __('teacher.result.grade') }}</th>
                                <th class="text-end">{{ __('teacher.students.table.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($results as $i => $row)
                                <tr>
                                    <td class="fw-semibold">
                                        <button type="button" class="btn btn-link p-0 text-decoration-none fw-semibold text-dark" data-bs-toggle="modal" data-bs-target="#resultDetailModal" data-result-name="{{ $row['name'] }}" data-result-subject="{{ $row['subject'] }}" data-result-marks="{{ $row['obtained'] }} / {{ $row['total'] }}" data-result-grade="{{ $row['grade'] }}" data-result-remarks="{{ $row['remarks'] }}">{{ $row['name'] }}</button>
                                    </td>
                                    <td>{{ $row['class'] }}</td>
                                    <td>{{ $row['subject'] }}</td>
                                    <td>{{ $row['obtained'] }} / {{ $row['total'] }}</td>
                                    <td><span class="teacher-grade-{{ strtolower(str_replace('+', 'p', $row['grade'])) }}">{{ $row['grade'] }}</span></td>
                                    <td class="text-end">
                                        <button type="button" class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#resultDetailModal" data-result-name="{{ $row['name'] }}" data-result-subject="{{ $row['subject'] }}" data-result-marks="{{ $row['obtained'] }} / {{ $row['total'] }}" data-result-grade="{{ $row['grade'] }}" data-result-remarks="{{ $row['remarks'] }}"><i class="fa-solid fa-pen"></i></button>
                                        <button type="button" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                                    </td>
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
        'id' => 'resultDetailModal',
        'title' => __('teacher.result.detail_title'),
        'size' => 'md',
        'body' => '
            <div class="teacher-result-detail">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <span class="teacher-result-detail__avatar" id="resultModalInitial">J</span>
                    <div>
                        <div class="text-muted small">' . e(__('teacher.students.table.name')) . '</div>
                        <strong id="resultModalName">John Smith</strong>
                    </div>
                </div>
                <div class="teacher-result-detail__grid mb-3">
                    <div class="teacher-result-detail__item">
                        <div class="teacher-result-detail__label">' . e(__('teacher.classes.subject')) . '</div>
                        <div class="teacher-result-detail__value" id="resultModalSubject">—</div>
                    </div>
                    <div class="teacher-result-detail__item">
                        <div class="teacher-result-detail__label">' . e(__('teacher.result.marks')) . '</div>
                        <div class="teacher-result-detail__value" id="resultModalMarks">—</div>
                    </div>
                    <div class="teacher-result-detail__item">
                        <div class="teacher-result-detail__label">' . e(__('teacher.result.grade')) . '</div>
                        <div class="teacher-result-detail__value"><span class="badge bg-success" id="resultModalGrade">—</span></div>
                    </div>
                </div>
                <label class="form-label fw-semibold">' . e(__('teacher.result.remarks')) . '</label>
                <div class="teacher-result-detail__remarks" id="resultModalRemarks">—</div>
            </div>
        ',
        'footer' => '
            <button type="button" class="btn btn-dark"><i class="fa-solid fa-pen me-1"></i>' . e(__('teacher.result.edit')) . '</button>
            <button type="button" class="btn btn-danger"><i class="fa-solid fa-file-pdf me-1"></i>' . e(__('teacher.result.download_pdf')) . '</button>
        ',
    ])
@endpush

@push('scripts')
    <script src="{{ asset('web/js/teacher-modules.js') }}?v={{ @filemtime(public_path('web/js/teacher-modules.js')) ?: time() }}"></script>
@endpush
