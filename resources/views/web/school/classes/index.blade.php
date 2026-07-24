@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-classes.css') }}?v={{ @filemtime(public_path('web/css/admin-classes.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="students-page school-module-page">
        <div class="students-page__top school-reveal">
            <div class="students-page__top-actions">
                @include('web.components.button', [
                    'href' => '#reorganizeModal',
                    'text' => __('school.classes.reorganize'),
                    'variant' => 'outline',
                ])
                @include('web.components.button', [
                    'href' => route('school.classes.create'),
                    'text' => __('school.modules.add_class'),
                    'icon' => 'fa-plus',
                    'variant' => 'navy',
                ])
            </div>
        </div>

        <div class="students-panel card card--flat school-reveal" data-delay="80">
            <div class="students-panel__head">
                <h3 class="students-panel__title">{{ __('school.classes.all_classes') }}</h3>
                <div class="students-toolbar__search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="search" class="form-control" id="classesSearch" placeholder="{{ __('school.classes.search_placeholder') }}">
                </div>
            </div>

            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover students-table mb-0" id="classesTable">
                        <thead>
                            <tr>
                                <th>{{ __('school.classes.class_name') }}</th>
                                <th>{{ __('school.table.section') }}</th>
                                <th>{{ __('school.dashboard.stats.total_students') }}</th>
                                <th>{{ __('school.classes.fee') }}</th>
                                <th>{{ __('school.staff.created_by') }}</th>
                                <th class="text-end">{{ __('school.table.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody id="classesTableBody">
                            @forelse ($rows as $row)
                                <tr data-search="{{ strtolower($row['class'].' '.$row['section'].' '.$row['fee'].' '.$row['created_by']) }}">
                                    <td><strong>{{ $row['class'] }}</strong></td>
                                    <td>{{ $row['section'] }}</td>
                                    <td>{{ $row['students'] }}</td>
                                    <td>{{ number_format($row['fee'], 0) }} {{ ($schoolCurrency ?? 'AFN') }}</td>
                                    <td>{{ $row['created_by'] }}</td>
                                    <td class="text-end text-nowrap">
                                        <div class="table-actions">
                                            <a href="{{ route('school.classes.edit', $row['id']) }}" class="table-action table-action--edit" title="{{ __('common.buttons.edit') }}">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>
                                            @if ($row['students'] === 0)
                                                <button type="button"
                                                        class="table-action table-action--delete"
                                                        title="{{ __('common.buttons.delete') }}"
                                                        data-delete-confirm
                                                        data-delete-url="{{ route('school.classes.destroy', $row['id']) }}"
                                                        data-delete-message="{{ __('school.classes.confirm_delete') }}">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-5">{{ __('school.table.no_records') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('modals')
    @include('web.school.classes.partials.modals', ['classes' => $classes])
@endpush

@push('scripts')
    <script src="{{ asset('web/js/admin-classes.js') }}?v={{ @filemtime(public_path('web/js/admin-classes.js')) ?: time() }}"></script>
@endpush
