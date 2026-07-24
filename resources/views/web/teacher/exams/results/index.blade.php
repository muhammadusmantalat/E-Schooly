@extends('web.layouts.teacher')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ @filemtime(public_path('web/css/admin-students.css')) ?: time() }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-exams.css') }}?v={{ @filemtime(public_path('web/css/admin-exams.css')) ?: time() }}" rel="stylesheet">
    <link href="{{ asset('web/css/teacher-modules.css') }}?v={{ @filemtime(public_path('web/css/teacher-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="exams-module-page school-module-page students-page teacher-module-page">
        <div class="d-flex flex-wrap justify-content-end gap-2 school-reveal mb-3">
            <a href="{{ route('teacher.exams.results.export') }}" class="btn btn-outline-secondary btn-sm" data-skip-preview>
                <i class="fa-solid fa-download me-1"></i>{{ __('teacher.exams.results.export') }}
            </a>
            <button type="button" class="btn btn-navy btn-sm" data-bs-toggle="modal" data-bs-target="#recordResultModal">
                <i class="fa-solid fa-plus me-1"></i>{{ __('teacher.exams.results.add_result') }}
            </button>
        </div>

        @php
            $statCards = [
                ['label' => __('teacher.exams.results.total_students'), 'value' => $stats['total'], 'icon' => 'fa-users', 'tone' => 'blue'],
                ['label' => __('teacher.exams.results.uploaded'), 'value' => $stats['uploaded'], 'icon' => 'fa-circle-check', 'tone' => 'green'],
                ['label' => __('teacher.exams.results.pending'), 'value' => $stats['pending'], 'icon' => 'fa-circle-exclamation', 'tone' => 'orange'],
            ];
        @endphp

        @include('web.components.students-stat-cards', ['cards' => $statCards, 'columns' => 3, 'class' => 'school-reveal mb-4'])

        <div class="students-panel card card--flat school-reveal" data-delay="80">
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0 school-table">
                        <thead>
                            <tr>
                                <th>{{ __('teacher.students.table.name') }}</th>
                                <th>{{ __('teacher.classes.class') }}</th>
                                <th>{{ __('teacher.classes.subject') }}</th>
                                <th>{{ __('teacher.exams.results.marks') }}</th>
                                <th>{{ __('teacher.exams.results.grade') }}</th>
                                <th>{{ __('teacher.exams.common.status') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($results as $row)
                                <tr>
                                    <td class="fw-semibold">{{ $row['name'] }}</td>
                                    <td>{{ $row['class'] }}</td>
                                    <td>{{ $row['subject'] }}</td>
                                    <td>{{ $row['obtained'] }} / {{ $row['total'] }}</td>
                                    <td><span class="teacher-grade-{{ strtolower(str_replace('+', 'p', $row['grade'])) }}">{{ $row['grade'] }}</span></td>
                                    <td><span class="exams-status-badge exams-status-badge--{{ $row['status'] }}">{{ __('teacher.exams.status.' . $row['status']) }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center text-muted py-4">{{ __('teacher.dashboard.no_data') ?? 'No results found.' }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @include('web.components.modal', [
        'id' => 'recordResultModal',
        'title' => __('teacher.exams.results.add_result'),
        'body' => view('web.teacher.exams.results._record-form', [
            'exams' => $exams ?? [],
            'students' => $students ?? [],
        ])->render(),
        'footer' => '<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">' . e(__('common.buttons.cancel')) . '</button><button type="submit" class="btn btn-navy" form="recordResultForm">' . e(__('common.buttons.save')) . '</button>',
    ])
@endsection
