@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ @filemtime(public_path('web/css/admin-students.css')) ?: time() }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-settings-pages.css') }}?v={{ @filemtime(public_path('web/css/admin-settings-pages.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="settings-module-page admin-module-page">
        <div class="settings-page__top admin-reveal">
            @include('web.components.button', [
                'href' => route('admin.settings.sub-admins.create'),
                'text' => __('admin.settings_pages.add_sub_admin'),
                'icon' => 'fa-plus',
                'variant' => 'navy',
            ])
        </div>

        @include('web.admin.settings.partials.tabs', [
            'activeTab' => 'sub_admins',
            'tabs' => ['overview', 'settings', 'sub_admins'],
        ])

        <div class="students-panel card card--flat admin-reveal">
            <div class="students-toolbar">
                <div class="students-toolbar__search">
                    <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                    <input type="search" class="form-control" id="subAdminsSearch" placeholder="{{ __('admin.settings_pages.search_sub_admins') }}">
                </div>
                <button type="button" class="students-toolbar__btn" title="{{ __('common.buttons.filter') }}">
                    <i class="fa-solid fa-sliders"></i>
                </button>
            </div>

            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0" id="subAdminsTable">
                        <thead>
                            <tr>
                                <th style="width:40px"><input type="checkbox" class="form-check-input"></th>
                                <th>{{ __('admin.table.name') }}</th>
                                <th>{{ __('admin.settings.email') }}</th>
                                <th>{{ __('admin.settings.phone') }}</th>
                                <th>{{ __('admin.students.role') }}</th>
                                <th>{{ __('admin.table.status') }}</th>
                                <th class="text-end">{{ __('admin.table.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($admins as $admin)
                                <tr>
                                    <td><input type="checkbox" class="form-check-input"></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="students-table__avatar">{{ $admin['initial'] }}</span>
                                            <span>{{ $admin['name'] }}</span>
                                        </div>
                                    </td>
                                    <td>{{ $admin['email'] }}</td>
                                    <td>{{ $admin['phone'] }}</td>
                                    <td>{{ $admin['role'] }}</td>
                                    <td><span class="badge rounded-pill text-bg-success">{{ __('admin.students.active') }}</span></td>
                                    <td class="text-end">
                                        <button type="button" class="btn btn-sm btn-light" aria-label="{{ __('admin.table.actions') }}">
                                            <i class="fa-solid fa-ellipsis-vertical"></i>
                                        </button>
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

@push('scripts')
    <script src="{{ asset('web/js/admin-settings-pages.js') }}?v={{ @filemtime(public_path('web/js/admin-settings-pages.js')) ?: time() }}"></script>
@endpush
