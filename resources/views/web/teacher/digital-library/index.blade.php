@extends('web.layouts.teacher')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ @filemtime(public_path('web/css/admin-students.css')) ?: time() }}" rel="stylesheet">
    <link href="{{ asset('web/css/teacher-modules.css') }}?v={{ @filemtime(public_path('web/css/teacher-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="teacher-module-page admin-module-page students-page">
        @php
            $statCards = [
                ['label' => __('teacher.digital_library.my_uploads'), 'value' => $stats['uploads'], 'icon' => 'fa-cloud-arrow-up', 'tone' => 'blue'],
                ['label' => __('teacher.digital_library.shared_students'), 'value' => $stats['shared'], 'icon' => 'fa-share-nodes', 'tone' => 'green'],
                ['label' => __('teacher.digital_library.total_downloads'), 'value' => $stats['downloads'], 'icon' => 'fa-download', 'tone' => 'purple'],
                ['label' => __('teacher.digital_library.pending_approval'), 'value' => $stats['pending'], 'icon' => 'fa-clock', 'tone' => 'orange'],
            ];
        @endphp

        @include('web.components.students-stat-cards', ['cards' => $statCards, 'class' => 'admin-reveal mb-4'])

        <div class="teacher-library-layout admin-reveal" data-delay="80">
            <div>
                <div class="teacher-form-card teacher-library-upload-card mb-4">
                    <div class="mb-4">
                        <h5 class="mb-1">{{ __('teacher.digital_library.upload_study') }}</h5>
                        <p class="text-muted small mb-0">{{ __('teacher.digital_library.upload_subtitle') }}</p>
                    </div>

                    <div class="teacher-upload-zone mb-4">
                        <div class="teacher-upload-zone__icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                        <strong>{{ __('teacher.digital_library.drop_hint') }}</strong>
                        <p class="mb-0 small text-muted">{{ __('teacher.digital_library.drop_types') }}</p>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ __('teacher.digital_library.material_title') }}</label>
                            <input type="text" class="form-control" placeholder="{{ __('teacher.digital_library.material_title_ph') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('teacher.digital_library.type') }}</label>
                            <select class="form-select">
                                <option value="">{{ __('teacher.digital_library.type_ph') }}</option>
                                <option>Notes</option>
                                <option>Assignment</option>
                                <option>Reference</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('teacher.classes.class') }}</label>
                            <select class="form-select"><option>Class 10A</option><option>Class 9B</option></select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('teacher.classes.subject') }}</label>
                            <select class="form-select"><option>Mathematics</option><option>Physics</option></select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">{{ __('teacher.digital_library.syllabus_topic') }}</label>
                            <input type="text" class="form-control" value="{{ __('teacher.digital_library.syllabus_topic_ph') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">{{ __('teacher.digital_library.description') }}</label>
                            <textarea class="form-control" rows="3" placeholder="{{ __('teacher.digital_library.description_ph') }}"></textarea>
                        </div>
                    </div>

                    <label class="form-label fw-semibold mb-2">{{ __('teacher.digital_library.share_with') }}</label>
                    <div class="teacher-share-pills mb-4">
                        <button type="button" class="teacher-share-pill is-active">{{ __('teacher.digital_library.my_class') }}</button>
                        <button type="button" class="teacher-share-pill">{{ __('teacher.digital_library.all_students') }}</button>
                        <button type="button" class="teacher-share-pill">{{ __('teacher.digital_library.specific_section') }}</button>
                    </div>

                    <div class="row g-2 mb-4">
                        <div class="col-md-6">
                            <div class="form-check"><input class="form-check-input" type="checkbox" id="libnotify_upload" checked><label class="form-check-label" for="libnotify_upload">{{ __('teacher.digital_library.notify_upload') }}</label></div>
                            <div class="form-check"><input class="form-check-input" type="checkbox" id="libpin_top"><label class="form-check-label" for="libpin_top">{{ __('teacher.digital_library.pin_top') }}</label></div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check"><input class="form-check-input" type="checkbox" id="liballow_download" checked><label class="form-check-label" for="liballow_download">{{ __('teacher.digital_library.allow_download') }}</label></div>
                            <div class="form-check"><input class="form-check-input" type="checkbox" id="liblink_syllabus" checked><label class="form-check-label" for="liblink_syllabus">{{ __('teacher.digital_library.link_syllabus') }}</label></div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-outline-secondary">{{ __('teacher.lesson_plan.cancel') }}</button>
                        <button type="button" class="btn btn-dark" data-teacher-save><i class="fa-solid fa-cloud-arrow-up me-1"></i>{{ __('teacher.digital_library.upload_share') }}</button>
                    </div>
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
                                    <input type="search" class="form-control" placeholder="{{ __('teacher.digital_library.search') }}">
                                </div>
                                <div class="teacher-library-tabs">
                                    @foreach (['all', 'notes', 'pdfs', 'assignments', 'recent'] as $tab)
                                        <button type="button" class="teacher-library-tab{{ $tab === 'all' ? ' is-active' : '' }}">{{ __('teacher.digital_library.tab_' . $tab) }}</button>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card__body p-0">
                        <div class="table-wrapper border-0">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>{{ __('teacher.digital_library.material_title') }}</th>
                                        <th>{{ __('teacher.classes.class') }}</th>
                                        <th>{{ __('teacher.classes.subject') }}</th>
                                        <th>{{ __('teacher.digital_library.total_downloads') }}</th>
                                        <th>{{ __('admin.table.status') }}</th>
                                        <th class="text-end">{{ __('teacher.students.table.actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($materials as $m)
                                        <tr>
                                            <td><i class="fa-solid fa-file-{{ strtolower($m['type']) === 'pdf' ? 'pdf text-danger' : 'word text-primary' }} me-2"></i>{{ $m['title'] }}</td>
                                            <td>{{ $m['class'] }}</td>
                                            <td>{{ $m['subject'] }}</td>
                                            <td><i class="fa-solid fa-download me-1 text-muted"></i>{{ $m['downloads'] }}</td>
                                            <td><span class="badge rounded-pill text-bg-{{ $m['status'] === 'shared' ? 'success' : 'warning' }}">{{ ucfirst($m['status']) }}</span></td>
                                            <td class="text-end"><button type="button" class="btn btn-sm btn-light"><i class="fa-regular fa-eye"></i></button></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="teacher-library-sidebar">
                <div class="teacher-widget-card teacher-library-recent-card mb-3">
                    <h5 class="mb-1">{{ __('teacher.digital_library.recently_uploaded') }}</h5>
                    <p class="text-muted small mb-3">{{ __('teacher.digital_library.recent_subtitle') }}</p>
                    @foreach ($recent as $item)
                        <div class="teacher-library-recent-item">
                            <div class="teacher-library-recent-item__icon teacher-library-recent-item__icon--{{ $item['tone'] }}">
                                <i class="fa-solid {{ $item['icon'] }}"></i>
                            </div>
                            <div class="teacher-library-recent-item__body">
                                <div class="fw-semibold small">{{ $item['title'] }}</div>
                                <div class="text-muted small">{{ $item['meta'] }}</div>
                                <div class="text-muted" style="font-size:.75rem">{{ $item['time'] }}</div>
                            </div>
                            <button type="button" class="btn btn-link btn-sm text-muted p-0" title="{{ __('teacher.digital_library.share_students') }}"><i class="fa-solid fa-share-nodes"></i></button>
                        </div>
                    @endforeach
                </div>

                <div class="teacher-widget-card teacher-library-share-card mb-3">
                    <h5 class="mb-3">{{ __('teacher.digital_library.share_students') }}</h5>
                    <select class="form-select form-select-sm mb-3"><option>Class 10A</option><option>Class 9B</option></select>
                    @foreach ($students as $student)
                        <div class="teacher-student-share">
                            <div class="d-flex align-items-center gap-2">
                                <span class="teacher-student-share__avatar">{{ $student['initial'] }}</span>
                                <span class="small fw-medium">{{ $student['name'] }}</span>
                            </div>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" {{ $student['shared'] ? 'checked' : '' }}>
                            </div>
                        </div>
                    @endforeach
                    <button type="button" class="btn btn-dark btn-sm w-100 mt-3" data-teacher-save><i class="fa-solid fa-share-nodes me-1"></i>{{ __('teacher.digital_library.share_all') }}</button>
                </div>

                <div class="teacher-library-search-card">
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
                        @foreach ($searchResults as $item)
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
                                <button type="button" class="btn btn-link btn-sm text-muted" data-teacher-download><i class="fa-solid fa-download"></i></button>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="toast-container" id="teacherToastContainer" aria-live="polite"></div>
@endsection

@push('scripts')
    <script>window.teacherMessages = { saved: @json(__('teacher.digital_library.saved_preview')), downloaded: @json(__('teacher.lesson_plan.downloaded_preview')) };</script>
    <script src="{{ asset('web/js/teacher-modules.js') }}?v={{ @filemtime(public_path('web/js/teacher-modules.js')) ?: time() }}"></script>
@endpush
