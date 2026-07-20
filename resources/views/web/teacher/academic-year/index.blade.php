@extends('web.layouts.teacher')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ @filemtime(public_path('web/css/admin-students.css')) ?: time() }}" rel="stylesheet">
    <link href="{{ asset('web/css/teacher-modules.css') }}?v={{ @filemtime(public_path('web/css/teacher-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('title', $pageTitle)

@section('content')
    <div class="teacher-module-page admin-module-page students-page">
        @php
            $statCards = [
                ['label' => __('teacher.academic_year.total_days'), 'value' => 365, 'icon' => 'fa-calendar-days', 'tone' => 'blue'],
                ['label' => __('teacher.academic_year.working_days'), 'value' => 220, 'icon' => 'fa-briefcase', 'tone' => 'green'],
                ['label' => __('teacher.academic_year.holidays'), 'value' => 145, 'icon' => 'fa-umbrella-beach', 'tone' => 'amber'],
            ];
        @endphp

        @include('web.components.students-stat-cards', ['cards' => $statCards, 'columns' => 3, 'class' => 'admin-reveal'])

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="students-panel card card--flat admin-reveal" data-delay="80">
                    <div class="students-panel__head">
                        <div>
                            <h3 class="students-panel__title">{{ __('teacher.academic_year.subtitle') }}</h3>
                        </div>
                    </div>
                    <div class="card__body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="teacher-detail-box">
                                    <div class="teacher-detail-box__label">{{ __('teacher.academic_year.session_name') }}</div>
                                    <div class="teacher-detail-box__value">{{ __('teacher.academic_year.sample_session') }}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="teacher-detail-box">
                                    <div class="teacher-detail-box__label">{{ __('teacher.academic_year.status') }}</div>
                                    <div class="teacher-detail-box__value">
                                        @include('web.components.badge', [
                                            'type' => 'success',
                                            'text' => __('teacher.academic_year.status_active'),
                                        ])
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="teacher-detail-box">
                                    <div class="teacher-detail-box__label">{{ __('teacher.academic_year.start_date') }}</div>
                                    <div class="teacher-detail-box__value">01 Apr 2025</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="teacher-detail-box">
                                    <div class="teacher-detail-box__label">{{ __('teacher.academic_year.end_date') }}</div>
                                    <div class="teacher-detail-box__value">31 Mar 2026</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="students-panel card card--flat admin-reveal" data-delay="120">
                    <div class="students-panel__head">
                        <h3 class="students-panel__title">{{ __('teacher.academic_year.current_session') }}</h3>
                    </div>
                    <div class="card__body text-center py-4">
                        <div class="students-stat students-stat--blue d-inline-flex flex-column align-items-center mb-3" style="width:auto;padding:1.25rem 1.5rem;border-radius:1rem;">
                            <span class="students-stat__icon mb-2"><i class="fa-solid fa-calendar-days"></i></span>
                        </div>
                        <h4 class="mb-1">{{ __('teacher.academic_year.sample_session') }}</h4>
                        <p class="text-muted small mb-0">{{ __('teacher.academic_year.subtitle') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
