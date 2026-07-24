@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-finance-modules.css') }}?v={{ @filemtime(public_path('web/css/admin-finance-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    @php
        $statCards = [
            ['label' => __('school.fees.total_amount'), 'value' => (int) $stats['total'], 'icon' => 'fa-wallet', 'tone' => 'blue'],
            ['label' => __('school.fees.paid_amount'), 'value' => (int) $stats['paid'], 'icon' => 'fa-circle-check', 'tone' => 'green'],
            ['label' => __('school.fees.remaining_amount'), 'value' => (int) $stats['remaining'], 'icon' => 'fa-clock', 'tone' => 'amber'],
        ];
    @endphp

    <div class="students-page finance-module-page school-module-page">
        <div class="finance-module-page__top school-reveal">
            @include('web.components.button', [
                'href' => route('school.fees.families'),
                'text' => __('school.fees.fee_families'),
                'variant' => 'outline',
            ])
            @include('web.components.button', [
                'text' => __('school.fees.print'),
                'icon' => 'fa-print',
                'variant' => 'outline',
                'type' => 'button',
                'attrs' => ['id' => 'feesPrintListBtn'],
            ])
        </div>

        @include('web.components.students-stat-cards', ['cards' => $statCards, 'class' => 'school-reveal'])

        <div class="students-panel card card--flat school-reveal" data-delay="80">
            <div class="students-toolbar">
                <div class="students-toolbar__filter">
                    <label class="students-toolbar__label" for="feeClassFilter">{{ __('school.fees.filter_class') }}</label>
                    <select id="feeClassFilter" class="form-select students-toolbar__select">
                        <option value="">{{ __('school.students.all_classes') }}</option>
                        @foreach ($classes as $class)
                            <option value="{{ $class }}">{{ $class }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="students-toolbar__search students-toolbar__search--wide">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="search" class="form-control" id="feesSearch" placeholder="{{ __('school.fees.search_placeholder') }}">
                </div>
            </div>
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0 school-table" id="feesTable">
                        <thead>
                            <tr>
                                <th>{{ __('school.table.name') }}</th>
                                <th>{{ __('school.table.phone') }}</th>
                                <th>{{ __('school.table.class') }}</th>
                                <th>{{ __('school.fees.due') }}</th>
                                <th>{{ __('school.fees.paid') }}</th>
                                <th>{{ __('school.fees.remaining') }}</th>
                                <th>{{ __('school.fees.challan') }}</th>
                                <th class="text-end">{{ __('school.fees.invoice') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($fees as $fee)
                                @php
                                    $studentId = (int) ($fee['student_id'] ?? 0);
                                    $isPaid = ($fee['challan'] ?? '') === 'paid';
                                @endphp
                                <tr class="school-table__row" style="--row-index: {{ $loop->index }};" data-class="{{ $fee['class'] }}" data-search="{{ strtolower($fee['name'].' '.$fee['family_id'].' '.$fee['phone'].' '.$fee['class']) }}">
                                    <td>
                                        <span class="fw-semibold">{{ $fee['name'] }}</span>
                                        <span class="fees-table__sub">{{ $fee['family_id'] }}</span>
                                    </td>
                                    <td>{{ $fee['phone'] }}</td>
                                    <td>{{ $fee['class'] }}</td>
                                    <td>{{ number_format($fee['due'], 0) }} {{ ($schoolCurrency ?? 'AFN') }}</td>
                                    <td>{{ number_format($fee['paid'], 0) }} {{ ($schoolCurrency ?? 'AFN') }}</td>
                                    <td>{{ number_format($fee['remaining'], 0) }} {{ ($schoolCurrency ?? 'AFN') }}</td>
                                    <td>
                                        <span class="{{ $isPaid ? 'fees-badge--paid' : 'fees-badge--pending' }}">
                                            {{ $isPaid ? __('school.fees.paid') : __('school.fees.pending') }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        @if ($studentId > 0)
                                            <a href="{{ route('school.fees.invoice.print', $studentId) }}" class="students-table__action" target="_blank" rel="noopener" title="{{ __('school.fees.print') }}">
                                                <i class="fa-solid fa-print"></i>
                                            </a>
                                            <a href="{{ route('school.fees.invoice.download', $studentId) }}" class="students-table__action" title="{{ __('school.reports.download_pdf') }}">
                                                <i class="fa-solid fa-download"></i>
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">{{ __('common.table.no_results') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('web/js/admin-fees.js') }}?v={{ @filemtime(public_path('web/js/admin-fees.js')) ?: time() }}"></script>
@endpush
