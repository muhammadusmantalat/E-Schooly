@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-exams.css') }}?v={{ @filemtime(public_path('web/css/admin-exams.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="exams-module-page school-module-page students-page">
        <div class="exams-module-page__top school-reveal">
            @include('web.components.button', [
                'href' => route('school.exams.question-bank.create'),
                'text' => __('school.exams.question_bank.add_btn'),
                'icon' => 'fa-plus',
                'variant' => 'navy',
            ])
        </div>

        <form class="exams-filter-bar school-reveal mb-3" method="GET" action="{{ route('school.exams.question-bank.index') }}">
            <div class="row g-3 align-items-end">
                <div class="col-md-6">
                    <label class="form-label" for="bank_q">{{ __('school.exams.common.search') }}</label>
                    <div class="input-group">
                        <input type="search" class="form-control" id="bank_q" name="q" value="{{ request('q') }}" placeholder="{{ __('school.exams.question_bank.bank_name') }}">
                        <button type="submit" class="btn btn-navy">{{ __('school.exams.common.filter') }}</button>
                    </div>
                </div>
            </div>
        </form>

        <div class="students-panel card card--flat school-reveal" data-delay="60">
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0 school-table">
                        <thead>
                            <tr>
                                <th>{{ __('school.exams.question_bank.bank_name') }}</th>
                                <th>{{ __('school.exams.common.class') }}</th>
                                <th>{{ __('school.exams.common.subject') }}</th>
                                <th class="text-end">{{ __('school.table.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($banks as $bank)
                                <tr>
                                    <td class="fw-semibold">{{ $bank['title'] }}</td>
                                    <td>{{ $bank['class'] }}</td>
                                    <td>{{ $bank['subject'] }}</td>
                                    <td class="text-end">
                                        @include('web.school.exams.partials.table-actions', [
                                            'deleteUrl' => route('school.exams.question-bank.destroy', $bank['id']),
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
                @include('web.school.exams.partials.pagination', ['total' => count($banks)])
            </div>
        </div>
    </div>
@endsection
