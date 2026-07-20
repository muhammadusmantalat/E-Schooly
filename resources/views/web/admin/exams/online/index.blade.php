@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-exams.css') }}?v={{ @filemtime(public_path('web/css/admin-exams.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="exams-module-page admin-module-page students-page">
        <div class="exams-module-page__top admin-reveal">
            @include('web.components.button', [
                'href' => route('admin.exams.online.create'),
                'text' => __('admin.exams.online.add_btn'),
                'icon' => 'fa-plus',
                'variant' => 'navy',
            ])
        </div>

        <div class="students-panel card card--flat admin-reveal" data-delay="60">
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0 admin-table">
                        <thead>
                            <tr>
                                <th>{{ __('admin.exams.common.exam_name') }}</th>
                                <th>{{ __('admin.exams.common.exam_code') }}</th>
                                <th>{{ __('admin.exams.common.class') }}</th>
                                <th>{{ __('admin.exams.common.subject') }}</th>
                                <th>{{ __('admin.exams.common.date') }}</th>
                                <th>{{ __('admin.exams.common.total_marks') }}</th>
                                <th>{{ __('admin.exams.common.status') }}</th>
                                <th class="text-end">{{ __('admin.table.actions') }}</th>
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
                                    <td>{{ $exam['marks'] }}</td>
                                    <td><span class="exams-status-badge exams-status-badge--{{ str_replace('_', '-', $exam['status']) }}">{{ __('admin.exams.status.' . $exam['status']) }}</span></td>
                                    <td class="text-end">@include('web.admin.exams.partials.table-actions')</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @include('web.admin.exams.partials.pagination', ['total' => count($exams)])
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>window.examsMessages = { saved: @json(__('admin.exams.saved_preview')), confirm_delete: @json(__('common.messages.confirm_delete')) };</script>
    <script src="{{ asset('web/js/admin-exams.js') }}?v={{ @filemtime(public_path('web/js/admin-exams.js')) ?: time() }}"></script>
@endpush
