@extends('web.layouts.teacher')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ @filemtime(public_path('web/css/admin-students.css')) ?: time() }}" rel="stylesheet">
    <link href="{{ asset('web/css/teacher-modules.css') }}?v={{ @filemtime(public_path('web/css/teacher-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="teacher-module-page school-module-page students-page school-reveal">
        <div class="teacher-id-preview mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
                <div>
                    <h5 class="mb-1">{{ __('teacher.id_card.preview_title') }}</h5>
                    <p class="text-muted small mb-0">{{ __('teacher.id_card.preview_desc') }}</p>
                </div>
                <div class="teacher-id-toggle">
                    <button type="button" class="teacher-id-toggle__btn is-active" data-id-side="front">{{ __('teacher.id_card.front') }}</button>
                    <button type="button" class="teacher-id-toggle__btn" data-id-side="back">{{ __('teacher.id_card.back') }}</button>
                </div>
            </div>

            <div class="teacher-id-card" id="teacherIdFront">
                <div class="teacher-id-card__head">
                    <div>
                        <div class="fw-bold"><i class="fa-solid fa-graduation-cap me-1"></i> {{ $card['school_name'] }}</div>
                        <div class="small opacity-75">{{ __('teacher.id_card.empowering') }}</div>
                    </div>
                    <div class="text-end small">
                        <div>ID CARD</div>
                        <div>{{ $card['session'] }}</div>
                    </div>
                </div>
                <div class="teacher-id-card__body">
                    <div class="teacher-id-card__photo"><i class="fa-solid fa-user"></i></div>
                    <div>
                        <div class="fw-bold fs-5">{{ $card['name'] }}</div>
                        <div class="text-muted small">{{ $card['role'] }}</div>
                        <div class="text-muted small">{{ $card['department'] }}</div>
                        <div class="mt-2"><span class="badge bg-light text-dark">{{ $card['employee_id'] }}</span></div>
                        <span class="badge rounded-pill text-bg-success mt-2">{{ $card['status'] }}</span>
                    </div>
                </div>
                <div class="teacher-id-card__foot">
                    <span>{{ $card['address'] }}</span>
                    <span class="text-center"><i class="fa-solid fa-qrcode fa-lg"></i><br>{{ __('teacher.id_card.scan_verify') }}</span>
                </div>
            </div>

            <div class="teacher-id-card teacher-id-card--back d-none" id="teacherIdBack">
                <div class="teacher-id-card__head">
                    <div class="fw-bold">{{ $card['school_name'] }}</div>
                    <div class="small">{{ __('teacher.id_card.back') }}</div>
                </div>
                <div class="teacher-id-card__body teacher-id-card__body--stack">
                    <div class="teacher-detail-box mb-2"><div class="teacher-detail-box__label">{{ __('teacher.id_card.blood_group') }}</div><div class="teacher-detail-box__value">{{ $card['blood_group'] }}</div></div>
                    <div class="teacher-detail-box mb-2"><div class="teacher-detail-box__label">{{ __('teacher.id_card.emergency_contact') }}</div><div class="teacher-detail-box__value">{{ $card['emergency'] }}</div></div>
                    <div class="teacher-detail-box mb-2"><div class="teacher-detail-box__label">{{ __('teacher.id_card.date_of_issue') }}</div><div class="teacher-detail-box__value">{{ $card['issue_date'] }}</div></div>
                    <div class="teacher-detail-box mb-2"><div class="teacher-detail-box__label">{{ __('teacher.id_card.valid_until') }}</div><div class="teacher-detail-box__value">{{ $card['valid_until'] }}</div></div>
                    <div class="teacher-detail-box"><div class="teacher-detail-box__label">Phone</div><div class="teacher-detail-box__value">{{ $card['phone'] }}</div></div>
                </div>
                <div class="teacher-id-card__foot">
                    <span>{{ $card['address'] }}</span>
                    <span class="small">If found, please return to school office.</span>
                </div>
            </div>

            <div class="d-flex flex-wrap justify-content-center gap-2 mt-4">
                <a href="{{ route('teacher.id-card.print') }}" class="btn btn-navy" target="_blank" rel="noopener" data-skip-preview>
                    <i class="fa-solid fa-print me-1"></i>{{ __('teacher.id_card.print') }}
                </a>
                <a href="{{ route('teacher.id-card.download') }}" class="btn btn-outline-secondary" data-skip-preview>
                    <i class="fa-solid fa-download me-1"></i>{{ __('teacher.id_card.download_pdf') }}
                </a>
            </div>
        </div>

        <div class="teacher-form-card">
            <h5 class="mb-1">{{ __('teacher.id_card.card_details') }}</h5>
            <p class="text-muted small mb-4">Personal & employment information on file</p>
            <div class="teacher-detail-grid">
                <div class="teacher-detail-box"><div class="teacher-detail-box__label">{{ __('teacher.id_card.name') }}</div><div class="teacher-detail-box__value">{{ $card['name'] }}</div></div>
                <div class="teacher-detail-box"><div class="teacher-detail-box__label">{{ __('teacher.id_card.employee_id') }}</div><div class="teacher-detail-box__value">{{ $card['employee_id'] }}</div></div>
                <div class="teacher-detail-box"><div class="teacher-detail-box__label">{{ __('teacher.id_card.role') }}</div><div class="teacher-detail-box__value">{{ $card['role'] }}</div></div>
                <div class="teacher-detail-box"><div class="teacher-detail-box__label">{{ __('teacher.id_card.department') }}</div><div class="teacher-detail-box__value">{{ $card['department'] }}</div></div>
                <div class="teacher-detail-box"><div class="teacher-detail-box__label">{{ __('teacher.id_card.date_of_issue') }}</div><div class="teacher-detail-box__value">{{ $card['issue_date'] }}</div></div>
                <div class="teacher-detail-box"><div class="teacher-detail-box__label">{{ __('teacher.id_card.valid_until') }}</div><div class="teacher-detail-box__value">{{ $card['valid_until'] }}</div></div>
                <div class="teacher-detail-box"><div class="teacher-detail-box__label">{{ __('teacher.id_card.blood_group') }}</div><div class="teacher-detail-box__value">{{ $card['blood_group'] }}</div></div>
                <div class="teacher-detail-box"><div class="teacher-detail-box__label">{{ __('teacher.id_card.emergency_contact') }}</div><div class="teacher-detail-box__value">{{ $card['emergency'] }}</div></div>
            </div>
            <div class="alert alert-info d-flex align-items-center gap-2 mt-4 mb-0">
                <i class="fa-solid fa-circle-info"></i>
                <span>{{ __('teacher.id_card.card_info') }}</span>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('web/js/teacher-modules.js') }}?v={{ @filemtime(public_path('web/js/teacher-modules.js')) ?: time() }}"></script>
@endpush
