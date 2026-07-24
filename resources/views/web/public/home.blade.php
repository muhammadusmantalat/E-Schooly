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

    $quickFeatures = [
        ['icon' => 'fa-video', 'label' => __('public.quick_features.online_classes')],
        ['icon' => 'fa-file-lines', 'label' => __('public.quick_features.exams')],
        ['icon' => 'fa-credit-card', 'label' => __('public.quick_features.fees')],
        ['icon' => 'fa-book', 'label' => __('public.quick_features.library')],
        ['icon' => 'fa-robot', 'label' => __('public.quick_features.ai_assistant')],
    ];

    $featureCards = [
        ['key' => 'student_management', 'icon' => 'fa-user-graduate'],
        ['key' => 'teacher_management', 'icon' => 'fa-user-tie'],
        ['key' => 'fee_collection', 'icon' => 'fa-credit-card'],
        ['key' => 'online_classes', 'icon' => 'fa-video'],
        ['key' => 'exam_results', 'icon' => 'fa-file-circle-check'],
        ['key' => 'library_management', 'icon' => 'fa-book-open'],
        ['key' => 'attendance_tracking', 'icon' => 'fa-calendar-check'],
        ['key' => 'ai_assistant', 'icon' => 'fa-microchip'],
    ];

@endphp

@section('title', __('public.hero.title'))

