@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
@endpush

@section('content')
    @php
        $statCards = [
            ['label' => __('school.staff.total_staff'), 'value' => $stats['total'] ?? 0, 'icon' => 'fa-user-graduate', 'tone' => 'blue'],
            ['label' => __('school.staff.active_staff'), 'value' => $stats['active'] ?? 0, 'icon' => 'fa-user-gear', 'tone' => 'orange'],
            ['label' => __('school.staff.newly_hired'), 'value' => $stats['newly_hired'] ?? 0, 'icon' => 'fa-file-circle-plus', 'tone' => 'purple'],
            ['label' => __('school.staff.terminated'), 'value' => $stats['terminated'] ?? 0, 'icon' => 'fa-user-xmark', 'tone' => 'amber'],
        ];
    @endphp

    <div class="students-page school-module-page">
        <div class="students-page__top school-reveal">
            <div class="students-page__top-actions">
                @include('web.components.button', [
                    'href' => route('school.staff-ids.index'),
                    'text' => __('school.staff.download_id_cards'),
                    'icon' => 'fa-id-card',
                    'variant' => 'outline',
                ])
                @include('web.components.button', [
                    'href' => '#',
                    'text' => __('school.staff.pay_staff'),
                    'variant' => 'outline',
                    'module' => 'staff',
                    'ability' => 'edit',
                ])
                @include('web.components.button', [
                    'href' => route('school.staff.create'),
                    'text' => __('school.modules.add_staff'),
                    'icon' => 'fa-plus',
                    'variant' => 'navy',
                    'module' => 'staff',
                    'ability' => 'create',
                ])
            </div>
        </div>

        @include('web.components.students-stat-cards', ['cards' => $statCards, 'class' => 'school-reveal'])

        <div class="students-panel card card--flat school-reveal" data-delay="120">
            <div class="students-panel__tabs" role="tablist">
                <button type="button" class="students-tab is-active" role="tab" aria-selected="true" data-staff-tab="all">{{ __('school.staff.all_staff') }}</button>
                <button type="button" class="students-tab" role="tab" aria-selected="false" data-staff-tab="teachers">{{ __('school.staff.all_teacher') }}</button>
                <button type="button" class="students-tab" role="tab" aria-selected="false" data-staff-tab="other">{{ __('school.staff.other_staff') }}</button>
            </div>

            <div class="students-toolbar">
                <div class="students-toolbar__search students-toolbar__search--wide">
                    <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                    <input type="search" class="form-control" id="staffSearch" placeholder="{{ __('school.staff.search_placeholder') }}">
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
                                <th>{{ __('school.table.name') }}</th>
                                <th>{{ __('school.staff.father_guardian') }}</th>
                                <th>{{ __('school.staff.phone_number') }}</th>
                                <th>{{ __('school.table.email') }}</th>
                                <th>{{ __('school.staff.subject') }}</th>
                                <th>{{ __('school.staff.pay') }}</th>
                                <th>{{ __('school.table.role') }}</th>
                                <th>{{ __('school.staff.cnic') }}</th>
                                <th>{{ __('school.table.status') }}</th>
                                <th>{{ __('school.staff.address') }}</th>
                                <th>{{ __('school.staff.created_by') }}</th>
                                <th class="text-end">{{ __('school.table.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($staff as $member)
                                @php
                                    $role = $member->staff_type ?? 'teacher';
                                    $search = strtolower(implode(' ', array_filter([
                                        $member->name,
                                        $member->father_name,
                                        $member->phone,
                                        $member->email,
                                        $member->subject,
                                        $member->cnic,
                                    ])));
                                @endphp
                                <tr data-staff-id="{{ $member->id }}"
                                    data-staff-role="{{ $role }}"
                                    data-search="{{ $search }}">
                                    <td>
                                        <a href="{{ route('school.staff.show', $member) }}" class="students-table__name">
                                            <span class="students-table__avatar">{{ $member->initial }}</span>
                                            {{ $member->name }}
                                        </a>
                                    </td>
                                    <td>{{ $member->father_name ?: '—' }}</td>
                                    <td>{{ $member->phone ?: '—' }}</td>
                                    <td>{{ $member->email ?: '—' }}</td>
                                    <td>{{ $member->subject ?: '—' }}</td>
                                    <td>{{ number_format((float) ($member->pay ?? 0), 0) }} {{ ($schoolCurrency ?? 'AFN') }}</td>
                                    <td>{{ $role }}</td>
                                    <td>{{ $member->cnic ?: '—' }}</td>
                                    <td>
                                        <span class="students-table__badge students-table__badge--{{ $member->status === 'active' ? 'active' : 'inactive' }}">
                                            {{ $member->status === 'active' ? __('school.branches.active') : __('school.branches.inactive') }}
                                        </span>
                                    </td>
                                    <td class="text-truncate" style="max-width: 180px;">{{ $member->address ?: '—' }}</td>
                                    <td>eSchool</td>
                                    <td class="text-end text-nowrap">
                                        <div class="table-actions">
                                            <a href="{{ route('school.staff.show', $member) }}" class="table-action table-action--view" title="{{ __('common.buttons.view') }}">
                                                <i class="fa-solid fa-eye"></i>
                                            </a>
                                            @schoolCan('staff', 'edit')
                                                <a href="{{ route('school.staff.edit', $member) }}" class="table-action table-action--edit" title="{{ __('common.buttons.edit') }}">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </a>
                                            @endschoolCan
                                            @schoolCan('staff', 'delete')
                                                <button type="button"
                                                        class="table-action table-action--delete"
                                                        title="{{ __('common.buttons.delete') }}"
                                                        data-delete-confirm
                                                        data-delete-url="{{ route('school.staff.destroy', $member) }}"
                                                        data-delete-message="{{ __('school.staff.confirm_delete') }}">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            @endschoolCan
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="12" class="text-center text-muted py-5">{{ __('school.table.no_records') }}</td>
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
