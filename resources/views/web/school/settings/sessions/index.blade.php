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
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @include('web.school.settings.partials.tabs', [
            'activeTab' => 'sessions',
            'tabs' => ['overview', 'settings', 'sessions'],
        ])

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3 school-reveal">
            <div class="settings-sessions-stat mb-0">
                <div>
                    <div class="settings-sessions-stat__value" data-counter="{{ $total }}">0</div>
                    <div class="settings-sessions-stat__label">{{ __('school.settings_pages.total_sessions') }}</div>
                </div>
                <span class="settings-sessions-stat__icon"><i class="fa-solid fa-calendar"></i></span>
            </div>
            <button type="button" class="btn btn-navy" data-bs-toggle="modal" data-bs-target="#addSessionModal">
                <i class="fa-solid fa-plus me-1"></i>{{ __('school.settings.add_session') }}
            </button>
        </div>

        <div class="students-panel card card--flat school-reveal" data-delay="80">
            <div class="students-toolbar">
                <div class="students-toolbar__search">
                    <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                    <input type="search" class="form-control" id="sessionsSearch" placeholder="{{ __('school.settings_pages.search_sessions') }}">
                </div>
                <div class="students-toolbar__filter">
                    <select class="form-select students-toolbar__select" id="sessionsStatusFilter">
                        <option value="">{{ __('school.settings_pages.all_sessions') }}</option>
                        <option value="current">{{ __('school.settings_pages.current') }}</option>
                        <option value="inactive">{{ __('school.settings_pages.inactive_session') }}</option>
                    </select>
                </div>
                <a href="{{ route('school.settings.sessions.sections') }}" class="btn btn-outline-secondary btn-sm">{{ __('school.settings_pages.sections') }}</a>
            </div>

            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0" id="sessionsTable">
                        <thead>
                            <tr>
                                <th>{{ __('school.settings.session_title') }}</th>
                                <th>{{ __('school.settings_pages.session_started') }}</th>
                                <th>{{ __('school.settings_pages.session_ended') }}</th>
                                <th>{{ __('school.table.status') }}</th>
                                <th class="text-end">{{ __('school.table.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($sessions as $session)
                                <tr data-status="{{ $session->is_active ? 'current' : 'inactive' }}">
                                    <td class="fw-semibold">{{ $session->title }}</td>
                                    <td>{{ $session->start_date?->format('d M Y') ?? '—' }}</td>
                                    <td>{{ $session->end_date?->format('d M Y') ?? '—' }}</td>
                                    <td>
                                        @if ($session->is_active)
                                            <span class="badge rounded-pill text-bg-success">{{ __('school.settings_pages.current') }}</span>
                                        @else
                                            <span class="badge rounded-pill text-bg-secondary">{{ __('school.settings_pages.inactive_session') }}</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <div class="table-actions justify-content-end">
                                            @unless ($session->is_active)
                                                <form method="POST" action="{{ route('school.settings.sessions.activate', $session) }}" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-success" title="{{ __('school.settings.activate_session') }}">
                                                        <i class="fa-solid fa-check"></i>
                                                    </button>
                                                </form>
                                            @endunless
                                            <button type="button" class="table-action table-action--edit"
                                                    data-bs-toggle="modal" data-bs-target="#editSessionModal"
                                                    data-action="{{ route('school.settings.sessions.update', $session) }}"
                                                    data-title="{{ $session->title }}"
                                                    data-start="{{ $session->start_date?->format('Y-m-d') }}"
                                                    data-end="{{ $session->end_date?->format('Y-m-d') }}">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </button>
                                            @unless ($session->is_active)
                                                <form method="POST" action="{{ route('school.settings.sessions.destroy', $session) }}" class="d-inline" onsubmit="return confirm('{{ __('common.messages.confirm_delete') }}')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="table-action table-action--delete"><i class="fa-solid fa-trash-can"></i></button>
                                                </form>
                                            @endunless
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center py-4 text-muted">{{ __('school.settings.no_sessions') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addSessionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form method="POST" action="{{ route('school.settings.sessions.store') }}" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('school.settings.add_session') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">{{ __('school.settings.session_title') }}</label>
                        <input type="text" name="title" class="form-control" required placeholder="2026-2027">
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ __('school.settings.start_date') }}</label>
                            <input type="date" name="start_date" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('school.settings.end_date') }}</label>
                            <input type="date" name="end_date" class="form-control" required>
                        </div>
                    </div>
                    <label class="form-check mt-3">
                        <input type="checkbox" name="is_active" value="1" class="form-check-input">
                        {{ __('school.settings.set_as_active') }}
                    </label>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">{{ __('common.buttons.cancel') }}</button>
                    <button type="submit" class="btn btn-navy">{{ __('common.buttons.save') }}</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="editSessionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form method="POST" id="editSessionForm" class="modal-content">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('school.settings.edit_session') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">{{ __('school.settings.session_title') }}</label>
                        <input type="text" name="title" id="edit_session_title" class="form-control" required>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ __('school.settings.start_date') }}</label>
                            <input type="date" name="start_date" id="edit_session_start" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('school.settings.end_date') }}</label>
                            <input type="date" name="end_date" id="edit_session_end" class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">{{ __('common.buttons.cancel') }}</button>
                    <button type="submit" class="btn btn-navy">{{ __('common.buttons.save') }}</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('web/js/admin-settings-pages.js') }}?v={{ @filemtime(public_path('web/js/admin-settings-pages.js')) ?: time() }}"></script>
@endpush
