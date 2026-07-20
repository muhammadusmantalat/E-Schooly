@php
    $featureGrid = [
        ['key' => 'student_management', 'icon' => 'fa-user-graduate'],
        ['key' => 'staff_management', 'icon' => 'fa-chalkboard-user'],
        ['key' => 'fee_management', 'icon' => 'fa-wallet'],
        ['key' => 'exam_management', 'icon' => 'fa-file-lines'],
        ['key' => 'attendance', 'icon' => 'fa-calendar-check'],
        ['key' => 'multi_branch', 'icon' => 'fa-building'],
        ['key' => 'digital_library', 'icon' => 'fa-book'],
        ['key' => 'messaging', 'icon' => 'fa-comments'],
        ['key' => 'multilingual', 'icon' => 'fa-language'],
    ];
@endphp

@extends('web.layouts.public')

@section('title', __('public.features.page_title') . ' — ' . __('common.app_name'))

@section('content')
    <section class="hero">
        <div class="container">
            <h1 class="hero__title">{{ __('public.features.title') }}</h1>
            <p class="hero__subtitle">{{ __('public.features.subtitle') }}</p>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="grid grid-3 gap-4">
                @foreach ($featureGrid as $feature)
                    @php ob_start(); @endphp
                    <div class="d-flex align-items-center justify-content-center rounded bg-primary bg-opacity-10 text-primary mb-3" style="width:48px;height:48px;">
                        <i class="fa-solid {{ $feature['icon'] }} fa-lg"></i>
                    </div>
                    <p class="text-muted mb-0">{{ __('public.features.' . $feature['key'] . '.description') }}</p>
                    @php $featureSlot = ob_get_clean(); @endphp

                    @include('web.components.card', [
                        'title' => __('public.features.' . $feature['key'] . '.title'),
                        'class' => 'card-animate h-100',
                        'slot' => $featureSlot,
                    ])
                @endforeach
            </div>

            <div class="text-center mt-5">
                @include('web.components.button', [
                    'variant' => 'primary',
                    'href' => route('register.step-one'),
                    'icon' => 'fa-rocket',
                    'text' => __('public.cta.button'),
                    'class' => 'btn-lg',
                ])
            </div>
        </div>
    </section>
@endsection
