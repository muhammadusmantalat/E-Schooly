@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-staff-show.css') }}?v={{ @filemtime(public_path('web/css/admin-staff-show.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="staff-detail-page admin-module-page" id="staffDetailPage"
         data-currency="{{ __('admin.dashboard.currency') }}"
         data-staff-name="{{ $staff->name }}">
        <div class="staff-detail__header admin-reveal">
            <div class="staff-detail__profile">
                <span class="staff-detail__avatar">{{ $staff->initial }}</span>
                <div>
                    <h2 class="staff-detail__name">{{ $staff->name }} <small>({{ ucfirst($staff->role) }})</small></h2>
                </div>
            </div>
            <div class="staff-detail__header-actions">
                <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#terminateStaffModal">
                    <i class="fa-solid fa-trash me-1"></i>{{ __('admin.staff.terminate') }}
                </button>
                <a href="{{ route('admin.staff.create') }}" class="btn btn-navy btn-sm">
                    <i class="fa-solid fa-pen me-1"></i>{{ __('admin.staff.edit_detail') }}
                </a>
                <label class="staff-detail__performer">
                    <input type="checkbox">
                    <span>{{ __('admin.staff.best_performer') }}</span>
                </label>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-xl-8">
                <div class="students-panel card card--flat admin-reveal" data-delay="60">
                    <div class="students-panel__tabs" role="tablist">
                        <button type="button" class="students-tab is-active" data-staff-detail-tab="transactions">{{ __('admin.staff.transactions') }}</button>
                        <button type="button" class="students-tab" data-staff-detail-tab="activities">{{ __('admin.staff.activities') }}</button>
                        <button type="button" class="students-tab" data-staff-detail-tab="attendance">{{ __('admin.staff.attendance') }}</button>
                    </div>

                    <div class="staff-detail__toolbar">
                        <div class="staff-detail__date-range">
                            <i class="fa-regular fa-calendar"></i>
                            <span>14 - 24 Feb 2024</span>
                        </div>
                        <div class="students-toolbar__search">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="search" class="form-control" placeholder="{{ __('common.buttons.search') ?? 'Search...' }}">
                        </div>
                    </div>

                    <div class="card__body p-0" data-staff-detail-panel="transactions">
                        <div class="table-wrapper border-0">
                            <table class="table table-hover mb-0" id="staffTransactionsTable">
                                <thead>
                                    <tr>
                                        <th>{{ __('admin.staff.created_by') }}</th>
                                        <th>{{ __('admin.table.amount') }}</th>
                                        <th>{{ __('admin.staff.reason') }}</th>
                                        <th>{{ __('admin.table.type') }}</th>
                                        <th>{{ __('admin.staff.document') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($transactions as $tx)
                                        <tr>
                                            <td>{{ $tx['created_by'] }}</td>
                                            <td><span class="staff-detail__amount staff-detail__amount--{{ $tx['amount_tone'] }}">{{ $tx['amount'] }}</span></td>
                                            <td>{{ $tx['reason'] }}</td>
                                            <td>{{ $tx['type'] }}</td>
                                            <td>{{ $tx['document'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="card__body p-5 text-center text-muted d-none" data-staff-detail-panel="activities">
                        {{ __('admin.modules.coming_soon_desc') }}
                    </div>
                    <div class="card__body p-5 text-center text-muted d-none" data-staff-detail-panel="attendance">
                        {{ __('admin.modules.coming_soon_desc') }}
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="staff-detail__balance admin-reveal" data-delay="80">
                    <span class="staff-detail__balance-label">{{ __('admin.staff.current_balance') }}</span>
                    <span class="staff-detail__balance-value" id="staffBalanceValue">{{ number_format($staff->balance, 0) }} {{ __('admin.dashboard.currency') }}</span>
                    <div class="staff-detail__balance-actions">
                        <button type="button" class="btn btn-outline-light btn-sm" data-bs-toggle="modal" data-bs-target="#takeMoneyModal">- {{ __('admin.staff.take_money') }}</button>
                        <button type="button" class="btn btn-outline-light btn-sm" data-bs-toggle="modal" data-bs-target="#giveMoneyModal">+ {{ __('admin.staff.give_money') }}</button>
                    </div>
                </div>

                <div class="staff-detail__info card card--flat admin-reveal" data-delay="120">
                    <div class="card__body">
                        <ul class="staff-detail__meta">
                            <li><span>{{ __('admin.staff.full_name') }}</span><strong>{{ $staff->name }}</strong></li>
                            <li><span>{{ __('admin.staff.father_name') }}</span><strong>{{ $staff->father }}</strong></li>
                            <li><span>{{ __('admin.staff.whatsapp_number') }}</span><strong>{{ $staff->whatsapp }}</strong></li>
                            <li><span>{{ __('admin.staff.phone_number') }}</span><strong>{{ $staff->phone }}</strong></li>
                            <li><span>{{ __('admin.staff.cnic') }}</span><strong>{{ $staff->cnic }}</strong></li>
                            <li><span>{{ __('admin.staff.pay') }}</span><strong>{{ number_format($staff->pay, 0) }} {{ __('admin.dashboard.currency') }}</strong></li>
                            <li><span>{{ __('admin.staff.subject') }}</span><strong>{{ $staff->subject }}</strong></li>
                            <li><span>{{ __('admin.staff.address') }}</span><strong>{{ $staff->address }}</strong></li>
                            <li><span>{{ __('admin.staff.note_optional') }}</span><strong>{{ $staff->note }}</strong></li>
                            <li><span>{{ __('admin.staff.class_teacher_label') }}</span><strong>{{ $staff->class_teacher }}</strong></li>
                            <li><span>{{ __('admin.staff.subjects') }}</span><strong>{{ $staff->subjects }}</strong></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('modals')
    @include('web.admin.staff.partials.modals', ['staff' => $staff])
@endpush

@push('scripts')
    <script>
        window.staffModalMessages = {
            saved: @json(__('admin.staff.saved_preview')),
            paymentRecorded: @json(__('admin.staff.payment_recorded')),
        };
    </script>
    <script src="{{ asset('web/js/admin-staff-modals.js') }}?v={{ @filemtime(public_path('web/js/admin-staff-modals.js')) ?: time() }}"></script>
@endpush
