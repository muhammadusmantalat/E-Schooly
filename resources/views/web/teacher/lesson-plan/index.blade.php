@extends('web.layouts.teacher')

@push('styles')
    <link href="{{ asset('web/css/teacher-modules.css') }}?v={{ @filemtime(public_path('web/css/teacher-modules.css')) ?: time() }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-timetable.css') }}?v={{ @filemtime(public_path('web/css/admin-timetable.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="teacher-module-page school-module-page">
        <div class="d-flex justify-content-end school-reveal mb-3">
            <a href="{{ route('teacher.timetable.index') }}" class="btn btn-outline-secondary btn-sm me-2"><i class="fa-solid fa-calendar-days me-1"></i>{{ __('teacher.timetable.title') }}</a>
            @include('web.components.button', ['href' => route('teacher.lesson-plan.create'), 'text' => __('teacher.lesson_plan.add_plan'), 'icon' => 'fa-plus', 'variant' => 'navy'])
        </div>

        <div class="students-panel card card--flat school-reveal" data-delay="60">
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0 school-table">
                        <thead>
                            <tr>
                                <th>{{ __('teacher.lesson_plan.topic') }}</th>
                                <th>{{ __('teacher.lesson_plan.chapter') }}</th>
                                <th>{{ __('teacher.classes.class') }}</th>
                                <th>{{ __('teacher.classes.subject') }}</th>
                                <th>{{ __('teacher.lesson_plan.date') }}</th>
                                <th>{{ __('teacher.students.table.status') }}</th>
                                <th class="text-end">{{ __('teacher.students.table.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($plans as $plan)
                                <tr>
                                    <td class="fw-semibold">{{ $plan['topic'] }}</td>
                                    <td>{{ $plan['chapter'] }}</td>
                                    <td>{{ $plan['class'] }}</td>
                                    <td>{{ $plan['subject'] }}</td>
                                    <td>{{ $plan['date'] }}</td>
                                    <td><span class="timetable-status-badge timetable-status-badge--{{ str_replace('_', '-', $plan['status']) }}">{{ __('teacher.lesson_plan.status.' . $plan['status']) }}</span></td>
                                    <td class="text-end">
                                        <a href="{{ route('teacher.lesson-plan.show', $plan['id']) }}" class="btn btn-sm btn-outline-primary">{{ __('teacher.lesson_plan.view') }}</a>
                                        @if (in_array($plan['status'], ['draft', 'rejected', 'changes_requested'], true))
                                            <a href="{{ route('teacher.lesson-plan.edit', $plan['id']) }}" class="btn btn-sm btn-outline-dark">{{ __('teacher.lesson_plan.edit') }}</a>
                                        @endif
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
