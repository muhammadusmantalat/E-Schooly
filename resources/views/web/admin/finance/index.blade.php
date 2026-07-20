@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-finance-modules.css') }}?v={{ @filemtime(public_path('web/css/admin-finance-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    @php
        $statCards = [
            ['label' => __('admin.finance.remaining'), 'value' => (int) $stats['remaining'], 'icon' => 'fa-wallet', 'tone' => 'amber'],
            ['label' => __('admin.finance.collected'), 'value' => (int) $stats['collected'], 'icon' => 'fa-credit-card', 'tone' => 'green'],
            ['label' => __('admin.finance.fine_pending'), 'value' => (int) $stats['fine_pending'], 'icon' => 'fa-file-invoice', 'tone' => 'blue'],
        ];
    @endphp

    <div class="students-page finance-module-page admin-module-page">
        @include('web.components.students-stat-cards', ['cards' => $statCards, 'class' => 'admin-reveal'])

        <div class="students-panel card card--flat admin-reveal" data-delay="80">
            <div class="finance-panel__tabs-bar">
                <div class="students-panel__tabs border-0 mb-0" role="tablist">
                    <button type="button" class="students-tab is-active" data-finance-tab="fees">{{ __('admin.finance.fees_tab') }}</button>
                    <button type="button" class="students-tab" data-finance-tab="fund">{{ __('admin.finance.fund_tab') }}</button>
                    <button type="button" class="students-tab" data-finance-tab="pay">{{ __('admin.finance.pay_tab') }}</button>
                </div>
                <select class="form-select finance-year-select">
                    <option>2025</option>
                    <option>2024</option>
                </select>
            </div>
            <div class="card__body px-4 py-3" data-finance-panel="fees">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 admin-table">
                        <thead>
                            <tr>
                                <th>{{ __('admin.finance.month') }}</th>
                                <th>{{ __('admin.finance.status') }}</th>
                                <th class="text-end">{{ __('admin.finance.paid') }}</th>
                                <th class="text-end">{{ __('admin.finance.remaining_col') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($months as $row)
                                <tr class="admin-table__row" style="--row-index: {{ $loop->index }};">
                                    <td colspan="4" class="p-0">
                                        <div class="finance-month-row">
                                            <span class="finance-month-row__name">{{ $row['month'] }}</span>
                                            <div class="finance-month-row__bar-wrap">
                                                <div class="finance-month-row__pct">{{ $row['status'] }}%</div>
                                                <div class="finance-month-row__bar"><div class="finance-month-row__bar-fill" style="width:{{ $row['status'] }}%"></div></div>
                                            </div>
                                            <span class="finance-month-row__paid">{{ number_format($row['paid'], 0) }} {{ __('admin.dashboard.currency') }}</span>
                                            <span class="finance-month-row__remaining">{{ number_format($row['remaining'], 0) }} {{ __('admin.dashboard.currency') }}</span>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card__body p-5 text-center text-muted d-none" data-finance-panel="fund">{{ __('admin.modules.coming_soon_desc') }}</div>
            <div class="card__body p-5 text-center text-muted d-none" data-finance-panel="pay">{{ __('admin.modules.coming_soon_desc') }}</div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('web/js/admin-finance.js') }}?v={{ @filemtime(public_path('web/js/admin-finance.js')) ?: time() }}"></script>
@endpush
