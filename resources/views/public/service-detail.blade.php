@php
    $p = $service['prefix'];
    $slug = $service['slug'];
    $title = __("front.{$p}_title");
    $lead = __("front.{$p}_lead");
    $text = __("front.{$p}_text");
    $badge = __("front.{$p}_badge");
    $metaTitle = __("front.{$p}_meta_title");
    $metaDesc = __("front.{$p}_meta_desc");
    $metaKeywords = __("front.{$p}_meta_keywords");
    $faqs = [
        ['q' => __("front.{$p}_faq1_q"), 'a' => __("front.{$p}_faq1_a")],
        ['q' => __("front.{$p}_faq2_q"), 'a' => __("front.{$p}_faq2_a")],
        ['q' => __("front.{$p}_faq3_q"), 'a' => __("front.{$p}_faq3_a")],
    ];
    $benefits = [
        __("front.{$p}_b1"),
        __("front.{$p}_b2"),
        __("front.{$p}_b3"),
        __("front.{$p}_b4"),
    ];
    $serviceArea = ['Melegnano', 'Milano', 'San Giuliano Milanese', 'San Donato Milanese', 'Lodi'];

    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => __('front.home'), 'item' => route('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => __('front.services'), 'item' => route('services')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $title, 'item' => route('services.show', $slug)],
        ],
    ];

    $serviceSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => $title,
        'description' => $metaDesc,
        'url' => route('services.show', $slug),
        'image' => asset($service['image']),
        'provider' => [
            '@type' => 'AutoRepair',
            'name' => 'Gemelli Car Garage',
            'url' => 'https://www.gemellicargarage.com',
            'telephone' => '+393248019211',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Viale della Repubblica 30',
                'addressLocality' => 'Melegnano',
                'postalCode' => '20077',
                'addressRegion' => 'MI',
                'addressCountry' => 'IT',
            ],
        ],
        'areaServed' => $serviceArea,
    ];

    $faqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => array_map(fn ($faq) => [
            '@type' => 'Question',
            'name' => $faq['q'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $faq['a'],
            ],
        ], $faqs),
    ];
@endphp

<x-layouts.guest
    :meta-title="$metaTitle"
    :meta-description="$metaDesc"
    :meta-keywords="$metaKeywords"
