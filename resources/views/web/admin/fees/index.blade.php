@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-finance-modules.css') }}?v={{ @filemtime(public_path('web/css/admin-finance-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    @php
        $statCards = [
            ['label' => __('admin.fees.total_amount'), 'value' => (int) $stats['total'], 'icon' => 'fa-wallet', 'tone' => 'blue'],
            ['label' => __('admin.fees.paid_amount'), 'value' => (int) $stats['paid'], 'icon' => 'fa-circle-check', 'tone' => 'green'],
            ['label' => __('admin.fees.remaining_amount'), 'value' => (int) $stats['remaining'], 'icon' => 'fa-clock', 'tone' => 'amber'],
        ];
    @endphp

    <div class="students-page finance-module-page admin-module-page">
        <div class="finance-module-page__top admin-reveal">
            @include('web.components.button', [
                'href' => route('admin.fees.families'),
                'text' => __('admin.fees.fee_families'),
                'variant' => 'outline',
            ])
            @include('web.components.button', [
                'href' => '#',
                'text' => __('admin.fees.print'),
                'icon' => 'fa-print',
                'variant' => 'outline',
            ])
        </div>

        @include('web.components.students-stat-cards', ['cards' => $statCards, 'class' => 'admin-reveal'])

        <div class="students-panel card card--flat admin-reveal" data-delay="80">
            <div class="students-toolbar">
                <div class="students-toolbar__filter">
                    <label class="students-toolbar__label" for="feeClassFilter">{{ __('admin.fees.filter_class') }}</label>
                    <select id="feeClassFilter" class="form-select students-toolbar__select">
                        <option value="">{{ __('admin.students.all_classes') }}</option>
                        @foreach ($classes as $class)
                            <option value="{{ $class }}">{{ $class }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="students-toolbar__search students-toolbar__search--wide">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="search" class="form-control" id="feesSearch" placeholder="{{ __('admin.fees.search_placeholder') }}">
                </div>
            </div>
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0 admin-table" id="feesTable">
                        <thead>
                            <tr>
                                <th>{{ __('admin.table.name') }}</th>
                                <th>{{ __('admin.table.phone') }}</th>
                                <th>{{ __('admin.table.class') }}</th>
                                <th>{{ __('admin.fees.due') }}</th>
                                <th>{{ __('admin.fees.paid') }}</th>
                                <th>{{ __('admin.fees.remaining') }}</th>
                                <th>{{ __('admin.fees.challan') }}</th>
                                <th class="text-end">{{ __('admin.fees.invoice') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($fees as $fee)
                                <tr class="admin-table__row" style="--row-index: {{ $loop->index }};" data-class="{{ $fee['class'] }}" data-search="{{ strtolower($fee['name'].' '.$fee['family_id'].' '.$fee['phone'].' '.$fee['class']) }}">
                                    <td>
                                        <span class="fw-semibold">{{ $fee['name'] }}</span>
                                        <span class="fees-table__sub">{{ $fee['family_id'] }}</span>
                                    </td>
                                    <td>{{ $fee['phone'] }}</td>
                                    <td>{{ $fee['class'] }}</td>
                                    <td>{{ number_format($fee['due'], 0) }} {{ __('admin.dashboard.currency') }}</td>
                                    <td>{{ number_format($fee['paid'], 0) }} {{ __('admin.dashboard.currency') }}</td>
                                    <td>{{ number_format($fee['remaining'], 0) }} {{ __('admin.dashboard.currency') }}</td>
                                    <td><span class="fees-badge--pending">{{ __('admin.fees.pending') }}</span></td>
                                    <td class="text-end">
                                        <button type="button" class="students-table__action"><i class="fa-solid fa-print"></i></button>
                                        <button type="button" class="students-table__action"><i class="fa-solid fa-download"></i></button>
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
    <script src="{{ asset('web/js/admin-fees.js') }}?v={{ @filemtime(public_path('web/js/admin-fees.js')) ?: time() }}"></script>
@endpush
