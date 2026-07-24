@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-tools-modules.css') }}?v={{ @filemtime(public_path('web/css/admin-tools-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="tools-module-page school-module-page">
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

        <div class="library-stats school-reveal">
            <div class="tools-stat"><span class="tools-stat__icon tools-stat__icon--blue"><i class="fa-solid fa-book"></i></span><div><span class="tools-stat__value">{{ $stats['resources'] }}</span><span class="tools-stat__label">{{ __('school.digital_library.total_resources') }}</span><span class="tools-stat__sub">{{ __('school.digital_library.across_subjects') }}</span></div></div>
            <div class="tools-stat"><span class="tools-stat__icon tools-stat__icon--violet"><i class="fa-solid fa-folder"></i></span><div><span class="tools-stat__value">{{ $stats['categories'] }}</span><span class="tools-stat__label">{{ __('school.digital_library.categories') }}</span><span class="tools-stat__sub">{{ __('school.digital_library.active_groups') }}</span></div></div>
            <div class="tools-stat"><span class="tools-stat__icon tools-stat__icon--green"><i class="fa-solid fa-download"></i></span><div><span class="tools-stat__value">{{ number_format($stats['downloads']) }}</span><span class="tools-stat__label">{{ __('school.digital_library.total_downloads') }}</span><span class="tools-stat__sub">{{ __('school.digital_library.downloads') }}</span></div></div>
            <div class="tools-stat"><span class="tools-stat__icon tools-stat__icon--amber"><i class="fa-solid fa-clock"></i></span><div><span class="tools-stat__value">{{ $stats['pending'] }}</span><span class="tools-stat__label">{{ __('school.digital_library.pending_review') }}</span><span class="tools-stat__sub">{{ __('school.digital_library.awaiting_approval') }}</span></div></div>
        </div>

        <div class="library-layout school-reveal" data-delay="60">
            <div class="library-upload-card">
                <form method="POST" action="{{ route('school.digital-library.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h3 class="h5 mb-1">{{ __('school.digital_library.upload_resource') }}</h3>
                            <p class="text-muted small mb-0">{{ __('school.digital_library.upload_sub') }}</p>
                        </div>
                        <span class="badge bg-success-subtle text-success">{{ __('school.digital_library.auto_indexed') }}</span>
                    </div>
                    <label class="library-dropzone" for="libraryFileInput">
                        <input type="file" name="file" id="libraryFileInput" class="d-none @error('file') is-invalid @enderror" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.jpg,.jpeg,.png,.gif,.webp,.epub,.mp4,.mp3">
                        <i class="fa-solid fa-cloud-arrow-up d-block"></i>
                        <span id="libraryFileLabel">{{ __('school.digital_library.drag_drop') }}</span>
                        <small class="d-block mt-2">{{ __('school.digital_library.supported_formats') }}</small>
                    </label>
                    @error('file')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ __('school.digital_library.resource_title') }} <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" placeholder="e.g. Mathematics Textbook">
                            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('school.digital_library.category') }} <span class="text-danger">*</span></label>
                            <select name="digital_library_category_id" class="form-select @error('digital_library_category_id') is-invalid @enderror">
                                <option value="">{{ __('school.digital_library.category') }}</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category['id'] }}" @selected(old('digital_library_category_id') == $category['id'])>{{ $category['name'] }}</option>
                                @endforeach
                            </select>
                            @error('digital_library_category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('school.digital_library.class_grade') }}</label>
                            <select name="school_class_id" class="form-select">
                                <option value="">{{ __('school.students.select_class') }}</option>
                                @foreach (($schoolClasses ?? collect()) as $classOption)
                                    <option value="{{ $classOption->id }}" @selected(old('school_class_id') == $classOption->id)>{{ $classOption->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('school.digital_library.subject') }}</label>
                            <select name="subject_id" class="form-select">
                                <option value="">{{ __('school.exams.common.select_subject') }}</option>
                                @foreach (($subjectModels ?? collect()) as $subject)
                                    <option value="{{ $subject->id }}" @selected(old('subject_id') == $subject->id)>{{ $subject->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">{{ __('school.digital_library.description') }}</label>
                            <textarea name="description" class="form-control" rows="2">{{ old('description') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label d-block">{{ __('school.digital_library.access_permission') }}</label>
                            <div class="library-access-tabs">
                                <label class="library-access-tab {{ old('access_type', 'all_students') === 'all_students' ? 'is-active' : '' }}">
                                    <input type="radio" name="access_type" value="all_students" class="d-none" @checked(old('access_type', 'all_students') === 'all_students')>
                                    {{ __('school.digital_library.all_students') }}
                                </label>
                                <label class="library-access-tab {{ old('access_type') === 'class_only' ? 'is-active' : '' }}">
                                    <input type="radio" name="access_type" value="class_only" class="d-none" @checked(old('access_type') === 'class_only')>
                                    {{ __('school.digital_library.class_only') }}
                                </label>
                                <label class="library-access-tab {{ old('access_type') === 'teacher_only' ? 'is-active' : '' }}">
                                    <input type="radio" name="access_type" value="teacher_only" class="d-none" @checked(old('access_type') === 'teacher_only')>
                                    {{ __('school.digital_library.teacher_only') }}
                                </label>
                            </div>
                            <label class="form-check mt-2">
                                <input type="checkbox" name="allow_download" value="1" class="form-check-input" @checked(old('allow_download', true))>
                                {{ __('school.digital_library.allow_download') }}
                            </label>
                        </div>
                    </div>
                    <div class="text-end mt-3">
                        <button type="submit" class="btn btn-navy"><i class="fa-solid fa-cloud-arrow-up me-2"></i>{{ __('school.digital_library.upload_publish') }}</button>
                    </div>
                </form>
            </div>
            <div>
                <div class="syllabus-side-card">
                    <h4 class="h6">{{ __('school.digital_library.manage_categories') }}</h4>
                    @forelse ($categories as $cat)
                        <div class="library-category-row">
                            <span>{{ $cat['name'] }}</span>
                            <span class="d-flex align-items-center gap-2">
                                <strong>{{ $cat['count'] }}</strong>
                                <form method="POST" action="{{ route('school.digital-library.categories.destroy', $cat['id']) }}" class="d-inline" onsubmit="return confirm('Delete this category and all its resources?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-link btn-sm p-0 text-danger" title="{{ __('common.buttons.delete') }}"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </span>
                        </div>
                    @empty
                        <p class="text-muted small mb-2">{{ __('school.digital_library.no_categories') }}</p>
                    @endforelse
                    <form method="POST" action="{{ route('school.digital-library.categories.store') }}" class="mt-3">
                        @csrf
                        <div class="input-group input-group-sm">
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="{{ __('school.digital_library.category_name') }}" required>
                            <button type="submit" class="btn btn-navy">+ {{ __('school.digital_library.add_category') }}</button>
                        </div>
                        @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </form>
                </div>
                <div class="syllabus-side-card text-center">
                    <div class="row g-2">
                        <div class="col-6"><div class="fw-bold fs-4">{{ number_format($stats['views'] ?? 0) }}</div><small class="text-muted">{{ __('school.digital_library.views') }}</small></div>
                        <div class="col-6"><div class="fw-bold fs-4">{{ number_format($stats['downloads']) }}</div><small class="text-muted">{{ __('school.digital_library.downloads') }}</small></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="students-panel card card--flat school-reveal" data-delay="120">
            <div class="students-panel__head">
                <div>
                    <h3 class="students-panel__title">{{ __('school.digital_library.all_resources') }}</h3>
                    <p class="text-muted small mb-0">{{ __('school.digital_library.resources_count', ['count' => $stats['resources']]) }}</p>
                </div>
                <form method="GET" action="{{ route('school.digital-library.index') }}" class="students-toolbar__search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="search" name="q" class="form-control" value="{{ request('q') }}" placeholder="{{ __('school.digital_library.search_placeholder') }}">
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                </form>
            </div>
            <div class="students-panel__tabs px-3" role="tablist">
                <a href="{{ route('school.digital-library.index', array_filter(['q' => request('q')])) }}" class="students-tab {{ ($activeFilter ?? 'all') === 'all' ? 'is-active' : '' }}">All</a>
                @foreach ($categoryTabs ?? [] as $tab)
                    <a href="{{ route('school.digital-library.index', array_filter(['category' => $tab, 'q' => request('q')])) }}" class="students-tab {{ ($activeFilter ?? '') === $tab ? 'is-active' : '' }}">{{ $tab }}</a>
                @endforeach
            </div>
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0" id="libraryTable">
                        <thead>
                            <tr>
                                <th>{{ __('school.digital_library.resource_col') }}</th>
                                <th>{{ __('school.digital_library.category') }}</th>
                                <th>{{ __('school.table.class') }}</th>
                                <th>{{ __('school.digital_library.subject') }}</th>
                                <th>{{ __('school.digital_library.views_dl') }}</th>
                                <th>{{ __('school.table.status') }}</th>
                                <th class="text-end">{{ __('school.table.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($resources as $res)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="library-resource-icon"><i class="fa-solid fa-file"></i></span>
                                            <div>
                                                <span class="fw-semibold d-block">{{ $res['title'] }}</span>
                                                <small class="text-muted">{{ $res['file'] }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="library-cat-badge library-cat-badge--{{ $res['category_tone'] }}">{{ $res['category'] }}</span></td>
                                    <td>{{ $res['class'] }}</td>
                                    <td>{{ $res['subject'] }}</td>
                                    <td><i class="fa-regular fa-eye me-1"></i>{{ $res['views'] }} <i class="fa-solid fa-download ms-2 me-1"></i>{{ $res['downloads'] }}</td>
                                    <td>
                                        @if ($res['status'] === 'published')
                                            <span class="library-published">{{ __('school.digital_library.published') }}</span>
                                        @else
                                            <span class="badge bg-warning-subtle text-warning">{{ __('school.digital_library.draft') }}</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <div class="table-actions">
                                            @if ($res['allow_download'] && $res['file_url'])
                                                <a href="{{ route('school.digital-library.download', $res['id']) }}" class="table-action" title="Download">
                                                    <i class="fa-solid fa-download"></i>
                                                </a>
                                            @endif
                                            <button type="button" class="table-action table-action--edit" title="{{ __('common.buttons.edit') }}"
                                                data-bs-toggle="modal" data-bs-target="#editResourceModal"
                                                data-id="{{ $res['id'] }}"
                                                data-title="{{ $res['title'] }}"
                                                data-description="{{ $res['description'] }}"
                                                data-category="{{ $res['category_id'] }}"
                                                data-class="{{ $res['school_class_id'] }}"
                                                data-subject="{{ $res['subject_id'] }}"
                                                data-access="{{ $res['access_type'] }}"
                                                data-allow-download="{{ $res['allow_download'] ? '1' : '0' }}"
                                                data-status="{{ $res['status'] }}"
                                                data-action="{{ route('school.digital-library.update', $res['id']) }}">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </button>
                                            <form method="POST" action="{{ route('school.digital-library.destroy', $res['id']) }}" class="d-inline" onsubmit="return confirm('{{ __('common.messages.confirm_delete') }}')">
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
                                <tr><td colspan="7" class="text-center py-4 text-muted">{{ __('school.digital_library.no_resources') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Edit Modal --}}
    <div class="modal fade" id="editResourceModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form method="POST" id="editResourceForm" enctype="multipart/form-data" class="modal-content">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('school.digital_library.edit_resource') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ __('school.digital_library.resource_title') }}</label>
                            <input type="text" name="title" id="edit_title" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('school.digital_library.category') }}</label>
                            <select name="digital_library_category_id" id="edit_category" class="form-select" required>
                                @foreach ($categories as $category)
                                    <option value="{{ $category['id'] }}">{{ $category['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('school.digital_library.class_grade') }}</label>
                            <select name="school_class_id" id="edit_class" class="form-select">
                                <option value="">{{ __('school.students.select_class') }}</option>
                                @foreach (($schoolClasses ?? collect()) as $classOption)
                                    <option value="{{ $classOption->id }}">{{ $classOption->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('school.digital_library.subject') }}</label>
                            <select name="subject_id" id="edit_subject" class="form-select">
                                <option value="">{{ __('school.exams.common.select_subject') }}</option>
                                @foreach (($subjectModels ?? collect()) as $subject)
                                    <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">{{ __('school.digital_library.description') }}</label>
                            <textarea name="description" id="edit_description" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Replace File</label>
                            <input type="file" name="file" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select name="status" id="edit_status" class="form-select">
                                <option value="published">{{ __('school.digital_library.published') }}</option>
                                <option value="draft">{{ __('school.digital_library.draft') }}</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <input type="hidden" name="access_type" id="edit_access" value="public">
                            <label class="form-check">
                                <input type="checkbox" name="allow_download" value="1" id="edit_allow_download" class="form-check-input">
                                {{ __('school.digital_library.allow_download') }}
                            </label>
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
    <script src="{{ asset('web/js/admin-digital-library.js') }}?v={{ @filemtime(public_path('web/js/admin-digital-library.js')) ?: time() }}"></script>
@endpush
