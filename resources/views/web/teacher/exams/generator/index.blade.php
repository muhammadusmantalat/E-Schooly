@extends('web.layouts.teacher')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ @filemtime(public_path('web/css/admin-students.css')) ?: time() }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-exams.css') }}?v={{ @filemtime(public_path('web/css/admin-exams.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="exams-module-page admin-module-page students-page teacher-module-page">
        <div class="exams-module-page__top admin-reveal">
            @include('web.components.button', [
                'href' => route('teacher.exams.generator.create'),
                'text' => __('teacher.exams.generator.add_btn'),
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
                                <th>{{ __('teacher.exams.common.class') }}</th>
                                <th>{{ __('teacher.exams.common.subject') }}</th>
                                <th class="text-end">{{ __('teacher.students.table.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($papers as $paper)
                                <tr>
                                    <td class="fw-semibold">{{ $paper['class'] }}</td>
                                    <td>{{ $paper['subject'] }}</td>
                                    <td class="text-end">
                                        <div class="exams-table-actions">
                                            <button type="button" class="exams-table-actions__btn"><i class="fa-solid fa-eye"></i></button>
                                            <button type="button" class="exams-table-actions__btn"><i class="fa-solid fa-download"></i></button>
                                        </div>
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
    <script src="{{ asset('web/js/admin-exams.js') }}?v={{ @filemtime(public_path('web/js/admin-exams.js')) ?: time() }}"></script>
@endpush
