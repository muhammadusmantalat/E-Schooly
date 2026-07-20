@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-tools-modules.css') }}?v={{ @filemtime(public_path('web/css/admin-tools-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="tools-module-page admin-module-page">
        <div class="tools-module-page__top admin-reveal">
            @include('web.components.button', ['href' => '#', 'text' => __('admin.digital_library.export'), 'icon' => 'fa-download', 'variant' => 'outline'])
        </div>

        <div class="library-stats admin-reveal">
            <div class="tools-stat"><span class="tools-stat__icon tools-stat__icon--blue"><i class="fa-solid fa-book"></i></span><div><span class="tools-stat__value">{{ $stats['resources'] }}</span><span class="tools-stat__label">{{ __('admin.digital_library.total_resources') }}</span><span class="tools-stat__sub">{{ __('admin.digital_library.across_subjects') }}</span></div></div>
            <div class="tools-stat"><span class="tools-stat__icon tools-stat__icon--violet"><i class="fa-solid fa-folder"></i></span><div><span class="tools-stat__value">{{ $stats['categories'] }}</span><span class="tools-stat__label">{{ __('admin.digital_library.categories') }}</span><span class="tools-stat__sub">{{ __('admin.digital_library.active_groups') }}</span></div></div>
            <div class="tools-stat"><span class="tools-stat__icon tools-stat__icon--green"><i class="fa-solid fa-download"></i></span><div><span class="tools-stat__value">{{ number_format($stats['downloads']) }}</span><span class="tools-stat__label">{{ __('admin.digital_library.total_downloads') }}</span><span class="tools-stat__sub text-success">{{ __('admin.digital_library.this_week') }}</span></div></div>
            <div class="tools-stat"><span class="tools-stat__icon tools-stat__icon--amber"><i class="fa-solid fa-clock"></i></span><div><span class="tools-stat__value">{{ $stats['pending'] }}</span><span class="tools-stat__label">{{ __('admin.digital_library.pending_review') }}</span><span class="tools-stat__sub">{{ __('admin.digital_library.awaiting_approval') }}</span></div></div>
        </div>

        <div class="library-layout admin-reveal" data-delay="60">
            <div class="library-upload-card">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h3 class="h5 mb-1">{{ __('admin.digital_library.upload_resource') }}</h3>
                        <p class="text-muted small mb-0">{{ __('admin.digital_library.upload_sub') }}</p>
                    </div>
                    <span class="badge bg-success-subtle text-success">{{ __('admin.digital_library.auto_indexed') }}</span>
                </div>
                <label class="library-dropzone" for="libraryFileInput">
                    <input type="file" id="libraryFileInput" class="d-none">
                    <i class="fa-solid fa-cloud-arrow-up d-block"></i>
                    <span>{{ __('admin.digital_library.drag_drop') }}</span>
                    <small class="d-block mt-2">{{ __('admin.digital_library.supported_formats') }}</small>
                </label>
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">{{ __('admin.digital_library.resource_title') }}</label><input type="text" class="form-control" id="resourceTitle" placeholder="e.g. Mathematics Textbook"></div>
                    <div class="col-md-6"><label class="form-label">{{ __('admin.digital_library.category') }}</label><select class="form-select"><option>Select category</option></select></div>
                    <div class="col-md-6"><label class="form-label">{{ __('admin.digital_library.class_grade') }}</label><select class="form-select"><option>Class 1 - Class 12</option></select></div>
                    <div class="col-md-6"><label class="form-label">{{ __('admin.digital_library.subject') }}</label><input type="text" class="form-control" placeholder="Math, Science, English..."></div>
                    <div class="col-12"><label class="form-label">{{ __('admin.digital_library.description') }}</label><textarea class="form-control" rows="2"></textarea></div>
                    <div class="col-12">
                        <label class="form-label d-block">{{ __('admin.digital_library.access_permission') }}</label>
                        <div class="library-access-tabs">
                            <button type="button" class="library-access-tab is-active">{{ __('admin.digital_library.all_students') }}</button>
                            <button type="button" class="library-access-tab">{{ __('admin.digital_library.class_only') }}</button>
                            <button type="button" class="library-access-tab">{{ __('admin.digital_library.teacher_only') }}</button>
                        </div>
                        <label class="form-check me-3"><input type="checkbox" class="form-check-input"> {{ __('admin.digital_library.notify_class') }}</label>
                        <label class="form-check"><input type="checkbox" class="form-check-input" checked> {{ __('admin.digital_library.allow_download') }}</label>
                    </div>
                </div>
                <div class="text-end mt-3">
                    <button type="button" class="btn btn-navy" id="uploadResourceBtn"><i class="fa-solid fa-cloud-arrow-up me-2"></i>{{ __('admin.digital_library.upload_publish') }}</button>
                </div>
            </div>
            <div>
                <div class="syllabus-side-card">
                    <h4 class="h6">{{ __('admin.digital_library.manage_categories') }}</h4>
                    @foreach ($categories as $cat)
                        <div class="library-category-row">
                            <span>{{ $cat['name'] }}</span>
                            <span class="d-flex align-items-center gap-2"><strong>{{ $cat['count'] }}</strong><i class="fa-solid fa-pen text-muted"></i></span>
                        </div>
                    @endforeach
                    <button type="button" class="btn btn-link btn-sm p-0 mt-2">+ {{ __('admin.digital_library.add_category') }}</button>
                </div>
                <div class="syllabus-side-card text-center">
                    <div class="row g-2">
                        <div class="col-6"><div class="fw-bold fs-4">327</div><small class="text-muted">{{ __('admin.digital_library.views') }}</small></div>
                        <div class="col-6"><div class="fw-bold fs-4">233</div><small class="text-muted">{{ __('admin.digital_library.downloads') }}</small></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="students-panel card card--flat admin-reveal" data-delay="120">
            <div class="students-panel__head">
                <div>
                    <h3 class="students-panel__title">{{ __('admin.digital_library.all_resources') }}</h3>
                    <p class="text-muted small mb-0">{{ __('admin.digital_library.resources_count', ['count' => $stats['resources']]) }}</p>
                </div>
                <div class="students-toolbar__search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="search" class="form-control" id="librarySearch" placeholder="{{ __('admin.digital_library.search_placeholder') }}">
                </div>
            </div>
            <div class="students-panel__tabs px-3" role="tablist">
                <button type="button" class="students-tab is-active">All</button>
                <button type="button" class="students-tab">Textbooks</button>
                <button type="button" class="students-tab">Notes</button>
                <button type="button" class="students-tab">Assignments</button>
            </div>
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0" id="libraryTable">
                        <thead>
                            <tr>
                                <th>{{ __('admin.digital_library.resource_col') }}</th>
                                <th>{{ __('admin.digital_library.category') }}</th>
                                <th>{{ __('admin.table.class') }}</th>
                                <th>{{ __('admin.digital_library.subject') }}</th>
                                <th>{{ __('admin.digital_library.views_dl') }}</th>
                                <th>{{ __('admin.table.status') }}</th>
                                <th class="text-end">{{ __('admin.table.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($resources as $res)
                                <tr data-search="{{ strtolower($res['title'].' '.$res['subject'].' '.$res['category']) }}">
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="library-resource-icon"><i class="fa-solid fa-file-pdf"></i></span>
                                            <div>
                                                <span class="fw-semibold d-block">{{ $res['title'] }}</span>
                                                <small class="text-muted">{{ $res['file'] }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="library-cat-badge library-cat-badge--{{ $res['category_tone'] }}">{{ $res['category'] }}</span></td>
                                    <td>Class {{ $res['class'] }}</td>
                                    <td>{{ $res['subject'] }}</td>
                                    <td><i class="fa-regular fa-eye me-1"></i>{{ $res['views'] }} <i class="fa-solid fa-download ms-2 me-1"></i>{{ $res['downloads'] }}</td>
                                    <td><span class="library-published">{{ __('admin.digital_library.published') }}</span></td>
                                    <td class="text-end">
                                        <button type="button" class="students-table__action"><i class="fa-solid fa-pen"></i></button>
                                        <button type="button" class="students-table__action students-table__action--danger"><i class="fa-solid fa-trash"></i></button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="toast-container" id="libraryToastContainer" aria-live="polite"></div>
@endsection

@push('scripts')
    <script>window.libraryMessages = { saved: @json(__('admin.digital_library.saved_preview')) };</script>
    <script src="{{ asset('web/js/admin-digital-library.js') }}?v={{ @filemtime(public_path('web/js/admin-digital-library.js')) ?: time() }}"></script>
@endpush
