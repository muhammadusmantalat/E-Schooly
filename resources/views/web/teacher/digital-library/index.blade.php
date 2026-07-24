@extends('web.layouts.teacher')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ @filemtime(public_path('web/css/admin-students.css')) ?: time() }}" rel="stylesheet">
    <link href="{{ asset('web/css/teacher-modules.css') }}?v={{ @filemtime(public_path('web/css/teacher-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="teacher-module-page school-module-page students-page">
        @php
            $statCards = [
                ['label' => __('teacher.digital_library.my_uploads'), 'value' => $stats['uploads'], 'icon' => 'fa-cloud-arrow-up', 'tone' => 'blue'],
                ['label' => __('teacher.digital_library.shared_students'), 'value' => $stats['shared'], 'icon' => 'fa-share-nodes', 'tone' => 'green'],
                ['label' => __('teacher.digital_library.total_downloads'), 'value' => $stats['downloads'], 'icon' => 'fa-download', 'tone' => 'purple'],
                ['label' => __('teacher.digital_library.pending_approval'), 'value' => $stats['pending'], 'icon' => 'fa-clock', 'tone' => 'orange'],
            ];
        @endphp

        @include('web.components.students-stat-cards', ['cards' => $statCards, 'class' => 'school-reveal mb-4'])

        <div class="teacher-library-layout school-reveal" data-delay="80">
            <div>
                <div class="teacher-form-card teacher-library-upload-card mb-4">
                    <div class="mb-4">
                        <h5 class="mb-1">{{ __('teacher.digital_library.upload_study') }}</h5>
                        <p class="text-muted small mb-0">{{ __('teacher.digital_library.upload_subtitle') }}</p>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('teacher.digital-library.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label" for="file">{{ __('teacher.digital_library.file') }}</label>
                            <input type="file" class="form-control" id="file" name="file" required>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label" for="title">{{ __('teacher.digital_library.material_title') }}</label>
                                <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" placeholder="{{ __('teacher.digital_library.material_title_ph') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="digital_library_category_id">{{ __('teacher.digital_library.type') }}</label>
                                <select class="form-select" id="digital_library_category_id" name="digital_library_category_id" required>
                                    <option value="">{{ __('teacher.digital_library.type_ph') }}</option>
                                    @foreach (($categories ?? []) as $category)
                                        <option value="{{ $category->id }}" @selected((string) old('digital_library_category_id') === (string) $category->id)>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="school_class_id">{{ __('teacher.classes.class') }}</label>
                                <select class="form-select" id="school_class_id" name="school_class_id">
                                    <option value="">All</option>
                                    @foreach (($schoolClasses ?? []) as $class)
                                        <option value="{{ $class->id }}" @selected((string) old('school_class_id') === (string) $class->id)>{{ $class->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="subject_id">{{ __('teacher.classes.subject') }}</label>
                                <select class="form-select" id="subject_id" name="subject_id">
                                    <option value="">All</option>
                                    @foreach (($subjectModels ?? []) as $subject)
                                        <option value="{{ $subject->id }}" @selected((string) old('subject_id') === (string) $subject->id)>{{ $subject->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="description">{{ __('teacher.digital_library.description') }}</label>
                                <textarea class="form-control" id="description" name="description" rows="3" placeholder="{{ __('teacher.digital_library.description_ph') }}">{{ old('description') }}</textarea>
                            </div>
                        </div>

                        <input type="hidden" name="access_type" value="class_only">
                        <div class="form-check mb-3">
                            <input type="hidden" name="allow_download" value="0">
                            <input class="form-check-input" type="checkbox" id="liballow_download" name="allow_download" value="1" checked>
                            <label class="form-check-label" for="liballow_download">{{ __('teacher.digital_library.allow_download') }}</label>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="reset" class="btn btn-outline-secondary">{{ __('teacher.lesson_plan.cancel') }}</button>
                            <button type="submit" class="btn btn-dark"><i class="fa-solid fa-cloud-arrow-up me-1"></i>{{ __('teacher.digital_library.upload_share') }}</button>
                        </div>
                    </form>
                </div>

                <div class="students-panel card card--flat">
                    <div class="card-header bg-transparent border-0 px-4 pt-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                            <div>
                                <h5 class="mb-0">{{ __('teacher.digital_library.my_materials') }}</h5>
                                <span class="badge text-bg-light mt-2">{{ __('teacher.digital_library.items', ['count' => count($materials)]) }}</span>
                            </div>
                            <div class="teacher-library-table-tools">
                                <div class="students-toolbar__search">
                                    <i class="fa-solid fa-magnifying-glass"></i>
                                    <input type="search" class="form-control" id="libraryMaterialsSearch" placeholder="{{ __('teacher.digital_library.search') }}">
                                </div>
                                <div class="teacher-library-tabs">
                                    @foreach (['all', 'notes', 'pdfs', 'assignments', 'recent'] as $tab)
                                        <button type="button" class="teacher-library-tab{{ $tab === 'all' ? ' is-active' : '' }}" data-materials-tab="{{ $tab }}">{{ __('teacher.digital_library.tab_' . $tab) }}</button>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card__body p-0">
                        <div class="table-wrapper border-0">
                            <table class="table table-hover mb-0" id="libraryMaterialsTable">
                                <thead>
                                    <tr>
                                        <th>{{ __('teacher.digital_library.material_title') }}</th>
                                        <th>{{ __('teacher.classes.class') }}</th>
                                        <th>{{ __('teacher.classes.subject') }}</th>
                                        <th>{{ __('teacher.digital_library.total_downloads') }}</th>
                                        <th>{{ __('school.table.status') }}</th>
                                        <th class="text-end">{{ __('teacher.students.table.actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($materials as $m)
                                        <tr data-materials-row
                                            data-search="{{ strtolower($m['title'].' '.$m['class'].' '.$m['subject'].' '.$m['type']) }}"
                                            data-tab="{{ $m['tab'] }}"
                                            data-created="{{ $m['created_at'] }}">
                                            <td><i class="fa-solid fa-file-{{ strtolower($m['type']) === 'pdf' ? 'pdf text-danger' : 'word text-primary' }} me-2"></i>{{ $m['title'] }}</td>
                                            <td>{{ $m['class'] }}</td>
                                            <td>{{ $m['subject'] }}</td>
                                            <td><i class="fa-solid fa-download me-1 text-muted"></i>{{ $m['downloads'] }}</td>
                                            <td><span class="badge rounded-pill text-bg-{{ $m['status'] === 'shared' ? 'success' : 'warning' }}">{{ ucfirst($m['status']) }}</span></td>
                                            <td class="text-end">
                                                <div class="d-inline-flex gap-1">
                                                    @if (!empty($m['file_url']))
                                                        <a href="{{ $m['file_url'] }}" target="_blank" rel="noopener" class="btn btn-sm btn-light" title="{{ __('common.buttons.view') }}" data-skip-preview><i class="fa-regular fa-eye"></i></a>
                                                    @endif
                                                    @if (!empty($m['allow_download']))
                                                        <a href="{{ route('teacher.digital-library.download', $m['id']) }}" class="btn btn-sm btn-light" title="{{ __('common.buttons.download') ?? 'Download' }}" data-skip-preview><i class="fa-solid fa-download"></i></a>
                                                    @endif
                                                    <button type="button"
                                                        class="btn btn-sm btn-light text-danger"
                                                        data-delete-confirm
                                                        data-delete-url="{{ route('teacher.digital-library.destroy', $m['id']) }}"
                                                        title="{{ __('common.buttons.delete') }}">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="6" class="text-center text-muted py-4">{{ __('teacher.digital_library.no_materials') }}</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="teacher-library-sidebar">
                <div class="teacher-widget-card teacher-library-recent-card">
                    <h5 class="mb-1">{{ __('teacher.digital_library.recently_uploaded') }}</h5>
                    <p class="text-muted small mb-3">{{ __('teacher.digital_library.recent_subtitle') }}</p>
                    @forelse ($recent as $item)
                        <div class="teacher-library-recent-item">
                            <div class="teacher-library-recent-item__icon teacher-library-recent-item__icon--{{ $item['tone'] }}">
                                <i class="fa-solid {{ $item['icon'] }}"></i>
                            </div>
                            <div class="teacher-library-recent-item__body">
                                <div class="fw-semibold small">{{ $item['title'] }}</div>
                                <div class="text-muted small">{{ $item['meta'] }}</div>
                                <div class="text-muted" style="font-size:.75rem">{{ $item['time'] }}</div>
                            </div>
                            <button type="button"
                                class="btn btn-link btn-sm text-muted p-0"
                                title="{{ __('teacher.digital_library.share_students') }}"
                                data-share-resource="{{ $item['id'] }}">
                                <i class="fa-solid fa-share-nodes"></i>
                            </button>
                        </div>
                    @empty
                        <p class="text-muted small mb-0">{{ __('teacher.digital_library.no_materials') }}</p>
                    @endforelse
                </div>

                <div class="teacher-widget-card teacher-library-share-card">
                    <h5 class="mb-3">{{ __('teacher.digital_library.share_students') }}</h5>
                    <form method="POST" action="{{ route('teacher.digital-library.share') }}" id="libraryShareForm">
                        @csrf
                        <label class="form-label small" for="share_resource_id">{{ __('teacher.digital_library.material_title') }}</label>
                        <select class="form-select form-select-sm mb-3" name="resource_id" id="share_resource_id" required>
                            <option value="">{{ __('teacher.digital_library.select_material') }}</option>
                            @foreach ($materials as $m)
                                <option value="{{ $m['id'] }}">{{ $m['title'] }}</option>
                            @endforeach
                        </select>

                        <label class="form-label small" for="share_class_id">{{ __('teacher.classes.class') }}</label>
                        <select class="form-select form-select-sm mb-3" name="school_class_id" id="share_class_id">
                            <option value="">{{ __('teacher.digital_library.all_students') }}</option>
                            @foreach (($shareClasses ?? []) as $class)
                                <option value="{{ $class['id'] }}">{{ $class['name'] }}</option>
                            @endforeach
                        </select>

                        <div id="libraryShareStudents" class="teacher-library-share-students">
                            @forelse ($students as $student)
                                <div class="teacher-student-share" data-share-student data-class-id="{{ $student['school_class_id'] }}">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="teacher-student-share__avatar">{{ $student['initial'] }}</span>
                                        <div class="teacher-student-share__meta">
                                            <span class="small fw-medium teacher-student-share__name">{{ $student['name'] }}</span>
                                            <span class="text-muted" style="font-size:.75rem">{{ $student['class'] }}</span>
                                        </div>
                                    </div>
                                    <div class="form-check form-switch mb-0">
                                        <input class="form-check-input" type="checkbox" name="student_ids[]" value="{{ $student['id'] }}" checked>
                                    </div>
                                </div>
                            @empty
                                <p class="text-muted small mb-0">{{ __('teacher.students.no_students') }}</p>
                            @endforelse
                        </div>

                        <button type="submit" class="btn btn-dark btn-sm w-100 mt-3">
                            <i class="fa-solid fa-share-nodes me-1"></i>{{ __('teacher.digital_library.share_all') }}
                        </button>
                    </form>
                </div>

                <div class="teacher-widget-card teacher-library-search-card">
                    <h5 class="mb-3">{{ __('teacher.digital_library.library_search') }}</h5>
                    <div class="teacher-library-search-input mb-3">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="search" class="form-control" id="libraryGlobalSearch" placeholder="{{ __('teacher.digital_library.search_all') }}">
                    </div>
                    <div class="teacher-library-search-tags mb-3">
                        @foreach ($searchTags as $tag)
                            <button type="button" class="teacher-library-search-tag{{ $tag === 'All' ? ' is-active' : '' }}" data-library-tag="{{ strtolower($tag) }}">{{ $tag }}</button>
                        @endforeach
                    </div>
                    <div class="teacher-library-search-results" id="librarySearchResults">
                        @forelse ($searchResults as $item)
                            <div class="teacher-library-result" data-library-item="{{ strtolower($item['tag']) }}">
                                <div class="teacher-library-result__icon teacher-library-result__icon--{{ $item['tone'] }}">
                                    <i class="fa-solid {{ $item['icon'] }}"></i>
                                </div>
                                <div class="teacher-library-result__body">
                                    <div class="fw-semibold small">{{ $item['title'] }}</div>
                                    <div class="d-flex gap-2 mt-1">
                                        <span class="badge text-bg-light">{{ $item['type'] }}</span>
                                        <span class="text-muted small">{{ $item['class'] }}</span>
                                    </div>
                                </div>
                                @if (!empty($item['allow_download']) && !empty($item['id']))
                                    <a href="{{ route('teacher.digital-library.download', $item['id']) }}" class="btn btn-link btn-sm text-muted" data-skip-preview title="Download">
                                        <i class="fa-solid fa-download"></i>
                                    </a>
                                @elseif (!empty($item['file_url']))
                                    <a href="{{ $item['file_url'] }}" target="_blank" class="btn btn-link btn-sm text-muted" data-skip-preview title="View">
                                        <i class="fa-regular fa-eye"></i>
                                    </a>
                                @endif
                            </div>
                        @empty
                            <p class="text-muted small mb-0">{{ __('teacher.digital_library.no_materials') }}</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('web/js/teacher-modules.js') }}?v={{ @filemtime(public_path('web/js/teacher-modules.js')) ?: time() }}"></script>
@endpush
