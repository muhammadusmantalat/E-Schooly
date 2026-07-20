@extends('web.layouts.admin')

@php use App\Helpers\DateHelper; @endphp

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-student-show.css') }}?v={{ filemtime(public_path('web/css/admin-student-show.css')) }}" rel="stylesheet">
@endpush

@section('content')
    <div class="student-detail-page admin-module-page" id="studentDetailPage"
         data-student-name="{{ $student->name }}"
         data-currency="{{ __('admin.dashboard.currency') }}"
         data-admin-name="{{ auth('admin')->user()->name ?? 'Admin' }}">
        <div class="student-detail__ambient" aria-hidden="true">
            <div class="student-detail__orb student-detail__orb--1"></div>
            <div class="student-detail__orb student-detail__orb--2"></div>
            <div class="student-detail__orb student-detail__orb--3"></div>
            <div class="student-detail__grid"></div>
        </div>

        <div class="student-detail__inner">
            {{-- Luxury hero profile --}}
            <div class="student-detail__hero admin-reveal">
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
                                {{ $student->status === 'active' ? __('admin.branches.active') : __('admin.branches.inactive') }}
                            </span>
                        </div>
                        <h2 class="student-detail__name">{{ $student->name }}</h2>
                        <p class="student-detail__subtitle">
                            <i class="fa-solid fa-user-tie"></i>
                            {{ $student->guardian_name ?? __('admin.students.guardian') }}
                            @if ($student->branch)
                                <span class="student-detail__subtitle-dot">·</span>
                                <i class="fa-solid fa-code-branch"></i>{{ $student->branch->name }}
                            @endif
                        </p>
                    </div>
                </div>

                <div class="student-detail__hero-side">
                    <button type="button" class="student-detail__terminate" data-bs-toggle="modal" data-bs-target="#terminateStudentModal">
                        <i class="fa-solid fa-user-xmark"></i>{{ __('admin.students.terminate') }}
                    </button>
                    <label class="student-detail__star">
                        <input type="checkbox" class="student-detail__star-input">
                        <span class="student-detail__star-box"><i class="fa-regular fa-star"></i></span>
                        <span>{{ __('admin.students.star_student') }}</span>
                    </label>
                </div>
            </div>

            {{-- Quick actions --}}
            <div class="student-detail__actions-wrap admin-reveal" data-delay="60">
                <div class="student-detail__actions">
                    <button type="button" class="student-detail__action-btn" data-action="change_family" data-bs-toggle="modal" data-bs-target="#changeFamilyModal"><i class="fa-solid fa-people-arrows"></i>{{ __('admin.students.change_family') }}</button>
                    <button type="button" class="student-detail__action-btn student-detail__action-btn--whatsapp" data-action="whatsapp" data-bs-toggle="modal" data-bs-target="#whatsappModal"><i class="fa-brands fa-whatsapp"></i>{{ __('admin.students.send_whatsapp') }}</button>
                    <button type="button" class="student-detail__action-btn" data-action="record_fine" data-bs-toggle="modal" data-bs-target="#recordFineModal"><i class="fa-solid fa-file-invoice-dollar"></i>{{ __('admin.students.record_fine') }}</button>
                    <button type="button" class="student-detail__action-btn" data-action="recurring" data-bs-toggle="modal" data-bs-target="#recurringPaymentModal"><i class="fa-solid fa-rotate"></i>{{ __('admin.students.add_recurring') }}</button>
                    <button type="button" class="student-detail__action-btn" data-action="document" data-bs-toggle="modal" data-bs-target="#addDocumentModal"><i class="fa-solid fa-folder-plus"></i>{{ __('admin.students.add_document') }}</button>
                    <button type="button" class="student-detail__action-btn" data-action="certificate" data-bs-toggle="modal" data-bs-target="#issueCertificateModal"><i class="fa-solid fa-certificate"></i>{{ __('admin.students.issue_certificate') }}</button>
                    <button type="button" class="student-detail__action-btn" data-action="observation" data-bs-toggle="modal" data-bs-target="#addObservationModal"><i class="fa-solid fa-eye"></i>{{ __('admin.students.add_observation') }}</button>
                </div>
            </div>

            {{-- Finance stats --}}
            <div class="student-detail__stats admin-reveal" data-delay="80">
                <div class="student-detail__stat student-detail__stat--due">
                    <span class="student-detail__stat-blob" aria-hidden="true"></span>
                    <span class="student-detail__stat-icon"><i class="fa-solid fa-circle-exclamation"></i></span>
                    <div class="student-detail__stat-body">
                        <span class="student-detail__stat-label">{{ __('admin.students.total_due') }}</span>
                        <span class="student-detail__stat-value"><span data-counter="{{ (int) $finance['total_due'] }}">0</span> <small>{{ __('admin.dashboard.currency') }}</small></span>
                    </div>
                </div>
                <div class="student-detail__stat student-detail__stat--paid">
                    <span class="student-detail__stat-blob" aria-hidden="true"></span>
                    <span class="student-detail__stat-icon"><i class="fa-solid fa-circle-check"></i></span>
                    <div class="student-detail__stat-body">
                        <span class="student-detail__stat-label">{{ __('admin.students.total_paid') }}</span>
                        <span class="student-detail__stat-value"><span data-counter="{{ (int) $finance['total_paid'] }}">0</span> <small>{{ __('admin.dashboard.currency') }}</small></span>
                    </div>
                </div>
                <div class="student-detail__stat student-detail__stat--balance">
                    <span class="student-detail__stat-blob" aria-hidden="true"></span>
                    <span class="student-detail__stat-icon"><i class="fa-solid fa-wallet"></i></span>
                    <div class="student-detail__stat-body">
                        <span class="student-detail__stat-label">{{ __('admin.students.total_balance') }}</span>
                        <span class="student-detail__stat-value"><span data-counter="{{ (int) $finance['total_balance'] }}">0</span> <small>{{ __('admin.dashboard.currency') }}</small></span>
                    </div>
                </div>
            </div>

            {{-- Info columns --}}
            <div class="row g-4 student-detail__info admin-reveal" data-delay="100">
                <div class="col-lg-4">
                    <div class="student-detail__card">
                        <div class="student-detail__card-head">
                            <div class="student-detail__card-head-left">
                                <span class="student-detail__card-icon"><i class="fa-solid fa-user"></i></span>
                                <h3 class="student-detail__card-title">{{ __('admin.students.about') }}</h3>
                            </div>
                            <button type="button" class="student-detail__edit-btn" data-edit="about" data-bs-toggle="modal" data-bs-target="#editAboutModal"><i class="fa-solid fa-pen"></i>{{ __('common.buttons.edit') }}</button>
                        </div>
                        <ul class="student-detail__meta">
                            <li><span class="student-detail__meta-icon"><i class="fa-solid fa-hashtag"></i></span><span class="student-detail__meta-label">{{ __('admin.students.roll_no') }}</span><strong>{{ $student->roll_no }}</strong></li>
                            <li><span class="student-detail__meta-icon"><i class="fa-solid fa-user"></i></span><span class="student-detail__meta-label">{{ __('admin.students.name') }}</span><strong>{{ $student->name }}</strong></li>
                            <li><span class="student-detail__meta-icon"><i class="fa-solid fa-user-tie"></i></span><span class="student-detail__meta-label">{{ __('admin.students.guardian') }}</span><strong>{{ $student->guardian_name ?? '—' }}</strong></li>
                            <li><span class="student-detail__meta-icon"><i class="fa-solid fa-mosque"></i></span><span class="student-detail__meta-label">{{ __('admin.students.religion') }}</span><strong>{{ $student->religion }}</strong></li>
                            <li><span class="student-detail__meta-icon"><i class="fa-solid fa-venus-mars"></i></span><span class="student-detail__meta-label">{{ __('admin.students.gender') }}</span><strong>{{ $student->gender === 'male' ? __('admin.students.gender_male') : __('admin.students.gender_female') }}</strong></li>
                            <li><span class="student-detail__meta-icon"><i class="fa-solid fa-cake-candles"></i></span><span class="student-detail__meta-label">{{ __('admin.students.dob') }}</span><strong>{{ DateHelper::formatLong($student->date_of_birth) }}</strong></li>
                            <li><span class="student-detail__meta-icon"><i class="fa-solid fa-money-bill"></i></span><span class="student-detail__meta-label">{{ __('admin.students.admission_fee') }}</span><strong>{{ $student->admission_fee ? number_format($student->admission_fee, 0).' '.__('admin.dashboard.currency') : '—' }}</strong></li>
                            <li><span class="student-detail__meta-icon"><i class="fa-solid fa-piggy-bank"></i></span><span class="student-detail__meta-label">{{ __('admin.students.fund') }}</span><strong>{{ $student->fund ? number_format($student->fund, 0).' '.__('admin.dashboard.currency') : '—' }}</strong></li>
                            <li><span class="student-detail__meta-icon"><i class="fa-solid fa-shield-halved"></i></span><span class="student-detail__meta-label">{{ __('admin.students.security') }}</span><strong>{{ $student->security ? number_format($student->security, 0).' '.__('admin.dashboard.currency') : '—' }}</strong></li>
                            <li><span class="student-detail__meta-icon"><i class="fa-solid fa-clock"></i></span><span class="student-detail__meta-label">{{ __('admin.students.pending_dues') }}</span><strong>{{ $student->pending_dues ? number_format($student->pending_dues, 0).' '.__('admin.dashboard.currency') : '—' }}</strong></li>
                            <li><span class="student-detail__meta-icon"><i class="fa-solid fa-percent"></i></span><span class="student-detail__meta-label">{{ __('admin.students.discount') }}</span><strong>{{ $student->discount_label }}</strong></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="student-detail__card">
                        <div class="student-detail__card-head">
                            <div class="student-detail__card-head-left">
                                <span class="student-detail__card-icon student-detail__card-icon--blue"><i class="fa-solid fa-chalkboard"></i></span>
                                <h3 class="student-detail__card-title">{{ __('admin.students.class_info') }}</h3>
                            </div>
                            <div class="student-detail__card-head-actions">
                                <button type="button" class="student-detail__edit-btn" data-edit="section" data-bs-toggle="modal" data-bs-target="#changeSectionModal"><i class="fa-solid fa-layer-group"></i>{{ __('admin.students.change_section') }}</button>
                                <button type="button" class="student-detail__edit-btn student-detail__edit-btn--navy" data-edit="promote" data-bs-toggle="modal" data-bs-target="#promoteStudentModal"><i class="fa-solid fa-arrow-up"></i>{{ __('admin.students.promote_class') }}</button>
                            </div>
                        </div>
                        <ul class="student-detail__meta">
                            <li><span class="student-detail__meta-icon"><i class="fa-solid fa-chalkboard"></i></span><span class="student-detail__meta-label">{{ __('admin.table.class') }}</span><strong>{{ $student->class }}</strong></li>
                            <li><span class="student-detail__meta-icon"><i class="fa-solid fa-layer-group"></i></span><span class="student-detail__meta-label">{{ __('admin.table.section') }}</span><strong>{{ $student->section ?? '—' }}</strong></li>
                            <li><span class="student-detail__meta-icon"><i class="fa-solid fa-coins"></i></span><span class="student-detail__meta-label">{{ __('admin.students.class_fee') }}</span><strong>—</strong></li>
                            <li><span class="student-detail__meta-icon"><i class="fa-solid fa-calendar-check"></i></span><span class="student-detail__meta-label">{{ __('admin.students.admission_date') }}</span><strong>{{ DateHelper::formatLong($student->created_at) }}</strong></li>
                            <li><span class="student-detail__meta-icon"><i class="fa-solid fa-calendar-day"></i></span><span class="student-detail__meta-label">{{ __('admin.students.fee_starts_from') }}</span><strong>{{ DateHelper::formatLong($student->fee_starts_from) }}</strong></li>
                            @if ($student->branch)
                                <li><span class="student-detail__meta-icon"><i class="fa-solid fa-code-branch"></i></span><span class="student-detail__meta-label">{{ __('admin.branches.title') }}</span><strong>{{ $student->branch->name }}</strong></li>
                            @endif
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="student-detail__card">
                        <div class="student-detail__card-head">
                            <div class="student-detail__card-head-left">
                                <span class="student-detail__card-icon student-detail__card-icon--violet"><i class="fa-solid fa-people-roof"></i></span>
                                <h3 class="student-detail__card-title">{{ __('admin.students.family_info') }}</h3>
                            </div>
                            <button type="button" class="student-detail__edit-btn" data-edit="family" data-bs-toggle="modal" data-bs-target="#editFamilyModal"><i class="fa-solid fa-pen"></i>{{ __('common.buttons.edit') }}</button>
                        </div>
                        <ul class="student-detail__meta">
                            <li><span class="student-detail__meta-icon"><i class="fa-solid fa-user-tie"></i></span><span class="student-detail__meta-label">{{ __('admin.students.guardian') }}</span><strong>{{ $student->guardian_name ?? '—' }}</strong></li>
                            <li><span class="student-detail__meta-icon"><i class="fa-solid fa-phone"></i></span><span class="student-detail__meta-label">{{ __('admin.students.phone') }}</span><strong>—</strong></li>
                            <li><span class="student-detail__meta-icon"><i class="fa-brands fa-whatsapp"></i></span><span class="student-detail__meta-label">{{ __('admin.students.whatsapp') }}</span><strong>—</strong></li>
                            <li><span class="student-detail__meta-icon"><i class="fa-solid fa-envelope"></i></span><span class="student-detail__meta-label">{{ __('admin.students.email') }}</span><strong>—</strong></li>
                            <li><span class="student-detail__meta-icon"><i class="fa-solid fa-location-dot"></i></span><span class="student-detail__meta-label">{{ __('admin.students.address') }}</span><strong>{{ $student->branch?->city ?? '—' }}</strong></li>
                            <li><span class="student-detail__meta-icon"><i class="fa-solid fa-id-card"></i></span><span class="student-detail__meta-label">{{ __('admin.students.cnic') }}</span><strong>{{ $student->cnic ?? '—' }}</strong></li>
                        </ul>
                    </div>
                </div>
            </div>

            {{-- Tabbed records --}}
            <div class="students-panel student-detail__panel admin-reveal" data-delay="140">
                <div class="students-panel__tabs" role="tablist">
                    <button type="button" class="students-tab is-active" role="tab" aria-selected="true" data-students-tab="fines"><i class="fa-solid fa-file-invoice-dollar me-2"></i>{{ __('admin.students.tab_fines') }}</button>
                    <button type="button" class="students-tab" role="tab" aria-selected="false" data-students-tab="transactions"><i class="fa-solid fa-money-bill-transfer me-2"></i>{{ __('admin.students.tab_transactions') }}</button>
                    <button type="button" class="students-tab" role="tab" aria-selected="false" data-students-tab="activities"><i class="fa-solid fa-clock-rotate-left me-2"></i>{{ __('admin.students.tab_activities') }}</button>
                    <button type="button" class="students-tab" role="tab" aria-selected="false" data-students-tab="documents"><i class="fa-solid fa-folder-open me-2"></i>{{ __('admin.students.documents') }}</button>
                    <button type="button" class="students-tab" role="tab" aria-selected="false" data-students-tab="certificates"><i class="fa-solid fa-certificate me-2"></i>{{ __('admin.students.tab_certificates') }}</button>
                </div>

                <div class="students-tab-panel is-active" data-students-panel="fines">
                    <div class="card__body p-0">
                        <div class="table-wrapper border-0">
                            <table class="table table-hover mb-0 admin-table">
                                <thead>
                                    <tr>
                                        <th>{{ __('admin.students.amount') }}</th>
                                        <th>{{ __('admin.students.reason') }}</th>
                                        <th>{{ __('admin.students.created_by') }}</th>
                                        <th>{{ __('admin.students.created_at') }}</th>
                                        <th>{{ __('admin.table.status') }}</th>
                                        <th>{{ __('admin.students.action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($fines as $fine)
                                        <tr class="admin-table__row">
                                            <td class="fw-semibold">{{ number_format($fine['amount'], 0) }} {{ __('admin.dashboard.currency') }}</td>
                                            <td>{{ $fine['reason'] }}</td>
                                            <td>{{ $fine['created_by'] }}</td>
                                            <td>{{ DateHelper::formatLong($fine['created_at']) }}</td>
                                            <td>
                                                @include('web.components.badge', [
                                                    'type' => $fine['status'] === 'paid' ? 'success' : 'warning',
                                                    'text' => $fine['status'] === 'paid' ? __('admin.students.paid') : __('admin.students.pending'),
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
                                                    <p>{{ __('admin.students.no_fines') }}</p>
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
                            <table class="table table-hover mb-0 admin-table">
                                <thead>
                                    <tr>
                                        <th>{{ __('admin.students.amount') }}</th>
                                        <th>{{ __('admin.students.reason') }}</th>
                                        <th>{{ __('admin.students.created_by') }}</th>
                                        <th>{{ __('admin.students.created_at') }}</th>
                                        <th>{{ __('admin.table.status') }}</th>
                                        <th>{{ __('admin.students.action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="6">
                                            <div class="student-detail__empty">
                                                <i class="fa-solid fa-money-bill-transfer"></i>
                                                <p>{{ __('admin.students.no_transactions') }}</p>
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
                            <table class="table table-hover mb-0 admin-table">
                                <thead>
                                    <tr>
                                        <th>{{ __('admin.students.action') }}</th>
                                        <th>{{ __('admin.students.created_by') }}</th>
                                        <th>{{ __('admin.students.created_at') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($activities as $activity)
                                        <tr class="admin-table__row">
                                            <td>{{ $activity['action'] }}</td>
                                            <td>{{ $activity['user'] }}</td>
                                            <td>{{ DateHelper::formatLong($activity['date']) }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3">
                                                <div class="student-detail__empty">
                                                    <i class="fa-solid fa-clock-rotate-left"></i>
                                                    <p>{{ __('admin.students.no_activities') }}</p>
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
                            <table class="table table-hover mb-0 admin-table">
                                <thead>
                                    <tr>
                                        <th>{{ __('admin.students.document_name') }}</th>
                                        <th>{{ __('admin.students.created_at') }}</th>
                                        <th>{{ __('admin.students.action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($student->documents as $document)
                                        <tr class="admin-table__row">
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
                                                    <p>{{ __('admin.students.no_documents') }}</p>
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
                            <table class="table table-hover mb-0 admin-table">
                                <thead>
                                    <tr>
                                        <th>{{ __('admin.students.document_name') }}</th>
                                        <th>{{ __('admin.students.created_at') }}</th>
                                        <th>{{ __('admin.students.action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="3">
                                            <div class="student-detail__empty">
                                                <i class="fa-solid fa-certificate"></i>
                                                <p>{{ __('admin.students.no_certificates') }}</p>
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
    @include('web.admin.students.partials.modals')
@endpush

@push('scripts')
    <script>
        window.studentModalMessages = {
            saved: @json(__('admin.students.saved_preview')),
            terminated: @json(__('admin.students.terminated_preview')),
            messageSent: @json(__('admin.students.message_sent')),
            fineRecorded: @json(__('admin.students.fine_recorded')),
            documentUploaded: @json(__('admin.students.document_uploaded')),
            certificateIssued: @json(__('admin.students.certificate_issued')),
            observationCreated: @json(__('admin.students.observation_created')),
            studentPromoted: @json(__('admin.students.student_promoted')),
        };
    </script>
    <script src="{{ asset('web/js/admin-student-modals.js') }}?v={{ filemtime(public_path('web/js/admin-student-modals.js')) }}"></script>
@endpush