@section('content')
    {{-- Animated background orbs --}}
    <div class="landing-bg" aria-hidden="true">
        <span class="landing-bg__orb landing-bg__orb--1"></span>
        <span class="landing-bg__orb landing-bg__orb--2"></span>
        <span class="landing-bg__orb landing-bg__orb--3"></span>
    </div>

    {{-- Hero --}}
    <section class="landing-hero">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 landing-hero__content">
                    <span class="landing-badge landing-reveal" data-animate="fade-up" data-delay="0">
                        <i class="fa-solid fa-wand-magic-sparkles landing-sparkle"></i>
                        {{ __('public.hero.badge') }}
                    </span>

                    <h1 class="landing-hero__title landing-reveal" data-animate="fade-up" data-delay="100">{{ __('public.hero.title') }}</h1>
                    <p class="landing-hero__subtitle landing-reveal" data-animate="fade-up" data-delay="200">{{ __('public.hero.subtitle') }}</p>

                    <div class="landing-hero__actions landing-reveal" data-animate="fade-up" data-delay="300">
                        <a href="{{ route('register.step-one') }}" class="btn btn-landing-primary btn-lg btn-magnetic">
                            <span class="btn-shimmer"></span>
                            <i class="fa-solid fa-rocket me-2"></i>{{ __('public.hero.cta_primary') }}
                        </a>
                        <a href="{{ route('school.login') }}" class="btn btn-landing-outline btn-lg btn-magnetic">
                            {{ __('public.hero.cta_login') }}
                            <i class="fa-solid fa-arrow-right ms-2 btn-arrow-slide"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-6 landing-reveal" data-animate="fade-left" data-delay="200">
                    <div class="landing-mockup" id="landingMockup">
                        <div class="landing-mockup__glow" aria-hidden="true"></div>
                        <div class="landing-mockup__bar">
                            <div class="landing-mockup__dots">
                                <span></span><span></span><span></span>
                            </div>
                            <span class="landing-mockup__title">{{ __('public.hero.mockup_title') }}</span>
                        </div>

                        <div class="landing-mockup__stats">
                            <div class="landing-mockup__stat landing-mockup__stat--anim" style="--i:0">
                                <i class="fa-solid fa-user-graduate"></i>
                                <div>
                                    <small>{{ __('public.hero.stat_students') }}</small>
                                    <strong data-counter="2847">0</strong>
                                </div>
                            </div>
                            <div class="landing-mockup__stat landing-mockup__stat--anim" style="--i:1">
                                <i class="fa-solid fa-chalkboard-user"></i>
                                <div>
                                    <small>{{ __('public.hero.stat_teachers') }}</small>
                                    <strong data-counter="148">0</strong>
                                </div>
                            </div>
                            <div class="landing-mockup__stat landing-mockup__stat--anim" style="--i:2">
                                <i class="fa-solid fa-wallet"></i>
                                <div>
                                    <small>{{ __('public.hero.stat_revenue') }}</small>
                                    <strong>$84K</strong>
                                </div>
                            </div>
                        </div>

                        <div class="landing-mockup__chart">
                            <div class="landing-mockup__chart-head">
                                <span>{{ __('public.hero.enrollment_trend') }}</span>
                                <span class="landing-mockup__growth landing-pulse-badge">{{ __('public.hero.enrollment_growth') }}</span>
                            </div>
                            <div class="landing-mockup__bars" id="landingChartBars">
                                <span data-bar="45"></span>
                                <span data-bar="62"></span>
                                <span data-bar="55"></span>
                                <span data-bar="78"></span>
                                <span data-bar="68"></span>
                                <span data-bar="88"></span>
                                <span data-bar="95"></span>
                            </div>
                        </div>

                        <div class="landing-mockup__class landing-mockup__class--slide">
                            <div class="landing-mockup__class-info">
                                <i class="fa-solid fa-book-open"></i>
                                <div>
                                    <strong>{{ __('public.hero.next_class') }}</strong>
                                    <small>{{ __('public.hero.next_class_time') }}</small>
                                </div>
                            </div>
                            <i class="fa-solid fa-chevron-right text-muted landing-chevron-bounce"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Quick feature pills --}}
    <section class="landing-quick-features">
        <div class="container">
            <div class="landing-quick-grid">
                @foreach ($quickFeatures as $index => $feature)
                    <div class="landing-quick-card landing-reveal" data-animate="scale-up" data-delay="{{ $index * 80 }}">
                        <i class="fa-solid {{ $feature['icon'] }} landing-icon-float"></i>
                        <span>{{ $feature['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Pricing --}}
    <section class="landing-pricing" id="pricing">
        <div class="container">
            <div class="text-center landing-section-head">
                <span class="landing-badge landing-badge--center landing-reveal" data-animate="fade-up">
                    <i class="fa-solid fa-tags"></i>
                    {{ __('public.pricing.badge') }}
                </span>
                <h2 class="landing-section-title landing-reveal" data-animate="fade-up" data-delay="80">{{ __('public.pricing.title') }}</h2>
                <p class="landing-section-subtitle landing-reveal" data-animate="fade-up" data-delay="160">{{ __('public.pricing.subtitle') }}</p>

                <div class="landing-currency-toggle currency-toggle landing-reveal" data-animate="fade-up" data-delay="240">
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

            <div class="pricing-grid">
                @foreach ($plans as $plan)
                    @php
                        $isRecommended = $plan->is_recommended;
                        $features = $planFeatures[$plan->slug] ?? [];
                        $period = $plan->duration_days <= 31
                            ? __('public.pricing.per_days', ['days' => $plan->duration_days])
                            : __('public.pricing.per_months', ['months' => (int) round($plan->duration_days / 30)]);
                    @endphp
                    <div class="pricing-card {{ $isRecommended ? 'pricing-card--recommended pricing-card--glow' : '' }} landing-reveal"
                         data-animate="fade-up"
                         data-delay="{{ $loop->index * 120 }}"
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
                            <a href="{{ route('pricing') }}" class="btn {{ $isRecommended ? 'btn-landing-primary' : 'btn-landing-outline' }} w-100">
                                {{ __('public.pricing.contact_sales') }}
                            </a>
                        @else
                            <a href="{{ route('register.step-one') }}" class="btn {{ $isRecommended ? 'btn-landing-primary' : 'btn-landing-outline' }} w-100">
                                {{ __('public.pricing.get_started') }}
                            </a>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Features --}}
    <section class="landing-features" id="features">
        <div class="container">
            <div class="text-center landing-section-head">
                <h2 class="landing-section-title">{{ __('public.features.title') }}</h2>
                <p class="landing-section-subtitle">{{ __('public.features.subtitle') }}</p>
            </div>

            <div class="landing-features-grid">
                @foreach ($featureCards as $index => $feature)
                    <div class="landing-feature-card landing-reveal" data-animate="fade-up" data-delay="{{ ($index % 4) * 80 + floor($index / 4) * 60 }}">
                        <div class="landing-feature-card__icon">
                            <i class="fa-solid {{ $feature['icon'] }}"></i>
                        </div>
                        <h3 class="landing-feature-card__title">{{ __('public.features.' . $feature['key'] . '.title') }}</h3>
                        <p class="landing-feature-card__desc">{{ __('public.features.' . $feature['key'] . '.description') }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Testimonials --}}
    <section class="landing-testimonials">
        <div class="container">
            <div class="text-center landing-section-head">
                <span class="landing-badge landing-badge--center landing-badge--blue">{{ __('public.testimonials.badge') }}</span>
                <h2 class="landing-section-title">{{ __('public.testimonials.title') }}</h2>
            </div>

            <div class="landing-testimonials-grid">
                @forelse (($reviews ?? collect()) as $index => $review)
                    <div class="landing-testimonial-card landing-reveal" data-animate="fade-up" data-delay="{{ $index * 150 }}">
                        <div class="landing-testimonial-card__stars landing-stars-animate">
                            @for ($i = 0; $i < (int) $review->rating; $i++)
                                <i class="fa-solid fa-star" style="--star-i:{{ $i }}"></i>
                            @endfor
                        </div>
                        <p class="landing-testimonial-card__quote">"{{ $review->quote }}"</p>
                        <div class="landing-testimonial-card__author">
                            <div class="landing-testimonial-card__avatar">
                                <i class="fa-solid fa-user"></i>
                            </div>
                            <div>
                                <strong>{{ $review->author_name }}</strong>
                                <span>
                                    {{ $review->role }}
                                    @if ($review->school_name || $review->school?->name)
                                        · {{ $review->school_name ?: $review->school?->name }}
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                @empty
                    @foreach (['item_one', 'item_two', 'item_three'] as $index => $item)
                        <div class="landing-testimonial-card landing-reveal" data-animate="fade-up" data-delay="{{ $index * 150 }}">
                            <div class="landing-testimonial-card__stars landing-stars-animate">
                                @for ($i = 0; $i < 5; $i++)
                                    <i class="fa-solid fa-star" style="--star-i:{{ $i }}"></i>
                                @endfor
                            </div>
                            <p class="landing-testimonial-card__quote">"{{ __('public.testimonials.' . $item . '.quote') }}"</p>
                            <div class="landing-testimonial-card__author">
                                <div class="landing-testimonial-card__avatar">
                                    <i class="fa-solid fa-user"></i>
                                </div>
                                <div>
                                    <strong>{{ __('public.testimonials.' . $item . '.author') }}</strong>
                                    <span>{{ __('public.testimonials.' . $item . '.role') }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endforelse
            </div>
        </div>
    </section>
@endsection
