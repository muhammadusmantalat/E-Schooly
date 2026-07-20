@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
@endpush

@section('content')
    @php
        $statCards = [
            ['label' => __('admin.staff.total_staff'), 'value' => $stats['total'] ?? 0, 'icon' => 'fa-user-graduate', 'tone' => 'blue'],
            ['label' => __('admin.staff.active_staff'), 'value' => $stats['active'] ?? 0, 'icon' => 'fa-user-gear', 'tone' => 'orange'],
            ['label' => __('admin.staff.newly_hired'), 'value' => $stats['newly_hired'] ?? 0, 'icon' => 'fa-file-circle-plus', 'tone' => 'purple'],
            ['label' => __('admin.staff.terminated'), 'value' => $stats['terminated'] ?? 0, 'icon' => 'fa-user-xmark', 'tone' => 'amber'],
        ];
    @endphp

    <div class="students-page admin-module-page">
        <div class="students-page__top admin-reveal">
            <div class="students-page__top-actions">
                @include('web.components.button', [
                    'href' => route('admin.staff-ids.index'),
                    'text' => __('admin.staff.download_id_cards'),
                    'icon' => 'fa-id-card',
                    'variant' => 'outline',
                ])
                @include('web.components.button', [
                    'href' => '#',
                    'text' => __('admin.staff.pay_staff'),
                    'variant' => 'outline',
                ])
                @include('web.components.button', [
                    'href' => route('admin.staff.create'),
                    'text' => __('admin.modules.add_staff'),
                    'icon' => 'fa-plus',
                    'variant' => 'navy',
                ])
            </div>
        </div>

        <div class="students-stats">
            @foreach ($statCards as $stat)
                <div class="students-stat students-stat--{{ $stat['tone'] }} admin-reveal" data-delay="{{ $loop->index * 80 }}">
                    <span class="students-stat__blob" aria-hidden="true"></span>
                    <span class="students-stat__icon"><i class="fa-solid {{ $stat['icon'] }}"></i></span>
                    <div class="students-stat__content">
                        <span class="students-stat__label">{{ $stat['label'] }}</span>
                        <span class="students-stat__value"><span data-counter="{{ $stat['value'] }}">0</span></span>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="students-panel card card--flat admin-reveal" data-delay="120">
            <div class="students-panel__tabs" role="tablist">
                <button type="button" class="students-tab is-active" role="tab" aria-selected="true" data-staff-tab="teachers">{{ __('admin.staff.all_teacher') }}</button>
                <button type="button" class="students-tab" role="tab" aria-selected="false" data-staff-tab="other">{{ __('admin.staff.other_staff') }}</button>
            </div>

            <div class="students-toolbar">
                <div class="students-toolbar__search students-toolbar__search--wide">
                    <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                    <input type="search" class="form-control" id="staffSearch" placeholder="{{ __('admin.staff.search_placeholder') }}">
                </div>
                <div class="students-toolbar__actions">
                    <button type="button" class="students-toolbar__btn" title="{{ __('common.buttons.filter') }}">
                        <i class="fa-solid fa-sliders"></i>
                    </button>
                </div>
            </div>

            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover students-table mb-0" id="staffTable">
                        <thead>
                            <tr>
                                <th>{{ __('admin.table.name') }}</th>
                                <th>{{ __('admin.staff.father_guardian') }}</th>
                                <th>{{ __('admin.staff.phone_number') }}</th>
                                <th>{{ __('admin.table.email') }}</th>
                                <th>{{ __('admin.staff.subject') }}</th>
                                <th>{{ __('admin.staff.pay') }}</th>
                                <th>{{ __('admin.table.role') }}</th>
                                <th>{{ __('admin.staff.cnic') }}</th>
                                <th>{{ __('admin.table.status') }}</th>
                                <th>{{ __('admin.staff.address') }}</th>
                                <th>{{ __('admin.staff.created_by') }}</th>
                                <th class="text-end">{{ __('admin.table.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($staff as $member)
                                <tr data-staff-role="{{ $member['role'] }}"
                                    data-search="{{ strtolower($member['name'].' '.$member['father'].' '.$member['phone'].' '.$member['email'].' '.$member['subject'].' '.$member['cnic']) }}">
                                    <td>
                                        <a href="{{ route('admin.staff.show', $member['id']) }}" class="students-table__name">
                                            <span class="students-table__avatar">{{ $member['initial'] }}</span>
                                            {{ $member['name'] }}
                                        </a>
                                    </td>
                                    <td>{{ $member['father'] }}</td>
                                    <td>{{ $member['phone'] }}</td>
                                    <td>{{ $member['email'] }}</td>
                                    <td>{{ $member['subject'] }}</td>
                                    <td>{{ number_format($member['pay'], 0) }} {{ __('admin.dashboard.currency') }}</td>
                                    <td>{{ $member['role'] }}</td>
                                    <td>{{ $member['cnic'] }}</td>
                                    <td>
                                        <span class="students-table__badge students-table__badge--{{ $member['status'] === 'active' ? 'active' : 'inactive' }}">
                                            {{ $member['status'] === 'active' ? __('admin.branches.active') : __('admin.branches.inactive') }}
                                        </span>
                                    </td>
                                    <td class="text-truncate" style="max-width: 180px;">{{ $member['address'] }}</td>
                                    <td>eSchool</td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.staff.show', $member['id']) }}" class="students-table__action" title="{{ __('common.buttons.edit') }}">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="12" class="text-center text-muted py-5">{{ __('admin.table.no_records') }}</td>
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
    <script src="{{ asset('web/js/admin-staff.js') }}?v={{ filemtime(public_path('web/js/admin-staff.js')) }}"></script>
@endpush
