@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-finance-modules.css') }}?v={{ @filemtime(public_path('web/css/admin-finance-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="finance-module-page school-module-page">
        <nav class="fees-subnav school-reveal">
            <a href="{{ route('school.fees.index') }}" class="fees-subnav__link">{{ __('school.fees.overview') }}</a>
            <a href="{{ route('school.reports.index') }}" class="fees-subnav__link">{{ __('school.fees.reports') }}</a>
            <a href="{{ route('school.fees.families') }}" class="fees-subnav__link is-active">{{ __('school.fees.families') }}</a>
        </nav>

        <div class="students-panel card card--flat school-reveal" data-delay="60">
            <div class="card__body pb-0">
                <div class="fees-status-tabs" role="tablist">
                    <button type="button" class="fees-status-tab is-active" data-fee-status="all">{{ __('school.fees.all_count', ['count' => $counts['all']]) }}</button>
                    <button type="button" class="fees-status-tab fees-status-tab--paid" data-fee-status="paid">{{ __('school.fees.paid_count', ['count' => $counts['paid']]) }}</button>
                    <button type="button" class="fees-status-tab fees-status-tab--unpaid" data-fee-status="unpaid">{{ __('school.fees.unpaid_count', ['count' => $counts['unpaid']]) }}</button>
                </div>
            </div>
            <div class="students-toolbar">
                <div class="students-toolbar__search students-toolbar__search--wide">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="search" class="form-control" id="feeFamiliesSearch" placeholder="{{ __('school.fees.search_families') }}">
                </div>
                <div class="students-toolbar__actions">
                    @include('web.components.button', ['href' => '#', 'text' => __('school.fees.export'), 'icon' => 'fa-download', 'variant' => 'outline', 'class' => 'btn-sm'])
                    <strong class="text-muted">{{ $month }}</strong>
                </div>
            </div>
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0" id="feeFamiliesTable">
                        <thead>
                            <tr>
                                <th>{{ __('school.fees.family_name') }}</th>
                                <th>{{ __('school.fees.phone_number') }}</th>
                                <th>{{ __('school.students.cnic') }}</th>
                                <th>{{ __('school.fees.collection') }}</th>
                                <th>{{ __('school.fees.remaining') }}</th>
                                <th>{{ __('school.table.status') }}</th>
                                <th>{{ __('school.fees.students_col') }}</th>
                                <th>{{ __('school.ledger.created_by') }}</th>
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
                                    <td>{{ number_format($family['collection'], 0) }} {{ ($schoolCurrency ?? 'AFN') }}</td>
                                    <td>{{ number_format($family['remaining'], 0) }} {{ ($schoolCurrency ?? 'AFN') }}</td>
                                    <td><span class="fees-badge--unpaid">{{ __('school.fees.unpaid') }}</span></td>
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
