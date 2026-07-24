@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-finance-modules.css') }}?v={{ @filemtime(public_path('web/css/admin-finance-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    @php
        $statCards = [
            ['label' => __('school.finance.remaining'), 'value' => (int) $stats['remaining'], 'icon' => 'fa-wallet', 'tone' => 'amber'],
            ['label' => __('school.finance.collected'), 'value' => (int) $stats['collected'], 'icon' => 'fa-credit-card', 'tone' => 'green'],
            ['label' => __('school.finance.fine_pending'), 'value' => (int) $stats['fine_pending'], 'icon' => 'fa-file-invoice', 'tone' => 'blue'],
        ];
    @endphp

    <div class="students-page finance-module-page school-module-page">
        @include('web.components.students-stat-cards', ['cards' => $statCards, 'class' => 'school-reveal'])

        <div class="students-panel card card--flat school-reveal" data-delay="80">
            <div class="finance-panel__tabs-bar">
                <div class="students-panel__tabs border-0 mb-0" role="tablist">
                    <button type="button" class="students-tab is-active" data-finance-tab="fees">{{ __('school.finance.fees_tab') }}</button>
                    <button type="button" class="students-tab" data-finance-tab="fund">{{ __('school.finance.fund_tab') }}</button>
                    <button type="button" class="students-tab" data-finance-tab="pay">{{ __('school.finance.pay_tab') }}</button>
                </div>
                <select class="form-select finance-year-select">
                    @forelse (($sessions ?? collect()) as $session)
                        <option value="{{ $session->id }}" @selected($session->is_active)>{{ $session->title }}</option>
                    @empty
                        <option value="">{{ now()->year }}</option>
                    @endforelse
                </select>
            </div>
            <div class="card__body px-4 py-3" data-finance-panel="fees">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0 school-table" id="financeFeesTable">
                        <thead>
                            <tr>
                                <th>{{ __('school.finance.month') }}</th>
                                <th>{{ __('school.finance.status') }}</th>
                                <th class="text-end">{{ __('school.finance.paid') }}</th>
                                <th class="text-end">{{ __('school.finance.remaining_col') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($months as $row)
                                <tr class="school-table__row" style="--row-index: {{ $loop->index }};">
                                    <td class="fw-semibold">{{ $row['month'] }}</td>
                                    <td>
                                        <div class="finance-month-row__bar-wrap">
                                            <div class="finance-month-row__pct">{{ $row['status'] }}%</div>
                                            <div class="finance-month-row__bar">
                                                <div class="finance-month-row__bar-fill" style="width:{{ $row['status'] }}%"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-end">{{ number_format($row['paid'], 0) }} {{ $schoolCurrency ?? 'AFN' }}</td>
                                    <td class="text-end">{{ number_format($row['remaining'], 0) }} {{ $schoolCurrency ?? 'AFN' }}</td>
                                </tr>
                            @empty
                                <tr class="students-empty-row">
                                    <td colspan="4" class="text-center text-muted py-5">{{ __('school.table.no_records') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card__body p-5 text-center text-muted d-none" data-finance-panel="fund">{{ __('school.modules.coming_soon_desc') }}</div>
            <div class="card__body p-5 text-center text-muted d-none" data-finance-panel="pay">{{ __('school.modules.coming_soon_desc') }}</div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('web/js/admin-finance.js') }}?v={{ @filemtime(public_path('web/js/admin-finance.js')) ?: time() }}"></script>
@endpush
