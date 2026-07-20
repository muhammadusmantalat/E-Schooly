@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ @filemtime(public_path('web/css/admin-students.css')) ?: time() }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-settings-pages.css') }}?v={{ @filemtime(public_path('web/css/admin-settings-pages.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="settings-module-page admin-module-page">
        @include('web.admin.settings.partials.tabs', [
            'activeTab' => 'sessions',
            'tabs' => ['overview', 'settings', 'sessions'],
        ])

        <div class="settings-sessions-stat admin-reveal">
            <div>
                <div class="settings-sessions-stat__value" data-counter="{{ $total }}">0</div>
                <div class="settings-sessions-stat__label">{{ __('admin.settings_pages.total_sessions') }}</div>
            </div>
            <span class="settings-sessions-stat__icon"><i class="fa-solid fa-users"></i></span>
        </div>

        <div class="students-panel card card--flat admin-reveal" data-delay="80">
            <div class="students-toolbar">
                <div class="students-toolbar__search">
                    <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                    <input type="search" class="form-control" id="sessionsSearch" placeholder="{{ __('admin.settings_pages.search_sessions') }}">
                </div>
                <div class="students-toolbar__filter">
                    <select class="form-select students-toolbar__select" id="sessionsClassFilter">
                        <option value="">{{ __('admin.settings_pages.all_classes') }}</option>
                        @foreach ($rows->pluck('class')->unique() as $class)
                            <option value="{{ $class }}">{{ $class }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="students-toolbar__filter">
                    <select class="form-select students-toolbar__select" id="sessionsStatusFilter">
                        <option value="">{{ __('admin.settings_pages.all_sessions') }}</option>
                        <option value="current">{{ __('admin.settings_pages.current') }}</option>
                    </select>
                </div>
            </div>

            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0" id="sessionsTable">
                        <thead>
                            <tr>
                                <th>{{ __('admin.students.class') }}</th>
                                <th>{{ __('admin.settings_pages.sections') }}</th>
                                <th>{{ __('admin.settings_pages.session_started') }}</th>
                                <th>{{ __('admin.settings_pages.session_ended') }}</th>
                                <th>{{ __('admin.table.status') }}</th>
                                <th>{{ __('admin.settings_pages.results') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rows as $row)
                                <tr data-class="{{ $row['class'] }}" data-status="{{ $row['status'] }}">
                                    <td>
                                        <a href="{{ route('admin.settings.sessions.sections') }}" class="text-decoration-none fw-semibold">
                                            {{ $row['class'] }}
                                        </a>
                                    </td>
                                    <td>{{ $row['sections'] }}</td>
                                    <td>{{ $row['started'] }}</td>
                                    <td>{{ $row['ended'] }}</td>
                                    <td>
                                        <span class="badge rounded-pill text-bg-success">{{ __('admin.settings_pages.current') }}</span>
                                    </td>
                                    <td>{{ $row['results'] }}%</td>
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
