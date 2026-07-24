@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ @filemtime(public_path('web/css/admin-students.css')) ?: time() }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-settings-pages.css') }}?v={{ @filemtime(public_path('web/css/admin-settings-pages.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="settings-module-page school-module-page">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="settings-page__top school-reveal">
            @include('web.components.button', [
                'href' => route('school.settings.sub-admins.create'),
                'text' => __('school.settings_pages.add_sub_admin'),
                'icon' => 'fa-plus',
                'variant' => 'navy',
            ])
        </div>

        @include('web.school.settings.partials.tabs', [
            'activeTab' => 'sub_admins',
            'tabs' => ['overview', 'settings', 'sub_admins'],
        ])

        <div class="students-panel card card--flat school-reveal">
            <div class="students-toolbar">
                <div class="students-toolbar__search">
                    <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                    <input type="search" class="form-control" id="subAdminsSearch" placeholder="{{ __('school.settings_pages.search_sub_admins') }}">
                </div>
            </div>

            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0" id="subAdminsTable">
                        <thead>
                            <tr>
                                <th>{{ __('school.table.name') }}</th>
                                <th>{{ __('school.settings.email') }}</th>
                                <th>{{ __('school.settings.phone') }}</th>
                                <th>{{ __('school.table.role') }}</th>
                                <th>{{ __('school.table.status') }}</th>
                                <th class="text-end">{{ __('school.table.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($admins as $admin)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="students-table__avatar">{{ $admin['initial'] }}</span>
                                            <span>{{ $admin['name'] }}</span>
                                        </div>
                                    </td>
                                    <td>{{ $admin['email'] }}</td>
                                    <td>{{ $admin['phone'] }}</td>
                                    <td>{{ $admin['role'] }}</td>
                                    <td>
                                        @if ($admin['status'] === 'active')
                                            <span class="badge rounded-pill text-bg-success">{{ __('common.status.active') }}</span>
                                        @else
                                            <span class="badge rounded-pill text-bg-secondary">{{ __('common.status.inactive') }}</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <div class="table-actions justify-content-end">
                                            <a href="{{ route('school.settings.sub-admins.edit', $admin['id']) }}" class="table-action table-action--edit" title="{{ __('common.buttons.edit') }}">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>
                                            <form method="POST" action="{{ route('school.settings.sub-admins.destroy', $admin['id']) }}" class="d-inline" onsubmit="return confirm('{{ __('common.messages.confirm_delete') }}')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="table-action table-action--delete" title="{{ __('common.buttons.delete') }}">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center py-4 text-muted">{{ __('school.settings_pages.no_sub_admins') }}</td></tr>
                            @endforelse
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
