@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-classes.css') }}?v={{ @filemtime(public_path('web/css/admin-classes.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="students-page admin-module-page">
        <div class="students-page__top admin-reveal">
            <div class="students-page__top-actions">
                @include('web.components.button', [
                    'href' => '#reorganizeModal',
                    'text' => __('admin.classes.reorganize'),
                    'variant' => 'outline',
                ])
                @include('web.components.button', [
                    'href' => route('admin.classes.create'),
                    'text' => __('admin.modules.add_class'),
                    'icon' => 'fa-plus',
                    'variant' => 'navy',
                ])
            </div>
        </div>

        <div class="students-panel card card--flat admin-reveal" data-delay="80">
            <div class="students-panel__head">
                <h3 class="students-panel__title">{{ __('admin.classes.all_classes') }}</h3>
                <div class="students-toolbar__search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="search" class="form-control" id="classesSearch" placeholder="{{ __('admin.classes.search_placeholder') }}">
                </div>
            </div>

            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover students-table mb-0" id="classesTable">
                        <thead>
                            <tr>
                                <th>{{ __('admin.classes.class_name') }}</th>
                                <th>{{ __('admin.table.section') }}</th>
                                <th>{{ __('admin.dashboard.stats.total_students') }}</th>
                                <th>{{ __('admin.classes.fee') }}</th>
                                <th>{{ __('admin.staff.created_by') }}</th>
                                <th class="text-end">{{ __('admin.table.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody id="classesTableBody">
                            @foreach ($classes as $class)
                                <tr data-search="{{ strtolower($class['class'].' '.$class['section'].' '.$class['fee'].' '.$class['created_by']) }}">
                                    <td><strong>{{ $class['class'] }}</strong></td>
                                    <td>{{ $class['section'] }}</td>
                                    <td>{{ $class['students'] }}</td>
                                    <td>{{ number_format($class['fee'], 0) }} {{ __('admin.dashboard.currency') }}</td>
                                    <td>{{ $class['created_by'] }}</td>
                                    <td class="text-end">
                                        <button type="button" class="students-table__action" title="{{ __('common.buttons.edit') }}">
                                            <i class="fa-solid fa-pen"></i>
                                        </button>
                                        @if ($class['students'] === 0)
                                            <button type="button" class="students-table__action students-table__action--danger" data-class-delete title="{{ __('common.buttons.delete') }}">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        @endif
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
    @include('web.admin.classes.partials.modals', ['classes' => $classes])
@endpush

@push('scripts')
    <script>
        window.classesMessages = {
            saved: @json(__('admin.classes.order_saved')),
            classAdded: @json(__('admin.classes.class_added')),
        };
    </script>
    <script src="{{ asset('web/js/admin-classes.js') }}?v={{ @filemtime(public_path('web/js/admin-classes.js')) ?: time() }}"></script>
@endpush
