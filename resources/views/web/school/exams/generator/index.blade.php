@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-exams.css') }}?v={{ @filemtime(public_path('web/css/admin-exams.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="exams-module-page school-module-page students-page">
        <div class="exams-module-page__top school-reveal">
            @include('web.components.button', [
                'href' => route('school.exams.generator.create'),
                'text' => __('school.exams.generator.add_btn'),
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
                                <th>{{ __('school.exams.generator.paper_title') }}</th>
                                <th>{{ __('school.exams.common.class') }}</th>
                                <th>{{ __('school.exams.common.subject') }}</th>
                                <th class="text-end">{{ __('school.table.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($papers as $paper)
                                <tr>
                                    <td class="fw-semibold">{{ $paper['title'] }}</td>
                                    <td>{{ $paper['class'] }}</td>
                                    <td>{{ $paper['subject'] }}</td>
                                    <td class="text-end">
                                        @include('web.school.exams.partials.table-actions', [
                                            'deleteUrl' => route('school.exams.generator.destroy', $paper['id']),
                                        ])
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">{{ __('school.dashboard.no_data') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @include('web.school.exams.partials.pagination', ['total' => count($papers)])
            </div>
        </div>
    </div>
@endsection
