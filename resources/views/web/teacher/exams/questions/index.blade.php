@extends('web.layouts.teacher')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ @filemtime(public_path('web/css/admin-students.css')) ?: time() }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-exams.css') }}?v={{ @filemtime(public_path('web/css/admin-exams.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="exams-module-page school-module-page students-page teacher-module-page">
        <div class="exams-module-page__top school-reveal">
            @include('web.components.button', [
                'href' => route('teacher.exams.questions.create'),
                'text' => __('teacher.exams.questions.add_btn'),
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
                                <th>{{ __('teacher.exams.common.type') }}</th>
                                <th>{{ __('teacher.exams.common.question') }}</th>
                                <th>{{ __('teacher.exams.common.class') }}</th>
                                <th>{{ __('teacher.exams.common.section') }}</th>
                                <th>{{ __('teacher.exams.common.chapter') }}</th>
                                <th>{{ __('teacher.exams.common.marks') }}</th>
                                <th class="text-end">{{ __('teacher.students.table.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($questions as $row)
                                <tr>
                                    <td><span class="badge bg-light text-dark border">{{ $row['type'] }}</span></td>
                                    <td class="fw-semibold exams-question-text" title="{{ $row['question'] }}">{{ $row['question'] }}</td>
                                    <td>{{ $row['class'] }}</td>
                                    <td>{{ $row['section'] }}</td>
                                    <td>{{ $row['chapter'] }}</td>
                                    <td>{{ $row['marks'] }}</td>
                                    <td class="text-end">
                                        @include('web.school.exams.partials.table-actions', [
                                            'editUrl' => route('teacher.exams.questions.edit', $row['id']),
                                            'deleteUrl' => route('teacher.exams.questions.destroy', $row['id']),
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
    <div class="toast-container position-fixed bottom-0 end-0 p-3" id="examsToastContainer" aria-live="polite"></div>
@endsection

@push('scripts')
    <script>window.examsMessages = { saved: @json(__('teacher.exams.saved_preview')), confirm_delete: @json(__('common.messages.confirm_delete')) };</script>
    <script src="{{ asset('web/js/admin-exams.js') }}?v={{ @filemtime(public_path('web/js/admin-exams.js')) ?: time() }}"></script>
@endpush