>
    <x-slot:head>
        <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
        <script type="application/ld+json">{!! json_encode($serviceSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
        <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
        <style>
            .service-image-wrap {
                position: relative;
                overflow: hidden;
                border-radius: 8px;
                border: 1px solid rgba(40, 167, 69, 0.25);
            }
            .service-image-wrap img {
                width: 100%;
                height: 440px;
                object-fit: cover;
                display: block;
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
                margin: 22px 0 28px 0;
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
            .other-service-card {
                background: rgba(255, 255, 255, 0.02);
                border: 1px solid rgba(255, 255, 255, 0.08);
                border-radius: 8px;
                overflow: hidden;
                transition: all 0.3s ease;
                height: 100%;
                display: flex;
                flex-direction: column;
            }
            .other-service-card:hover {
                border-color: rgba(40, 167, 69, 0.45);
                transform: translateY(-4px);
            }
            .other-service-card img {
                width: 100%;
                height: 190px;
                object-fit: cover;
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
            .accordion-section-content.show-active {
                display: block !important;
            }
            @media (max-width: 768px) {
                .service-image-wrap img {
                    height: 240px;
                }
            }
        </style>
    </x-slot:head>

    {{-- HERO --}}
    <section class="page-hero" style="background-image: url('{{ asset('assets/front/gemelli-garage/images/background/4.webp') }}'); background-position: center; background-size: cover; background-repeat: no-repeat; min-height: 42vh; padding: 150px 0 65px 0; position: relative;">
        <div class="sw-overlay"></div>
        <div class="gradient-edge-bottom"></div>
        <div class="container relative z-3">
            <div class="row justify-content-center">
                <div class="col-lg-10 text-center">
                    <nav aria-label="breadcrumb" class="mb-3">
                        <ol class="breadcrumb justify-content-center mb-0" style="background: transparent; font-size: 13px;">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50 text-decoration-none">{{ __('front.home') }}</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('services') }}" class="text-white-50 text-decoration-none">{{ __('front.services') }}</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page">{{ __($service['short_key']) }}</li>
                        </ol>
                    </nav>
                    <div class="subtitle mb-2">{{ $badge }}</div>
                    <h1 class="text-uppercase mb-3">{{ $title }}</h1>
                    <p class="lead text-gray-200 col-lg-8 mx-auto mb-4">{{ $lead }}</p>
                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <a href="{{ route('configurator', ['service' => $slug]) }}" class="btn-main fx-slide"><span>{{ __('front.request_free_quote') }}</span></a>
                        <a href="tel:+393248019211" class="btn-main btn-line fx-slide"><span><i class="fa fa-phone me-2"></i>+39 324 801 9211</span></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SERVICE DETAILS --}}
    <section>
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <div class="service-image-wrap">
                        <img src="{{ asset($service['image']) }}" alt="{{ $title }}" loading="eager">
                        <span class="service-number-badge">{{ $service['number'] }}</span>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="subtitle">{{ __('front.included_benefits') }}</div>
                    <h2 class="mb-3">{{ $title }}</h2>
                    <p class="text-gray-300 mb-3">{{ $text }}</p>

                    <ul class="service-check-list">
                        @foreach($benefits as $benefit)
                            <li><i class="fa fa-check"></i> {{ $benefit }}</li>
                        @endforeach
                    </ul>

                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('configurator', ['service' => $slug]) }}" class="btn-main fx-slide"><span>{{ __('front.request_free_quote') }}</span></a>
                        <a href="{{ route('services') }}" class="btn-main btn-line fx-slide"><span><i class="fa fa-arrow-left me-2"></i>{{ __('front.back_to_all_services') }}</span></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SERVICE SPECIFIC FAQ --}}
    <section class="bg-dark-2">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="text-center mb-4">
                        <div class="subtitle">{{ __($service['short_key']) }}</div>
                        <h2>{{ __('front.faq_title') }}</h2>
                    </div>

                    <div class="accordion s2" x-data="{ active: 1 }">
                        @foreach($faqs as $idx => $faq)
                        <div class="accordion-section">
                            <div class="accordion-section-title" :class="{ 'active': active === {{ $idx + 1 }} }" @click.stop="active = (active === {{ $idx + 1 }} ? null : {{ $idx + 1 }})">
                                {{ $faq['q'] }}
                            </div>
                            <div class="accordion-section-content" :class="{ 'show-active': active === {{ $idx + 1 }} }">
                                <p>{{ $faq['a'] }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- OTHER SERVICES CROSS-LINKS --}}
    <section>
        <div class="container">
            <div class="row mb-4">
                <div class="col-lg-12 text-center">
                    <div class="subtitle">{{ __('front.our_services') }}</div>
                    <h2>{{ __('front.other_services_title') }}</h2>
                </div>
            </div>
            <div class="row g-4">
                @foreach($otherServices as $other)
                <div class="col-md-4">
                    <div class="other-service-card">
                        <img src="{{ asset($other['image']) }}" alt="{{ __('front.' . $other['prefix'] . '_title') }}" loading="lazy">
                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <div class="subtitle mb-1" style="font-size: 11px;">{{ __('front.' . $other['prefix'] . '_badge') }}</div>
                            <h3 class="fs-20 mb-2">{{ __('front.' . $other['prefix'] . '_title') }}</h3>
                            <p class="text-gray-300 flex-grow-1 mb-3" style="font-size: 14px;">{{ __('front.' . $other['prefix'] . '_lead') }}</p>
                            <a href="{{ route('services.show', $other['slug']) }}" class="btn-main btn-line fx-slide text-center">
                                <span>{{ __('front.discover_more') }} <i class="fa fa-arrow-right ms-1"></i></span>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- LOCAL AREA COVERAGE & CTA --}}
    <section class="no-top">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="p-5 bg-dark-2 rounded-1 text-center" style="border: 1px solid rgba(255,255,255,0.08);">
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

                        <div class="d-flex flex-wrap justify-content-center gap-3 mt-4">
                            <a href="{{ route('configurator', ['service' => $slug]) }}" class="btn-main fx-slide"><span>{{ __('front.request_free_quote') }}</span></a>
                            <a href="{{ route('contact') }}" class="btn-main btn-line fx-slide"><span><i class="fa fa-location-dot me-2"></i>{{ __('front.contact') }}</span></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.guest>
