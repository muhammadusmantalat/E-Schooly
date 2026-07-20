@extends('web.layouts.teacher')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ @filemtime(public_path('web/css/admin-students.css')) ?: time() }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-exams.css') }}?v={{ @filemtime(public_path('web/css/admin-exams.css')) ?: time() }}" rel="stylesheet">
    <link href="{{ asset('web/css/teacher-modules.css') }}?v={{ @filemtime(public_path('web/css/teacher-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="exams-module-page admin-module-page students-page teacher-module-page">
        <div class="d-flex flex-wrap justify-content-end gap-2 admin-reveal mb-3">
            <button type="button" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-download me-1"></i>{{ __('teacher.exams.results.export') }}</button>
            @include('web.components.button', ['href' => '#', 'text' => __('teacher.exams.results.add_result'), 'icon' => 'fa-plus', 'variant' => 'navy'])
        </div>

        @php
            $statCards = [
                ['label' => __('teacher.exams.results.total_students'), 'value' => $stats['total'], 'icon' => 'fa-users', 'tone' => 'blue'],
                ['label' => __('teacher.exams.results.uploaded'), 'value' => $stats['uploaded'], 'icon' => 'fa-circle-check', 'tone' => 'green'],
                ['label' => __('teacher.exams.results.pending'), 'value' => $stats['pending'], 'icon' => 'fa-circle-exclamation', 'tone' => 'orange'],
            ];
        @endphp

        @include('web.components.students-stat-cards', ['cards' => $statCards, 'columns' => 3, 'class' => 'admin-reveal mb-4'])

        <div class="students-panel card card--flat admin-reveal" data-delay="80">
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0 admin-table">
                        <thead>
                            <tr>
                                <th>{{ __('teacher.students.table.name') }}</th>
                                <th>{{ __('teacher.classes.class') }}</th>
                                <th>{{ __('teacher.classes.subject') }}</th>
                                <th>{{ __('teacher.exams.results.marks') }}</th>
                                <th>{{ __('teacher.exams.results.grade') }}</th>
                                <th>{{ __('teacher.exams.common.status') }}</th>
                                <th class="text-end">{{ __('teacher.students.table.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($results as $row)
                                <tr>
                                    <td class="fw-semibold">{{ $row['name'] }}</td>
                                    <td>{{ $row['class'] }}</td>
                                    <td>{{ $row['subject'] }}</td>
                                    <td>{{ $row['obtained'] }} / {{ $row['total'] }}</td>
                                    <td><span class="teacher-grade-{{ strtolower(str_replace('+', 'p', $row['grade'])) }}">{{ $row['grade'] }}</span></td>
                                    <td><span class="exams-status-badge exams-status-badge--{{ $row['status'] }}">{{ __('teacher.exams.status.' . $row['status']) }}</span></td>
                                    <td class="text-end">@include('web.admin.exams.partials.table-actions')</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="toast-container position-fixed bottom-0 end-0 p-3" id="examsToastContainer" aria-live="polite"></div>
@endsection

@push('scripts')
    <script src="{{ asset('web/js/admin-exams.js') }}?v={{ @filemtime(public_path('web/js/admin-exams.js')) ?: time() }}"></script>
@endpush
