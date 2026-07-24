@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-finance-modules.css') }}?v={{ @filemtime(public_path('web/css/admin-finance-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="students-page finance-module-page school-module-page">
        <div class="finance-module-page__top school-reveal">
            @include('web.components.button', [
                'href' => '#recordIncomeModal',
                'text' => __('school.ledger.record_income'),
                'icon' => 'fa-plus',
                'variant' => 'navy',
            ])
            @include('web.components.button', [
                'href' => '#recordExpenseModal',
                'text' => __('school.ledger.record_expense'),
                'icon' => 'fa-plus',
                'variant' => 'outline',
            ])
        </div>

        <div class="ledger-balance-row school-reveal">
            <div class="ledger-balance-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="ledger-balance-card__label">{{ __('school.ledger.total_balance') }}</span>
                    <span class="ledger-date-pill">
                        <i class="fa-regular fa-calendar"></i>
                        {{ $summary['date_from']->format('d') }} - {{ $summary['date_to']->format('d M Y') }}
                    </span>
                </div>
                <span class="ledger-balance-card__value">{{ number_format($summary['balance'], 0) }} {{ ($schoolCurrency ?? 'AFN') }}</span>
                <div class="ledger-mini-stats">
                    <div class="ledger-mini-stat ledger-mini-stat--income">
                        <div class="ledger-mini-stat__top"><span>{{ __('school.ledger.income') }}</span><i class="fa-solid fa-arrow-trend-up"></i></div>
                        <span class="ledger-mini-stat__value">{{ number_format($summary['income'], 0) }} {{ ($schoolCurrency ?? 'AFN') }}</span>
                    </div>
                    <div class="ledger-mini-stat ledger-mini-stat--expense">
                        <div class="ledger-mini-stat__top"><span>{{ __('school.ledger.expenses') }}</span><i class="fa-solid fa-arrow-trend-down"></i></div>
                        <span class="ledger-mini-stat__value">{{ number_format($summary['expenses'], 0) }} {{ ($schoolCurrency ?? 'AFN') }}</span>
                    </div>
                </div>
            </div>
            <div class="ledger-balance-card ledger-donut-card">
                <span class="ledger-balance-card__label">{{ __('school.ledger.total_profit') }}</span>
                <div class="ledger-donut" aria-hidden="true">
                    <svg class="ledger-donut__svg" viewBox="0 0 120 120">
                        <circle class="ledger-donut__track" cx="60" cy="60" r="46"></circle>
                        @if (!empty($charts['donut']['svg']['profit']))
                            <path class="ledger-donut__seg ledger-donut__seg--profit" d="{{ $charts['donut']['svg']['profit'] }}"></path>
                        @endif
                        @if (!empty($charts['donut']['svg']['expense']))
                            <path class="ledger-donut__seg ledger-donut__seg--expense" d="{{ $charts['donut']['svg']['expense'] }}"></path>
                        @endif
                        @if (!empty($charts['donut']['svg']['income']))
                            <path class="ledger-donut__seg ledger-donut__seg--income" d="{{ $charts['donut']['svg']['income'] }}"></path>
                        @endif
                    </svg>
                    <div class="ledger-donut__center">
                        {{ __('school.ledger.total_profit') }}
                        <strong>{{ number_format($summary['profit_total'], 0) }}</strong>
                    </div>
                </div>
                <div class="ledger-donut-legend">
                    <span>{{ __('school.ledger.profit') }} {{ number_format($charts['donut']['profit_pct'], 1) }}%</span>
                    <span>{{ __('school.ledger.expense') }} {{ number_format($charts['donut']['expense_pct'], 1) }}%</span>
                    <span>{{ __('school.ledger.income') }} {{ number_format($charts['donut']['income_pct'], 0) }}%</span>
                </div>
            </div>
        </div>

        <div class="ledger-charts-row school-reveal" data-delay="60">
            <div class="ledger-chart-card">
                <div class="ledger-chart-card__head">
                    <div>
                        <h4 class="ledger-chart-card__title">{{ __('school.ledger.yearly_expenses') }}</h4>
                        <div class="ledger-chart-card__year-row">
                            <form method="get" action="{{ route('school.ledger.index') }}" class="ledger-year-form">
                                <label class="visually-hidden" for="ledgerYearExpense">{{ __('school.ledger.year') }}</label>
                                <select class="form-select form-select-sm ledger-year-select" id="ledgerYearExpense" name="year" onchange="this.form.submit()">
                                    @foreach (($chartYears ?? [$charts['year']]) as $y)
                                        <option value="{{ $y }}" @selected((int) $charts['year'] === (int) $y)>{{ $y }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </div>
                    </div>
                    <span class="ledger-chart-card__total">
                        {{ __('school.ledger.total_expenses_label') }}:
                        {{ number_format($charts['expense']['total'], 0) }} {{ ($schoolCurrency ?? 'AFN') }}
                    </span>
                </div>
                <div class="ledger-dot-chart" data-ledger-chart="expense"
                     data-values='@json($charts['expense']['values'])'
                     data-labels='@json($charts['labels'])'
                     data-currency="{{ $schoolCurrency ?? 'AFN' }}">
                    <div class="ledger-dot-chart__y" aria-hidden="true">
                        @foreach ($charts['expense']['y_ticks'] as $tick)
                            <span>{{ $tick }}</span>
                        @endforeach
                    </div>
                    <div class="ledger-dot-chart__main">
                        <svg viewBox="0 0 400 120" preserveAspectRatio="none" aria-hidden="true">
                            <g class="ledger-dot-chart__grid" stroke="#E2E8F0" stroke-width="1">
                                <line x1="0" y1="20" x2="400" y2="20"/>
                                <line x1="0" y1="50" x2="400" y2="50"/>
                                <line x1="0" y1="80" x2="400" y2="80"/>
                                <line x1="0" y1="110" x2="400" y2="110"/>
                            </g>
                            <polyline class="ledger-dot-chart__line ledger-dot-chart__line--red" fill="none" points="{{ $charts['expense']['line'] }}"/>
                            @foreach ($charts['expense']['points'] as $point)
                                <circle class="ledger-dot-chart__point ledger-dot-chart__point--red"
                                        cx="{{ $point['x'] }}" cy="{{ $point['y'] }}" r="4"
                                        data-value="{{ $point['value'] }}"
                                        data-label="{{ $charts['labels'][$loop->index] ?? '' }}"/>
                            @endforeach
                        </svg>
                        <div class="ledger-dot-chart__months">
                            @foreach ($charts['labels'] as $label)
                                <span>{{ $label }}</span>
                            @endforeach
                        </div>
                    </div>
                    <div class="ledger-dot-chart__tooltip" hidden></div>
                </div>
            </div>
            <div class="ledger-chart-card">
                <div class="ledger-chart-card__head">
                    <div>
                        <h4 class="ledger-chart-card__title">{{ __('school.ledger.yearly_earnings') }}</h4>
                        <div class="ledger-chart-card__year-row">
                            <form method="get" action="{{ route('school.ledger.index') }}" class="ledger-year-form">
                                <label class="visually-hidden" for="ledgerYearIncome">{{ __('school.ledger.year') }}</label>
                                <select class="form-select form-select-sm ledger-year-select" id="ledgerYearIncome" name="year" onchange="this.form.submit()">
                                    @foreach (($chartYears ?? [$charts['year']]) as $y)
                                        <option value="{{ $y }}" @selected((int) $charts['year'] === (int) $y)>{{ $y }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </div>
                    </div>
                    <span class="ledger-chart-card__total">
                        {{ __('school.ledger.total_earnings_label') }}:
                        {{ number_format($charts['income']['total'], 0) }} {{ ($schoolCurrency ?? 'AFN') }}
                    </span>
                </div>
                <div class="ledger-dot-chart ledger-dot-chart--blue" data-ledger-chart="income"
                     data-values='@json($charts['income']['values'])'
                     data-labels='@json($charts['labels'])'
                     data-currency="{{ $schoolCurrency ?? 'AFN' }}">
                    <div class="ledger-dot-chart__y" aria-hidden="true">
                        @foreach ($charts['income']['y_ticks'] as $tick)
                            <span>{{ $tick }}</span>
                        @endforeach
                    </div>
                    <div class="ledger-dot-chart__main">
                        <svg viewBox="0 0 400 120" preserveAspectRatio="none" aria-hidden="true">
                            <g class="ledger-dot-chart__grid" stroke="#E2E8F0" stroke-width="1">
                                <line x1="0" y1="20" x2="400" y2="20"/>
                                <line x1="0" y1="50" x2="400" y2="50"/>
                                <line x1="0" y1="80" x2="400" y2="80"/>
                                <line x1="0" y1="110" x2="400" y2="110"/>
                            </g>
                            <polyline class="ledger-dot-chart__line ledger-dot-chart__line--blue" fill="none" points="{{ $charts['income']['line'] }}"/>
                            @foreach ($charts['income']['points'] as $point)
                                <circle class="ledger-dot-chart__point ledger-dot-chart__point--blue"
                                        cx="{{ $point['x'] }}" cy="{{ $point['y'] }}" r="4"
                                        data-value="{{ $point['value'] }}"
                                        data-label="{{ $charts['labels'][$loop->index] ?? '' }}"/>
                            @endforeach
                        </svg>
                        <div class="ledger-dot-chart__months">
                            @foreach ($charts['labels'] as $label)
                                <span>{{ $label }}</span>
                            @endforeach
                        </div>
                    </div>
                    <div class="ledger-dot-chart__tooltip" hidden></div>
                </div>
            </div>
        </div>

        <div class="students-panel card card--flat school-reveal" data-delay="120">
            <div class="students-panel__tabs" role="tablist">
                <button type="button" class="students-tab is-active" data-ledger-tab="all">{{ __('school.ledger.all') }} ({{ $counts['all'] }})</button>
                <button type="button" class="students-tab" data-ledger-tab="incoming">{{ __('school.ledger.incoming') }} ({{ $counts['incoming'] }})</button>
                <button type="button" class="students-tab" data-ledger-tab="outgoing">{{ __('school.ledger.outgoing') }} ({{ $counts['outgoing'] }})</button>
            </div>
            <div class="students-toolbar">
                <div class="students-toolbar__search students-toolbar__search--wide">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="search" class="form-control" id="ledgerSearch" placeholder="{{ __('school.ledger.search_placeholder') }}">
                </div>
            </div>
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0 school-table" id="ledgerTable">
                        <thead>
                            <tr>
                                <th>{{ __('school.table.date') }}</th>
                                <th>{{ __('school.ledger.amount') }}</th>
                                <th>{{ __('school.ledger.created_by') }}</th>
                                <th>{{ __('school.ledger.payment_type') }}</th>
                                <th>{{ __('school.table.type') }}</th>
                                <th>{{ __('school.ledger.reason') }}</th>
                                <th>{{ __('school.ledger.document') }}</th>
                                <th class="text-end">{{ __('school.table.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($transactions as $tx)
                                <tr class="school-table__row" style="--row-index: {{ $loop->index }};" data-ledger-type="{{ $tx['type'] }}" data-search="{{ strtolower($tx['date'].' '.$tx['amount'].' '.$tx['created_by'].' '.$tx['reason']) }}">
                                    <td>{{ $tx['date'] }}</td>
                                    <td class="fw-semibold">{{ number_format($tx['amount'], 0) }} {{ ($schoolCurrency ?? 'AFN') }}</td>
                                    <td>{{ $tx['created_by'] }}</td>
                                    <td><span class="ledger-payment-badge">{{ $tx['payment_type'] }}</span></td>
                                    <td><span class="ledger-type--{{ $tx['type'] }}">{{ ucfirst($tx['type']) }}</span></td>
                                    <td>{{ $tx['reason'] }}</td>
                                    <td>{{ $tx['document'] }}</td>
                                    <td class="text-end">
                                        <div class="dropdown d-inline-block">
                                            <button type="button" class="students-table__action" data-bs-toggle="dropdown" aria-expanded="false" title="{{ __('school.table.actions') }}">
                                                <i class="fa-solid fa-ellipsis-vertical"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li>
                                                    <button type="button" class="dropdown-item"
                                                        data-ledger-view
                                                        data-date="{{ $tx['date'] }}"
                                                        data-amount="{{ number_format($tx['amount'], 0) }} {{ ($schoolCurrency ?? 'AFN') }}"
                                                        data-created-by="{{ $tx['created_by'] }}"
                                                        data-payment-type="{{ $tx['payment_type'] }}"
                                                        data-type="{{ ucfirst($tx['type']) }}"
                                                        data-reason="{{ $tx['reason'] }}"
                                                        data-document="{{ $tx['document'] }}"
                                                        data-note="{{ $tx['note'] }}">
                                                        <i class="fa-solid fa-eye me-2"></i>{{ __('common.buttons.view') }}
                                                    </button>
                                                </li>
                                                <li>
                                                    <button type="button" class="dropdown-item"
                                                        data-ledger-edit
                                                        data-id="{{ $tx['id'] }}"
                                                        data-amount="{{ $tx['amount'] }}"
                                                        data-reason="{{ $tx['reason'] }}"
                                                        data-payment-type="{{ $tx['payment_type_raw'] }}"
                                                        data-type="{{ $tx['type_raw'] === 'income' ? 'incoming' : 'outgoing' }}"
                                                        data-note="{{ $tx['note'] }}"
                                                        data-update-url="{{ route('school.ledger.update', $tx['id']) }}">
                                                        <i class="fa-solid fa-pen-to-square me-2"></i>{{ __('common.buttons.edit') }}
                                                    </button>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <button type="button" class="dropdown-item text-danger"
                                                        data-delete-confirm
                                                        data-delete-url="{{ route('school.ledger.destroy', $tx['id']) }}">
                                                        <i class="fa-solid fa-trash-can me-2"></i>{{ __('common.buttons.delete') }}
                                                    </button>
                                                </li>
                                            </ul>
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

@push('modals')
    @include('web.school.ledger.partials.modals')
@endpush

@push('scripts')
    <script>
        window.ledgerMessages = { saved: @json(__('school.ledger.saved_preview')) };
        @if (session('success'))
            window.ledgerFlash = @json(session('success'));
        @endif
    </script>
    <script src="{{ asset('web/js/admin-ledger.js') }}?v={{ @filemtime(public_path('web/js/admin-ledger.js')) ?: time() }}"></script>
@endpush
