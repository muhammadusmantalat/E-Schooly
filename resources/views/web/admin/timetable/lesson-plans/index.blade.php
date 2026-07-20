@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-timetable.css') }}?v={{ @filemtime(public_path('web/css/admin-timetable.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="timetable-module-page admin-module-page students-page">
        @php
            $statCards = [
                ['label' => __('admin.timetable.lesson_plans.pending'), 'value' => $stats['pending'], 'icon' => 'fa-inbox', 'tone' => 'blue'],
                ['label' => __('admin.timetable.lesson_plans.under_review'), 'value' => $stats['under_review'], 'icon' => 'fa-eye', 'tone' => 'orange'],
                ['label' => __('admin.timetable.lesson_plans.approved'), 'value' => $stats['approved'], 'icon' => 'fa-circle-check', 'tone' => 'green'],
            ];
        @endphp
        @include('web.components.students-stat-cards', ['cards' => $statCards, 'columns' => 3, 'class' => 'admin-reveal mb-4'])

        <div class="students-panel card card--flat admin-reveal" data-delay="60">
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0 admin-table">
                        <thead>
                            <tr>
                                <th>{{ __('admin.timetable.teacher') }}</th>
                                <th>{{ __('admin.timetable.class') }}</th>
                                <th>{{ __('admin.timetable.subject') }}</th>
                                <th>{{ __('admin.timetable.lesson_plans.topic') }}</th>
                                <th>{{ __('admin.timetable.lesson_plans.chapter') }}</th>
                                <th>{{ __('admin.timetable.date') }}</th>
                                <th>{{ __('admin.table.status') }}</th>
                                <th class="text-end">{{ __('admin.table.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($plans as $plan)
                                <tr>
                                    <td class="fw-semibold">{{ $plan['teacher'] }}</td>
                                    <td>{{ $plan['class'] }}</td>
                                    <td>{{ $plan['subject'] }}</td>
                                    <td>{{ $plan['topic'] }}</td>
                                    <td>{{ $plan['chapter'] }}</td>
                                    <td>{{ $plan['date'] }}</td>
                                    <td><span class="timetable-status-badge timetable-status-badge--{{ str_replace('_', '-', $plan['status']) }}">{{ __('admin.timetable.lesson_plans.status.' . $plan['status']) }}</span></td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.timetable.lesson-plans.show', $plan['id']) }}" class="btn btn-sm btn-outline-primary">{{ __('admin.timetable.lesson_plans.review') }}</a>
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
    <script src="{{ asset('web/js/admin-timetable.js') }}?v={{ @filemtime(public_path('web/js/admin-timetable.js')) ?: time() }}"></script>
@endpush
