@extends('web.layouts.teacher')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ @filemtime(public_path('web/css/admin-students.css')) ?: time() }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-exams.css') }}?v={{ @filemtime(public_path('web/css/admin-exams.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="exams-module-page school-module-page students-page teacher-module-page">
        <div class="exams-module-page__top school-reveal">
            @include('web.components.button', [
                'href' => route('teacher.exams.online.create'),
                'text' => __('teacher.exams.online.add_btn'),
                'icon' => 'fa-plus',
                'variant' => 'navy',
            ])
        </div>

        <div class="students-panel card card--flat school-reveal" data-delay="60">
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0 school-table">
                        <thead>
                            <tr>
                                <th>{{ __('teacher.exams.common.exam_name') }}</th>
                                <th>{{ __('teacher.exams.common.exam_code') }}</th>
                                <th>{{ __('teacher.exams.common.class') }}</th>
                                <th>{{ __('teacher.exams.common.subject') }}</th>
                                <th>{{ __('teacher.exams.common.date') }}</th>
                                <th>{{ __('teacher.exams.common.status') }}</th>
                                <th class="text-end">{{ __('teacher.students.table.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($exams as $exam)
                                <tr>
                                    <td class="fw-semibold">{{ $exam['name'] }}</td>
                                    <td>{{ $exam['code'] }}</td>
                                    <td>{{ $exam['class'] }}</td>
                                    <td>{{ $exam['subject'] }}</td>
                                    <td>{{ $exam['date'] }}<br><small class="text-muted">{{ $exam['start'] }} – {{ $exam['end'] }}</small></td>
                                    <td><span class="exams-status-badge exams-status-badge--{{ str_replace('_', '-', $exam['status']) }}">{{ __('teacher.exams.status.' . $exam['status']) }}</span></td>
                                    <td class="text-end">
                                        @include('web.school.exams.partials.table-actions', [
                                            'deleteUrl' => route('teacher.exams.online.destroy', $exam['id']),
                                        ])
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>window.examsMessages = { saved: @json(__('teacher.exams.saved_preview')), confirm_delete: @json(__('common.messages.confirm_delete')) };</script>
    <script src="{{ asset('web/js/admin-exams.js') }}?v={{ @filemtime(public_path('web/js/admin-exams.js')) ?: time() }}"></script>
@endpush
