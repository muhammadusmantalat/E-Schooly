@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-student-show.css') }}?v={{ filemtime(public_path('web/css/admin-student-show.css')) }}" rel="stylesheet">
@endpush

@section('content')
    @php
        $statCards = [
            ['label' => __('school.students.active_students'), 'value' => $stats['active_students'] ?? 0, 'icon' => 'fa-user-graduate', 'tone' => 'blue'],
            ['label' => __('school.students.active_families'), 'value' => $stats['active_families'] ?? 0, 'icon' => 'fa-people-roof', 'tone' => 'orange'],
            ['label' => __('school.students.new_admissions'), 'value' => $stats['new_admissions'] ?? 0, 'icon' => 'fa-file-circle-plus', 'tone' => 'purple'],
            ['label' => __('school.students.terminated'), 'value' => $stats['terminated'] ?? 0, 'icon' => 'fa-user-xmark', 'tone' => 'amber'],
        ];
        $classOptions = $classOptions ?? $students->pluck('class')->filter()->unique()->sort()->values();
    @endphp

    <div class="students-page school-module-page"
         data-confirm-delete="{{ __('school.students.confirm_delete') }}"
         data-deleted-msg="{{ __('school.students.deleted') }}">
        <div class="students-page__top school-reveal">
            <div class="students-page__top-actions">
                @schoolCan('students', 'view')
                    @include('web.components.button', [
                        'href' => route('school.student-ids.index'),
                        'text' => __('school.students.download_id_cards'),
                        'icon' => 'fa-id-card',
                        'variant' => 'outline',
                    ])
                @endschoolCan
                @include('web.components.button', [
                    'href' => route('school.students.create'),
                    'text' => __('school.modules.add_student'),
                    'icon' => 'fa-plus',
                    'variant' => 'navy',
                    'module' => 'students',
                    'ability' => 'create',
                ])
            </div>
        </div>

        @include('web.components.students-stat-cards', ['cards' => $statCards, 'class' => 'school-reveal'])

        <div class="students-panel card card--flat school-reveal" data-delay="120">
            <div class="students-panel__tabs" role="tablist">
                <button type="button" class="students-tab is-active" role="tab" aria-selected="true" data-students-tab="students">{{ __('school.students.all_students') }}</button>
                <button type="button" class="students-tab" role="tab" aria-selected="false" data-students-tab="families">{{ __('school.students.all_families') }}</button>
            </div>

            <div class="students-tab-panel is-active" data-students-panel="students">
            <div class="students-toolbar">
                <div class="students-toolbar__filter">
                    <label class="students-toolbar__label" for="filterClass">{{ __('school.students.filter_class') }}</label>
                    <select id="filterClass" class="form-select students-toolbar__select">
                        <option value="">{{ __('school.students.all_classes') }}</option>
                        @foreach ($classOptions as $classOption)
                            <option value="{{ $classOption }}">{{ $classOption }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="students-toolbar__search">
                    <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                    <input type="search" id="studentsSearch" class="form-control" placeholder="{{ __('school.students.search_placeholder') }}">
                </div>
            </div>

            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0 school-table" id="studentsTable">
                        <thead>
                            <tr>
                                <th>{{ __('school.students.name') }}</th>
                                <th>{{ __('school.students.roll_no') }}</th>
                                <th>{{ __('school.students.guardian') }}</th>
                                <th>{{ __('school.students.cnic') }}</th>
                                <th>{{ __('school.table.class') }}</th>
                                <th>{{ __('school.table.section') }}</th>
                                <th>{{ __('school.students.dob') }}</th>
                                <th>{{ __('school.students.religion') }}</th>
                                <th>{{ __('school.students.admission_date') }}</th>
                                <th>{{ __('school.table.status') }}</th>
                                <th>{{ __('school.students.discount') }}</th>
                                <th class="text-end">{{ __('school.students.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody id="studentsTableBody">
                            @forelse ($students as $student)
                                <tr class="school-table__row" data-student-id="{{ $student->id }}" style="--row-index: {{ $loop->index }};">
                                    <td>
                                        <a href="{{ route('school.students.show', $student) }}" class="students-table__name-link">
                                            @if ($student->photo_url)
                                                <img src="{{ $student->photo_url }}" alt="" class="students-table__avatar students-table__avatar--img">
                                            @else
                                                <span class="students-table__avatar">{{ $student->initial }}</span>
                                            @endif
                                            <span class="fw-semibold">{{ $student->name }}</span>
                                        </a>
                                    </td>
                                    <td>{{ $student->roll_no }}</td>
                                    <td>{{ $student->guardian_name ?? '—' }}</td>
                                    <td>{{ $student->cnic ?? '—' }}</td>
                                    <td>{{ $student->class }}</td>
                                    <td>{{ $student->section ?? '—' }}</td>
                                    <td>{{ \App\Helpers\DateHelper::formatLong($student->date_of_birth) }}</td>
                                    <td>{{ $student->religion }}</td>
                                    <td>{{ \App\Helpers\DateHelper::formatLong($student->created_at) }}</td>
                                    <td>
                                        @include('web.components.badge', [
                                            'type' => $student->status === 'active' ? 'success' : 'warning',
                                            'text' => $student->status === 'active' ? __('school.branches.active') : __('school.branches.inactive'),
                                        ])
                                    </td>
                                    <td class="fw-semibold">{{ $student->discount_type ? ucfirst(str_replace('_', ' ', $student->discount_type)) : '0%' }}</td>
                                    <td class="text-end">
                                        <div class="table-actions">
                                            <a href="{{ route('school.students.show', $student) }}" class="table-action table-action--view" title="{{ __('common.buttons.view') }}">
                                                <i class="fa-solid fa-eye"></i>
                                            </a>
                                            @schoolCan('students', 'edit')
                                                <a href="{{ route('school.students.edit', $student) }}" class="table-action table-action--edit" title="{{ __('common.buttons.edit') }}">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </a>
                                            @endschoolCan
                                            @schoolCan('students', 'delete')
                                                <button type="button"
                                                        class="table-action table-action--delete"
                                                        title="{{ __('common.buttons.delete') }}"
                                                        data-delete-confirm
                                                        data-delete-url="{{ route('school.students.destroy', $student) }}"
                                                        data-delete-message="{{ __('school.students.confirm_delete') }}">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            @endschoolCan
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr class="students-empty-row">
                                    <td colspan="12" class="text-center text-muted py-5">
                                        <i class="fa-solid fa-user-graduate fa-2x mb-3 d-block opacity-50"></i>
                                        {{ __('school.table.no_records') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            </div>

            <div class="students-tab-panel" data-students-panel="families" hidden>
                <div class="students-toolbar">
                    <div class="students-toolbar__search students-toolbar__search--wide">
                        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                        <input type="search" class="form-control" placeholder="{{ __('school.students.search_placeholder') }}">
                    </div>
                    <div class="students-toolbar__actions">
                        @include('web.components.button', [
                            'href' => route('school.families.create'),
                            'text' => __('school.families.add_family'),
                            'icon' => 'fa-plus',
                            'variant' => 'navy',
                            'class' => 'btn-sm',
                            'module' => 'students',
                            'ability' => 'create',
                        ])
                    </div>
                </div>

                <div class="card__body p-0">
                    <div class="table-wrapper border-0">
                        <table class="table table-hover mb-0 school-table" id="familiesTable">
                            <thead>
                                <tr>
                                    <th>{{ __('school.students.family_name') }}</th>
                                    <th>{{ __('school.students.guardian') }}</th>
                                    <th>{{ __('school.students.cnic') }}</th>
                                    <th>{{ __('school.students.phone') }}</th>
                                    <th>{{ __('school.students.members') }}</th>
                                    <th>{{ __('school.settings.city') }}</th>
                                    <th>{{ __('school.table.status') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($families as $family)
                                    <tr class="school-table__row" style="--row-index: {{ $loop->index }};">
                                        <td>
                                            <div class="students-table__name">
                                                <span class="students-table__avatar">{{ $family['initial'] }}</span>
                                                <span class="fw-semibold">{{ $family['name'] }}</span>
                                            </div>
                                        </td>
                                        <td>{{ $family['guardian'] }}</td>
                                        <td>{{ $family['cnic'] }}</td>
                                        <td>{{ $family['phone'] }}</td>
                                        <td class="fw-semibold">{{ $family['members'] }}</td>
                                        <td>{{ $family['city'] }}</td>
                                        <td>
                                            @include('web.components.badge', [
                                                'type' => $family['status'] === 'active' ? 'success' : 'warning',
                                                'text' => $family['status'] === 'active' ? __('school.branches.active') : __('school.branches.inactive'),
                                            ])
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-5">
                                            <i class="fa-solid fa-people-roof fa-2x mb-3 d-block opacity-50"></i>
                                            {{ __('school.students.no_families') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('web/js/admin-students.js') }}?v={{ filemtime(public_path('web/js/admin-students.js')) }}"></script>
@endpush
