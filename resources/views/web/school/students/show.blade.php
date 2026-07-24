@extends('web.layouts.school')

@php use App\Helpers\DateHelper; @endphp

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-student-show.css') }}?v={{ filemtime(public_path('web/css/admin-student-show.css')) }}" rel="stylesheet">
@endpush

@section('content')
    <div class="student-detail-page school-module-page" id="studentDetailPage"
         data-student-name="{{ $student->name }}"
         data-currency="{{ ($schoolCurrency ?? 'AFN') }}"
         data-admin-name="{{ auth('school')->user()->name ?? 'Admin' }}">
        <div class="student-detail__ambient" aria-hidden="true">
            <div class="student-detail__orb student-detail__orb--1"></div>
            <div class="student-detail__orb student-detail__orb--2"></div>
            <div class="student-detail__orb student-detail__orb--3"></div>
            <div class="student-detail__grid"></div>
        </div>

        <div class="student-detail__inner">
            {{-- Luxury hero profile --}}
            <div class="student-detail__hero school-reveal">
                <span class="student-detail__hero-glow" aria-hidden="true"></span>
                <span class="student-detail__hero-shimmer" aria-hidden="true"></span>

                <div class="student-detail__hero-main">
                    <div class="student-detail__avatar-wrap">
                        @if ($student->photo_url)
                            <img src="{{ $student->photo_url }}" alt="" class="student-detail__avatar student-detail__avatar--img">
                        @else
                            <span class="student-detail__avatar">{{ $student->initial }}</span>
                        @endif
                        <span class="student-detail__avatar-ring" aria-hidden="true"></span>
                    </div>
                    <div class="student-detail__identity">
                        <div class="student-detail__chips">
                            <span class="student-detail__chip student-detail__chip--code">{{ $student->code }}</span>
                            <span class="student-detail__chip student-detail__chip--class">Class {{ $student->class }}{{ $student->section ? ' · '.$student->section : '' }}</span>
                            <span class="student-detail__chip student-detail__chip--{{ $student->status === 'active' ? 'active' : 'inactive' }}">
                                {{ $student->status === 'active' ? __('school.branches.active') : __('school.branches.inactive') }}
                            </span>
                        </div>
                        <h2 class="student-detail__name">{{ $student->name }}</h2>
                        <p class="student-detail__subtitle">
                            <i class="fa-solid fa-user-tie"></i>
                            {{ $student->guardian_name ?? __('school.students.guardian') }}
                            @if ($student->branch)
                                <span class="student-detail__subtitle-dot">·</span>
                                <i class="fa-solid fa-code-branch"></i>{{ $student->branch->name }}
                            @endif
                        </p>
                    </div>
                </div>

                <div class="student-detail__hero-side">
                    <button type="button" class="student-detail__terminate" data-bs-toggle="modal" data-bs-target="#terminateStudentModal">
                        <i class="fa-solid fa-user-xmark"></i>{{ __('school.students.terminate') }}
                    </button>
                    <label class="student-detail__star">
                        <input type="checkbox" class="student-detail__star-input">
                        <span class="student-detail__star-box"><i class="fa-regular fa-star"></i></span>
                        <span>{{ __('school.students.star_student') }}</span>
                    </label>
                </div>
            </div>

            {{-- Quick actions --}}
            <div class="student-detail__actions-wrap school-reveal" data-delay="60">
                <div class="student-detail__actions">
                    <button type="button" class="student-detail__action-btn" data-action="change_family" data-bs-toggle="modal" data-bs-target="#changeFamilyModal"><i class="fa-solid fa-people-arrows"></i>{{ __('school.students.change_family') }}</button>
                    <button type="button" class="student-detail__action-btn student-detail__action-btn--whatsapp" data-action="whatsapp" data-bs-toggle="modal" data-bs-target="#whatsappModal"><i class="fa-brands fa-whatsapp"></i>{{ __('school.students.send_whatsapp') }}</button>
                    <button type="button" class="student-detail__action-btn" data-action="record_fine" data-bs-toggle="modal" data-bs-target="#recordFineModal"><i class="fa-solid fa-file-invoice-dollar"></i>{{ __('school.students.record_fine') }}</button>
                    <button type="button" class="student-detail__action-btn" data-action="recurring" data-bs-toggle="modal" data-bs-target="#recurringPaymentModal"><i class="fa-solid fa-rotate"></i>{{ __('school.students.add_recurring') }}</button>
                    <button type="button" class="student-detail__action-btn" data-action="document" data-bs-toggle="modal" data-bs-target="#addDocumentModal"><i class="fa-solid fa-folder-plus"></i>{{ __('school.students.add_document') }}</button>
                    <button type="button" class="student-detail__action-btn" data-action="certificate" data-bs-toggle="modal" data-bs-target="#issueCertificateModal"><i class="fa-solid fa-certificate"></i>{{ __('school.students.issue_certificate') }}</button>
                    <button type="button" class="student-detail__action-btn" data-action="observation" data-bs-toggle="modal" data-bs-target="#addObservationModal"><i class="fa-solid fa-eye"></i>{{ __('school.students.add_observation') }}</button>
                </div>
            </div>

            {{-- Finance stats --}}
            <div class="student-detail__stats school-reveal" data-delay="80">
                <div class="student-detail__stat student-detail__stat--due">
                    <span class="student-detail__stat-blob" aria-hidden="true"></span>
                    <span class="student-detail__stat-icon"><i class="fa-solid fa-circle-exclamation"></i></span>
                    <div class="student-detail__stat-body">
                        <span class="student-detail__stat-label">{{ __('school.students.total_due') }}</span>
                        <span class="student-detail__stat-value"><span data-counter="{{ (int) $finance['total_due'] }}">0</span> <small>{{ ($schoolCurrency ?? 'AFN') }}</small></span>
                    </div>
                </div>
                <div class="student-detail__stat student-detail__stat--paid">
                    <span class="student-detail__stat-blob" aria-hidden="true"></span>
                    <span class="student-detail__stat-icon"><i class="fa-solid fa-circle-check"></i></span>
                    <div class="student-detail__stat-body">
                        <span class="student-detail__stat-label">{{ __('school.students.total_paid') }}</span>
                        <span class="student-detail__stat-value"><span data-counter="{{ (int) $finance['total_paid'] }}">0</span> <small>{{ ($schoolCurrency ?? 'AFN') }}</small></span>
                    </div>
                </div>
                <div class="student-detail__stat student-detail__stat--balance">
                    <span class="student-detail__stat-blob" aria-hidden="true"></span>
                    <span class="student-detail__stat-icon"><i class="fa-solid fa-wallet"></i></span>
                    <div class="student-detail__stat-body">
                        <span class="student-detail__stat-label">{{ __('school.students.total_balance') }}</span>
                        <span class="student-detail__stat-value"><span data-counter="{{ (int) $finance['total_balance'] }}">0</span> <small>{{ ($schoolCurrency ?? 'AFN') }}</small></span>
                    </div>
                </div>
            </div>

            {{-- Info columns --}}
            <div class="row g-4 student-detail__info school-reveal" data-delay="100">
                <div class="col-lg-4">
                    <div class="student-detail__card">
                        <div class="student-detail__card-head">
                            <div class="student-detail__card-head-left">
                                <span class="student-detail__card-icon"><i class="fa-solid fa-user"></i></span>
                                <h3 class="student-detail__card-title">{{ __('school.students.about') }}</h3>
                            </div>
                            <button type="button" class="student-detail__edit-btn" data-edit="about" data-bs-toggle="modal" data-bs-target="#editAboutModal"><i class="fa-solid fa-pen"></i>{{ __('common.buttons.edit') }}</button>
                        </div>
                        <ul class="student-detail__meta">
                            <li><span class="student-detail__meta-icon"><i class="fa-solid fa-hashtag"></i></span><span class="student-detail__meta-label">{{ __('school.students.roll_no') }}</span><strong>{{ $student->roll_no }}</strong></li>
                            <li><span class="student-detail__meta-icon"><i class="fa-solid fa-user"></i></span><span class="student-detail__meta-label">{{ __('school.students.name') }}</span><strong>{{ $student->name }}</strong></li>
                            <li><span class="student-detail__meta-icon"><i class="fa-solid fa-user-tie"></i></span><span class="student-detail__meta-label">{{ __('school.students.guardian') }}</span><strong>{{ $student->guardian_name ?? '—' }}</strong></li>
                            <li><span class="student-detail__meta-icon"><i class="fa-solid fa-mosque"></i></span><span class="student-detail__meta-label">{{ __('school.students.religion') }}</span><strong>{{ $student->religion }}</strong></li>
                            <li><span class="student-detail__meta-icon"><i class="fa-solid fa-venus-mars"></i></span><span class="student-detail__meta-label">{{ __('school.students.gender') }}</span><strong>{{ $student->gender === 'male' ? __('school.students.gender_male') : __('school.students.gender_female') }}</strong></li>
                            <li><span class="student-detail__meta-icon"><i class="fa-solid fa-cake-candles"></i></span><span class="student-detail__meta-label">{{ __('school.students.dob') }}</span><strong>{{ DateHelper::formatLong($student->date_of_birth) }}</strong></li>
                            <li><span class="student-detail__meta-icon"><i class="fa-solid fa-money-bill"></i></span><span class="student-detail__meta-label">{{ __('school.students.admission_fee') }}</span><strong>{{ $student->admission_fee ? number_format($student->admission_fee, 0).' '.($schoolCurrency ?? 'AFN') : '—' }}</strong></li>
                            <li><span class="student-detail__meta-icon"><i class="fa-solid fa-piggy-bank"></i></span><span class="student-detail__meta-label">{{ __('school.students.fund') }}</span><strong>{{ $student->fund ? number_format($student->fund, 0).' '.($schoolCurrency ?? 'AFN') : '—' }}</strong></li>
                            <li><span class="student-detail__meta-icon"><i class="fa-solid fa-shield-halved"></i></span><span class="student-detail__meta-label">{{ __('school.students.security') }}</span><strong>{{ $student->security ? number_format($student->security, 0).' '.($schoolCurrency ?? 'AFN') : '—' }}</strong></li>
                            <li><span class="student-detail__meta-icon"><i class="fa-solid fa-clock"></i></span><span class="student-detail__meta-label">{{ __('school.students.pending_dues') }}</span><strong>{{ $student->pending_dues ? number_format($student->pending_dues, 0).' '.($schoolCurrency ?? 'AFN') : '—' }}</strong></li>
                            <li><span class="student-detail__meta-icon"><i class="fa-solid fa-percent"></i></span><span class="student-detail__meta-label">{{ __('school.students.discount') }}</span><strong>{{ $student->discount_label }}</strong></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="student-detail__card">
                        <div class="student-detail__card-head">
                            <div class="student-detail__card-head-left">
                                <span class="student-detail__card-icon student-detail__card-icon--blue"><i class="fa-solid fa-chalkboard"></i></span>
                                <h3 class="student-detail__card-title">{{ __('school.students.class_info') }}</h3>
                            </div>
                            <div class="student-detail__card-head-actions">
                                <button type="button" class="student-detail__edit-btn" data-edit="section" data-bs-toggle="modal" data-bs-target="#changeSectionModal"><i class="fa-solid fa-layer-group"></i>{{ __('school.students.change_section') }}</button>
                                <button type="button" class="student-detail__edit-btn student-detail__edit-btn--navy" data-edit="promote" data-bs-toggle="modal" data-bs-target="#promoteStudentModal"><i class="fa-solid fa-arrow-up"></i>{{ __('school.students.promote_class') }}</button>
                            </div>
                        </div>
                        <ul class="student-detail__meta">
                            <li><span class="student-detail__meta-icon"><i class="fa-solid fa-chalkboard"></i></span><span class="student-detail__meta-label">{{ __('school.table.class') }}</span><strong>{{ $student->class }}</strong></li>
                            <li><span class="student-detail__meta-icon"><i class="fa-solid fa-layer-group"></i></span><span class="student-detail__meta-label">{{ __('school.table.section') }}</span><strong>{{ $student->section ?? '—' }}</strong></li>
                            <li><span class="student-detail__meta-icon"><i class="fa-solid fa-coins"></i></span><span class="student-detail__meta-label">{{ __('school.students.class_fee') }}</span><strong>—</strong></li>
                            <li><span class="student-detail__meta-icon"><i class="fa-solid fa-calendar-check"></i></span><span class="student-detail__meta-label">{{ __('school.students.admission_date') }}</span><strong>{{ DateHelper::formatLong($student->created_at) }}</strong></li>
                            <li><span class="student-detail__meta-icon"><i class="fa-solid fa-calendar-day"></i></span><span class="student-detail__meta-label">{{ __('school.students.fee_starts_from') }}</span><strong>{{ DateHelper::formatLong($student->fee_starts_from) }}</strong></li>
                            @if ($student->branch)
                                <li><span class="student-detail__meta-icon"><i class="fa-solid fa-code-branch"></i></span><span class="student-detail__meta-label">{{ __('school.branches.title') }}</span><strong>{{ $student->branch->name }}</strong></li>
                            @endif
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="student-detail__card">
                        <div class="student-detail__card-head">
                            <div class="student-detail__card-head-left">
                                <span class="student-detail__card-icon student-detail__card-icon--violet"><i class="fa-solid fa-people-roof"></i></span>
                                <h3 class="student-detail__card-title">{{ __('school.students.family_info') }}</h3>
                            </div>
                            <button type="button" class="student-detail__edit-btn" data-edit="family" data-bs-toggle="modal" data-bs-target="#editFamilyModal"><i class="fa-solid fa-pen"></i>{{ __('common.buttons.edit') }}</button>
                        </div>
                        <ul class="student-detail__meta">
                            <li><span class="student-detail__meta-icon"><i class="fa-solid fa-user-tie"></i></span><span class="student-detail__meta-label">{{ __('school.students.guardian') }}</span><strong>{{ $student->guardian_name ?? '—' }}</strong></li>
                            <li><span class="student-detail__meta-icon"><i class="fa-solid fa-phone"></i></span><span class="student-detail__meta-label">{{ __('school.students.phone') }}</span><strong>—</strong></li>
                            <li><span class="student-detail__meta-icon"><i class="fa-brands fa-whatsapp"></i></span><span class="student-detail__meta-label">{{ __('school.students.whatsapp') }}</span><strong>—</strong></li>
                            <li><span class="student-detail__meta-icon"><i class="fa-solid fa-envelope"></i></span><span class="student-detail__meta-label">{{ __('school.students.email') }}</span><strong>—</strong></li>
                            <li><span class="student-detail__meta-icon"><i class="fa-solid fa-location-dot"></i></span><span class="student-detail__meta-label">{{ __('school.students.address') }}</span><strong>{{ $student->branch?->city ?? '—' }}</strong></li>
                            <li><span class="student-detail__meta-icon"><i class="fa-solid fa-id-card"></i></span><span class="student-detail__meta-label">{{ __('school.students.cnic') }}</span><strong>{{ $student->cnic ?? '—' }}</strong></li>
                        </ul>
                    </div>
                </div>
            </div>

            {{-- Tabbed records --}}
            <div class="students-panel student-detail__panel school-reveal" data-delay="140">
                <div class="students-panel__tabs" role="tablist">
                    <button type="button" class="students-tab is-active" role="tab" aria-selected="true" data-students-tab="fines"><i class="fa-solid fa-file-invoice-dollar me-2"></i>{{ __('school.students.tab_fines') }}</button>
                    <button type="button" class="students-tab" role="tab" aria-selected="false" data-students-tab="transactions"><i class="fa-solid fa-money-bill-transfer me-2"></i>{{ __('school.students.tab_transactions') }}</button>
                    <button type="button" class="students-tab" role="tab" aria-selected="false" data-students-tab="activities"><i class="fa-solid fa-clock-rotate-left me-2"></i>{{ __('school.students.tab_activities') }}</button>
                    <button type="button" class="students-tab" role="tab" aria-selected="false" data-students-tab="documents"><i class="fa-solid fa-folder-open me-2"></i>{{ __('school.students.documents') }}</button>
                    <button type="button" class="students-tab" role="tab" aria-selected="false" data-students-tab="certificates"><i class="fa-solid fa-certificate me-2"></i>{{ __('school.students.tab_certificates') }}</button>
                </div>

                <div class="students-tab-panel is-active" data-students-panel="fines">
                    <div class="card__body p-0">
                        <div class="table-wrapper border-0">
                            <table class="table table-hover mb-0 school-table">
                                <thead>
                                    <tr>
                                        <th>{{ __('school.students.amount') }}</th>
                                        <th>{{ __('school.students.reason') }}</th>
                                        <th>{{ __('school.students.created_by') }}</th>
                                        <th>{{ __('school.students.created_at') }}</th>
                                        <th>{{ __('school.table.status') }}</th>
                                        <th>{{ __('school.students.action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($fines as $fine)
                                        <tr class="school-table__row">
                                            <td class="fw-semibold">{{ number_format($fine['amount'], 0) }} {{ ($schoolCurrency ?? 'AFN') }}</td>
                                            <td>{{ $fine['reason'] }}</td>
                                            <td>{{ $fine['created_by'] }}</td>
                                            <td>{{ DateHelper::formatLong($fine['created_at']) }}</td>
                                            <td>
                                                @include('web.components.badge', [
                                                    'type' => $fine['status'] === 'paid' ? 'success' : 'warning',
                                                    'text' => $fine['status'] === 'paid' ? __('school.students.paid') : __('school.students.pending'),
                                                ])
                                            </td>
                                            <td>
                                                <div class="student-detail__row-actions">
                                                    <button type="button" class="student-detail__row-btn" title="{{ __('common.buttons.edit') }}"><i class="fa-solid fa-pen"></i></button>
                                                    <button type="button" class="student-detail__row-btn student-detail__row-btn--danger" title="{{ __('common.buttons.delete') }}"><i class="fa-solid fa-trash"></i></button>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6">
                                                <div class="student-detail__empty">
                                                    <i class="fa-solid fa-file-invoice-dollar"></i>
                                                    <p>{{ __('school.students.no_fines') }}</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="students-tab-panel" data-students-panel="transactions" hidden>
                    <div class="card__body p-0">
                        <div class="table-wrapper border-0">
                            <table class="table table-hover mb-0 school-table">
                                <thead>
                                    <tr>
                                        <th>{{ __('school.students.amount') }}</th>
                                        <th>{{ __('school.students.reason') }}</th>
                                        <th>{{ __('school.students.created_by') }}</th>
                                        <th>{{ __('school.students.created_at') }}</th>
                                        <th>{{ __('school.table.status') }}</th>
                                        <th>{{ __('school.students.action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="6">
                                            <div class="student-detail__empty">
                                                <i class="fa-solid fa-money-bill-transfer"></i>
                                                <p>{{ __('school.students.no_transactions') }}</p>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="students-tab-panel" data-students-panel="activities" hidden>
                    <div class="card__body p-0">
                        <div class="table-wrapper border-0">
                            <table class="table table-hover mb-0 school-table">
                                <thead>
                                    <tr>
                                        <th>{{ __('school.students.action') }}</th>
                                        <th>{{ __('school.students.created_by') }}</th>
                                        <th>{{ __('school.students.created_at') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($activities as $activity)
                                        <tr class="school-table__row">
                                            <td>{{ $activity['action'] }}</td>
                                            <td>{{ $activity['user'] }}</td>
                                            <td>{{ DateHelper::formatLong($activity['date']) }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3">
                                                <div class="student-detail__empty">
                                                    <i class="fa-solid fa-clock-rotate-left"></i>
                                                    <p>{{ __('school.students.no_activities') }}</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="students-tab-panel" data-students-panel="documents" hidden>
                    <div class="card__body p-0">
                        <div class="table-wrapper border-0">
                            <table class="table table-hover mb-0 school-table">
                                <thead>
                                    <tr>
                                        <th>{{ __('school.students.document_name') }}</th>
                                        <th>{{ __('school.students.created_at') }}</th>
                                        <th>{{ __('school.students.action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($student->documents as $document)
                                        <tr class="school-table__row">
                                            <td class="fw-semibold">{{ $document->name }}</td>
                                            <td>{{ DateHelper::formatLong($document->created_at) }}</td>
                                            <td>
                                                <div class="student-detail__row-actions">
                                                    @if ($document->file_url)
                                                        <a href="{{ $document->file_url }}" target="_blank" class="student-detail__row-btn" title="{{ __('common.buttons.view') }}"><i class="fa-solid fa-eye"></i></a>
                                                    @endif
                                                    <button type="button" class="student-detail__row-btn student-detail__row-btn--danger" title="{{ __('common.buttons.delete') }}"><i class="fa-solid fa-trash"></i></button>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3">
                                                <div class="student-detail__empty">
                                                    <i class="fa-solid fa-folder-open"></i>
                                                    <p>{{ __('school.students.no_documents') }}</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="students-tab-panel" data-students-panel="certificates" hidden>
                    <div class="card__body p-0">
                        <div class="table-wrapper border-0">
                            <table class="table table-hover mb-0 school-table">
                                <thead>
                                    <tr>
                                        <th>{{ __('school.students.document_name') }}</th>
                                        <th>{{ __('school.students.created_at') }}</th>
                                        <th>{{ __('school.students.action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="3">
                                            <div class="student-detail__empty">
                                                <i class="fa-solid fa-certificate"></i>
                                                <p>{{ __('school.students.no_certificates') }}</p>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('modals')
    @include('web.school.students.partials.modals')
@endpush

@push('scripts')
    <script>
        window.studentModalMessages = {
            saved: @json(__('school.students.saved_preview')),
            terminated: @json(__('school.students.terminated_preview')),
            messageSent: @json(__('school.students.message_sent')),
            fineRecorded: @json(__('school.students.fine_recorded')),
            documentUploaded: @json(__('school.students.document_uploaded')),
            certificateIssued: @json(__('school.students.certificate_issued')),
            observationCreated: @json(__('school.students.observation_created')),
            studentPromoted: @json(__('school.students.student_promoted')),
        };
    </script>
    <script src="{{ asset('web/js/admin-student-modals.js') }}?v={{ filemtime(public_path('web/js/admin-student-modals.js')) }}"></script>
@endpush
