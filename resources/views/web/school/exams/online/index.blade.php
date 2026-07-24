@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-exams.css') }}?v={{ @filemtime(public_path('web/css/admin-exams.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="exams-module-page school-module-page students-page">
        <div class="exams-module-page__top school-reveal">
            @include('web.components.button', [
                'href' => route('school.exams.online.create'),
                'text' => __('school.exams.online.add_btn'),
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
                                <th>{{ __('school.exams.common.exam_name') }}</th>
                                <th>{{ __('school.exams.common.exam_code') }}</th>
                                <th>{{ __('school.exams.common.class') }}</th>
                                <th>{{ __('school.exams.common.subject') }}</th>
                                <th>{{ __('school.exams.common.date') }}</th>
                                <th>{{ __('school.exams.common.total_marks') }}</th>
                                <th>{{ __('school.exams.common.status') }}</th>
                                <th class="text-end">{{ __('school.table.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($exams as $exam)
                                <tr>
                                    <td class="fw-semibold">{{ $exam['name'] }}</td>
                                    <td>{{ $exam['code'] }}</td>
                                    <td>{{ $exam['class'] }}</td>
                                    <td>{{ $exam['subject'] }}</td>
                                    <td>{{ $exam['date'] }}<br><small class="text-muted">{{ $exam['start'] }} – {{ $exam['end'] }}</small></td>
                                    <td>{{ $exam['marks'] }}</td>
                                    <td><span class="exams-status-badge exams-status-badge--{{ str_replace('_', '-', $exam['status']) }}">{{ __('school.exams.status.' . $exam['status']) }}</span></td>
                                    <td class="text-end">
                                        @include('web.school.exams.partials.table-actions', [
                                            'deleteUrl' => route('school.exams.online.destroy', $exam['id']),
                                        ])
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">{{ __('school.dashboard.no_data') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @include('web.school.exams.partials.pagination', ['total' => count($exams)])
            </div>
        </div>
    </div>
@endsection
