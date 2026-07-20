@extends('web.layouts.public')

@php
    $plans = $plans ?? collect();

    $planFeatures = [
        'starter' => [
            __('public.pricing.features.students_100'),
            __('public.pricing.features.basic_reporting'),
            __('public.pricing.features.branches_3'),
        ],
        'professional' => [
            __('public.pricing.features.students_1000'),
            __('public.pricing.features.advanced_analytics'),
            __('public.pricing.features.branches_10'),
            __('public.pricing.features.ai_assistant'),
        ],
        'enterprise' => [
            __('public.pricing.features.students_unlimited'),
            __('public.pricing.features.advanced_analytics'),
            __('public.pricing.features.branches_unlimited'),
            __('public.pricing.features.ai_assistant'),
        ],
    ];

    $faqs = ['one', 'two', 'three', 'four'];
@endphp

@section('body_class', 'landing-page pricing-page')
@section('title', __('public.pricing.page_title') . ' — ' . __('common.app_name'))

@section('content')
    <div class="landing-bg" aria-hidden="true">
        <span class="landing-bg__orb landing-bg__orb--1"></span>
        <span class="landing-bg__orb landing-bg__orb--2"></span>
        <span class="landing-bg__orb landing-bg__orb--3"></span>
    </div>

    <section class="pricing-page-hero">
        <div class="container">
            <div class="text-center landing-section-head pricing-page-hero__head">
                <span class="landing-badge landing-badge--center landing-reveal pricing-hero-item" data-animate="fade-up" data-delay="0">
                    <i class="fa-solid fa-tags"></i>
                    {{ __('public.pricing.badge') }}
                </span>
                <h1 class="landing-section-title pricing-page-hero__title landing-reveal pricing-hero-item" data-animate="fade-up" data-delay="100">
                    {{ __('public.pricing.page_title') }}
                </h1>
                <p class="landing-section-subtitle landing-reveal pricing-hero-item" data-animate="fade-up" data-delay="200">
                    {{ __('public.pricing.page_subtitle') }}
                </p>

                <div class="landing-currency-toggle currency-toggle landing-reveal pricing-hero-item" data-animate="scale-up" data-delay="300">
                    <button type="button" class="currency-toggle__btn active" data-currency="AFN">
                        @include('web.components.flag', ['code' => 'af', 'class' => 'landing-flag'])
                        {{ __('public.pricing.afn_label') }}
                    </button>
                    <button type="button" class="currency-toggle__btn" data-currency="PKR">
                        @include('web.components.flag', ['code' => 'pk', 'class' => 'landing-flag'])
                        {{ __('public.pricing.pkr_label') }}
                    </button>
                </div>
            </div>
        </div>
    </section>

    <section class="pricing-page-plans">
        <div class="container">
            <div class="pricing-grid">
                @forelse ($plans as $plan)
                    @php
                        $isRecommended = $plan->is_recommended;
                        $features = $planFeatures[$plan->slug] ?? [];
                        $period = $plan->duration_days <= 31
                            ? __('public.pricing.per_days', ['days' => $plan->duration_days])
                            : __('public.pricing.per_months', ['months' => (int) round($plan->duration_days / 30)]);
                    @endphp
                    <div class="pricing-card pricing-card--luxury {{ $isRecommended ? 'pricing-card--recommended pricing-card--glow' : '' }} landing-reveal"
                         data-animate="fade-up"
                         data-delay="{{ $loop->index * 140 }}"
                         data-price-afn="{{ (int) $plan->price_afn }}"
                         data-price-pkr="{{ (int) $plan->price_pkr }}">
                        @if ($isRecommended)
                            <span class="pricing-card__badge">{{ __('public.pricing.recommended') }}</span>
                        @endif

                        <div class="pricing-card__name">{{ $plan->name }}</div>
                        <div class="pricing-card__price">
                            <span class="pricing-card__currency pricing-card__currency-prefix">Rs </span>
                            <span class="pricing-card__amount">{{ number_format($plan->price_afn) }}</span>
                            <span class="pricing-card__period">{{ $period }}</span>
                        </div>
                        <p class="pricing-card__desc">{{ __("public.pricing.{$plan->slug}_desc") }}</p>

                        <ul class="pricing-card__features">
                            @foreach ($features as $feature)
                                <li class="pricing-card__feature">
                                    <i class="fa-solid fa-check"></i>
                                    <span>{{ $feature }}</span>
                                </li>
                            @endforeach
                        </ul>

                        @if ($plan->slug === 'enterprise')
                            <a href="{{ route('pricing') }}#faq" class="btn {{ $isRecommended ? 'btn-landing-primary' : 'btn-landing-outline' }} w-100 btn-magnetic">
                                {{ __('public.pricing.contact_sales') }}
                            </a>
                        @else
                            <a href="{{ route('register.step-one') }}" class="btn {{ $isRecommended ? 'btn-landing-primary' : 'btn-landing-outline' }} w-100 btn-magnetic">
                                @if ($isRecommended)
                                    <span class="btn-shimmer"></span>
                                @endif
                                {{ __('public.pricing.get_started') }}
                            </a>
                        @endif
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <p class="text-muted">{{ __('public.pricing.page_subtitle') }}</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="pricing-page-faq" id="faq">
        <div class="container">
            <div class="text-center landing-section-head">
                <h2 class="landing-section-title landing-reveal" data-animate="fade-up">{{ __('public.pricing.faq_title') }}</h2>
                <p class="landing-section-subtitle landing-reveal" data-animate="fade-up" data-delay="80">{{ __('public.pricing.faq_subtitle') }}</p>
            </div>

            <div class="landing-faq-list landing-reveal" data-animate="fade-up" data-delay="160">
                @foreach ($faqs as $index => $faq)
                    <div class="landing-faq-item {{ $index === 0 ? 'is-open' : '' }}">
                        <button type="button" class="landing-faq-item__question" data-faq-toggle>
                            <span>{{ __('public.pricing.faq_' . $faq . '_question') }}</span>
                            <span class="landing-faq-item__icon">
                                <i class="fa-solid fa-chevron-down"></i>
                            </span>
                        </button>
                        <div class="landing-faq-item__answer">
                            <div class="landing-faq-item__answer-inner">
                                {{ __('public.pricing.faq_' . $faq . '_answer') }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
