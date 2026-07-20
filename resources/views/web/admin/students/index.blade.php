@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-student-show.css') }}?v={{ filemtime(public_path('web/css/admin-student-show.css')) }}" rel="stylesheet">
@endpush

@section('content')
    @php
        $statCards = [
            ['label' => __('admin.students.active_students'), 'value' => $stats['active_students'] ?? 0, 'icon' => 'fa-user-graduate', 'tone' => 'blue'],
            ['label' => __('admin.students.active_families'), 'value' => $stats['active_families'] ?? 0, 'icon' => 'fa-people-roof', 'tone' => 'orange'],
            ['label' => __('admin.students.new_admissions'), 'value' => $stats['new_admissions'] ?? 0, 'icon' => 'fa-file-circle-plus', 'tone' => 'purple'],
            ['label' => __('admin.students.terminated'), 'value' => $stats['terminated'] ?? 0, 'icon' => 'fa-user-xmark', 'tone' => 'amber'],
        ];
    @endphp

    <div class="students-page admin-module-page">
        <div class="students-page__top admin-reveal">
            <div class="students-page__top-actions">
                @include('web.components.button', [
                    'href' => route('admin.student-ids.index'),
                    'text' => __('admin.students.download_id_cards'),
                    'icon' => 'fa-id-card',
                    'variant' => 'outline',
                ])
                @include('web.components.button', [
                    'href' => route('admin.students.create'),
                    'text' => __('admin.modules.add_student'),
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
                <button type="button" class="students-tab is-active" role="tab" aria-selected="true" data-students-tab="students">{{ __('admin.students.all_students') }}</button>
                <button type="button" class="students-tab" role="tab" aria-selected="false" data-students-tab="families">{{ __('admin.students.all_families') }}</button>
            </div>

            <div class="students-tab-panel is-active" data-students-panel="students">
            <div class="students-toolbar">
                <div class="students-toolbar__filter">
                    <label class="students-toolbar__label" for="filterClass">{{ __('admin.students.filter_class') }}</label>
                    <select id="filterClass" class="form-select students-toolbar__select">
                        <option value="">{{ __('admin.students.all_classes') }}</option>
                        @foreach ($students->pluck('class')->unique()->sort() as $classOption)
                            <option value="{{ $classOption }}">Class {{ $classOption }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="students-toolbar__search">
                    <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                    <input type="search" class="form-control" placeholder="{{ __('admin.students.search_placeholder') }}">
                </div>
                <div class="students-toolbar__actions">
                    <button type="button" class="students-toolbar__btn" title="{{ __('common.buttons.filter') }}">
                        <i class="fa-solid fa-sliders"></i>
                    </button>
                    <button type="button" class="students-toolbar__btn" aria-label="More options">
                        <i class="fa-solid fa-ellipsis-vertical"></i>
                    </button>
                </div>
            </div>

            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0 admin-table">
                        <thead>
                            <tr>
                                <th>{{ __('admin.students.name') }}</th>
                                <th>{{ __('admin.students.roll_no') }}</th>
                                <th>{{ __('admin.students.guardian') }}</th>
                                <th>{{ __('admin.students.cnic') }}</th>
                                <th>{{ __('admin.table.class') }}</th>
                                <th>{{ __('admin.table.section') }}</th>
                                <th>{{ __('admin.students.dob') }}</th>
                                <th>{{ __('admin.students.religion') }}</th>
                                <th>{{ __('admin.students.admission_date') }}</th>
                                <th>{{ __('admin.table.status') }}</th>
                                <th>{{ __('admin.students.discount') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($students as $student)
                                <tr class="admin-table__row" style="--row-index: {{ $loop->index }};">
                                    <td>
                                        <a href="{{ route('admin.students.show', $student) }}" class="students-table__name-link">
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
                                            'text' => $student->status === 'active' ? __('admin.branches.active') : __('admin.branches.inactive'),
                                        ])
                                    </td>
                                    <td class="fw-semibold">{{ $student->discount_type ? ucfirst(str_replace('_', ' ', $student->discount_type)) : '0%' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="text-center text-muted py-5">
                                        <i class="fa-solid fa-user-graduate fa-2x mb-3 d-block opacity-50"></i>
                                        {{ __('admin.table.no_records') }}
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
                        <input type="search" class="form-control" placeholder="{{ __('admin.students.search_placeholder') }}">
                    </div>
                    <div class="students-toolbar__actions">
                        @include('web.components.button', [
                            'href' => route('admin.families.create'),
                            'text' => __('admin.families.add_family'),
                            'icon' => 'fa-plus',
                            'variant' => 'navy',
                            'class' => 'btn-sm',
                        ])
                        <button type="button" class="students-toolbar__btn" title="{{ __('common.buttons.filter') }}">
                            <i class="fa-solid fa-sliders"></i>
                        </button>
                    </div>
                </div>

                <div class="card__body p-0">
                    <div class="table-wrapper border-0">
                        <table class="table table-hover mb-0 admin-table">
                            <thead>
                                <tr>
                                    <th>{{ __('admin.students.family_name') }}</th>
                                    <th>{{ __('admin.students.guardian') }}</th>
                                    <th>{{ __('admin.students.cnic') }}</th>
                                    <th>{{ __('admin.students.phone') }}</th>
                                    <th>{{ __('admin.students.members') }}</th>
                                    <th>{{ __('admin.settings.city') }}</th>
                                    <th>{{ __('admin.table.status') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($families as $family)
                                    <tr class="admin-table__row" style="--row-index: {{ $loop->index }};">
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
                                                'text' => $family['status'] === 'active' ? __('admin.branches.active') : __('admin.branches.inactive'),
                                            ])
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-5">
                                            <i class="fa-solid fa-people-roof fa-2x mb-3 d-block opacity-50"></i>
                                            {{ __('admin.students.no_families') }}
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
