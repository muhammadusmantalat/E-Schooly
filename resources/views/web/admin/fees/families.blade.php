@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-finance-modules.css') }}?v={{ @filemtime(public_path('web/css/admin-finance-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="finance-module-page admin-module-page">
        <nav class="fees-subnav admin-reveal">
            <a href="{{ route('admin.fees.index') }}" class="fees-subnav__link">{{ __('admin.fees.overview') }}</a>
            <a href="{{ route('admin.reports.index') }}" class="fees-subnav__link">{{ __('admin.fees.reports') }}</a>
            <a href="{{ route('admin.fees.families') }}" class="fees-subnav__link is-active">{{ __('admin.fees.families') }}</a>
        </nav>

        <div class="students-panel card card--flat admin-reveal" data-delay="60">
            <div class="card__body pb-0">
                <div class="fees-status-tabs" role="tablist">
                    <button type="button" class="fees-status-tab is-active" data-fee-status="all">{{ __('admin.fees.all_count', ['count' => $counts['all']]) }}</button>
                    <button type="button" class="fees-status-tab fees-status-tab--paid" data-fee-status="paid">{{ __('admin.fees.paid_count', ['count' => $counts['paid']]) }}</button>
                    <button type="button" class="fees-status-tab fees-status-tab--unpaid" data-fee-status="unpaid">{{ __('admin.fees.unpaid_count', ['count' => $counts['unpaid']]) }}</button>
                </div>
            </div>
            <div class="students-toolbar">
                <div class="students-toolbar__search students-toolbar__search--wide">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="search" class="form-control" id="feeFamiliesSearch" placeholder="{{ __('admin.fees.search_families') }}">
                </div>
                <div class="students-toolbar__actions">
                    @include('web.components.button', ['href' => '#', 'text' => __('admin.fees.export'), 'icon' => 'fa-download', 'variant' => 'outline', 'class' => 'btn-sm'])
                    <strong class="text-muted">{{ $month }}</strong>
                </div>
            </div>
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0" id="feeFamiliesTable">
                        <thead>
                            <tr>
                                <th>{{ __('admin.fees.family_name') }}</th>
                                <th>{{ __('admin.fees.phone_number') }}</th>
                                <th>{{ __('admin.students.cnic') }}</th>
                                <th>{{ __('admin.fees.collection') }}</th>
                                <th>{{ __('admin.fees.remaining') }}</th>
                                <th>{{ __('admin.table.status') }}</th>
                                <th>{{ __('admin.fees.students_col') }}</th>
                                <th>{{ __('admin.ledger.created_by') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($families as $family)
                                <tr data-status="{{ $family['status'] }}" data-search="{{ strtolower($family['name'].' '.$family['family_id'].' '.$family['phone'].' '.$family['cnic']) }}">
                                    <td>
                                        <span class="fw-semibold">{{ $family['name'] }}</span>
                                        <span class="fees-table__sub">{{ $family['family_id'] }}</span>
                                    </td>
                                    <td>{{ $family['phone'] }}</td>
                                    <td>{{ $family['cnic'] }}</td>
                                    <td>{{ number_format($family['collection'], 0) }} {{ __('admin.dashboard.currency') }}</td>
                                    <td>{{ number_format($family['remaining'], 0) }} {{ __('admin.dashboard.currency') }}</td>
                                    <td><span class="fees-badge--unpaid">{{ __('admin.fees.unpaid') }}</span></td>
                                    <td><i class="fa-solid fa-user-graduate me-1 text-muted"></i>{{ $family['students'] }}</td>
                                    <td>{{ $family['created_by'] }}</td>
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
