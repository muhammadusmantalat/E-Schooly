@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-finance-modules.css') }}?v={{ @filemtime(public_path('web/css/admin-finance-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="students-page finance-module-page admin-module-page">
        <div class="finance-module-page__top admin-reveal">
            @include('web.components.button', [
                'href' => '#recordIncomeModal',
                'text' => __('admin.ledger.record_income'),
                'icon' => 'fa-plus',
                'variant' => 'navy',
            ])
            @include('web.components.button', [
                'href' => '#recordExpenseModal',
                'text' => __('admin.ledger.record_expense'),
                'icon' => 'fa-plus',
                'variant' => 'outline',
            ])
        </div>

        <div class="ledger-balance-row admin-reveal">
            <div class="ledger-balance-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="ledger-balance-card__label">{{ __('admin.ledger.total_balance') }}</span>
                    <span class="ledger-date-pill"><i class="fa-regular fa-calendar"></i> 01 - 18 Feb 2026</span>
                </div>
                <span class="ledger-balance-card__value">{{ number_format($summary['balance'], 0) }} {{ __('admin.dashboard.currency') }}</span>
                <div class="ledger-mini-stats">
                    <div class="ledger-mini-stat ledger-mini-stat--income">
                        <div class="ledger-mini-stat__top"><span>{{ __('admin.ledger.income') }}</span><i class="fa-solid fa-arrow-trend-up"></i></div>
                        <span class="ledger-mini-stat__value">{{ number_format($summary['income'], 0) }} {{ __('admin.dashboard.currency') }}</span>
                    </div>
                    <div class="ledger-mini-stat ledger-mini-stat--expense">
                        <div class="ledger-mini-stat__top"><span>{{ __('admin.ledger.expenses') }}</span><i class="fa-solid fa-arrow-trend-down"></i></div>
                        <span class="ledger-mini-stat__value">{{ number_format($summary['expenses'], 0) }} {{ __('admin.dashboard.currency') }}</span>
                    </div>
                </div>
            </div>
            <div class="ledger-balance-card ledger-donut-card">
                <span class="ledger-balance-card__label">{{ __('admin.ledger.total_profit') }}</span>
                <div class="ledger-donut">
                    <div class="ledger-donut__center">{{ __('admin.ledger.total_profit') }}<strong>{{ number_format($summary['profit_total'], 0) }}</strong></div>
                </div>
                <div class="ledger-donut-legend">
                    <span>{{ __('admin.ledger.profit') }}</span>
                    <span>{{ __('admin.ledger.expense') }}</span>
                    <span>{{ __('admin.ledger.income') }}</span>
                </div>
            </div>
        </div>

        <div class="ledger-charts-row admin-reveal" data-delay="60">
            <div class="ledger-chart-card">
                <div class="ledger-chart-card__head">
                    <div>
                        <h4 class="ledger-chart-card__title">{{ __('admin.ledger.yearly_expenses') }}</h4>
                        <p class="ledger-chart-card__sub">2026</p>
                    </div>
                    <span class="ledger-chart-card__total">{{ __('admin.ledger.total_expenses_label') }}: $64,522.24</span>
                </div>
                <div class="ledger-area-chart">
                    <svg viewBox="0 0 400 120" preserveAspectRatio="none"><path d="M0,80 Q100,20 200,60 T400,40 L400,120 L0,120 Z" fill="rgba(239,68,68,0.25)" stroke="#EF4444" stroke-width="2"/></svg>
                </div>
            </div>
            <div class="ledger-chart-card">
                <div class="ledger-chart-card__head">
                    <div>
                        <h4 class="ledger-chart-card__title">{{ __('admin.ledger.yearly_earnings') }}</h4>
                        <p class="ledger-chart-card__sub">2026</p>
                    </div>
                    <span class="ledger-chart-card__total">{{ __('admin.ledger.total_earnings_label') }}: $64,522.24</span>
                </div>
                <div class="ledger-area-chart ledger-area-chart--blue">
                    <svg viewBox="0 0 400 120" preserveAspectRatio="none"><path d="M0,90 Q100,30 200,70 T400,30 L400,120 L0,120 Z" fill="rgba(37,99,235,0.2)" stroke="#2563EB" stroke-width="2"/></svg>
                </div>
            </div>
        </div>

        <div class="students-panel card card--flat admin-reveal" data-delay="120">
            <div class="students-panel__tabs" role="tablist">
                <button type="button" class="students-tab is-active" data-ledger-tab="all">{{ __('admin.ledger.all') }} ({{ $counts['all'] }})</button>
                <button type="button" class="students-tab" data-ledger-tab="incoming">{{ __('admin.ledger.incoming') }} ({{ $counts['incoming'] }})</button>
                <button type="button" class="students-tab" data-ledger-tab="outgoing">{{ __('admin.ledger.outgoing') }} ({{ $counts['outgoing'] }})</button>
            </div>
            <div class="students-toolbar">
                <div class="students-toolbar__search students-toolbar__search--wide">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="search" class="form-control" id="ledgerSearch" placeholder="{{ __('admin.ledger.search_placeholder') }}">
                </div>
            </div>
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0 admin-table" id="ledgerTable">
                        <thead>
                            <tr>
                                <th>{{ __('admin.table.date') }}</th>
                                <th>{{ __('admin.ledger.amount') }}</th>
                                <th>{{ __('admin.ledger.created_by') }}</th>
                                <th>{{ __('admin.ledger.payment_type') }}</th>
                                <th>{{ __('admin.table.type') }}</th>
                                <th>{{ __('admin.ledger.reason') }}</th>
                                <th>{{ __('admin.ledger.document') }}</th>
                                <th class="text-end">{{ __('admin.table.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($transactions as $tx)
                                <tr class="admin-table__row" style="--row-index: {{ $loop->index }};" data-ledger-type="{{ $tx['type'] }}" data-search="{{ strtolower($tx['date'].' '.$tx['amount'].' '.$tx['created_by'].' '.$tx['reason']) }}">
                                    <td>{{ $tx['date'] }}</td>
                                    <td class="fw-semibold">{{ number_format($tx['amount'], 0) }} {{ __('admin.dashboard.currency') }}</td>
                                    <td>{{ $tx['created_by'] }}</td>
                                    <td><span class="ledger-payment-badge">{{ $tx['payment_type'] }}</span></td>
                                    <td><span class="ledger-type--{{ $tx['type'] }}">{{ ucfirst($tx['type']) }}</span></td>
                                    <td>{{ $tx['reason'] }}</td>
                                    <td>{{ $tx['document'] }}</td>
                                    <td class="text-end"><button type="button" class="students-table__action"><i class="fa-solid fa-ellipsis-vertical"></i></button></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('modals')
    @include('web.admin.ledger.partials.modals')
@endpush

@push('scripts')
    <script>window.ledgerMessages = { saved: @json(__('admin.ledger.saved_preview')) };</script>
    <script src="{{ asset('web/js/admin-ledger.js') }}?v={{ @filemtime(public_path('web/js/admin-ledger.js')) ?: time() }}"></script>
@endpush
