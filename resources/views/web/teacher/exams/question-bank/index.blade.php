@extends('web.layouts.teacher')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ @filemtime(public_path('web/css/admin-students.css')) ?: time() }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-exams.css') }}?v={{ @filemtime(public_path('web/css/admin-exams.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="exams-module-page school-module-page students-page teacher-module-page">
        <div class="exams-module-page__top school-reveal">
            @include('web.components.button', [
                'href' => route('teacher.exams.question-bank.create'),
                'text' => __('teacher.exams.question_bank.add_btn'),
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
                                <th>{{ __('teacher.exams.question_bank.bank_name') ?? 'Bank' }}</th>
                                <th>{{ __('teacher.exams.common.class') }}</th>
                                <th>{{ __('teacher.exams.common.subject') }}</th>
                                <th class="text-end">{{ __('teacher.students.table.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($banks as $bank)
                                <tr>
                                    <td class="fw-semibold">{{ $bank['title'] ?? $bank['class'] }}</td>
                                    <td>{{ $bank['class'] }}</td>
                                    <td>{{ $bank['subject'] }}</td>
                                    <td class="text-end">
                                        @include('web.school.exams.partials.table-actions', [
                                            'deleteUrl' => route('teacher.exams.question-bank.destroy', $bank['id']),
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
