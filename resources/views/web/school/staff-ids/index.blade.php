@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-tools-modules.css') }}?v={{ @filemtime(public_path('web/css/admin-tools-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="tools-module-page school-module-page">
        <div class="tools-module-page__top school-reveal">
            @include('web.components.button', ['href' => '#', 'text' => __('school.fees.print'), 'icon' => 'fa-print', 'variant' => 'outline'])
        </div>

        <div class="tools-stats school-reveal">
            <div class="tools-stat">
                <span class="tools-stat__icon tools-stat__icon--blue"><i class="fa-solid fa-users"></i></span>
                <div>
                    <span class="tools-stat__value">{{ $stats['total'] }}</span>
                    <span class="tools-stat__label">{{ __('school.staff_ids.total_staff') }}</span>
                    <span class="tools-stat__sub">{{ __('school.staff_ids.members', ['count' => $stats['total']]) }}</span>
                </div>
            </div>
            <div class="tools-stat">
                <span class="tools-stat__icon tools-stat__icon--green"><i class="fa-solid fa-chalkboard-user"></i></span>
                <div>
                    <span class="tools-stat__value">{{ $stats['teachers'] }}</span>
                    <span class="tools-stat__label">{{ __('school.staff_ids.teachers') }}</span>
                    <span class="tools-stat__sub">{{ __('school.staff_ids.active_faculty') }}</span>
                </div>
            </div>
            <div class="tools-stat">
                <span class="tools-stat__icon tools-stat__icon--violet"><i class="fa-solid fa-user-tie"></i></span>
                <div>
                    <span class="tools-stat__value">{{ $stats['admin'] }}</span>
                    <span class="tools-stat__label">{{ __('school.staff_ids.admin_staff') }}</span>
                    <span class="tools-stat__sub">{{ __('school.staff_ids.office_staff') }}</span>
                </div>
            </div>
            <div class="tools-stat">
                <span class="tools-stat__icon tools-stat__icon--orange"><i class="fa-solid fa-user-gear"></i></span>
                <div>
                    <span class="tools-stat__value">{{ $stats['coordinators'] }}</span>
                    <span class="tools-stat__label">{{ __('school.staff_ids.coordinators') }}</span>
                    <span class="tools-stat__sub">{{ __('school.staff_ids.section_heads') }}</span>
                </div>
            </div>
        </div>

        <div class="id-mgmt-layout school-reveal" data-delay="80">
            <div>
                <div class="id-mgmt-card">
                    <div class="id-mgmt-card__head">
                        <div>
                            <h3 class="id-mgmt-card__title">{{ __('school.staff_ids.search_select') }}</h3>
                            <p class="id-mgmt-card__sub">{{ __('school.staff_ids.search_sub') }}</p>
                        </div>
                        <span class="text-muted small">{{ $stats['total'] }} records</span>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-8">
                            <div class="id-mgmt-search mb-0">
                                <i class="fa-solid fa-magnifying-glass"></i>
                                <input type="search" class="form-control" id="staffIdSearch" placeholder="{{ __('school.staff_ids.search_placeholder') }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <select class="form-select"><option>{{ __('school.staff_ids.role_filter') }}</option></select>
                        </div>
                    </div>
                    <div class="table-wrapper border-0">
                        <table class="table table-hover mb-0" id="staffIdTable">
                            <thead>
                                <tr>
                                    <th>{{ __('school.staff_ids.staff_col') }}</th>
                                    <th>{{ __('school.table.role') }}</th>
                                    <th>{{ __('school.staff_ids.department') }}</th>
                                    <th>{{ __('school.staff_ids.emp_id') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($staff as $member)
                                    <tr data-search="{{ strtolower($member['name'].' '.$member['emp_id']) }}" data-staff-name="{{ $member['name'] }}" data-staff-initial="{{ $member['initial'] }}" data-staff-role="{{ $member['role'] }}" data-staff-dept="{{ $member['department'] }}" data-staff-emp="{{ $member['emp_id'] }}" class="{{ !empty($member['active']) ? 'table-active' : '' }}">
                                        <td>
                                            <div class="students-table__name">
                                                <span class="students-table__avatar">{{ $member['initial'] }}</span>
                                                {{ $member['name'] }}
                                            </div>
                                        </td>
                                        <td>{{ $member['role'] }}</td>
                                        <td>{{ $member['department'] }}</td>
                                        <td>{{ $member['emp_id'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="id-mgmt-card">
                    <h3 class="id-mgmt-card__title">{{ __('school.staff_ids.upload_photo') }}</h3>
                    <p class="id-mgmt-card__sub">{{ __('school.staff_ids.upload_hint') }}</p>
                    <label class="id-upload-zone" for="staffPhotoUpload">
                        <input type="file" id="staffPhotoUpload" class="d-none" accept="image/*">
                        <i class="fa-solid fa-cloud-arrow-up"></i>
                        <span>{{ __('school.staff_ids.drag_drop') }}</span>
                        <button type="button" class="btn btn-outline-secondary btn-sm mt-2">{{ __('school.student_ids.choose_file') }}</button>
                    </label>
                </div>
            </div>
            <div class="id-mgmt-card id-preview-card">
                <div class="id-mgmt-card__head">
                    <div>
                        <h3 class="id-mgmt-card__title">{{ __('school.staff_ids.preview_title') }}</h3>
                        <p class="id-mgmt-card__sub">{{ __('school.staff_ids.preview_sub') }}</p>
                    </div>
                </div>
                <div class="id-card-mock">
                    <div class="id-card-mock__school">{{ __('school.student_ids.school_name') }}</div>
                    <div class="id-card-mock__photo" id="staffPreviewInitial">{{ $activeStaff['initial'] }}</div>
                    <div class="id-card-mock__name" id="staffPreviewName">{{ $activeStaff['name'] }}</div>
                    <div class="id-card-mock__meta" id="staffPreviewRole">{{ $activeStaff['role'] }} · {{ $activeStaff['department'] }}</div>
                    <div class="id-card-mock__meta" id="staffPreviewEmp">{{ $activeStaff['emp_id'] }}</div>
                </div>
                <div class="id-card-mock id-card-mock--back">
                    {{ __('school.staff_ids.valid_until') }}<br>
                    House #22, St#4, Housing Colony<br>
                    www.eschool.edu.af
                </div>
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-navy"><i class="fa-solid fa-print me-2"></i>{{ __('school.staff_ids.print_card') }}</button>
                    <button type="button" class="btn btn-outline-secondary"><i class="fa-solid fa-download me-2"></i>{{ __('school.staff_ids.download_pdf') }}</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('web/js/admin-staff-ids.js') }}?v={{ @filemtime(public_path('web/js/admin-staff-ids.js')) ?: time() }}"></script>
@endpush
