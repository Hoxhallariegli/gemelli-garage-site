<x-layouts.guest
    :meta-title="__('front.services_meta_title')"
    :meta-description="__('front.services_meta_description')"
    :meta-keywords="__('front.services_meta_keywords')"
>
    <x-slot:head>
        @php
            $breadcrumbSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    [
                        '@type' => 'ListItem',
                        'position' => 1,
                        'name' => __('front.home'),
                        'item' => route('home'),
                    ],
                    [
                        '@type' => 'ListItem',
                        'position' => 2,
                        'name' => __('front.services'),
                        'item' => route('services'),
                    ],
                ],
            ];

            $serviceArea = ['Melegnano', 'Milano', 'San Giuliano Milanese', 'San Donato Milanese', 'Lodi'];
            $provider = [
                '@type' => 'AutoRepair',
                'name' => 'Gemelli Car Garage',
                'telephone' => '+393248019211',
            ];

            $servicesListSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'ItemList',
                'name' => __('front.services_hero_title'),
                'itemListElement' => [
                    [
                        '@type' => 'ListItem',
                        'position' => 1,
                        'item' => [
                            '@type' => 'Service',
                            'name' => __('front.srv_wrap_title'),
                            'description' => __('front.srv_wrap_lead'),
                            'url' => route('services.show', 'car-wrapping'),
                            'provider' => $provider,
                            'areaServed' => $serviceArea,
                        ],
                    ],
                    [
                        '@type' => 'ListItem',
                        'position' => 2,
                        'item' => [
                            '@type' => 'Service',
                            'name' => __('front.srv_tint_title'),
                            'description' => __('front.srv_tint_lead'),
                            'url' => route('services.show', 'oscuramento-vetri'),
                            'provider' => $provider,
                            'areaServed' => $serviceArea,
                        ],
                    ],
                    [
                        '@type' => 'ListItem',
                        'position' => 3,
                        'item' => [
                            '@type' => 'Service',
                            'name' => __('front.srv_detail_title'),
                            'description' => __('front.srv_detail_lead'),
                            'url' => route('services.show', 'car-detailing'),
                            'provider' => $provider,
                            'areaServed' => $serviceArea,
                        ],
                    ],
                    [
                        '@type' => 'ListItem',
                        'position' => 4,
                        'item' => [
                            '@type' => 'Service',
                            'name' => __('front.srv_polish_title'),
                            'description' => __('front.srv_polish_lead'),
                            'url' => route('services.show', 'lucidatura-auto'),
                            'provider' => $provider,
                            'areaServed' => $serviceArea,
                        ],
                    ],
                ],
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
        <script type="application/ld+json">{!! json_encode($servicesListSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
        <style>
            html {
                scroll-behavior: smooth;
            }
            .service-anchor-section {
                scroll-margin-top: 100px;
            }
            .service-pill-nav {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 10px 18px;
                background: rgba(255, 255, 255, 0.05);
                border: 1px solid rgba(40, 167, 69, 0.35);
                color: #ffffff;
                border-radius: 4px;
                font-size: 13px;
                font-weight: 700;
                letter-spacing: 0.5px;
                text-transform: uppercase;
                text-decoration: none;
                transition: all 0.25s ease;
            }
            .service-pill-nav:hover {
                background: #28a745;
                border-color: #28a745;
                color: #ffffff;
                transform: translateY(-2px);
            }
            .service-detail-card {
                background: rgba(255, 255, 255, 0.02);
                border: 1px solid rgba(255, 255, 255, 0.07);
                border-radius: 8px;
                overflow: hidden;
            }
            .service-image-wrap {
                position: relative;
                overflow: hidden;
                border-radius: 8px;
                border: 1px solid rgba(40, 167, 69, 0.25);
            }
            .service-image-wrap img {
                width: 100%;
                height: 420px;
                object-fit: cover;
                display: block;
                transition: transform 0.5s ease;
            }
            .service-image-wrap:hover img {
                transform: scale(1.03);
            }
            .service-number-badge {
                position: absolute;
                top: 16px;
                left: 16px;
                background: rgba(13, 13, 13, 0.85);
                border: 1px solid #28a745;
                color: #28a745;
                font-weight: 800;
                font-size: 14px;
                letter-spacing: 2px;
                padding: 6px 14px;
                border-radius: 4px;
            }
            .service-check-list {
                list-style: none;
                padding: 0;
                margin: 20px 0 28px 0;
            }
            .service-check-list li {
                position: relative;
                padding-left: 28px;
                margin-bottom: 12px;
                color: #d1d5db;
                line-height: 1.55;
            }
            .service-check-list li i {
                position: absolute;
                left: 0;
                top: 4px;
                color: #28a745;
            }
            .area-tag {
                display: inline-block;
                padding: 6px 14px;
                margin: 4px;
                background: rgba(40, 167, 69, 0.1);
                border: 1px solid rgba(40, 167, 69, 0.3);
                border-radius: 999px;
                color: #e5e7eb;
                font-size: 13px;
                font-weight: 600;
            }
            @media (max-width: 768px) {
                .service-image-wrap img {
                    height: 240px;
                }
                .service-pill-nav {
                    padding: 7px 12px;
                    font-size: 11px;
                }
            }
        </style>
    </x-slot:head>

    {{-- HERO HEADER --}}
    <section class="page-hero" style="background-image: url('{{ asset('assets/front/gemelli-garage/images/background/4.webp') }}'); background-position: center; background-size: cover; background-repeat: no-repeat; min-height: 44vh; padding: 150px 0 70px 0; position: relative;">
        <div class="sw-overlay"></div>
        <div class="gradient-edge-bottom"></div>
        <div class="container relative z-3">
            <div class="row justify-content-center">
                <div class="col-lg-10 text-center">
                    <nav aria-label="breadcrumb" class="mb-3">
                        <ol class="breadcrumb justify-content-center mb-0" style="background: transparent; font-size: 13px;">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50 text-decoration-none">{{ __('front.home') }}</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page">{{ __('front.services') }}</li>
                        </ol>
                    </nav>
                    <div class="subtitle mb-2">{{ __('front.services_hero_badge') }}</div>
                    <h1 class="text-uppercase mb-3">{{ __('front.services_hero_title') }}</h1>
                    <p class="lead text-gray-200 col-lg-8 mx-auto mb-4">{{ __('front.services_hero_subtitle') }}</p>

                    {{-- Quick Jump Navigation to the 4 Sections --}}
                    <div class="d-flex flex-wrap justify-content-center gap-2 mt-4">
                        <a href="#car-wrapping" class="service-pill-nav"><span style="color:#28a745;">01</span> {{ __('front.wrapping') }}</a>
                        <a href="#oscuramento-vetri" class="service-pill-nav"><span style="color:#28a745;">02</span> {{ __('front.tinting') }}</a>
                        <a href="#car-detailing" class="service-pill-nav"><span style="color:#28a745;">03</span> {{ __('front.detailing') }}</a>
                        <a href="#lucidatura-auto" class="service-pill-nav"><span style="color:#28a745;">04</span> {{ __('front.polishing') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION 1: CAR WRAPPING --}}
    <section id="car-wrapping" class="service-anchor-section">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <div class="service-image-wrap">
                        <img src="{{ asset('assets/front/gemelli-garage/images/services/3.webp') }}" alt="{{ __('front.srv_wrap_title') }}" loading="eager">
                        <span class="service-number-badge">01</span>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="subtitle">{{ __('front.srv_wrap_badge') }}</div>
                    <h2 class="mb-3">{{ __('front.srv_wrap_title') }}</h2>
                    <p class="lead text-white mb-3">{{ __('front.srv_wrap_lead') }}</p>
                    <p class="text-gray-300">{{ __('front.srv_wrap_text') }}</p>

                    <ul class="service-check-list">
                        <li><i class="fa fa-check"></i> {{ __('front.srv_wrap_b1') }}</li>
                        <li><i class="fa fa-check"></i> {{ __('front.srv_wrap_b2') }}</li>
                        <li><i class="fa fa-check"></i> {{ __('front.srv_wrap_b3') }}</li>
                        <li><i class="fa fa-check"></i> {{ __('front.srv_wrap_b4') }}</li>
                    </ul>

                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('configurator', ['service' => 'car-wrapping']) }}" class="btn-main fx-slide"><span>{{ __('front.request_free_quote') }}</span></a>
                        <a href="{{ route('services.show', 'car-wrapping') }}" class="btn-main btn-line fx-slide"><span>{{ __('front.discover_more') }} <i class="fa fa-arrow-right ms-1"></i></span></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION 2: OSCURAMENTO VETRI & FARI --}}
    <section id="oscuramento-vetri" class="service-anchor-section bg-dark-2">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6 order-lg-2">
                    <div class="service-image-wrap">
                        <img src="{{ asset('assets/front/gemelli-garage/images/services/1.webp') }}" alt="{{ __('front.srv_tint_title') }}" loading="lazy">
                        <span class="service-number-badge">02</span>
                    </div>
                </div>
                <div class="col-lg-6 order-lg-1">
                    <div class="subtitle">{{ __('front.srv_tint_badge') }}</div>
                    <h2 class="mb-3">{{ __('front.srv_tint_title') }}</h2>
                    <p class="lead text-white mb-3">{{ __('front.srv_tint_lead') }}</p>
                    <p class="text-gray-300">{{ __('front.srv_tint_text') }}</p>

                    <ul class="service-check-list">
                        <li><i class="fa fa-check"></i> {{ __('front.srv_tint_b1') }}</li>
                        <li><i class="fa fa-check"></i> {{ __('front.srv_tint_b2') }}</li>
                        <li><i class="fa fa-check"></i> {{ __('front.srv_tint_b3') }}</li>
                        <li><i class="fa fa-check"></i> {{ __('front.srv_tint_b4') }}</li>
                    </ul>

                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('configurator', ['service' => 'oscuramento-vetri']) }}" class="btn-main fx-slide"><span>{{ __('front.request_free_quote') }}</span></a>
                        <a href="{{ route('services.show', 'oscuramento-vetri') }}" class="btn-main btn-line fx-slide"><span>{{ __('front.discover_more') }} <i class="fa fa-arrow-right ms-1"></i></span></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION 3: CAR DETAILING & LAVAGGIO TAPPEZZERIA --}}
    <section id="car-detailing" class="service-anchor-section">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <div class="service-image-wrap">
                        <img src="{{ asset('assets/front/gemelli-garage/images/services/5.webp') }}" alt="{{ __('front.srv_detail_title') }}" loading="lazy">
                        <span class="service-number-badge">03</span>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="subtitle">{{ __('front.srv_detail_badge') }}</div>
                    <h2 class="mb-3">{{ __('front.srv_detail_title') }}</h2>
                    <p class="lead text-white mb-3">{{ __('front.srv_detail_lead') }}</p>
                    <p class="text-gray-300">{{ __('front.srv_detail_text') }}</p>

                    <ul class="service-check-list">
                        <li><i class="fa fa-check"></i> {{ __('front.srv_detail_b1') }}</li>
                        <li><i class="fa fa-check"></i> {{ __('front.srv_detail_b2') }}</li>
                        <li><i class="fa fa-check"></i> {{ __('front.srv_detail_b3') }}</li>
                        <li><i class="fa fa-check"></i> {{ __('front.srv_detail_b4') }}</li>
                    </ul>

                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('configurator', ['service' => 'car-detailing']) }}" class="btn-main fx-slide"><span>{{ __('front.request_free_quote') }}</span></a>
                        <a href="{{ route('services.show', 'car-detailing') }}" class="btn-main btn-line fx-slide"><span>{{ __('front.discover_more') }} <i class="fa fa-arrow-right ms-1"></i></span></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION 4: LUCIDATURA AUTO & PROTEZIONE --}}
    <section id="lucidatura-auto" class="service-anchor-section bg-dark-2">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6 order-lg-2">
                    <div class="service-image-wrap">
                        <img src="{{ asset('assets/front/gemelli-garage/images/services/4.webp') }}" alt="{{ __('front.srv_polish_title') }}" loading="lazy">
                        <span class="service-number-badge">04</span>
                    </div>
                </div>
                <div class="col-lg-6 order-lg-1">
                    <div class="subtitle">{{ __('front.srv_polish_badge') }}</div>
                    <h2 class="mb-3">{{ __('front.srv_polish_title') }}</h2>
                    <p class="lead text-white mb-3">{{ __('front.srv_polish_lead') }}</p>
                    <p class="text-gray-300">{{ __('front.srv_polish_text') }}</p>

                    <ul class="service-check-list">
                        <li><i class="fa fa-check"></i> {{ __('front.srv_polish_b1') }}</li>
                        <li><i class="fa fa-check"></i> {{ __('front.srv_polish_b2') }}</li>
                        <li><i class="fa fa-check"></i> {{ __('front.srv_polish_b3') }}</li>
                        <li><i class="fa fa-check"></i> {{ __('front.srv_polish_b4') }}</li>
                    </ul>

                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('configurator', ['service' => 'lucidatura-auto']) }}" class="btn-main fx-slide"><span>{{ __('front.request_free_quote') }}</span></a>
                        <a href="{{ route('services.show', 'lucidatura-auto') }}" class="btn-main btn-line fx-slide"><span>{{ __('front.discover_more') }} <i class="fa fa-arrow-right ms-1"></i></span></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- LOCAL AREA COVERAGE & FINAL CTA --}}
    <section>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="service-detail-card p-5 text-center">
                        <div class="subtitle mb-2">{{ __('front.srv_area_badge') }}</div>
                        <h2 class="mb-3">{{ __('front.srv_area_title') }}</h2>
                        <p class="text-gray-300 col-lg-9 mx-auto mb-4">{{ __('front.srv_area_desc') }}</p>

                        <div class="mb-4">
                            <span class="area-tag">Melegnano</span>
                            <span class="area-tag">Milano Sud</span>
                            <span class="area-tag">San Giuliano Milanese</span>
                            <span class="area-tag">San Donato Milanese</span>
                            <span class="area-tag">Lodi</span>
                            <span class="area-tag">Carpiano</span>
                            <span class="area-tag">Cerro al Lambro</span>
                            <span class="area-tag">Paullo</span>
                        </div>

                        <hr class="my-4" style="border-color: rgba(255,255,255,0.08);">

                        <h3 class="mb-2">{{ __('front.srv_cta_title') }}</h3>
                        <p class="text-gray-300 mb-4">{{ __('front.srv_cta_desc') }}</p>

                        <div class="d-flex flex-wrap justify-content-center gap-3">
                            <a href="{{ route('configurator') }}" class="btn-main fx-slide"><span>{{ __('front.configure_now') }}</span></a>
                            <a href="{{ route('contact') }}" class="btn-main btn-line fx-slide"><span><i class="fa fa-location-dot me-2"></i>{{ __('front.contact') }}</span></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.guest>
