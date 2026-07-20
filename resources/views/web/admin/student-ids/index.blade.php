@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-tools-modules.css') }}?v={{ @filemtime(public_path('web/css/admin-tools-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="tools-module-page admin-module-page">
        <div class="tools-module-page__top admin-reveal">
            @include('web.components.button', ['href' => '#', 'text' => __('admin.fees.print'), 'icon' => 'fa-print', 'variant' => 'outline'])
        </div>

        <div class="tools-stats admin-reveal">
            <div class="tools-stat">
                <span class="tools-stat__icon tools-stat__icon--blue"><i class="fa-solid fa-user-graduate"></i></span>
                <div>
                    <span class="tools-stat__value">{{ number_format($stats['total']) }}</span>
                    <span class="tools-stat__label">{{ __('admin.student_ids.total_students') }}</span>
                    <span class="tools-stat__sub">{{ __('admin.student_ids.across_classes') }}</span>
                </div>
            </div>
            <div class="tools-stat">
                <span class="tools-stat__icon tools-stat__icon--green"><i class="fa-solid fa-id-card"></i></span>
                <div>
                    <span class="tools-stat__value">{{ number_format($stats['generated']) }}</span>
                    <span class="tools-stat__label">{{ __('admin.student_ids.generated') }}</span>
                    <span class="tools-stat__badge tools-stat__badge--green">{{ __('admin.student_ids.complete_pct', ['pct' => $stats['pct']]) }}</span>
                </div>
            </div>
            <div class="tools-stat">
                <span class="tools-stat__icon tools-stat__icon--amber"><i class="fa-solid fa-clock"></i></span>
                <div>
                    <span class="tools-stat__value">{{ $stats['pending'] }}</span>
                    <span class="tools-stat__label">{{ __('admin.student_ids.pending') }}</span>
                    <span class="tools-stat__sub">{{ __('admin.student_ids.awaiting_photo') }}</span>
                </div>
            </div>
        </div>

        <div class="id-mgmt-layout admin-reveal" data-delay="80">
            <div>
                <div class="id-mgmt-card">
                    <div class="id-mgmt-card__head">
                        <div>
                            <h3 class="id-mgmt-card__title">{{ __('admin.student_ids.search_select') }}</h3>
                            <p class="id-mgmt-card__sub">{{ __('admin.student_ids.records', ['count' => $stats['total']]) }}</p>
                        </div>
                    </div>
                    <div class="id-mgmt-search">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="search" class="form-control" id="studentIdSearch" placeholder="{{ __('admin.student_ids.search_placeholder') }}">
                    </div>
                    <div class="table-wrapper border-0">
                        <table class="table table-hover mb-0" id="studentIdTable">
                            <thead>
                                <tr>
                                    <th>{{ __('admin.student_ids.student_col') }}</th>
                                    <th>{{ __('admin.table.class') }}</th>
                                    <th>{{ __('admin.student_ids.roll') }}</th>
                                    <th>{{ __('admin.student_ids.student_id') }}</th>
                                    <th>{{ __('admin.table.status') }}</th>
                                    <th>{{ __('admin.table.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($students as $s)
                                    <tr data-search="{{ strtolower($s['name'].' '.$s['roll'].' '.$s['student_id']) }}" data-student-id="{{ $s['id'] }}" data-student-name="{{ $s['name'] }}" data-student-initial="{{ $s['initial'] }}" data-student-class="{{ $s['class'] }}-{{ $s['section'] }}" class="{{ !empty($s['active']) ? 'table-active' : '' }}">
                                        <td>
                                            <div class="students-table__name">
                                                <span class="students-table__avatar">{{ $s['initial'] }}</span>
                                                {{ $s['name'] }}
                                            </div>
                                        </td>
                                        <td>{{ $s['class'] }}-{{ $s['section'] }}</td>
                                        <td>{{ $s['roll'] }}</td>
                                        <td>{{ $s['student_id'] }}</td>
                                        <td><span class="id-status--{{ $s['status'] }}">{{ $s['status'] === 'generated' ? __('admin.student_ids.generated_status') : __('admin.student_ids.pending_status') }}</span></td>
                                        <td>
                                            <button type="button" class="btn btn-link btn-sm p-0">{{ $s['status'] === 'generated' ? __('admin.student_ids.view') : __('admin.student_ids.generate') }}</button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="id-mgmt-card">
                    <h3 class="id-mgmt-card__title">{{ __('admin.student_ids.upload_photo') }}</h3>
                    <p class="id-mgmt-card__sub">{{ __('admin.student_ids.upload_hint') }}</p>
                    <label class="id-upload-zone" for="studentPhotoUpload">
                        <input type="file" id="studentPhotoUpload" class="d-none" accept="image/*">
                        <i class="fa-solid fa-cloud-arrow-up"></i>
                        <span>{{ __('admin.student_ids.click_upload') }}</span>
                        <button type="button" class="btn btn-outline-secondary btn-sm mt-2">{{ __('admin.student_ids.choose_file') }}</button>
                    </label>
                </div>
            </div>
            <div class="id-mgmt-card id-preview-card">
                <div class="id-mgmt-card__head">
                    <div>
                        <h3 class="id-mgmt-card__title">{{ __('admin.student_ids.preview_title') }}</h3>
                        <p class="id-mgmt-card__sub">{{ __('admin.student_ids.preview_sub') }}</p>
                    </div>
                    <span class="id-preview-card__live">{{ __('admin.student_ids.live') }}</span>
                </div>
                <div class="id-card-mock">
                    <div class="id-card-mock__school">{{ __('admin.student_ids.school_name') }}</div>
                    <div class="id-card-mock__photo" id="idPreviewInitial">{{ $activeStudent['initial'] }}</div>
                    <div class="id-card-mock__name" id="idPreviewName">{{ $activeStudent['name'] }}</div>
                    <div class="id-card-mock__meta" id="idPreviewClass">Class {{ $activeStudent['class'] }}-{{ $activeStudent['section'] }}</div>
                    <div class="id-card-mock__meta">{{ $activeStudent['student_id'] }}</div>
                </div>
                <div class="id-card-mock id-card-mock--back">
                    <strong>{{ __('admin.student_ids.school_name') }}</strong><br>
                    Emergency Contact · +93 300 0000000<br>
                    {{ __('admin.student_ids.valid_till') }}: Dec 2025
                </div>
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-navy"><i class="fa-solid fa-print me-2"></i>{{ __('admin.student_ids.print_card') }}</button>
                    <button type="button" class="btn btn-outline-secondary"><i class="fa-solid fa-download me-2"></i>{{ __('admin.student_ids.download_pdf') }}</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('web/js/admin-student-ids.js') }}?v={{ @filemtime(public_path('web/js/admin-student-ids.js')) ?: time() }}"></script>
@endpush
